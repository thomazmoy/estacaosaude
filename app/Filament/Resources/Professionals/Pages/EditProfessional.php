<?php

namespace App\Filament\Resources\Professionals\Pages;

use App\Filament\Resources\Professionals\ProfessionalResource;
use App\Models\Professional;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProfessional extends EditRecord
{
    protected static string $resource = ProfessionalResource::class;

    public function mount(int|string $record): void
    {
        Professional::deactivateExpiredOnlineBookings();
        parent::mount($record);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['clinicUnits']) && is_array($data['clinicUnits']) && count($data['clinicUnits']) > 1) {
            $data['team_member_id'] = null;
        }

        return $data;
    }
}
