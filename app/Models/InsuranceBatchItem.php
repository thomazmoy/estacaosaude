<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\GlosaStatus;
use App\Support\Money;
use App\Support\MoneyCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $insurance_batch_id
 * @property int $receivable_id
 * @property int|null $appointment_id
 * @property string|null $guide_number
 * @property string|null $authorization_code
 * @property string $patient_name
 * @property string $procedure_name
 * @property Money $expected_amount_cents
 * @property Money $glosa_amount_cents
 * @property Money $paid_amount_cents
 * @property GlosaStatus|null $glosa_status
 * @property string|null $glosa_reason
 * @property string|null $appeal_notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property InsuranceBatch $batch
 * @property Receivable $receivable
 * @property Appointment|null $appointment
 */
class InsuranceBatchItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'insurance_batch_id',
        'receivable_id',
        'appointment_id',
        'guide_number',
        'authorization_code',
        'patient_name',
        'procedure_name',
        'expected_amount_cents',
        'glosa_amount_cents',
        'paid_amount_cents',
        'glosa_status',
        'glosa_reason',
        'appeal_notes',
    ];

    protected function casts(): array
    {
        return [
            'insurance_batch_id' => 'integer',
            'receivable_id' => 'integer',
            'appointment_id' => 'integer',
            'expected_amount_cents' => MoneyCast::class,
            'glosa_amount_cents' => MoneyCast::class,
            'paid_amount_cents' => MoneyCast::class,
            'glosa_status' => GlosaStatus::class,
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(InsuranceBatch::class, 'insurance_batch_id');
    }

    public function insuranceBatch(): BelongsTo
    {
        return $this->batch();
    }

    public function receivable(): BelongsTo
    {
        return $this->belongsTo(Receivable::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
