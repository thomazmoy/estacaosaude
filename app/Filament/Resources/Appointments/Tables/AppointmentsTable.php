<?php

declare(strict_types=1);

namespace App\Filament\Resources\Appointments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AppointmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('professional.teamMember.name')
                    ->label('Profissional')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('patient_name')
                    ->label('Paciente')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('patient_phone')
                    ->label('Telefone')
                    ->searchable(),
                TextColumn::make('starts_at')
                    ->label('Início')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('ends_at')
                    ->label('Término')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->searchable(),
                TextColumn::make('bookable_type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state === 'consultation' ? 'Consulta' : ($state === 'exam' ? 'Exame' : (string) $state)),
                TextColumn::make('created_at')
                    ->label('Agendado em')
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
                //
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
