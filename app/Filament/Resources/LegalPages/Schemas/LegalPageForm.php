<?php

declare(strict_types=1);

namespace App\Filament\Resources\LegalPages\Schemas;

use App\Enums\PublishStatus;
use App\Models\LegalPage;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class LegalPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('LegalPageTabs')
                    ->tabs([
                        Tab::make('Documento & Conteúdo')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('title')
                                        ->label('Título da Página / Documento')
                                        ->placeholder('Ex: Política de Privacidade, Termos de Uso, Ouvidoria...')
                                        ->required()
                                        ->maxLength(255)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (string $operation, ?string $state, callable $set, callable $get): void {
                                            if ($operation === 'create' && blank($get('slug')) && filled($state)) {
                                                $set('slug', Str::slug($state));
                                            }
                                        }),

                                    TextInput::make('slug')
                                        ->label('Slug / URL no Site')
                                        ->prefix('/')
                                        ->placeholder('Ex: politica-de-privacidade, termos-de-uso')
                                        ->helperText('Endereço acessível no navegador. Ex: /politica-de-privacidade')
                                        ->required()
                                        ->maxLength(255)
                                        ->rules([
                                            fn ($record) => function (string $attribute, $value, \Closure $fail): void {
                                                $reserved = ['admin', 'livewire', 'storage', 'build', 'up', 'api', 'login', 'logout', 'busca', 'sitemap.xml', 'robots.txt', 'consultas', 'exames', 'combos', 'terapias', 'odontologia', 'equipe', 'blog', 'contato', 'agendamento-online', 'cartao-de-beneficios', 'sobre'];
                                                $clean = trim((string) $value, '/');
                                                if (in_array($clean, $reserved, true)) {
                                                    $fail("O slug '{$clean}' é uma rota do sistema e não pode ser utilizado.");
                                                }
                                            },
                                        ])
                                        ->unique(LegalPage::class, 'slug', ignoreRecord: true),
                                ]),

                                RichEditor::make('content')
                                    ->label('Conteúdo do Documento')
                                    ->placeholder('Escreva e formate os artigos, cláusulas, diretrizes e orientações legais...')
                                    ->helperText('Formate com títulos (H2, H3), listas, negrito e links como desejar.')
                                    ->required()
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('SEO & Metadados')
                            ->icon(Heroicon::OutlinedGlobeAlt)
                            ->schema([
                                TextInput::make('meta_title')
                                    ->label('Título para SEO (Meta Title)')
                                    ->placeholder('Ex: Política de Privacidade | Clínica Base')
                                    ->maxLength(255),

                                Textarea::make('meta_description')
                                    ->label('Descrição para SEO (Meta Description)')
                                    ->placeholder('Resumo do documento exibido no Google...')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('Publicação')
                            ->icon(Heroicon::OutlinedCalendar)
                            ->schema([
                                Grid::make(3)->schema([
                                    Select::make('status')
                                        ->label('Status de Publicação')
                                        ->options(PublishStatus::class)
                                        ->default(PublishStatus::Published->value)
                                        ->required(),

                                    DateTimePicker::make('published_at')
                                        ->label('Data de Publicação')
                                        ->default(now()),

                                    TextInput::make('order')
                                        ->label('Ordem de Exibição')
                                        ->helperText('Ordem sequencial automática na listagem de termos e políticas.')
                                        ->numeric()
                                        ->default(fn () => ((int) LegalPage::max('order')) + 1)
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
