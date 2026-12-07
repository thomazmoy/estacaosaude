<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\MedicalSpecialty;
use App\Models\User;

class MedicalSpecialtyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('medical_specialties.view') || $user->isSuperAdmin();
    }

    public function view(User $user, MedicalSpecialty $specialty): bool
    {
        return $user->hasPermission('medical_specialties.view') || $user->isSuperAdmin();
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('medical_specialties.create') || $user->isSuperAdmin();
    }

    public function update(User $user, MedicalSpecialty $specialty): bool
    {
        return $user->hasPermission('medical_specialties.edit') || $user->isSuperAdmin();
    }

    public function delete(User $user, MedicalSpecialty $specialty): bool
    {
        return $user->hasPermission('medical_specialties.delete') || $user->isSuperAdmin();
    }
}
