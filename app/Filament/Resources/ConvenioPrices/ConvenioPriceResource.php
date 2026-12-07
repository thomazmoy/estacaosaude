<?php

declare(strict_types=1);

namespace App\Filament\Resources\ConvenioPrices;

use App\Filament\Resources\ConvenioPrices\Pages\CreateConvenioPrice;
use App\Filament\Resources\ConvenioPrices\Pages\EditConvenioPrice;
use App\Filament\Resources\ConvenioPrices\Pages\ListConvenioPrices;
use App\Filament\Resources\ConvenioPrices\Schemas\ConvenioPriceForm;
use App\Filament\Resources\ConvenioPrices\Tables\ConvenioPricesTable;
use App\Models\ConvenioPrice;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ConvenioPriceResource extends Resource
{
    protected static ?string $model = ConvenioPrice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Financeiro';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Tabela de Convênios';

    protected static ?string $modelLabel = 'Preço de Convênio';

    protected static ?string $pluralModelLabel = 'Tabela de Convênios';

    public static function form(Schema $schema): Schema
    {
        return ConvenioPriceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ConvenioPricesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListConvenioPrices::route('/'),
            'create' => CreateConvenioPrice::route('/create'),
            'edit' => EditConvenioPrice::route('/{record}/edit'),
        ];
    }
}
