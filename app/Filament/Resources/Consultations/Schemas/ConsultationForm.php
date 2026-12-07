<?php

declare(strict_types=1);

namespace App\Filament\Resources\Consultations\Schemas;

use App\Filament\Support\SpecialtySelect;
use App\Models\Consultation;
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

class ConsultationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('ConsultationTabs')
                    ->tabs([
                        Tab::make('Informações Gerais')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('title')
                                        ->label('Título da Especialidade / Consulta')
                                        ->placeholder('Ex: Cardiologia, Ginecologia, Ortopedia...')
                                        ->required()
                                        ->maxLength(255),
                                    SpecialtySelect::make('specialty', required: true),
                                ]),
                                TextInput::make('slug')
                                    ->label('Slug / URL Amigável')
                                    ->prefix('/consulta/')
                                    ->formatStateUsing(fn ($state) => preg_replace('#^(consultas?)/#', '', (string) ($state ?? '')))
                                    ->dehydrateStateUsing(fn ($state) => filled($state) ? 'consulta/'.ltrim(preg_replace('#^(consultas?)/#', '', (string) $state), '/') : null)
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
                                    ->helperText('Informações aprofundadas da consulta, sintomas tratados e conduta médica.')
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
                                    TextInput::make('deposit_amount')
                                        ->label('Sinal Específico (R$)')
                                        ->helperText('Opcional. Valor do sinal exigido para este procedimento.')
                                        ->numeric()
                                        ->default(null)
                                        ->prefix('R$'),
                                ]),
                            ]),
                        Tab::make('Consulta Online (Telemedicina)')
                            ->icon(Heroicon::OutlinedVideoCamera)
                            ->schema([
                                Toggle::make('telemedicine_available')
                                    ->label('Disponível para Consulta Online (Telemedicina)')
                                    ->helperText('Quando ativado, esta especialidade poderá ser agendada na modalidade de teleconsulta no site.')
                                    ->default(false)
                                    ->live()
                                    ->columnSpanFull(),
                                TextInput::make('telemedicine_price')
                                    ->label('Valor Específico para Consulta Online (R$)')
                                    ->helperText('Opcional. Se deixado em branco, será utilizado o valor promocional/particular padrão.')
                                    ->numeric()
                                    ->default(null)
                                    ->prefix('R$')
                                    ->visible(fn (callable $get): bool => (bool) $get('telemedicine_available')),
                                Textarea::make('telemedicine_instructions')
                                    ->label('Orientações Específicas da Especialidade para Teleconsulta')
                                    ->helperText('Opcional. Ex: Ter exames recentes de sangue em mãos, aferir pressão arterial antes da chamada.')
                                    ->rows(3)
                                    ->visible(fn (callable $get): bool => (bool) $get('telemedicine_available'))
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Imagens & Mídia')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                FileUpload::make('image_path')
                                    ->label('Foto / Imagem Principal da Especialidade')
                                    ->helperText('Exibida nos cards e no cabeçalho da página de detalhes.')
                                    ->image()
                                    ->disk('public')
                                    ->directory('consultations')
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
                                        ->helperText('Ordem sequencial automática na lista de consultas.')
                                        ->numeric()
                                        ->default(fn () => ((int) Consultation::max('order')) + 1)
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
