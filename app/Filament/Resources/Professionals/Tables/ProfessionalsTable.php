<?php

declare(strict_types=1);

namespace App\Filament\Resources\Professionals\Tables;

use App\Enums\AttendanceCategory;
use App\Enums\AttendanceMode;
use App\Enums\AttendanceType;
use App\Models\ClinicUnit;
use App\Models\Professional;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProfessionalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('teamMember.name')
                    ->label('Médico / Profissional')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Sem profissional vinculado')
                    ->icon(fn (Professional $record): ?Heroicon => $record->hide_professional_online ? Heroicon::OutlinedEyeSlash : null)
                    ->iconPosition(IconPosition::After)
                    ->iconColor('warning')
                    ->tooltip(fn (Professional $record): ?string => $record->hide_professional_online ? 'Oculto no Agendamento Online' : null)
                    ->description(fn (Professional $record): ?string => $record->teamMember?->role_title),

                TextColumn::make('category')
                    ->label('Categoria')
                    ->badge()
                    ->sortable(),

                TextColumn::make('bookable_title')
                    ->label('Especialidade')
                    ->searchable(false)
                    ->sortable(false),

                TextColumn::make('attendance_type')
                    ->label('Tipo')
                    ->badge()
                    ->sortable(),

                TextColumn::make('telemedicine_mode')
                    ->label('Canal')
                    ->badge()
                    ->sortable(),

                TextColumn::make('slot_or_time')
                    ->label('Formato / Tempo')
                    ->state(function (Professional $record): string {
                        $start = $record->start_time ? substr((string) $record->start_time, 0, 5) : null;
                        $end = $record->end_time ? substr((string) $record->end_time, 0, 5) : null;
                        $period = ($start && $end) ? "{$start} às {$end}" : null;

                        $type = $record->attendance_type instanceof AttendanceType
                            ? $record->attendance_type->value
                            : (string) $record->attendance_type;

                        if ($type === 'continuous') {
                            $slots = $record->continuous_slots ? " ({$record->continuous_slots} agendamentos)" : '';

                            return $period ? "Contínuo {$period}{$slots}" : "Contínuo{$slots}";
                        }

                        $duration = ($record->slot_minutes ?? 30).' min';

                        return $period ? "{$period} ({$duration})" : $duration;
                    }),

                TextColumn::make('buffer_minutes')
                    ->label('Descanso')
                    ->formatStateUsing(fn ($state) => "{$state} min")
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('min_notice_hours')
                    ->label('Antecedência')
                    ->formatStateUsing(fn ($state) => "{$state}h")
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('validity_period')
                    ->label('Período de Atendimento')
                    ->state(function (Professional $record): string {
                        if ($record->start_date && $record->end_date) {
                            return $record->start_date->format('d/m/Y').' a '.$record->end_date->format('d/m/Y');
                        }

                        if ($record->end_date) {
                            return 'Até '.$record->end_date->format('d/m/Y');
                        }

                        if ($record->start_date) {
                            return 'A partir de '.$record->start_date->format('d/m/Y');
                        }

                        if ($record->max_days_ahead) {
                            return "{$record->max_days_ahead} dias";
                        }

                        return '—';
                    }),

                TextColumn::make('attendance_mode')
                    ->label('Modalidade')
                    ->badge()
                    ->sortable(),

                TextColumn::make('convenios.name')
                    ->label('Convênios')
                    ->badge()
                    ->separator(',')
                    ->toggleable(),

                TextColumn::make('clinicUnits.name')
                    ->label('Unidades')
                    ->badge()
                    ->color('info')
                    ->placeholder('Todas')
                    ->separator(',')
                    ->visible(fn (): bool => ClinicUnit::hasRegisteredUnits())
                    ->toggleable(),

                IconColumn::make('accepts_online')
                    ->label('Online')
                    ->boolean()
                    ->sortable(),

                IconColumn::make('hide_professional_online')
                    ->label('Oculto no Site')
                    ->boolean()
                    ->trueIcon('heroicon-o-eye-slash')
                    ->falseIcon('heroicon-o-eye')
                    ->trueColor('warning')
                    ->falseColor('gray')
                    ->tooltip(fn (Professional $record): string => $record->hide_professional_online ? 'Oculto para escolha do paciente no agendamento online do site (visível no painel administrativo)' : 'Visível no agendamento online do site')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Ativo')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('team_member_id')
                    ->label('Médico / Profissional')
                    ->relationship('teamMember', 'name')
                    ->searchable()
                    ->preload(),

                TernaryFilter::make('has_team_member')
                    ->label('Vínculo de Profissional')
                    ->placeholder('Todos os atendimentos')
                    ->trueLabel('Com Médico Vinculado')
                    ->falseLabel('Sem Médico (Agenda Geral)')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('team_member_id'),
                        false: fn (Builder $query) => $query->whereNull('team_member_id'),
                    ),

                SelectFilter::make('category')
                    ->label('Categoria do Serviço')
                    ->options(AttendanceCategory::class),

                SelectFilter::make('status_vigencia')
                    ->label('Vigência do Atendimento')
                    ->options([
                        'vigente' => 'Vigentes (Ativos / Futuros)',
                        'expirado' => 'Expirados / Vencidos',
                        'indeterminado' => 'Sem Data Final (Indeterminado)',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;
                        if ($value === 'vigente') {
                            $today = now()->format('Y-m-d');
                            $nowTime = now()->format('H:i:s');

                            return $query->where(function (Builder $q) use ($today, $nowTime): void {
                                $q->whereNull('end_date')
                                    ->orWhereDate('end_date', '>', $today)
                                    ->orWhere(function (Builder $sub) use ($today, $nowTime): void {
                                        $sub->whereDate('end_date', '=', $today)
                                            ->where(function (Builder $timeQ) use ($nowTime): void {
                                                $timeQ->whereNull('end_time')
                                                    ->orWhere('end_time', '>', $nowTime);
                                            });
                                    });
                            });
                        }

                        if ($value === 'expirado') {
                            $today = now()->format('Y-m-d');
                            $nowTime = now()->format('H:i:s');

                            return $query->whereNotNull('end_date')
                                ->where(function (Builder $q) use ($today, $nowTime): void {
                                    $q->whereDate('end_date', '<', $today)
                                        ->orWhere(function (Builder $sub) use ($today, $nowTime): void {
                                            $sub->whereDate('end_date', '=', $today)
                                                ->whereNotNull('end_time')
                                                ->where('end_time', '<=', $nowTime);
                                        });
                                });
                        }

                        if ($value === 'indeterminado') {
                            return $query->whereNull('end_date');
                        }

                        return $query;
                    }),

                TernaryFilter::make('accepts_online')
                    ->label('Agendamento Online no Site')
                    ->placeholder('Todos os atendimentos')
                    ->trueLabel('Ativo no Site')
                    ->falseLabel('Desativado / Expirado no Site'),

                SelectFilter::make('attendance_type')
                    ->label('Formato do Atendimento')
                    ->options(AttendanceType::class),

                SelectFilter::make('attendance_mode')
                    ->label('Modalidade')
                    ->options(AttendanceMode::class),

                SelectFilter::make('convenios')
                    ->label('Convênio')
                    ->relationship('convenios', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('clinicUnits')
                    ->label('Unidade')
                    ->relationship('clinicUnits', 'name')
                    ->visible(fn (): bool => ClinicUnit::hasRegisteredUnits()),

                TernaryFilter::make('is_active')
                    ->label('Status na Agenda')
                    ->placeholder('Todos os atendimentos')
                    ->trueLabel('Ativo na Agenda')
                    ->falseLabel('Suspenso / Inativo'),

                TernaryFilter::make('hide_professional_online')
                    ->label('Visibilidade do Médico no Site')
                    ->placeholder('Todos os profissionais')
                    ->trueLabel('Apenas Médicos Ocultos no Site')
                    ->falseLabel('Apenas Médicos Visíveis no Site'),
            ], layout: FiltersLayout::Dropdown)
            ->filtersFormColumns(3)
            ->filtersFormWidth(Width::FourExtraLarge)
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
