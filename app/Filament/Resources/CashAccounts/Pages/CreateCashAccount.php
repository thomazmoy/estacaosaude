<?php

declare(strict_types=1);

namespace App\Filament\Resources\CashAccounts\Pages;

use App\Filament\Resources\CashAccounts\CashAccountResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCashAccount extends CreateRecord
{
    protected static string $resource = CashAccountResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Ao criar, o saldo atual inicia idêntico ao saldo inicial
        if (! isset($data['current_balance_cents'])) {
            $data['current_balance_cents'] = $data['initial_balance_cents'] ?? 0;
        }

        return $data;
    }
}
