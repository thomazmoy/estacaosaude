<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PayableStatus;
use App\Enums\RecurrenceFrequency;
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
 * @property int|null $supplier_id
 * @property int $financial_category_id
 * @property int|null $cost_center_id
 * @property string $title_number
 * @property string|null $document_number
 * @property string $description
 * @property Carbon $due_date
 * @property Carbon|null $competence_date
 * @property Money $original_amount_cents
 * @property Money $discount_cents
 * @property Money $interest_cents
 * @property Money $fine_cents
 * @property Money $final_amount_cents
 * @property Money $paid_amount_cents
 * @property Money $balance_cents
 * @property PayableStatus $status
 * @property int $installment_number
 * @property int $total_installments
 * @property int|null $parent_id
 * @property bool $is_recurrent
 * @property RecurrenceFrequency|null $recurrence_frequency
 * @property Carbon|null $recurrence_limit_date
 * @property Carbon|null $last_generated_at
 * @property string|null $attachment_path
 * @property string|null $notes
 * @property Carbon|null $paid_at
 * @property int|null $created_by_user_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read ClinicUnit $clinicUnit
 * @property-read Supplier|null $supplier
 * @property-read FinancialCategory $financialCategory
 * @property-read CostCenter|null $costCenter
 * @property-read User|null $createdByUser
 */
class Payable extends Model
{
    use BelongsToClinicUnit;
    use HasFactory;

    protected $fillable = [
        'clinic_unit_id',
        'supplier_id',
        'financial_category_id',
        'cost_center_id',
        'title_number',
        'document_number',
        'description',
        'due_date',
        'competence_date',
        'original_amount_cents',
        'discount_cents',
        'interest_cents',
        'fine_cents',
        'final_amount_cents',
        'paid_amount_cents',
        'balance_cents',
        'status',
        'installment_number',
        'total_installments',
        'parent_id',
        'is_recurrent',
        'recurrence_frequency',
        'recurrence_limit_date',
        'last_generated_at',
        'attachment_path',
        'notes',
        'paid_at',
        'created_by_user_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'original_amount_cents' => MoneyCast::class,
            'discount_cents' => MoneyCast::class,
            'interest_cents' => MoneyCast::class,
            'fine_cents' => MoneyCast::class,
            'final_amount_cents' => MoneyCast::class,
            'paid_amount_cents' => MoneyCast::class,
            'balance_cents' => MoneyCast::class,
            'status' => PayableStatus::class,
            'recurrence_frequency' => RecurrenceFrequency::class,
            'due_date' => 'date',
            'competence_date' => 'date',
            'recurrence_limit_date' => 'date',
            'last_generated_at' => 'date',
            'paid_at' => 'datetime',
            'is_recurrent' => 'boolean',
            'installment_number' => 'integer',
            'total_installments' => 'integer',
        ];
    }

    public function clinicUnit(): BelongsTo
    {
        return $this->belongsTo(ClinicUnit::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function financialCategory(): BelongsTo
    {
        return $this->belongsTo(FinancialCategory::class);
    }

    public function costCenter(): BelongsTo
    {
        return $this->belongsTo(CostCenter::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function installments(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('installment_number');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(PayablePayment::class)->orderBy('payment_date', 'desc');
    }

    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function isFullyPaid(): bool
    {
        return $this->status === PayableStatus::Paid;
    }

    public function isOverdue(): bool
    {
        return $this->due_date->isPast() && $this->status->isOpen();
    }
}
