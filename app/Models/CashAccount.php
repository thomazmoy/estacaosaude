<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CashAccountType;
use App\Models\Concerns\BelongsToClinicUnit;
use App\Support\Money;
use App\Support\MoneyCast;
use Database\Factories\CashAccountFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $clinic_unit_id
 * @property string $name
 * @property CashAccountType $type
 * @property Money|null $initial_balance_cents
 * @property Money|null $current_balance_cents
 * @property string|null $bank_name
 * @property string|null $agency
 * @property string|null $account_number
 * @property bool $is_active
 * @property string|null $notes
 * @property ClinicUnit $clinicUnit
 */
class CashAccount extends Model
{
    /** @use HasFactory<CashAccountFactory> */
    use BelongsToClinicUnit, HasFactory;

    protected $fillable = [
        'clinic_unit_id',
        'name',
        'type',
        'initial_balance_cents',
        'current_balance_cents',
        'bank_name',
        'agency',
        'account_number',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'clinic_unit_id' => 'integer',
            'type' => CashAccountType::class,
            'initial_balance_cents' => MoneyCast::class,
            'current_balance_cents' => MoneyCast::class,
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
