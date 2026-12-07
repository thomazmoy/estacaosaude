<?php

declare(strict_types=1);

namespace App\Services\Finance;

use App\Mail\PaymentReceiptMail;
use App\Models\Payment;
use App\Models\SiteSetting;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdfInstance;
use DomainException;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;

class PaymentReceiptService
{
    /**
     * Gera o número sequencial padronizado do recibo de pagamento.
     */
    public function receiptNumber(Payment $payment): string
    {
        return sprintf(
            'REC-U%d-%s-%05d',
            $payment->clinic_unit_id,
            $payment->payment_date->format('Ymd'),
            $payment->id
        );
    }

    /**
     * Mascara o CPF em conformidade com o princípio de minimização de dados da LGPD.
     */
    public function maskCpf(?string $cpf): ?string
    {
        if (blank($cpf)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', (string) $cpf);
        if (! $digits || strlen($digits) !== 11) {
            return null;
        }

        return sprintf('***.%s.%s-**', substr($digits, 3, 3), substr($digits, 6, 3));
    }

    /**
     * Consolida os dados estruturados do comprovante/recibo para PDF e impressão em balcão.
     *
     * @return array{
     *     receipt_number: string,
     *     clinic_name: string,
     *     unit_name: string,
     *     unit_address: string|null,
     *     unit_phone: string|null,
     *     patient_name: string,
     *     patient_cpf_masked: string|null,
     *     description: string,
     *     title_number: string,
     *     installment_label: string,
     *     payment_method: string,
     *     payment_date: string,
     *     amount_formatted: string,
     *     is_refunded: bool,
     *     received_by: string,
     *     verification_hash: string,
     *     emitted_at: string
     * }
     */
    public function buildReceiptData(Payment $payment): array
    {
        $payment->loadMissing(['clinicUnit', 'receivable.client', 'receivable.appointment', 'paymentMethod', 'receivedByUser']);

        $settings = SiteSetting::current();
        $receivable = $payment->receivable;
        $client = $receivable->client;
        $appointment = $receivable->appointment;

        $patientName = $client->name
            ?? $appointment->patient_name
            ?? 'Paciente Particular';

        $installmentLabel = $receivable->total_installments > 1
            ? sprintf('Parcela %d/%d', $receivable->installment_number, $receivable->total_installments)
            : 'À vista / Parcela única';

        $verificationHash = strtoupper(substr(hash(
            'sha256',
            sprintf('rec-%d-%d-%s', $payment->id, $payment->amount_cents->cents, (string) $payment->created_at)
        ), 0, 12));

        return [
            'receipt_number' => $this->receiptNumber($payment),
            'clinic_name' => $settings->clinic_name ?: 'Clínica Base',
            'unit_name' => $payment->clinicUnit->name ?? 'Unidade Matriz',
            'unit_address' => $payment->clinicUnit->address_full ?? $settings->address_full,
            'unit_phone' => $payment->clinicUnit->phone ?? $settings->phone,
            'patient_name' => $patientName,
            'patient_cpf_masked' => $this->maskCpf($client?->cpf),
            'description' => $receivable->description,
            'title_number' => $receivable->title_number ?: "#{$receivable->id}",
            'installment_label' => $installmentLabel,
            'payment_method' => $payment->paymentMethod->name ?? 'Não informado',
            'payment_date' => $payment->payment_date->format('d/m/Y'),
            'amount_formatted' => $payment->amount_cents->format(),
            'is_refunded' => $payment->isRefunded(),
            'received_by' => $payment->receivedByUser->name ?? 'Atendimento / Recepção',
            'verification_hash' => $verificationHash,
            'emitted_at' => now()->format('d/m/Y H:i'),
        ];
    }

    /**
     * Gera o documento PDF do recibo via DomPDF.
     */
    public function generatePdf(Payment $payment): DomPdfInstance
    {
        $data = $this->buildReceiptData($payment);

        return Pdf::loadView('reports.finance.payment-receipt-pdf', [
            'receipt' => $data,
            'payment' => $payment,
        ])->setPaper('a4', 'portrait');
    }

    /**
     * Enfileira o envio do recibo por e-mail usando a fila `database` e registra auditoria.
     */
    public function sendByEmail(Payment $payment, ?string $email = null, ?User $user = null): string
    {
        if ($payment->isRefunded()) {
            throw new DomainException('Não é possível enviar recibo de um pagamento estornado.');
        }

        $payment->loadMissing(['receivable.client', 'receivable.appointment']);

        $targetEmail = trim((string) ($email
            ?: $payment->receivable->client?->email
            ?: $payment->receivable->appointment?->patient_email));

        if ($targetEmail === '' || ! filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('O paciente não possui um endereço de e-mail válido cadastrado.');
        }

        Mail::to($targetEmail)->queue(new PaymentReceiptMail($payment));

        app(FinancialAuditService::class)->record(
            event: 'receipt.emailed',
            description: sprintf('Recibo %s (%s) enfileirado para %s', $this->receiptNumber($payment), $payment->amount_cents->format(), $targetEmail),
            auditable: $payment,
            after: [
                'receipt_number' => $this->receiptNumber($payment),
                'recipient_email' => $targetEmail,
                'amount_cents' => $payment->amount_cents->cents,
            ],
            clinicUnitId: $payment->clinic_unit_id,
            user: $user
        );

        return $targetEmail;
    }
}
