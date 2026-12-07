<?php

declare(strict_types=1);

namespace App\Exports\Clinical;

use App\Services\Reports\ClinicalReportService;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class NoShowReportExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles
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
            'Data / Hora',
            'Paciente',
            'Telefone',
            'Unidade',
            'Profissional',
            'Procedimento',
            'Tipo (Convênio / Particular)',
            'Valor Estimado Perdido (R$)',
        ];
    }

    /**
     * @return array<int, array<int, string>>
     */
    public function array(): array
    {
        $report = app(ClinicalReportService::class)->getNoShowReport(
            $this->startDate,
            $this->endDate,
            $this->unitId,
            $this->professionalId
        );

        $rows = [];
        foreach ($report['no_shows'] as $apt) {
            $rows[] = [
                $apt->starts_at ? $apt->starts_at->format('d/m/Y H:i') : '—',
                $apt->patient_name,
                $apt->patient_phone ?: 'Sem telefone',
                $apt->clinicUnit?->name ?? '—',
                $apt->professional_name ?? ($apt->professional?->teamMember?->name ?? '—'),
                $apt->bookable_title ?? $apt->bookable_type,
                $apt->convenio ? $apt->convenio->name : 'Particular',
                $apt->final_price_cents ? $apt->final_price_cents->format() : 'R$ 0,00',
            ];
        }

        $rows[] = [
            'TOTAL DE PERDA ESTIMADA',
            '',
            '',
            '',
            '',
            '',
            "{$report['no_show_count']} faltas",
            $report['lost_revenue']->format(),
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
