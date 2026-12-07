<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Role;
use App\Models\User;

class RolePolicy
{
    /**
     * Apenas o Superadministrador pode visualizar a listagem de perfis.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('roles.manage') || $user->isSuperAdmin();
    }

    /**
     * Apenas o Superadministrador pode visualizar detalhes de um perfil.
     */
    public function view(User $user, Role $role): bool
    {
        return $user->hasPermission('roles.manage') || $user->isSuperAdmin();
    }

    /**
     * Apenas o Superadministrador pode criar novos perfis de acesso.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('roles.manage') || $user->isSuperAdmin();
    }

    /**
     * Apenas o Superadministrador pode editar perfis.
     */
    public function update(User $user, Role $role): bool
    {
        return $user->hasPermission('roles.manage') || $user->isSuperAdmin();
    }

    /**
     * Apenas o Superadministrador pode excluir perfis (e perfis de sistema são protegidos).
     */
    public function delete(User $user, Role $role): bool
    {
        return ($user->hasPermission('roles.manage') || $user->isSuperAdmin()) && ! $role->is_system;
    }

    public function restore(User $user, Role $role): bool
    {
        return $user->hasPermission('roles.manage') || $user->isSuperAdmin();
    }

    public function forceDelete(User $user, Role $role): bool
    {
        return ($user->hasPermission('roles.manage') || $user->isSuperAdmin()) && ! $role->is_system;
    }
}
