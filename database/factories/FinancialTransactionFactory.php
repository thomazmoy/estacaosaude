<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TransactionType;
use App\Models\CashAccount;
use App\Models\ClinicUnit;
use App\Models\FinancialTransaction;
use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FinancialTransaction>
 */
class FinancialTransactionFactory extends Factory
{
    protected $model = FinancialTransaction::class;

    public function definition(): array
    {
        return [
            'clinic_unit_id' => ClinicUnit::factory(),
            'cash_account_id' => CashAccount::factory(),
            'financial_category_id' => null,
            'cost_center_id' => null,
            'payment_id' => null,
            'type' => TransactionType::Income,
            'amount_cents' => Money::fromCents(fake()->numberBetween(5000, 50000)),
            'transaction_date' => now()->toDateString(),
            'competence_date' => now()->toDateString(),
            'description' => fake()->sentence(),
            'document_number' => 'DOC-'.fake()->numerify('####'),
            'is_reconciled' => false,
            'is_refund' => false,
        ];
    }
}
