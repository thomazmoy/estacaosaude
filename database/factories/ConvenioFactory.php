<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Convenio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Convenio>
 */
class ConvenioFactory extends Factory
{
    protected $model = Convenio::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company().' Saúde',
            'logo_path' => null,
            'website_url' => fake()->optional()->url(),
            'order' => fake()->numberBetween(1, 100),
            'is_active' => true,
        ];
    }
}
