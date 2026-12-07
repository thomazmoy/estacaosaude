<?php

declare(strict_types=1);

namespace App\Filament\Resources\ClinicUnits\Pages;

use App\Filament\Pages\ManageSiteSettings;
use App\Filament\Resources\ClinicUnits\ClinicUnitResource;
use App\Models\ClinicUnit;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewClinicUnit extends ViewRecord
{
    protected static string $resource = ClinicUnitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('manage_settings')
                ->label('Editar em Configurações da Clínica')
                ->icon(Heroicon::OutlinedCog6Tooth)
                ->color('primary')
                ->url(fn (): string => ManageSiteSettings::getUrl())
                ->visible(fn (ClinicUnit $record): bool => (bool) $record->is_headquarters),

            EditAction::make()
                ->visible(fn (ClinicUnit $record): bool => ! $record->is_headquarters),
        ];
    }
}
