<?php

declare(strict_types=1);

namespace App\Filament\Resources\InsuranceBatches\Pages;

use App\Filament\Resources\InsuranceBatches\InsuranceBatchResource;
use App\Models\ClinicUnit;
use App\Models\Convenio;
use App\Services\Finance\InsuranceBatchService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateInsuranceBatch extends CreateRecord
{
    protected static string $resource = InsuranceBatchResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $unit = ClinicUnit::findOrFail((int) $data['clinic_unit_id']);
        $convenio = Convenio::findOrFail((int) $data['convenio_id']);
        $competence = (string) $data['competence'];
        $receivableIds = array_map('intval', (array) $data['receivable_ids']);
        $notes = isset($data['notes']) ? (string) $data['notes'] : null;

        return app(InsuranceBatchService::class)->createBatch(
            unit: $unit,
            convenio: $convenio,
            competence: $competence,
            receivableIds: $receivableIds,
            notes: $notes,
            user: auth()->user()
        );
    }
}
