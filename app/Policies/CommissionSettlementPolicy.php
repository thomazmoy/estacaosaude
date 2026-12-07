<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CommissionSettlement;
use App\Models\User;

class CommissionSettlementPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->hasPermission('commissions.view') || $user->hasPermission('commissions.manage');
    }

    public function view(User $user, CommissionSettlement $settlement): bool
    {
        if (! $user->isSuperAdmin() && $user->clinic_unit_id !== $settlement->clinic_unit_id) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasPermission('commissions.view') || $user->hasPermission('commissions.manage');
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->hasPermission('commissions.manage');
    }

    public function update(User $user, CommissionSettlement $settlement): bool
    {
        if (! $user->isSuperAdmin() && $user->clinic_unit_id !== $settlement->clinic_unit_id) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasPermission('commissions.manage');
    }

    public function delete(User $user, CommissionSettlement $settlement): bool
    {
        return false;
    }
}
