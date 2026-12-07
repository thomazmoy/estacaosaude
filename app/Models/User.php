<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasRolesAndPermissions;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property int|null $role_id
 * @property Role|null $role
 * @property bool $is_superadmin
 * @property int|null $clinic_unit_id
 * @property ClinicUnit|null $clinicUnit
 * @property string $name
 * @property string $email
 */
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRolesAndPermissions, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'is_superadmin',
        'clinic_unit_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role_id' => 'integer',
            'is_superadmin' => 'boolean',
            'clinic_unit_id' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if ($user->role_id === null) {
                // Se for superadmin, vincula ao perfil de Administrador Geral
                if ($user->is_superadmin) {
                    $user->role_id = Role::where('slug', 'admin')->value('id');
                }
            }
        });
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->role_id !== null || $this->roles()->exists();
    }

    /**
     * Unidade única à qual o usuário pertence (nula para o Superadministrador).
     *
     * @return BelongsTo<ClinicUnit, $this>
     */
    public function clinicUnit(): BelongsTo
    {
        return $this->belongsTo(ClinicUnit::class, 'clinic_unit_id');
    }

    /**
     * O Superadministrador acessa todas as unidades; os demais, apenas a sua.
     */
    public function canAccessClinicUnit(?int $clinicUnitId): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $clinicUnitId !== null && $this->clinic_unit_id === $clinicUnitId;
    }

    /**
     * Usuários comuns sem unidade definida não acessam dados financeiros.
     */
    public function canAccessFinance(): bool
    {
        return $this->isSuperAdmin() || $this->clinic_unit_id !== null;
    }

    public function isAdmin(): bool
    {
        return $this->isSuperAdmin() || $this->hasRole('admin');
    }

    public function isEditor(): bool
    {
        return $this->hasRole('editor');
    }
}
