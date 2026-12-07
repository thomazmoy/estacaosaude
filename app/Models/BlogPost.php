<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PublishStatus;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    use HasSlug;

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'content',
        'image_path',
        'author_name',
        'category',
        'status',
        'order',
        'published_at',
        'meta_title',
        'meta_description',
        'og_image',
        'noindex',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
            'status' => PublishStatus::class,
            'noindex' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $post): void {
            if (filled($post->category)) {
                BlogCategory::firstOrCreate(
                    ['name' => trim((string) $post->category)],
                    ['slug' => Str::slug((string) $post->category)]
                );
            }
        });
    }

    public function blogCategory(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'category', 'name');
    }

    /**
     * Estimativa de tempo de leitura em minutos.
     */
    public function getReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags((string) ($this->content ?? '')));

        return max(1, (int) ceil($words / 200));
    }
}
