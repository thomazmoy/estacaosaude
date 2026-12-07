<?php

declare(strict_types=1);

namespace App\Filament\Resources\FinancialCategories\Schemas;

use App\Enums\TransactionType;
use App\Models\FinancialCategory;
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

class FinancialCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('FinancialCategoryTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Classificação & Hierarquia')
                            ->icon(Heroicon::OutlinedFolder)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('name')
                                        ->label('Nome da Categoria')
                                        ->placeholder('Ex: Consultas Médicas, Salários, Aluguel...')
                                        ->required()
                                        ->maxLength(255),

                                    Select::make('type')
                                        ->label('Tipo de Movimentação')
                                        ->options(TransactionType::class)
                                        ->required(),
                                ]),

                                Grid::make(3)->schema([
                                    Select::make('parent_id')
                                        ->label('Categoria Pai (Grupo)')
                                        ->relationship(
                                            'parent',
                                            'name',
                                            modifyQueryUsing: fn (Builder $query, ?FinancialCategory $record): Builder => $query
                                                ->whereNull('parent_id')
                                                ->when($record?->id, fn (Builder $q) => $q->where('id', '!=', $record->id))
                                        )
                                        ->placeholder('Nenhuma (Categoria Principal / Grupo)')
                                        ->searchable()
                                        ->preload()
                                        ->columnSpan(2),

                                    TextInput::make('order')
                                        ->label('Ordem de Exibição')
                                        ->numeric()
                                        ->default(1)
                                        ->required(),
                                ]),

                                Toggle::make('is_active')
                                    ->label('Categoria Ativa')
                                    ->default(true),
                            ]),

                        Tab::make('Descrição & Detalhes')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->schema([
                                Textarea::make('description')
                                    ->label('Descrição / Finalidade Contábil')
                                    ->placeholder('Explicação do que deve ser classificado nesta categoria contábil...')
                                    ->rows(4)
                                    ->columnSpanFull()
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }
}
