<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ClinicUnit;
use App\Models\CostCenter;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CostCenter>
 */
class CostCenterFactory extends Factory
{
    protected $model = CostCenter::class;

    public function definition(): array
    {
        return [
            'clinic_unit_id' => ClinicUnit::factory(),
            'name' => fake()->words(2, true),
            'code' => 'CC-'.fake()->numberBetween(100, 999),
            'is_active' => true,
            'description' => fake()->sentence(),
        ];
    }
}
