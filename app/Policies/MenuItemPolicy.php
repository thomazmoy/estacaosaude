<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\MenuItem;
use App\Models\User;

class MenuItemPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('menus.view');
    }

    public function view(User $user, MenuItem $menuItem): bool
    {
        return $user->hasPermission('menus.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('menus.edit');
    }

    public function update(User $user, MenuItem $menuItem): bool
    {
        return $user->hasPermission('menus.edit');
    }

    public function delete(User $user, MenuItem $menuItem): bool
    {
        return $user->hasPermission('menus.edit');
    }
}
