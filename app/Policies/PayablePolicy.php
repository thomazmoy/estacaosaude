<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Payable;
use App\Models\User;

class PayablePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('payables.view');
    }

    public function view(User $user, Payable $payable): bool
    {
        return $user->hasPermission('payables.view')
            && $user->canAccessClinicUnit($payable->clinic_unit_id);
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('payables.create') && $user->canAccessFinance();
    }

    public function update(User $user, Payable $payable): bool
    {
        return $user->hasPermission('payables.edit')
            && $user->canAccessClinicUnit($payable->clinic_unit_id);
    }

    public function delete(User $user, Payable $payable): bool
    {
        return $user->hasPermission('payables.delete')
            && $user->canAccessClinicUnit($payable->clinic_unit_id);
    }

    public function pay(User $user, Payable $payable): bool
    {
        return $user->hasPermission('payables.pay')
            && $user->canAccessClinicUnit($payable->clinic_unit_id)
            && $payable->status->isOpen();
    }
}
