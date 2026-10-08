<?php

namespace App\Filament\Resources\Professionals\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProfessionalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('team_member_id')
                    ->relationship('teamMember', 'name')
                    ->required(),
                TextInput::make('slot_minutes')
                    ->required()
                    ->numeric()
                    ->default(30),
                TextInput::make('buffer_minutes')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('min_notice_hours')
                    ->required()
                    ->numeric()
                    ->default(2),
                TextInput::make('max_days_ahead')
                    ->required()
                    ->numeric()
                    ->default(60),
                Toggle::make('accepts_online')
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
