<?php

declare(strict_types=1);

namespace App\Filament\Resources\InsuranceBatches\RelationManagers;

use App\Models\InsuranceBatchItem;
use App\Services\Finance\InsuranceBatchService;
use App\Support\Money;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Guias e Atendimentos Faturados no Lote';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('guide_number')
            ->defaultSort('patient_name', 'asc')
            ->columns([
                TextColumn::make('guide_number')
                    ->label('Nº Guia / Cód.')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->placeholder('—'),

                TextColumn::make('patient_name')
                    ->label('Paciente')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('procedure_name')
                    ->label('Procedimento')
                    ->searchable()
                    ->limit(35),

                TextColumn::make('expected_amount_cents')
                    ->label('Faturado')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('paid_amount_cents')
                    ->label('Recebido')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->color('success')
                    ->sortable(),

                TextColumn::make('glosa_amount_cents')
                    ->label('Glosa')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->color(fn ($state): string => ($state instanceof Money ? $state->isPositive() : (int) $state > 0) ? 'danger' : 'gray')
                    ->sortable(),

                TextColumn::make('glosa_status')
                    ->label('Situação Glosa')
                    ->badge()
                    ->placeholder('Sem glosa'),

                TextColumn::make('glosa_reason')
                    ->label('Motivo da Glosa')
                    ->limit(30)
                    ->placeholder('—'),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('applyGlosa')
                        ->label('Apontar Glosa')
                        ->icon(Heroicon::OutlinedExclamationTriangle)
                        ->color('danger')
                        ->visible(fn (InsuranceBatchItem $record): bool => ! $record->batch->isClosed())
                        ->form([
                            TextInput::make('glosa_amount')
                                ->label('Valor Glosado (R$)')
                                ->prefix('R$')
                                ->required(),
                            TextInput::make('reason')
                                ->label('Motivo da Glosa')
                                ->required()
                                ->placeholder('Ex: Falta de assinatura / Código incompatível / Elegibilidade'),
                        ])
                        ->action(function (InsuranceBatchItem $record, array $data): void {
                            try {
                                $amount = Money::parse((string) $data['glosa_amount']);
                                app(InsuranceBatchService::class)->applyGlosa($record, $amount, (string) $data['reason']);

                                Notification::make()
                                    ->title('Glosa registrada!')
                                    ->body(sprintf('Glosa de %s apontada na guia.', $amount->format()))
                                    ->warning()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Erro ao registrar glosa')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),

                    Action::make('appealGlosa')
                        ->label('Recorrer de Glosa')
                        ->icon(Heroicon::OutlinedArrowUturnLeft)
                        ->color('info')
                        ->visible(fn (InsuranceBatchItem $record): bool => $record->glosa_amount_cents->isPositive() && ! $record->batch->isClosed())
                        ->form([
                            Textarea::make('appeal_notes')
                                ->label('Justificativa e Argumentação do Recurso')
                                ->required()
                                ->placeholder('Descreva a documentação comprobatória anexada ou fundamentação do recurso.'),
                        ])
                        ->action(function (InsuranceBatchItem $record, array $data): void {
                            try {
                                app(InsuranceBatchService::class)->appealGlosa($record, (string) $data['appeal_notes']);

                                Notification::make()
                                    ->title('Recurso interposto!')
                                    ->body('Situação da glosa alterada para "Recorrida".')
                                    ->info()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Erro ao interpor recurso')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                ]),
            ]);
    }
}
