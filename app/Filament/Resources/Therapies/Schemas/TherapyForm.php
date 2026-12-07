<?php

declare(strict_types=1);

namespace App\Filament\Resources\Therapies\Schemas;

use App\Filament\Support\SpecialtySelect;
use App\Models\Therapy;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class TherapyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('TherapyTabs')
                    ->tabs([
                        Tab::make('Informações Gerais')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('title')
                                        ->label('Título do Procedimento / Terapia')
                                        ->placeholder('Ex: Fisioterapia Motora, Psicologia Clínica, Fonoaudiologia...')
                                        ->required()
                                        ->maxLength(255),
                                    SpecialtySelect::make('specialty', required: true),
                                ]),
                                TextInput::make('slug')
                                    ->label('Slug / URL Amigável')
                                    ->prefix('/terapia/')
                                    ->formatStateUsing(fn ($state) => preg_replace('#^(terapias?)/#', '', (string) ($state ?? '')))
                                    ->dehydrateStateUsing(fn ($state) => filled($state) ? 'terapia/'.ltrim(preg_replace('#^(terapias?)/#', '', (string) $state), '/') : null)
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('summary')
                                    ->label('Breve Resumo')
                                    ->helperText('Apresentação concisa exibida nos cards e listagens do site.')
                                    ->rows(2)
                                    ->default(null)
                                    ->columnSpanFull(),
                                RichEditor::make('content')
                                    ->label('Descrição Detalhada')
                                    ->helperText('Informações aprofundadas da terapia, benefícios, público-alvo e metodologia de atendimento.')
                                    ->default(null)
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Valores & Preços')
                            ->icon(Heroicon::OutlinedCurrencyDollar)
                            ->schema([
                                Toggle::make('show_price')
                                    ->label('Exibir Valor no Site Institucional')
                                    ->helperText('Ative ou desative a exibição do valor somente para este atendimento específico no site.')
                                    ->default(true)
                                    ->columnSpanFull(),
                                Grid::make(4)->schema([
                                    TextInput::make('original_price')
                                        ->label('Valor Original (De R$)')
                                        ->helperText('Preço de tabela sem desconto (exibido riscado quando há promoção).')
                                        ->numeric()
                                        ->default(null)
                                        ->prefix('R$'),
                                    TextInput::make('price')
                                        ->label('Valor Promocional (Por R$)')
                                        ->helperText('Preço final praticado pela clínica.')
                                        ->numeric()
                                        ->default(null)
                                        ->prefix('R$'),
                                    TextInput::make('convenio_price')
                                        ->label('Valor para Convênio (R$)')
                                        ->helperText('Valor cobrado ou coparticipação em agendamentos de convênio.')
                                        ->numeric()
                                        ->default(null)
                                        ->prefix('R$'),
                                    TextInput::make('benefit_card_price')
                                        ->label('Valor Cartão de Benefícios (R$)')
                                        ->helperText('Valor especial para assinantes do Cartão de Benefícios.')
                                        ->numeric()
                                        ->default(null)
                                        ->prefix('R$'),
                                ]),
                            ]),
                        Tab::make('Imagens & Mídia')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                FileUpload::make('image_path')
                                    ->label('Foto / Imagem Principal da Terapia')
                                    ->helperText('Exibida nos cards e no cabeçalho da página de detalhes.')
                                    ->image()
                                    ->disk('public')
                                    ->directory('therapies')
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
                                        ->label('Data de Publicação'),
                                    TextInput::make('order')
                                        ->label('Ordem de Exibição')
                                        ->helperText('Ordem sequencial automática na lista de terapias.')
                                        ->numeric()
                                        ->default(fn () => ((int) Therapy::max('order')) + 1)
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
