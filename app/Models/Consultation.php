<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PublishStatus;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasSlug;

    protected $fillable = [
        'title',
        'specialty',
        'slug',
        'summary',
        'content',
        'price',
        'image_path',
        'order',
        'meta_title',
        'meta_description',
        'og_image',
        'noindex',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'order' => 'integer',
            'noindex' => 'boolean',
            'status' => PublishStatus::class,
            'published_at' => 'datetime',
        ];
    }
}
