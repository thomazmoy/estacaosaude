<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Professional;
use App\Models\User;

class ProfessionalPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('professionals.view');
    }

    public function view(User $user, Professional $professional): bool
    {
        return $user->hasPermission('professionals.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('professionals.create');
    }

    public function update(User $user, Professional $professional): bool
    {
        return $user->hasPermission('professionals.edit');
    }

    public function delete(User $user, Professional $professional): bool
    {
        return $user->hasPermission('professionals.delete');
    }
}
