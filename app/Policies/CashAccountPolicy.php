<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CashAccount;
use App\Models\User;

class CashAccountPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('finance.view');
    }

    public function view(User $user, CashAccount $account): bool
    {
        return $user->hasPermission('finance.view')
            && $user->canAccessClinicUnit($account->clinic_unit_id);
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('finance.create') && $user->canAccessFinance();
    }

    public function update(User $user, CashAccount $account): bool
    {
        return $user->hasPermission('finance.edit')
            && $user->canAccessClinicUnit($account->clinic_unit_id);
    }

    public function delete(User $user, CashAccount $account): bool
    {
        return $user->hasPermission('finance.delete')
            && $user->canAccessClinicUnit($account->clinic_unit_id);
    }
}
