<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\InsuranceBatchStatus;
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
 * @property int $convenio_id
 * @property string $batch_number
 * @property string $competence
 * @property InsuranceBatchStatus $status
 * @property Carbon|null $submission_date
 * @property Carbon|null $payment_date
 * @property int|null $cash_account_id
 * @property int|null $payment_method_id
 * @property int $total_items
 * @property Money $total_expected_cents
 * @property Money $total_glosa_cents
 * @property Money $total_paid_cents
 * @property string|null $notes
 * @property int|null $created_by_user_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property ClinicUnit $clinicUnit
 * @property Convenio $convenio
 * @property CashAccount|null $cashAccount
 * @property PaymentMethod|null $paymentMethod
 * @property User|null $createdByUser
 * @property Collection<int, InsuranceBatchItem> $items
 * @property Collection<int, Receivable> $receivables
 */
class InsuranceBatch extends Model
{
    use BelongsToClinicUnit, HasFactory;

    protected $fillable = [
        'clinic_unit_id',
        'convenio_id',
        'batch_number',
        'competence',
        'status',
        'submission_date',
        'payment_date',
        'cash_account_id',
        'payment_method_id',
        'total_items',
        'total_expected_cents',
        'total_glosa_cents',
        'total_paid_cents',
        'notes',
        'created_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'clinic_unit_id' => 'integer',
            'convenio_id' => 'integer',
            'cash_account_id' => 'integer',
            'payment_method_id' => 'integer',
            'created_by_user_id' => 'integer',
            'total_items' => 'integer',
            'status' => InsuranceBatchStatus::class,
            'submission_date' => 'date',
            'payment_date' => 'date',
            'total_expected_cents' => MoneyCast::class,
            'total_glosa_cents' => MoneyCast::class,
            'total_paid_cents' => MoneyCast::class,
        ];
    }

    public function clinicUnit(): BelongsTo
    {
        return $this->belongsTo(ClinicUnit::class);
    }

    public function convenio(): BelongsTo
    {
        return $this->belongsTo(Convenio::class);
    }

    public function cashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(InsuranceBatchItem::class, 'insurance_batch_id');
    }

    public function receivables(): HasMany
    {
        return $this->hasMany(Receivable::class, 'insurance_batch_id');
    }

    public function isDraft(): bool
    {
        return $this->status === InsuranceBatchStatus::Draft;
    }

    public function isSubmitted(): bool
    {
        return $this->status === InsuranceBatchStatus::Submitted;
    }

    public function isClosed(): bool
    {
        return $this->status->isClosed();
    }
}
