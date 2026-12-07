<?php

declare(strict_types=1);

namespace App\Filament\Resources\Clients\RelationManagers;

use App\Models\Receivable;
use App\Support\Money;
use Filament\Actions\Action;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ReceivablesRelationManager extends RelationManager
{
    protected static string $relationship = 'receivables';

    protected static ?string $title = 'Histórico Financeiro & Títulos a Receber';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->canAccessFinance()
            && ($user->isSuperAdmin() || $user->hasPermission('finance.view') || $user->hasPermission('receivables.view'));
    }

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
                    ->searchable()
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Descrição')
                    ->limit(40)
                    ->searchable(),

                TextColumn::make('due_date')
                    ->label('Vencimento')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('final_amount_cents')
                    ->label('Valor (R$)')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->sortable(),

                TextColumn::make('balance_cents')
                    ->label('Saldo Pendente')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->color(fn ($state): string => ($state instanceof Money ? $state->isZero() : (int) $state === 0) ? 'success' : 'danger')
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('view_receivable')
                    ->label('Ver no Financeiro')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Receivable $record): string => "/admin/receivables/{$record->id}/edit"),
            ]);
    }
}
