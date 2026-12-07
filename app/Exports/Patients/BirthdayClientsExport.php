<?php

declare(strict_types=1);

namespace App\Exports\Patients;

use App\Services\Reports\PatientAnalyticsService;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BirthdayClientsExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles
{
    public function __construct(
        public int $month,
        public ?int $unitId = null
    ) {}

    public function headings(): array
    {
        return [
            'Dia Aniversário',
            'Paciente',
            'Idade a Completar',
            'Telefone',
            'E-mail',
            'Bairro',
            'Cidade',
        ];
    }

    /**
     * @return array<int, array<int, string|int>>
     */
    public function array(): array
    {
        $report = app(PatientAnalyticsService::class)->getBirthdayClientsReport(
            $this->month,
            $this->unitId
        );

        $rows = [];
        foreach ($report['clients'] as $c) {
            $rows[] = [
                str_pad((string) $c['day'], 2, '0', STR_PAD_LEFT).'/'.str_pad((string) $this->month, 2, '0', STR_PAD_LEFT),
                $c['name'],
                $c['age_turning'].' anos',
                $c['phone'],
                $c['email'],
                $c['neighborhood'],
                $c['city'],
            ];
        }

        $rows[] = [
            'TOTAL ANIVERSARIANTES DO MÊS',
            "{$report['total_birthdays']} pacientes",
            '',
            '',
            '',
            '',
            '',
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
