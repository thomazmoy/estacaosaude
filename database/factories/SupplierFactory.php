<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ClinicUnit;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Supplier>
 */
class SupplierFactory extends Factory
{
    protected $model = Supplier::class;

    public function definition(): array
    {
        return [
            'clinic_unit_id' => ClinicUnit::factory(),
            'name' => fake()->company(),
            'trade_name' => fake()->companySuffix(),
            'document' => fake()->numerify('##.###.###/0001-##'),
            'email' => fake()->companyEmail(),
            'phone' => '(91) 3200-0000',
            'address' => fake()->address(),
            'contact_person' => fake()->name(),
            'is_active' => true,
            'notes' => fake()->sentence(),
        ];
    }
}
