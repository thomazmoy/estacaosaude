<?php

declare(strict_types=1);

namespace App\Filament\Resources\CashAccounts\Schemas;

use App\Enums\CashAccountType;
use App\Support\Money;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class CashAccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('CashAccountTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Identificação da Conta / Caixa')
                            ->icon(Heroicon::OutlinedBanknotes)
                            ->schema([
                                Grid::make(2)->schema([
                                    Select::make('clinic_unit_id')
                                        ->label('Unidade da Clínica')
                                        ->relationship(
                                            'clinicUnit',
                                            'name',
                                            modifyQueryUsing: fn (Builder $query): Builder => auth()->user()?->isSuperAdmin()
                                                ? $query
                                                : $query->whereKey(auth()->user()?->clinic_unit_id),
                                        )
                                        ->default(fn (): ?int => auth()->user()?->clinic_unit_id)
                                        ->disabled(fn (): bool => ! (bool) auth()->user()?->isSuperAdmin())
                                        ->dehydrated()
                                        ->required()
                                        ->helperText('Toda conta bancária ou caixa físico pertence obrigatoriamente a uma unidade.'),

                                    Select::make('type')
                                        ->label('Tipo de Conta')
                                        ->options(CashAccountType::class)
                                        ->required(),
                                ]),

                                Grid::make(2)->schema([
                                    TextInput::make('name')
                                        ->label('Nome da Conta / Caixa')
                                        ->placeholder('Ex: Caixa Recepção Balcão 01, Conta Corrente Santander...')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('initial_balance_cents')
                                        ->label('Saldo Inicial (R$)')
                                        ->placeholder('0,00')
                                        ->prefix('R$')
                                        ->formatStateUsing(fn ($state): string => $state instanceof Money ? $state->toDecimal() : ($state ? number_format((float) $state / 100, 2, '.', '') : '0.00'))
                                        ->dehydrateStateUsing(fn ($state): Money => Money::parse((string) ($state ?: '0')))
                                        ->required()
                                        ->helperText('Saldo de partida para a conciliação financeira.'),
                                ]),

                                Toggle::make('is_active')
                                    ->label('Conta Ativa')
                                    ->default(true),
                            ]),

                        Tab::make('Dados Bancários & Observações')
                            ->icon(Heroicon::OutlinedBuildingLibrary)
                            ->schema([
                                Grid::make(3)->schema([
                                    TextInput::make('bank_name')
                                        ->label('Banco / Instituição')
                                        ->placeholder('Ex: Banco do Brasil, Itaú, Bradesco...')
                                        ->maxLength(255),

                                    TextInput::make('agency')
                                        ->label('Agência')
                                        ->placeholder('Ex: 1234-5')
                                        ->maxLength(50),

                                    TextInput::make('account_number')
                                        ->label('Número da Conta')
                                        ->placeholder('Ex: 123456-7')
                                        ->maxLength(50),
                                ]),

                                Textarea::make('notes')
                                    ->label('Observações Internas')
                                    ->placeholder('Finalidade da conta, chave PIX institucional ou outras informações...')
                                    ->rows(3)
                                    ->columnSpanFull()
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }
}
