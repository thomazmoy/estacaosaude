<?php

declare(strict_types=1);

namespace App\Filament\Resources\BlogCategories\Schemas;

use App\Models\BlogCategory;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BlogCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome da Categoria')
                    ->placeholder('Ex: Cardiologia & Prevenção')
                    ->required()
                    ->maxLength(100)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (string $operation, $state, callable $set): void {
                        if ($operation === 'create') {
                            $set('slug', Str::slug((string) $state));
                        }
                    }),

                TextInput::make('slug')
                    ->label('Slug / Identificador na URL')
                    ->placeholder('Ex: cardiologia-prevencao')
                    ->required()
                    ->maxLength(100)
                    ->unique(BlogCategory::class, 'slug', ignoreRecord: true),

                TextInput::make('order')
                    ->label('Ordem de Exibição')
                    ->helperText('Ordem sequencial automática na lista de categorias do blog.')
                    ->numeric()
                    ->default(fn () => ((int) BlogCategory::max('order')) + 1)
                    ->disabled()
                    ->dehydrated()
                    ->required(),
            ]);
    }
}
