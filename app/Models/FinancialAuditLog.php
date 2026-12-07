<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToClinicUnit;
use Carbon\Carbon;
use DomainException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property int $id
 * @property int|null $clinic_unit_id
 * @property int|null $user_id
 * @property string $event
 * @property string|null $auditable_type
 * @property int|null $auditable_id
 * @property string $description
 * @property array<string, mixed>|null $before_state
 * @property array<string, mixed>|null $after_state
 * @property string|null $ip_hash
 * @property Carbon|null $created_at
 * @property ClinicUnit|null $clinicUnit
 * @property User|null $user
 * @property Model|null $auditable
 */
class FinancialAuditLog extends Model
{
    use BelongsToClinicUnit;

    public $timestamps = false;

    protected $fillable = [
        'clinic_unit_id',
        'user_id',
        'event',
        'auditable_type',
        'auditable_id',
        'description',
        'before_state',
        'after_state',
        'ip_hash',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'clinic_unit_id' => 'integer',
            'user_id' => 'integer',
            'auditable_id' => 'integer',
            'before_state' => 'array',
            'after_state' => 'array',
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $log): void {
            if ($log->created_at === null) {
                $log->created_at = now();
            }
        });

        static::updating(function (): void {
            throw new DomainException('Registros de auditoria financeira são imutáveis e não podem ser alterados.');
        });

        static::deleting(function (): void {
            throw new DomainException('Registros de auditoria financeira são imutáveis e não podem ser excluídos.');
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }
}
