<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\Finance\PaymentReceiptService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FinanceReceiptController extends Controller
{
    /**
     * Exibe versão HTML limpa pronta para impressão em balcão/recepção.
     */
    public function print(Payment $payment, PaymentReceiptService $receiptService): View
    {
        Gate::authorize('view', $payment->receivable);

        return view('reports.finance.payment-receipt-print', [
            'receipt' => $receiptService->buildReceiptData($payment),
            'payment' => $payment,
        ]);
    }

    /**
     * Faz o download do recibo em PDF (DomPDF).
     */
    public function pdf(Payment $payment, PaymentReceiptService $receiptService): Response
    {
        Gate::authorize('view', $payment->receivable);

        $pdf = $receiptService->generatePdf($payment);
        $filename = sprintf('recibo-%s.pdf', strtolower($receiptService->receiptNumber($payment)));

        return $pdf->download($filename);
    }
}
