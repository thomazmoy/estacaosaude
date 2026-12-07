<?php

declare(strict_types=1);

namespace App\Filament\Resources\ClinicUnits\Pages;

use App\Filament\Resources\ClinicUnits\ClinicUnitResource;
use Filament\Resources\Pages\CreateRecord;

class CreateClinicUnit extends CreateRecord
{
    protected static string $resource = ClinicUnitResource::class;
}
