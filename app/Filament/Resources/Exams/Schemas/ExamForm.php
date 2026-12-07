<?php

declare(strict_types=1);

namespace App\Filament\Resources\Exams\Schemas;

use App\Filament\Support\SpecialtySelect;
use App\Models\Exam;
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

class ExamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('ExamTabs')
                    ->tabs([
                        Tab::make('Informações Gerais')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('title')
                                        ->label('Título do Exame')
                                        ->placeholder('Ex: Eletrocardiograma, Hemograma Completo, Ultrassonografia...')
                                        ->required()
                                        ->maxLength(255),
                                    SpecialtySelect::make('specialty', required: false),
                                ]),
                                TextInput::make('slug')
                                    ->label('Slug / URL Amigável')
                                    ->prefix('/exames/')
                                    ->formatStateUsing(fn ($state) => preg_replace('#^(exames?)/#', '', (string) ($state ?? '')))
                                    ->dehydrateStateUsing(fn ($state) => filled($state) ? 'exames/'.ltrim(preg_replace('#^(exames?)/#', '', (string) $state), '/') : null)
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
                                    ->helperText('Explicação completa sobre o exame, metodologia e finalidade diagnóstica.')
                                    ->default(null)
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Orientações de Preparo')
                            ->icon(Heroicon::OutlinedExclamationTriangle)
                            ->schema([
                                Textarea::make('preparation')
                                    ->label('Orientações de Preparo para o Paciente')
                                    ->helperText('Instruções fundamentais para o paciente antes do exame (ex: tempo de jejum, roupas adequadas, medicamentos suspensos, etc.).')
                                    ->rows(5)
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
                                Grid::make(5)->schema([
                                    TextInput::make('original_price')
                                        ->label('Valor Original (De R$)')
                                        ->helperText('Preço de tabela sem desconto.')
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
                                    TextInput::make('deposit_amount')
                                        ->label('Sinal Específico (R$)')
                                        ->helperText('Opcional. Valor do sinal exigido para este exame.')
                                        ->numeric()
                                        ->default(null)
                                        ->prefix('R$'),
                                ]),
                            ]),
                        Tab::make('Imagens & Mídia')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                FileUpload::make('image_path')
                                    ->label('Foto / Imagem Principal do Exame')
                                    ->helperText('Exibida nos cards e no cabeçalho da página de detalhes.')
                                    ->image()
                                    ->disk('public')
                                    ->directory('exams')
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
                                        ->helperText('Ordem sequencial automática na lista de exames.')
                                        ->numeric()
                                        ->default(fn () => ((int) Exam::max('order')) + 1)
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
