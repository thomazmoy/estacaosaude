<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\FinancialCategory;
use App\Models\User;

class FinancialCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('finance.view');
    }

    public function view(User $user, FinancialCategory $category): bool
    {
        return $user->hasPermission('finance.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('finance.create') && $user->canAccessFinance();
    }

    public function update(User $user, FinancialCategory $category): bool
    {
        return $user->hasPermission('finance.edit');
    }

    public function delete(User $user, FinancialCategory $category): bool
    {
        return $user->hasPermission('finance.delete');
    }
}
