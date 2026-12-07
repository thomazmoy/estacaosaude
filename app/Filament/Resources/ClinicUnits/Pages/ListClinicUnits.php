<?php

declare(strict_types=1);

namespace App\Filament\Resources\ClinicUnits\Pages;

use App\Filament\Resources\ClinicUnits\ClinicUnitResource;
use App\Models\ClinicUnit;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClinicUnits extends ListRecords
{
    protected static string $resource = ClinicUnitResource::class;

    public function mount(): void
    {
        ClinicUnit::syncHeadquarters();

        parent::mount();
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
