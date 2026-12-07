<?php

declare(strict_types=1);

namespace App\Filament\Resources\MedicalSpecialties\Pages;

use App\Filament\Resources\MedicalSpecialties\MedicalSpecialtyResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMedicalSpecialty extends CreateRecord
{
    protected static string $resource = MedicalSpecialtyResource::class;
}
