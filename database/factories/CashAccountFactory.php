<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\CashAccountType;
use App\Models\CashAccount;
use App\Models\ClinicUnit;
use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CashAccount>
 */
class CashAccountFactory extends Factory
{
    protected $model = CashAccount::class;

    public function definition(): array
    {
        return [
            'clinic_unit_id' => ClinicUnit::factory(),
            'name' => fake()->words(2, true),
            'type' => fake()->randomElement([
                CashAccountType::CashDrawer,
                CashAccountType::BankAccount,
                CashAccountType::CardMachine,
            ]),
            'initial_balance_cents' => Money::fromCents(fake()->numberBetween(0, 500000)),
            'current_balance_cents' => Money::fromCents(fake()->numberBetween(0, 500000)),
            'bank_name' => fake()->company(),
            'agency' => '0001',
            'account_number' => (string) fake()->numberBetween(10000, 99999),
            'is_active' => true,
            'notes' => fake()->sentence(),
        ];
    }
}
