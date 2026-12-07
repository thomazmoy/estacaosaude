<?php

declare(strict_types=1);

namespace App\Filament\Resources\ConvenioPrices\Schemas;

use App\Models\Convenio;
use App\Models\Professional;
use App\Support\Money;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ConvenioPriceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('ConvenioPriceTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Convênio & Procedimento')
                            ->icon(Heroicon::OutlinedShieldCheck)
                            ->schema([
                                Grid::make(2)->schema([
                                    Select::make('convenio_id')
                                        ->label('Operadora de Convênio')
                                        ->options(Convenio::where('is_active', true)->pluck('name', 'id'))
                                        ->searchable()
                                        ->preload()
                                        ->required(),

                                    Select::make('procedure_type')
                                        ->label('Tipo de Atendimento')
                                        ->options([
                                            'consultation' => 'Consulta Médica',
                                            'exam' => 'Exame e Diagnóstico',
                                            'combo' => 'Combo / Check-up',
                                            'therapy' => 'Terapia',
                                            'dentistry' => 'Odontologia',
                                        ])
                                        ->required()
                                        ->live(),
                                ]),

                                Grid::make(2)->schema([
                                    Select::make('procedure_id')
                                        ->label('Procedimento / Especialidade')
                                        ->options(fn (callable $get): array => Professional::getActiveBookablesForCategory($get('procedure_type')))
                                        ->searchable()
                                        ->preload()
                                        ->required(),

                                    TextInput::make('code')
                                        ->label('Código TUSS / Tabela do Convênio')
                                        ->placeholder('Ex: 10101012')
                                        ->maxLength(50)
                                        ->helperText('Código do procedimento para faturamento e guias TISS.'),
                                ]),
                            ]),

                        Tab::make('Valores & Coparticipação')
                            ->icon(Heroicon::OutlinedCurrencyDollar)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('price_cents')
                                        ->label('Valor Convênio (R$)')
                                        ->placeholder('0,00')
                                        ->prefix('R$')
                                        ->required()
                                        ->helperText('Valor a ser faturado contra o convênio/operadora.')
                                        ->formatStateUsing(fn ($state) => $state instanceof Money ? $state->format() : (is_numeric($state) ? number_format(((float) $state) / 100, 2, ',', '.') : $state))
                                        ->dehydrateStateUsing(fn ($state) => Money::parse((string) $state)),

                                    TextInput::make('copay_cents')
                                        ->label('Coparticipação Paciente (R$)')
                                        ->placeholder('0,00')
                                        ->prefix('R$')
                                        ->default('0,00')
                                        ->helperText('Valor cobrado diretamente do paciente no balcão da recepção.')
                                        ->formatStateUsing(fn ($state) => $state instanceof Money ? $state->format() : (is_numeric($state) ? number_format(((float) $state) / 100, 2, ',', '.') : $state))
                                        ->dehydrateStateUsing(fn ($state) => Money::parse((string) $state)),
                                ]),
                            ]),

                        Tab::make('Vigência & Observações')
                            ->icon(Heroicon::OutlinedCalendar)
                            ->schema([
                                Grid::make(3)->schema([
                                    DatePicker::make('valid_from')
                                        ->label('Início da Vigência')
                                        ->placeholder('dd/mm/aaaa'),

                                    DatePicker::make('valid_until')
                                        ->label('Fim da Vigência')
                                        ->placeholder('dd/mm/aaaa'),

                                    Toggle::make('is_active')
                                        ->label('Preço Ativo')
                                        ->default(true),
                                ]),

                                Textarea::make('notes')
                                    ->label('Observações Internas')
                                    ->placeholder('Instruções para autorização prévia, regras de carência ou particularidades do convênio...')
                                    ->rows(3)
                                    ->columnSpanFull()
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }
}
