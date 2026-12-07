<?php

declare(strict_types=1);

namespace App\Filament\Resources\Dentistries\Pages;

use App\Filament\Resources\Dentistries\DentistryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDentistry extends CreateRecord
{
    protected static string $resource = DentistryResource::class;
}
