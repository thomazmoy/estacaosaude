<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Database\Factories\ClinicUnitFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property bool $is_headquarters
 * @property string $name
 * @property string $slug
 * @property string|null $address_full
 * @property string|null $phone
 * @property string|null $whatsapp
 * @property string|null $email
 * @property string|null $opening_hours
 * @property string|null $summary
 * @property string|null $description
 * @property array|null $features
 * @property string|null $maps_url
 * @property string|null $maps_iframe
 * @property string|null $image_path
 * @property array|null $gallery
 * @property int $order
 * @property bool $is_active
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property string|null $og_image
 * @property bool $noindex
 */
class ClinicUnit extends Model
{
    /** @use HasFactory<ClinicUnitFactory> */
    use HasFactory;

    use HasSlug;

    protected $fillable = [
        'is_headquarters',
        'name',
        'slug',
        'address_full',
        'phone',
        'whatsapp',
        'email',
        'opening_hours',
        'summary',
        'description',
        'features',
        'maps_url',
        'maps_iframe',
        'image_path',
        'gallery',
        'order',
        'is_active',
        'meta_title',
        'meta_description',
        'og_image',
        'noindex',
    ];

    protected function casts(): array
    {
        return [
            'is_headquarters' => 'boolean',
            'order' => 'integer',
            'is_active' => 'boolean',
            'features' => 'array',
            'gallery' => 'array',
            'noindex' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (ClinicUnit $unit): void {
            if ($unit->is_headquarters) {
                $unit->order = 1;
                $unit->is_active = true;
            } elseif (blank($unit->order) || (int) $unit->order < 2) {
                $unit->order = max(2, ((int) static::max('order')) + 1);
            }

            if (filled($unit->slug)) {
                $clean = trim((string) $unit->slug, '/');
                if (! str_starts_with($clean, 'unidades/')) {
                    $clean = preg_replace('#^unidade/#', '', $clean);
                    $unit->slug = 'unidades/'.$clean;
                } else {
                    $unit->slug = $clean;
                }
            } elseif (filled($unit->name)) {
                $baseSlug = 'unidades/'.(Str::slug($unit->name) ?: 'unidade');
                $slug = $baseSlug;
                $counter = 1;

                while (static::query()
                    ->where('slug', $slug)
                    ->when($unit->id, fn (Builder $q) => $q->where('id', '!=', $unit->id))
                    ->exists()) {
                    $counter++;
                    $slug = "{$baseSlug}-{$counter}";
                }

                $unit->slug = $slug;
            }
        });

        static::deleting(function (ClinicUnit $unit): bool {
            if ($unit->is_headquarters) {
                return false;
            }

            return true;
        });
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'clinic_unit_id');
    }

    public function getCleanWhatsappAttribute(): string
    {
        return (string) preg_replace('/[^0-9]/', '', (string) ($this->whatsapp ?: ''));
    }

    public function getCleanPhoneAttribute(): string
    {
        return (string) preg_replace('/[^0-9]/', '', (string) ($this->phone ?: ''));
    }

    public function getPublicUrlAttribute(): string
    {
        $slug = ltrim((string) $this->slug, '/');

        return url($slug);
    }

    /**
     * Retorna a URL Universal do Uber para solicitar corrida até esta unidade.
     */
    public function getUberRideUrlAttribute(): string
    {
        $address = (string) ($this->address_full ?: (SiteSetting::current()->formatted_address ?? ''));
        $nickname = (string) ($this->name ?: 'Unidade da Clínica');

        return 'https://m.uber.com/ul/?action=setPickup&pickup=my_location&dropoff[formatted_address]='.urlencode($address).'&dropoff[nickname]='.urlencode($nickname);
    }

    /**
     * Retorna os profissionais com seus atendimentos ativos vinculados a esta unidade.
     *
     * @return Collection<int, Professional>
     */
    public function getActiveProfessionals(): Collection
    {
        return $this->professionals()
            ->where('professionals.is_active', true)
            ->with(['teamMember'])
            ->get();
    }

    public function professionals(): BelongsToMany
    {
        return $this->belongsToMany(Professional::class, 'clinic_unit_professional');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'clinic_unit_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Synchronize the headquarters unit from SiteSetting (Configurações da Clínica).
     */
    public static function syncHeadquarters(?SiteSetting $settings = null): self
    {
        $settings ??= SiteSetting::current();

        /** @var self|null $headquarters */
        $headquarters = self::query()->where('is_headquarters', true)->first();

        $attributes = [
            'is_headquarters' => true,
            'address_full' => $settings->formatted_address,
            'phone' => $settings->phone,
            'whatsapp' => $settings->whatsapp,
            'email' => $settings->email,
            'opening_hours' => $settings->opening_hours,
            'maps_url' => $settings->maps_url,
            'maps_iframe' => $settings->maps_iframe,
            'order' => 1,
            'is_active' => true,
        ];

        if ($headquarters) {
            if (empty($headquarters->slug) || $headquarters->slug === 'unidade-matriz') {
                $attributes['slug'] = 'unidades/unidade-matriz';
            }
            self::withoutEvents(function () use ($headquarters, $attributes): void {
                $headquarters->update($attributes);
            });
            $unit = $headquarters->refresh();
        } else {
            /** @var self $unit */
            $unit = self::withoutEvents(fn (): self => self::query()->create(array_merge([
                'name' => 'Unidade Matriz',
                'slug' => 'unidades/unidade-matriz',
            ], $attributes)));
        }

        if (self::query()->where('is_headquarters', false)->where('order', '<=', 1)->exists()) {
            $nextOrder = 2;
            $branches = self::query()
                ->where('is_headquarters', false)
                ->orderBy('order')
                ->orderBy('id')
                ->get();

            self::withoutEvents(function () use ($branches, &$nextOrder): void {
                foreach ($branches as $branch) {
                    $branch->update(['order' => $nextOrder++]);
                }
            });
        }

        $canonicalSlug = trim((string) $unit->slug, '/');
        $unit->slugRecord()->updateOrCreate(
            ['sluggable_type' => self::class, 'sluggable_id' => $unit->id],
            ['path' => $canonicalSlug, 'is_active' => true]
        );

        return $unit;
    }

    /**
     * Whether at least one additional (non-headquarters) unit is registered.
     */
    public static function hasRegisteredUnits(bool $activeOnly = false): bool
    {
        return self::query()
            ->where('is_headquarters', false)
            ->when($activeOnly, fn (Builder $q) => $q->where('is_active', true))
            ->exists();
    }

    /**
     * Return active units (including Unidade Matriz from SiteSetting) when units should be displayed on the site.
     *
     * @return Collection<int, self>
     */
    public static function activeForSite(?SiteSetting $settings = null): Collection
    {
        $settings ??= SiteSetting::current();

        if (! self::shouldDisplayOnSite($settings)) {
            /** @var Collection<int, self> $empty */
            $empty = new Collection;

            return $empty;
        }

        self::syncHeadquarters($settings);

        return self::query()
            ->active()
            ->orderByDesc('is_headquarters')
            ->orderBy('order')
            ->orderBy('name')
            ->get();
    }

    public static function shouldDisplayOnSite(?SiteSetting $settings = null): bool
    {
        $settings ??= SiteSetting::current();

        if (! ($settings->units_enabled ?? true)) {
            return false;
        }

        return self::hasRegisteredUnits(activeOnly: true);
    }
}
