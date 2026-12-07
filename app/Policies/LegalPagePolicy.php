<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\LegalPage;
use App\Models\User;

class LegalPagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('legal_pages.view') || $user->hasPermission('pages.manage') || $user->hasPermission('settings.manage') || $user->isSuperAdmin();
    }

    public function view(User $user, LegalPage $legalPage): bool
    {
        return $user->hasPermission('legal_pages.view') || $user->hasPermission('pages.manage') || $user->hasPermission('settings.manage') || $user->isSuperAdmin();
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('legal_pages.create') || $user->hasPermission('pages.manage') || $user->hasPermission('settings.manage') || $user->isSuperAdmin();
    }

    public function update(User $user, LegalPage $legalPage): bool
    {
        return $user->hasPermission('legal_pages.edit') || $user->hasPermission('pages.manage') || $user->hasPermission('settings.manage') || $user->isSuperAdmin();
    }

    public function delete(User $user, LegalPage $legalPage): bool
    {
        return $user->hasPermission('legal_pages.delete') || $user->hasPermission('pages.manage') || $user->hasPermission('settings.manage') || $user->isSuperAdmin();
    }
}
