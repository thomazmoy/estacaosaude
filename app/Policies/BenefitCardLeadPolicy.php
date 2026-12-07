<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\BenefitCardLead;
use App\Models\User;

class BenefitCardLeadPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('leads.view');
    }

    public function view(User $user, BenefitCardLead $benefitCardLead): bool
    {
        return $user->hasPermission('leads.view');
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, BenefitCardLead $benefitCardLead): bool
    {
        return $user->hasPermission('leads.edit');
    }

    public function delete(User $user, BenefitCardLead $benefitCardLead): bool
    {
        return $user->hasPermission('leads.delete');
    }
}
