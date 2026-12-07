<?php

declare(strict_types=1);

namespace App\Filament\Resources\BenefitCardSubscriptions;

use App\Enums\SubscriptionStatus;
use App\Filament\Resources\BenefitCardSubscriptions\Pages\CreateBenefitCardSubscription;
use App\Filament\Resources\BenefitCardSubscriptions\Pages\ListBenefitCardSubscriptions;
use App\Filament\Resources\BenefitCardSubscriptions\Pages\ViewBenefitCardSubscription;
use App\Filament\Resources\BenefitCardSubscriptions\RelationManagers\ReceivablesRelationManager;
use App\Filament\Resources\BenefitCardSubscriptions\Schemas\BenefitCardSubscriptionForm;
use App\Filament\Resources\BenefitCardSubscriptions\Tables\BenefitCardSubscriptionsTable;
use App\Models\BenefitCardSubscription;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BenefitCardSubscriptionResource extends Resource
{
    protected static ?string $model = BenefitCardSubscription::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static string|UnitEnum|null $navigationGroup = 'Cartão de Benefícios';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Assinaturas do Cartão';

    protected static ?string $modelLabel = 'Assinatura do Cartão';

    protected static ?string $pluralModelLabel = 'Assinaturas do Cartão';

    public static function getNavigationBadge(): ?string
    {
        $overdueCount = BenefitCardSubscription::whereIn('status', [SubscriptionStatus::Overdue, SubscriptionStatus::Suspended])->count();

        return $overdueCount > 0 ? sprintf('%d pendente(s)', $overdueCount) : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Schema $schema): Schema
    {
        return BenefitCardSubscriptionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BenefitCardSubscriptionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ReceivablesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBenefitCardSubscriptions::route('/'),
            'create' => CreateBenefitCardSubscription::route('/create'),
            'view' => ViewBenefitCardSubscription::route('/{record}'),
        ];
    }
}
