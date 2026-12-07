<?php

declare(strict_types=1);

namespace App\Filament\Resources\ClinicUnits\Pages;

use App\Filament\Resources\ClinicUnits\ClinicUnitResource;
use App\Models\ClinicUnit;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditClinicUnit extends EditRecord
{
    protected static string $resource = ClinicUnitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('viewPublic')
                ->label('Ver Landing Page')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(fn (ClinicUnit $record): string => $record->public_url)
                ->openUrlInNewTab(),
            DeleteAction::make()
                ->visible(fn (ClinicUnit $record): bool => ! $record->is_headquarters),
        ];
    }
}
