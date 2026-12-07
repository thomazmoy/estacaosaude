<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Therapy;
use App\Models\User;

class TherapyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('therapies.view');
    }

    public function view(User $user, Therapy $therapy): bool
    {
        return $user->hasPermission('therapies.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('therapies.create');
    }

    public function update(User $user, Therapy $therapy): bool
    {
        return $user->hasPermission('therapies.edit');
    }

    public function delete(User $user, Therapy $therapy): bool
    {
        return $user->hasPermission('therapies.delete');
    }
}
