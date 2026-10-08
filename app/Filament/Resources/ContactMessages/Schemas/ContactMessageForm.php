<?php

declare(strict_types=1);

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome do Remetente')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('E-mail')
                    ->email()
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('Telefone / WhatsApp')
                    ->tel()
                    ->default(null)
                    ->maxLength(50),
                TextInput::make('subject')
                    ->label('Assunto da Mensagem')
                    ->default(null)
                    ->maxLength(255),
                Textarea::make('message')
                    ->label('Conteúdo da Mensagem')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_read')
                    ->label('Mensagem Marcada como Lida')
                    ->required(),
                DateTimePicker::make('read_at')
                    ->label('Data e Hora de Leitura'),
                DateTimePicker::make('consent_at')
                    ->label('Data de Consentimento LGPD')
                    ->required(),
                TextInput::make('consent_text')
                    ->label('Termo de Consentimento Aceito')
                    ->required()
                    ->maxLength(255),
                TextInput::make('ip_hash')
                    ->label('Hash do IP (Anonimizado)')
                    ->disabled()
                    ->required()
                    ->maxLength(64),
            ]);
    }
}
