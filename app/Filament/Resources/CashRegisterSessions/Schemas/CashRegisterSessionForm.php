<?php

declare(strict_types=1);

namespace App\Filament\Resources\CashRegisterSessions\Schemas;

use App\Support\Money;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class CashRegisterSessionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('CashRegisterSessionTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Sessão & Operador')
                            ->icon(Heroicon::OutlinedUserCircle)
                            ->schema([
                                Grid::make(3)->schema([
                                    Select::make('clinic_unit_id')
                                        ->label('Unidade da Clínica')
                                        ->relationship('clinicUnit', 'name')
                                        ->disabled()
                                        ->required(),

                                    Select::make('cash_account_id')
                                        ->label('Conta / Gaveta de Caixa')
                                        ->relationship('cashAccount', 'name')
                                        ->disabled()
                                        ->required(),

                                    Select::make('user_id')
                                        ->label('Operador Responsável')
                                        ->relationship('user', 'name')
                                        ->disabled()
                                        ->required(),
                                ]),

                                Grid::make(3)->schema([
                                    TextInput::make('status')
                                        ->label('Status da Sessão')
                                        ->disabled(),

                                    DateTimePicker::make('opened_at')
                                        ->label('Data / Hora de Abertura')
                                        ->disabled(),

                                    DateTimePicker::make('closed_at')
                                        ->label('Data / Hora de Fechamento')
                                        ->disabled(),
                                ]),
                            ]),

                        Tab::make('Conferência & Movimentação')
                            ->icon(Heroicon::OutlinedCurrencyDollar)
                            ->schema([
                                Grid::make(3)->schema([
                                    TextInput::make('opening_balance_cents')
                                        ->label('Troco Inicial')
                                        ->prefix('R$')
                                        ->formatStateUsing(fn ($state) => $state instanceof Money ? $state->format() : (is_numeric($state) ? number_format(((float) $state) / 100, 2, ',', '.') : $state))
                                        ->disabled(),

                                    TextInput::make('total_in_cents')
                                        ->label('Total de Entradas')
                                        ->prefix('R$')
                                        ->formatStateUsing(fn ($state) => $state instanceof Money ? $state->format() : (is_numeric($state) ? number_format(((float) $state) / 100, 2, ',', '.') : $state))
                                        ->disabled(),

                                    TextInput::make('total_out_cents')
                                        ->label('Total de Saídas / Sangrias')
                                        ->prefix('R$')
                                        ->formatStateUsing(fn ($state) => $state instanceof Money ? $state->format() : (is_numeric($state) ? number_format(((float) $state) / 100, 2, ',', '.') : $state))
                                        ->disabled(),
                                ]),

                                Grid::make(3)->schema([
                                    TextInput::make('expected_balance_cents')
                                        ->label('Saldo Esperado (Sistema)')
                                        ->prefix('R$')
                                        ->formatStateUsing(fn ($state) => $state instanceof Money ? $state->format() : (is_numeric($state) ? number_format(((float) $state) / 100, 2, ',', '.') : $state))
                                        ->disabled(),

                                    TextInput::make('counted_balance_cents')
                                        ->label('Saldo Físico Contado')
                                        ->prefix('R$')
                                        ->formatStateUsing(fn ($state) => $state instanceof Money ? $state->format() : (is_numeric($state) ? number_format(((float) $state) / 100, 2, ',', '.') : $state))
                                        ->disabled(),

                                    TextInput::make('difference_cents')
                                        ->label('Divergência Apurada')
                                        ->prefix('R$')
                                        ->formatStateUsing(fn ($state) => $state instanceof Money ? $state->format() : (is_numeric($state) ? number_format(((float) $state) / 100, 2, ',', '.') : $state))
                                        ->disabled(),
                                ]),

                                Textarea::make('closing_notes')
                                    ->label('Justificativa / Observações do Fechamento')
                                    ->rows(3)
                                    ->disabled()
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }
}
