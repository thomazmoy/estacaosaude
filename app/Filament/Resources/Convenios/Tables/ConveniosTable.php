<?php

declare(strict_types=1);

namespace App\Filament\Resources\Convenios\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ConveniosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('order')
            ->defaultSort('order')
            ->columns([
                TextColumn::make('order')
                    ->label('Ordem')
                    ->numeric()
                    ->sortable(),
                ImageColumn::make('logo_path')
                    ->label('Logotipo')
                    ->disk('public'),
                TextColumn::make('name')
                    ->label('Nome do Convênio')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('professionals_count')
                    ->counts('professionals')
                    ->label('Disponibilidades Vinculadas')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                TextColumn::make('website_url')
                    ->label('Site Oficial')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                ToggleColumn::make('is_active')
                    ->label('Ativo')
                    ->sortable(),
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
