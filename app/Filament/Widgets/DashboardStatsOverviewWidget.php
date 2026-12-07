<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\BenefitCardLead;
use App\Models\ContactMessage;
use Carbon\Carbon;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $pendingAppointments = Appointment::where('status', AppointmentStatus::Pending)->count();
        $todayAppointments = Appointment::whereDate('starts_at', Carbon::today())->count();
        $monthlyLeads = BenefitCardLead::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        $unreadMessages = ContactMessage::where('is_read', false)->count();

        // Sparklines dos últimos 7 dias para agendamentos
        $appointmentsTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $appointmentsTrend[] = (float) Appointment::whereDate('created_at', $day)->count();
        }

        return [
            Stat::make('Pré-Agendamentos Pendentes', (string) $pendingAppointments)
                ->description($pendingAppointments > 0 ? 'Aguardando contato da recepção' : 'Todos os agendamentos confirmados')
                ->descriptionIcon(Heroicon::OutlinedClock)
                ->color($pendingAppointments > 0 ? 'warning' : 'success')
                ->chart($appointmentsTrend)
                ->url('/admin/appointments'),

            Stat::make('Agendamentos de Hoje', (string) $todayAppointments)
                ->description('Consultas e exames na clínica hoje')
                ->descriptionIcon(Heroicon::OutlinedCalendarDays)
                ->color('primary')
                ->url('/admin/appointments'),

            Stat::make('Novos Leads do Cartão', (string) $monthlyLeads)
                ->description('Interessados no clube neste mês')
                ->descriptionIcon(Heroicon::OutlinedIdentification)
                ->color('success')
                ->url('/admin/benefit-card-leads'),

            Stat::make('Mensagens Não Lidas', (string) $unreadMessages)
                ->description($unreadMessages > 0 ? 'Contatos do site para retorno' : 'Nenhuma mensagem pendente')
                ->descriptionIcon(Heroicon::OutlinedChatBubbleLeftEllipsis)
                ->color($unreadMessages > 0 ? 'info' : 'gray')
                ->url('/admin/contact-messages'),
        ];
    }
}
