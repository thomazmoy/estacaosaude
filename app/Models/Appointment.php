<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'professional_id',
        'bookable_type',
        'bookable_id',
        'starts_at',
        'ends_at',
        'status',
        'patient_name',
        'patient_phone',
        'patient_email',
        'notes',
        'cancel_token_hash',
        'consent_at',
        'consent_text',
        'ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'status' => AppointmentStatus::class,
            'consent_at' => 'datetime',
        ];
    }

    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class);
    }
}
