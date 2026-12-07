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

class AgingReceivablesExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles
{
    public function __construct(
        public ?int $unitId = null,
        public ?Carbon $referenceDate = null
    ) {}

    public function headings(): array
    {
        return [
            'Nº Título',
            'Paciente / Sacado',
            'CPF',
            'Telefone',
            'Unidade',
            'Data Vencimento',
            'Dias em Atraso',
            'Valor Original (R$)',
            'Saldo Devedor (R$)',
        ];
    }

    /**
     * @return array<int, array<int, string|int>>
     */
    public function array(): array
    {
        $report = app(FinancialAnalyticsService::class)->getAgingReceivablesReport(
            $this->unitId,
            $this->referenceDate
        );

        $rows = [];
        foreach ($report['overdue_receivables'] as $item) {
            $rows[] = [
                $item['title_number'],
                $item['client_name'],
                $item['client_cpf'],
                $item['client_phone'],
                $item['unit_name'],
                $item['due_date']->format('d/m/Y'),
                $item['days_overdue'],
                $item['original_amount']->format(),
                $item['balance']->format(),
            ];
        }

        // Linha de total
        $rows[] = [
            'TOTAL VENCIDO EM ATRASO',
            '',
            '',
            '',
            '',
            '',
            "{$report['overdue_titles_count']} títulos",
            '',
            $report['total_overdue_cents']->format(),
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
