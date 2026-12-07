<?php

declare(strict_types=1);

namespace App\Services\Finance;

use App\Enums\GlosaStatus;
use App\Enums\InsuranceBatchStatus;
use App\Enums\PaymentStatus;
use App\Enums\ReceivableStatus;
use App\Enums\TransactionType;
use App\Models\Appointment;
use App\Models\CashAccount;
use App\Models\ClinicUnit;
use App\Models\Convenio;
use App\Models\ConvenioPrice;
use App\Models\FinancialTransaction;
use App\Models\InsuranceBatch;
use App\Models\InsuranceBatchItem;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Receivable;
use App\Models\User;
use App\Support\Money;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InsuranceBatchService
{
    /**
     * Consulta o preço contratado para um convênio específico e procedimento.
     */
    public function findPrice(
        Convenio $convenio,
        string $procedureType,
        int $procedureId,
        ?Carbon $date = null
    ): ?ConvenioPrice {
        $prices = ConvenioPrice::query()
            ->where('convenio_id', $convenio->id)
            ->where('procedure_type', $procedureType)
            ->where('procedure_id', $procedureId)
            ->where('is_active', true)
            ->get();

        return $prices->first(fn (ConvenioPrice $p): bool => $p->isValidAt($date));
    }

    /**
     * Calcula o faturamento previsto do agendamento (valor do convênio + coparticipação do paciente).
     *
     * @return array{convenio_price: Money, copay_price: Money, total_price: Money, code: string|null}|null
     */
    public function calculateAppointmentConvenioBilling(Appointment $appointment): ?array
    {
        if (! $appointment->convenio_id) {
            return null;
        }

        $convenio = Convenio::find($appointment->convenio_id);
        if (! $convenio) {
            return null;
        }

        $priceContract = $this->findPrice(
            $convenio,
            $appointment->bookable_type,
            $appointment->bookable_id,
            $appointment->starts_at
        );

        if ($priceContract) {
            return [
                'convenio_price' => $priceContract->price_cents,
                'copay_price' => $priceContract->copay_cents,
                'total_price' => $priceContract->price_cents->plus($priceContract->copay_cents),
                'code' => $priceContract->code,
            ];
        }

        // Fallback: modelo base com preco de convenio
        $model = $appointment->getBookableModel();
        $fallbackPrice = Money::zero();

        if ($model && isset($model->convenio_price)) {
            $fallbackPrice = Money::fromDecimal($model->convenio_price);
        }

        return [
            'convenio_price' => $fallbackPrice,
            'copay_price' => Money::zero(),
            'total_price' => $fallbackPrice,
            'code' => null,
        ];
    }

    /**
     * Cria um novo lote mensal de faturamento para o convênio agrupando os títulos em aberto.
     *
     * @param  array<int, int>  $receivableIds
     */
    public function createBatch(
        ClinicUnit $unit,
        Convenio $convenio,
        string $competence,
        array $receivableIds,
        ?string $notes = null,
        ?User $user = null
    ): InsuranceBatch {
        if (! preg_match('/^\d{4}-\d{2}$/', $competence)) {
            throw new InvalidArgumentException('A competência deve estar no formato AAAA-MM (ex: 2026-11).');
        }

        return DB::transaction(function () use ($unit, $convenio, $competence, $receivableIds, $notes, $user): InsuranceBatch {
            $receivables = Receivable::query()
                ->whereIn('id', $receivableIds)
                ->where('clinic_unit_id', $unit->id)
                ->where('convenio_id', $convenio->id)
                ->whereNull('insurance_batch_id')
                ->whereIn('status', [ReceivableStatus::Open, ReceivableStatus::Partial])
                ->lockForUpdate()
                ->get();

            if ($receivables->isEmpty()) {
                throw new DomainException('Nenhum título elegível encontrado para compor o lote deste convênio.');
            }

            $batchNumber = sprintf(
                'LOT-U%d-%s-%s',
                $unit->id,
                str_replace('-', '', $competence),
                strtoupper(bin2hex(random_bytes(3)))
            );

            $batch = InsuranceBatch::create([
                'clinic_unit_id' => $unit->id,
                'convenio_id' => $convenio->id,
                'batch_number' => $batchNumber,
                'competence' => $competence,
                'status' => InsuranceBatchStatus::Draft,
                'total_items' => $receivables->count(),
                'total_expected_cents' => Money::zero(),
                'total_glosa_cents' => Money::zero(),
                'total_paid_cents' => Money::zero(),
                'notes' => $notes,
                'created_by_user_id' => $user?->id,
            ]);

            $totalExpected = Money::zero();

            foreach ($receivables as $rec) {
                $apt = $rec->appointment;
                $expected = $rec->balance_cents;
                $totalExpected = $totalExpected->plus($expected);

                $rec->update(['insurance_batch_id' => $batch->id]);

                $patientName = $rec->client->name ?? ($apt ? $apt->patient_name : 'Paciente');
                $procedureName = $apt ? $apt->bookable_title : $rec->description;

                InsuranceBatchItem::create([
                    'insurance_batch_id' => $batch->id,
                    'receivable_id' => $rec->id,
                    'appointment_id' => $apt?->id,
                    'guide_number' => $apt?->verification_code,
                    'authorization_code' => null,
                    'patient_name' => $patientName,
                    'procedure_name' => $procedureName,
                    'expected_amount_cents' => $expected,
                    'glosa_amount_cents' => Money::zero(),
                    'paid_amount_cents' => Money::zero(),
                ]);
            }

            $batch->update([
                'total_expected_cents' => $totalExpected,
            ]);

            return $batch->fresh();
        });
    }

    /**
     * Envia o lote de faturamento para análise e liquidação pela operadora do convênio.
     */
    public function submitBatch(InsuranceBatch $batch, ?Carbon $submissionDate = null): InsuranceBatch
    {
        if (! $batch->isDraft()) {
            throw new DomainException('Apenas lotes em digitação (abertos) podem ser enviados.');
        }

        $batch->update([
            'status' => InsuranceBatchStatus::Submitted,
            'submission_date' => $submissionDate ?? today(),
        ]);

        return $batch->fresh();
    }

    /**
     * Registra ou atualiza glosa em uma guia específica do lote.
     */
    public function applyGlosa(
        InsuranceBatchItem $item,
        Money $glosaAmount,
        string $reason
    ): InsuranceBatchItem {
        if ($glosaAmount->isNegative()) {
            throw new InvalidArgumentException('O valor da glosa não pode ser negativo.');
        }

        if ($glosaAmount->greaterThan($item->expected_amount_cents)) {
            throw new InvalidArgumentException(sprintf(
                'Valor da glosa (%s) excede o valor esperado da guia (%s).',
                $glosaAmount->format(),
                $item->expected_amount_cents->format()
            ));
        }

        return DB::transaction(function () use ($item, $glosaAmount, $reason): InsuranceBatchItem {
            $item->update([
                'glosa_amount_cents' => $glosaAmount,
                'glosa_reason' => $reason,
                'glosa_status' => $glosaAmount->isPositive() ? GlosaStatus::Pending : null,
            ]);

            // Recalcula totais do lote
            $batch = $item->batch;
            $totalGlosa = Money::fromCents((int) $batch->items()->sum('glosa_amount_cents'));
            $batch->update(['total_glosa_cents' => $totalGlosa]);

            return $item->fresh();
        });
    }

    /**
     * Registra recurso de glosa contra a operadora.
     */
    public function appealGlosa(InsuranceBatchItem $item, string $appealNotes): InsuranceBatchItem
    {
        if ($item->glosa_amount_cents->isZero()) {
            throw new DomainException('Esta guia não possui glosa registrada para interposição de recurso.');
        }

        $item->update([
            'glosa_status' => GlosaStatus::Appealed,
            'appeal_notes' => $appealNotes,
        ]);

        return $item->fresh();
    }

    /**
     * Realiza a conciliação financeira do lote, efetuando o recebimento líquido e baixando os títulos.
     *
     * @param  array<int, array{item_id: int, paid_cents: int, glosa_cents: int, glosa_status?: string, glosa_reason?: string}>  $reconciledItems
     */
    public function reconcileBatch(
        InsuranceBatch $batch,
        CashAccount $account,
        PaymentMethod $method,
        Carbon $paymentDate,
        array $reconciledItems,
        ?User $user = null
    ): InsuranceBatch {
        return DB::transaction(function () use ($batch, $account, $method, $paymentDate, $reconciledItems, $user): InsuranceBatch {
            /** @var InsuranceBatch $lockedBatch */
            $lockedBatch = InsuranceBatch::where('id', $batch->id)->lockForUpdate()->firstOrFail();

            if ($lockedBatch->isClosed()) {
                throw new DomainException('Este lote já se encontra liquidado ou cancelado.');
            }

            /** @var CashAccount $lockedAccount */
            $lockedAccount = CashAccount::where('id', $account->id)->lockForUpdate()->firstOrFail();

            $totalBatchPaid = Money::zero();
            $totalBatchGlosa = Money::zero();

            foreach ($reconciledItems as $data) {
                /** @var InsuranceBatchItem $item */
                $item = InsuranceBatchItem::where('id', $data['item_id'])->where('insurance_batch_id', $lockedBatch->id)->lockForUpdate()->firstOrFail();

                $paidMoney = Money::fromCents((int) $data['paid_cents']);
                $glosaMoney = Money::fromCents((int) $data['glosa_cents']);
                $glosaStatus = isset($data['glosa_status']) ? GlosaStatus::tryFrom($data['glosa_status']) : null;
                $glosaReason = $data['glosa_reason'] ?? $item->glosa_reason;

                $totalBatchPaid = $totalBatchPaid->plus($paidMoney);
                $totalBatchGlosa = $totalBatchGlosa->plus($glosaMoney);

                $item->update([
                    'paid_amount_cents' => $paidMoney,
                    'glosa_amount_cents' => $glosaMoney,
                    'glosa_status' => $glosaStatus ?? ($glosaMoney->isPositive() ? GlosaStatus::Accepted : null),
                    'glosa_reason' => $glosaReason,
                ]);

                // Baixa o título a receber subjacente
                /** @var Receivable $rec */
                $rec = Receivable::where('id', $item->receivable_id)->lockForUpdate()->firstOrFail();

                if ($paidMoney->isPositive()) {
                    $newPaid = $rec->paid_amount_cents->plus($paidMoney);
                    $newBalance = $rec->final_amount_cents->minus($newPaid);
                    $isFull = $newBalance->isZero() || ($glosaMoney->isPositive() && $newBalance->cents <= $glosaMoney->cents);

                    $payment = Payment::create([
                        'clinic_unit_id' => $lockedBatch->clinic_unit_id,
                        'receivable_id' => $rec->id,
                        'cash_account_id' => $lockedAccount->id,
                        'payment_method_id' => $method->id,
                        'amount_cents' => $paidMoney,
                        'fee_cents' => Money::zero(),
                        'net_amount_cents' => $paidMoney,
                        'payment_date' => $paymentDate->toDateString(),
                        'status' => PaymentStatus::Paid,
                        'received_by_user_id' => $user?->id,
                        'notes' => sprintf('Liquidado no Lote de Convênio %s', $lockedBatch->batch_number),
                    ]);

                    $rec->update([
                        'paid_amount_cents' => $newPaid,
                        'balance_cents' => $isFull ? Money::zero() : $newBalance,
                        'status' => $isFull ? ReceivableStatus::Paid : ReceivableStatus::Partial,
                        'paid_at' => $isFull ? now() : null,
                    ]);

                    if ($rec->appointment) {
                        $rec->appointment->forceFill([
                            'payment_status' => $isFull ? PaymentStatus::Paid : PaymentStatus::Partial,
                        ])->saveQuietly();
                    }

                    app(CommissionService::class)->createCommissionEntryForPayment($payment);
                }

                // Se houver glosa aceita (perda definitiva), ajusta o título para Glosado
                if ($glosaMoney->isPositive() && ($glosaStatus === GlosaStatus::Accepted || $glosaStatus === null)) {
                    if ($rec->balance_cents->cents > 0) {
                        $rec->update([
                            'status' => ReceivableStatus::Disallowed,
                            'notes' => trim(($rec->notes ? $rec->notes."\n" : '').sprintf('Glosa definitiva de %s no lote %s. Motivo: %s', $glosaMoney->format(), $lockedBatch->batch_number, $glosaReason)),
                        ]);
                    }
                }
            }

            // Credita o valor líquido total recebido na conta bancária/caixa
            if ($totalBatchPaid->isPositive()) {
                $lockedAccount->update([
                    'current_balance_cents' => $lockedAccount->current_balance_cents->plus($totalBatchPaid),
                ]);

                // Lança entrada consolidada no livro-caixa
                FinancialTransaction::create([
                    'clinic_unit_id' => $lockedBatch->clinic_unit_id,
                    'cash_account_id' => $lockedAccount->id,
                    'financial_category_id' => null,
                    'type' => TransactionType::Income,
                    'amount_cents' => $totalBatchPaid,
                    'transaction_date' => $paymentDate->toDateString(),
                    'competence_date' => Carbon::parse($lockedBatch->competence.'-01')->toDateString(),
                    'description' => sprintf(
                        'Recebimento de Lote de Convênio (%s - %s) - %d guias',
                        $lockedBatch->convenio->name,
                        $lockedBatch->batch_number,
                        $lockedBatch->total_items
                    ),
                    'created_by_user_id' => $user?->id,
                ]);
            }

            $finalStatus = $totalBatchGlosa->isPositive()
                ? InsuranceBatchStatus::PartiallyGlosado
                : InsuranceBatchStatus::Paid;

            $lockedBatch->update([
                'status' => $finalStatus,
                'payment_date' => $paymentDate,
                'cash_account_id' => $lockedAccount->id,
                'payment_method_id' => $method->id,
                'total_paid_cents' => $totalBatchPaid,
                'total_glosa_cents' => $totalBatchGlosa,
            ]);

            app(FinancialAuditService::class)->record(
                event: 'insurance_batch.reconciled',
                description: sprintf('Conciliação do lote %s — Recebido: %s | Glosa: %s', $lockedBatch->batch_number, $totalBatchPaid->format(), $totalBatchGlosa->format()),
                auditable: $lockedBatch,
                after: [
                    'status' => $finalStatus->value,
                    'total_paid_cents' => $totalBatchPaid->cents,
                    'total_glosa_cents' => $totalBatchGlosa->cents,
                ],
                clinicUnitId: $lockedBatch->clinic_unit_id,
                user: $user
            );

            return $lockedBatch->fresh();
        });
    }

    /**
     * Cancela um lote ainda não liquidado, liberando as guias para novo faturamento.
     */
    public function cancelBatch(InsuranceBatch $batch, string $reason): InsuranceBatch
    {
        if ($batch->isClosed()) {
            throw new DomainException('Lotes já liquidados não podem ser cancelados.');
        }

        return DB::transaction(function () use ($batch, $reason): InsuranceBatch {
            $batch->receivables()->update(['insurance_batch_id' => null]);

            $batch->update([
                'status' => InsuranceBatchStatus::Cancelled,
                'notes' => trim(($batch->notes ? $batch->notes."\n" : '').sprintf('[Cancelado em %s]: %s', now()->format('d/m/Y H:i'), $reason)),
            ]);

            return $batch->fresh();
        });
    }
}
