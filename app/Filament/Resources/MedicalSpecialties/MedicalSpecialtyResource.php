<?php

declare(strict_types=1);

namespace App\Filament\Resources\MedicalSpecialties;

use App\Filament\Resources\MedicalSpecialties\Pages\CreateMedicalSpecialty;
use App\Filament\Resources\MedicalSpecialties\Pages\EditMedicalSpecialty;
use App\Filament\Resources\MedicalSpecialties\Pages\ListMedicalSpecialties;
use App\Filament\Resources\MedicalSpecialties\Schemas\MedicalSpecialtyForm;
use App\Filament\Resources\MedicalSpecialties\Tables\MedicalSpecialtiesTable;
use App\Models\MedicalSpecialty;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MedicalSpecialtyResource extends Resource
{
    protected static ?string $model = MedicalSpecialty::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|UnitEnum|null $navigationGroup = 'Serviços & Procedimentos';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Áreas / Especialidades';

    protected static ?string $modelLabel = 'Área / Especialidade';

    protected static ?string $pluralModelLabel = 'Áreas / Especialidades';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MedicalSpecialtyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MedicalSpecialtiesTable::configure($table);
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
            'index' => ListMedicalSpecialties::route('/'),
            'create' => CreateMedicalSpecialty::route('/create'),
            'edit' => EditMedicalSpecialty::route('/{record}/edit'),
        ];
    }
}
