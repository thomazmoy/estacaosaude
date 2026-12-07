<?php

declare(strict_types=1);

namespace App\Filament\Resources\CashRegisterSessions;

use App\Enums\CashRegisterStatus;
use App\Filament\Resources\CashRegisterSessions\Pages\ListCashRegisterSessions;
use App\Filament\Resources\CashRegisterSessions\Schemas\CashRegisterSessionForm;
use App\Filament\Resources\CashRegisterSessions\Tables\CashRegisterSessionsTable;
use App\Models\CashRegisterSession;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CashRegisterSessionResource extends Resource
{
    protected static ?string $model = CashRegisterSession::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Financeiro';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Caixa Diário';

    protected static ?string $modelLabel = 'Sessão de Caixa';

    protected static ?string $pluralModelLabel = 'Caixa Diário';

    public static function getNavigationBadge(): ?string
    {
        $openCount = CashRegisterSession::where('status', CashRegisterStatus::Open)->count();

        return $openCount > 0 ? sprintf('%d aberto(s)', $openCount) : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    public static function form(Schema $schema): Schema
    {
        return CashRegisterSessionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CashRegisterSessionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCashRegisterSessions::route('/'),
        ];
    }
}
