<?php

declare(strict_types=1);

namespace App\Filament\Resources\Banners\Schemas;

use App\Enums\PublishStatus;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Título Principal do Banner')
                    ->default(null)
                    ->maxLength(255),
                TextInput::make('subtitle')
                    ->label('Subtítulo / Descrição Curta')
                    ->default(null)
                    ->maxLength(255),
                FileUpload::make('image_desktop')
                    ->label('Imagem Desktop (Tela Grande)')
                    ->image()
                    ->disk('public')
                    ->directory('banners')
                    ->required(),
                FileUpload::make('image_mobile')
                    ->label('Imagem Mobile (Celular)')
                    ->image()
                    ->disk('public')
                    ->directory('banners'),
                TextInput::make('button_text')
                    ->label('Texto do Botão de Ação')
                    ->helperText('Ex: Agendar Agora, Conheça Mais')
                    ->default(null)
                    ->maxLength(255),
                TextInput::make('button_link')
                    ->label('Link do Botão (URL ou Rota)')
                    ->helperText('Ex: /agendamento-online ou https://...')
                    ->default(null)
                    ->maxLength(255),
                TextInput::make('order')
                    ->label('Ordem de Exibição')
                    ->required()
                    ->numeric()
                    ->default(0),
                Select::make('status')
                    ->label('Status de Publicação')
                    ->options(PublishStatus::class)
                    ->default(PublishStatus::Published->value)
                    ->required(),
            ]);
    }
}
