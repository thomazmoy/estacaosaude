<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Combo;
use App\Models\User;

class ComboPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('combos.view');
    }

    public function view(User $user, Combo $combo): bool
    {
        return $user->hasPermission('combos.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('combos.create');
    }

    public function update(User $user, Combo $combo): bool
    {
        return $user->hasPermission('combos.edit');
    }

    public function delete(User $user, Combo $combo): bool
    {
        return $user->hasPermission('combos.delete');
    }
}
