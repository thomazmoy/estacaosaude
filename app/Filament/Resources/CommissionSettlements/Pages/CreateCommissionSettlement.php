<?php

declare(strict_types=1);

namespace App\Filament\Resources\CommissionSettlements\Pages;

use App\Filament\Resources\CommissionSettlements\CommissionSettlementResource;
use App\Models\ClinicUnit;
use App\Models\Professional;
use App\Services\Finance\CommissionService;
use Carbon\Carbon;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateCommissionSettlement extends CreateRecord
{
    protected static string $resource = CommissionSettlementResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $unit = ClinicUnit::findOrFail((int) $data['clinic_unit_id']);
        $professional = Professional::findOrFail((int) $data['professional_id']);
        $startDate = Carbon::parse((string) $data['start_date']);
        $endDate = Carbon::parse((string) $data['end_date']);
        $notes = isset($data['notes']) ? (string) $data['notes'] : null;

        return app(CommissionService::class)->createSettlement(
            unit: $unit,
            professional: $professional,
            startDate: $startDate,
            endDate: $endDate,
            notes: $notes,
            user: auth()->user()
        );
    }
}
