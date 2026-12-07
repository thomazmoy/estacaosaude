<?php

declare(strict_types=1);

namespace App\Filament\Resources\Receivables\Pages;

use App\Filament\Resources\Receivables\ReceivableResource;
use Filament\Resources\Pages\CreateRecord;

class CreateReceivable extends CreateRecord
{
    protected static string $resource = ReceivableResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $amount = $data['original_amount_cents'] ?? 0;
        $data['final_amount_cents'] = $amount;
        $data['balance_cents'] = $amount;
        $data['created_by_user_id'] = auth()->id();

        if (blank($data['title_number'] ?? null)) {
            $yearMonth = now()->format('Ym');
            $random = strtoupper(bin2hex(random_bytes(3)));
            $user = auth()->user();
            $unitId = $data['clinic_unit_id'] ?? ($user ? $user->clinic_unit_id : 1);
            $data['title_number'] = "REC-U{$unitId}-{$yearMonth}-{$random}";
        }

        return $data;
    }
}
