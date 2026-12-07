<?php

declare(strict_types=1);

namespace App\Services\Finance;

use App\Enums\AppointmentStatus;
use App\Enums\PaymentStatus;
use App\Enums\ReceivableStatus;
use App\Enums\TransactionType;
use App\Models\Appointment;
use App\Models\CashAccount;
use App\Models\Combo;
use App\Models\Consultation;
use App\Models\Dentistry;
use App\Models\Exam;
use App\Models\FinancialCategory;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Receivable;
use App\Models\SiteSetting;
use App\Models\Therapy;
use App\Models\User;
use App\Support\Money;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class DepositService
{
    /**
     * Calcula o valor do sinal para um atendimento, considerando sobrescritas por procedimento e regras globais.
     */
    public function calculateDeposit(Model|string $bookable, int|SiteSetting|null $bookableIdOrSettings = null, ?SiteSetting $settings = null): Money
    {
        if ($bookable instanceof Model) {
            $model = $bookable;
            $settings = $bookableIdOrSettings instanceof SiteSetting ? $bookableIdOrSettings : ($settings ?? SiteSetting::current());
        } else {
            $settings = $settings ?? ($bookableIdOrSettings instanceof SiteSetting ? $bookableIdOrSettings : SiteSetting::current());
            $bookableId = is_int($bookableIdOrSettings) ? $bookableIdOrSettings : 0;
            /** @var Model|null $model */
            $model = match ($bookable) {
                'consultation' => Consultation::find($bookableId),
                'exam' => Exam::find($bookableId),
                'combo' => Combo::find($bookableId),
                'therapy' => Therapy::find($bookableId),
                'dentistry' => Dentistry::find($bookableId),
                default => null,
            };
        }

        if (! ($settings->deposit_enabled ?? false)) {
            return Money::zero();
        }

        if ($model) {
            $customDeposit = $model->getAttribute('deposit_amount');
            if (filled($customDeposit) && (float) $customDeposit > 0) {
                return Money::fromDecimal((float) $customDeposit);
            }
        }

        $globalAmount = (float) ($settings->deposit_amount ?? 0.0);
        if ($globalAmount <= 0) {
            return Money::zero();
        }

        if ($settings->deposit_type === 'percentage') {
            $price = (float) ($model?->getAttribute('price') ?? 0.0);
            $priceMoney = Money::fromDecimal($price);

            return $priceMoney->percentage($globalAmount);
        }

        return Money::fromDecimal($globalAmount);
    }

    /**
     * Calcula o prazo de expiração para o pagamento do sinal, respeitando o limite do início do atendimento.
     */
    public function calculateExpiration(Carbon $startsAt, ?SiteSetting $settings = null): Carbon
    {
        $settings ??= SiteSetting::current();
        $hours = (int) ($settings->deposit_expiration_hours ?? 24);

        $expiration = now()->addHours($hours);

        // Se o agendamento for em menos de 24h, o prazo é encurtado para terminar antes do atendimento
        if ($expiration->gte($startsAt)) {
            $capped = $startsAt->copy()->subMinutes(15);

            return $capped->isFuture() ? $capped : $startsAt->copy();
        }

        return $expiration;
    }

    /**
     * Confirma o recebimento do sinal pela recepção, gerando o pagamento e abatimento futuro.
     */
    public function confirmDeposit(
        Appointment $appointment,
        CashAccount $account,
        PaymentMethod $method,
        DateTimeInterface|string|null $paymentDate = null,
        ?string $notes = null,
        ?User $user = null
    ): Payment {
        $paymentDate ??= now();

        return DB::transaction(function () use ($appointment, $account, $method, $paymentDate, $notes, $user): Payment {
            /** @var Appointment $lockedAppointment */
            $lockedAppointment = Appointment::where('id', $appointment->id)->lockForUpdate()->firstOrFail();

            if ($lockedAppointment->deposit_status === 'paid') {
                throw new InvalidArgumentException('O sinal deste agendamento já foi confirmado anteriormente.');
            }

            $depositAmount = $lockedAppointment->deposit_amount_cents;
            if (! $depositAmount->isPositive()) {
                throw new InvalidArgumentException('Este agendamento não possui valor de sinal a ser pago.');
            }

            $unitId = $lockedAppointment->clinic_unit_id ?? $account->clinic_unit_id;
            $categoryId = FinancialCategory::where('name', 'Outras Receitas')->value('id')
                ?? FinancialCategory::where('type', TransactionType::Income)->value('id');

            // Cria o título financeiro do sinal
            $receivable = Receivable::create([
                'clinic_unit_id' => $unitId,
                'client_id' => $lockedAppointment->client_id,
                'appointment_id' => $lockedAppointment->id,
                'financial_category_id' => $categoryId,
                'title_number' => sprintf('SIN-U%d-%s-%s', $unitId, now()->format('Ym'), strtoupper(bin2hex(random_bytes(3)))),
                'description' => sprintf(
                    'Sinal de Agendamento #%s - %s (%s)',
                    $lockedAppointment->verification_code ?: $lockedAppointment->id,
                    $lockedAppointment->bookable_title,
                    $lockedAppointment->patient_name
                ),
                'due_date' => now()->toDateString(),
                'original_amount_cents' => $depositAmount,
                'discount_cents' => Money::zero(),
                'interest_cents' => Money::zero(),
                'fine_cents' => Money::zero(),
                'final_amount_cents' => $depositAmount,
                'paid_amount_cents' => Money::zero(),
                'balance_cents' => $depositAmount,
                'status' => ReceivableStatus::Open,
                'created_by_user_id' => $user?->id,
            ]);

            // Realiza a baixa do sinal através do ReceivableService
            $payment = app(ReceivableService::class)->receive(
                receivable: $receivable,
                amount: $depositAmount,
                account: $account,
                method: $method,
                paymentDate: $paymentDate,
                notes: $notes ?: 'Confirmação de Sinal de Agendamento',
                user: $user
            );

            // Atualiza o status do agendamento para Confirmado
            $lockedAppointment->forceFill([
                'status' => AppointmentStatus::Confirmed,
                'deposit_status' => 'paid',
                'deposit_paid_at' => now(),
                'deposit_payment_id' => $payment->id,
                'payment_status' => PaymentStatus::Partial,
            ])->saveQuietly();

            return $payment;
        });
    }

    /**
     * Processa o cancelamento de um agendamento aplicando as regras de reembolso ou retenção do sinal.
     *
     * @return array{refunded: bool, message: string}
     */
    public function processCancellation(
        Appointment $appointment,
        string $reason,
        bool $isClinicInitiative = false,
        ?User $user = null
    ): array {
        return DB::transaction(function () use ($appointment, $reason, $isClinicInitiative, $user): array {
            /** @var Appointment $lockedAppointment */
            $lockedAppointment = Appointment::where('id', $appointment->id)->lockForUpdate()->firstOrFail();

            if ($lockedAppointment->deposit_status !== 'paid' || ! $lockedAppointment->depositPayment) {
                $lockedAppointment->forceFill([
                    'status' => AppointmentStatus::Cancelled,
                    'notes' => trim(($lockedAppointment->notes ?? '')."\nCancelado: ".$reason),
                ])->saveQuietly();

                return [
                    'refunded' => false,
                    'message' => 'Agendamento cancelado com sucesso.',
                ];
            }

            $settings = SiteSetting::current();
            $refundLimitHours = (int) ($settings->deposit_refund_hours_limit ?? 24);

            $startsAt = $lockedAppointment->starts_at ?? now();
            $hoursUntilAppointment = now()->diffInHours($startsAt, false);

            // Regra: Iniciativa da clínica ou cancelamento com antecedência >= limite => 100% Reembolso
            if ($isClinicInitiative || $hoursUntilAppointment >= $refundLimitHours) {
                app(ReceivableService::class)->refund(
                    payment: $lockedAppointment->depositPayment,
                    reason: "Reembolso integral do sinal (cancelamento): {$reason}",
                    user: $user
                );

                $lockedAppointment->forceFill([
                    'status' => AppointmentStatus::Cancelled,
                    'deposit_status' => 'refunded',
                    'deposit_refunded_at' => now(),
                    'deposit_refund_reason' => $reason,
                    'notes' => trim(($lockedAppointment->notes ?? '')."\nCancelado com reembolso de 100% do sinal: ".$reason),
                ])->saveQuietly();

                return [
                    'refunded' => true,
                    'eligible_for_refund' => true,
                    'message' => 'Agendamento cancelado e sinal de 100% estornado com sucesso no caixa.',
                ];
            }

            // Cancelamento tardio (< 24h) por parte do paciente: sinal retido (forfeited)
            $lockedAppointment->forceFill([
                'status' => AppointmentStatus::Cancelled,
                'deposit_status' => 'forfeited',
                'deposit_refund_reason' => 'Cancelamento com menos de 24h de antecedência. Sinal retido conforme regulamento.',
                'notes' => trim(($lockedAppointment->notes ?? '')."\nCancelado tardiamente: sinal retido conforme regulamento. Motivo: ".$reason),
            ])->saveQuietly();

            return [
                'refunded' => false,
                'eligible_for_refund' => false,
                'message' => 'Agendamento cancelado. O valor do sinal foi retido conforme as regras de cancelamento em menos de 24h.',
            ];
        });
    }

    /**
     * Cancela automaticamente reservas que estavam aguardando pagamento de sinal e cujo prazo expirou.
     */
    public function expireUnpaidDeposits(): int
    {
        $expiredList = Appointment::query()
            ->where('status', AppointmentStatus::AwaitingDeposit)
            ->where('deposit_expires_at', '<=', now())
            ->get();

        $count = 0;
        foreach ($expiredList as $appointment) {
            $appointment->forceFill([
                'status' => AppointmentStatus::Cancelled,
                'deposit_status' => 'expired',
                'notes' => trim(($appointment->notes ?? '')."\nCancelado automaticamente: o prazo de 24h para pagamento do sinal expirou."),
            ])->saveQuietly();
            $count++;
        }

        return $count;
    }
}
