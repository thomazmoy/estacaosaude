<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SubscriptionBillingCycle;
use App\Enums\SubscriptionStatus;
use App\Models\Concerns\BelongsToClinicUnit;
use App\Support\Money;
use App\Support\MoneyCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $clinic_unit_id
 * @property int $client_id
 * @property int $benefit_card_plan_id
 * @property int|null $benefit_card_lead_id
 * @property string $subscription_number
 * @property SubscriptionBillingCycle $billing_cycle
 * @property SubscriptionStatus $status
 * @property Money $price_cents
 * @property int $due_day
 * @property Carbon $starts_at
 * @property Carbon|null $renews_at
 * @property Carbon|null $expires_at
 * @property Carbon|null $suspended_at
 * @property Carbon|null $cancelled_at
 * @property string|null $cancellation_reason
 * @property string|null $notes
 * @property ClinicUnit $clinicUnit
 * @property Client $client
 * @property BenefitCardPlan $plan
 * @property BenefitCardLead|null $lead
 */
class BenefitCardSubscription extends Model
{
    use BelongsToClinicUnit, HasFactory;

    protected $fillable = [
        'clinic_unit_id',
        'client_id',
        'benefit_card_plan_id',
        'benefit_card_lead_id',
        'subscription_number',
        'billing_cycle',
        'status',
        'price_cents',
        'due_day',
        'starts_at',
        'renews_at',
        'expires_at',
        'suspended_at',
        'cancelled_at',
        'cancellation_reason',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'clinic_unit_id' => 'integer',
            'client_id' => 'integer',
            'benefit_card_plan_id' => 'integer',
            'benefit_card_lead_id' => 'integer',
            'billing_cycle' => SubscriptionBillingCycle::class,
            'status' => SubscriptionStatus::class,
            'price_cents' => MoneyCast::class,
            'due_day' => 'integer',
            'starts_at' => 'date',
            'renews_at' => 'date',
            'expires_at' => 'date',
            'suspended_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(BenefitCardPlan::class, 'benefit_card_plan_id');
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(BenefitCardLead::class, 'benefit_card_lead_id');
    }

    public function receivables(): HasMany
    {
        return $this->hasMany(Receivable::class, 'benefit_card_subscription_id');
    }

    public function isActive(): bool
    {
        return $this->status === SubscriptionStatus::Active;
    }

    public function isOverdue(): bool
    {
        return $this->status === SubscriptionStatus::Overdue;
    }

    public function isSuspended(): bool
    {
        return $this->status === SubscriptionStatus::Suspended;
    }

    public function isCancelled(): bool
    {
        return $this->status === SubscriptionStatus::Cancelled;
    }
}
