<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToClinicUnit;
use Database\Factories\SupplierFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int|null $clinic_unit_id
 * @property string $name
 * @property string|null $trade_name
 * @property string|null $document
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $address
 * @property string|null $contact_person
 * @property bool $is_active
 * @property string|null $notes
 * @property ClinicUnit|null $clinicUnit
 */
class Supplier extends Model
{
    /** @use HasFactory<SupplierFactory> */
    use BelongsToClinicUnit, HasFactory;

    protected $fillable = [
        'clinic_unit_id',
        'name',
        'trade_name',
        'document',
        'email',
        'phone',
        'address',
        'contact_person',
        'is_active',
        'notes',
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
