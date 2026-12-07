<?php

declare(strict_types=1);

namespace App\Filament\Resources\BenefitCardPlans\Tables;

use App\Enums\PublishStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class BenefitCardPlansTable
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
                    ->label('Nome do Plano')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable(),
                TextColumn::make('monthly_price')
                    ->label('Mensalidade')
                    ->money('BRL')
                    ->sortable(),
                TextColumn::make('annual_price')
                    ->label('Anuidade')
                    ->money('BRL')
                    ->sortable()
                    ->placeholder('-'),
                IconColumn::make('is_popular')
                    ->label('Mais Popular')
                    ->boolean()
                    ->sortable(),
                ToggleColumn::make('status')
                    ->label('Ativo')
                    ->getStateUsing(fn ($record): bool => $record->status === PublishStatus::Published)
                    ->updateStateUsing(fn ($record, bool $state): PublishStatus => tap($state ? PublishStatus::Published : PublishStatus::Draft, fn ($s) => $record->update(['status' => $s]))),
                IconColumn::make('noindex')
                    ->label('Sem Indexação')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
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
