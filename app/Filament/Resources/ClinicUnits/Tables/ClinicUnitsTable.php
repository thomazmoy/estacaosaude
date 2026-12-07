<?php

declare(strict_types=1);

namespace App\Filament\Resources\ClinicUnits\Tables;

use App\Models\ClinicUnit;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ClinicUnitsTable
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

                ImageColumn::make('image_path')
                    ->label('Foto')
                    ->disk('public')
                    ->toggleable(),

                TextColumn::make('name')
                    ->label('Unidade')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (ClinicUnit $record): ?string => $record->is_headquarters ? 'Unidade Matriz (Configurações da Clínica)' : null),

                TextColumn::make('is_headquarters')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Matriz' : 'Unidade / Filial')
                    ->color(fn (bool $state): string => $state ? 'primary' : 'gray'),

                TextColumn::make('address_full')
                    ->label('Endereço')
                    ->searchable()
                    ->limit(55),

                TextColumn::make('phone')
                    ->label('Telefone / WhatsApp')
                    ->state(fn ($record): string => $record->whatsapp ?: ($record->phone ?: '—')),

                TextColumn::make('professionals_count')
                    ->counts('professionals')
                    ->label('Disponibilidades')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Ativa')
                    ->disabled(fn (ClinicUnit $record): bool => (bool) $record->is_headquarters)
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('viewPublic')
                    ->label('Landing Page')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('info')
                    ->tooltip('Visualizar landing page da unidade')
                    ->url(fn (ClinicUnit $record): string => $record->public_url)
                    ->openUrlInNewTab(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
