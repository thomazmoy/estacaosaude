<?php

namespace App\Filament\Resources\BenefitCardLeads\Pages;

use App\Filament\Resources\BenefitCardLeads\BenefitCardLeadResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBenefitCardLead extends EditRecord
{
    protected static string $resource = BenefitCardLeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
