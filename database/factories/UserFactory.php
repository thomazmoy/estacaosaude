<?php

namespace Database\Factories;

use App\Models\ClinicUnit;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role_id' => fn () => Role::where('slug', 'admin')->value('id'),
            'is_superadmin' => false,
        ];
    }

    public function superadmin(): static
    {
        return $this->state(fn () => [
            'is_superadmin' => true,
            'role_id' => Role::where('slug', 'admin')->value('id'),
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'is_superadmin' => false,
            'role_id' => Role::where('slug', 'admin')->value('id'),
        ]);
    }

    public function editor(): static
    {
        return $this->state(fn () => [
            'is_superadmin' => false,
            'role_id' => Role::where('slug', 'editor')->value('id'),
        ]);
    }

    public function reception(): static
    {
        return $this->state(fn () => [
            'is_superadmin' => false,
            'role_id' => Role::where('slug', 'recepcao')->value('id'),
        ]);
    }

    public function finance(): static
    {
        return $this->state(fn () => [
            'is_superadmin' => false,
            'role_id' => Role::where('slug', 'financeiro')->value('id'),
        ]);
    }

    public function forClinicUnit(ClinicUnit|int|null $unit): static
    {
        return $this->state(fn () => [
            'clinic_unit_id' => $unit instanceof ClinicUnit ? $unit->id : $unit,
        ]);
    }

    public function doctor(): static
    {
        return $this->state(fn () => [
            'is_superadmin' => false,
            'role_id' => Role::where('slug', 'medico')->value('id'),
        ]);
    }

    public function withoutRole(): static
    {
        return $this->state(fn () => [
            'role_id' => null,
            'is_superadmin' => false,
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
