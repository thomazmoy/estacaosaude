<?php

declare(strict_types=1);

namespace App\Exports\Patients;

use App\Services\Reports\PatientAnalyticsService;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BenefitCardSubscriptionsReportExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles
{
    public function __construct(
        public Carbon $startDate,
        public Carbon $endDate,
        public ?int $unitId = null
    ) {}

    public function headings(): array
    {
        return [
            'Plano do Clube',
            'Assinaturas Ativas',
            'Receita Recorrente Mensal - MRR (R$)',
            '% do MRR Total',
        ];
    }

    /**
     * @return array<int, array<int, string|int>>
     */
    public function array(): array
    {
        $report = app(PatientAnalyticsService::class)->getBenefitCardMRRReport(
            $this->startDate,
            $this->endDate,
            $this->unitId
        );

        $rows = [];
        foreach ($report['by_plan'] as $item) {
            $rows[] = [
                $item['name'],
                $item['active_count'],
                $item['mrr']->format(),
                number_format($item['percentage'], 1, ',', '.').'%',
            ];
        }

        $rows[] = [
            'TOTAL CONSOLIDADO',
            $report['total_active'],
            $report['total_mrr']->format(),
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
