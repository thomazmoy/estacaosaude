<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ReceivableStatus;
use App\Models\Client;
use App\Models\ClinicUnit;
use App\Models\Receivable;
use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Receivable>
 */
class ReceivableFactory extends Factory
{
    protected $model = Receivable::class;

    public function definition(): array
    {
        $originalAmount = Money::fromCents(fake()->numberBetween(5000, 50000));

        return [
            'clinic_unit_id' => ClinicUnit::factory(),
            'client_id' => Client::factory(),
            'appointment_id' => null,
            'financial_category_id' => null,
            'convenio_id' => null,
            'cost_center_id' => null,
            'title_number' => 'REC-'.fake()->unique()->numerify('#####'),
            'description' => 'Atendimento Clínico #'.fake()->numberBetween(100, 999),
            'installment_number' => 1,
            'total_installments' => 1,
            'due_date' => now()->toDateString(),
            'original_amount_cents' => $originalAmount,
            'discount_cents' => Money::zero(),
            'discount_reason' => null,
            'interest_cents' => Money::zero(),
            'fine_cents' => Money::zero(),
            'final_amount_cents' => $originalAmount,
            'paid_amount_cents' => Money::zero(),
            'balance_cents' => $originalAmount,
            'status' => ReceivableStatus::Open,
            'paid_at' => null,
            'notes' => fake()->sentence(),
        ];
    }
}
