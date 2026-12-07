<?php

declare(strict_types=1);

namespace App\Services\Finance;

use App\Enums\CashAccountType;
use App\Enums\CashRegisterStatus;
use App\Enums\CommissionSettlementStatus;
use App\Enums\PayableStatus;
use App\Enums\RecurrenceFrequency;
use App\Enums\TransactionType;
use App\Models\AccountTransfer;
use App\Models\CashAccount;
use App\Models\CashRegisterSession;
use App\Models\ClinicUnit;
use App\Models\CommissionSettlement;
use App\Models\FinancialTransaction;
use App\Models\Payable;
use App\Models\PayablePayment;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Support\Money;
use Carbon\Carbon;
use DateTimeInterface;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PayableService
{
    /**
     * Cria um novo título a pagar.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?User $user = null): Payable
    {
        $unitId = (int) ($data['clinic_unit_id']
            ?? ($user ? $user->clinic_unit_id : null)
            ?? ClinicUnit::where('is_headquarters', true)->value('id')
            ?? ClinicUnit::value('id'));

        if (! $unitId) {
            throw new InvalidArgumentException('Unidade da clínica é obrigatória para lançar conta a pagar.');
        }

        $dueDate = Carbon::parse($data['due_date']);
        $originalAmount = $data['original_amount_cents'] instanceof Money
            ? $data['original_amount_cents']
            : Money::fromDecimal((float) ($data['original_amount'] ?? 0));

        $discount = isset($data['discount_cents']) && $data['discount_cents'] instanceof Money
            ? $data['discount_cents']
            : (isset($data['discount_amount']) ? Money::fromDecimal((float) $data['discount_amount']) : Money::zero());

        $interest = isset($data['interest_cents']) && $data['interest_cents'] instanceof Money
            ? $data['interest_cents']
            : (isset($data['interest_amount']) ? Money::fromDecimal((float) $data['interest_amount']) : Money::zero());

        $fine = isset($data['fine_cents']) && $data['fine_cents'] instanceof Money
            ? $data['fine_cents']
            : (isset($data['fine_amount']) ? Money::fromDecimal((float) $data['fine_amount']) : Money::zero());

        $finalAmount = $originalAmount->minus($discount)->plus($interest)->plus($fine);
        if ($finalAmount->isNegative()) {
            $finalAmount = Money::zero();
        }

        $titleNumber = $data['title_number'] ?? $this->generateTitleNumber($unitId, $dueDate);

        $payable = Payable::create([
            'clinic_unit_id' => $unitId,
            'supplier_id' => $data['supplier_id'] ?? null,
            'financial_category_id' => (int) $data['financial_category_id'],
            'cost_center_id' => $data['cost_center_id'] ?? null,
            'title_number' => $titleNumber,
            'document_number' => $data['document_number'] ?? null,
            'description' => (string) $data['description'],
            'due_date' => $dueDate->toDateString(),
            'competence_date' => isset($data['competence_date']) ? Carbon::parse($data['competence_date'])->toDateString() : null,
            'original_amount_cents' => $originalAmount,
            'discount_cents' => $discount,
            'interest_cents' => $interest,
            'fine_cents' => $fine,
            'final_amount_cents' => $finalAmount,
            'paid_amount_cents' => Money::zero(),
            'balance_cents' => $finalAmount,
            'status' => $finalAmount->isZero() ? PayableStatus::Paid : PayableStatus::Open,
            'installment_number' => (int) ($data['installment_number'] ?? 1),
            'total_installments' => (int) ($data['total_installments'] ?? 1),
            'parent_id' => $data['parent_id'] ?? null,
            'is_recurrent' => (bool) ($data['is_recurrent'] ?? false),
            'recurrence_frequency' => $data['recurrence_frequency'] ?? null,
            'recurrence_limit_date' => isset($data['recurrence_limit_date']) ? Carbon::parse($data['recurrence_limit_date'])->toDateString() : null,
            'attachment_path' => $data['attachment_path'] ?? null,
            'notes' => $data['notes'] ?? null,
            'created_by_user_id' => $user?->id,
            'paid_at' => $finalAmount->isZero() ? now() : null,
        ]);

        app(FinancialAuditService::class)->record(
            event: 'payable.created',
            description: sprintf('Conta a pagar %s criada (%s) — %s', $payable->title_number, $payable->final_amount_cents->format(), $payable->description),
            auditable: $payable,
            after: [
                'title_number' => $payable->title_number,
                'final_amount_cents' => $payable->final_amount_cents->cents,
                'due_date' => $payable->due_date->toDateString(),
            ],
            clinicUnitId: $unitId,
            user: $user
        );

        return $payable;
    }

    /**
     * Parcela uma conta a pagar em N parcelas sem perda de centavos.
     *
     * @return Collection<int, Payable>
     */
    public function createInstallments(Payable $payable, int $installmentsCount, int $intervalDays = 30): Collection
    {
        if ($installmentsCount < 2) {
            throw new InvalidArgumentException('O parcelamento deve ter no mínimo 2 parcelas.');
        }

        if (! $payable->paid_amount_cents->isZero()) {
            throw new InvalidArgumentException('Não é possível parcelar um título que já possui pagamentos parciais.');
        }

        return DB::transaction(function () use ($payable, $installmentsCount, $intervalDays): Collection {
            $slices = $payable->final_amount_cents->allocate($installmentsCount);
            $baseDueDate = $payable->due_date->copy();
            $baseTitleNumber = $payable->title_number;

            // Transforma o título atual na Parcela 1
            $payable->update([
                'installment_number' => 1,
                'total_installments' => $installmentsCount,
                'title_number' => "{$baseTitleNumber}-01/{$installmentsCount}",
                'original_amount_cents' => $slices[0],
                'final_amount_cents' => $slices[0],
                'balance_cents' => $slices[0],
            ]);

            $created = collect([$payable]);

            // Cria as parcelas 2 até N
            for ($i = 1; $i < $installmentsCount; $i++) {
                $parcelNumber = $i + 1;
                $parcelDueDate = $baseDueDate->copy()->addDays($i * $intervalDays);
                $formattedNum = str_pad((string) $parcelNumber, 2, '0', STR_PAD_LEFT);

                $child = Payable::create([
                    'clinic_unit_id' => $payable->clinic_unit_id,
                    'supplier_id' => $payable->supplier_id,
                    'financial_category_id' => $payable->financial_category_id,
                    'cost_center_id' => $payable->cost_center_id,
                    'title_number' => "{$baseTitleNumber}-{$formattedNum}/{$installmentsCount}",
                    'document_number' => $payable->document_number,
                    'description' => "{$payable->description} (Parcela {$parcelNumber}/{$installmentsCount})",
                    'due_date' => $parcelDueDate->toDateString(),
                    'competence_date' => $payable->competence_date?->toDateString(),
                    'original_amount_cents' => $slices[$i],
                    'discount_cents' => Money::zero(),
                    'interest_cents' => Money::zero(),
                    'fine_cents' => Money::zero(),
                    'final_amount_cents' => $slices[$i],
                    'paid_amount_cents' => Money::zero(),
                    'balance_cents' => $slices[$i],
                    'status' => PayableStatus::Open,
                    'installment_number' => $parcelNumber,
                    'total_installments' => $installmentsCount,
                    'parent_id' => $payable->id,
                    'attachment_path' => $payable->attachment_path,
                    'notes' => $payable->notes,
                    'created_by_user_id' => $payable->created_by_user_id,
                ]);

                $created->push($child);
            }

            return $created;
        });
    }

    /**
     * Realiza o pagamento total ou parcial de uma conta a pagar, debitando a conta caixa e lançando no livro-caixa.
     */
    public function pay(
        Payable $payable,
        Money $amount,
        CashAccount $account,
        PaymentMethod $method,
        DateTimeInterface|string $paymentDate,
        ?string $attachmentPath = null,
        ?string $notes = null,
        ?User $user = null
    ): PayablePayment {
        if (! $amount->isPositive()) {
            throw new InvalidArgumentException('O valor do pagamento deve ser estritamente positivo.');
        }

        $paymentDateCarbon = Carbon::parse($paymentDate);

        return DB::transaction(function () use ($payable, $amount, $account, $method, $paymentDateCarbon, $attachmentPath, $notes, $user): PayablePayment {
            /** @var Payable $lockedPayable */
            $lockedPayable = Payable::where('id', $payable->id)->lockForUpdate()->firstOrFail();

            if (! $lockedPayable->status->isOpen()) {
                throw new InvalidArgumentException("O título a pagar está {$lockedPayable->status->label()} e não aceita novos pagamentos.");
            }

            if ($amount->greaterThan($lockedPayable->balance_cents)) {
                throw new InvalidArgumentException(sprintf(
                    'O valor do pagamento (%s) não pode exceder o saldo devedor do título (%s).',
                    $amount->format(),
                    $lockedPayable->balance_cents->format()
                ));
            }

            // Lock e débito na conta bancária / caixa
            /** @var CashAccount $lockedAccount */
            $lockedAccount = CashAccount::where('id', $account->id)->lockForUpdate()->firstOrFail();

            // Se for conta de gaveta/caixa físico (CashDrawer), exige sessão de caixa aberta
            $activeSession = null;
            if ($lockedAccount->type === CashAccountType::CashDrawer) {
                /** @var CashRegisterSession|null $activeSession */
                $activeSession = CashRegisterSession::query()
                    ->where('cash_account_id', $lockedAccount->id)
                    ->where('status', CashRegisterStatus::Open)
                    ->lockForUpdate()
                    ->first();

                if (! $activeSession) {
                    throw new DomainException(sprintf(
                        'A conta física "%s" está com o caixa fechado. Abra uma sessão de caixa antes de realizar pagamentos em dinheiro.',
                        $lockedAccount->name
                    ));
                }
            } else {
                /** @var CashRegisterSession|null $activeSession */
                $activeSession = CashRegisterSession::query()
                    ->where('cash_account_id', $lockedAccount->id)
                    ->where('status', CashRegisterStatus::Open)
                    ->first();
            }

            $lockedAccount->forceFill([
                'current_balance_cents' => $lockedAccount->current_balance_cents->minus($amount),
            ])->save();

            // Atualiza saldos do título a pagar
            $newPaidAmount = $lockedPayable->paid_amount_cents->plus($amount);
            $newBalance = $lockedPayable->final_amount_cents->minus($newPaidAmount);
            $isFullyPaid = $newBalance->isZero();

            $lockedPayable->update([
                'paid_amount_cents' => $newPaidAmount,
                'balance_cents' => $newBalance,
                'status' => $isFullyPaid ? PayableStatus::Paid : PayableStatus::Partial,
                'paid_at' => $isFullyPaid ? $paymentDateCarbon : $lockedPayable->paid_at,
            ]);

            // Registra o pagamento
            $payment = PayablePayment::create([
                'payable_id' => $lockedPayable->id,
                'cash_account_id' => $lockedAccount->id,
                'payment_method_id' => $method->id,
                'amount_cents' => $amount,
                'payment_date' => $paymentDateCarbon->toDateString(),
                'attachment_path' => $attachmentPath,
                'notes' => $notes,
                'user_id' => $user?->id,
            ]);

            // Lança saída imutável no livro-caixa (financial_transactions)
            FinancialTransaction::create([
                'clinic_unit_id' => $lockedPayable->clinic_unit_id,
                'cash_account_id' => $lockedAccount->id,
                'cash_register_session_id' => $activeSession?->id,
                'financial_category_id' => $lockedPayable->financial_category_id,
                'cost_center_id' => $lockedPayable->cost_center_id,
                'payable_id' => $lockedPayable->id,
                'payable_payment_id' => $payment->id,
                'type' => TransactionType::Expense,
                'amount_cents' => $amount,
                'transaction_date' => $paymentDateCarbon->toDateString(),
                'competence_date' => $lockedPayable->competence_date?->toDateString() ?? $paymentDateCarbon->toDateString(),
                'description' => sprintf('Pagamento %s: %s', $lockedPayable->title_number, $lockedPayable->description),
                'document_number' => $lockedPayable->document_number,
                'is_reconciled' => true,
                'is_refund' => false,
                'created_by_user_id' => $user?->id,
            ]);

            // Atualiza sessão de caixa se vinculada
            if ($activeSession) {
                app(CashRegisterService::class)->recordOutgoingRefund($activeSession, $amount);
            }

            // Se a conta a pagar originou-se de um fechamento de repasse médico e foi quitada integralmente, sincroniza status
            if ($isFullyPaid) {
                CommissionSettlement::withoutGlobalScopes()
                    ->where('payable_id', $lockedPayable->id)
                    ->where('status', CommissionSettlementStatus::Approved)
                    ->update(['status' => CommissionSettlementStatus::Paid]);
            }

            app(FinancialAuditService::class)->record(
                event: 'payable.paid',
                description: sprintf('Pagamento de %s na conta a pagar %s via %s', $amount->format(), $lockedPayable->title_number, $method->name),
                auditable: $lockedPayable,
                before: ['balance_cents' => $newBalance->plus($amount)->cents],
                after: [
                    'amount_cents' => $amount->cents,
                    'balance_cents' => $newBalance->cents,
                    'status' => $lockedPayable->status->value,
                ],
                clinicUnitId: $lockedPayable->clinic_unit_id,
                user: $user
            );

            return $payment;
        });
    }

    /**
     * Estorna um pagamento de conta a pagar, reabrindo o saldo do título e creditando a conta de volta.
     */
    public function refundPayment(PayablePayment $payment, string $reason, ?User $user = null): void
    {
        DB::transaction(function () use ($payment, $reason, $user): void {
            /** @var PayablePayment $lockedPayment */
            $lockedPayment = PayablePayment::where('id', $payment->id)->lockForUpdate()->firstOrFail();
            /** @var Payable $payable */
            $payable = $lockedPayment->payable()->lockForUpdate()->firstOrFail();
            /** @var CashAccount $account */
            $account = $lockedPayment->cashAccount()->lockForUpdate()->firstOrFail();
            $refundAmount = $lockedPayment->amount_cents;

            // Reverte o saldo na conta caixa (credita o valor pago de volta)
            $account->forceFill([
                'current_balance_cents' => $account->current_balance_cents->plus($refundAmount),
            ])->save();

            // Reabre o saldo no título a pagar
            $newPaidAmount = $payable->paid_amount_cents->minus($refundAmount);
            if ($newPaidAmount->isNegative()) {
                $newPaidAmount = Money::zero();
            }
            $newBalance = $payable->final_amount_cents->minus($newPaidAmount);

            $payable->update([
                'paid_amount_cents' => $newPaidAmount,
                'balance_cents' => $newBalance,
                'status' => $newBalance->isZero() ? PayableStatus::Paid : ($newPaidAmount->isPositive() ? PayableStatus::Partial : PayableStatus::Open),
                'paid_at' => $newBalance->isZero() ? $payable->paid_at : null,
                'notes' => trim(($payable->notes ?? '')."\nEstorno de pagamento de ".$refundAmount->format().': '.$reason),
            ]);

            // Lança transação compensatória no livro-caixa (entrada por estorno)
            FinancialTransaction::create([
                'clinic_unit_id' => $payable->clinic_unit_id,
                'cash_account_id' => $account->id,
                'financial_category_id' => $payable->financial_category_id,
                'cost_center_id' => $payable->cost_center_id,
                'payable_id' => $payable->id,
                'type' => TransactionType::Income,
                'amount_cents' => $refundAmount,
                'transaction_date' => now()->toDateString(),
                'competence_date' => $payable->competence_date?->toDateString() ?? now()->toDateString(),
                'description' => sprintf('Estorno de pagamento %s: %s (Motivo: %s)', $payable->title_number, $payable->description, $reason),
                'document_number' => $payable->document_number,
                'is_reconciled' => true,
                'is_refund' => true,
                'created_by_user_id' => $user?->id,
            ]);

            // Deleta o registro de pagamento
            $lockedPayment->delete();

            if (! $newBalance->isZero()) {
                CommissionSettlement::withoutGlobalScopes()
                    ->where('payable_id', $payable->id)
                    ->where('status', CommissionSettlementStatus::Paid)
                    ->update(['status' => CommissionSettlementStatus::Approved]);
            }

            app(FinancialAuditService::class)->record(
                event: 'payable.payment_refunded',
                description: sprintf('Estorno de %s na conta a pagar %s (%s)', $refundAmount->format(), $payable->title_number, $reason),
                auditable: $payable,
                after: [
                    'refunded_amount_cents' => $refundAmount->cents,
                    'new_balance_cents' => $newBalance->cents,
                    'reason' => $reason,
                ],
                clinicUnitId: $payable->clinic_unit_id,
                user: $user
            );
        });
    }

    /**
     * Realiza transferência entre contas de forma atômica e imutável.
     */
    public function transfer(
        CashAccount $fromAccount,
        CashAccount $toAccount,
        Money $amount,
        DateTimeInterface|string $transferDate,
        string $description,
        ?User $user = null
    ): AccountTransfer {
        if ($fromAccount->id === $toAccount->id) {
            throw new InvalidArgumentException('A conta de origem e destino da transferência devem ser distintas.');
        }

        if (! $amount->isPositive()) {
            throw new InvalidArgumentException('O valor da transferência deve ser estritamente positivo.');
        }

        $dateCarbon = Carbon::parse($transferDate);

        return DB::transaction(function () use ($fromAccount, $toAccount, $amount, $dateCarbon, $description, $user): AccountTransfer {
            // Ordenação por ID para evitar deadlock
            $firstId = min($fromAccount->id, $toAccount->id);
            $secondId = max($fromAccount->id, $toAccount->id);

            CashAccount::where('id', $firstId)->lockForUpdate()->firstOrFail();
            CashAccount::where('id', $secondId)->lockForUpdate()->firstOrFail();

            $freshFrom = $fromAccount->fresh();
            $freshTo = $toAccount->fresh();

            // Debita origem e credita destino
            $freshFrom->forceFill([
                'current_balance_cents' => $freshFrom->current_balance_cents->minus($amount),
            ])->save();

            $freshTo->forceFill([
                'current_balance_cents' => $freshTo->current_balance_cents->plus($amount),
            ])->save();

            $transfer = AccountTransfer::create([
                'from_clinic_unit_id' => $freshFrom->clinic_unit_id,
                'to_clinic_unit_id' => $freshTo->clinic_unit_id,
                'from_cash_account_id' => $freshFrom->id,
                'to_cash_account_id' => $freshTo->id,
                'amount_cents' => $amount,
                'transfer_date' => $dateCarbon->toDateString(),
                'description' => $description,
                'user_id' => $user?->id,
            ]);

            // Lança débito na origem
            FinancialTransaction::create([
                'clinic_unit_id' => $freshFrom->clinic_unit_id,
                'cash_account_id' => $freshFrom->id,
                'account_transfer_id' => $transfer->id,
                'type' => TransactionType::Expense,
                'amount_cents' => $amount,
                'transaction_date' => $dateCarbon->toDateString(),
                'competence_date' => $dateCarbon->toDateString(),
                'description' => sprintf('Transferência enviada para %s: %s', $freshTo->name, $description),
                'is_reconciled' => true,
                'is_refund' => false,
                'created_by_user_id' => $user?->id,
            ]);

            // Lança crédito no destino
            FinancialTransaction::create([
                'clinic_unit_id' => $freshTo->clinic_unit_id,
                'cash_account_id' => $freshTo->id,
                'account_transfer_id' => $transfer->id,
                'type' => TransactionType::Income,
                'amount_cents' => $amount,
                'transaction_date' => $dateCarbon->toDateString(),
                'competence_date' => $dateCarbon->toDateString(),
                'description' => sprintf('Transferência recebida de %s: %s', $freshFrom->name, $description),
                'is_reconciled' => true,
                'is_refund' => false,
                'created_by_user_id' => $user?->id,
            ]);

            app(FinancialAuditService::class)->record(
                event: 'account.transfer',
                description: sprintf('Transferência de %s de "%s" para "%s": %s', $amount->format(), $freshFrom->name, $freshTo->name, $description),
                auditable: $transfer,
                after: [
                    'from_cash_account_id' => $freshFrom->id,
                    'to_cash_account_id' => $freshTo->id,
                    'amount_cents' => $amount->cents,
                ],
                clinicUnitId: $freshFrom->clinic_unit_id,
                user: $user
            );

            return $transfer;
        });
    }

    /**
     * Processa geração automática de títulos recorrentes (idempotente).
     */
    public function generateRecurrences(?Carbon $referenceDate = null): int
    {
        $referenceDate ??= Carbon::today();
        $recurrentPayables = Payable::where('is_recurrent', true)
            ->whereNull('parent_id')
            ->where('status', '!=', PayableStatus::Cancelled)
            ->where(function ($q) use ($referenceDate): void {
                $q->whereNull('recurrence_limit_date')
                    ->orWhere('recurrence_limit_date', '>=', $referenceDate->toDateString());
            })
            ->get();

        $generatedCount = 0;

        foreach ($recurrentPayables as $recurrent) {
            $frequency = $recurrent->recurrence_frequency;
            if (! $frequency) {
                continue;
            }

            $lastDate = $recurrent->last_generated_at ?? $recurrent->due_date;
            $nextDueDate = match ($frequency) {
                RecurrenceFrequency::Weekly => $lastDate->copy()->addWeek(),
                RecurrenceFrequency::Biweekly => $lastDate->copy()->addWeeks(2),
                RecurrenceFrequency::Monthly => $lastDate->copy()->addMonthNoOverflow(),
                RecurrenceFrequency::Quarterly => $lastDate->copy()->addMonthsNoOverflow(3),
                RecurrenceFrequency::Semiannual => $lastDate->copy()->addMonthsNoOverflow(6),
                RecurrenceFrequency::Yearly => $lastDate->copy()->addYearNoOverflow(),
            };

            // Se a próxima data ainda não passou ou atingiu a data de corte
            if ($nextDueDate->greaterThan($referenceDate->copy()->addDays(7))) {
                continue;
            }

            if ($recurrent->recurrence_limit_date && $nextDueDate->greaterThan($recurrent->recurrence_limit_date)) {
                continue;
            }

            // Verifica se já existe título gerado para essa data de vencimento
            $exists = Payable::where('parent_id', $recurrent->id)
                ->where('due_date', $nextDueDate->toDateString())
                ->exists();

            if ($exists) {
                continue;
            }

            $nextNumber = sprintf('%s-%s', $recurrent->title_number, $nextDueDate->format('ym'));

            Payable::create([
                'clinic_unit_id' => $recurrent->clinic_unit_id,
                'supplier_id' => $recurrent->supplier_id,
                'financial_category_id' => $recurrent->financial_category_id,
                'cost_center_id' => $recurrent->cost_center_id,
                'title_number' => $nextNumber,
                'document_number' => $recurrent->document_number,
                'description' => "{$recurrent->description} ({$nextDueDate->format('m/Y')})",
                'due_date' => $nextDueDate->toDateString(),
                'competence_date' => $nextDueDate->toDateString(),
                'original_amount_cents' => $recurrent->original_amount_cents,
                'discount_cents' => Money::zero(),
                'interest_cents' => Money::zero(),
                'fine_cents' => Money::zero(),
                'final_amount_cents' => $recurrent->original_amount_cents,
                'paid_amount_cents' => Money::zero(),
                'balance_cents' => $recurrent->original_amount_cents,
                'status' => PayableStatus::Open,
                'parent_id' => $recurrent->id,
                'is_recurrent' => false,
                'attachment_path' => $recurrent->attachment_path,
                'notes' => 'Gerado automaticamente por recorrência.',
                'created_by_user_id' => $recurrent->created_by_user_id,
            ]);

            $recurrent->update([
                'last_generated_at' => $nextDueDate->toDateString(),
            ]);

            $generatedCount++;
        }

        return $generatedCount;
    }

    /**
     * Gera o código do título a pagar no formato: PAG-U{unidade}-{ano}{mes}-{hash}.
     */
    public function generateTitleNumber(int $unitId, Carbon $dueDate): string
    {
        $prefix = sprintf('PAG-U%d-%s', $unitId, $dueDate->format('Ym'));

        do {
            $random = strtoupper(bin2hex(random_bytes(3)));
            $number = sprintf('%s-%s', $prefix, $random);
        } while (Payable::where('title_number', $number)->exists());

        return $number;
    }
}
