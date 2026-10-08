<?php

declare(strict_types=1);

namespace App\Filament\Resources\Menus\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('location')
                    ->label('Posição / Localização no Layout')
                    ->helperText('Ex: header (cabeçalho) ou footer (rodapé)')
                    ->required()
                    ->maxLength(255),
                TextInput::make('title')
                    ->label('Título do Menu')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
