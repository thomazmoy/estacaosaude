<?php

declare(strict_types=1);

namespace App\Filament\Resources\ConvenioPrices\Pages;

use App\Filament\Resources\ConvenioPrices\ConvenioPriceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateConvenioPrice extends CreateRecord
{
    protected static string $resource = ConvenioPriceResource::class;
}
