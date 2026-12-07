<?php

declare(strict_types=1);

namespace App\Filament\Resources\Pages\Schemas;

use App\Enums\PublishStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('PageTabs')
                    ->tabs([
                        Tab::make('Conteúdo & Identificação')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('title')
                                        ->label('Título da Página')
                                        ->placeholder('Ex: Sobre Nós, Consultas Médicas, Equipe...')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('slug')
                                        ->label('Slug / URL Amigável')
                                        ->prefix('/')
                                        ->placeholder('Ex: sobre, consultas, equipe')
                                        ->required()
                                        ->maxLength(255),
                                ]),
                                Textarea::make('content')
                                    ->label('Texto Institucional / Apresentação')
                                    ->placeholder('Escreva o texto de apresentação, missão e história da clínica...')
                                    ->helperText('Texto institucional exibido na página (ex: história, propósito e missão da clínica).')
                                    ->rows(6)
                                    ->default(null)
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('Imagens da Clínica & Galeria')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                FileUpload::make('image_path')
                                    ->label('Foto Principal da Clínica (Fachada ou Recepção)')
                                    ->helperText('Imagem de destaque principal exibida na apresentação da clínica.')
                                    ->image()
                                    ->disk('public')
                                    ->directory('pages')
                                    ->imageEditor()
                                    ->columnSpanFull(),

                                FileUpload::make('gallery')
                                    ->label('Galeria de Fotos da Clínica (Estrutura, Consultórios e Equipamentos)')
                                    ->helperText('Faça o upload de múltiplas fotos para exibir a estrutura e tecnologia da clínica em um grid visual moderno.')
                                    ->multiple()
                                    ->reorderable()
                                    ->image()
                                    ->disk('public')
                                    ->directory('pages/gallery')
                                    ->panelLayout('grid')
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('SEO & Publicação')
                            ->icon(Heroicon::OutlinedGlobeAlt)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('meta_title')
                                        ->label('Título para SEO (Meta Title)')
                                        ->placeholder('Ex: Sobre a Clínica Estação Saúde | Nossa História e Estrutura')
                                        ->default(null)
                                        ->maxLength(255),
                                    Select::make('status')
                                        ->label('Status de Publicação')
                                        ->options(PublishStatus::class)
                                        ->default(PublishStatus::Published->value)
                                        ->required(),
                                ]),
                                Textarea::make('meta_description')
                                    ->label('Descrição para SEO (Meta Description)')
                                    ->placeholder('Resumo da página exibido no Google...')
                                    ->rows(3)
                                    ->default(null)
                                    ->columnSpanFull(),
                                Grid::make(2)->schema([
                                    FileUpload::make('og_image')
                                        ->label('Imagem Social (Open Graph)')
                                        ->image()
                                        ->disk('public')
                                        ->directory('seo'),
                                    Grid::make(1)->schema([
                                        Toggle::make('noindex')
                                            ->label('Ocultar dos Buscadores (noindex)')
                                            ->default(false)
                                            ->required(),
                                        DateTimePicker::make('published_at')
                                            ->label('Data de Publicação'),
                                    ]),
                                ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
