<?php

declare(strict_types=1);

namespace App\Filament\Resources\ClinicUnits\Schemas;

use App\Models\ClinicUnit;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class ClinicUnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('ClinicUnitTabs')
                    ->tabs([
                        Tab::make('Identificação & Contato')
                            ->icon(Heroicon::OutlinedBuildingOffice2)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('name')
                                        ->label('Nome da Unidade')
                                        ->placeholder('Ex: Unidade Centro, Unidade Icoaraci...')
                                        ->required()
                                        ->maxLength(255)
                                        ->disabled(fn (?ClinicUnit $record): bool => (bool) $record?->is_headquarters)
                                        ->dehydrated()
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (string $operation, $state, callable $set): void {
                                            if ($operation === 'create') {
                                                $set('slug', 'unidades/'.Str::slug((string) $state));
                                            }
                                        }),

                                    TextInput::make('slug')
                                        ->label('Identificador de URL (Slug)')
                                        ->placeholder('Ex: unidades/unidade-centro')
                                        ->helperText('URL amigável exclusiva da landing page da unidade no site.')
                                        ->required()
                                        ->maxLength(255)
                                        ->unique(ClinicUnit::class, 'slug', ignoreRecord: true),
                                ]),

                                Grid::make(3)->schema([
                                    TextInput::make('phone')
                                        ->label('Telefone Fixo')
                                        ->placeholder('(00) 0000-0000')
                                        ->tel()
                                        ->maxLength(50),

                                    TextInput::make('whatsapp')
                                        ->label('WhatsApp da Unidade')
                                        ->placeholder('(00) 00000-0000')
                                        ->tel()
                                        ->maxLength(50),

                                    TextInput::make('email')
                                        ->label('E-mail da Unidade')
                                        ->placeholder('unidade@clinica.com.br')
                                        ->email()
                                        ->maxLength(255),
                                ]),

                                Textarea::make('opening_hours')
                                    ->label('Horários de Funcionamento')
                                    ->placeholder("Ex: Segunda a Sexta: 07h às 19h\nSábados: 07h às 12h")
                                    ->rows(2)
                                    ->columnSpanFull(),

                                Grid::make(2)->schema([
                                    FileUpload::make('image_path')
                                        ->label('Foto da Fachada / Imagem Principal')
                                        ->helperText('Exibida nos cards de listagem e no cabeçalho da Landing Page da unidade.')
                                        ->image()
                                        ->disk('public')
                                        ->directory('units')
                                        ->maxSize(2048)
                                        ->nullable(),

                                    Grid::make(1)->schema([
                                        TextInput::make('order')
                                            ->label('Ordem de Exibição')
                                            ->helperText('Ordem sequencial automática na lista de unidades.')
                                            ->numeric()
                                            ->default(fn () => max(1, (int) ClinicUnit::max('order')) + 1)
                                            ->disabled()
                                            ->dehydrated()
                                            ->required(),

                                        Toggle::make('is_active')
                                            ->label('Unidade Ativa')
                                            ->helperText(fn (?ClinicUnit $record): string => $record?->is_headquarters
                                                ? 'A Unidade Matriz corresponde ao cadastro principal em Configurações da Clínica e permanece sempre ativa.'
                                                : 'Quando desativada, a unidade não aparece no site e nem no agendamento online.')
                                            ->disabled(fn (?ClinicUnit $record): bool => (bool) $record?->is_headquarters)
                                            ->dehydrated()
                                            ->default(true),
                                    ]),
                                ]),
                            ]),

                        Tab::make('Apresentação & Landing Page')
                            ->icon(Heroicon::OutlinedSparkles)
                            ->schema([
                                Textarea::make('summary')
                                    ->label('Resumo Comercial da Unidade')
                                    ->placeholder('Ex: Localizada no coração de Belém, nossa Unidade Centro oferece estrutura moderna, estacionamento e mais de 25 especialidades médicas integradas.')
                                    ->helperText('Frase de impacto e resumo institucional exibidos no Hero da Landing Page e nos cards de listagem.')
                                    ->rows(2)
                                    ->columnSpanFull(),

                                TagsInput::make('features')
                                    ->label('Diferenciais e Infraestrutura da Unidade')
                                    ->placeholder('Adicionar diferencial (pressione Enter)...')
                                    ->helperText('Ex: Estacionamento no local, Acessibilidade PCD, Wi-Fi gratuito, Coleta de exames no local, Ambiente climatizado, Espaço Kids.')
                                    ->columnSpanFull(),

                                FileUpload::make('gallery')
                                    ->label('Galeria de Fotos do Espaço')
                                    ->helperText('Fotos da recepção, consultórios, salas de procedimentos e instalações desta unidade.')
                                    ->image()
                                    ->multiple()
                                    ->reorderable()
                                    ->disk('public')
                                    ->directory('units/gallery')
                                    ->columnSpanFull(),

                                RichEditor::make('description')
                                    ->label('Apresentação Completa e Infraestrutura')
                                    ->placeholder('Apresente os detalhes da estrutura física, equipamentos, facilidades de acesso e proposta de acolhimento desta unidade...')
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('Endereço & Localização')
                            ->icon(Heroicon::OutlinedMapPin)
                            ->schema([
                                Textarea::make('address_full')
                                    ->label('Endereço Completo da Unidade')
                                    ->placeholder('Ex: Av. Governador José Malcher, 1500 - Nazaré, Belém - PA, CEP: 66060-230')
                                    ->helperText('Informe o endereço completo da unidade com bairro, cidade e CEP.')
                                    ->rows(2)
                                    ->required()
                                    ->columnSpanFull(),

                                TextInput::make('maps_url')
                                    ->label('Link do Google Maps / Rota')
                                    ->placeholder('https://maps.app.goo.gl/...')
                                    ->helperText('Link direto para abrir a rota desta unidade no Google Maps.')
                                    ->url()
                                    ->maxLength(500)
                                    ->columnSpanFull(),

                                Textarea::make('maps_iframe')
                                    ->label('iframe de Localização do Google Maps')
                                    ->placeholder('<iframe src="https://www.google.com/maps/embed?..." width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>')
                                    ->helperText('Cole o código HTML <iframe> do Google Maps para exibir o mapa interativo na Landing Page desta unidade.')
                                    ->rows(3)
                                    ->live(onBlur: true)
                                    ->columnSpanFull(),

                                Placeholder::make('google_maps_preview')
                                    ->label('Visualização do Mapa')
                                    ->columnSpanFull()
                                    ->content(function (callable $get): HtmlString {
                                        $iframe = (string) ($get('maps_iframe') ?? '');

                                        if (blank(trim($iframe))) {
                                            return new HtmlString('
                                                <div class="rounded-2xl border-2 border-dashed border-slate-700/60 p-6 text-center bg-slate-900/40">
                                                    <p class="text-sm font-semibold text-slate-300">Nenhum iframe do Google Maps configurado para esta unidade</p>
                                                    <p class="text-xs text-slate-400 mt-1">Cole o código &lt;iframe&gt; acima caso deseje exibir o mapa interativo desta unidade.</p>
                                                </div>
                                            ');
                                        }

                                        $rendered = trim($iframe);
                                        if (! str_contains($rendered, '<iframe') && filter_var($rendered, FILTER_VALIDATE_URL)) {
                                            $rendered = '<iframe src="'.e($rendered).'" width="100%" height="320" style="border:0;" allowfullscreen="" loading="lazy"></iframe>';
                                        } else {
                                            $rendered = (string) preg_replace('/width="[^"]*"/', 'width="100%"', $rendered);
                                            $rendered = (string) preg_replace('/height="[^"]*"/', 'height="320"', $rendered);
                                        }

                                        return new HtmlString('
                                            <div class="overflow-hidden rounded-2xl border border-slate-700/80 shadow-lg bg-slate-900/60">
                                                <div class="w-full h-[320px] [&>iframe]:w-full [&>iframe]:h-full [&>iframe]:border-0">
                                                    '.$rendered.'
                                                </div>
                                            </div>
                                        ');
                                    }),
                            ]),

                        Tab::make('SEO & Divulgação')
                            ->icon(Heroicon::OutlinedGlobeAlt)
                            ->schema([
                                TextInput::make('meta_title')
                                    ->label('Título para SEO (Meta Title)')
                                    ->placeholder('Ex: Unidade Centro | Clínica Médica em Belém')
                                    ->maxLength(255)
                                    ->columnSpanFull(),

                                Textarea::make('meta_description')
                                    ->label('Descrição para SEO (Meta Description)')
                                    ->placeholder('Ex: Conheça nossa Unidade Centro. Consultas médicas, exames laboratoriais e odontologia com estacionamento próprio no centro de Belém.')
                                    ->rows(2)
                                    ->maxLength(500)
                                    ->columnSpanFull(),

                                FileUpload::make('og_image')
                                    ->label('Imagem Social de Compartilhamento (Open Graph / WhatsApp)')
                                    ->image()
                                    ->disk('public')
                                    ->directory('units/seo')
                                    ->columnSpanFull(),

                                Toggle::make('noindex')
                                    ->label('Ocultar dos Buscadores (noindex)')
                                    ->helperText('Ative apenas se não desejar que esta página apareça nas buscas do Google.')
                                    ->default(false),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
