<?php

declare(strict_types=1);

namespace App\Filament\Resources\CommissionRules\Schemas;

use App\Enums\CommissionCalculationType;
use App\Models\CommissionRule;
use App\Models\Convenio;
use App\Models\Professional;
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

class CommissionRuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('CommissionRuleTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Profissional & Escopo')
                            ->icon(Heroicon::OutlinedUserGroup)
                            ->schema([
                                Grid::make(2)->schema([
                                    Select::make('professional_id')
                                        ->label('Profissional da Saúde')
                                        ->options(
                                            Professional::with('teamMember')
                                                ->get()
                                                ->mapWithKeys(fn (Professional $p) => [$p->id => $p->teamMember->name ?? "Profissional #{$p->id}"])
                                        )
                                        ->searchable()
                                        ->preload()
                                        ->required(),

                                    Select::make('convenio_id')
                                        ->label('Convênio (Vazio para Particular / Todos)')
                                        ->options(Convenio::where('is_active', true)->pluck('name', 'id'))
                                        ->placeholder('Particular / Todos os convênios')
                                        ->searchable()
                                        ->preload(),
                                ]),

                                Grid::make(2)->schema([
                                    Select::make('procedure_type')
                                        ->label('Tipo de Procedimento (Vazio para Todos)')
                                        ->options([
                                            'consultation' => 'Consulta Médica',
                                            'exam' => 'Exame e Diagnóstico',
                                            'combo' => 'Combo / Check-up',
                                            'therapy' => 'Terapia',
                                            'dentistry' => 'Odontologia',
                                        ])
                                        ->placeholder('Todos os tipos de atendimento')
                                        ->live(),

                                    Select::make('procedure_id')
                                        ->label('Procedimento Específico (Vazio para Todos)')
                                        ->options(fn (callable $get): array => Professional::getActiveBookablesForCategory($get('procedure_type')))
                                        ->placeholder('Todos do tipo selecionado')
                                        ->searchable()
                                        ->preload(),
                                ]),
                            ]),

                        Tab::make('Cálculo da Comissão')
                            ->icon(Heroicon::OutlinedCalculator)
                            ->schema([
                                Grid::make(2)->schema([
                                    Select::make('calculation_type')
                                        ->label('Tipo de Cálculo')
                                        ->options([
                                            CommissionCalculationType::Percentage->value => CommissionCalculationType::Percentage->getLabel(),
                                            CommissionCalculationType::FixedAmount->value => CommissionCalculationType::FixedAmount->getLabel(),
                                        ])
                                        ->default(CommissionCalculationType::Percentage->value)
                                        ->required()
                                        ->live(),

                                    Toggle::make('deduct_payment_fees')
                                        ->label('Deduzir taxas de operadoras de cartão do repasse')
                                        ->helperText('Quando ativo, o cálculo incide sobre o valor líquido recebido após desconto da maquininha.')
                                        ->default(true),
                                ]),

                                Grid::make(2)->schema([
                                    TextInput::make('percentage')
                                        ->label('Percentual de Repasse (%)')
                                        ->numeric()
                                        ->minValue(0)
                                        ->maxValue(100)
                                        ->step(0.01)
                                        ->placeholder('Ex: 50.00')
                                        ->visible(fn (callable $get) => $get('calculation_type') === CommissionCalculationType::Percentage->value || $get('calculation_type') === CommissionCalculationType::Percentage)
                                        ->required(fn (callable $get) => $get('calculation_type') === CommissionCalculationType::Percentage->value || $get('calculation_type') === CommissionCalculationType::Percentage),

                                    TextInput::make('fixed_amount_display')
                                        ->label('Valor Fixo de Repasse (R$)')
                                        ->prefix('R$')
                                        ->numeric()
                                        ->placeholder('0,00')
                                        ->visible(fn (callable $get) => $get('calculation_type') === CommissionCalculationType::FixedAmount->value || $get('calculation_type') === CommissionCalculationType::FixedAmount)
                                        ->required(fn (callable $get) => $get('calculation_type') === CommissionCalculationType::FixedAmount->value || $get('calculation_type') === CommissionCalculationType::FixedAmount)
                                        ->afterStateHydrated(function (TextInput $component, $state, ?CommissionRule $record): void {
                                            if ($record && $record->fixed_amount_cents) {
                                                $component->state($record->fixed_amount_cents->toDecimal());
                                            }
                                        })
                                        ->dehydrateStateUsing(fn ($state) => $state ? Money::fromDecimal((float) $state) : null)
                                        ->mutateDehydratedStateUsing(fn ($state) => $state)
                                        ->dehydrated(false),
                                ]),

                                TextInput::make('fixed_amount_cents')
                                    ->hidden()
                                    ->dehydrated(),
                            ]),

                        Tab::make('Status & Observações')
                            ->icon(Heroicon::OutlinedInformationCircle)
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Regra Ativa')
                                    ->default(true),

                                Textarea::make('notes')
                                    ->label('Observações do Acordo')
                                    ->placeholder('Condições especiais contratuais acordadas com o profissional...')
                                    ->rows(3)
                                    ->columnSpanFull()
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }
}
