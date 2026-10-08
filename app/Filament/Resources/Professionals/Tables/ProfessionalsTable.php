<?php

declare(strict_types=1);

namespace App\Filament\Resources\Professionals\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProfessionalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('teamMember.name')
                    ->label('Profissional')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('teamMember.role_title')
                    ->label('Especialidade')
                    ->searchable(),
                TextColumn::make('slot_minutes')
                    ->label('Duração (min)')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('min_notice_hours')
                    ->label('Antecedência Mínima (h)')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('max_days_ahead')
                    ->label('Limite Futuro (dias)')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('accepts_online')
                    ->label('Online')
                    ->boolean()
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
