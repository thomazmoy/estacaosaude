<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ClinicUnit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ClinicUnit>
 */
class ClinicUnitFactory extends Factory
{
    protected $model = ClinicUnit::class;

    public function definition(): array
    {
        $name = 'Unidade '.fake()->city();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 9999),
            'address_full' => fake()->streetAddress().', '.fake()->city().' - '.fake()->stateAbbr(),
            'phone' => '(91) 3222-0000',
            'whatsapp' => '(91) 98888-0000',
            'email' => fake()->safeEmail(),
            'opening_hours' => 'Seg a Sex: 07h às 19h | Sáb: 07h às 12h',
            'maps_url' => 'https://maps.google.com',
            'maps_iframe' => null,
            'image_path' => null,
            'order' => fn (): int => max(1, (int) ClinicUnit::max('order')) + 1,
            'is_active' => true,
        ];
    }
}
