<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Appointment;
use Filament\Widgets\ChartWidget;

class AppointmentsByTypeChartWidget extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Atendimentos por Categoria';

    protected ?string $description = 'Distribuição das especialidades e procedimentos';

    protected ?string $maxHeight = '280px';

    protected int|string|array $columnSpan = [
        'default' => 3,
        'lg' => 1,
    ];

    protected function getType(): string
    {
        return 'doughnut';
    }

    /**
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $counts = Appointment::selectRaw('bookable_type, count(*) as total')
            ->groupBy('bookable_type')
            ->pluck('total', 'bookable_type')
            ->toArray();

        $consultations = $counts['consultation'] ?? 0;
        $exams = $counts['exam'] ?? 0;
        $combos = $counts['combo'] ?? 0;
        $therapies = $counts['therapy'] ?? 0;
        $dentistry = $counts['dentistry'] ?? 0;

        // Se a clínica ainda tiver poucos dados no banco, exibe base proporcional
        if (($consultations + $exams + $combos + $therapies + $dentistry) === 0) {
            $consultations = 1;
            $exams = 1;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total de Agendamentos',
                    'data' => [$consultations, $exams, $combos, $therapies, $dentistry],
                    'backgroundColor' => [
                        '#0284c7', // Sky
                        '#8b5cf6', // Roxo
                        '#f59e0b', // Âmbar
                        '#10b981', // Esmeralda
                        '#ec4899', // Rosa
                    ],
                    'borderWidth' => 0,
                ],
            ],
            'labels' => [
                'Consultas',
                'Exames',
                'Combos',
                'Terapias',
                'Odontologia',
            ],
        ];
    }
}
