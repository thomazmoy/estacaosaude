<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\FinancialAuditLog;
use App\Models\User;

class FinancialAuditLogPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccessFinance()
            && ($user->isSuperAdmin() || $user->hasPermission('finance.view') || $user->hasPermission('finance_reports.view'));
    }

    public function view(User $user, FinancialAuditLog $auditLog): bool
    {
        if (! $user->isSuperAdmin() && $user->clinic_unit_id !== $auditLog->clinic_unit_id) {
            return false;
        }

        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, FinancialAuditLog $auditLog): bool
    {
        return false;
    }

    public function delete(User $user, FinancialAuditLog $auditLog): bool
    {
        return false;
    }
}
