<?php

declare(strict_types=1);

namespace App\Filament\Resources\Receivables\Tables;

use App\Enums\ReceivableStatus;
use App\Models\CashAccount;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Receivable;
use App\Services\Finance\BillingNotificationService;
use App\Services\Finance\PaymentReceiptService;
use App\Services\Finance\ReceivableService;
use App\Support\Money;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ReceivablesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('due_date', 'asc')
            ->columns([
                TextColumn::make('title_number')
                    ->label('Nº Título')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('client.name')
                    ->label('Paciente')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Cliente Avulso')
                    ->weight('bold'),
                TextColumn::make('description')
                    ->label('Descrição')
                    ->limit(35)
                    ->searchable(),
                TextColumn::make('due_date')
                    ->label('Vencimento')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('final_amount_cents')
                    ->label('Valor (R$)')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->sortable(),
                TextColumn::make('paid_amount_cents')
                    ->label('Pago (R$)')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('balance_cents')
                    ->label('Saldo Devedor')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->color(fn ($state): string => ($state instanceof Money ? $state->isZero() : (int) $state === 0) ? 'success' : 'danger')
                    ->weight('bold')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('clinicUnit.name')
                    ->label('Unidade')
                    ->badge()
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(ReceivableStatus::class),
                Filter::make('due_date')
                    ->form([
                        DatePicker::make('from')->label('Vencimento de'),
                        DatePicker::make('until')->label('Vencimento até'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'], fn ($q, $date) => $q->whereDate('due_date', '>=', $date))
                        ->when($data['until'], fn ($q, $date) => $q->whereDate('due_date', '<=', $date))),
            ])
            ->recordActions([
                Action::make('receive')
                    ->label('Receber')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn (Receivable $record): bool => (bool) auth()->user()?->can('receive', $record))
                    ->modalHeading('Registrar Recebimento')
                    ->modalDescription(fn (Receivable $record): string => sprintf(
                        'Título: %s | Paciente: %s | Saldo Devedor: %s',
                        $record->title_number ?: $record->id,
                        $record->client?->name ?: $record->description,
                        $record->balance_cents->format()
                    ))
                    ->form([
                        Select::make('cash_account_id')
                            ->label('Conta de Caixa / Banco (Entrada)')
                            ->options(fn (Receivable $record): array => CashAccount::where('clinic_unit_id', $record->clinic_unit_id)
                                ->where('is_active', true)
                                ->pluck('name', 'id')
                                ->all())
                            ->required(),
                        Select::make('payment_method_id')
                            ->label('Forma de Pagamento')
                            ->options(fn (): array => PaymentMethod::active()->pluck('name', 'id')->all())
                            ->required(),
                        TextInput::make('amount')
                            ->label('Valor a Receber (R$)')
                            ->default(fn (Receivable $record): string => $record->balance_cents->toDecimal())
                            ->helperText(fn (Receivable $record): string => 'Saldo em aberto: '.$record->balance_cents->format())
                            ->required(),
                        DatePicker::make('payment_date')
                            ->label('Data do Recebimento')
                            ->default(now())
                            ->required(),
                        Textarea::make('notes')
                            ->label('Observações')
                            ->rows(2)
                            ->nullable(),
                    ])
                    ->action(function (Receivable $record, array $data): void {
                        $amount = Money::parse((string) $data['amount']);
                        $account = CashAccount::findOrFail($data['cash_account_id']);
                        $method = PaymentMethod::findOrFail($data['payment_method_id']);

                        app(ReceivableService::class)->receive(
                            receivable: $record,
                            amount: $amount,
                            account: $account,
                            method: $method,
                            paymentDate: $data['payment_date'],
                            notes: $data['notes'] ?? null,
                            user: auth()->user()
                        );

                        Notification::make()
                            ->title('Recebimento registrado com sucesso!')
                            ->success()
                            ->send();
                    }),

                ActionGroup::make([
                    Action::make('print_receipt')
                        ->label('Imprimir Recibo')
                        ->icon('heroicon-o-printer')
                        ->color('gray')
                        ->visible(fn (Receivable $record): bool => $record->payments()->where('status', 'paid')->exists())
                        ->url(function (Receivable $record): ?string {
                            /** @var Payment|null $lastPayment */
                            $lastPayment = $record->payments()->where('status', 'paid')->latest('id')->first();

                            return $lastPayment ? route('finance.payments.receipt.print', $lastPayment) : null;
                        }, shouldOpenInNewTab: true),

                    Action::make('download_receipt_pdf')
                        ->label('Baixar Recibo (PDF)')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('info')
                        ->visible(fn (Receivable $record): bool => $record->payments()->where('status', 'paid')->exists())
                        ->url(function (Receivable $record): ?string {
                            /** @var Payment|null $lastPayment */
                            $lastPayment = $record->payments()->where('status', 'paid')->latest('id')->first();

                            return $lastPayment ? route('finance.payments.receipt.pdf', $lastPayment) : null;
                        }, shouldOpenInNewTab: true),

                    Action::make('email_receipt')
                        ->label('Enviar Recibo por E-mail')
                        ->icon('heroicon-o-envelope')
                        ->color('primary')
                        ->visible(fn (Receivable $record): bool => $record->payments()->where('status', 'paid')->exists())
                        ->modalHeading('Enviar Comprovante / Recibo por E-mail')
                        ->form([
                            TextInput::make('email')
                                ->label('E-mail do Paciente')
                                ->email()
                                ->default(fn (Receivable $record): ?string => app(BillingNotificationService::class)->resolveRecipientEmail($record))
                                ->required(),
                        ])
                        ->action(function (Receivable $record, array $data): void {
                            /** @var Payment|null $lastPayment */
                            $lastPayment = $record->payments()->where('status', 'paid')->latest('id')->first();
                            if (! $lastPayment) {
                                return;
                            }

                            try {
                                $sentTo = app(PaymentReceiptService::class)->sendByEmail(
                                    payment: $lastPayment,
                                    email: (string) $data['email'],
                                    user: auth()->user()
                                );

                                Notification::make()
                                    ->title('Recibo enfileirado para envio!')
                                    ->body("O PDF do recibo foi colocado na fila para {$sentTo}.")
                                    ->success()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Não foi possível enviar o recibo')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),

                    Action::make('whatsapp_reminder')
                        ->label('Cobrar / Lembrar via WhatsApp')
                        ->icon('heroicon-o-chat-bubble-left-right')
                        ->color('success')
                        ->visible(fn (Receivable $record): bool => $record->canBePaid() && app(BillingNotificationService::class)->buildWhatsappReminderUrl($record) !== null)
                        ->url(fn (Receivable $record): ?string => app(BillingNotificationService::class)->buildWhatsappReminderUrl($record), shouldOpenInNewTab: true),

                    Action::make('email_reminder')
                        ->label('Enviar Lembrete por E-mail')
                        ->icon('heroicon-o-paper-airplane')
                        ->color('warning')
                        ->visible(fn (Receivable $record): bool => $record->canBePaid())
                        ->modalHeading('Enviar Lembrete de Vencimento / Cobrança')
                        ->form([
                            TextInput::make('email')
                                ->label('E-mail do Paciente')
                                ->email()
                                ->default(fn (Receivable $record): ?string => app(BillingNotificationService::class)->resolveRecipientEmail($record))
                                ->required(),
                        ])
                        ->action(function (Receivable $record, array $data): void {
                            try {
                                $sentTo = app(BillingNotificationService::class)->sendEmailReminder(
                                    receivable: $record,
                                    email: (string) $data['email'],
                                    user: auth()->user()
                                );

                                Notification::make()
                                    ->title('Lembrete enfileirado!')
                                    ->body("E-mail de cobrança/lembrete enviado para a fila ({$sentTo}).")
                                    ->success()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Erro ao enfileirar lembrete')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),

                    Action::make('discount')
                        ->label('Conceder Desconto')
                        ->icon('heroicon-o-tag')
                        ->color('warning')
                        ->visible(fn (Receivable $record): bool => (bool) auth()->user()?->can('discount', $record))
                        ->modalHeading('Conceder Desconto no Título')
                        ->form([
                            TextInput::make('discount')
                                ->label('Valor do Desconto (R$)')
                                ->placeholder('0,00')
                                ->helperText(fn (Receivable $record): string => 'Valor original: '.$record->original_amount_cents->format())
                                ->required(),
                            TextInput::make('reason')
                                ->label('Motivo / Justificativa')
                                ->placeholder('Ex: Cortesia autorizada pela diretoria, promoção do mês...')
                                ->required()
                                ->maxLength(255),
                        ])
                        ->action(function (Receivable $record, array $data): void {
                            $discount = Money::parse((string) $data['discount']);
                            app(ReceivableService::class)->applyDiscount(
                                receivable: $record,
                                discount: $discount,
                                reason: (string) $data['reason'],
                                user: auth()->user()
                            );

                            Notification::make()
                                ->title('Desconto aplicado com sucesso!')
                                ->success()
                                ->send();
                        }),

                    Action::make('installments')
                        ->label('Parcelar')
                        ->icon('heroicon-o-document-duplicate')
                        ->color('info')
                        ->visible(fn (Receivable $record): bool => $record->canBeDiscounted() && $record->installment_number === 1 && $record->total_installments === 1)
                        ->modalHeading('Dividir em Parcelas')
                        ->form([
                            TextInput::make('installments')
                                ->label('Quantidade de Parcelas')
                                ->numeric()
                                ->minValue(2)
                                ->maxValue(12)
                                ->default(2)
                                ->required()
                                ->helperText('As parcelas mensais serão distribuídas sem perda de centavos.'),
                        ])
                        ->action(function (Receivable $record, array $data): void {
                            app(ReceivableService::class)->createInstallments(
                                receivable: $record,
                                installments: (int) $data['installments'],
                                user: auth()->user()
                            );

                            Notification::make()
                                ->title('Título parcelado com sucesso!')
                                ->success()
                                ->send();
                        }),

                    Action::make('refund_last')
                        ->label('Estornar Último Pagamento')
                        ->icon('heroicon-o-arrow-uturn-left')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->visible(fn (Receivable $record): bool => (bool) auth()->user()?->can('refund', $record) && $record->payments()->where('status', 'paid')->exists())
                        ->form([
                            TextInput::make('reason')
                                ->label('Motivo do Estorno')
                                ->placeholder('Ex: Paciente cancelou procedimento, cobrança indevida...')
                                ->required()
                                ->maxLength(255),
                        ])
                        ->action(function (Receivable $record, array $data): void {
                            /** @var Payment|null $lastPayment */
                            $lastPayment = $record->payments()->where('status', 'paid')->latest('id')->first();

                            if ($lastPayment) {
                                app(ReceivableService::class)->refund(
                                    payment: $lastPayment,
                                    reason: (string) $data['reason'],
                                    user: auth()->user()
                                );

                                Notification::make()
                                    ->title('Pagamento estornado com sucesso!')
                                    ->success()
                                    ->send();
                            }
                        }),
                ]),
            ]);
    }
}
