<?php

declare(strict_types=1);

namespace App\Filament\Resources\TeamMembers\Schemas;

use App\Models\MedicalSpecialty;
use App\Models\TeamMember;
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

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('TeamMemberTabs')
                    ->tabs([
                        Tab::make('Dados do Profissional')
                            ->icon(Heroicon::OutlinedUser)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('name')
                                        ->label('Nome Completo')
                                        ->placeholder('Ex: Dra. Mariana Costa, Dr. Carlos Eduardo...')
                                        ->required()
                                        ->maxLength(255),
                                    Select::make('role_title')
                                        ->label('Especialidade')
                                        ->placeholder('Selecione ou cadastre uma especialidade...')
                                        ->helperText('Selecione uma especialidade existente ou clique no botão "+" para cadastrar uma nova.')
                                        ->required()
                                        ->searchable()
                                        ->preload()
                                        ->options(function (?TeamMember $record): array {
                                            $options = MedicalSpecialty::query()
                                                ->orderBy('name')
                                                ->pluck('name', 'name')
                                                ->toArray();

                                            if ($record && filled($record->role_title) && ! isset($options[$record->role_title])) {
                                                $options[$record->role_title] = $record->role_title;
                                                asort($options);
                                            }

                                            return $options;
                                        })
                                        ->createOptionForm([
                                            TextInput::make('name')
                                                ->label('Nome da Especialidade')
                                                ->placeholder('Ex: Oftalmologista, Cardiologista, Fisioterapeuta...')
                                                ->required()
                                                ->maxLength(100),
                                        ])
                                        ->createOptionUsing(function (array $data): string {
                                            $name = trim($data['name']);
                                            $specialty = MedicalSpecialty::firstOrCreate(
                                                ['name' => $name],
                                                ['slug' => Str::slug($name)]
                                            );

                                            return $specialty->name;
                                        }),
                                ]),
                                Grid::make(2)->schema([
                                    TextInput::make('registration_number')
                                        ->label('Registro Profissional (CRM / CRO / RQE)')
                                        ->helperText('Ex: CRM/SP 142.890 - RQE 45.120')
                                        ->default(null)
                                        ->maxLength(255),
                                    TextInput::make('slug')
                                        ->label('Slug / URL Amigável')
                                        ->prefix('/equipe/')
                                        ->helperText('Identificador da URL pública da página do profissional.')
                                        ->formatStateUsing(fn ($state) => preg_replace('#^equipe/#', '', (string) ($state ?? '')))
                                        ->dehydrateStateUsing(fn ($state) => filled($state) ? 'equipe/'.ltrim(preg_replace('#^equipe/#', '', (string) $state), '/') : null)
                                        ->required()
                                        ->maxLength(255),
                                ]),
                                RichEditor::make('bio')
                                    ->label('Biografia e Qualificações')
                                    ->helperText('Apresentação curricular, formação acadêmica, experiência clínica e áreas de atenção médica.')
                                    ->default(null)
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('Foto do Perfil')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                FileUpload::make('photo_path')
                                    ->label('Foto Oficial do Médico / Especialista')
                                    ->helperText('Formatos aceitos: JPG, PNG, WEBP. Recomendado retrato profissional com fundo neutro.')
                                    ->image()
                                    ->imageEditor()
                                    ->disk('public')
                                    ->directory('team')
                                    ->maxSize(5120)
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('SEO & Publicação')
                            ->icon(Heroicon::OutlinedGlobeAlt)
                            ->schema([
                                TextInput::make('meta_title')
                                    ->label('Título para SEO (Meta Title)')
                                    ->placeholder('Ex: Dra. Carolina Mendes - Cardiologista em Belém | Clínica Base')
                                    ->helperText('Exibido na aba do navegador e nos resultados de busca do Google.')
                                    ->maxLength(255),
                                Textarea::make('meta_description')
                                    ->label('Descrição para SEO (Meta Description)')
                                    ->placeholder('Ex: Conheça o currículo e agende consulta com a Dra. Carolina Mendes, cardiologista especialista na Clínica Base.')
                                    ->helperText('Resumo conciso de até 160 caracteres exibido na prévia do Google.')
                                    ->rows(2)
                                    ->columnSpanFull(),
                                FileUpload::make('og_image')
                                    ->label('Imagem Social (Open Graph)')
                                    ->helperText('Imagem compartilhada no WhatsApp, Facebook e Twitter quando a página é enviada.')
                                    ->image()
                                    ->disk('public')
                                    ->directory('seo')
                                    ->columnSpanFull(),
                                Grid::make(3)->schema([
                                    Toggle::make('noindex')
                                        ->label('Ocultar dos Buscadores (noindex)')
                                        ->helperText('Marque se não quiser indexar esta página de médico no Google.')
                                        ->default(false),
                                    DateTimePicker::make('published_at')
                                        ->label('Data de Publicação'),
                                    TextInput::make('order')
                                        ->label('Ordem de Exibição')
                                        ->helperText('Ordem sequencial automática na lista da equipe médica.')
                                        ->numeric()
                                        ->default(fn () => ((int) TeamMember::max('order')) + 1)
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
