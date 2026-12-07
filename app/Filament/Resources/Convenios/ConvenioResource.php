<?php

declare(strict_types=1);

namespace App\Filament\Resources\Convenios;

use App\Filament\Resources\Convenios\Pages\CreateConvenio;
use App\Filament\Resources\Convenios\Pages\EditConvenio;
use App\Filament\Resources\Convenios\Pages\ListConvenios;
use App\Filament\Resources\Convenios\Schemas\ConvenioForm;
use App\Filament\Resources\Convenios\Tables\ConveniosTable;
use App\Models\Convenio;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ConvenioResource extends Resource
{
    protected static ?string $model = Convenio::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo Institucional';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Convênios';

    protected static ?string $modelLabel = 'Convênio';

    protected static ?string $pluralModelLabel = 'Convênios';

    protected static ?string $recordTitleAttribute = 'name';

    public static function shouldRegisterNavigation(): bool
    {
        return (bool) (SiteSetting::current()->convenios_enabled ?? true);
    }

    public static function form(Schema $schema): Schema
    {
        return ConvenioForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ConveniosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListConvenios::route('/'),
            'create' => CreateConvenio::route('/create'),
            'edit' => EditConvenio::route('/{record}/edit'),
        ];
    }
}
