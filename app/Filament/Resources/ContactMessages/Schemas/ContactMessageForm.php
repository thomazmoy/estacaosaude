<?php

declare(strict_types=1);

namespace App\Filament\Resources\ContactMessages\Schemas;

use App\Enums\ContactMessageStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Tabs::make('ContactMessageTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Dados do Remetente')
                            ->icon(Heroicon::OutlinedUser)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('name')
                                        ->label('Nome do Remetente')
                                        ->placeholder('Ex: Carlos Eduardo Silveira')
                                        ->prefixIcon(Heroicon::OutlinedUser)
                                        ->required()
                                        ->maxLength(255),

                                    Select::make('status')
                                        ->label('Status do Atendimento')
                                        ->options(ContactMessageStatus::class)
                                        ->default(ContactMessageStatus::New->value)
                                        ->native(false)
                                        ->required(),
                                ]),

                                Grid::make(2)->schema([
                                    TextInput::make('phone')
                                        ->label('Telefone / WhatsApp')
                                        ->placeholder('(00) 00000-0000')
                                        ->prefixIcon(Heroicon::OutlinedPhone)
                                        ->tel()
                                        ->default(null)
                                        ->maxLength(50),

                                    TextInput::make('email')
                                        ->label('E-mail')
                                        ->placeholder('remetente@exemplo.com')
                                        ->prefixIcon(Heroicon::OutlinedEnvelope)
                                        ->email()
                                        ->required()
                                        ->maxLength(255),
                                ]),

                                Grid::make(2)->schema([
                                    TextInput::make('subject')
                                        ->label('Assunto da Mensagem')
                                        ->placeholder('Ex: Dúvida sobre exames, Convênios...')
                                        ->prefixIcon(Heroicon::OutlinedTag)
                                        ->default(null)
                                        ->maxLength(255),

                                    Grid::make(2)->schema([
                                        Toggle::make('is_read')
                                            ->label('Marcada como Lida')
                                            ->inline(false)
                                            ->required(),

                                        DateTimePicker::make('read_at')
                                            ->label('Data/Hora de Leitura')
                                            ->displayFormat('d/m/Y H:i')
                                            ->native(false),
                                    ]),
                                ]),
                            ]),

                        Tab::make('Conteúdo da Mensagem')
                            ->icon(Heroicon::OutlinedEnvelopeOpen)
                            ->schema([
                                Textarea::make('message')
                                    ->label('Mensagem Enviada')
                                    ->placeholder('Texto completo da mensagem submetida pelo formulário do site...')
                                    ->rows(7)
                                    ->required()
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('Conformidade LGPD & Auditoria')
                            ->icon(Heroicon::OutlinedShieldCheck)
                            ->schema([
                                Grid::make(3)->schema([
                                    DateTimePicker::make('consent_at')
                                        ->label('Data de Consentimento LGPD')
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
