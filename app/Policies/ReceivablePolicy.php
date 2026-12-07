<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Receivable;
use App\Models\User;

class ReceivablePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccessFinance()
            && ($user->isSuperAdmin() || $user->hasPermission('finance.view') || $user->hasPermission('receivables.view'));
    }

    public function view(User $user, Receivable $receivable): bool
    {
        return ($user->isSuperAdmin() || $user->hasPermission('finance.view') || $user->hasPermission('receivables.view'))
            && $user->canAccessClinicUnit($receivable->clinic_unit_id);
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('receivables.receive') && $user->canAccessFinance();
    }

    public function update(User $user, Receivable $receivable): bool
    {
        return $user->hasPermission('receivables.receive')
            && $user->canAccessClinicUnit($receivable->clinic_unit_id);
    }

    public function delete(User $user, Receivable $receivable): bool
    {
        return $user->hasPermission('receivables.cancel')
            && $user->canAccessClinicUnit($receivable->clinic_unit_id);
    }

    public function receive(User $user, Receivable $receivable): bool
    {
        return $user->hasPermission('receivables.receive')
            && $user->canAccessClinicUnit($receivable->clinic_unit_id)
            && $receivable->canBePaid();
    }

    public function discount(User $user, Receivable $receivable): bool
    {
        return $user->hasPermission('receivables.discount')
            && $user->canAccessClinicUnit($receivable->clinic_unit_id)
            && $receivable->canBeDiscounted();
    }

    public function refund(User $user, Receivable $receivable): bool
    {
        return $user->hasPermission('receivables.refund')
            && $user->canAccessClinicUnit($receivable->clinic_unit_id);
    }
}
