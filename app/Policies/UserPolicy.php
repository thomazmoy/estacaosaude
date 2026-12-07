<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('users.view');
    }

    public function view(User $user, User $model): bool
    {
        return $user->hasPermission('users.view')
            || $user->id === $model->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('users.create');
    }

    public function update(User $user, User $model): bool
    {
        // Administrador comum NUNCA pode editar o Superadministrador
        if ($model->isSuperAdmin() && ! $user->isSuperAdmin()) {
            return false;
        }

        return $user->hasPermission('users.edit') || $user->id === $model->id;
    }

    public function delete(User $user, User $model): bool
    {
        // 1. Não pode deletar a si próprio
        if ($user->id === $model->id) {
            return false;
        }

        // 2. O Superadministrador NUNCA pode ser excluído
        if ($model->isSuperAdmin()) {
            return false;
        }

        return $user->hasPermission('users.delete');
    }

    public function restore(User $user, User $model): bool
    {
        return $user->hasPermission('users.edit');
    }

    public function forceDelete(User $user, User $model): bool
    {
        if ($user->id === $model->id || $model->isSuperAdmin()) {
            return false;
        }

        return $user->hasPermission('users.delete');
    }
}
