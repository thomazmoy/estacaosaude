<?php

declare(strict_types=1);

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
                    ->label('Profissional (Membro da Equipe)')
                    ->relationship('teamMember', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('slot_minutes')
                    ->label('Duração da Consulta (minutos)')
                    ->helperText('Tempo padrão de cada atendimento na grade horária.')
                    ->required()
                    ->numeric()
                    ->default(30),
                TextInput::make('buffer_minutes')
                    ->label('Intervalo de Limpeza / Descanso (minutos)')
                    ->helperText('Tempo de espera obrigatório entre um atendimento e outro.')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('min_notice_hours')
                    ->label('Antecedência Mínima para Reserva (horas)')
                    ->helperText('Tempo mínimo antes do horário para o paciente poder reservar online.')
                    ->required()
                    ->numeric()
                    ->default(2),
                TextInput::make('max_days_ahead')
                    ->label('Horizonte Máximo de Agendamento (dias no futuro)')
                    ->helperText('Quantos dias para frente a agenda aceita novas marcações.')
                    ->required()
                    ->numeric()
                    ->default(60),
                Toggle::make('accepts_online')
                    ->label('Disponível para Agendamento Online no Site')
                    ->default(true)
                    ->required(),
                Toggle::make('is_active')
                    ->label('Ativo na Agenda')
                    ->default(true)
                    ->required(),
            ]);
    }
}
