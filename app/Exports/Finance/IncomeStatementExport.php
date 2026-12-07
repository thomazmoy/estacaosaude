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

class IncomeStatementExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles
{
    public function __construct(
        public Carbon $startDate,
        public Carbon $endDate,
        public ?int $unitId = null
    ) {}

    public function headings(): array
    {
        return [
            'Classificação / Conta',
            'Valor (R$)',
            '% Margem / Representatividade',
        ];
    }

    /**
     * @return array<int, array<int, string>>
     */
    public function array(): array
    {
        $dre = app(FinancialReportService::class)->getIncomeStatement(
            $this->startDate,
            $this->endDate,
            $this->unitId
        );

        $rows = [];

        // 1. Receita Bruta
        $rows[] = ['1. RECEITA OPERACIONAL BRUTA', '', ''];
        foreach ($dre['gross_revenues'] as $category => $amount) {
            $pct = $dre['total_gross_revenue']->isPositive()
                ? number_format(($amount->cents / $dre['total_gross_revenue']->cents) * 100, 1, ',', '.').'%'
                : '0,0%';
            $rows[] = ["  (+) {$category}", $amount->format(), $pct];
        }
        $rows[] = ['(=) TOTAL DA RECEITA BRUTA', $dre['total_gross_revenue']->format(), '100,0%'];
        $rows[] = ['', '', ''];

        // 2. Deduções
        $rows[] = ['2. DEDUÇÕES DA RECEITA BRUTA', '', ''];
        foreach ($dre['deductions'] as $label => $amount) {
            $pct = $dre['total_gross_revenue']->isPositive()
                ? number_format(($amount->cents / $dre['total_gross_revenue']->cents) * 100, 1, ',', '.').'%'
                : '0,0%';
            $rows[] = ["  (-) {$label}", $amount->format(), $pct];
        }
        $rows[] = ['(=) TOTAL DE DEDUÇÕES', $dre['total_deductions']->format(), ''];
        $rows[] = ['', '', ''];

        // 3. Receita Líquida
        $netPct = $dre['total_gross_revenue']->isPositive()
            ? number_format(($dre['net_revenue']->cents / $dre['total_gross_revenue']->cents) * 100, 1, ',', '.').'%'
            : '0,0%';
        $rows[] = ['3. (=) RECEITA OPERACIONAL LÍQUIDA', $dre['net_revenue']->format(), $netPct];
        $rows[] = ['', '', ''];

        // 4. Despesas Operacionais
        $rows[] = ['4. CUSTOS E DESPESAS OPERACIONAIS', '', ''];
        foreach ($dre['operating_expenses'] as $category => $amount) {
            $pct = $dre['net_revenue']->isPositive()
                ? number_format(($amount->cents / $dre['net_revenue']->cents) * 100, 1, ',', '.').'%'
                : '0,0%';
            $rows[] = ["  (-) {$category}", $amount->format(), $pct];
        }
        $rows[] = ['(=) TOTAL DE DESPESAS OPERACIONAIS', $dre['total_expenses']->format(), ''];
        $rows[] = ['', '', ''];

        // 5. Resultado Líquido
        $resultLabel = $dre['operating_result']->cents >= 0
            ? '5. (=) RESULTADO OPERACIONAL LÍQUIDO (LUCRO)'
            : '5. (=) RESULTADO OPERACIONAL LÍQUIDO (PREJUÍZO)';

        $rows[] = [
            $resultLabel,
            $dre['operating_result']->format(),
            number_format($dre['operating_margin'], 1, ',', '.').'%',
        ];

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
