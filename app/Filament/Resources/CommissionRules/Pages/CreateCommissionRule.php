<?php

declare(strict_types=1);

namespace App\Filament\Resources\CommissionRules\Pages;

use App\Filament\Resources\CommissionRules\CommissionRuleResource;
use App\Support\Money;
use Filament\Resources\Pages\CreateRecord;

class CreateCommissionRule extends CreateRecord
{
    protected static string $resource = CommissionRuleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (filled($data['fixed_amount_display'] ?? null)) {
            $data['fixed_amount_cents'] = Money::fromDecimal((float) $data['fixed_amount_display']);
        }
        unset($data['fixed_amount_display']);

        return $data;
    }
}
