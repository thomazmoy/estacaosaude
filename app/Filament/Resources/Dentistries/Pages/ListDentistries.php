<?php

declare(strict_types=1);

namespace App\Filament\Resources\Dentistries\Pages;

use App\Filament\Resources\Dentistries\DentistryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDentistries extends ListRecords
{
    protected static string $resource = DentistryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
