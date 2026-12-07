<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\ClinicUnit;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Restringe o model à unidade do usuário autenticado.
 *
 * Apenas o Superadministrador enxerga todas as unidades. Usuários sem unidade
 * definida não enxergam nenhum registro. Sem usuário autenticado (console,
 * seeders, filas) o escopo não é aplicado.
 *
 * @property int|null $clinic_unit_id
 */
trait BelongsToClinicUnit
{
    public static function bootBelongsToClinicUnit(): void
    {
        static::addGlobalScope('clinic_unit', function (Builder $query): void {
            $user = auth()->user();

            if (! $user instanceof User || $user->isSuperAdmin()) {
                return;
            }

            if ($user->clinic_unit_id === null) {
                $query->whereRaw('1 = 0');

                return;
            }

            $query->where($query->getModel()->qualifyColumn('clinic_unit_id'), $user->clinic_unit_id);
        });

        static::creating(function (Model $model): void {
            $user = auth()->user();

            if ($user instanceof User && ! $user->isSuperAdmin() && $user->clinic_unit_id !== null) {
                $model->setAttribute('clinic_unit_id', $user->clinic_unit_id);
            }
        });
    }

    /**
     * @return BelongsTo<ClinicUnit, $this>
     */
    public function clinicUnit(): BelongsTo
    {
        return $this->belongsTo(ClinicUnit::class, 'clinic_unit_id');
    }
}
