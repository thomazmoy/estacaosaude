<?php

declare(strict_types=1);

namespace App\Filament\Resources\FinancialAuditLogs\Pages;

use App\Filament\Resources\FinancialAuditLogs\FinancialAuditLogResource;
use Filament\Resources\Pages\ViewRecord;

class ViewFinancialAuditLog extends ViewRecord
{
    protected static string $resource = FinancialAuditLogResource::class;
}
