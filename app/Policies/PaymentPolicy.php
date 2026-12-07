<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('receivables.view');
    }

    public function view(User $user, Payment $payment): bool
    {
        return $user->hasPermission('receivables.view')
            && $user->canAccessClinicUnit($payment->clinic_unit_id);
    }

    public function refund(User $user, Payment $payment): bool
    {
        return $user->hasPermission('receivables.refund')
            && $user->canAccessClinicUnit($payment->clinic_unit_id)
            && $payment->isPaid();
    }
}
