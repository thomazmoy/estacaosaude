<?php

declare(strict_types=1);

namespace App\Filament\Resources\Convenios\Schemas;

use App\Models\Convenio;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ConvenioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('ConvenioTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Identificação do Convênio')
                            ->icon(Heroicon::OutlinedShieldCheck)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('name')
                                        ->label('Nome do Convênio / Operadora')
                                        ->placeholder('Ex: Unimed, Bradesco Saúde, SulAmérica...')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('website_url')
                                        ->label('Link do Site Oficial (Opcional)')
                                        ->placeholder('https://www.convenio.com.br')
                                        ->url()
                                        ->default(null)
                                        ->maxLength(255),
                                ]),

                                Grid::make(2)->schema([
                                    TextInput::make('order')
                                        ->label('Ordem de Exibição')
                                        ->helperText('Ordem sequencial automática na lista de convênios.')
                                        ->numeric()
                                        ->default(fn () => ((int) Convenio::max('order')) + 1)
                                        ->disabled()
                                        ->dehydrated()
                                        ->required(),

                                    Toggle::make('is_active')
                                        ->label('Convênio Ativo')
                                        ->helperText('Quando desativado, o convênio não aparece no site e nem nas opções de agendamento.')
                                        ->default(true),
                                ]),
                            ]),

                        Tab::make('Logotipo & Mídia')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                FileUpload::make('logo_path')
                                    ->label('Logotipo do Convênio')
                                    ->helperText('Imagem com fundo transparente ou branco para exibição nos cards institucionais.')
                                    ->image()
                                    ->disk('public')
                                    ->directory('convenios')
                                    ->nullable()
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }
}
