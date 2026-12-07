<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CommissionSettlementStatus;
use App\Models\Concerns\BelongsToClinicUnit;
use App\Support\Money;
use App\Support\MoneyCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $clinic_unit_id
 * @property int $professional_id
 * @property string $settlement_number
 * @property Carbon $start_date
 * @property Carbon $end_date
 * @property CommissionSettlementStatus $status
 * @property int $total_appointments
 * @property Money $total_billed_cents
 * @property Money $total_commission_cents
 * @property int|null $payable_id
 * @property int|null $approved_by_user_id
 * @property Carbon|null $approved_at
 * @property string|null $notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property ClinicUnit $clinicUnit
 * @property Professional $professional
 * @property Payable|null $payable
 * @property User|null $approvedByUser
 * @property Collection<int, CommissionEntry> $entries
 */
class CommissionSettlement extends Model
{
    use BelongsToClinicUnit, HasFactory;

    protected $fillable = [
        'clinic_unit_id',
        'professional_id',
        'settlement_number',
        'start_date',
        'end_date',
        'status',
        'total_appointments',
        'total_billed_cents',
        'total_commission_cents',
        'payable_id',
        'approved_by_user_id',
        'approved_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'clinic_unit_id' => 'integer',
            'professional_id' => 'integer',
            'payable_id' => 'integer',
            'approved_by_user_id' => 'integer',
            'total_appointments' => 'integer',
            'status' => CommissionSettlementStatus::class,
            'start_date' => 'date',
            'end_date' => 'date',
            'total_billed_cents' => MoneyCast::class,
            'total_commission_cents' => MoneyCast::class,
            'approved_at' => 'datetime',
        ];
    }

    public function clinicUnit(): BelongsTo
    {
        return $this->belongsTo(ClinicUnit::class);
    }

    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class);
    }

    public function payable(): BelongsTo
    {
        return $this->belongsTo(Payable::class);
    }

    public function approvedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    public function entries(): HasMany
    {
        return $this->hasMany(CommissionEntry::class, 'commission_settlement_id');
    }

    public function isDraft(): bool
    {
        return $this->status === CommissionSettlementStatus::Draft;
    }

    public function isApproved(): bool
    {
        return $this->status === CommissionSettlementStatus::Approved;
    }

    public function isPaid(): bool
    {
        return $this->status === CommissionSettlementStatus::Paid;
    }

    public function isCancelled(): bool
    {
        return $this->status === CommissionSettlementStatus::Cancelled;
    }

    public function isClosed(): bool
    {
        return $this->status->isClosed();
    }
}
