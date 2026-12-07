<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class MedicalSpecialty extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $specialty): void {
            if (empty($specialty->slug) && filled($specialty->name)) {
                $specialty->slug = Str::slug($specialty->name);
            }
        });
    }

    public function teamMembers(): HasMany
    {
        return $this->hasMany(TeamMember::class, 'role_title', 'name');
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class, 'specialty', 'name');
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class, 'specialty', 'name');
    }

    public function combos(): HasMany
    {
        return $this->hasMany(Combo::class, 'specialty', 'name');
    }

    public function therapies(): HasMany
    {
        return $this->hasMany(Therapy::class, 'specialty', 'name');
    }

    public function dentistries(): HasMany
    {
        return $this->hasMany(Dentistry::class, 'specialty', 'name');
    }
}
