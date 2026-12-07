<?php

declare(strict_types=1);

namespace App\Filament\Resources\ScheduleExceptions\Tables;

use App\Enums\ScheduleExceptionType;
use App\Models\ScheduleException;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ScheduleExceptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('professional.teamMember.name')
                    ->label('Profissional')
                    ->placeholder('Toda a Clínica')
                    ->description(fn ($record) => $record->professional?->bookable_title)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->description(function (ScheduleException $record): ?string {
                        if ($record->type === ScheduleExceptionType::Extra || $record->type?->value === 'extra') {
                            $typeVal = $record->attendance_type?->value ?? (string) $record->attendance_type;
                            if ($typeVal === 'continuous') {
                                $slots = $record->continuous_slots ? " ({$record->continuous_slots} vagas)" : '';

                                return "Contínuo{$slots}";
                            }
                            if ($record->slot_minutes) {
                                return "Duração: {$record->slot_minutes} min";
                            }
                        }

                        return null;
                    })
                    ->searchable(),
                TextColumn::make('starts_at')
                    ->label('Início')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('ends_at')
                    ->label('Término')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('reason')
                    ->label('Motivo / Justificativa')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Atualizado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipo de Registro')
                    ->options(ScheduleExceptionType::class),
            ])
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
