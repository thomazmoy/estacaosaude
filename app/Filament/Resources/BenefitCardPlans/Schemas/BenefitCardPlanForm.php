<?php

declare(strict_types=1);

namespace App\Filament\Resources\BenefitCardPlans\Schemas;

use App\Enums\PublishStatus;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BenefitCardPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Nome do Plano de Benefícios')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->label('Slug / URL Amigável')
                    ->required()
                    ->maxLength(255),
                Textarea::make('summary')
                    ->label('Breve Resumo do Plano')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('monthly_price')
                    ->label('Valor da Mensalidade')
                    ->numeric()
                    ->default(null)
                    ->prefix('R$'),
                Textarea::make('benefits_list')
                    ->label('Lista de Benefícios (um por linha)')
                    ->helperText('Digite cada vantagem em uma linha separada para gerar a lista de destaques.')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('rules_content')
                    ->label('Regulamento e Condições Gerais')
                    ->default(null)
                    ->columnSpanFull(),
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
            ]);
    }
}
