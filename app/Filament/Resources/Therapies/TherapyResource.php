<?php

declare(strict_types=1);

namespace App\Filament\Resources\Therapies;

use App\Filament\Resources\Therapies\Pages\CreateTherapy;
use App\Filament\Resources\Therapies\Pages\EditTherapy;
use App\Filament\Resources\Therapies\Pages\ListTherapies;
use App\Filament\Resources\Therapies\Schemas\TherapyForm;
use App\Filament\Resources\Therapies\Tables\TherapiesTable;
use App\Models\Therapy;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TherapyResource extends Resource
{
    protected static ?string $model = Therapy::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|UnitEnum|null $navigationGroup = 'Serviços & Procedimentos';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Terapias Especializadas';

    protected static ?string $modelLabel = 'Terapia Especializada';

    protected static ?string $pluralModelLabel = 'Terapias Especializadas';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return TherapyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TherapiesTable::configure($table);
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
            'index' => ListTherapies::route('/'),
            'create' => CreateTherapy::route('/create'),
            'edit' => EditTherapy::route('/{record}/edit'),
        ];
    }
}
