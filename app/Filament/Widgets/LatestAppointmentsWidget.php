<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\ClinicUnit;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestAppointmentsWidget extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Solicitações Recentes de Agendamento')
            ->extraAttributes([
                'class' => 'fi-compact-dashboard-table',
            ])
            ->query(
                Appointment::query()
                    ->with(['professional.teamMember'])
                    ->latest('id')
                    ->limit(5)
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('patient_name')
                    ->label('Paciente')
                    ->description(fn (Appointment $record): string => (string) $record->patient_phone)
                    ->weight('bold'),

                TextColumn::make('bookable_type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => match ((string) $state) {
                        'consultation' => 'Consulta',
                        'exam' => 'Exame',
                        'combo' => 'Combo',
                        'therapy' => 'Terapia',
                        'dentistry' => 'Odontologia',
                        default => (string) $state,
                    })
                    ->colors([
                        'primary' => 'consultation',
                        'info' => 'exam',
                        'success' => 'combo',
                        'warning' => 'therapy',
                        'danger' => 'dentistry',
                    ]),

                TextColumn::make('bookable_title')
                    ->label('Atendimento'),

                TextColumn::make('clinic_unit_name')
                    ->label('Unidade')
                    ->badge()
                    ->color('info')
                    ->placeholder('—')
                    ->visible(fn (): bool => ClinicUnit::hasRegisteredUnits()),

                TextColumn::make('professional.teamMember.name')
                    ->label('Médico / Profissional')
                    ->state(fn (Appointment $record): string => $record->professional?->teamMember?->name ?? ($record->professional_name ?: 'Não especificado'))
                    ->placeholder('Não especificado'),

                TextColumn::make('starts_at')
                    ->label('Data / Horário')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
            ])
            ->actions([
                Action::make('confirm')
                    ->label('Confirmar')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (Appointment $record): bool => $record->status === AppointmentStatus::Pending)
                    ->requiresConfirmation()
                    ->modalHeading('Confirmar Agendamento')
                    ->modalDescription('Deseja marcar este pré-agendamento como confirmado pela recepção?')
                    ->action(function (Appointment $record): void {
                        $record->update(['status' => AppointmentStatus::Confirmed]);
                        Notification::make()
                            ->title('Agendamento confirmado!')
                            ->success()
                            ->send();
                    }),

                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon(Heroicon::OutlinedChatBubbleLeft)
                    ->color('success')
                    ->url(function (Appointment $record): string {
                        $cleanPhone = preg_replace('/\D/', '', (string) $record->patient_phone);

                        return "https://wa.me/55{$cleanPhone}";
                    })
                    ->openUrlInNewTab(),

                Action::make('view')
                    ->label('Ver')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->url(fn (Appointment $record): string => "/admin/appointments/{$record->id}/edit"),
            ]);
    }
}
