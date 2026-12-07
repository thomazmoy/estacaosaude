<?php

declare(strict_types=1);

namespace App\Filament\Resources\Clients\RelationManagers;

use App\Models\Appointment;
use Filament\Actions\Action;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AppointmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'appointments';

    protected static ?string $title = 'Histórico de Atendimentos & Agendamentos';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('starts_at')
            ->defaultSort('starts_at', 'desc')
            ->columns([
                TextColumn::make('starts_at')
                    ->label('Data / Horário')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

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
                    ->label('Procedimento / Especialidade'),

                TextColumn::make('professional.teamMember.name')
                    ->label('Profissional Responsável')
                    ->state(fn (Appointment $record): string => $record->professional?->teamMember?->name ?? ($record->professional_name ?: '—'))
                    ->placeholder('—'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
            ])
            ->recordActions([
                Action::make('view_appointment')
                    ->label('Ver Detalhes')
                    ->icon(Heroicon::OutlinedEye)
                    ->url(fn (Appointment $record): string => route('filament.admin.resources.appointments.edit', ['record' => $record->id])),
            ]);
    }
}
