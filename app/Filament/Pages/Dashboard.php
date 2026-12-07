<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Widgets\DashboardStatsOverviewWidget;
use App\Filament\Widgets\FinanceDashboardStatsWidget;
use App\Filament\Widgets\LatestAppointmentsWidget;
use App\Filament\Widgets\LatestBenefitCardLeadsWidget;
use App\Filament\Widgets\SiteVisitsChartWidget;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Painel Administrativo';

    protected static ?string $navigationLabel = 'Painel Geral';

    /**
     * @return array<class-string>
     */
    public function getWidgets(): array
    {
        return [
            DashboardStatsOverviewWidget::class,
            FinanceDashboardStatsWidget::class,
            SiteVisitsChartWidget::class,
            LatestAppointmentsWidget::class,
            LatestBenefitCardLeadsWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return [
            'default' => 1,
            'md' => 2,
            'xl' => 3,
        ];
    }
}
