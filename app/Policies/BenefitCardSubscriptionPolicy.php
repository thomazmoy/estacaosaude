<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\BenefitCardSubscription;
use App\Models\User;

class BenefitCardSubscriptionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->hasPermission('receivables.view') || $user->hasPermission('finance.view');
    }

    public function view(User $user, BenefitCardSubscription $subscription): bool
    {
        if (! $user->isSuperAdmin() && $user->clinic_unit_id !== $subscription->clinic_unit_id) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasPermission('receivables.view') || $user->hasPermission('finance.view');
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->hasPermission('receivables.receive') || $user->hasPermission('finance.create');
    }

    public function update(User $user, BenefitCardSubscription $subscription): bool
    {
        if (! $user->isSuperAdmin() && $user->clinic_unit_id !== $subscription->clinic_unit_id) {
            return false;
        }

        return $user->isSuperAdmin() || $user->hasPermission('receivables.receive') || $user->hasPermission('finance.edit');
    }

    public function delete(User $user, BenefitCardSubscription $subscription): bool
    {
        return false;
    }
}
