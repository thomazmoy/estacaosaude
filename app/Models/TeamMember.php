<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class TeamMember extends Model
{
    use HasSlug;

    protected $fillable = [
        'name',
        'slug',
        'role_title',
        'registration_number',
        'bio',
        'photo_path',
        'order',
        'is_active',
        'meta_title',
        'meta_description',
        'og_image',
        'noindex',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
            'is_active' => 'boolean',
            'noindex' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $member): void {
            if (filled($member->role_title)) {
                $trimmed = trim((string) $member->role_title);
                if ($trimmed !== '') {
                    MedicalSpecialty::firstOrCreate(
                        ['name' => $trimmed],
                        ['slug' => Str::slug($trimmed)]
                    );
                }
            }
        });
    }

    public function professional(): HasOne
    {
        return $this->hasOne(Professional::class);
    }

    public function professionals(): HasMany
    {
        return $this->hasMany(Professional::class);
    }
}
