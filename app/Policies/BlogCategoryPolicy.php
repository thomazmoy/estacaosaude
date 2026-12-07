<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\BlogCategory;
use App\Models\User;

class BlogCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('blog.view') || $user->hasPermission('blog.manage') || $user->isSuperAdmin();
    }

    public function view(User $user, BlogCategory $category): bool
    {
        return $user->hasPermission('blog.view') || $user->hasPermission('blog.manage') || $user->isSuperAdmin();
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('blog.create') || $user->hasPermission('blog.manage') || $user->isSuperAdmin();
    }

    public function update(User $user, BlogCategory $category): bool
    {
        return $user->hasPermission('blog.edit') || $user->hasPermission('blog.manage') || $user->isSuperAdmin();
    }

    public function delete(User $user, BlogCategory $category): bool
    {
        return $user->hasPermission('blog.delete') || $user->hasPermission('blog.manage') || $user->isSuperAdmin();
    }
}
