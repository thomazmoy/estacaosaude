<?php

declare(strict_types=1);

namespace App\Filament\Resources\InsuranceBatches\Tables;

use App\Enums\GlosaStatus;
use App\Enums\InsuranceBatchStatus;
use App\Models\CashAccount;
use App\Models\Convenio;
use App\Models\InsuranceBatch;
use App\Models\PaymentMethod;
use App\Services\Finance\InsuranceBatchService;
use App\Support\Money;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class InsuranceBatchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('batch_number')
                    ->label('Nº do Lote')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('clinicUnit.name')
                    ->label('Unidade')
                    ->visible(fn (): bool => auth()->user() ? auth()->user()->isSuperAdmin() : false)
                    ->sortable(),

                TextColumn::make('convenio.name')
                    ->label('Convênio')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('competence')
                    ->label('Competência')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),

                TextColumn::make('total_items')
                    ->label('Qtd. Guias')
                    ->sortable(),

                TextColumn::make('total_expected_cents')
                    ->label('Valor Faturado')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('total_paid_cents')
                    ->label('Valor Recebido')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->color('success')
                    ->sortable(),

                TextColumn::make('total_glosa_cents')
                    ->label('Total Glosado')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->color(fn ($state): string => ($state instanceof Money ? $state->isPositive() : (int) $state > 0) ? 'danger' : 'gray')
                    ->sortable(),

                TextColumn::make('payment_date')
                    ->label('Data Liquidação')
                    ->date('d/m/Y')
                    ->placeholder('Em aberto')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status do Lote')
                    ->options([
                        InsuranceBatchStatus::Draft->value => 'Aberto / Em Digitação',
                        InsuranceBatchStatus::Submitted->value => 'Enviado ao Convênio',
                        InsuranceBatchStatus::Paid->value => 'Liquidado',
                        InsuranceBatchStatus::PartiallyGlosado->value => 'Liquidado com Glosa',
                        InsuranceBatchStatus::Cancelled->value => 'Cancelado',
                    ]),

                SelectFilter::make('convenio_id')
                    ->label('Convênio')
                    ->options(Convenio::pluck('name', 'id')),

                SelectFilter::make('clinic_unit_id')
                    ->label('Unidade')
                    ->relationship('clinicUnit', 'name')
                    ->visible(fn (): bool => auth()->user() ? auth()->user()->isSuperAdmin() : false),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),

                    Action::make('submit')
                        ->label('Enviar ao Convênio')
                        ->icon(Heroicon::OutlinedPaperAirplane)
                        ->color('info')
                        ->visible(fn (InsuranceBatch $record): bool => $record->isDraft())
                        ->requiresConfirmation()
                        ->modalHeading('Confirmar Envio do Lote')
                        ->modalDescription('Deseja marcar este lote como enviado para faturamento e análise pela operadora do convênio?')
                        ->action(function (InsuranceBatch $record): void {
                            try {
                                app(InsuranceBatchService::class)->submitBatch($record);

                                Notification::make()
                                    ->title('Lote enviado com sucesso!')
                                    ->body(sprintf('O lote %s foi marcado como enviado.', $record->batch_number))
                                    ->success()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Erro ao enviar lote')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),

                    Action::make('reconcile')
                        ->label('Conciliar e Liquidar Lote')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->color('success')
                        ->visible(fn (InsuranceBatch $record): bool => ! $record->isClosed())
                        ->form(function (InsuranceBatch $record): array {
                            return [
                                Select::make('cash_account_id')
                                    ->label('Conta de Crédito / Depósito')
                                    ->options(
                                        CashAccount::query()
                                            ->where('clinic_unit_id', $record->clinic_unit_id)
                                            ->where('is_active', true)
                                            ->pluck('name', 'id')
                                    )
                                    ->required(),

                                Select::make('payment_method_id')
                                    ->label('Forma de Pagamento')
                                    ->options(PaymentMethod::where('is_active', true)->pluck('name', 'id'))
                                    ->required(),

                                DatePicker::make('payment_date')
                                    ->label('Data do Pagamento')
                                    ->default(today())
                                    ->required(),

                                TextInput::make('total_paid')
                                    ->label('Valor Líquido Pago (R$)')
                                    ->prefix('R$')
                                    ->default($record->total_expected_cents->toDecimal())
                                    ->required()
                                    ->helperText('Valor total creditado na conta bancária pela operadora.'),

                                TextInput::make('total_glosa')
                                    ->label('Valor Total Glosado (R$)')
                                    ->prefix('R$')
                                    ->default('0,00')
                                    ->helperText('Se houver diferença retida pelo convênio.'),

                                TextInput::make('glosa_reason')
                                    ->label('Motivo Geral da Glosa')
                                    ->placeholder('Ex: Falta de elegibilidade / Procedimento não coberto')
                                    ->visible(fn (callable $get): bool => filled($get('total_glosa')) && $get('total_glosa') !== '0,00'),
                            ];
                        })
                        ->action(function (InsuranceBatch $record, array $data): void {
                            $account = CashAccount::findOrFail((int) $data['cash_account_id']);
                            $method = PaymentMethod::findOrFail((int) $data['payment_method_id']);
                            $paymentDate = Carbon::parse($data['payment_date']);
                            $paidTotal = Money::parse((string) $data['total_paid']);
                            $glosaTotal = Money::parse((string) ($data['total_glosa'] ?? '0,00'));
                            $glosaReason = isset($data['glosa_reason']) ? (string) $data['glosa_reason'] : null;

                            // Distribui proporcionalmente nas guias do lote para conciliação automática
                            $items = $record->items;
                            $count = $items->count();
                            $reconciledItems = [];

                            if ($count > 0) {
                                $paidSlices = $paidTotal->allocate($count);
                                $glosaSlices = $glosaTotal->allocate($count);

                                foreach ($items as $idx => $item) {
                                    $itemPaid = $paidSlices[$idx] ?? Money::zero();
                                    $itemGlosa = $glosaSlices[$idx] ?? Money::zero();

                                    $reconciledItems[] = [
                                        'item_id' => $item->id,
                                        'paid_cents' => $itemPaid->cents,
                                        'glosa_cents' => $itemGlosa->cents,
                                        'glosa_status' => $itemGlosa->isPositive() ? GlosaStatus::Accepted->value : null,
                                        'glosa_reason' => $glosaReason,
                                    ];
                                }
                            }

                            try {
                                $closed = app(InsuranceBatchService::class)->reconcileBatch(
                                    batch: $record,
                                    account: $account,
                                    method: $method,
                                    paymentDate: $paymentDate,
                                    reconciledItems: $reconciledItems,
                                    user: auth()->user()
                                );

                                Notification::make()
                                    ->title('Lote conciliado e liquidado com sucesso!')
                                    ->body(sprintf('Recebido: %s | Glosa: %s | Status: %s', $closed->total_paid_cents->format(), $closed->total_glosa_cents->format(), $closed->status->label()))
                                    ->success()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Erro ao conciliar lote')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),

                    Action::make('cancel')
                        ->label('Cancelar Lote')
                        ->icon(Heroicon::OutlinedXCircle)
                        ->color('danger')
                        ->visible(fn (InsuranceBatch $record): bool => ! $record->isClosed())
                        ->form([
                            Textarea::make('reason')
                                ->label('Motivo do Cancelamento')
                                ->required(),
                        ])
                        ->action(function (InsuranceBatch $record, array $data): void {
                            try {
                                app(InsuranceBatchService::class)->cancelBatch($record, (string) $data['reason']);

                                Notification::make()
                                    ->title('Lote cancelado com sucesso!')
                                    ->body('Os títulos foram liberados para um novo faturamento.')
                                    ->warning()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Erro ao cancelar lote')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                ]),
            ]);
    }
}
