<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AttendanceType;
use App\Enums\ScheduleExceptionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleException extends Model
{
    protected $fillable = [
        'professional_id',
        'starts_at',
        'ends_at',
        'type',
        'reason',
        'attendance_type',
        'slot_minutes',
        'continuous_slots',
        'buffer_minutes',
        'min_notice_hours',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'type' => ScheduleExceptionType::class,
            'attendance_type' => AttendanceType::class,
            'slot_minutes' => 'integer',
            'continuous_slots' => 'integer',
            'buffer_minutes' => 'integer',
            'min_notice_hours' => 'integer',
        ];
    }

    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class);
    }
}
