<?php

declare(strict_types=1);

namespace App\Services\Finance;

use App\Enums\CashMovementType;
use App\Enums\CashRegisterStatus;
use App\Enums\TransactionType;
use App\Models\CashAccount;
use App\Models\CashRegisterMovement;
use App\Models\CashRegisterSession;
use App\Models\ClinicUnit;
use App\Models\FinancialTransaction;
use App\Models\Payment;
use App\Models\User;
use App\Support\Money;
use DomainException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CashRegisterService
{
    /**
     * Abre uma nova sessão de caixa para uma conta física da unidade.
     */
    public function openSession(
        ClinicUnit $unit,
        CashAccount $cashAccount,
        User $user,
        Money $openingBalance
    ): CashRegisterSession {
        if ($cashAccount->clinic_unit_id !== $unit->id) {
            throw new InvalidArgumentException('A conta de caixa informada não pertence à unidade especificada.');
        }

        if ($openingBalance->isNegative()) {
            throw new InvalidArgumentException('O saldo inicial (troco) não pode ser negativo.');
        }

        return DB::transaction(function () use ($unit, $cashAccount, $user, $openingBalance): CashRegisterSession {
            // Verifica se já existe sessão aberta para esta conta
            $hasOpenSession = CashRegisterSession::query()
                ->where('cash_account_id', $cashAccount->id)
                ->where('status', CashRegisterStatus::Open)
                ->lockForUpdate()
                ->exists();

            if ($hasOpenSession) {
                throw new DomainException(sprintf(
                    'Já existe uma sessão de caixa aberta para a conta "%s". Finalize a sessão atual antes de abrir uma nova.',
                    $cashAccount->name
                ));
            }

            $session = CashRegisterSession::create([
                'clinic_unit_id' => $unit->id,
                'cash_account_id' => $cashAccount->id,
                'user_id' => $user->id,
                'status' => CashRegisterStatus::Open,
                'opened_at' => now(),
                'opening_balance_cents' => $openingBalance,
                'total_in_cents' => Money::zero(),
                'total_out_cents' => Money::zero(),
                'expected_balance_cents' => $openingBalance,
            ]);

            app(FinancialAuditService::class)->record(
                event: 'cash_register.opened',
                description: sprintf('Abertura de caixa "%s" com troco inicial de %s', $cashAccount->name, $openingBalance->format()),
                auditable: $session,
                after: ['opening_balance_cents' => $openingBalance->cents],
                clinicUnitId: $unit->id,
                user: $user
            );

            return $session;
        });
    }

    /**
     * Fecha a sessão de caixa com conferência física e apuração de divergência.
     */
    public function closeSession(
        CashRegisterSession $session,
        User $user,
        Money $countedBalance,
        ?string $closingNotes = null
    ): CashRegisterSession {
        if ($countedBalance->isNegative()) {
            throw new InvalidArgumentException('O valor contado na conferência física não pode ser negativo.');
        }

        return DB::transaction(function () use ($session, $user, $countedBalance, $closingNotes): CashRegisterSession {
            /** @var CashRegisterSession $lockedSession */
            $lockedSession = CashRegisterSession::query()
                ->where('id', $session->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedSession->isOpen()) {
                throw new DomainException('Esta sessão de caixa já se encontra fechada.');
            }

            $opening = $lockedSession->opening_balance_cents->cents;
            $in = $lockedSession->total_in_cents->cents;
            $out = $lockedSession->total_out_cents->cents;

            $expectedCents = $opening + $in - $out;
            $diffCents = $countedBalance->cents - $expectedCents;

            $lockedSession->update([
                'status' => CashRegisterStatus::Closed,
                'closed_at' => now(),
                'closed_by_user_id' => $user->id,
                'expected_balance_cents' => Money::fromCents($expectedCents),
                'counted_balance_cents' => $countedBalance,
                'difference_cents' => Money::fromCents($diffCents),
                'closing_notes' => $closingNotes,
            ]);

            app(FinancialAuditService::class)->record(
                event: 'cash_register.closed',
                description: sprintf('Fechamento de caixa #%d — Esperado: %s | Contado: %s', $lockedSession->id, Money::fromCents($expectedCents)->format(), $countedBalance->format()),
                auditable: $lockedSession,
                before: ['status' => CashRegisterStatus::Open->value],
                after: [
                    'status' => CashRegisterStatus::Closed->value,
                    'expected_balance_cents' => $expectedCents,
                    'counted_balance_cents' => $countedBalance->cents,
                    'difference_cents' => $diffCents,
                ],
                clinicUnitId: $lockedSession->clinic_unit_id,
                user: $user
            );

            return $lockedSession->fresh();
        });
    }

    /**
     * Registra movimentação de sangria (retirada) ou suprimento (reforço de troco).
     */
    public function addMovement(
        CashRegisterSession $session,
        User $user,
        CashMovementType $type,
        Money $amount,
        string $reason
    ): CashRegisterMovement {
        if (! $amount->isPositive()) {
            throw new InvalidArgumentException('O valor da movimentação deve ser maior que zero.');
        }

        if (blank($reason)) {
            throw new InvalidArgumentException('O motivo da movimentação deve ser informado.');
        }

        return DB::transaction(function () use ($session, $user, $type, $amount, $reason): CashRegisterMovement {
            /** @var CashRegisterSession $lockedSession */
            $lockedSession = CashRegisterSession::query()
                ->where('id', $session->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedSession->isOpen()) {
                throw new DomainException('Não é permitido lançar movimentações em uma sessão de caixa fechada.');
            }

            /** @var CashAccount $lockedAccount */
            $lockedAccount = CashAccount::query()
                ->where('id', $lockedSession->cash_account_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($type === CashMovementType::Sangria) {
                // Sangria (saída do caixa físico)
                $tx = FinancialTransaction::create([
                    'clinic_unit_id' => $lockedSession->clinic_unit_id,
                    'cash_account_id' => $lockedAccount->id,
                    'cash_register_session_id' => $lockedSession->id,
                    'type' => TransactionType::Expense,
                    'amount_cents' => $amount,
                    'transaction_date' => today(),
                    'description' => sprintf('Sangria de Caixa: %s', $reason),
                    'created_by_user_id' => $user->id,
                ]);

                $lockedAccount->update([
                    'current_balance_cents' => $lockedAccount->current_balance_cents->minus($amount),
                ]);

                $newOut = $lockedSession->total_out_cents->plus($amount);
                $newExpected = $lockedSession->opening_balance_cents
                    ->plus($lockedSession->total_in_cents)
                    ->minus($newOut);

                $lockedSession->update([
                    'total_out_cents' => $newOut,
                    'expected_balance_cents' => $newExpected,
                ]);
            } else {
                // Suprimento (entrada de reforço de troco no caixa)
                $tx = FinancialTransaction::create([
                    'clinic_unit_id' => $lockedSession->clinic_unit_id,
                    'cash_account_id' => $lockedAccount->id,
                    'cash_register_session_id' => $lockedSession->id,
                    'type' => TransactionType::Income,
                    'amount_cents' => $amount,
                    'transaction_date' => today(),
                    'description' => sprintf('Suprimento de Caixa: %s', $reason),
                    'created_by_user_id' => $user->id,
                ]);

                $lockedAccount->update([
                    'current_balance_cents' => $lockedAccount->current_balance_cents->plus($amount),
                ]);

                $newIn = $lockedSession->total_in_cents->plus($amount);
                $newExpected = $lockedSession->opening_balance_cents
                    ->plus($newIn)
                    ->minus($lockedSession->total_out_cents);

                $lockedSession->update([
                    'total_in_cents' => $newIn,
                    'expected_balance_cents' => $newExpected,
                ]);
            }

            $movement = CashRegisterMovement::create([
                'cash_register_session_id' => $lockedSession->id,
                'user_id' => $user->id,
                'type' => $type,
                'amount_cents' => $amount,
                'reason' => $reason,
                'financial_transaction_id' => $tx->id,
            ]);

            app(FinancialAuditService::class)->record(
                event: 'cash_register.movement',
                description: sprintf('%s de caixa no valor de %s: %s', $type->getLabel(), $amount->format(), $reason),
                auditable: $movement,
                after: [
                    'type' => $type->value,
                    'amount_cents' => $amount->cents,
                    'reason' => $reason,
                ],
                clinicUnitId: $lockedSession->clinic_unit_id,
                user: $user
            );

            return $movement;
        });
    }

    /**
     * Registra o impacto de um recebimento de cliente na sessão de caixa.
     */
    public function recordIncomingPayment(CashRegisterSession $session, Payment $payment): void
    {
        $session->refresh();

        $newIn = $session->total_in_cents->plus($payment->amount_cents);
        $newExpected = $session->opening_balance_cents
            ->plus($newIn)
            ->minus($session->total_out_cents);

        $session->update([
            'total_in_cents' => $newIn,
            'expected_balance_cents' => $newExpected,
        ]);
    }

    /**
     * Registra o impacto de um estorno / saída na sessão de caixa.
     */
    public function recordOutgoingRefund(CashRegisterSession $session, Money $refundAmount): void
    {
        $session->refresh();

        $newOut = $session->total_out_cents->plus($refundAmount);
        $newExpected = $session->opening_balance_cents
            ->plus($session->total_in_cents)
            ->minus($newOut);

        $session->update([
            'total_out_cents' => $newOut,
            'expected_balance_cents' => $newExpected,
        ]);
    }

    /**
     * Reabre uma sessão de caixa previamente fechada.
     */
    public function reopenSession(CashRegisterSession $session, User $user, string $reason): CashRegisterSession
    {
        if (blank($reason)) {
            throw new InvalidArgumentException('O motivo da reabertura deve ser informado.');
        }

        return DB::transaction(function () use ($session, $user, $reason): CashRegisterSession {
            /** @var CashRegisterSession $lockedSession */
            $lockedSession = CashRegisterSession::query()
                ->where('id', $session->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSession->isOpen()) {
                throw new DomainException('Esta sessão de caixa já se encontra aberta.');
            }

            // Verifica se há outra sessão aberta para esta conta
            $anotherOpen = CashRegisterSession::query()
                ->where('cash_account_id', $lockedSession->cash_account_id)
                ->where('status', CashRegisterStatus::Open)
                ->where('id', '!=', $lockedSession->id)
                ->exists();

            if ($anotherOpen) {
                throw new DomainException('Já existe outra sessão de caixa aberta para esta conta. Não é possível reabrir esta sessão concomitantemente.');
            }

            $currentNotes = $lockedSession->closing_notes ?? '';
            $reopenNote = sprintf(
                '[Reaberto por %s em %s]: %s',
                $user->name,
                now()->format('d/m/Y H:i'),
                $reason
            );

            $newNotes = trim($currentNotes.($currentNotes !== '' ? "\n" : '').$reopenNote);

            $lockedSession->update([
                'status' => CashRegisterStatus::Open,
                'closed_at' => null,
                'closed_by_user_id' => null,
                'counted_balance_cents' => null,
                'difference_cents' => null,
                'closing_notes' => $newNotes,
            ]);

            app(FinancialAuditService::class)->record(
                event: 'cash_register.reopened',
                description: sprintf('Reabertura da sessão de caixa #%d (%s)', $lockedSession->id, $reason),
                auditable: $lockedSession,
                before: ['status' => CashRegisterStatus::Closed->value],
                after: ['status' => CashRegisterStatus::Open->value, 'reason' => $reason],
                clinicUnitId: $lockedSession->clinic_unit_id,
                user: $user
            );

            return $lockedSession->fresh();
        });
    }

    /**
     * Obtém a sessão ativa de uma conta específica.
     */
    public function getActiveSessionForAccount(int $cashAccountId): ?CashRegisterSession
    {
        return CashRegisterSession::query()
            ->where('cash_account_id', $cashAccountId)
            ->where('status', CashRegisterStatus::Open)
            ->first();
    }

    /**
     * Obtém a primeira sessão de caixa aberta na unidade (preferencialmente do tipo gaveta/balcão).
     */
    public function getActiveSessionForUnit(int $clinicUnitId): ?CashRegisterSession
    {
        return CashRegisterSession::query()
            ->where('clinic_unit_id', $clinicUnitId)
            ->where('status', CashRegisterStatus::Open)
            ->latest('id')
            ->first();
    }
}
