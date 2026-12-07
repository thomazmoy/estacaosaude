<?php

declare(strict_types=1);

namespace App\Filament\Resources\CommissionSettlements;

use App\Enums\CommissionSettlementStatus;
use App\Filament\Resources\CommissionSettlements\Pages\CreateCommissionSettlement;
use App\Filament\Resources\CommissionSettlements\Pages\ListCommissionSettlements;
use App\Filament\Resources\CommissionSettlements\Pages\ViewCommissionSettlement;
use App\Filament\Resources\CommissionSettlements\RelationManagers\EntriesRelationManager;
use App\Filament\Resources\CommissionSettlements\Schemas\CommissionSettlementForm;
use App\Filament\Resources\CommissionSettlements\Tables\CommissionSettlementsTable;
use App\Models\CommissionSettlement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CommissionSettlementResource extends Resource
{
    protected static ?string $model = CommissionSettlement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Financeiro';

    protected static ?int $navigationSort = 9;

    protected static ?string $navigationLabel = 'Fechamento de Repasses';

    protected static ?string $modelLabel = 'Fechamento de Repasse';

    protected static ?string $pluralModelLabel = 'Fechamentos de Repasse';

    public static function getNavigationBadge(): ?string
    {
        $draftCount = CommissionSettlement::where('status', CommissionSettlementStatus::Draft)->count();

        return $draftCount > 0 ? sprintf('%d em apuração', $draftCount) : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return CommissionSettlementForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommissionSettlementsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            EntriesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommissionSettlements::route('/'),
            'create' => CreateCommissionSettlement::route('/create'),
            'view' => ViewCommissionSettlement::route('/{record}'),
        ];
    }
}
