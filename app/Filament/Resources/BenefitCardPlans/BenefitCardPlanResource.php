<?php

declare(strict_types=1);

namespace App\Filament\Resources\BenefitCardPlans;

use App\Filament\Resources\BenefitCardPlans\Pages\CreateBenefitCardPlan;
use App\Filament\Resources\BenefitCardPlans\Pages\EditBenefitCardPlan;
use App\Filament\Resources\BenefitCardPlans\Pages\ListBenefitCardPlans;
use App\Filament\Resources\BenefitCardPlans\Schemas\BenefitCardPlanForm;
use App\Filament\Resources\BenefitCardPlans\Tables\BenefitCardPlansTable;
use App\Models\BenefitCardPlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BenefitCardPlanResource extends Resource
{
    protected static ?string $model = BenefitCardPlan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static string|UnitEnum|null $navigationGroup = 'Cartão de Benefícios';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Planos do Cartão';

    protected static ?string $modelLabel = 'Plano do Cartão de Benefícios';

    protected static ?string $pluralModelLabel = 'Planos do Cartão de Benefícios';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return BenefitCardPlanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BenefitCardPlansTable::configure($table);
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
            'index' => ListBenefitCardPlans::route('/'),
            'create' => CreateBenefitCardPlan::route('/create'),
            'edit' => EditBenefitCardPlan::route('/{record}/edit'),
        ];
    }
}
