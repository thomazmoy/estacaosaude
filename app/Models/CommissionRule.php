<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CommissionCalculationType;
use App\Support\Money;
use App\Support\MoneyCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $professional_id
 * @property string|null $procedure_type
 * @property int|null $procedure_id
 * @property int|null $convenio_id
 * @property CommissionCalculationType $calculation_type
 * @property float|null $percentage
 * @property Money|null $fixed_amount_cents
 * @property bool $deduct_payment_fees
 * @property bool $is_active
 * @property string|null $notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Professional $professional
 * @property Convenio|null $convenio
 */
class CommissionRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'professional_id',
        'procedure_type',
        'procedure_id',
        'convenio_id',
        'calculation_type',
        'percentage',
        'fixed_amount_cents',
        'deduct_payment_fees',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'professional_id' => 'integer',
            'procedure_id' => 'integer',
            'convenio_id' => 'integer',
            'calculation_type' => CommissionCalculationType::class,
            'percentage' => 'float',
            'fixed_amount_cents' => MoneyCast::class,
            'deduct_payment_fees' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class);
    }

    public function convenio(): BelongsTo
    {
        return $this->belongsTo(Convenio::class);
    }

    public function getProcedureModel(): ?Model
    {
        if (! $this->procedure_type || ! $this->procedure_id) {
            return null;
        }

        return match ($this->procedure_type) {
            'consultation' => Consultation::find($this->procedure_id),
            'exam' => Exam::find($this->procedure_id),
            'combo' => Combo::find($this->procedure_id),
            'therapy' => Therapy::find($this->procedure_id),
            'dentistry' => Dentistry::find($this->procedure_id),
            default => null,
        };
    }

    public function getProcedureTitleAttribute(): string
    {
        if (! $this->procedure_type) {
            return 'Todos os Procedimentos (Regra Geral)';
        }

        $model = $this->getProcedureModel();

        if (! $model) {
            return ucfirst($this->procedure_type).' (Todos)';
        }

        return (string) ($model->title ?? ucfirst($this->procedure_type));
    }
}
