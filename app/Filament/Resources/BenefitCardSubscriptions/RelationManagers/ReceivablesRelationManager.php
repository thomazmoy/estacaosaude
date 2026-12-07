<?php

declare(strict_types=1);

namespace App\Filament\Resources\BenefitCardSubscriptions\RelationManagers;

use App\Support\Money;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReceivablesRelationManager extends RelationManager
{
    protected static string $relationship = 'receivables';

    protected static ?string $title = 'Mensalidades e Títulos Emitidos';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title_number')
            ->defaultSort('due_date', 'desc')
            ->columns([
                TextColumn::make('title_number')
                    ->label('Nº Título')
                    ->badge()
                    ->color('primary')
                    ->searchable(),

                TextColumn::make('description')
                    ->label('Descrição')
                    ->limit(35),

                TextColumn::make('due_date')
                    ->label('Vencimento')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('final_amount_cents')
                    ->label('Valor')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('paid_amount_cents')
                    ->label('Recebido')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->color('success')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
            ]);
    }
}
