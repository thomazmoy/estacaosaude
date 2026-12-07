<?php

declare(strict_types=1);

namespace App\Filament\Resources\BenefitCardSubscriptions\Pages;

use App\Filament\Resources\BenefitCardSubscriptions\BenefitCardSubscriptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBenefitCardSubscriptions extends ListRecords
{
    protected static string $resource = BenefitCardSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nova Assinatura'),
        ];
    }
}
