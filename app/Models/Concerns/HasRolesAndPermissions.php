<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Role;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasRolesAndPermissions
{
    /**
     * Perfil de Acesso Único do Usuário (RBAC).
     *
     * @return BelongsTo<Role, $this>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Relação secundária mantida para integridade de compatibilidade.
     *
     * @return BelongsToMany<Role, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')->withTimestamps();
    }

    public function isSuperAdmin(): bool
    {
        return (bool) $this->is_superadmin;
    }

    /**
     * Verifica se o usuário tem o papel informado.
     *
     * @param  string|array<int, string>  $roles
     */
    public function hasRole(string|array $roles): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        $roles = (array) $roles;

        // Verifica o perfil de acesso direto
        if ($this->relationLoaded('role')) {
            if ($this->role && in_array($this->role->slug, $roles, true)) {
                return true;
            }
        } elseif ($this->role_id) {
            $currentRole = $this->role;
            if ($currentRole && in_array($currentRole->slug, $roles, true)) {
                return true;
            }
        }

        // Fallback para relação pivot caso exista
        if ($this->relationLoaded('roles')) {
            if ($this->roles->contains(fn (Role $r) => in_array($r->slug, $roles, true))) {
                return true;
            }
        } elseif ($this->roles()->whereIn('slug', $roles)->exists()) {
            return true;
        }

        return false;
    }

    /**
     * Verifica se o usuário possui a permissão informada exclusivamente com base no seu perfil ativo.
     */
    public function hasPermission(string $permissionSlug): bool
    {
        // 1. Superadministrador tem passe livre absoluto
        if ($this->isSuperAdmin()) {
            return true;
        }

        // 2. Permissão de gerenciar perfis é EXCLUSIVA do Superadministrador
        if ($permissionSlug === 'roles.manage') {
            return false;
        }

        // 3. Monta lista de permissões equivalentes para compatibilidade retroativa
        $slugsToCheck = [$permissionSlug];

        if (str_contains($permissionSlug, '.')) {
            [$prefix, $action] = explode('.', $permissionSlug, 2);
            if ($action !== 'manage') {
                $slugsToCheck[] = "{$prefix}.manage";
            }
        }

        // 4. Checa estritamente no perfil de acesso ativo (role_id)
        if ($this->relationLoaded('role')) {
            if ($this->role) {
                return $this->role->hasPermission($slugsToCheck);
            }
        } elseif ($this->role_id) {
            $assignedRole = $this->role;
            if ($assignedRole) {
                return $assignedRole->hasPermission($slugsToCheck);
            }
        }

        // 5. Checa na relação secundária de perfis caso role_id não esteja setado
        if ($this->relationLoaded('roles')) {
            foreach ($this->roles as $role) {
                if ($role->hasPermission($slugsToCheck)) {
                    return true;
                }
            }
        } else {
            $hasPivotPermission = $this->roles()
                ->whereHas('permissions', fn ($q) => $q->whereIn('slug', $slugsToCheck))
                ->exists();

            if ($hasPivotPermission) {
                return true;
            }
        }

        // Se o usuário não tiver permissão ativa no seu perfil, o acesso é negado
        return false;
    }
}
