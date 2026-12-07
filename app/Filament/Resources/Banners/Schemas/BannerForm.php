<?php

declare(strict_types=1);

namespace App\Filament\Resources\Banners\Schemas;

use App\Models\Banner;
use Filament\Forms\Components\FileUpload;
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
                TextInput::make('order')
                    ->label('Ordem de Exibição')
                    ->helperText('Ordem sequencial automática na lista de banners.')
                    ->numeric()
                    ->default(fn () => ((int) Banner::max('order')) + 1)
                    ->disabled()
                    ->dehydrated()
                    ->required(),
            ]);
    }
}
