<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Redirect;
use App\Models\Slug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::saved(function (Model $model): void {
            if (! ($model instanceof self) || ! isset($model->slug) || empty($model->slug)) {
                return;
            }

            $currentSlug = trim((string) $model->slug, '/');

            $slugRecord = $model->slugRecord()->first();

            if (! ($slugRecord instanceof Slug)) {
                $model->slugRecord()->create([
                    'path' => $currentSlug,
                    'is_active' => true,
                ]);

                return;
            }

            if ($slugRecord->path !== $currentSlug) {
                // Registra redirecionamento 301 do slug antigo para o novo
                Redirect::updateOrCreate(
                    ['from_path' => $slugRecord->path],
                    ['to_path' => $currentSlug, 'status_code' => 301]
                );

                $slugRecord->update(['path' => $currentSlug]);
            }
        });

        static::deleted(function (Model $model): void {
            if ($model instanceof self) {
                $model->slugRecord()->delete();
            }
        });
    }

    /**
     * @return MorphOne<Slug, covariant $this>
     */
    public function slugRecord(): MorphOne
    {
        return $this->morphOne(Slug::class, 'sluggable');
    }
}
