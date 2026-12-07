<?php

declare(strict_types=1);

namespace App\Filament\Resources\Dentistries;

use App\Filament\Resources\Dentistries\Pages\CreateDentistry;
use App\Filament\Resources\Dentistries\Pages\EditDentistry;
use App\Filament\Resources\Dentistries\Pages\ListDentistries;
use App\Filament\Resources\Dentistries\Schemas\DentistryForm;
use App\Filament\Resources\Dentistries\Tables\DentistriesTable;
use App\Models\Dentistry;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class DentistryResource extends Resource
{
    protected static ?string $model = Dentistry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFaceSmile;

    protected static string|UnitEnum|null $navigationGroup = 'Serviços & Procedimentos';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Odontologia';

    protected static ?string $modelLabel = 'Procedimento Odontológico';

    protected static ?string $pluralModelLabel = 'Odontologia';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return DentistryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DentistriesTable::configure($table);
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
            'index' => ListDentistries::route('/'),
            'create' => CreateDentistry::route('/create'),
            'edit' => EditDentistry::route('/{record}/edit'),
        ];
    }
}
