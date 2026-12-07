<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CashRegisterSession;
use App\Models\User;

class CashRegisterSessionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_superadmin || $user->hasPermission('cash_register.view');
    }

    public function view(User $user, CashRegisterSession $session): bool
    {
        if (! $this->canAccessUnit($user, $session)) {
            return false;
        }

        return $user->is_superadmin || $user->hasPermission('cash_register.view');
    }

    public function create(User $user): bool
    {
        return $user->is_superadmin || $user->hasPermission('cash_register.operate');
    }

    public function update(User $user, CashRegisterSession $session): bool
    {
        return false;
    }

    public function delete(User $user, CashRegisterSession $session): bool
    {
        return false;
    }

    public function close(User $user, CashRegisterSession $session): bool
    {
        if (! $this->canAccessUnit($user, $session)) {
            return false;
        }

        if (! $session->isOpen()) {
            return false;
        }

        return $user->is_superadmin
            || $user->hasPermission('cash_register.close')
            || $user->hasPermission('cash_register.operate');
    }

    public function reopen(User $user, CashRegisterSession $session): bool
    {
        if (! $this->canAccessUnit($user, $session)) {
            return false;
        }

        if (! $session->isClosed()) {
            return false;
        }

        return $user->is_superadmin || $user->hasPermission('cash_register.reopen');
    }

    public function movement(User $user, CashRegisterSession $session): bool
    {
        if (! $this->canAccessUnit($user, $session)) {
            return false;
        }

        if (! $session->isOpen()) {
            return false;
        }

        return $user->is_superadmin || $user->hasPermission('cash_register.operate');
    }

    private function canAccessUnit(User $user, CashRegisterSession $session): bool
    {
        if ($user->is_superadmin) {
            return true;
        }

        return $user->clinic_unit_id === $session->clinic_unit_id;
    }
}
