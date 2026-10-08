<?php

namespace App\Filament\Resources\Appointments\Schemas;

use App\Enums\AppointmentStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AppointmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('professional_id')
                    ->relationship('professional', 'id')
                    ->required(),
                TextInput::make('bookable_type')
                    ->required(),
                TextInput::make('bookable_id')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('starts_at')
                    ->required(),
                DateTimePicker::make('ends_at')
                    ->required(),
                Select::make('status')
                    ->options(AppointmentStatus::class)
                    ->default('pending')
                    ->required(),
                TextInput::make('patient_name')
                    ->required(),
                TextInput::make('patient_phone')
                    ->tel()
                    ->required(),
                TextInput::make('patient_email')
                    ->email()
                    ->required(),
                Textarea::make('notes')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('cancel_token_hash')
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
