<?php

namespace App\Filament\Resources\BenefitCardPlans\Pages;

use App\Filament\Resources\BenefitCardPlans\BenefitCardPlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBenefitCardPlans extends ListRecords
{
    protected static string $resource = BenefitCardPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
