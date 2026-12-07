<?php

declare(strict_types=1);

use App\Enums\AppointmentStatus;
use App\Enums\CashAccountType;
use App\Enums\PaymentMethodType;
use App\Enums\PaymentStatus;
use App\Enums\ReceivableStatus;
use App\Enums\TransactionType;
use App\Filament\Resources\Receivables\Pages\ListReceivables;
use App\Models\Appointment;
use App\Models\CashAccount;
use App\Models\Client;
use App\Models\ClinicUnit;
use App\Models\Consultation;
use App\Models\Convenio;
use App\Models\Exam;
use App\Models\FinancialTransaction;
use App\Models\PaymentMethod;
use App\Models\Receivable;
use App\Models\User;
use App\Services\Finance\CashRegisterService;
use App\Services\Finance\ReceivableService;
use App\Support\Money;
use Database\Seeders\FinancialCadastresSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(FinancialCadastresSeeder::class);
});

test('agendamento concluido gera automaticamente titulo a receber e snapshot financeiro', function () {
    $unit = ClinicUnit::factory()->create();
    $client = Client::factory()->create();
    $consultation = Consultation::create([
        'title' => 'Cardiologia Geral',
        'slug' => 'cardiologia-geral-'.fake()->unique()->numberBetween(100, 999),
        'specialty' => 'Cardiologia',
        'price' => 250.00,
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => now()->addHour(),
        'ends_at' => now()->addHours(2),
        'status' => AppointmentStatus::Confirmed,
        'patient_name' => 'João Silva',
        'patient_phone' => '(91) 98888-7777',
        'patient_email' => 'joao@example.com',
        'cancel_token_hash' => hash('sha256', 'token1'),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    // Inicialmente não tem recebível
    expect($appointment->receivable()->exists())->toBeFalse();

    // Transiciona para Realizado (Completed)
    $appointment->update(['status' => AppointmentStatus::Completed]);

    $appointment->refresh();
    $receivable = $appointment->receivable;

    expect($receivable)->not->toBeNull()
        ->and($appointment->price_cents->cents)->toBe(25000)
        ->and($appointment->final_price_cents->cents)->toBe(25000)
        ->and($appointment->payment_status)->toBe(PaymentStatus::Pending)
        ->and($receivable->final_amount_cents->cents)->toBe(25000)
        ->and($receivable->balance_cents->cents)->toBe(25000)
        ->and($receivable->status)->toBe(ReceivableStatus::Open)
        ->and($receivable->clinic_unit_id)->toBe($unit->id)
        ->and($receivable->client_id)->toBe($client->id);
});

test('agendamento por convenio utiliza convenio_price quando disponivel', function () {
    $unit = ClinicUnit::factory()->create();
    $convenio = Convenio::firstOrCreate(['name' => 'Bradesco Saúde']);
    $exam = Exam::create([
        'title' => 'Ecocardiograma com Doppler',
        'slug' => 'eco-doppler-'.fake()->unique()->numberBetween(100, 999),
        'price' => 300.00,
        'convenio_price' => 180.00,
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'clinic_unit_id' => $unit->id,
        'convenio_id' => $convenio->id,
        'bookable_type' => 'exam',
        'bookable_id' => $exam->id,
        'starts_at' => now(),
        'ends_at' => now()->addHour(),
        'status' => AppointmentStatus::Completed,
        'patient_name' => 'Maria Souza',
        'patient_phone' => '(91) 98888-6666',
        'patient_email' => 'maria@example.com',
        'cancel_token_hash' => hash('sha256', 'token2'),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    $receivable = $appointment->fresh()->receivable;

    expect($appointment->fresh()->final_price_cents->cents)->toBe(18000)
        ->and($receivable->final_amount_cents->cents)->toBe(18000)
        ->and($receivable->convenio_id)->toBe($convenio->id);
});

test('servico createFromAppointment e idempotente', function () {
    $unit = ClinicUnit::factory()->create();
    $consultation = Consultation::create([
        'title' => 'Dermatologia',
        'slug' => 'dermato-'.fake()->unique()->numberBetween(100, 999),
        'specialty' => 'Dermatologia',
        'price' => 200.00,
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'clinic_unit_id' => $unit->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => now(),
        'ends_at' => now()->addHour(),
        'status' => AppointmentStatus::Completed,
        'patient_name' => 'Carlos Lima',
        'patient_phone' => '(91) 98888-5555',
        'patient_email' => 'carlos@example.com',
        'cancel_token_hash' => hash('sha256', 'token3'),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    $service = app(ReceivableService::class);
    $first = $service->createFromAppointment($appointment);
    $second = $service->createFromAppointment($appointment);

    expect($first->id)->toBe($second->id)
        ->and(Receivable::where('appointment_id', $appointment->id)->count())->toBe(1);
});

test('consegue aplicar desconto autorizado recalculando saldo e sincronizando com agendamento', function () {
    $unit = ClinicUnit::factory()->create();
    $receivable = Receivable::factory()->create([
        'clinic_unit_id' => $unit->id,
        'original_amount_cents' => Money::fromDecimal(200.00),
        'final_amount_cents' => Money::fromDecimal(200.00),
        'balance_cents' => Money::fromDecimal(200.00),
    ]);

    $financeUser = User::factory()->finance()->forClinicUnit($unit)->create();
    $service = app(ReceivableService::class);

    $updated = $service->applyDiscount(
        receivable: $receivable,
        discount: Money::fromDecimal(50.00),
        reason: 'Desconto convênio corporativo',
        user: $financeUser
    );

    expect($updated->discount_cents->cents)->toBe(5000)
        ->and($updated->final_amount_cents->cents)->toBe(15000)
        ->and($updated->balance_cents->cents)->toBe(15000)
        ->and($updated->discount_reason)->toBe('Desconto convênio corporativo');
});

test('recebimento total da baixa no titulo, credita conta caixa e lanca no livro-caixa', function () {
    $unit = ClinicUnit::factory()->create();
    $account = CashAccount::factory()->create(['clinic_unit_id' => $unit->id, 'type' => CashAccountType::CashDrawer]);
    $method = PaymentMethod::where('type', PaymentMethodType::Cash)->firstOrFail();
    $financeUser = User::factory()->finance()->forClinicUnit($unit)->create();
    app(CashRegisterService::class)->openSession($unit, $account, $financeUser, Money::zero());

    $receivable = Receivable::factory()->create([
        'clinic_unit_id' => $unit->id,
        'original_amount_cents' => Money::fromDecimal(150.00),
        'final_amount_cents' => Money::fromDecimal(150.00),
        'balance_cents' => Money::fromDecimal(150.00),
    ]);

    $initialBalance = $account->current_balance_cents->cents;

    $service = app(ReceivableService::class);
    $payment = $service->receive(
        receivable: $receivable,
        amount: Money::fromDecimal(150.00),
        account: $account,
        method: $method,
        paymentDate: now(),
        notes: 'Pagamento balcão em dinheiro',
        user: $financeUser
    );

    $receivable->refresh();
    $account->refresh();

    expect($payment->amount_cents->cents)->toBe(15000)
        ->and($payment->net_amount_cents->cents)->toBe(15000)
        ->and($receivable->status)->toBe(ReceivableStatus::Paid)
        ->and($receivable->paid_amount_cents->cents)->toBe(15000)
        ->and($receivable->balance_cents->cents)->toBe(0)
        ->and($receivable->paid_at)->not->toBeNull()
        ->and($account->current_balance_cents->cents)->toBe($initialBalance + 15000);

    // Livro-caixa possui transação de entrada correspondente
    $transaction = FinancialTransaction::where('payment_id', $payment->id)->first();
    expect($transaction)->not->toBeNull()
        ->and($transaction->type)->toBe(TransactionType::Income)
        ->and($transaction->amount_cents->cents)->toBe(15000);
});

test('recebimento parcial mantem titulo com saldo devedor e status Parcial', function () {
    $unit = ClinicUnit::factory()->create();
    $account = CashAccount::factory()->create(['clinic_unit_id' => $unit->id, 'type' => CashAccountType::BankAccount]);
    $method = PaymentMethod::where('type', PaymentMethodType::Pix)->firstOrFail();

    $receivable = Receivable::factory()->create([
        'clinic_unit_id' => $unit->id,
        'original_amount_cents' => Money::fromDecimal(300.00),
        'final_amount_cents' => Money::fromDecimal(300.00),
        'balance_cents' => Money::fromDecimal(300.00),
    ]);

    $service = app(ReceivableService::class);
    $service->receive(
        receivable: $receivable,
        amount: Money::fromDecimal(100.00),
        account: $account,
        method: $method,
        paymentDate: now()
    );

    $receivable->refresh();

    expect($receivable->status)->toBe(ReceivableStatus::Partial)
        ->and($receivable->paid_amount_cents->cents)->toBe(10000)
        ->and($receivable->balance_cents->cents)->toBe(20000);
});

test('estorno reverte pagamento, reabre saldo do titulo e debita conta caixa', function () {
    $unit = ClinicUnit::factory()->create();
    $account = CashAccount::factory()->create(['clinic_unit_id' => $unit->id, 'type' => CashAccountType::CashDrawer]);
    $method = PaymentMethod::where('type', PaymentMethodType::Cash)->firstOrFail();
    $financeUser = User::factory()->finance()->forClinicUnit($unit)->create();
    app(CashRegisterService::class)->openSession($unit, $account, $financeUser, Money::zero());

    $receivable = Receivable::factory()->create([
        'clinic_unit_id' => $unit->id,
        'original_amount_cents' => Money::fromDecimal(100.00),
        'final_amount_cents' => Money::fromDecimal(100.00),
        'balance_cents' => Money::fromDecimal(100.00),
    ]);

    $service = app(ReceivableService::class);
    $payment = $service->receive(
        receivable: $receivable,
        amount: Money::fromDecimal(100.00),
        account: $account,
        method: $method,
        paymentDate: now(),
        user: $financeUser
    );

    $accountBalanceBeforeRefund = $account->fresh()->current_balance_cents->cents;

    // Realiza estorno
    $refunded = $service->refund(
        payment: $payment,
        reason: 'Cancelamento a pedido do paciente',
        user: $financeUser
    );

    $receivable->refresh();
    $account->refresh();

    expect($refunded->status)->toBe(PaymentStatus::Refunded)
        ->and($refunded->refund_reason)->toBe('Cancelamento a pedido do paciente')
        ->and($receivable->status)->toBe(ReceivableStatus::Open)
        ->and($receivable->paid_amount_cents->cents)->toBe(0)
        ->and($receivable->balance_cents->cents)->toBe(10000)
        ->and($account->current_balance_cents->cents)->toBe($accountBalanceBeforeRefund - 10000);

    // Livro-caixa registrou transação de saída compensatória
    expect(FinancialTransaction::where('payment_id', $payment->id)->where('is_refund', true)->exists())->toBeTrue();
});

test('parcelamento divide valor sem perder centavos gerando parcelas mensais', function () {
    $unit = ClinicUnit::factory()->create();
    $receivable = Receivable::factory()->create([
        'clinic_unit_id' => $unit->id,
        'original_amount_cents' => Money::fromDecimal(100.00),
        'final_amount_cents' => Money::fromDecimal(100.00),
        'balance_cents' => Money::fromDecimal(100.00),
        'due_date' => '2026-12-01',
    ]);

    $service = app(ReceivableService::class);
    $installments = $service->createInstallments(
        receivable: $receivable,
        installments: 3
    );

    expect($installments)->toHaveCount(3);
    $cents = array_map(fn (Receivable $r): int => $r->final_amount_cents->cents, $installments);

    expect($cents)->toBe([3334, 3333, 3333])
        ->and(array_sum($cents))->toBe(10000)
        ->and($installments[0]->due_date->toDateString())->toBe('2026-12-01')
        ->and($installments[1]->due_date->toDateString())->toBe('2027-01-01')
        ->and($installments[2]->due_date->toDateString())->toBe('2027-02-01');
});

test('usuario de uma unidade nao pode visualizar ou receber titulo de outra unidade', function () {
    $unitA = ClinicUnit::factory()->create(['name' => 'Unidade A']);
    $unitB = ClinicUnit::factory()->create(['name' => 'Unidade B']);

    $userA = User::factory()->finance()->forClinicUnit($unitA)->create();
    $receivableB = Receivable::factory()->create(['clinic_unit_id' => $unitB->id]);

    $this->actingAs($userA);

    expect(Receivable::whereKey($receivableB->id)->exists())->toBeFalse()
        ->and($userA->can('view', $receivableB))->toBeFalse()
        ->and($userA->can('receive', $receivableB))->toBeFalse();
});

test('tela de Contas a Receber renderiza corretamente no Filament', function () {
    $unit = ClinicUnit::factory()->create();
    $finance = User::factory()->finance()->forClinicUnit($unit)->create();
    $receivable = Receivable::factory()->create(['clinic_unit_id' => $unit->id]);

    $this->actingAs($finance);

    Livewire::test(ListReceivables::class)
        ->assertSuccessful()
        ->assertSee($receivable->title_number);
});
