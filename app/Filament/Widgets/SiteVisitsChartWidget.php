<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\SiteVisit;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class SiteVisitsChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Acessos ao Site Institucional';

    protected ?string $description = 'Visualizações de página e visitantes únicos em tempo real';

    public ?string $filter = '1m';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '240px';

    protected function getType(): string
    {
        return 'line';
    }

    /**
     * @return array<string, string>
     */
    protected function getFilters(): ?array
    {
        return [
            '1m' => '1 mês',
            '3m' => '3 meses',
            '6m' => '6 meses',
            '1y' => 'Ano',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $filter = $this->filter ?? '1m';

        return match ($filter) {
            '3m' => $this->getThreeMonthsData(),
            '6m' => $this->getSixMonthsData(),
            '1y' => $this->getOneYearData(),
            default => $this->getOneMonthData(),
        };
    }

    /**
     * Últimos 30 dias agrupados dia a dia.
     *
     * @return array<string, mixed>
     */
    protected function getOneMonthData(): array
    {
        $days = 30;
        $startDate = Carbon::today()->subDays($days - 1);

        $records = SiteVisit::where('visited_at', '>=', $startDate->toDateString())
            ->selectRaw('visited_at, count(*) as pageviews, count(distinct ip_hash) as unique_visitors')
            ->groupBy('visited_at')
            ->get()
            ->keyBy(fn ($item): string => Carbon::parse($item->visited_at)->toDateString());

        $labels = [];
        $pageviews = [];
        $uniqueVisitors = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $record = $records->get($date->toDateString());

            $labels[] = $date->format('d/m');
            $pageviews[] = $record ? (int) $record->pageviews : 0;
            $uniqueVisitors[] = $record ? (int) $record->unique_visitors : 0;
        }

        return $this->formatDatasets($labels, $pageviews, $uniqueVisitors);
    }

    /**
     * Últimos 3 meses agrupados por semana (12 semanas).
     *
     * @return array<string, mixed>
     */
    protected function getThreeMonthsData(): array
    {
        $weeks = 12;
        $labels = [];
        $pageviews = [];
        $uniqueVisitors = [];

        for ($w = $weeks - 1; $w >= 0; $w--) {
            $start = Carbon::today()->subWeeks($w)->startOfWeek();
            $end = Carbon::today()->subWeeks($w)->endOfWeek();

            if ($end->isFuture()) {
                $end = Carbon::today();
            }

            $stat = SiteVisit::whereBetween('visited_at', [$start->toDateString(), $end->toDateString()])
                ->selectRaw('count(*) as pageviews, count(distinct ip_hash) as unique_visitors')
                ->first();

            $labels[] = $start->format('d/m');
            $pageviews[] = (int) ($stat?->pageviews ?? 0);
            $uniqueVisitors[] = (int) ($stat?->unique_visitors ?? 0);
        }

        return $this->formatDatasets($labels, $pageviews, $uniqueVisitors);
    }

    /**
     * Últimos 6 meses agrupados mês a mês.
     *
     * @return array<string, mixed>
     */
    protected function getSixMonthsData(): array
    {
        return $this->getMonthlyData(6);
    }

    /**
     * Último ano (12 meses) agrupado mês a mês.
     *
     * @return array<string, mixed>
     */
    protected function getOneYearData(): array
    {
        return $this->getMonthlyData(12);
    }

    /**
     * @return array<string, mixed>
     */
    protected function getMonthlyData(int $months): array
    {
        $monthNames = [
            1 => 'Jan', 2 => 'Fev', 3 => 'Mar', 4 => 'Abr',
            5 => 'Mai', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago',
            9 => 'Set', 10 => 'Out', 11 => 'Nov', 12 => 'Dez',
        ];

        $labels = [];
        $pageviews = [];
        $uniqueVisitors = [];

        for ($m = $months - 1; $m >= 0; $m--) {
            $date = Carbon::today()->subMonths($m);
            $start = $date->copy()->startOfMonth();
            $end = $date->copy()->endOfMonth();

            if ($end->isFuture()) {
                $end = Carbon::today();
            }

            $stat = SiteVisit::whereBetween('visited_at', [$start->toDateString(), $end->toDateString()])
                ->selectRaw('count(*) as pageviews, count(distinct ip_hash) as unique_visitors')
                ->first();

            $labels[] = $monthNames[$date->month].'/'.$date->format('y');
            $pageviews[] = (int) ($stat?->pageviews ?? 0);
            $uniqueVisitors[] = (int) ($stat?->unique_visitors ?? 0);
        }

        return $this->formatDatasets($labels, $pageviews, $uniqueVisitors);
    }

    /**
     * @param  array<string>  $labels
     * @param  array<int>  $pageviews
     * @param  array<int>  $uniqueVisitors
     * @return array<string, mixed>
     */
    protected function formatDatasets(array $labels, array $pageviews, array $uniqueVisitors): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Visualizações de Página',
                    'data' => $pageviews,
                    'borderColor' => '#0284c7',
                    'backgroundColor' => 'rgba(2, 132, 199, 0.12)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
                [
                    'label' => 'Visitantes Únicos',
                    'data' => $uniqueVisitors,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.08)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
