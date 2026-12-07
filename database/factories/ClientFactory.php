<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'social_name' => null,
            'cpf' => fake()->unique()->numerify('###.###.###-##'),
            'is_foreign' => false,
            'rg' => fake()->numerify('##.###.###-#'),
            'birth_date' => fake()->dateTimeBetween('-70 years', '-18 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['female', 'male', 'other']),
            'referral_source' => fake()->randomElement(['Google', 'Instagram', 'Indicação de amigo(a)', 'Site']),
            'phone' => fake()->numerify('(##) 9####-####'),
            'secondary_phone' => null,
            'email' => fake()->unique()->safeEmail(),
            'zip_code' => '01001-000',
            'street' => 'Praça da Sé',
            'number' => '100',
            'complement' => 'Apto 10',
            'neighborhood' => 'Sé',
            'city' => 'São Paulo',
            'state' => 'SP',
            'blood_type' => fake()->randomElement(['A+', 'O+', 'B+', 'AB+']),
            'allergies' => null,
            'medications' => null,
            'notes' => 'Paciente cadastrado via recepção.',
            'is_active' => true,
            'consent_at' => now(),
            'consent_text' => 'Consentimento de tratamento de dados LGPD.',
        ];
    }
}
