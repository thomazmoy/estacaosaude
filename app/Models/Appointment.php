<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AppointmentStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $professional_id
 * @property string $bookable_type
 * @property int $bookable_id
 * @property Carbon $starts_at
 * @property Carbon $ends_at
 * @property AppointmentStatus $status
 * @property string $patient_name
 * @property string $patient_phone
 * @property string $patient_email
 * @property string|null $notes
 * @property string $cancel_token_hash
 * @property Carbon $consent_at
 * @property string $consent_text
 * @property string $ip_hash
 */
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
