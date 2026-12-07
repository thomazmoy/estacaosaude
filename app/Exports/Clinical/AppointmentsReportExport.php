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

class AppointmentsReportExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles
{
    public function __construct(
        public Carbon $startDate,
        public Carbon $endDate,
        public ?int $unitId = null,
        public ?int $professionalId = null,
        public ?string $bookableType = null,
        public ?int $convenioId = null
    ) {}

    public function headings(): array
    {
        return [
            'Profissional',
            'CRM / Registro',
            'Especialidade',
            'Total Agendado',
            'Realizados',
            'Faltas (No-Show)',
            'Cancelados',
            'Total Faturado (R$)',
        ];
    }

    /**
     * @return array<int, array<int, string|int>>
     */
    public function array(): array
    {
        $summary = app(ClinicalReportService::class)->getAppointmentsSummary(
            $this->startDate,
            $this->endDate,
            $this->unitId,
            $this->professionalId,
            $this->bookableType,
            $this->convenioId
        );

        $rows = [];
        foreach ($summary['by_professional'] as $item) {
            $rows[] = [
                $item['name'],
                $item['crm'] ?? '—',
                $item['specialty'],
                $item['total'],
                $item['completed'],
                $item['no_show'],
                $item['cancelled'],
                $item['billed']->format(),
            ];
        }

        // Linha de Total Geral
        $rows[] = [
            'TOTAL GERAL',
            '',
            '',
            $summary['total'],
            $summary['completed_count'],
            $summary['no_show_count'],
            $summary['cancelled_count'],
            $summary['total_billed']->format(),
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
