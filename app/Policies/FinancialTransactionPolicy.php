<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\FinancialTransaction;
use App\Models\User;

class FinancialTransactionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('finance.view') || $user->hasPermission('finance_reports.view');
    }

    public function view(User $user, FinancialTransaction $transaction): bool
    {
        return ($user->hasPermission('finance.view') || $user->hasPermission('finance_reports.view'))
            && $user->canAccessClinicUnit($transaction->clinic_unit_id);
    }
}
