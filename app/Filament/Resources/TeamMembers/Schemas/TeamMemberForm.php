<?php

declare(strict_types=1);

namespace App\Filament\Resources\TeamMembers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome Completo')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->label('Slug / URL Amigável')
                    ->required()
                    ->maxLength(255),
                TextInput::make('role_title')
                    ->label('Especialidade / Cargo')
                    ->required()
                    ->maxLength(255),
                TextInput::make('registration_number')
                    ->label('Registro Profissional (CRM / CRO / RQE)')
                    ->helperText('Ex: CRM-SP 123456 / RQE 78910')
                    ->default(null)
                    ->maxLength(255),
                Textarea::make('bio')
                    ->label('Biografia e Qualificações')
                    ->default(null)
                    ->columnSpanFull(),
                FileUpload::make('photo_path')
                    ->label('Foto do Profissional')
                    ->image()
                    ->disk('public')
                    ->directory('team'),
                TextInput::make('order')
                    ->label('Ordem de Exibição')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Ativo no Site')
                    ->default(true)
                    ->required(),
            ]);
    }
}
