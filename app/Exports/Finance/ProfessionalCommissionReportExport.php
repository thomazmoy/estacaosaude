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

class ProfessionalCommissionReportExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles
{
    public function __construct(
        public Carbon $startDate,
        public Carbon $endDate,
        public ?int $unitId = null,
        public ?int $professionalId = null
    ) {}

    public function headings(): array
    {
        return [
            'Profissional',
            'CRM',
            'Especialidade',
            'Qtd. Procedimentos',
            'Base Faturada (R$)',
            'Comissão Total (R$)',
            'Comissão Paga (R$)',
            'Comissão Pendente (R$)',
        ];
    }

    /**
     * @return array<int, array<int, string|int>>
     */
    public function array(): array
    {
        $report = app(FinancialAnalyticsService::class)->getCommissionAnalyticsReport(
            $this->startDate,
            $this->endDate,
            $this->unitId,
            $this->professionalId
        );

        $rows = [];
        foreach ($report['by_professional'] as $item) {
            $rows[] = [
                $item['name'],
                $item['crm'],
                $item['specialty'],
                $item['count'],
                $item['base']->format(),
                $item['commission']->format(),
                $item['paid']->format(),
                $item['pending']->format(),
            ];
        }

        $rows[] = [
            'TOTAL GERAL',
            '',
            '',
            $report['total_entries'],
            $report['total_base']->format(),
            $report['total_commission']->format(),
            $report['total_paid']->format(),
            $report['total_pending']->format(),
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
