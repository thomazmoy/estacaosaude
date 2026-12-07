<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PublishStatus;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Dentistry extends Model
{
    use HasSlug;

    protected $table = 'dentistries';

    protected $fillable = [
        'title',
        'specialty',
        'slug',
        'summary',
        'content',
        'price',
        'deposit_amount',
        'convenio_price',
        'benefit_card_price',
        'show_price',
        'original_price',
        'image_path',
        'order',
        'meta_title',
        'meta_description',
        'og_image',
        'noindex',
        'status',
        'published_at',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $dentistry): void {
            if (filled($dentistry->specialty)) {
                $name = trim((string) $dentistry->specialty);
                MedicalSpecialty::firstOrCreate(
                    ['name' => $name],
                    ['slug' => Str::slug($name)]
                );
            }
        });
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'convenio_price' => 'decimal:2',
            'benefit_card_price' => 'decimal:2',
            'show_price' => 'boolean',
            'original_price' => 'decimal:2',
            'order' => 'integer',
            'noindex' => 'boolean',
            'status' => PublishStatus::class,
            'published_at' => 'datetime',
        ];
    }
}
