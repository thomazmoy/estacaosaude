<?php

declare(strict_types=1);

namespace App\Filament\Resources\Consultations\Schemas;

use App\Enums\PublishStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ConsultationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Título da Especialidade')
                    ->required()
                    ->maxLength(255),
                TextInput::make('specialty')
                    ->label('Especialidade Médica')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->label('Slug / URL Amigável')
                    ->required()
                    ->maxLength(255),
                Textarea::make('summary')
                    ->label('Breve Resumo')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('content')
                    ->label('Descrição Detalhada')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->label('Valor da Consulta')
                    ->numeric()
                    ->default(null)
                    ->prefix('R$'),
                FileUpload::make('image_path')
                    ->label('Foto / Imagem')
                    ->image()
                    ->disk('public')
                    ->directory('consultations'),
                TextInput::make('order')
                    ->label('Ordem de Exibição')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('meta_title')
                    ->label('Título para SEO (Meta Title)')
                    ->default(null)
                    ->maxLength(255),
                Textarea::make('meta_description')
                    ->label('Descrição para SEO (Meta Description)')
                    ->default(null)
                    ->columnSpanFull(),
                FileUpload::make('og_image')
                    ->label('Imagem Social (Open Graph)')
                    ->image()
                    ->disk('public')
                    ->directory('seo'),
                Toggle::make('noindex')
                    ->label('Ocultar dos Buscadores (noindex)')
                    ->default(false)
                    ->required(),
                Select::make('status')
                    ->label('Status de Publicação')
                    ->options(PublishStatus::class)
                    ->default(PublishStatus::Published->value)
                    ->required(),
                DateTimePicker::make('published_at')
                    ->label('Data de Publicação'),
            ]);
    }
}
