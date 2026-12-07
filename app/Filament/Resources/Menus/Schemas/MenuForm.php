<?php

declare(strict_types=1);

namespace App\Filament\Resources\Menus\Schemas;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\SiteSetting;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('menu_id')
                    ->default(fn () => Menu::where('location', 'header')->value('id') ?? 1),

                Toggle::make('is_group')
                    ->label('Este item é um Grupo Dropdown? (ex: Institucional)')
                    ->helperText('Grupos funcionam como menus suspensos na barra de navegação para agrupar múltiplos itens.')
                    ->live()
                    ->default(false)
                    ->hidden(fn (?MenuItem $record): bool => (bool) $record?->is_group)
                    ->dehydrated(fn (?MenuItem $record): bool => ! (bool) $record?->is_group),

                TextInput::make('label')
                    ->label('Rótulo / Título')
                    ->required()
                    ->maxLength(100)
                    ->placeholder('Ex: Institucional, Sobre Nós, Contato')
                    ->disabled(fn (?MenuItem $record): bool => (bool) $record?->isBenefitCard())
                    ->dehydrated(fn (?MenuItem $record): bool => ! (bool) $record?->isBenefitCard())
                    ->helperText(function (?MenuItem $record): ?string {
                        if ($record?->isBenefitCard()) {
                            return 'O nome deste item é definido na seção Configurações da Clínica (aba Cartão de Benefícios) e não pode ser editado aqui.';
                        }

                        return null;
                    })
                    ->formatStateUsing(function (?MenuItem $record, ?string $state): string {
                        if ($record?->isBenefitCard()) {
                            return SiteSetting::current()->benefit_card_title;
                        }

                        return $state ?? '';
                    }),

                TextInput::make('url')
                    ->label('URL / Rota de Destino')
                    ->placeholder('Ex: /sobre, /contato ou https://...')
                    ->visible(fn ($get, ?MenuItem $record): bool => ! (bool) ($record?->is_group || $get('is_group')))
                    ->required(fn ($get, ?MenuItem $record): bool => ! (bool) ($record?->is_group || $get('is_group')))
                    ->maxLength(255),

                Select::make('parent_id')
                    ->label('Localização / Pertence ao Grupo')
                    ->helperText('Escolha o grupo dropdown ao qual este item pertence, ou deixe em branco para a Barra Principal.')
                    ->visible(fn ($get, ?MenuItem $record): bool => ! (bool) ($record?->is_group || $get('is_group')))
                    ->options(function ($record) {
                        return MenuItem::where('is_group', true)
                            ->when($record, fn ($q) => $q->where('id', '!=', $record->id))
                            ->pluck('label', 'id')
                            ->toArray();
                    })
                    ->placeholder('Barra Principal (Sem Grupo)')
                    ->nullable(),

                Select::make('target')
                    ->label('Destino do Clique')
                    ->helperText('Define se o link abre na mesma janela ou em uma nova aba.')
                    ->visible(fn ($get, ?MenuItem $record): bool => ! (bool) ($record?->is_group || $get('is_group')))
                    ->dehydrated(fn ($get, ?MenuItem $record): bool => ! (bool) ($record?->is_group || $get('is_group')))
                    ->options([
                        '_self' => 'Mesma Janela (_self)',
                        '_blank' => 'Nova Aba (_blank)',
                    ])
                    ->default('_self'),

                TextInput::make('order')
                    ->label('Ordem de Exibição')
                    ->numeric()
                    ->default(99),

                Toggle::make('is_active')
                    ->label('Ativo na Barra de Navegação')
                    ->default(true),
            ]);
    }
}
