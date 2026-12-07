<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PublishStatus;
use App\Models\LegalPage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<LegalPage>
 */
class LegalPageFactory extends Factory
{
    protected $model = LegalPage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'content' => '<p>'.fake()->paragraph(4).'</p>',
            'meta_title' => $title,
            'meta_description' => fake()->sentence(10),
            'status' => PublishStatus::Published,
            'published_at' => now(),
        ];
    }
}
