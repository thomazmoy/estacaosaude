<?php

declare(strict_types=1);

namespace App\Services\Finance;

use App\Enums\CommissionCalculationType;
use App\Enums\CommissionEntryStatus;
use App\Enums\CommissionSettlementStatus;
use App\Enums\PayableStatus;
use App\Enums\TransactionType;
use App\Models\ClinicUnit;
use App\Models\CommissionEntry;
use App\Models\CommissionRule;
use App\Models\CommissionSettlement;
use App\Models\FinancialCategory;
use App\Models\Payment;
use App\Models\Professional;
use App\Models\Supplier;
use App\Models\User;
use App\Support\Money;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;

class CommissionService
{
    /**
     * Localiza a regra de comissão aplicável com base na especificidade.
     */
    public function findRule(
        Professional $professional,
        ?string $procedureType = null,
        ?int $procedureId = null,
        ?int $convenioId = null
    ): ?CommissionRule {
        $rules = CommissionRule::query()
            ->where('professional_id', $professional->id)
            ->where('is_active', true)
            ->get();

        if ($rules->isEmpty()) {
            return null;
        }

        // 1. Regra exata: procedimento + ID + convênio
        if ($procedureType && $procedureId && $convenioId) {
            $match = $rules->first(fn (CommissionRule $r): bool => $r->procedure_type === $procedureType && $r->procedure_id === $procedureId && $r->convenio_id === $convenioId);
            if ($match) {
                return $match;
            }
        }

        // 2. Regra por procedimento específico (independente de convênio)
        if ($procedureType && $procedureId) {
            $match = $rules->first(fn (CommissionRule $r): bool => $r->procedure_type === $procedureType && $r->procedure_id === $procedureId && $r->convenio_id === null);
            if ($match) {
                return $match;
            }
        }

        // 3. Regra por tipo de procedimento (ex: todas consultas)
        if ($procedureType) {
            $match = $rules->first(fn (CommissionRule $r): bool => $r->procedure_type === $procedureType && $r->procedure_id === null && $r->convenio_id === null);
            if ($match) {
                return $match;
            }
        }

        // 4. Regra geral por convênio específico
        if ($convenioId) {
            $match = $rules->first(fn (CommissionRule $r): bool => $r->procedure_type === null && $r->procedure_id === null && $r->convenio_id === $convenioId);
            if ($match) {
                return $match;
            }
        }

        // 5. Regra geral padrão do profissional
        return $rules->first(fn (CommissionRule $r): bool => $r->procedure_type === null && $r->procedure_id === null && $r->convenio_id === null);
    }

    /**
     * Calcula o valor da comissão proporcional ao recebimento no regime de caixa.
     *
     * @return array{amount: Money, calculation_type: CommissionCalculationType, rate: float|null, base: Money}
     */
    public function calculateCommission(
        Professional $professional,
        Money $receivedAmount,
        Money $feeAmount,
        ?string $procedureType = null,
        ?int $procedureId = null,
        ?int $convenioId = null,
        ?Money $totalProcedurePrice = null
    ): array {
        $rule = $this->findRule($professional, $procedureType, $procedureId, $convenioId);

        if (! $rule) {
            return [
                'amount' => Money::zero(),
                'calculation_type' => CommissionCalculationType::Percentage,
                'rate' => null,
                'base' => $receivedAmount,
            ];
        }

        if ($rule->calculation_type === CommissionCalculationType::Percentage) {
            $base = $rule->deduct_payment_fees ? $receivedAmount->minus($feeAmount) : $receivedAmount;
            $rate = (float) ($rule->percentage ?? 0.0);
            $amount = $base->percentage($rate);

            return [
                'amount' => $amount,
                'calculation_type' => CommissionCalculationType::Percentage,
                'rate' => $rate,
                'base' => $base,
            ];
        }

        // Valor Fixo
        $fixed = $rule->fixed_amount_cents ?? Money::zero();

        // Se for recebimento parcial e soubermos o valor total do procedimento, calcula proporcional
        if ($totalProcedurePrice && $totalProcedurePrice->isPositive() && $receivedAmount->lessThan($totalProcedurePrice)) {
            $ratio = $receivedAmount->cents / $totalProcedurePrice->cents;
            $proportionalCents = (int) round($fixed->cents * $ratio);
            $fixed = Money::fromCents($proportionalCents);
        }

        return [
            'amount' => $fixed,
            'calculation_type' => CommissionCalculationType::FixedAmount,
            'rate' => null,
            'base' => $receivedAmount,
        ];
    }

    /**
     * Registra o lançamento de comissão para um pagamento de recebimento (regime de caixa).
     */
    public function createCommissionEntryForPayment(Payment $payment): ?CommissionEntry
    {
        $receivable = $payment->receivable;
        $appointment = $receivable->appointment;

        if (! $appointment || ! $appointment->professional_id) {
            return null;
        }

        $professional = Professional::find($appointment->professional_id);
        if (! $professional) {
            return null;
        }

        $calc = $this->calculateCommission(
            professional: $professional,
            receivedAmount: $payment->amount_cents,
            feeAmount: $payment->fee_cents,
            procedureType: $appointment->bookable_type,
            procedureId: $appointment->bookable_id,
            convenioId: $appointment->convenio_id,
            totalProcedurePrice: $receivable->final_amount_cents
        );

        if ($calc['amount']->isZero()) {
            return null;
        }

        return CommissionEntry::create([
            'clinic_unit_id' => $payment->clinic_unit_id,
            'professional_id' => $professional->id,
            'appointment_id' => $appointment->id,
            'payment_id' => $payment->id,
            'status' => CommissionEntryStatus::Pending,
            'calculation_type' => $calc['calculation_type'],
            'base_amount_cents' => $calc['base'],
            'commission_rate' => $calc['rate'],
            'commission_amount_cents' => $calc['amount'],
        ]);
    }

    /**
     * Estorna os lançamentos de comissão associados a um pagamento estornado.
     */
    public function reverseCommissionEntryForPayment(Payment $payment, string $reason): void
    {
        $entries = CommissionEntry::query()
            ->where('payment_id', $payment->id)
            ->whereIn('status', [CommissionEntryStatus::Pending, CommissionEntryStatus::Approved])
            ->get();

        foreach ($entries as $entry) {
            $entry->update([
                'status' => CommissionEntryStatus::Cancelled,
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ]);
        }
    }

    /**
     * Apura e cria um fechamento de repasse por período e profissional.
     */
    public function createSettlement(
        ClinicUnit $unit,
        Professional $professional,
        Carbon $startDate,
        Carbon $endDate,
        ?string $notes = null,
        ?User $user = null
    ): CommissionSettlement {
        return DB::transaction(function () use ($unit, $professional, $startDate, $endDate, $notes): CommissionSettlement {
            $entries = CommissionEntry::query()
                ->where('clinic_unit_id', $unit->id)
                ->where('professional_id', $professional->id)
                ->where('status', CommissionEntryStatus::Pending)
                ->whereNull('commission_settlement_id')
                ->whereHas('payment', function ($q) use ($startDate, $endDate) {
                    $q->whereDate('payment_date', '>=', $startDate->toDateString())
                        ->whereDate('payment_date', '<=', $endDate->toDateString());
                })
                ->lockForUpdate()
                ->get();

            if ($entries->isEmpty()) {
                throw new DomainException('Nenhum lançamento de comissão pendente encontrado para este profissional no período selecionado.');
            }

            $settlementNumber = sprintf(
                'REP-U%d-%s-%s',
                $unit->id,
                $startDate->format('Ym'),
                strtoupper(bin2hex(random_bytes(3)))
            );

            $totalBilled = Money::zero();
            $totalCommission = Money::zero();

            foreach ($entries as $entry) {
                $totalBilled = $totalBilled->plus($entry->base_amount_cents);
                $totalCommission = $totalCommission->plus($entry->commission_amount_cents);
            }

            $settlement = CommissionSettlement::create([
                'clinic_unit_id' => $unit->id,
                'professional_id' => $professional->id,
                'settlement_number' => $settlementNumber,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'status' => CommissionSettlementStatus::Draft,
                'total_appointments' => $entries->count(),
                'total_billed_cents' => $totalBilled,
                'total_commission_cents' => $totalCommission,
                'notes' => $notes,
            ]);

            CommissionEntry::whereIn('id', $entries->pluck('id'))->update([
                'commission_settlement_id' => $settlement->id,
            ]);

            return $settlement->fresh();
        });
    }

    /**
     * Aprova o fechamento de repasse, gerando a conta a pagar (Payable) para o profissional.
     */
    public function approveSettlement(
        CommissionSettlement $settlement,
        Carbon $dueDate,
        ?User $user = null
    ): CommissionSettlement {
        return DB::transaction(function () use ($settlement, $dueDate, $user): CommissionSettlement {
            /** @var CommissionSettlement $lockedSettlement */
            $lockedSettlement = CommissionSettlement::where('id', $settlement->id)->lockForUpdate()->firstOrFail();

            if (! $lockedSettlement->isDraft()) {
                throw new DomainException('Apenas fechamentos em apuração (abertos) podem ser aprovados.');
            }

            $prof = $lockedSettlement->professional;
            $doctorName = $prof->teamMember->name ?? "Profissional #{$prof->id}";

            // Localiza ou cadastra fornecedor para o profissional
            $supplier = Supplier::firstOrCreate(
                [
                    'name' => $doctorName,
                ],
                [
                    'clinic_unit_id' => $lockedSettlement->clinic_unit_id,
                    'is_active' => true,
                    'notes' => 'Fornecedor gerado automaticamente para repasse de comissões',
                ]
            );

            $categoryId = FinancialCategory::whereIn('name', ['Repasses e Comissões a Médicos', 'Comissões e Repasses'])
                ->where('type', TransactionType::Expense)
                ->value('id')
                ?? FinancialCategory::where('type', TransactionType::Expense)->value('id');

            // Gera conta a pagar via PayableService
            $payable = app(PayableService::class)->create([
                'clinic_unit_id' => $lockedSettlement->clinic_unit_id,
                'supplier_id' => $supplier->id,
                'financial_category_id' => $categoryId,
                'description' => sprintf('Repasse Profissional (%s) - %s', $lockedSettlement->settlement_number, $doctorName),
                'due_date' => $dueDate->toDateString(),
                'original_amount_cents' => $lockedSettlement->total_commission_cents,
                'document_number' => $lockedSettlement->settlement_number,
                'notes' => sprintf('Gerado a partir do fechamento de comissões #%s (%d atendimentos)', $lockedSettlement->settlement_number, $lockedSettlement->total_appointments),
            ], $user);

            $lockedSettlement->update([
                'status' => CommissionSettlementStatus::Approved,
                'payable_id' => $payable->id,
                'approved_by_user_id' => $user?->id,
                'approved_at' => now(),
            ]);

            // Atualiza status dos lançamentos de comissão
            $lockedSettlement->entries()->update([
                'status' => CommissionEntryStatus::Approved,
            ]);

            app(FinancialAuditService::class)->record(
                event: 'commission.settlement_approved',
                description: sprintf('Repasse %s aprovado (%s) — Conta a pagar #%d gerada', $lockedSettlement->settlement_number, $lockedSettlement->total_commission_cents->format(), $payable->id),
                auditable: $lockedSettlement,
                before: ['status' => CommissionSettlementStatus::Draft->value],
                after: [
                    'status' => CommissionSettlementStatus::Approved->value,
                    'payable_id' => $payable->id,
                    'total_commission_cents' => $lockedSettlement->total_commission_cents->cents,
                ],
                clinicUnitId: $lockedSettlement->clinic_unit_id,
                user: $user
            );

            return $lockedSettlement->fresh();
        });
    }

    /**
     * Cancela um fechamento de repasse não liquidado, liberando os lançamentos de volta para novo fechamento.
     */
    public function cancelSettlement(CommissionSettlement $settlement, string $reason): CommissionSettlement
    {
        return DB::transaction(function () use ($settlement, $reason): CommissionSettlement {
            /** @var CommissionSettlement $lockedSettlement */
            $lockedSettlement = CommissionSettlement::where('id', $settlement->id)->lockForUpdate()->firstOrFail();

            if ($lockedSettlement->isPaid()) {
                throw new DomainException('Fechamentos já pagos não podem ser cancelados.');
            }

            if ($lockedSettlement->payable && $lockedSettlement->payable->status === PayableStatus::Paid) {
                throw new DomainException('A conta a pagar vinculada a este repasse já foi liquidada.');
            }

            // Cancela conta a pagar se houver
            if ($lockedSettlement->payable) {
                $lockedSettlement->payable->update([
                    'status' => PayableStatus::Cancelled,
                    'notes' => trim(($lockedSettlement->payable->notes ? $lockedSettlement->payable->notes."\n" : '')."[Repasse cancelado]: {$reason}"),
                ]);
            }

            // Libera os lançamentos de comissão
            $lockedSettlement->entries()->update([
                'commission_settlement_id' => null,
                'status' => CommissionEntryStatus::Pending,
            ]);

            $lockedSettlement->update([
                'status' => CommissionSettlementStatus::Cancelled,
                'notes' => trim(($lockedSettlement->notes ? $lockedSettlement->notes."\n" : '').sprintf('[Cancelado em %s]: %s', now()->format('d/m/Y H:i'), $reason)),
            ]);

            app(FinancialAuditService::class)->record(
                event: 'commission.settlement_cancelled',
                description: sprintf('Repasse %s cancelado: %s', $lockedSettlement->settlement_number, $reason),
                auditable: $lockedSettlement,
                after: [
                    'status' => CommissionSettlementStatus::Cancelled->value,
                    'reason' => $reason,
                ],
                clinicUnitId: $lockedSettlement->clinic_unit_id
            );

            return $lockedSettlement->fresh();
        });
    }
}
