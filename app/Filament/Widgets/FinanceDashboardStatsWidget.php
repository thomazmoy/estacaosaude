<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Services\Finance\FinancialReportService;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinanceDashboardStatsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->isSuperAdmin() || $user->hasPermission('finance.view') || $user->hasPermission('finance_reports.view'));
    }

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $user = auth()->user();
        $unitId = (! $user?->isSuperAdmin()) ? $user?->clinic_unit_id : null;

        $stats = app(FinancialReportService::class)->getDashboardFinancialStats($unitId);

        $resultIsPositive = $stats['month_result']->cents >= 0;

        return [
            Stat::make('Receita Realizada (Mês)', $stats['month_income']->format())
                ->description('Entradas liquidadas no caixa/banco')
                ->descriptionIcon(Heroicon::OutlinedArrowTrendingUp)
                ->color('success')
                ->url('/admin/cash-flow'),

            Stat::make('Despesas Pagas (Mês)', $stats['month_expense']->format())
                ->description('Saídas e pagamentos efetuados')
                ->descriptionIcon(Heroicon::OutlinedArrowTrendingDown)
                ->color('danger')
                ->url('/admin/payables'),

            Stat::make('Resultado Operacional', $stats['month_result']->format())
                ->description($resultIsPositive ? 'Superávit no período' : 'Déficit no período')
                ->descriptionIcon($resultIsPositive ? Heroicon::OutlinedCheckCircle : Heroicon::OutlinedExclamationTriangle)
                ->color($resultIsPositive ? 'success' : 'danger')
                ->url('/admin/income-statement'),

            Stat::make('Saldo Consolidado', $stats['cash_balance']->format())
                ->description('Disponível em contas e caixas')
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->color('primary')
                ->url('/admin/account-statement'),

            Stat::make('Inadimplência', $stats['overdue_amount']->format())
                ->description(sprintf('%d título(s) vencido(s) • %.1f%% da carteira', $stats['overdue_count'], $stats['delinquency_rate']))
                ->descriptionIcon(Heroicon::OutlinedClock)
                ->color($stats['overdue_count'] > 0 ? 'warning' : 'success')
                ->url('/admin/receivables'),

            Stat::make('Ticket Médio', $stats['average_ticket']->format())
                ->description(sprintf('Taxa de no-show: %.1f%% (%d faltas)', $stats['no_show_rate'], $stats['no_show_count']))
                ->descriptionIcon(Heroicon::OutlinedUserGroup)
                ->color('info')
                ->url('/admin/appointments'),
        ];
    }
}
