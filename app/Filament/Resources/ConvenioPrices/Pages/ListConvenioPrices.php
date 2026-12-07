<?php

declare(strict_types=1);

namespace App\Filament\Resources\ConvenioPrices\Pages;

use App\Filament\Resources\ConvenioPrices\ConvenioPriceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListConvenioPrices extends ListRecords
{
    protected static string $resource = ConvenioPriceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
