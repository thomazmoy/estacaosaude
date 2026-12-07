<?php

declare(strict_types=1);

namespace App\Filament\Resources\BenefitCardSubscriptions\Schemas;

use App\Enums\SubscriptionBillingCycle;
use App\Models\BenefitCardLead;
use App\Models\BenefitCardPlan;
use App\Models\Client;
use App\Models\ClinicUnit;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class BenefitCardSubscriptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('BenefitCardSubscriptionTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Titular & Plano')
                            ->icon(Heroicon::OutlinedIdentification)
                            ->schema([
                                Grid::make(2)->schema([
                                    Select::make('clinic_unit_id')
                                        ->label('Unidade da Clínica')
                                        ->options(ClinicUnit::where('is_active', true)->pluck('name', 'id'))
                                        ->default(fn () => auth()->user() ? auth()->user()->clinic_unit_id : ClinicUnit::where('is_headquarters', true)->value('id'))
                                        ->disabled(fn () => ! (auth()->user()?->isSuperAdmin() ?? false))
                                        ->dehydrated()
                                        ->required(),

                                    Select::make('client_id')
                                        ->label('Paciente / Titular do Cartão')
                                        ->options(Client::query()->orderBy('name')->pluck('name', 'id'))
                                        ->searchable()
                                        ->preload()
                                        ->required(),
                                ]),

                                Grid::make(2)->schema([
                                    Select::make('benefit_card_plan_id')
                                        ->label('Plano do Cartão de Benefícios')
                                        ->options(BenefitCardPlan::where('status', 'published')->pluck('title', 'id'))
                                        ->searchable()
                                        ->preload()
                                        ->required(),

                                    Select::make('benefit_card_lead_id')
                                        ->label('Lead de Origem (Opcional)')
                                        ->options(BenefitCardLead::where('status', 'new')->pluck('name', 'id'))
                                        ->searchable()
                                        ->preload()
                                        ->placeholder('Nenhum / Adesão direta'),
                                ]),
                            ]),

                        Tab::make('Faturamento & Cobrança')
                            ->icon(Heroicon::OutlinedCurrencyDollar)
                            ->schema([
                                Grid::make(2)->schema([
                                    Select::make('billing_cycle')
                                        ->label('Ciclo de Cobrança')
                                        ->options([
                                            SubscriptionBillingCycle::Monthly->value => SubscriptionBillingCycle::Monthly->getLabel(),
                                            SubscriptionBillingCycle::Annual->value => SubscriptionBillingCycle::Annual->getLabel(),
                                        ])
                                        ->default(SubscriptionBillingCycle::Monthly->value)
                                        ->required(),

                                    TextInput::make('due_day')
                                        ->label('Dia de Vencimento Mensal')
                                        ->numeric()
                                        ->minValue(1)
                                        ->maxValue(28)
                                        ->default(10)
                                        ->required()
                                        ->helperText('Dia fixo do mês para geração do boleto/cobrança recorrente (entre 1 e 28).'),
                                ]),

                                Textarea::make('notes')
                                    ->label('Observações da Assinatura')
                                    ->placeholder('Condições especiais, dependentes vinculados ou informações adicionais...')
                                    ->rows(3)
                                    ->columnSpanFull()
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }
}
