<?php

namespace App\Filament\Resources\Professionals\Pages;

use App\Filament\Resources\Professionals\ProfessionalResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProfessional extends CreateRecord
{
    protected static string $resource = ProfessionalResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (isset($data['clinicUnits']) && is_array($data['clinicUnits']) && count($data['clinicUnits']) > 1) {
            $data['team_member_id'] = null;
        }

        return $data;
    }
}
