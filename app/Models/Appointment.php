<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AppointmentStatus;
use App\Enums\AttendanceModality;
use App\Enums\PaymentStatus;
use App\Services\Finance\ReceivableService;
use App\Support\Money;
use App\Support\MoneyCast;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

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
 * @property string $verification_code
 * @property Carbon $consent_at
 * @property string $consent_text
 * @property string $ip_hash
 * @property Money|null $price_cents
 * @property Money|null $discount_cents
 * @property Money|null $final_price_cents
 * @property PaymentStatus|null $payment_status
 * @property Money|null $deposit_amount_cents
 * @property Payment|null $depositPayment
 * @property Professional|null $professional
 */
class Appointment extends Model
{
    protected $fillable = [
        'client_id',
        'clinic_unit_id',
        'clinic_unit_name',
        'convenio_id',
        'convenio_name',
        'professional_id',
        'professional_name',
        'bookable_type',
        'bookable_id',
        'starts_at',
        'ends_at',
        'status',
        'modality',
        'patient_name',
        'patient_phone',
        'patient_email',
        'notes',
        'meeting_url',
        'meeting_instructions',
        'cancel_token_hash',
        'verification_code',
        'confirmation_token',
        'consent_at',
        'telemedicine_consent_at',
        'confirmed_at',
        'consent_text',
        'ip_hash',
        'confirmation_ip_hash',
        'price_cents',
        'discount_cents',
        'final_price_cents',
        'payment_status',
        'discount_reason',
        'discount_by_user_id',
        'deposit_required',
        'deposit_amount_cents',
        'deposit_status',
        'deposit_expires_at',
        'deposit_paid_at',
        'deposit_payment_id',
        'deposit_refunded_at',
        'deposit_refund_reason',
        'deposit_terms_accepted_at',
        'deposit_terms_ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'status' => AppointmentStatus::class,
            'modality' => AttendanceModality::class,
            'consent_at' => 'datetime',
            'telemedicine_consent_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'price_cents' => MoneyCast::class,
            'discount_cents' => MoneyCast::class,
            'final_price_cents' => MoneyCast::class,
            'payment_status' => PaymentStatus::class,
            'discount_by_user_id' => 'integer',
            'deposit_required' => 'boolean',
            'deposit_amount_cents' => MoneyCast::class,
            'deposit_expires_at' => 'datetime',
            'deposit_paid_at' => 'datetime',
            'deposit_refunded_at' => 'datetime',
            'deposit_terms_accepted_at' => 'datetime',
            'deposit_payment_id' => 'integer',
        ];
    }

    public function isOnline(): bool
    {
        return $this->modality === AttendanceModality::Online;
    }

    public function ensureConfirmationToken(): string
    {
        if (filled($this->confirmation_token)) {
            return (string) $this->confirmation_token;
        }

        $token = Str::random(48);
        $this->update(['confirmation_token' => $token]);

        return $token;
    }

    public function canBeConfirmedByPatient(): bool
    {
        if ($this->status !== AppointmentStatus::Pending || ! $this->starts_at) {
            return false;
        }

        return now()->lte($this->starts_at->copy()->subHours(24));
    }

    protected static function booted(): void
    {
        static::creating(function (Appointment $appointment): void {
            if (blank($appointment->verification_code)) {
                $appointment->verification_code = static::generateVerificationCode(
                    $appointment->clinic_unit_id,
                    $appointment->starts_at
                );
            }

            if (blank($appointment->confirmation_token)) {
                $appointment->confirmation_token = Str::random(48);
            }
        });

        static::saving(function (Appointment $appointment): void {
            if ($appointment->convenio_id && blank($appointment->convenio_name)) {
                $appointment->convenio_name = Convenio::find($appointment->convenio_id)?->name;
            } elseif (! $appointment->convenio_id) {
                $appointment->convenio_name = null;
            }

            if ($appointment->clinic_unit_id && blank($appointment->clinic_unit_name)) {
                $appointment->clinic_unit_name = ClinicUnit::find($appointment->clinic_unit_id)?->name;
            } elseif (! $appointment->clinic_unit_id) {
                $appointment->clinic_unit_name = null;
            }

            if ($appointment->professional_id) {
                $profName = Professional::with('teamMember')->find($appointment->professional_id)?->teamMember?->name;
                if ($profName) {
                    $appointment->professional_name = $profName;
                }
            }
        });

        static::saved(function (Appointment $appointment): void {
            if ($appointment->status === AppointmentStatus::Completed && ! $appointment->receivable()->exists()) {
                app(ReceivableService::class)->createFromAppointment($appointment);
            }
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function clinicUnit(): BelongsTo
    {
        return $this->belongsTo(ClinicUnit::class, 'clinic_unit_id');
    }

    public function convenio(): BelongsTo
    {
        return $this->belongsTo(Convenio::class);
    }

    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class);
    }

    public function getBookableModel(): ?Model
    {
        if (! $this->bookable_type || ! $this->bookable_id) {
            return null;
        }

        return match ($this->bookable_type) {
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

        if ($this->bookable_type === 'consultation' || $model instanceof Consultation) {
            return (string) $model->title;
        }

        /** @var string|null $specialty */
        $specialty = $model->specialty ?? null;

        return $specialty ? "{$model->title} ({$specialty})" : (string) $model->title;
    }

    public function receivable(): HasOne
    {
        return $this->hasOne(Receivable::class);
    }

    public function receivables(): HasMany
    {
        return $this->hasMany(Receivable::class);
    }

    public function discountByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'discount_by_user_id');
    }

    public function depositPayment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'deposit_payment_id');
    }

    public static function generateVerificationCode(?int $clinicUnitId = null, ?Carbon $date = null): string
    {
        $prefix = 'CLI';
        if ($clinicUnitId) {
            $unit = ClinicUnit::find($clinicUnitId);
            if ($unit) {
                $slugWithoutPrefix = preg_replace('#^unidades?/#', '', (string) $unit->slug);
                $slugWithoutUnit = preg_replace('#^unidades?[-_]?#', '', (string) $slugWithoutPrefix);
                $clean = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $slugWithoutUnit));
                $prefix = strlen($clean) >= 3 ? substr($clean, 0, 3) : sprintf('U%02d', $unit->id);
            }
        }

        $year = ($date ?? now())->format('Y');

        // Alfabeto não ambíguo (sem 0, O, 1, I) de 30 caracteres
        $charset = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $maxIndex = strlen($charset) - 1;

        do {
            $token = '';
            $bytes = random_bytes(6);
            for ($i = 0; $i < 6; $i++) {
                $token .= $charset[ord($bytes[$i]) % ($maxIndex + 1)];
            }
            $code = "{$prefix}-{$year}-{$token}";
        } while (static::where('verification_code', $code)->exists());

        return $code;
    }
}
