<?php

namespace App\Filament\Resources\ScheduleExceptions\Schemas;

use App\Enums\ScheduleExceptionType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ScheduleExceptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('professional_id')
                    ->relationship('professional', 'id')
                    ->default(null),
                DateTimePicker::make('starts_at')
                    ->required(),
                DateTimePicker::make('ends_at')
                    ->required(),
                Select::make('type')
                    ->options(ScheduleExceptionType::class)
                    ->default('block')
                    ->required(),
                TextInput::make('reason')
                    ->default(null),
            ]);
    }
}
