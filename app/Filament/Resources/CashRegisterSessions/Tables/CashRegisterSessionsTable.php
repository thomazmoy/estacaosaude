<?php

declare(strict_types=1);

namespace App\Filament\Resources\CashRegisterSessions\Tables;

use App\Enums\CashAccountType;
use App\Enums\CashMovementType;
use App\Enums\CashRegisterStatus;
use App\Models\CashAccount;
use App\Models\CashRegisterSession;
use App\Models\ClinicUnit;
use App\Services\Finance\CashRegisterService;
use App\Support\Money;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CashRegisterSessionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('opened_at', 'desc')
            ->columns([
                TextColumn::make('clinicUnit.name')
                    ->label('Unidade')
                    ->visible(fn (): bool => auth()->user() ? auth()->user()->isSuperAdmin() : false)
                    ->sortable(),
                TextColumn::make('cashAccount.name')
                    ->label('Conta / Gaveta')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Operador')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
                TextColumn::make('opened_at')
                    ->label('Abertura')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('closed_at')
                    ->label('Fechamento')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Em aberto')
                    ->sortable(),
                TextColumn::make('opening_balance_cents')
                    ->label('Troco')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format()),
                TextColumn::make('total_in_cents')
                    ->label('Entradas')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->color('success'),
                TextColumn::make('total_out_cents')
                    ->label('Saídas')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->color('danger'),
                TextColumn::make('expected_balance_cents')
                    ->label('Saldo Esperado')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : Money::fromCents((int) $state)->format())
                    ->weight('bold'),
                TextColumn::make('counted_balance_cents')
                    ->label('Saldo Contado')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : ($state ? Money::fromCents((int) $state)->format() : '—'))
                    ->placeholder('—'),
                TextColumn::make('difference_cents')
                    ->label('Divergência')
                    ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->format() : ($state !== null ? Money::fromCents((int) $state)->format() : '—'))
                    ->badge()
                    ->color(function ($state): string {
                        if ($state === null) {
                            return 'gray';
                        }
                        $cents = $state instanceof Money ? $state->cents : (int) $state;
                        if ($cents === 0) {
                            return 'success';
                        }

                        return $cents < 0 ? 'danger' : 'warning';
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        CashRegisterStatus::Open->value => 'Aberto',
                        CashRegisterStatus::Closed->value => 'Fechado',
                    ]),
                SelectFilter::make('clinic_unit_id')
                    ->label('Unidade')
                    ->relationship('clinicUnit', 'name')
                    ->visible(fn (): bool => auth()->user() ? auth()->user()->isSuperAdmin() : false),
            ])
            ->headerActions([
                Action::make('openSession')
                    ->label('Abrir Caixa')
                    ->icon(Heroicon::OutlinedLockOpen)
                    ->color('success')
                    ->visible(fn (): bool => auth()->user()?->can('create', CashRegisterSession::class) ?? false)
                    ->form(function (): array {
                        $user = auth()->user();
                        $unitId = $user?->clinic_unit_id;

                        return [
                            Select::make('clinic_unit_id')
                                ->label('Unidade')
                                ->options(ClinicUnit::pluck('name', 'id'))
                                ->default($unitId)
                                ->required()
                                ->live()
                                ->visible(fn (): bool => $user ? $user->isSuperAdmin() : false),
                            Select::make('cash_account_id')
                                ->label('Conta de Caixa (Gaveta / Balcão)')
                                ->options(function (callable $get) use ($unitId): array {
                                    $targetUnitId = $get('clinic_unit_id') ?? $unitId;
                                    $openAccountIds = CashRegisterSession::where('status', CashRegisterStatus::Open)->pluck('cash_account_id');

                                    return CashAccount::query()
                                        ->when($targetUnitId, fn (Builder $q) => $q->where('clinic_unit_id', $targetUnitId))
                                        ->where('type', CashAccountType::CashDrawer)
                                        ->where('is_active', true)
                                        ->whereNotIn('id', $openAccountIds)
                                        ->pluck('name', 'id')
                                        ->all();
                                })
                                ->required()
                                ->helperText('Apenas contas físicas do tipo Caixa Balcão sem sessão aberta.'),
                            TextInput::make('opening_balance')
                                ->label('Troco Inicial (R$)')
                                ->prefix('R$')
                                ->default('0,00')
                                ->required(),
                        ];
                    })
                    ->action(function (array $data): void {
                        $user = auth()->user();
                        $unitId = (int) ($data['clinic_unit_id'] ?? $user?->clinic_unit_id);
                        $unit = ClinicUnit::findOrFail($unitId);
                        $account = CashAccount::findOrFail((int) $data['cash_account_id']);
                        $openingBalance = Money::parse((string) $data['opening_balance']);

                        try {
                            app(CashRegisterService::class)->openSession($unit, $account, $user, $openingBalance);

                            Notification::make()
                                ->title('Caixa aberto com sucesso!')
                                ->body(sprintf('Sessão iniciada para a conta "%s" com troco de %s.', $account->name, $openingBalance->format()))
                                ->success()
                                ->send();
                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Erro ao abrir caixa')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('movement')
                        ->label('Sangria / Suprimento')
                        ->icon(Heroicon::OutlinedArrowsRightLeft)
                        ->color('info')
                        ->visible(fn (CashRegisterSession $record): bool => auth()->user()?->can('movement', $record) ?? false)
                        ->form([
                            Select::make('type')
                                ->label('Tipo de Movimentação')
                                ->options([
                                    CashMovementType::Suprimento->value => 'Suprimento (Entrada de Troco / Reforço)',
                                    CashMovementType::Sangria->value => 'Sangria (Retirada de Dinheiro para Cofre)',
                                ])
                                ->required()
                                ->default(CashMovementType::Sangria->value),
                            TextInput::make('amount')
                                ->label('Valor (R$)')
                                ->prefix('R$')
                                ->required(),
                            TextInput::make('reason')
                                ->label('Motivo / Justificativa')
                                ->required()
                                ->placeholder('Ex: Retirada de excesso para cofre / Reforço de moedas'),
                        ])
                        ->action(function (CashRegisterSession $record, array $data): void {
                            $user = auth()->user();
                            $type = CashMovementType::from((string) $data['type']);
                            $amount = Money::parse((string) $data['amount']);
                            $reason = (string) $data['reason'];

                            try {
                                app(CashRegisterService::class)->addMovement($record, $user, $type, $amount, $reason);

                                Notification::make()
                                    ->title(sprintf('%s registrada com sucesso!', $type->label()))
                                    ->body(sprintf('Valor: %s | Motivo: %s', $amount->format(), $reason))
                                    ->success()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Erro ao registrar movimentação')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                    Action::make('closeSession')
                        ->label('Fechar Caixa')
                        ->icon(Heroicon::OutlinedLockClosed)
                        ->color('warning')
                        ->visible(fn (CashRegisterSession $record): bool => auth()->user()?->can('close', $record) ?? false)
                        ->modalHeading('Conferência e Fechamento de Caixa')
                        ->modalDescription(fn (CashRegisterSession $record): string => sprintf(
                            'Troco: %s | Entradas: %s | Saídas: %s | Saldo em Caixa Esperado: %s',
                            $record->opening_balance_cents->format(),
                            $record->total_in_cents->format(),
                            $record->total_out_cents->format(),
                            $record->expected_balance_cents->format()
                        ))
                        ->form([
                            TextInput::make('counted_balance')
                                ->label('Valor Contado em Gaveta (R$)')
                                ->prefix('R$')
                                ->required()
                                ->helperText('Conte o dinheiro físico em gaveta e digite o valor exato apurado.'),
                            Textarea::make('closing_notes')
                                ->label('Observações do Fechamento')
                                ->placeholder('Justifique caso haja divergência (sobra ou falta).'),
                        ])
                        ->action(function (CashRegisterSession $record, array $data): void {
                            $user = auth()->user();
                            $countedBalance = Money::parse((string) $data['counted_balance']);
                            $closingNotes = isset($data['closing_notes']) ? (string) $data['closing_notes'] : null;

                            try {
                                $closed = app(CashRegisterService::class)->closeSession($record, $user, $countedBalance, $closingNotes);

                                $diff = $closed->difference_cents;
                                $diffMsg = $diff && ! $diff->isZero()
                                    ? sprintf(' | Divergência apurada: %s', $diff->format())
                                    : ' | Saldo conferido sem divergências.';

                                Notification::make()
                                    ->title('Caixa fechado com sucesso!')
                                    ->body(sprintf('Saldo contado: %s%s', $countedBalance->format(), $diffMsg))
                                    ->color($diff && ! $diff->isZero() ? 'warning' : 'success')
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Erro ao fechar caixa')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                    Action::make('reopenSession')
                        ->label('Reabrir Caixa')
                        ->icon(Heroicon::OutlinedLockOpen)
                        ->color('danger')
                        ->visible(fn (CashRegisterSession $record): bool => auth()->user()?->can('reopen', $record) ?? false)
                        ->form([
                            Textarea::make('reason')
                                ->label('Motivo da Reabertura')
                                ->required()
                                ->placeholder('Justifique o motivo pelo qual este caixa já fechado precisa ser reaberto.'),
                        ])
                        ->action(function (CashRegisterSession $record, array $data): void {
                            $user = auth()->user();
                            $reason = (string) $data['reason'];

                            try {
                                app(CashRegisterService::class)->reopenSession($record, $user, $reason);

                                Notification::make()
                                    ->title('Caixa reaberto com sucesso!')
                                    ->body(sprintf('Sessão #%d reaberta.', $record->id))
                                    ->warning()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Erro ao reabrir caixa')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                ]),
            ]);
    }
}
