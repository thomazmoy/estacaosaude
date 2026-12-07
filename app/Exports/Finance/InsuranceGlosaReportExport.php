<?php

declare(strict_types=1);

namespace App\Exports\Finance;

use App\Services\Reports\FinancialAnalyticsService;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InsuranceGlosaReportExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles
{
    public function __construct(
        public Carbon $startDate,
        public Carbon $endDate,
        public ?int $unitId = null,
        public ?int $convenioId = null
    ) {}

    public function headings(): array
    {
        return [
            'Convênio / Operadora',
            'Qtd. Lotes',
            'Faturamento Esperado (R$)',
            'Valor Recebido / Pago (R$)',
            'Glosas Aplicadas (R$)',
            'Taxa de Glosa (%)',
        ];
    }

    /**
     * @return array<int, array<int, string|int>>
     */
    public function array(): array
    {
        $report = app(FinancialAnalyticsService::class)->getInsuranceGlosaReport(
            $this->startDate,
            $this->endDate,
            $this->unitId,
            $this->convenioId
        );

        $rows = [];
        foreach ($report['by_convenio'] as $item) {
            $rows[] = [
                $item['name'],
                $item['batches_count'],
                $item['expected']->format(),
                $item['paid']->format(),
                $item['glosa']->format(),
                number_format($item['glosa_rate'], 1, ',', '.').'%',
            ];
        }

        $rows[] = [
            'TOTAL CONSOLIDADO',
            $report['total_batches'],
            $report['total_expected']->format(),
            $report['total_paid']->format(),
            $report['total_glosa']->format(),
            number_format($report['glosa_rate'], 1, ',', '.').'%',
        ];

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
