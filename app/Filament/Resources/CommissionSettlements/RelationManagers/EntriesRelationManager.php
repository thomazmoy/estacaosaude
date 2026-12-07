<?php

declare(strict_types=1);

namespace App\Filament\Resources\CommissionSettlements\RelationManagers;

use App\Enums\CommissionCalculationType;
use App\Models\CommissionEntry;
use App\Support\Money;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EntriesRelationManager extends RelationManager
{
    protected static string $relationship = 'entries';

    protected static ?string $title = 'Atendimentos e Procedimentos Apurados';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->defaultSort('id', 'asc')
            ->columns([
                TextColumn::make('payment.payment_date')
                    ->label('Data Receb.')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('appointment.client.name')
                    ->label('Paciente')
                    ->weight('bold')
                    ->searchable(),

                TextColumn::make('appointment.consultation.title')
                    ->label('Procedimento')
                    ->getStateUsing(function (CommissionEntry $record): string {
                        $appt = $record->appointment;
                        if (! $appt) {
                            return '—';
                        }

                        return $appt->bookable->title ?? $appt->consultation->title ?? $appt->exam->title ?? "Atendimento #{$appt->id}";
                    })
                    ->limit(30),

                TextColumn::make('payment.paymentMethod.name')
                    ->label('Forma Receb.')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('base_amount_cents')
                    ->label('Base Recebida')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->sortable(),

                TextColumn::make('rate_display')
                    ->label('Taxa / Tipo')
                    ->getStateUsing(function (CommissionEntry $record): string {
                        if ($record->calculation_type === CommissionCalculationType::Percentage) {
                            return number_format((float) ($record->commission_rate ?? 0), 2, ',', '.').'%';
                        }

                        return 'Fixo';
                    })
                    ->badge(),

                TextColumn::make('commission_amount_cents')
                    ->label('Valor Comissão')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->weight('bold')
                    ->color('success')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
            ]);
    }
}
