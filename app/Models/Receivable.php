<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ReceivableStatus;
use App\Models\Concerns\BelongsToClinicUnit;
use App\Support\Money;
use App\Support\MoneyCast;
use Carbon\Carbon;
use Database\Factories\ReceivableFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $clinic_unit_id
 * @property int|null $client_id
 * @property int|null $appointment_id
 * @property int|null $financial_category_id
 * @property int|null $convenio_id
 * @property int|null $insurance_batch_id
 * @property int|null $cost_center_id
 * @property string|null $title_number
 * @property string $description
 * @property int $installment_number
 * @property int $total_installments
 * @property Carbon $due_date
 * @property Money $original_amount_cents
 * @property Money $discount_cents
 * @property string|null $discount_reason
 * @property Money $interest_cents
 * @property Money $fine_cents
 * @property Money $final_amount_cents
 * @property Money $paid_amount_cents
 * @property Money $balance_cents
 * @property ReceivableStatus $status
 * @property Carbon|null $paid_at
 * @property Carbon|null $last_reminder_sent_at
 * @property Carbon|null $cancelled_at
 * @property string|null $cancellation_reason
 * @property string|null $notes
 * @property int|null $created_by_user_id
 * @property ClinicUnit $clinicUnit
 * @property Client|null $client
 * @property Appointment|null $appointment
 * @property FinancialCategory|null $financialCategory
 * @property Convenio|null $convenio
 * @property InsuranceBatch|null $insuranceBatch
 * @property CostCenter|null $costCenter
 * @property Collection<int, Payment> $payments
 * @property User|null $createdByUser
 */
class Receivable extends Model
{
    /** @use HasFactory<ReceivableFactory> */
    use BelongsToClinicUnit, HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'installment_number' => 1,
        'total_installments' => 1,
        'discount_cents' => 0,
        'interest_cents' => 0,
        'fine_cents' => 0,
        'paid_amount_cents' => 0,
        'balance_cents' => 0,
        'status' => 'open',
    ];

    protected $fillable = [
        'clinic_unit_id',
        'client_id',
        'appointment_id',
        'financial_category_id',
        'convenio_id',
        'benefit_card_subscription_id',
        'insurance_batch_id',
        'cost_center_id',
        'title_number',
        'description',
        'installment_number',
        'total_installments',
        'due_date',
        'original_amount_cents',
        'discount_cents',
        'discount_reason',
        'interest_cents',
        'fine_cents',
        'final_amount_cents',
        'paid_amount_cents',
        'balance_cents',
        'status',
        'paid_at',
        'last_reminder_sent_at',
        'cancelled_at',
        'cancellation_reason',
        'notes',
        'created_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'clinic_unit_id' => 'integer',
            'client_id' => 'integer',
            'appointment_id' => 'integer',
            'financial_category_id' => 'integer',
            'convenio_id' => 'integer',
            'benefit_card_subscription_id' => 'integer',
            'insurance_batch_id' => 'integer',
            'cost_center_id' => 'integer',
            'installment_number' => 'integer',
            'total_installments' => 'integer',
            'due_date' => 'date',
            'original_amount_cents' => MoneyCast::class,
            'discount_cents' => MoneyCast::class,
            'interest_cents' => MoneyCast::class,
            'fine_cents' => MoneyCast::class,
            'final_amount_cents' => MoneyCast::class,
            'paid_amount_cents' => MoneyCast::class,
            'balance_cents' => MoneyCast::class,
            'status' => ReceivableStatus::class,
            'paid_at' => 'datetime',
            'last_reminder_sent_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'created_by_user_id' => 'integer',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function financialCategory(): BelongsTo
    {
        return $this->belongsTo(FinancialCategory::class);
    }

    public function convenio(): BelongsTo
    {
        return $this->belongsTo(Convenio::class);
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(BenefitCardSubscription::class, 'benefit_card_subscription_id');
    }

    public function insuranceBatch(): BelongsTo
    {
        return $this->belongsTo(InsuranceBatch::class);
    }

    public function costCenter(): BelongsTo
    {
        return $this->belongsTo(CostCenter::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function isPaid(): bool
    {
        return $this->status === ReceivableStatus::Paid;
    }

    public function canBePaid(): bool
    {
        return in_array($this->status, [ReceivableStatus::Open, ReceivableStatus::Partial, ReceivableStatus::Overdue], true)
            && $this->balance_cents->isPositive();
    }

    public function canBeDiscounted(): bool
    {
        return in_array($this->status, [ReceivableStatus::Open, ReceivableStatus::Partial], true)
            && $this->paid_amount_cents->isZero();
    }

    public function scopeOutstanding(Builder $query): Builder
    {
        return $query->whereIn('status', [
            ReceivableStatus::Open,
            ReceivableStatus::Partial,
            ReceivableStatus::Overdue,
        ]);
    }
}
