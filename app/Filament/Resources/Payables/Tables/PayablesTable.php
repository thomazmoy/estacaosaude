<?php

declare(strict_types=1);

namespace App\Filament\Resources\Payables\Tables;

use App\Enums\PayableStatus;
use App\Models\CashAccount;
use App\Models\Payable;
use App\Models\PaymentMethod;
use App\Services\Finance\PayableService;
use App\Support\Money;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PayablesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('due_date', 'asc')
            ->columns([
                TextColumn::make('title_number')
                    ->label('Nº Título')
                    ->badge()
                    ->color('danger')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('supplier.name')
                    ->label('Fornecedor')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Fornecedor Geral')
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
                    ->label('Saldo a Pagar')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->color(fn ($state): string => ($state instanceof Money ? $state->isZero() : (int) $state === 0) ? 'success' : 'danger')
                    ->weight('bold')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('financialCategory.name')
                    ->label('Categoria')
                    ->badge()
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('costCenter.name')
                    ->label('Centro de Custo')
                    ->badge()
                    ->color('info')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('clinicUnit.name')
                    ->label('Unidade')
                    ->badge()
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(PayableStatus::class),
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
                Action::make('pay')
                    ->label('Pagar')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn (Payable $record): bool => (bool) auth()->user()?->can('pay', $record))
                    ->modalHeading('Registrar Pagamento de Despesa')
                    ->modalDescription(fn (Payable $record): string => sprintf(
                        'Título: %s | Fornecedor: %s | Saldo em Aberto: %s',
                        $record->title_number ?: $record->id,
                        $record->supplier?->name ?: $record->description,
                        $record->balance_cents->format()
                    ))
                    ->form([
                        Select::make('cash_account_id')
                            ->label('Conta Caixa / Bancária (Saída)')
                            ->options(fn (Payable $record): array => CashAccount::where('clinic_unit_id', $record->clinic_unit_id)
                                ->where('is_active', true)
                                ->pluck('name', 'id')
                                ->all())
                            ->required(),
                        Select::make('payment_method_id')
                            ->label('Forma de Pagamento')
                            ->options(fn (): array => PaymentMethod::active()->pluck('name', 'id')->all())
                            ->required(),
                        TextInput::make('amount')
                            ->label('Valor a Pagar (R$)')
                            ->default(fn (Payable $record): string => $record->balance_cents->toDecimal())
                            ->helperText(fn (Payable $record): string => 'Saldo a quitar: '.$record->balance_cents->format())
                            ->required(),
                        DatePicker::make('payment_date')
                            ->label('Data do Pagamento')
                            ->default(now())
                            ->required(),
                        FileUpload::make('attachment_path')
                            ->label('Comprovante de Pagamento (Anexo)')
                            ->disk('public')
                            ->directory('payables/receipts')
                            ->nullable(),
                        Textarea::make('notes')
                            ->label('Observações')
                            ->rows(2)
                            ->nullable(),
                    ])
                    ->action(function (Payable $record, array $data): void {
                        $amount = Money::parse((string) $data['amount']);
                        $account = CashAccount::findOrFail($data['cash_account_id']);
                        $method = PaymentMethod::findOrFail($data['payment_method_id']);

                        app(PayableService::class)->pay(
                            payable: $record,
                            amount: $amount,
                            account: $account,
                            method: $method,
                            paymentDate: $data['payment_date'],
                            attachmentPath: $data['attachment_path'] ?? null,
                            notes: $data['notes'] ?? null,
                            user: auth()->user()
                        );

                        Notification::make()
                            ->title('Pagamento registrado com sucesso!')
                            ->body('A despesa foi baixada e a saída lançada na conta bancária.')
                            ->success()
                            ->send();
                    }),

                ActionGroup::make([
                    Action::make('installments')
                        ->label('Parcelar Conta')
                        ->icon('heroicon-o-document-duplicate')
                        ->color('info')
                        ->visible(fn (Payable $record): bool => $record->paid_amount_cents->isZero() && $record->installment_number === 1 && $record->total_installments === 1)
                        ->modalHeading('Dividir em Parcelas')
                        ->form([
                            TextInput::make('installments')
                                ->label('Quantidade de Parcelas')
                                ->numeric()
                                ->minValue(2)
                                ->maxValue(24)
                                ->default(2)
                                ->required()
                                ->helperText('As parcelas mensais serão distribuídas sem perda de centavos.'),
                            TextInput::make('interval_days')
                                ->label('Intervalo entre Parcelas (Dias)')
                                ->numeric()
                                ->default(30)
                                ->required(),
                        ])
                        ->action(function (Payable $record, array $data): void {
                            app(PayableService::class)->createInstallments(
                                payable: $record,
                                installmentsCount: (int) $data['installments'],
                                intervalDays: (int) ($data['interval_days'] ?? 30)
                            );

                            Notification::make()
                                ->title('Título parcelado com sucesso!')
                                ->success()
                                ->send();
                        }),
                ]),
            ]);
    }
}
