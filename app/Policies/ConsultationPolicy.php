<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Consultation;
use App\Models\User;

class ConsultationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('consultations.view');
    }

    public function view(User $user, Consultation $consultation): bool
    {
        return $user->hasPermission('consultations.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('consultations.create');
    }

    public function update(User $user, Consultation $consultation): bool
    {
        return $user->hasPermission('consultations.edit');
    }

    public function delete(User $user, Consultation $consultation): bool
    {
        return $user->hasPermission('consultations.delete');
    }
}
