<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToClinicUnit;
use Database\Factories\CostCenterFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int|null $clinic_unit_id
 * @property string $name
 * @property string|null $code
 * @property bool $is_active
 * @property string|null $description
 * @property ClinicUnit|null $clinicUnit
 */
class CostCenter extends Model
{
    /** @use HasFactory<CostCenterFactory> */
    use BelongsToClinicUnit, HasFactory;

    protected $fillable = [
        'clinic_unit_id',
        'name',
        'code',
        'is_active',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'clinic_unit_id' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
