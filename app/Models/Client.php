<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SubscriptionStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string|null $social_name
 * @property string|null $cpf
 * @property bool $is_foreign
 * @property string|null $rg
 * @property Carbon|null $birth_date
 * @property string|null $gender
 * @property string|null $referral_source
 * @property string $phone
 * @property string|null $secondary_phone
 * @property string|null $email
 * @property string|null $zip_code
 * @property string|null $street
 * @property string|null $number
 * @property string|null $complement
 * @property string|null $neighborhood
 * @property string|null $city
 * @property string|null $state
 * @property string|null $blood_type
 * @property string|null $allergies
 * @property string|null $medications
 * @property string|null $notes
 * @property array|null $guardians
 * @property bool $is_active
 * @property Carbon|null $consent_at
 * @property string|null $consent_text
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'social_name',
        'cpf',
        'is_foreign',
        'rg',
        'birth_date',
        'gender',
        'referral_source',
        'phone',
        'secondary_phone',
        'email',
        'zip_code',
        'street',
        'number',
        'complement',
        'neighborhood',
        'city',
        'state',
        'blood_type',
        'allergies',
        'medications',
        'notes',
        'guardians',
        'is_active',
        'consent_at',
        'consent_text',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'is_foreign' => 'boolean',
            'guardians' => 'array',
            'is_active' => 'boolean',
            'consent_at' => 'datetime',
        ];
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(BenefitCardSubscription::class);
    }

    public function hasActiveBenefitCard(): bool
    {
        return $this->subscriptions()
            ->where('status', SubscriptionStatus::Active)
            ->exists();
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date?->age;
    }

    public function getFormattedCpfAttribute(): ?string
    {
        if (! $this->cpf) {
            return null;
        }

        $digits = preg_replace('/\D/', '', (string) $this->cpf);
        if (strlen((string) $digits) === 11) {
            return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', (string) $digits);
        }

        return (string) $this->cpf;
    }

    public function getFormattedPhoneAttribute(): string
    {
        $digits = preg_replace('/\D/', '', (string) $this->phone);
        if (strlen((string) $digits) === 11) {
            return preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', (string) $digits) ?? (string) $this->phone;
        }
        if (strlen((string) $digits) === 10) {
            return preg_replace('/(\d{2})(\d{4})(\d{4})/', '($1) $2-$3', (string) $digits) ?? (string) $this->phone;
        }

        return (string) $this->phone;
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->phone);
        if (blank($digits)) {
            return null;
        }

        if (strlen((string) $digits) <= 11 && ! str_starts_with((string) $digits, '55')) {
            $digits = '55'.$digits;
        }

        return 'https://wa.me/'.$digits;
    }

    /**
     * @return HasMany<Receivable, $this>
     */
    public function receivables(): HasMany
    {
        return $this->hasMany(Receivable::class);
    }
}
