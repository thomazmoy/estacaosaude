<?php

declare(strict_types=1);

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
                    ->label('Profissional Específico')
                    ->helperText('Deixe vazio para aplicar o bloqueio a toda a clínica (ex: feriado, reforma).')
                    ->relationship('professional', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->teamMember->name)
                    ->searchable()
                    ->preload()
                    ->default(null),
                DateTimePicker::make('starts_at')
                    ->label('Data e Horário de Início')
                    ->required(),
                DateTimePicker::make('ends_at')
                    ->label('Data e Horário de Término')
                    ->required(),
                Select::make('type')
                    ->label('Tipo de Exceção')
                    ->options(ScheduleExceptionType::class)
                    ->default(ScheduleExceptionType::Block->value)
                    ->required(),
                TextInput::make('reason')
                    ->label('Motivo / Justificativa')
                    ->helperText('Ex: Feriado Nacional, Congresso Médico, Folga, Horário Especial de Sábado')
                    ->default(null)
                    ->maxLength(255),
            ]);
    }
}
