<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CostCenter;
use App\Models\User;

class CostCenterPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('finance.view');
    }

    public function view(User $user, CostCenter $costCenter): bool
    {
        return $user->hasPermission('finance.view')
            && ($costCenter->clinic_unit_id === null || $user->canAccessClinicUnit($costCenter->clinic_unit_id));
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('finance.create') && $user->canAccessFinance();
    }

    public function update(User $user, CostCenter $costCenter): bool
    {
        return $user->hasPermission('finance.edit')
            && ($costCenter->clinic_unit_id === null || $user->canAccessClinicUnit($costCenter->clinic_unit_id));
    }

    public function delete(User $user, CostCenter $costCenter): bool
    {
        return $user->hasPermission('finance.delete')
            && ($costCenter->clinic_unit_id === null || $user->canAccessClinicUnit($costCenter->clinic_unit_id));
    }
}
