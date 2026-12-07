<?php

declare(strict_types=1);

namespace App\Filament\Resources\Combos\Schemas;

use App\Filament\Support\SpecialtySelect;
use App\Models\Combo;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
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

class ComboForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('ComboTabs')
                    ->tabs([
                        Tab::make('Informações Gerais')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('title')
                                        ->label('Título do Combo Promocional')
                                        ->placeholder('Ex: Check-up Cardiovascular Completo, Mulher 40+...')
                                        ->required()
                                        ->maxLength(255),
                                    SpecialtySelect::make('specialty', required: false),
                                ]),
                                TextInput::make('slug')
                                    ->label('Slug / URL Amigável')
                                    ->prefix('/combo/')
                                    ->formatStateUsing(fn ($state) => preg_replace('#^(combos?)/#', '', (string) ($state ?? '')))
                                    ->dehydrateStateUsing(fn ($state) => filled($state) ? 'combo/'.ltrim(preg_replace('#^(combos?)/#', '', (string) $state), '/') : null)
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
                                    ->helperText('Explicação completa sobre os benefícios e público-alvo deste pacote preventivo.')
                                    ->default(null)
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Procedimentos Inclusos')
                            ->icon(Heroicon::OutlinedClipboardDocumentList)
                            ->schema([
                                Repeater::make('items')
                                    ->relationship('items')
                                    ->label('Procedimentos Inclusos no Pacote')
                                    ->addActionLabel('+ Adicionar Procedimento ao Combo')
                                    ->schema([
                                        Grid::make(3)->schema([
                                            Select::make('item_type')
                                                ->label('Tipo de Procedimento')
                                                ->options([
                                                    'consultation' => 'Consulta Médica',
                                                    'exam' => 'Exame Diagnóstico',
                                                    'custom' => 'Personalizado / Outro',
                                                ])
                                                ->default('custom')
                                                ->required(),
                                            TextInput::make('custom_title')
                                                ->label('Nome do Procedimento')
                                                ->placeholder('Ex: Consulta Cardiológica, Eletrocardiograma...')
                                                ->required()
                                                ->columnSpan(2),
                                        ]),
                                    ])
                                    ->orderColumn('order')
                                    ->reorderable()
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => $state['custom_title'] ?? null)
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
                                        ->helperText('Preço total somando os procedimentos avulsos.')
                                        ->numeric()
                                        ->default(null)
                                        ->prefix('R$'),
                                    TextInput::make('price')
                                        ->label('Valor Promocional do Pacote (Por R$)')
                                        ->helperText('Preço especial promocional do pacote.')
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
                                        ->helperText('Valor especial do pacote para assinantes do Cartão de Benefícios.')
                                        ->numeric()
                                        ->default(null)
                                        ->prefix('R$'),
                                ]),
                            ]),
                        Tab::make('Imagens & Mídia')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                FileUpload::make('image_path')
                                    ->label('Foto / Imagem Principal do Combo')
                                    ->helperText('Exibida nos cards e no cabeçalho da página de detalhes.')
                                    ->image()
                                    ->disk('public')
                                    ->directory('combos')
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
                                        ->helperText('Marque se não quiser indexar esta página no Google.')
                                        ->default(false),
                                    DateTimePicker::make('published_at')
                                        ->label('Data de Publicação'),
                                    TextInput::make('order')
                                        ->label('Ordem de Exibição')
                                        ->helperText('Ordem sequencial automática na lista de combos/pacotes.')
                                        ->numeric()
                                        ->default(fn () => ((int) Combo::max('order')) + 1)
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
