<?php

declare(strict_types=1);

namespace App\Filament\Resources\BenefitCardSubscriptions\Tables;

use App\Enums\SubscriptionBillingCycle;
use App\Enums\SubscriptionStatus;
use App\Models\BenefitCardSubscription;
use App\Services\Finance\BenefitCardSubscriptionService;
use App\Support\Money;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BenefitCardSubscriptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('subscription_number')
                    ->label('Nº Assinatura')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('clinicUnit.name')
                    ->label('Unidade')
                    ->visible(fn (): bool => auth()->user() ? auth()->user()->isSuperAdmin() : false)
                    ->sortable(),

                TextColumn::make('client.name')
                    ->label('Paciente / Titular')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('plan.title')
                    ->label('Plano')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('billing_cycle')
                    ->label('Ciclo')
                    ->badge(),

                TextColumn::make('price_cents')
                    ->label('Valor')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('due_day')
                    ->label('Dia Venc.')
                    ->alignCenter()
                    ->formatStateUsing(fn ($state) => "Dia {$state}"),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        SubscriptionStatus::Active->value => SubscriptionStatus::Active->getLabel(),
                        SubscriptionStatus::Overdue->value => SubscriptionStatus::Overdue->getLabel(),
                        SubscriptionStatus::Suspended->value => SubscriptionStatus::Suspended->getLabel(),
                        SubscriptionStatus::Cancelled->value => SubscriptionStatus::Cancelled->getLabel(),
                    ]),

                SelectFilter::make('billing_cycle')
                    ->options([
                        SubscriptionBillingCycle::Monthly->value => SubscriptionBillingCycle::Monthly->getLabel(),
                        SubscriptionBillingCycle::Annual->value => SubscriptionBillingCycle::Annual->getLabel(),
                    ]),
            ])
            ->actions([
                ViewAction::make(),

                ActionGroup::make([
                    Action::make('checkReactivate')
                        ->label('Verificar e Reativar')
                        ->icon(Heroicon::OutlinedArrowPath)
                        ->color('success')
                        ->visible(fn (BenefitCardSubscription $record): bool => in_array($record->status, [SubscriptionStatus::Suspended, SubscriptionStatus::Overdue], true))
                        ->action(function (BenefitCardSubscription $record): void {
                            $updated = app(BenefitCardSubscriptionService::class)->checkAndReactivate($record);
                            if ($updated->isActive()) {
                                Notification::make()
                                    ->title('Assinatura reativada com sucesso!')
                                    ->success()
                                    ->send();
                            } else {
                                Notification::make()
                                    ->title('Assinatura ainda possui pendências financeiras em aberto.')
                                    ->warning()
                                    ->send();
                            }
                        }),

                    Action::make('cancel')
                        ->label('Cancelar Assinatura')
                        ->icon(Heroicon::OutlinedXCircle)
                        ->color('danger')
                        ->requiresConfirmation()
                        ->visible(fn (BenefitCardSubscription $record): bool => ! $record->isCancelled())
                        ->schema([
                            Textarea::make('reason')
                                ->label('Motivo do Cancelamento')
                                ->required(),
                        ])
                        ->action(function (BenefitCardSubscription $record, array $data): void {
                            try {
                                app(BenefitCardSubscriptionService::class)->cancel(
                                    subscription: $record,
                                    reason: (string) $data['reason'],
                                    user: auth()->user()
                                );

                                Notification::make()
                                    ->title('Assinatura cancelada com sucesso.')
                                    ->warning()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Erro ao cancelar assinatura')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                ]),
            ]);
    }
}
