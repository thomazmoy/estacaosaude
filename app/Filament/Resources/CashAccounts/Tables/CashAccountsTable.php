<?php

declare(strict_types=1);

namespace App\Filament\Resources\CashAccounts\Tables;

use App\Enums\CashAccountType;
use App\Support\Money;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CashAccountsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Conta / Caixa')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->sortable(),
                TextColumn::make('clinicUnit.name')
                    ->label('Unidade')
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                TextColumn::make('bank_name')
                    ->label('Banco')
                    ->placeholder('Caixa Físico')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('current_balance_cents')
                    ->label('Saldo Atual')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->color(fn ($state): string => ($state instanceof Money ? $state->isNegative() : (int) $state < 0) ? 'danger' : 'success')
                    ->weight('bold')
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label('Ativo')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipo de Conta')
                    ->options(CashAccountType::class),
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
