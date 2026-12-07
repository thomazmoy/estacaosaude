<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Dentistry;
use App\Models\User;

class DentistryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('dentistry.view');
    }

    public function view(User $user, Dentistry $dentistry): bool
    {
        return $user->hasPermission('dentistry.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('dentistry.create');
    }

    public function update(User $user, Dentistry $dentistry): bool
    {
        return $user->hasPermission('dentistry.edit');
    }

    public function delete(User $user, Dentistry $dentistry): bool
    {
        return $user->hasPermission('dentistry.delete');
    }
}
