<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PublishStatus;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasSlug;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'image_path',
        'gallery',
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
            'status' => PublishStatus::class,
            'gallery' => 'array',
            'noindex' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Retorna a lista de imagens da galeria da página ou, como fallback inteligente,
     * fotos das unidades da clínica ativas.
     *
     * @return array<int, string>
     */
    public function getClinicGalleryImages(): array
    {
        if (is_array($this->gallery) && count($this->gallery) > 0) {
            return array_values(array_filter($this->gallery));
        }

        return ClinicUnit::query()
            ->where('is_active', true)
            ->whereNotNull('gallery')
            ->get()
            ->flatMap(function (ClinicUnit $unit): array {
                $images = [];
                if ($unit->image_path) {
                    $images[] = $unit->image_path;
                }
                if (is_array($unit->gallery)) {
                    $images = array_merge($images, $unit->gallery);
                }

                return $images;
            })
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
