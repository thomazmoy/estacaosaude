<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PaymentMethodType;
use Database\Factories\PaymentMethodFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property PaymentMethodType $type
 * @property float $fee_percentage
 * @property int $compensation_days
 * @property int $order
 * @property bool $is_active
 * @property string|null $notes
 */
class PaymentMethod extends Model
{
    /** @use HasFactory<PaymentMethodFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'fee_percentage',
        'compensation_days',
        'order',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'type' => PaymentMethodType::class,
            'fee_percentage' => 'float',
            'compensation_days' => 'integer',
            'order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
