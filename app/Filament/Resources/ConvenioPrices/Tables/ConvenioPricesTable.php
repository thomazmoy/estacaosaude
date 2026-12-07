<?php

declare(strict_types=1);

namespace App\Filament\Resources\ConvenioPrices\Tables;

use App\Models\Convenio;
use App\Support\Money;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ConvenioPricesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('convenio_id')
            ->columns([
                TextColumn::make('convenio.name')
                    ->label('Convênio')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('procedure_title')
                    ->label('Procedimento')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('code')
                    ->label('Código TUSS')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->placeholder('—'),

                TextColumn::make('price_cents')
                    ->label('Valor Convênio')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('copay_cents')
                    ->label('Coparticipação')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->sortable(),

                TextColumn::make('valid_from')
                    ->label('Vigência De')
                    ->date('d/m/Y')
                    ->placeholder('Livre')
                    ->sortable(),

                TextColumn::make('valid_until')
                    ->label('Vigência Até')
                    ->date('d/m/Y')
                    ->placeholder('Livre')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Ativo')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('convenio_id')
                    ->label('Convênio')
                    ->options(Convenio::pluck('name', 'id')),

                SelectFilter::make('procedure_type')
                    ->label('Tipo de Procedimento')
                    ->options([
                        'consultation' => 'Consulta Médica',
                        'exam' => 'Exame e Diagnóstico',
                        'combo' => 'Combo / Check-up',
                        'therapy' => 'Terapia',
                        'dentistry' => 'Odontologia',
                    ]),

                TernaryFilter::make('is_active')
                    ->label('Status'),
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
