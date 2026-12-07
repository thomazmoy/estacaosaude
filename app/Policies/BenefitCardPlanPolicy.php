<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\BenefitCardPlan;
use App\Models\User;

class BenefitCardPlanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('benefits.view');
    }

    public function view(User $user, BenefitCardPlan $benefitCardPlan): bool
    {
        return $user->hasPermission('benefits.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('benefits.create');
    }

    public function update(User $user, BenefitCardPlan $benefitCardPlan): bool
    {
        return $user->hasPermission('benefits.edit');
    }

    public function delete(User $user, BenefitCardPlan $benefitCardPlan): bool
    {
        return $user->hasPermission('benefits.delete');
    }
}
