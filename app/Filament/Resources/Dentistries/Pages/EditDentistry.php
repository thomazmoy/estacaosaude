<?php

declare(strict_types=1);

namespace App\Filament\Resources\Dentistries\Pages;

use App\Filament\Resources\Dentistries\DentistryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDentistry extends EditRecord
{
    protected static string $resource = DentistryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
