<?php

namespace App\Filament\Resources\BenefitCardLeads\Pages;

use App\Filament\Resources\BenefitCardLeads\BenefitCardLeadResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBenefitCardLeads extends ListRecords
{
    protected static string $resource = BenefitCardLeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
