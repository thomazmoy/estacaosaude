<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PaymentMethodType;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentMethod>
 */
class PaymentMethodFactory extends Factory
{
    protected $model = PaymentMethod::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'type' => fake()->randomElement([
                PaymentMethodType::Cash,
                PaymentMethodType::Pix,
                PaymentMethodType::CreditCard,
                PaymentMethodType::DebitCard,
                PaymentMethodType::BankSlip,
            ]),
            'fee_percentage' => fake()->randomFloat(2, 0, 5),
            'compensation_days' => fake()->numberBetween(0, 30),
            'order' => fake()->numberBetween(1, 20),
            'is_active' => true,
            'notes' => fake()->sentence(),
        ];
    }
}
