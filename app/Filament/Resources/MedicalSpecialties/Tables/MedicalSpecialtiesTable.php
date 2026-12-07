<?php

declare(strict_types=1);

namespace App\Filament\Resources\MedicalSpecialties\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MedicalSpecialtiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Área / Especialidade')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('consultations_count')
                    ->counts('consultations')
                    ->label('Consultas')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('exams_count')
                    ->counts('exams')
                    ->label('Exames')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('therapies_count')
                    ->counts('therapies')
                    ->label('Terapias')
                    ->badge()
                    ->color('success')
                    ->sortable(),

                TextColumn::make('dentistries_count')
                    ->counts('dentistries')
                    ->label('Odonto')
                    ->badge()
                    ->color('warning')
                    ->sortable(),

                TextColumn::make('combos_count')
                    ->counts('combos')
                    ->label('Combos')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                TextColumn::make('team_members_count')
                    ->counts('teamMembers')
                    ->label('Profissionais')
                    ->badge()
                    ->color('danger')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Cadastrada em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
