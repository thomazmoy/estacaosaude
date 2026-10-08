<?php

declare(strict_types=1);

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome do Parceiro ou Convênio')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('logo_path')
                    ->label('Logotipo do Parceiro / Convênio')
                    ->image()
                    ->disk('public')
                    ->directory('partners')
                    ->required(),
                TextInput::make('website_url')
                    ->label('Link do Site Oficial (Opcional)')
                    ->url()
                    ->default(null)
                    ->maxLength(255),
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
