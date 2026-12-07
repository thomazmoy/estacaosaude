<?php

declare(strict_types=1);

namespace App\Filament\Resources\CommissionSettlements\Tables;

use App\Enums\CommissionSettlementStatus;
use App\Models\CommissionSettlement;
use App\Services\Finance\CommissionService;
use App\Support\Money;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CommissionSettlementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('settlement_number')
                    ->label('Nº Repasse')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('clinicUnit.name')
                    ->label('Unidade')
                    ->visible(fn (): bool => auth()->user() ? auth()->user()->isSuperAdmin() : false)
                    ->sortable(),

                TextColumn::make('professional.teamMember.name')
                    ->label('Profissional')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('period')
                    ->label('Período')
                    ->getStateUsing(fn (CommissionSettlement $record): string => sprintf(
                        '%s a %s',
                        $record->start_date->format('d/m/Y'),
                        $record->end_date->format('d/m/Y')
                    )),

                TextColumn::make('total_appointments')
                    ->label('Qtd.')
                    ->alignCenter()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('total_billed_cents')
                    ->label('Base Recebida')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->sortable(),

                TextColumn::make('total_commission_cents')
                    ->label('Total Repasse')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->weight('bold')
                    ->color('success')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),

                TextColumn::make('payable.status')
                    ->label('Conta a Pagar')
                    ->badge()
                    ->placeholder('Não gerada'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        CommissionSettlementStatus::Draft->value => CommissionSettlementStatus::Draft->getLabel(),
                        CommissionSettlementStatus::Approved->value => CommissionSettlementStatus::Approved->getLabel(),
                        CommissionSettlementStatus::Paid->value => CommissionSettlementStatus::Paid->getLabel(),
                        CommissionSettlementStatus::Cancelled->value => CommissionSettlementStatus::Cancelled->getLabel(),
                    ]),
            ])
            ->actions([
                ViewAction::make(),

                ActionGroup::make([
                    Action::make('approve')
                        ->label('Aprovar e Gerar Conta a Pagar')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->color('success')
                        ->visible(fn (CommissionSettlement $record): bool => $record->isDraft())
                        ->schema([
                            DatePicker::make('due_date')
                                ->label('Data de Vencimento do Pagamento ao Profissional')
                                ->default(fn () => now()->addDays(5)->toDateString())
                                ->required(),
                        ])
                        ->action(function (CommissionSettlement $record, array $data): void {
                            try {
                                app(CommissionService::class)->approveSettlement(
                                    settlement: $record,
                                    dueDate: Carbon::parse((string) $data['due_date']),
                                    user: auth()->user()
                                );

                                Notification::make()
                                    ->title('Repasse aprovado com sucesso!')
                                    ->body("Conta a pagar gerada no valor de {$record->total_commission_cents->format()}.")
                                    ->success()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Erro ao aprovar repasse')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),

                    Action::make('cancel')
                        ->label('Cancelar Fechamento')
                        ->icon(Heroicon::OutlinedXCircle)
                        ->color('danger')
                        ->requiresConfirmation()
                        ->visible(fn (CommissionSettlement $record): bool => ! $record->isPaid() && ! $record->isCancelled())
                        ->schema([
                            Textarea::make('reason')
                                ->label('Motivo do Cancelamento')
                                ->required(),
                        ])
                        ->action(function (CommissionSettlement $record, array $data): void {
                            try {
                                app(CommissionService::class)->cancelSettlement(
                                    settlement: $record,
                                    reason: (string) $data['reason']
                                );

                                Notification::make()
                                    ->title('Fechamento cancelado')
                                    ->body('Os atendimentos foram liberados para uma nova apuração.')
                                    ->warning()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Erro ao cancelar')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                ]),
            ]);
    }
}
