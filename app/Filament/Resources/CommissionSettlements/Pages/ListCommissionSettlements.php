<?php

declare(strict_types=1);

namespace App\Filament\Resources\CommissionSettlements\Pages;

use App\Filament\Resources\CommissionSettlements\CommissionSettlementResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCommissionSettlements extends ListRecords
{
    protected static string $resource = CommissionSettlementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Novo Fechamento de Repasse'),
        ];
    }
}
