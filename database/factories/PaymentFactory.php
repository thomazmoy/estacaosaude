<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\CashAccount;
use App\Models\ClinicUnit;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Receivable;
use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        $amount = Money::fromCents(fake()->numberBetween(5000, 20000));

        return [
            'clinic_unit_id' => ClinicUnit::factory(),
            'receivable_id' => Receivable::factory(),
            'cash_account_id' => CashAccount::factory(),
            'payment_method_id' => PaymentMethod::factory(),
            'amount_cents' => $amount,
            'fee_cents' => Money::zero(),
            'net_amount_cents' => $amount,
            'payment_date' => now()->toDateString(),
            'status' => PaymentStatus::Paid,
            'notes' => fake()->sentence(),
        ];
    }
}
