<?php

declare(strict_types=1);

namespace App\Filament\Resources\ClinicUnits;

use App\Filament\Resources\ClinicUnits\Pages\CreateClinicUnit;
use App\Filament\Resources\ClinicUnits\Pages\EditClinicUnit;
use App\Filament\Resources\ClinicUnits\Pages\ListClinicUnits;
use App\Filament\Resources\ClinicUnits\Pages\ViewClinicUnit;
use App\Filament\Resources\ClinicUnits\Schemas\ClinicUnitForm;
use App\Filament\Resources\ClinicUnits\Tables\ClinicUnitsTable;
use App\Models\ClinicUnit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ClinicUnitResource extends Resource
{
    protected static ?string $model = ClinicUnit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo Institucional';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Unidades da Clínica';

    protected static ?string $modelLabel = 'Unidade da Clínica';

    protected static ?string $pluralModelLabel = 'Unidades da Clínica';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return ClinicUnitForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClinicUnitsTable::configure($table);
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
            'index' => ListClinicUnits::route('/'),
            'create' => CreateClinicUnit::route('/create'),
            'view' => ViewClinicUnit::route('/{record}'),
            'edit' => EditClinicUnit::route('/{record}/edit'),
        ];
    }
}
