<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CommissionCalculationType;
use App\Enums\CommissionEntryStatus;
use App\Models\Concerns\BelongsToClinicUnit;
use App\Support\Money;
use App\Support\MoneyCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $clinic_unit_id
 * @property int $professional_id
 * @property int|null $appointment_id
 * @property int $payment_id
 * @property int|null $commission_settlement_id
 * @property CommissionEntryStatus $status
 * @property CommissionCalculationType $calculation_type
 * @property Money $base_amount_cents
 * @property float|null $commission_rate
 * @property Money $commission_amount_cents
 * @property Carbon|null $paid_at
 * @property Carbon|null $cancelled_at
 * @property string|null $cancellation_reason
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property ClinicUnit $clinicUnit
 * @property Professional $professional
 * @property Appointment|null $appointment
 * @property Payment $payment
 * @property CommissionSettlement|null $settlement
 */
class CommissionEntry extends Model
{
    use BelongsToClinicUnit, HasFactory;

    protected $fillable = [
        'clinic_unit_id',
        'professional_id',
        'appointment_id',
        'payment_id',
        'commission_settlement_id',
        'status',
        'calculation_type',
        'base_amount_cents',
        'commission_rate',
        'commission_amount_cents',
        'paid_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'clinic_unit_id' => 'integer',
            'professional_id' => 'integer',
            'appointment_id' => 'integer',
            'payment_id' => 'integer',
            'commission_settlement_id' => 'integer',
            'status' => CommissionEntryStatus::class,
            'calculation_type' => CommissionCalculationType::class,
            'base_amount_cents' => MoneyCast::class,
            'commission_rate' => 'float',
            'commission_amount_cents' => MoneyCast::class,
            'paid_at' => 'datetime',
            'cancelled_at' => 'datetime',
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

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function settlement(): BelongsTo
    {
        return $this->belongsTo(CommissionSettlement::class, 'commission_settlement_id');
    }

    public function isPending(): bool
    {
        return $this->status === CommissionEntryStatus::Pending;
    }

    public function isApproved(): bool
    {
        return $this->status === CommissionEntryStatus::Approved;
    }

    public function isPaid(): bool
    {
        return $this->status === CommissionEntryStatus::Paid;
    }

    public function isCancelled(): bool
    {
        return $this->status === CommissionEntryStatus::Cancelled;
    }
}
