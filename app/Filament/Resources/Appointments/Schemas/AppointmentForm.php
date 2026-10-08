<?php

declare(strict_types=1);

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
                    ->label('Profissional Responsável')
                    ->relationship('professional', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->teamMember->name)
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('bookable_type')
                    ->label('Tipo de Procedimento')
                    ->helperText('Ex: consultation (consulta) ou exam (exame)')
                    ->required()
                    ->maxLength(50),
                TextInput::make('bookable_id')
                    ->label('ID do Procedimento')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('starts_at')
                    ->label('Data e Horário de Início')
                    ->required(),
                DateTimePicker::make('ends_at')
                    ->label('Data e Horário de Término')
                    ->required(),
                Select::make('status')
                    ->label('Status do Agendamento')
                    ->options(AppointmentStatus::class)
                    ->default(AppointmentStatus::Pending->value)
                    ->required(),
                TextInput::make('patient_name')
                    ->label('Nome Completo do Paciente')
                    ->required()
                    ->maxLength(255),
                TextInput::make('patient_phone')
                    ->label('Telefone / WhatsApp')
                    ->tel()
                    ->required()
                    ->maxLength(50),
                TextInput::make('patient_email')
                    ->label('E-mail do Paciente')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Textarea::make('notes')
                    ->label('Observações Internas da Clínica')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('cancel_token_hash')
                    ->label('Hash do Token de Cancelamento')
                    ->disabled()
                    ->required()
                    ->maxLength(64),
                DateTimePicker::make('consent_at')
                    ->label('Data de Consentimento LGPD')
                    ->required(),
                TextInput::make('consent_text')
                    ->label('Termo Aceito')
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
