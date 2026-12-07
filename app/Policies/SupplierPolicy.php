<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Supplier;
use App\Models\User;

class SupplierPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('finance.view');
    }

    public function view(User $user, Supplier $supplier): bool
    {
        return $user->hasPermission('finance.view')
            && ($supplier->clinic_unit_id === null || $user->canAccessClinicUnit($supplier->clinic_unit_id));
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('finance.create') && $user->canAccessFinance();
    }

    public function update(User $user, Supplier $supplier): bool
    {
        return $user->hasPermission('finance.edit')
            && ($supplier->clinic_unit_id === null || $user->canAccessClinicUnit($supplier->clinic_unit_id));
    }

    public function delete(User $user, Supplier $supplier): bool
    {
        return $user->hasPermission('finance.delete')
            && ($supplier->clinic_unit_id === null || $user->canAccessClinicUnit($supplier->clinic_unit_id));
    }
}
