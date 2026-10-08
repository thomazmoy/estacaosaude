<?php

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
                    ->relationship('plan', 'title')
                    ->default(null),
                TextInput::make('name')
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->default(null),
                Textarea::make('message')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('status')
                    ->options(BenefitLeadStatus::class)
                    ->default('new')
                    ->required(),
                DateTimePicker::make('consent_at')
                    ->required(),
                TextInput::make('consent_text')
                    ->required(),
                TextInput::make('ip_hash')
                    ->required(),
            ]);
    }
}
