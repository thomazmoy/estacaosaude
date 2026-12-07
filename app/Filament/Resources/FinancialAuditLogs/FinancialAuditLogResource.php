<?php

declare(strict_types=1);

namespace App\Filament\Resources\FinancialAuditLogs;

use App\Filament\Resources\FinancialAuditLogs\Pages\ListFinancialAuditLogs;
use App\Filament\Resources\FinancialAuditLogs\Pages\ViewFinancialAuditLog;
use App\Filament\Resources\FinancialAuditLogs\Schemas\FinancialAuditLogForm;
use App\Filament\Resources\FinancialAuditLogs\Tables\FinancialAuditLogsTable;
use App\Models\FinancialAuditLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FinancialAuditLogResource extends Resource
{
    protected static ?string $model = FinancialAuditLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Financeiro';

    protected static ?int $navigationSort = 11;

    protected static ?string $navigationLabel = 'Auditoria Financeira';

    protected static ?string $modelLabel = 'Registro de Auditoria Financeira';

    protected static ?string $pluralModelLabel = 'Auditoria Financeira';

    public static function form(Schema $schema): Schema
    {
        return FinancialAuditLogForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FinancialAuditLogsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFinancialAuditLogs::route('/'),
            'view' => ViewFinancialAuditLog::route('/{record}'),
        ];
    }
}
