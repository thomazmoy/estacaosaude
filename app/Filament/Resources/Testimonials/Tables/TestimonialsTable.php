<?php

declare(strict_types=1);

namespace App\Filament\Resources\Testimonials\Tables;

use App\Enums\PublishStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class TestimonialsTable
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
                ImageColumn::make('author_photo')
                    ->label('Foto')
                    ->circular()
                    ->disk('public'),
                TextColumn::make('author_name')
                    ->label('Paciente')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('author_subtitle')
                    ->label('Cidade / Subtítulo')
                    ->searchable(),
                TextColumn::make('rating')
                    ->label('Avaliação')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => str_repeat('⭐', (int) $state))
                    ->sortable(),
                ToggleColumn::make('status')
                    ->label('Ativo')
                    ->getStateUsing(fn ($record): bool => $record->status === PublishStatus::Published)
                    ->updateStateUsing(fn ($record, bool $state): PublishStatus => tap($state ? PublishStatus::Published : PublishStatus::Draft, fn ($s) => $record->update(['status' => $s]))),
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
