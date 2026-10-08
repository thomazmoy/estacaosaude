<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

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
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function professional(): HasOne
    {
        return $this->hasOne(Professional::class);
    }
}
