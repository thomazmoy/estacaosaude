<?php

declare(strict_types=1);

namespace App\Filament\Resources\Testimonials\Schemas;

use App\Enums\PublishStatus;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('author_name')
                    ->label('Nome do Paciente / Autor')
                    ->required()
                    ->maxLength(255),
                TextInput::make('author_subtitle')
                    ->label('Cidade / Subtítulo')
                    ->helperText('Ex: São Paulo, SP ou Paciente desde 2022')
                    ->default(null)
                    ->maxLength(255),
                FileUpload::make('author_photo')
                    ->label('Foto do Paciente (Opcional)')
                    ->image()
                    ->disk('public')
                    ->directory('testimonials'),
                Textarea::make('content')
                    ->label('Depoimento / Relato da Experiência')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('rating')
                    ->label('Avaliação (Estrelas de 1 a 5)')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(5)
                    ->default(5),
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
