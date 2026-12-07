<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComboItem extends Model
{
    protected $fillable = [
        'combo_id',
        'item_type',
        'item_id',
        'custom_title',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
        ];
    }

    public function combo(): BelongsTo
    {
        return $this->belongsTo(Combo::class);
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class, 'item_id');
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class, 'item_id');
    }

    public function getDisplayTitleAttribute(): string
    {
        if (filled($this->custom_title)) {
            return $this->custom_title;
        }

        if ($this->item_type === 'consultation' && $this->item_id) {
            $consultation = Consultation::find($this->item_id);
            if ($consultation) {
                return 'Consulta com '.$consultation->title;
            }
        }

        if ($this->item_type === 'exam' && $this->item_id) {
            $exam = Exam::find($this->item_id);
            if ($exam) {
                return $exam->title;
            }
        }

        return match ($this->item_type) {
            'consultation' => 'Consulta Médica Especializada',
            'exam' => 'Exame Diagnóstico',
            default => 'Procedimento Clínico',
        };
    }
}
