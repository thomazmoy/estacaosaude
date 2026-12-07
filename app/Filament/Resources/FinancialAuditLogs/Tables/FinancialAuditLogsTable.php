<?php

declare(strict_types=1);

namespace App\Filament\Resources\FinancialAuditLogs\Tables;

use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FinancialAuditLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Data / Hora')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),

                TextColumn::make('event')
                    ->label('Evento')
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        str_contains($state, 'refund') || str_contains($state, 'cancel') || str_contains($state, 'suspend') => 'danger',
                        str_contains($state, 'discount') || str_contains($state, 'reopen') || str_contains($state, 'reminder') => 'warning',
                        str_contains($state, 'receive') || str_contains($state, 'paid') || str_contains($state, 'approve') => 'success',
                        default => 'info',
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Operador')
                    ->placeholder('Sistema / Automático')
                    ->weight('bold')
                    ->searchable(),

                TextColumn::make('description')
                    ->label('Descrição')
                    ->limit(55)
                    ->searchable(),

                TextColumn::make('clinicUnit.name')
                    ->label('Unidade')
                    ->badge()
                    ->color('gray')
                    ->placeholder('Geral')
                    ->visible(fn (): bool => auth()->user()?->isSuperAdmin() ?? false),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->label('Tipo de Operação')
                    ->options([
                        'receivable.discount_applied' => 'Desconto Concedido',
                        'payment.received' => 'Recebimento Registrado',
                        'payment.refunded' => 'Estorno de Recebimento',
                        'payable.created' => 'Conta a Pagar Criada',
                        'payable.paid' => 'Conta a Pagar Liquidada',
                        'payable.payment_refunded' => 'Estorno de Conta a Pagar',
                        'account.transfer' => 'Transferência entre Contas',
                        'cash_register.opened' => 'Abertura de Caixa',
                        'cash_register.closed' => 'Fechamento de Caixa',
                        'cash_register.reopened' => 'Reabertura de Caixa',
                        'cash_register.movement' => 'Sangria / Suprimento',
                        'insurance_batch.reconciled' => 'Conciliação de Lote de Convênio',
                        'commission.settlement_approved' => 'Repasse Aprovado',
                        'commission.settlement_cancelled' => 'Repasse Cancelado',
                        'subscription.created' => 'Adesão ao Cartão',
                        'subscription.cancelled' => 'Cancelamento de Assinatura',
                        'receipt.emailed' => 'Recibo Enviado por E-mail',
                        'billing.reminder_sent' => 'Lembrete de Cobrança Enviado',
                    ]),

                Filter::make('created_at')
                    ->schema([
                        DatePicker::make('from')->label('De'),
                        DatePicker::make('until')->label('Até'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $q, string $date) => $q->whereDate('created_at', '>=', $date))
                        ->when($data['until'] ?? null, fn (Builder $q, string $date) => $q->whereDate('created_at', '<=', $date))),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
