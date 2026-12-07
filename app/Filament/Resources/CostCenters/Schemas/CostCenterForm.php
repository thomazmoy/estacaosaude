<?php

declare(strict_types=1);

namespace App\Filament\Resources\CostCenters\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class CostCenterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('CostCenterTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Identificação')
                            ->icon(Heroicon::OutlinedTag)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('name')
                                        ->label('Nome do Centro de Custo')
                                        ->placeholder('Ex: Recepção, Laboratório, Administrativo, TI...')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('code')
                                        ->label('Código de Identificação')
                                        ->placeholder('Ex: CC-01, ADM, REC')
                                        ->maxLength(50),
                                ]),

                                Grid::make(2)->schema([
                                    Select::make('clinic_unit_id')
                                        ->label('Unidade da Clínica')
                                        ->relationship(
                                            'clinicUnit',
                                            'name',
                                            modifyQueryUsing: fn (Builder $query): Builder => auth()->user()?->isSuperAdmin()
                                                ? $query
                                                : $query->whereKey(auth()->user()?->clinic_unit_id),
                                        )
                                        ->default(fn (): ?int => auth()->user()?->clinic_unit_id)
                                        ->disabled(fn (): bool => ! (bool) auth()->user()?->isSuperAdmin())
                                        ->dehydrated()
                                        ->nullable()
                                        ->helperText('Deixe vazio caso o centro de custo seja corporativo/geral.'),

                                    Toggle::make('is_active')
                                        ->label('Centro de Custo Ativo')
                                        ->default(true),
                                ]),
                            ]),

                        Tab::make('Descrição & Finalidade')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->schema([
                                Textarea::make('description')
                                    ->label('Descrição do Centro de Custo')
                                    ->placeholder('Explicação do setor ou departamento ao qual os custos serão alocados...')
                                    ->rows(4)
                                    ->columnSpanFull()
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }
}
