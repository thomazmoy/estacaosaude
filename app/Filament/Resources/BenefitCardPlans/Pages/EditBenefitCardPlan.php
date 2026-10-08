<?php

namespace App\Filament\Resources\BenefitCardPlans\Pages;

use App\Filament\Resources\BenefitCardPlans\BenefitCardPlanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBenefitCardPlan extends EditRecord
{
    protected static string $resource = BenefitCardPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
