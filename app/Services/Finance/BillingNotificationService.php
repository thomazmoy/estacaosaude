<?php

declare(strict_types=1);

namespace App\Services\Finance;

use App\Enums\ReceivableStatus;
use App\Mail\ReceivableReminderMail;
use App\Models\Receivable;
use App\Models\SiteSetting;
use App\Models\User;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;

class BillingNotificationService
{
    public function resolvePatientName(Receivable $receivable): string
    {
        $receivable->loadMissing(['client', 'appointment']);

        return $receivable->client?->name
            ?: ($receivable->appointment?->patient_name ?: 'Paciente');
    }

    public function resolveRecipientPhone(Receivable $receivable): ?string
    {
        $receivable->loadMissing(['client', 'appointment']);

        $raw = $receivable->client?->phone ?: $receivable->appointment?->patient_phone;
        $digits = preg_replace('/\D/', '', (string) ($raw ?? ''));

        if (blank($digits) || strlen((string) $digits) < 10) {
            return null;
        }

        if (strlen((string) $digits) <= 11 && ! str_starts_with((string) $digits, '55')) {
            $digits = '55'.$digits;
        }

        return (string) $digits;
    }

    public function resolveRecipientEmail(Receivable $receivable): ?string
    {
        $receivable->loadMissing(['client', 'appointment']);

        $email = trim((string) ($receivable->client?->email ?: $receivable->appointment?->patient_email));

        return ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) ? $email : null;
    }

    /**
     * Monta link direto para WhatsApp (wa.me, sem API paga) com mensagem discreta (LGPD/CFM: sem expor diagnóstico ou especialidade).
     */
    public function buildWhatsappReminderUrl(Receivable $receivable): ?string
    {
        if (! $receivable->canBePaid()) {
            return null;
        }

        $phone = $this->resolveRecipientPhone($receivable);
        if (! $phone) {
            return null;
        }

        $settings = SiteSetting::current();
        $clinicName = $settings->clinic_name ?: 'Clínica Base';
        $unitName = $receivable->clinicUnit->name ?? $clinicName;
        $patientName = $this->resolvePatientName($receivable);
        $dueDateFormatted = $receivable->due_date->format('d/m/Y');
        $amountFormatted = $receivable->balance_cents->format();
        $titleRef = $receivable->title_number ?: "#{$receivable->id}";

        $isOverdue = $receivable->due_date->lt(today());

        if ($isOverdue) {
            $message = sprintf(
                "Olá %s! Aqui é do setor administrativo da *%s (%s)*.\n\n"
                ."Identificamos um título em aberto referente ao registro *%s*, com vencimento em *%s*, no valor de *%s*.\n\n"
                .'Caso o pagamento já tenha sido efetuado, por gentileza desconsidere esta mensagem. Se precisar de apoio para regularização, estamos à disposição por aqui!',
                $patientName,
                $clinicName,
                $unitName,
                $titleRef,
                $dueDateFormatted,
                $amountFormatted
            );
        } else {
            $message = sprintf(
                "Olá %s! Aqui é da *%s (%s)*.\n\n"
                ."Passando para lembrar do vencimento do seu título *%s* em *%s*, no valor de *%s*.\n\n"
                .'Qualquer dúvida, nossa equipe de atendimento está à disposição!',
                $patientName,
                $clinicName,
                $unitName,
                $titleRef,
                $dueDateFormatted,
                $amountFormatted
            );
        }

        return 'https://wa.me/'.$phone.'?text='.rawurlencode($message);
    }

    /**
     * Enfileira lembrete de vencimento ou cobrança amigável por e-mail via fila `database`.
     */
    public function sendEmailReminder(Receivable $receivable, ?string $email = null, ?User $user = null): string
    {
        if (! $receivable->canBePaid()) {
            throw new DomainException('Apenas títulos em aberto ou pagos parcialmente podem receber lembrete de cobrança.');
        }

        $targetEmail = $email ? trim($email) : $this->resolveRecipientEmail($receivable);
        if (! $targetEmail || ! filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('O paciente não possui um endereço de e-mail válido para envio do lembrete.');
        }

        $isOverdue = $receivable->due_date->lt(today());

        Mail::to($targetEmail)->queue(new ReceivableReminderMail($receivable, $isOverdue));

        $receivable->forceFill([
            'last_reminder_sent_at' => now(),
        ])->saveQuietly();

        app(FinancialAuditService::class)->record(
            event: 'billing.reminder_sent',
            description: sprintf(
                '%s enviado por e-mail (%s) para o título %s (%s)',
                $isOverdue ? 'Aviso de atraso' : 'Lembrete de vencimento',
                $targetEmail,
                $receivable->title_number ?: "#{$receivable->id}",
                $receivable->balance_cents->format()
            ),
            auditable: $receivable,
            after: [
                'recipient_email' => $targetEmail,
                'is_overdue' => $isOverdue,
                'balance_cents' => $receivable->balance_cents->cents,
            ],
            clinicUnitId: $receivable->clinic_unit_id,
            user: $user
        );

        return $targetEmail;
    }

    /**
     * Rotina agendada idempotente: dispara lembretes D-1 (véspera) e D+3 (atraso recente) para títulos particulares.
     */
    public function dispatchScheduledReminders(?Carbon $referenceDate = null): int
    {
        $ref = ($referenceDate ?? today())->copy()->startOfDay();
        $tomorrow = $ref->copy()->addDay()->toDateString();
        $threeDaysAgo = $ref->copy()->subDays(3)->toDateString();

        $candidates = Receivable::withoutGlobalScopes()
            ->with(['client', 'appointment', 'clinicUnit'])
            ->whereNull('convenio_id')
            ->whereIn('status', [ReceivableStatus::Open, ReceivableStatus::Partial])
            ->where(function ($query) use ($tomorrow, $threeDaysAgo): void {
                $query->whereDate('due_date', $tomorrow)
                    ->orWhereDate('due_date', $threeDaysAgo);
            })
            ->where(function ($query) use ($ref): void {
                $query->whereNull('last_reminder_sent_at')
                    ->orWhereDate('last_reminder_sent_at', '<', $ref->toDateString());
            })
            ->get();

        $sentCount = 0;

        foreach ($candidates as $receivable) {
            $email = $this->resolveRecipientEmail($receivable);
            if (! $email) {
                continue;
            }

            $this->sendEmailReminder($receivable, $email);
            $sentCount++;
        }

        return $sentCount;
    }
}
