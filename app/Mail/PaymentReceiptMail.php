<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Payment;
use App\Services\Finance\PaymentReceiptService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Payment $payment) {}

    public function envelope(): Envelope
    {
        $receipt = app(PaymentReceiptService::class)->buildReceiptData($this->payment);

        return new Envelope(
            subject: sprintf('Comprovante de Pagamento %s — %s', $receipt['receipt_number'], $receipt['clinic_name']),
        );
    }

    public function content(): Content
    {
        $receipt = app(PaymentReceiptService::class)->buildReceiptData($this->payment);

        return new Content(
            view: 'emails.finance.payment-receipt',
            with: [
                'receipt' => $receipt,
            ],
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        $service = app(PaymentReceiptService::class);
        $number = $service->receiptNumber($this->payment);

        return [
            Attachment::fromData(
                fn (): string => $service->generatePdf($this->payment)->output(),
                "recibo-{$number}.pdf"
            )->withMime('application/pdf'),
        ];
    }
}
