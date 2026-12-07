<?php

declare(strict_types=1);

namespace App\Filament\Resources\BenefitCardPlans\Schemas;

use App\Models\BenefitCardPlan;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class BenefitCardPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('BenefitCardPlanTabs')
                    ->tabs([
                        Tab::make('Dados do Plano')
                            ->icon(Heroicon::OutlinedCreditCard)
                            ->schema([
                                TextInput::make('title')
                                    ->label('Nome do Plano de Benefícios')
                                    ->placeholder('Ex: Plano Individual, Plano Familiar Master...')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('slug')
                                    ->label('Slug / URL Amigável')
                                    ->prefix('/cartao-de-beneficios/')
                                    ->formatStateUsing(fn ($state) => preg_replace('#^cartao-de-beneficios/#', '', (string) ($state ?? '')))
                                    ->dehydrateStateUsing(fn ($state) => filled($state) ? 'cartao-de-beneficios/'.ltrim(preg_replace('#^cartao-de-beneficios/#', '', (string) $state), '/') : null)
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('summary')
                                    ->label('Breve Resumo do Plano')
                                    ->helperText('Apresentação concisa das vantagens gerais exibida nos cards do site institucional.')
                                    ->rows(2)
                                    ->default(null)
                                    ->columnSpanFull(),
                                Toggle::make('is_popular')
                                    ->label('Plano Mais Popular (Destaque Principal)')
                                    ->helperText('Ao marcar este plano como mais popular, ganha badge luminoso no site e qualquer outro plano destacado será automaticamente ajustado.')
                                    ->default(false),
                            ]),

                        Tab::make('Valores & Preços')
                            ->icon(Heroicon::OutlinedCurrencyDollar)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('monthly_price')
                                        ->label('Valor da Mensalidade (R$/mês)')
                                        ->helperText('Preço da assinatura mensal recorrente.')
                                        ->numeric()
                                        ->default(null)
                                        ->prefix('R$'),
                                    TextInput::make('annual_price')
                                        ->label('Valor da Anuidade (R$/ano)')
                                        ->helperText('Preço à vista anual com desconto ou condições especiais.')
                                        ->numeric()
                                        ->default(null)
                                        ->prefix('R$'),
                                ]),
                            ]),

                        Tab::make('Benefícios & Regulamento')
                            ->icon(Heroicon::OutlinedListBullet)
                            ->schema([
                                TagsInput::make('benefits_list')
                                    ->label('Lista de Benefícios (Vantagens Inclusas)')
                                    ->placeholder('Adicionar benefício...')
                                    ->helperText('Digite cada benefício e pressione Enter para adicionar. Itens exibidos como lista de vantagens com ícone de checagem no card do site.')
                                    ->suggestions([
                                        'Até 50% de desconto em consultas',
                                        'Até 40% de desconto em exames laboratoriais',
                                        'Sem limite de utilização',
                                        'Sem período de carência',
                                        'Central de agendamento prioritária',
                                        'Descontos especiais em farmácias parceiras',
                                        'Atendimento com hora marcada',
                                    ])
                                    ->reorderable()
                                    ->afterStateHydrated(function (TagsInput $component, $state): void {
                                        if (is_string($state)) {
                                            $decoded = json_decode($state, true);
                                            if (is_array($decoded)) {
                                                $component->state($decoded);

                                                return;
                                            }
                                            $items = preg_split('/[\r\n,]+/', $state);
                                            $tags = array_values(array_filter(array_map('trim', (array) $items)));
                                            $component->state($tags);
                                        }
                                    })
                                    ->columnSpanFull(),
                                Textarea::make('rules_content')
                                    ->label('Regulamento e Condições Gerais')
                                    ->helperText('Termos de adesão, dependentes inclusos, carência (se houver) e regras de utilização.')
                                    ->rows(6)
                                    ->default(null)
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('SEO & Indexação')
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
                                Grid::make(2)->schema([
                                    Toggle::make('noindex')
                                        ->label('Ocultar dos Buscadores (noindex)')
                                        ->default(false)
                                        ->required(),

                                    TextInput::make('order')
                                        ->label('Ordem de Exibição')
                                        ->helperText('Ordem sequencial automática na lista de planos do cartão.')
                                        ->numeric()
                                        ->default(fn () => ((int) BenefitCardPlan::max('order')) + 1)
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
