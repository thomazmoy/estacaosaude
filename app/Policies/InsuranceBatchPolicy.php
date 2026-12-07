<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\InsuranceBatch;
use App\Models\User;

class InsuranceBatchPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->hasPermission('receivables.view') || $user->hasPermission('finance.view');
    }

    public function view(User $user, InsuranceBatch $batch): bool
    {
        if (! $user->isSuperAdmin() && $user->clinic_unit_id !== $batch->clinic_unit_id) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasPermission('receivables.view') || $user->hasPermission('finance.view');
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->hasPermission('receivables.receive') || $user->hasPermission('finance.create');
    }

    public function update(User $user, InsuranceBatch $batch): bool
    {
        if (! $user->isSuperAdmin() && $user->clinic_unit_id !== $batch->clinic_unit_id) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasPermission('receivables.receive') || $user->hasPermission('finance.edit');
    }

    public function delete(User $user, InsuranceBatch $batch): bool
    {
        return false;
    }
}
