<?php

declare(strict_types=1);

namespace App\Filament\Resources\InsuranceBatches;

use App\Enums\InsuranceBatchStatus;
use App\Filament\Resources\InsuranceBatches\Pages\CreateInsuranceBatch;
use App\Filament\Resources\InsuranceBatches\Pages\ListInsuranceBatches;
use App\Filament\Resources\InsuranceBatches\Pages\ViewInsuranceBatch;
use App\Filament\Resources\InsuranceBatches\RelationManagers\ItemsRelationManager;
use App\Filament\Resources\InsuranceBatches\Schemas\InsuranceBatchForm;
use App\Filament\Resources\InsuranceBatches\Tables\InsuranceBatchesTable;
use App\Models\InsuranceBatch;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class InsuranceBatchResource extends Resource
{
    protected static ?string $model = InsuranceBatch::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentDuplicate;

    protected static string|UnitEnum|null $navigationGroup = 'Financeiro';

    protected static ?int $navigationSort = 7;

    protected static ?string $navigationLabel = 'Lotes de Convênio';

    protected static ?string $modelLabel = 'Lote de Convênio';

    protected static ?string $pluralModelLabel = 'Lotes de Convênio';

    public static function getNavigationBadge(): ?string
    {
        $submittedCount = InsuranceBatch::where('status', InsuranceBatchStatus::Submitted)->count();

        return $submittedCount > 0 ? sprintf('%d enviado(s)', $submittedCount) : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function form(Schema $schema): Schema
    {
        return InsuranceBatchForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InsuranceBatchesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInsuranceBatches::route('/'),
            'create' => CreateInsuranceBatch::route('/create'),
            'view' => ViewInsuranceBatch::route('/{record}'),
        ];
    }
}
