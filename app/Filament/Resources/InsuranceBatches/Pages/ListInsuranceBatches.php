<?php

declare(strict_types=1);

namespace App\Filament\Resources\InsuranceBatches\Pages;

use App\Filament\Resources\InsuranceBatches\InsuranceBatchResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInsuranceBatches extends ListRecords
{
    protected static string $resource = InsuranceBatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
