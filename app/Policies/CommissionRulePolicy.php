<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CommissionRule;
use App\Models\User;

class CommissionRulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccessFinance()
            && ($user->isSuperAdmin() || $user->hasPermission('commissions.view') || $user->hasPermission('commissions.manage'));
    }

    public function view(User $user, CommissionRule $rule): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->canAccessFinance() && ($user->isSuperAdmin() || $user->hasPermission('commissions.manage'));
    }

    public function update(User $user, CommissionRule $rule): bool
    {
        return $user->canAccessFinance() && ($user->isSuperAdmin() || $user->hasPermission('commissions.manage'));
    }

    public function delete(User $user, CommissionRule $rule): bool
    {
        return $user->canAccessFinance() && ($user->isSuperAdmin() || $user->hasPermission('commissions.manage'));
    }
}
