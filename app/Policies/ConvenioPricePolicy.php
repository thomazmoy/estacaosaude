<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ConvenioPrice;
use App\Models\User;

class ConvenioPricePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccessFinance() && ($user->isSuperAdmin() || $user->hasPermission('finance.view'));
    }

    public function view(User $user, ConvenioPrice $convenioPrice): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->canAccessFinance() && ($user->isSuperAdmin() || $user->hasPermission('finance.create') || $user->hasPermission('finance.edit'));
    }

    public function update(User $user, ConvenioPrice $convenioPrice): bool
    {
        return $user->canAccessFinance() && ($user->isSuperAdmin() || $user->hasPermission('finance.edit'));
    }

    public function delete(User $user, ConvenioPrice $convenioPrice): bool
    {
        return $user->canAccessFinance() && ($user->isSuperAdmin() || $user->hasPermission('finance.delete'));
    }
}
