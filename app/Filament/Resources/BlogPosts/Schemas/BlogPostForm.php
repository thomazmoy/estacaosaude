<?php

declare(strict_types=1);

namespace App\Filament\Resources\BlogPosts\Schemas;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class BlogPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('BlogPostTabs')
                    ->tabs([
                        Tab::make('Artigo & Conteúdo')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->schema([
                                TextInput::make('title')
                                    ->label('Título do Artigo')
                                    ->placeholder('Ex: 5 hábitos para manter a saúde do coração em dia')
                                    ->required()
                                    ->maxLength(255),
                                Grid::make(2)->schema([
                                    Select::make('category')
                                        ->label('Categoria do Artigo')
                                        ->placeholder('Selecione ou crie uma categoria...')
                                        ->required()
                                        ->searchable()
                                        ->preload()
                                        ->options(fn () => BlogCategory::orderBy('name')->pluck('name', 'name')->toArray())
                                        ->createOptionForm([
                                            TextInput::make('name')
                                                ->label('Nome da Nova Categoria')
                                                ->placeholder('Ex: Cardiologia & Prevenção')
                                                ->required()
                                                ->maxLength(100),
                                        ])
                                        ->createOptionUsing(function (array $data): string {
                                            $name = trim($data['name']);
                                            $category = BlogCategory::firstOrCreate(
                                                ['name' => $name],
                                                ['slug' => Str::slug($name)]
                                            );

                                            return $category->name;
                                        }),
                                    TextInput::make('author_name')
                                        ->label('Autor / Médico Responsável')
                                        ->placeholder('Ex: Dra. Carolina Mendes, Equipe Clínica Base')
                                        ->maxLength(100),
                                ]),
                                TextInput::make('slug')
                                    ->label('Slug / URL Amigável')
                                    ->prefix('/blog/')
                                    ->formatStateUsing(fn ($state) => preg_replace('#^blog/#', '', (string) ($state ?? '')))
                                    ->dehydrateStateUsing(fn ($state) => filled($state) ? 'blog/'.ltrim(preg_replace('#^blog/#', '', (string) $state), '/') : null)
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('summary')
                                    ->label('Resumo do Artigo (Lead)')
                                    ->helperText('Apresentação breve exibida na listagem do blog e cards institucionais.')
                                    ->rows(3)
                                    ->columnSpanFull(),
                                RichEditor::make('content')
                                    ->label('Conteúdo Completo do Artigo')
                                    ->helperText('Texto completo do post, com títulos, parágrafos, listas e imagens.')
                                    ->required()
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('Imagem de Capa')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                FileUpload::make('image_path')
                                    ->label('Foto / Imagem de Destaque')
                                    ->helperText('Imagem principal de capa do artigo (formato 16:9 ou retrato).')
                                    ->image()
                                    ->disk('public')
                                    ->directory('blog')
                                    ->maxSize(5120)
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('SEO & Publicação')
                            ->icon(Heroicon::OutlinedGlobeAlt)
                            ->schema([
                                TextInput::make('meta_title')
                                    ->label('Título para SEO (Meta Title)')
                                    ->maxLength(255),
                                Textarea::make('meta_description')
                                    ->label('Descrição para SEO (Meta Description)')
                                    ->rows(2)
                                    ->columnSpanFull(),
                                FileUpload::make('og_image')
                                    ->label('Imagem Social (Open Graph)')
                                    ->image()
                                    ->disk('public')
                                    ->directory('seo')
                                    ->columnSpanFull(),
                                Grid::make(3)->schema([
                                    Toggle::make('noindex')
                                        ->label('Ocultar dos Buscadores (noindex)')
                                        ->default(false),
                                    DateTimePicker::make('published_at')
                                        ->label('Data e Hora de Publicação')
                                        ->default(now()),
                                    TextInput::make('order')
                                        ->label('Ordem de Exibição')
                                        ->helperText('Ordem sequencial automática na lista de artigos.')
                                        ->numeric()
                                        ->default(fn () => ((int) BlogPost::max('order')) + 1)
                                        ->disabled()
                                        ->dehydrated()
                                        ->required(),
                                ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
