<?php

declare(strict_types=1);

namespace App\Exports\Finance;

use App\Services\Finance\FinancialReportService;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RevenueByProfessionalExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles
{
    public function __construct(
        public Carbon $startDate,
        public Carbon $endDate,
        public ?int $unitId = null
    ) {}

    public function headings(): array
    {
        return [
            'Profissional',
            'CRM / Registro',
            'Especialidade',
            'Qtd. Atendimentos',
            'Total Faturado (R$)',
            'Comissão Repassada (R$)',
            'Receita Clínica Líquida (R$)',
        ];
    }

    /**
     * @return array<int, array<int, string|int>>
     */
    public function array(): array
    {
        $data = app(FinancialReportService::class)->getRevenueByProfessional(
            $this->startDate,
            $this->endDate,
            $this->unitId
        );

        $rows = [];
        foreach ($data as $item) {
            $rows[] = [
                $item['name'],
                $item['crm'] ?? '—',
                $item['specialty'] ?? '—',
                $item['appointments_count'],
                $item['total_billed']->format(),
                $item['total_commission']->format(),
                $item['net_clinic_revenue']->format(),
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
