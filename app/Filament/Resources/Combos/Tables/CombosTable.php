<?php

declare(strict_types=1);

namespace App\Filament\Resources\Combos\Tables;

use App\Enums\PublishStatus;
use App\Models\MedicalSpecialty;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CombosTable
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
                TextColumn::make('title')
                    ->label('Título do Combo Promocional')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('specialty')
                    ->label('Área / Especialidade')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable(),
                TextColumn::make('original_price')
                    ->label('Preço Original')
                    ->money('BRL')
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('price')
                    ->label('Preço Promocional')
                    ->money('BRL')
                    ->sortable(),
                ImageColumn::make('image_path')
                    ->label('Imagem')
                    ->disk('public'),
                ToggleColumn::make('status')
                    ->label('Ativo')
                    ->getStateUsing(fn ($record): bool => $record->status === PublishStatus::Published)
                    ->updateStateUsing(fn ($record, bool $state): PublishStatus => tap($state ? PublishStatus::Published : PublishStatus::Draft, fn ($s) => $record->update(['status' => $s]))),
                IconColumn::make('noindex')
                    ->label('Sem Indexação')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('specialty')
                    ->label('Área / Especialidade')
                    ->options(fn () => MedicalSpecialty::orderBy('name')->pluck('name', 'name')->toArray()),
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
