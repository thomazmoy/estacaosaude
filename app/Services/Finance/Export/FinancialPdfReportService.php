<?php

declare(strict_types=1);

namespace App\Services\Finance\Export;

use App\Models\ClinicUnit;
use App\Services\Finance\FinancialReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class FinancialPdfReportService
{
    /**
     * Gera o PDF formatado do DRE Gerencial.
     */
    public function generateIncomeStatementPdf(Carbon $startDate, Carbon $endDate, ?int $unitId = null): \Barryvdh\DomPDF\PDF
    {
        $unit = $unitId ? ClinicUnit::find($unitId) : null;
        $dre = app(FinancialReportService::class)->getIncomeStatement($startDate, $endDate, $unitId);

        return Pdf::loadView('reports.finance.income-statement-pdf', [
            'unit' => $unit,
            'dre' => $dre,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'emittedAt' => now(),
            'emittedBy' => auth()->user(),
        ])->setPaper('a4', 'portrait');
    }
}
