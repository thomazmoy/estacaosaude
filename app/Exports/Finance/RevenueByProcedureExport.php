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

class RevenueByProcedureExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles
{
    public function __construct(
        public Carbon $startDate,
        public Carbon $endDate,
        public ?int $unitId = null,
        public ?string $bookableType = null
    ) {}

    public function headings(): array
    {
        return [
            'Categoria',
            'Procedimento / Serviço',
            'Qtd. Realizada',
            'Receita Bruta (R$)',
            'Descontos (R$)',
            'Receita Líquida (R$)',
            'Ticket Médio (R$)',
            '% Faturamento',
        ];
    }

    /**
     * @return array<int, array<int, string|int>>
     */
    public function array(): array
    {
        $report = app(FinancialAnalyticsService::class)->getProcedureRevenueReport(
            $this->startDate,
            $this->endDate,
            $this->unitId,
            $this->bookableType
        );

        $rows = [];
        foreach ($report['procedures'] as $proc) {
            $rows[] = [
                ucfirst($proc['type']),
                $proc['title'],
                $proc['count'],
                $proc['gross']->format(),
                $proc['discounts']->format(),
                $proc['net']->format(),
                $proc['avg_ticket']->format(),
                number_format($proc['percentage'], 1, ',', '.').'%',
            ];
        }

        $rows[] = [
            'TOTAL CONSOLIDADO',
            '',
            $report['total_count'],
            $report['gross_revenue']->format(),
            $report['total_discounts']->format(),
            $report['net_revenue']->format(),
            $report['average_ticket']->format(),
            '100,0%',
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
