<?php

declare(strict_types=1);

namespace App\Filament\Resources\PaymentMethods\Schemas;

use App\Enums\PaymentMethodType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PaymentMethodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('PaymentMethodTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Configurações Operacionais')
                            ->icon(Heroicon::OutlinedCreditCard)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('name')
                                        ->label('Nome da Forma de Pagamento')
                                        ->placeholder('Ex: PIX Recepção, Cartão de Crédito 1x, Dinheiro...')
                                        ->required()
                                        ->maxLength(255),

                                    Select::make('type')
                                        ->label('Tipo Operacional')
                                        ->options(PaymentMethodType::class)
                                        ->required(),
                                ]),

                                Grid::make(3)->schema([
                                    TextInput::make('fee_percentage')
                                        ->label('Taxa Operacional (%)')
                                        ->numeric()
                                        ->step(0.01)
                                        ->default(0.00)
                                        ->helperText('Ex: 2.50 para taxa de 2,5% descontada pela maquininha'),

                                    TextInput::make('compensation_days')
                                        ->label('Prazo de Compensação (Dias)')
                                        ->numeric()
                                        ->default(0)
                                        ->helperText('Prazo em dias corridos para liquidação na conta bancária'),

                                    TextInput::make('order')
                                        ->label('Ordem de Exibição')
                                        ->numeric()
                                        ->default(1)
                                        ->required(),
                                ]),

                                Toggle::make('is_active')
                                    ->label('Forma de Pagamento Ativa')
                                    ->default(true),
                            ]),

                        Tab::make('Observações & Regras')
                            ->icon(Heroicon::OutlinedInformationCircle)
                            ->schema([
                                Textarea::make('notes')
                                    ->label('Observações Internas')
                                    ->placeholder('Instruções para o recepcionista ou detalhes do contrato com a adquirente...')
                                    ->rows(4)
                                    ->columnSpanFull()
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }
}
