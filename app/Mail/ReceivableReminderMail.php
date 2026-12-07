<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Receivable;
use App\Models\SiteSetting;
use App\Services\Finance\BillingNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReceivableReminderMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Receivable $receivable,
        public bool $isOverdue = false
    ) {}

    public function envelope(): Envelope
    {
        $clinicName = SiteSetting::current()->clinic_name ?: 'Clínica Base';
        $prefix = $this->isOverdue ? 'Aviso de Título em Aberto' : 'Lembrete de Vencimento';

        return new Envelope(
            subject: sprintf('%s — %s', $prefix, $clinicName),
        );
    }

    public function content(): Content
    {
        $settings = SiteSetting::current();
        $patientName = app(BillingNotificationService::class)->resolvePatientName($this->receivable);

        return new Content(
            view: 'emails.finance.receivable-reminder',
            with: [
                'clinicName' => $settings->clinic_name ?: 'Clínica Base',
                'unitName' => $this->receivable->clinicUnit->name ?? 'Unidade Principal',
                'unitPhone' => $this->receivable->clinicUnit->phone ?? $settings->phone,
                'patientName' => $patientName,
                'titleNumber' => $this->receivable->title_number ?: "#{$this->receivable->id}",
                'dueDate' => $this->receivable->due_date->format('d/m/Y'),
                'balanceFormatted' => $this->receivable->balance_cents->format(),
                'isOverdue' => $this->isOverdue,
            ],
        );
    }
}
