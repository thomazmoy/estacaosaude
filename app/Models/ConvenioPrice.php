<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Money;
use App\Support\MoneyCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $convenio_id
 * @property string $procedure_type
 * @property int $procedure_id
 * @property string|null $code
 * @property Money $price_cents
 * @property Money $copay_cents
 * @property Carbon|null $valid_from
 * @property Carbon|null $valid_until
 * @property bool $is_active
 * @property string|null $notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Convenio $convenio
 */
class ConvenioPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'convenio_id',
        'procedure_type',
        'procedure_id',
        'code',
        'price_cents',
        'copay_cents',
        'valid_from',
        'valid_until',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'convenio_id' => 'integer',
            'procedure_id' => 'integer',
            'price_cents' => MoneyCast::class,
            'copay_cents' => MoneyCast::class,
            'valid_from' => 'date',
            'valid_until' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function convenio(): BelongsTo
    {
        return $this->belongsTo(Convenio::class);
    }

    public function getProcedureModel(): ?Model
    {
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
        $model = $this->getProcedureModel();

        if (! $model) {
            return "{$this->procedure_type} #{$this->procedure_id}";
        }

        return (string) ($model->title ?? "{$this->procedure_type} #{$this->procedure_id}");
    }

    public function isValidAt(?Carbon $date = null): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $target = $date ? $date->toDateString() : today()->toDateString();

        if ($this->valid_from && $target < $this->valid_from->toDateString()) {
            return false;
        }

        if ($this->valid_until && $target > $this->valid_until->toDateString()) {
            return false;
        }

        return true;
    }
}
