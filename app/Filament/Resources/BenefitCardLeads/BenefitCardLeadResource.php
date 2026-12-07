<?php

declare(strict_types=1);

namespace App\Filament\Resources\BenefitCardLeads;

use App\Enums\BenefitLeadStatus;
use App\Filament\Resources\BenefitCardLeads\Pages\CreateBenefitCardLead;
use App\Filament\Resources\BenefitCardLeads\Pages\EditBenefitCardLead;
use App\Filament\Resources\BenefitCardLeads\Pages\ListBenefitCardLeads;
use App\Filament\Resources\BenefitCardLeads\Schemas\BenefitCardLeadForm;
use App\Filament\Resources\BenefitCardLeads\Tables\BenefitCardLeadsTable;
use App\Models\BenefitCardLead;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BenefitCardLeadResource extends Resource
{
    protected static ?string $model = BenefitCardLead::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserPlus;

    protected static string|UnitEnum|null $navigationGroup = 'Cartão de Benefícios';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Interessados no Cartão';

    public static function getNavigationBadge(): ?string
    {
        $count = BenefitCardLead::where('status', BenefitLeadStatus::New)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    protected static ?string $modelLabel = 'Lead do Cartão de Benefícios';

    protected static ?string $pluralModelLabel = 'Leads do Cartão de Benefícios';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return BenefitCardLeadForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BenefitCardLeadsTable::configure($table);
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
            'index' => ListBenefitCardLeads::route('/'),
            'create' => CreateBenefitCardLead::route('/create'),
            'edit' => EditBenefitCardLead::route('/{record}/edit'),
        ];
    }
}
