<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ClinicUnit;
use App\Models\User;

class ClinicUnitPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('units.view');
    }

    public function view(User $user, ClinicUnit $clinicUnit): bool
    {
        return $user->hasPermission('units.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('units.create');
    }

    public function update(User $user, ClinicUnit $clinicUnit): bool
    {
        if ($clinicUnit->is_headquarters) {
            return false;
        }

        return $user->hasPermission('units.edit');
    }

    public function delete(User $user, ClinicUnit $clinicUnit): bool
    {
        if ($clinicUnit->is_headquarters) {
            return false;
        }

        return $user->hasPermission('units.delete');
    }
}
