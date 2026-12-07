<?php

declare(strict_types=1);

namespace App\Filament\Resources\BenefitCardLeads\Schemas;

use App\Enums\BenefitLeadStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class BenefitCardLeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Tabs::make('BenefitCardLeadTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Dados do Lead')
                            ->icon(Heroicon::OutlinedUser)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('name')
                                        ->label('Nome do Interessado')
                                        ->placeholder('Ex: Mariana da Silva Oliveira')
                                        ->prefixIcon(Heroicon::OutlinedUser)
                                        ->required()
                                        ->maxLength(255),

                                    Select::make('status')
                                        ->label('Status do Lead')
                                        ->options(BenefitLeadStatus::class)
                                        ->default(BenefitLeadStatus::New->value)
                                        ->native(false)
                                        ->required(),
                                ]),

                                Grid::make(2)->schema([
                                    TextInput::make('phone')
                                        ->label('Telefone / WhatsApp')
                                        ->placeholder('(00) 00000-0000')
                                        ->prefixIcon(Heroicon::OutlinedPhone)
                                        ->tel()
                                        ->required()
                                        ->maxLength(50),

                                    TextInput::make('email')
                                        ->label('E-mail')
                                        ->placeholder('contato@exemplo.com')
                                        ->prefixIcon(Heroicon::OutlinedEnvelope)
                                        ->email()
                                        ->default(null)
                                        ->maxLength(255),
                                ]),

                                Select::make('plan_id')
                                    ->label('Plano de Interesse')
                                    ->placeholder('Selecione o plano desejado ou deixe em aberto...')
                                    ->relationship('plan', 'title')
                                    ->searchable()
                                    ->preload()
                                    ->prefixIcon(Heroicon::OutlinedCreditCard)
                                    ->helperText('Plano do cartão pelo qual o lead demonstrou interesse no site.')
                                    ->default(null),
                            ]),

                        Tab::make('Mensagem & Observações')
                            ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                            ->schema([
                                Textarea::make('message')
                                    ->label('Mensagem / Observação')
                                    ->placeholder('Observações enviadas pelo interessado no formulário do site...')
                                    ->rows(6)
                                    ->default(null)
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('Conformidade LGPD & Auditoria')
                            ->icon(Heroicon::OutlinedShieldCheck)
                            ->schema([
                                Grid::make(3)->schema([
                                    DateTimePicker::make('consent_at')
                                        ->label('Data do Consentimento LGPD')
                                        ->displayFormat('d/m/Y H:i:s')
                                        ->native(false)
                                        ->required(),

                                    TextInput::make('consent_text')
                                        ->label('Termo de Consentimento Aceito')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('ip_hash')
                                        ->label('Hash do IP (Anonimizado)')
                                        ->disabled()
                                        ->dehydrated()
                                        ->required()
                                        ->maxLength(64),
                                ]),
                            ]),
                    ]),
            ]);
    }
}
