<?php

declare(strict_types=1);

namespace App\Filament\Resources\BenefitCardLeads\Schemas;

use App\Enums\BenefitLeadStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BenefitCardLeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('plan_id')
                    ->label('Plano de Interesse')
                    ->relationship('plan', 'title')
                    ->default(null),
                TextInput::make('name')
                    ->label('Nome do Interessado')
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('Telefone / WhatsApp')
                    ->tel()
                    ->required()
                    ->maxLength(50),
                TextInput::make('email')
                    ->label('E-mail')
                    ->email()
                    ->default(null)
                    ->maxLength(255),
                Textarea::make('message')
                    ->label('Mensagem / Observação')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('status')
                    ->label('Status do Lead')
                    ->options(BenefitLeadStatus::class)
                    ->default(BenefitLeadStatus::New->value)
                    ->required(),
                DateTimePicker::make('consent_at')
                    ->label('Data do Consentimento LGPD')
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
