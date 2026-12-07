<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AttendanceCategory;
use App\Enums\AttendanceMode;
use App\Enums\AttendanceType;
use App\Enums\PublishStatus;
use App\Enums\TelemedicineMode;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

/**
 * @property int $id
 * @property TeamMember|null $teamMember
 * @property bool $hide_professional_online
 */
class Professional extends Model
{
    protected $fillable = [
        'team_member_id',
        'category',
        'bookable_id',
        'attendance_type',
        'attendance_mode',
        'telemedicine_mode',
        'telemedicine_room_url',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'slot_minutes',
        'continuous_slots',
        'buffer_minutes',
        'min_notice_hours',
        'max_days_ahead',
        'accepts_online',
        'hide_professional_online',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'category' => AttendanceCategory::class,
            'attendance_type' => AttendanceType::class,
            'attendance_mode' => AttendanceMode::class,
            'telemedicine_mode' => TelemedicineMode::class,
            'start_date' => 'date',
            'end_date' => 'date',
            'slot_minutes' => 'integer',
            'continuous_slots' => 'integer',
            'buffer_minutes' => 'integer',
            'min_notice_hours' => 'integer',
            'max_days_ahead' => 'integer',
            'accepts_online' => 'boolean',
            'hide_professional_online' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Professional $professional): void {
            if ($professional->end_date && ! $professional->max_days_ahead) {
                $days = (int) now()->startOfDay()->diffInDays($professional->end_date->startOfDay(), false);
                $professional->max_days_ahead = max(1, $days);
            }

            if ($professional->isExpired()) {
                $professional->accepts_online = false;
            }

            $type = $professional->attendance_type instanceof AttendanceType
                ? $professional->attendance_type->value
                : ($professional->attendance_type?->value ?? (string) $professional->attendance_type);

            if ($type === 'continuous' && $professional->continuous_slots && $professional->start_time && $professional->end_time) {
                $start = Carbon::parse($professional->start_time);
                $end = Carbon::parse($professional->end_time);
                if ($end->gt($start)) {
                    $total = abs((int) $start->diffInMinutes($end));
                    $division = (int) floor($total / $professional->continuous_slots);
                    if ((int) $professional->buffer_minutes >= $division) {
                        throw new \InvalidArgumentException("O Intervalo de Limpeza/Descanso ({$professional->buffer_minutes} min) não pode ser igual ou superior ao tempo de cada agendamento ({$division} min) no período cadastrado.");
                    }
                }
            }

            if ($professional->team_member_id && $professional->exists && $professional->clinicUnits()->count() > 1) {
                throw ValidationException::withMessages([
                    'team_member_id' => 'Esse atendimento estará disponível em unidades diferentes, então não se pode vincular um profissional.',
                ]);
            }

            if ($professional->team_member_id && $professional->start_time && $professional->end_time && $professional->is_active) {
                $startDate = $professional->start_date ? $professional->start_date->format('Y-m-d') : null;
                $endDate = $professional->end_date ? $professional->end_date->format('Y-m-d') : null;
                $startTimeStr = is_string($professional->start_time) ? substr($professional->start_time, 0, 5) : Carbon::parse($professional->start_time)->format('H:i');
                $endTimeStr = is_string($professional->end_time) ? substr($professional->end_time, 0, 5) : Carbon::parse($professional->end_time)->format('H:i');

                $conflict = static::query()
                    ->where('team_member_id', $professional->team_member_id)
                    ->where('is_active', true)
                    ->when($professional->id, fn ($q) => $q->where('id', '!=', $professional->id))
                    ->where(function ($q) use ($startDate, $endDate): void {
                        if ($startDate && $endDate) {
                            $q->where(function ($sub) use ($startDate, $endDate): void {
                                $sub->where(function ($dq) use ($endDate): void {
                                    $dq->whereNull('start_date')->orWhere('start_date', '<=', $endDate);
                                })->where(function ($dq) use ($startDate): void {
                                    $dq->whereNull('end_date')->orWhere('end_date', '>=', $startDate);
                                });
                            });
                        }
                    })
                    ->where(function ($q) use ($startTimeStr, $endTimeStr): void {
                        $q->where('start_time', '<', $endTimeStr.':00')
                            ->where('end_time', '>', $startTimeStr.':00');
                    })
                    ->first();

                if ($conflict) {
                    $doctorName = $conflict->teamMember?->name ?? 'médico';
                    $period = ($conflict->start_date && $conflict->end_date)
                        ? "no período de {$conflict->start_date->format('d/m/Y')} a {$conflict->end_date->format('d/m/Y')}"
                        : '';
                    $hours = 'das '.substr((string) $conflict->start_time, 0, 5).' às '.substr((string) $conflict->end_time, 0, 5);

                    throw ValidationException::withMessages([
                        'start_time' => "O médico {$doctorName} já possui atendimento cadastrado {$period} {$hours}. Não é permitido cadastrar disponibilidades com sobreposição de dias e horários para o mesmo profissional.",
                    ]);
                }
            }
        });

        static::saved(function (Professional $professional): void {
            if ($professional->category && $professional->bookable_id) {
                $categoryValue = $professional->category instanceof AttendanceCategory
                    ? $professional->category->value
                    : (string) $professional->category;

                ProfessionalBookable::updateOrCreate(
                    [
                        'professional_id' => $professional->id,
                        'bookable_type' => $categoryValue,
                        'bookable_id' => $professional->bookable_id,
                    ],
                    []
                );
            }
        });

        static::deleting(function (Professional $professional): void {
            $doctorName = $professional->teamMember?->name;

            Appointment::query()
                ->where('professional_id', $professional->id)
                ->update(array_filter([
                    'professional_id' => null,
                    'professional_name' => $doctorName,
                ], fn ($val, $key) => $key === 'professional_id' || $val !== null, ARRAY_FILTER_USE_BOTH));
        });
    }

    public function teamMember(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class);
    }

    public function bookables(): HasMany
    {
        return $this->hasMany(ProfessionalBookable::class);
    }

    public function commissionRules(): HasMany
    {
        return $this->hasMany(CommissionRule::class);
    }

    public function commissionEntries(): HasMany
    {
        return $this->hasMany(CommissionEntry::class);
    }

    public function commissionSettlements(): HasMany
    {
        return $this->hasMany(CommissionSettlement::class);
    }

    public function scheduleRules(): HasMany
    {
        return $this->hasMany(ScheduleRule::class);
    }

    public function scheduleExceptions(): HasMany
    {
        return $this->hasMany(ScheduleException::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function convenios(): BelongsToMany
    {
        return $this->belongsToMany(Convenio::class, 'professional_convenios');
    }

    public function clinicUnits(): BelongsToMany
    {
        return $this->belongsToMany(ClinicUnit::class, 'clinic_unit_professional');
    }

    public function scopeForClinicUnit(Builder $query, ?int $unitId): Builder
    {
        if (! $unitId) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($unitId): void {
            $q->whereHas('clinicUnits', fn (Builder $uq) => $uq->where('clinic_units.id', $unitId))
                ->orWhereDoesntHave('clinicUnits');
        });
    }

    public function scopeForModality(Builder $query, string $modality): Builder
    {
        if ($modality === 'online') {
            return $query->whereIn('telemedicine_mode', [
                TelemedicineMode::OnlineOnly->value,
                TelemedicineMode::Both->value,
            ]);
        }

        return $query->where(function (Builder $q): void {
            $q->whereNull('telemedicine_mode')
                ->orWhereIn('telemedicine_mode', [
                    TelemedicineMode::InPersonOnly->value,
                    TelemedicineMode::Both->value,
                ]);
        });
    }

    public function supportsOnline(): bool
    {
        $mode = $this->telemedicine_mode instanceof TelemedicineMode
            ? $this->telemedicine_mode
            : TelemedicineMode::tryFrom((string) ($this->telemedicine_mode ?? ''));

        return in_array($mode, [TelemedicineMode::OnlineOnly, TelemedicineMode::Both], true);
    }

    public function supportsInPerson(): bool
    {
        $mode = $this->telemedicine_mode instanceof TelemedicineMode
            ? $this->telemedicine_mode
            : TelemedicineMode::tryFrom((string) ($this->telemedicine_mode ?? ''));

        return $mode === null || in_array($mode, [TelemedicineMode::InPersonOnly, TelemedicineMode::Both], true);
    }

    public function scopeAvailableForOnlineBooking(Builder $query, ?Carbon $referenceTime = null): Builder
    {
        $now = $referenceTime ?? now();
        $today = $now->format('Y-m-d');
        $nowTime = $now->format('H:i:s');

        return $query->where('is_active', true)
            ->where('accepts_online', true)
            ->where(function (Builder $q) use ($today, $nowTime): void {
                $q->whereNull('end_date')
                    ->orWhere(function (Builder $sub) use ($today, $nowTime): void {
                        $sub->whereDate('end_date', '>', $today)
                            ->orWhere(function (Builder $inner) use ($today, $nowTime): void {
                                $inner->whereDate('end_date', '=', $today)
                                    ->where(function (Builder $timeQ) use ($nowTime): void {
                                        $timeQ->whereNull('end_time')
                                            ->orWhere('end_time', '>', $nowTime);
                                    });
                            });
                    });
            });
    }

    public function isExpired(?Carbon $now = null): bool
    {
        if (! $this->end_date) {
            return false;
        }

        $now = $now ?? now();
        $dateStr = $this->end_date->format('Y-m-d');
        $timeStr = $this->end_time ? substr((string) $this->end_time, 0, 8) : '23:59:59';
        $endDateTime = Carbon::parse("{$dateStr} {$timeStr}");

        return $now->gt($endDateTime);
    }

    public static function deactivateExpiredOnlineBookings(?Carbon $referenceTime = null): int
    {
        $now = $referenceTime ?? now();
        $today = $now->format('Y-m-d');
        $nowTime = $now->format('H:i:s');

        return static::query()
            ->where('accepts_online', true)
            ->whereNotNull('end_date')
            ->where(function (Builder $q) use ($today, $nowTime): void {
                $q->whereDate('end_date', '<', $today)
                    ->orWhere(function (Builder $sub) use ($today, $nowTime): void {
                        $sub->whereDate('end_date', '=', $today)
                            ->whereNotNull('end_time')
                            ->where('end_time', '<=', $nowTime);
                    });
            })
            ->update(['accepts_online' => false]);
    }

    public function acceptsClinicUnit(?int $unitId = null): bool
    {
        if (! $unitId) {
            return true;
        }

        if (! $this->clinicUnits()->exists()) {
            return true;
        }

        return $this->clinicUnits()->where('clinic_units.id', $unitId)->exists();
    }

    public function acceptsParticular(): bool
    {
        $mode = $this->attendance_mode instanceof AttendanceMode
            ? $this->attendance_mode
            : AttendanceMode::tryFrom((string) $this->attendance_mode);

        return $mode === AttendanceMode::Particular || $mode === AttendanceMode::Both || $mode === null;
    }

    public function acceptsConvenio(?int $convenioId = null): bool
    {
        $mode = $this->attendance_mode instanceof AttendanceMode
            ? $this->attendance_mode
            : AttendanceMode::tryFrom((string) $this->attendance_mode);

        $modeAllows = ($mode === AttendanceMode::Convenio || $mode === AttendanceMode::Both);

        if (! $modeAllows) {
            return false;
        }

        if ($convenioId === null) {
            return true;
        }

        return $this->convenios()->where('convenio_id', $convenioId)->exists();
    }

    public function getBookableModel(): ?Model
    {
        if (! $this->category || ! $this->bookable_id) {
            return null;
        }

        $category = $this->category instanceof AttendanceCategory
            ? $this->category->value
            : (string) $this->category;

        return match ($category) {
            'consultation' => Consultation::find($this->bookable_id),
            'exam' => Exam::find($this->bookable_id),
            'combo' => Combo::find($this->bookable_id),
            'therapy' => Therapy::find($this->bookable_id),
            'dentistry' => Dentistry::find($this->bookable_id),
            default => null,
        };
    }

    public function getBookableTitleAttribute(): string
    {
        $model = $this->getBookableModel();

        if (! $model) {
            return '—';
        }

        if ($this->category === 'consultation' || $model instanceof Consultation) {
            return (string) $model->title;
        }

        /** @var string|null $specialty */
        $specialty = $model->specialty ?? null;

        return $specialty ? "{$model->title} ({$specialty})" : (string) $model->title;
    }

    /**
     * @return array<int, string>
     */
    public static function getActiveBookablesForCategory(?string $category): array
    {
        if (! $category) {
            return [];
        }

        return match ($category) {
            'consultation' => Consultation::query()
                ->where('status', PublishStatus::Published)
                ->orderBy('title')
                ->pluck('title', 'id')
                ->all(),

            'exam' => Exam::query()
                ->where('status', PublishStatus::Published)
                ->orderBy('title')
                ->get()
                ->mapWithKeys(fn (Exam $item): array => [
                    $item->id => $item->specialty ? "{$item->title} ({$item->specialty})" : $item->title,
                ])
                ->all(),

            'combo' => Combo::query()
                ->where('status', PublishStatus::Published)
                ->orderBy('title')
                ->get()
                ->mapWithKeys(fn (Combo $item): array => [
                    $item->id => $item->specialty ? "{$item->title} ({$item->specialty})" : $item->title,
                ])
                ->all(),

            'therapy' => Therapy::query()
                ->where('status', PublishStatus::Published)
                ->orderBy('title')
                ->get()
                ->mapWithKeys(fn (Therapy $item): array => [
                    $item->id => $item->specialty ? "{$item->title} ({$item->specialty})" : $item->title,
                ])
                ->all(),

            'dentistry' => Dentistry::query()
                ->where('status', PublishStatus::Published)
                ->orderBy('title')
                ->get()
                ->mapWithKeys(fn (Dentistry $item): array => [
                    $item->id => $item->specialty ? "{$item->title} ({$item->specialty})" : $item->title,
                ])
                ->all(),

            default => [],
        };
    }
}
