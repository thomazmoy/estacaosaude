<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Enums\CashAccountType;
use App\Enums\PaymentMethodType;
use App\Enums\PaymentStatus;
use App\Enums\ReceivableStatus;
use App\Enums\TransactionType;
use App\Models\Appointment;
use App\Models\CashAccount;
use App\Models\ClinicUnit;
use App\Models\Consultation;
use App\Models\FinancialCategory;
use App\Models\FinancialTransaction;
use App\Models\PaymentMethod;
use App\Models\SiteSetting;
use App\Services\Finance\DepositService;
use App\Services\Finance\ReceivableService;
use App\Support\Money;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->unit = ClinicUnit::create([
        'name' => 'Unidade Teste Sinal',
        'slug' => 'unidade-teste-sinal',
        'address_full' => 'Rua das Flores, 123 - Centro',
        'is_headquarters' => true,
        'order' => 1,
    ]);

    $this->cashAccount = CashAccount::create([
        'clinic_unit_id' => $this->unit->id,
        'name' => 'Conta Corrente PIX',
        'type' => CashAccountType::BankAccount,
        'current_balance_cents' => Money::fromDecimal(0.0),
        'is_active' => true,
    ]);

    $this->pixMethod = PaymentMethod::create([
        'name' => 'PIX',
        'type' => PaymentMethodType::Pix,
        'fee_percentage' => 0.0,
        'fee_fixed_cents' => Money::zero(),
        'settlement_days' => 0,
        'is_active' => true,
    ]);

    $this->depositCategory = FinancialCategory::create([
        'name' => 'Sinais e Adiantamentos de Agendamento',
        'code' => '1.01.05',
        'type' => TransactionType::Income,
        'is_active' => true,
    ]);

    FinancialCategory::create([
        'name' => 'Consultas Médicas',
        'code' => '1.01.01',
        'type' => TransactionType::Income,
        'is_active' => true,
    ]);

    FinancialCategory::create([
        'name' => 'Devolução e Estorno de Sinais',
        'code' => '2.01.05',
        'type' => TransactionType::Expense,
        'is_active' => true,
    ]);

    $this->settings = SiteSetting::current();
    $this->settings->update([
        'deposit_enabled' => true,
        'deposit_type' => 'percentage',
        'deposit_amount' => 30.0, // 30%
        'deposit_expiration_hours' => 24,
        'deposit_refund_hours_limit' => 24,
    ]);
});

it('calculates percentage deposit correctly from procedure price', function () {
    $consultation = Consultation::create([
        'title' => 'Consulta Cardiologia',
        'slug' => 'consulta-cardiologia',
        'specialty' => 'Cardiologia',
        'price' => 200.00,
    ]);

    $service = new DepositService;
    $deposit = $service->calculateDeposit($consultation, $this->settings);

    // 30% de 200 = R$ 60,00 (6000 centavos)
    expect($deposit->cents)->toBe(6000);
});

it('calculates fixed deposit correctly regardless of procedure price', function () {
    $this->settings->update([
        'deposit_type' => 'fixed',
        'deposit_amount' => 50.0,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Dermatologia',
        'slug' => 'consulta-dermatologia',
        'specialty' => 'Dermatologia',
        'price' => 350.00,
    ]);

    $service = new DepositService;
    $deposit = $service->calculateDeposit($consultation, $this->settings);

    expect($deposit->cents)->toBe(5000);
});

it('uses procedure-specific deposit when deposit_type is per_procedure', function () {
    $this->settings->update([
        'deposit_type' => 'per_procedure',
        'deposit_amount' => 0.0,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Oftalmologia',
        'slug' => 'consulta-oftalmologia',
        'specialty' => 'Oftalmologia',
        'price' => 250.00,
        'deposit_amount' => 85.00,
    ]);

    $service = new DepositService;
    $deposit = $service->calculateDeposit($consultation, $this->settings);

    expect($deposit->cents)->toBe(8500);
});

it('calculates expiration date capped before appointment starts_at', function () {
    $service = new DepositService;

    // Consulta para daqui a 5 horas
    $startsAt = Carbon::now()->addHours(5);
    $expiration = $service->calculateExpiration($startsAt, $this->settings);

    // Deve expirar 15 minutos antes do início (4h45 a partir de agora)
    expect($expiration->lessThan($startsAt))->toBeTrue();
    expect((int) round($expiration->diffInMinutes($startsAt)))->toBe(15);
});

it('confirms deposit payment and creates immutable ledger entry and credits unit account', function () {
    $appointment = Appointment::create([
        'clinic_unit_id' => $this->unit->id,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'starts_at' => now()->addDays(2),
        'ends_at' => now()->addDays(2)->addMinutes(30),
        'status' => AppointmentStatus::AwaitingDeposit,
        'patient_name' => 'Carlos Silva',
        'patient_phone' => '11999999999',
        'patient_email' => 'carlos@teste.com',
        'cancel_token_hash' => hash('sha256', 'token1'),
        'consent_at' => now(),
        'consent_text' => 'Termo de consentimento aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
        'deposit_required' => true,
        'deposit_amount_cents' => Money::fromDecimal(60.00),
        'deposit_status' => 'pending',
    ]);

    $service = new DepositService;
    $payment = $service->confirmDeposit($appointment, $this->cashAccount, $this->pixMethod);

    expect($payment)->not->toBeNull()
        ->and($payment->amount_cents->cents)->toBe(6000)
        ->and($appointment->fresh()->status)->toBe(AppointmentStatus::Confirmed)
        ->and($appointment->fresh()->deposit_status)->toBe('paid')
        ->and($appointment->fresh()->deposit_payment_id)->toBe($payment->id);

    // Conta creditada em R$ 60,00
    expect($this->cashAccount->fresh()->current_balance_cents->cents)->toBe(6000);

    // Transação de receita gerada no livro-caixa
    $transaction = FinancialTransaction::where('payment_id', $payment->id)->first();
    expect($transaction)->not->toBeNull()
        ->and($transaction->type)->toBe(TransactionType::Income)
        ->and($transaction->amount_cents->cents)->toBe(6000);
});

it('refunds deposit 100% when cancellation is made >= 24h before appointment', function () {
    $appointment = Appointment::create([
        'clinic_unit_id' => $this->unit->id,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'starts_at' => now()->addHours(48), // 48h antes (elegível a reembolso)
        'ends_at' => now()->addHours(48)->addMinutes(30),
        'status' => AppointmentStatus::Confirmed,
        'patient_name' => 'Mariana Souza',
        'patient_phone' => '11988888888',
        'patient_email' => 'mariana@teste.com',
        'cancel_token_hash' => hash('sha256', 'token2'),
        'consent_at' => now(),
        'consent_text' => 'Termo de consentimento aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
        'deposit_required' => true,
        'deposit_amount_cents' => Money::fromDecimal(50.00),
        'deposit_status' => 'pending',
    ]);

    $service = new DepositService;
    $service->confirmDeposit($appointment, $this->cashAccount, $this->pixMethod);

    expect($this->cashAccount->fresh()->current_balance_cents->cents)->toBe(5000);

    // Cancelamento
    $result = $service->processCancellation($appointment, 'Cancelamento pelo paciente');

    expect($result['eligible_for_refund'])->toBeTrue()
        ->and($result['refunded'])->toBeTrue()
        ->and($appointment->fresh()->status)->toBe(AppointmentStatus::Cancelled)
        ->and($appointment->fresh()->deposit_status)->toBe('refunded');

    // Saldo da conta estornado (volta a zero)
    expect($this->cashAccount->fresh()->current_balance_cents->cents)->toBe(0);
});

it('forfeits deposit when cancellation is made < 24h before appointment', function () {
    $appointment = Appointment::create([
        'clinic_unit_id' => $this->unit->id,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'starts_at' => now()->addHours(12), // Menos de 24h antes (retido/forfeited)
        'ends_at' => now()->addHours(12)->addMinutes(30),
        'status' => AppointmentStatus::Confirmed,
        'patient_name' => 'Roberto Rocha',
        'patient_phone' => '11977777777',
        'patient_email' => 'roberto@teste.com',
        'cancel_token_hash' => hash('sha256', 'token3'),
        'consent_at' => now(),
        'consent_text' => 'Termo de consentimento aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
        'deposit_required' => true,
        'deposit_amount_cents' => Money::fromDecimal(50.00),
        'deposit_status' => 'pending',
    ]);

    $service = new DepositService;
    $service->confirmDeposit($appointment, $this->cashAccount, $this->pixMethod);

    expect($this->cashAccount->fresh()->current_balance_cents->cents)->toBe(5000);

    // Cancelamento
    $result = $service->processCancellation($appointment, 'Cancelamento pelo paciente');

    expect($result['eligible_for_refund'])->toBeFalse()
        ->and($result['refunded'])->toBeFalse()
        ->and($appointment->fresh()->status)->toBe(AppointmentStatus::Cancelled)
        ->and($appointment->fresh()->deposit_status)->toBe('forfeited');

    // Saldo retido (continua com 5000 centavos)
    expect($this->cashAccount->fresh()->current_balance_cents->cents)->toBe(5000);
});

it('expires unpaid deposits automatically', function () {
    $expiredAppointment = Appointment::create([
        'clinic_unit_id' => $this->unit->id,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'starts_at' => now()->addDays(3),
        'ends_at' => now()->addDays(3)->addMinutes(30),
        'status' => AppointmentStatus::AwaitingDeposit,
        'patient_name' => 'Paciente Expirado',
        'patient_phone' => '11966666666',
        'patient_email' => 'expirado@teste.com',
        'cancel_token_hash' => hash('sha256', 'token4'),
        'consent_at' => now(),
        'consent_text' => 'Termo de consentimento aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
        'deposit_required' => true,
        'deposit_amount_cents' => Money::fromDecimal(40.00),
        'deposit_status' => 'pending',
        'deposit_expires_at' => now()->subHour(), // Expirou há 1 hora
    ]);

    $validAppointment = Appointment::create([
        'clinic_unit_id' => $this->unit->id,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'starts_at' => now()->addDays(3),
        'ends_at' => now()->addDays(3)->addMinutes(30),
        'status' => AppointmentStatus::AwaitingDeposit,
        'patient_name' => 'Paciente Válido',
        'patient_phone' => '11955555555',
        'patient_email' => 'valido@teste.com',
        'cancel_token_hash' => hash('sha256', 'token5'),
        'consent_at' => now(),
        'consent_text' => 'Termo de consentimento aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
        'deposit_required' => true,
        'deposit_amount_cents' => Money::fromDecimal(40.00),
        'deposit_status' => 'pending',
        'deposit_expires_at' => now()->addHours(10), // Ainda válido
    ]);

    $service = new DepositService;
    $count = $service->expireUnpaidDeposits();

    expect($count)->toBe(1)
        ->and($expiredAppointment->fresh()->status)->toBe(AppointmentStatus::Cancelled)
        ->and($expiredAppointment->fresh()->deposit_status)->toBe('expired')
        ->and($validAppointment->fresh()->status)->toBe(AppointmentStatus::AwaitingDeposit);
});

it('deducts paid deposit when receivable is generated upon appointment completion', function () {
    $consultation = Consultation::create([
        'title' => 'Consulta Ortopedia',
        'slug' => 'consulta-ortopedia',
        'specialty' => 'Ortopedia',
        'price' => 200.00,
    ]);

    $appointment = Appointment::create([
        'clinic_unit_id' => $this->unit->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => now()->addDay(),
        'ends_at' => now()->addDay()->addMinutes(30),
        'status' => AppointmentStatus::Confirmed,
        'patient_name' => 'Ana Paula',
        'patient_phone' => '11944444444',
        'patient_email' => 'anapaula@teste.com',
        'cancel_token_hash' => hash('sha256', 'token6'),
        'consent_at' => now(),
        'consent_text' => 'Termo de consentimento aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
        'deposit_required' => true,
        'deposit_amount_cents' => Money::fromDecimal(60.00), // Sinal de R$ 60
        'deposit_status' => 'pending',
    ]);

    $depositService = new DepositService;
    $depositService->confirmDeposit($appointment, $this->cashAccount, $this->pixMethod);

    // Conclusão do atendimento gera o Receivable via ReceivableService
    $receivableService = new ReceivableService;
    $receivable = $receivableService->createFromAppointment($appointment->fresh());

    expect($receivable)->not->toBeNull()
        ->and($receivable->original_amount_cents->cents)->toBe(20000) // R$ 200
        ->and($receivable->paid_amount_cents->cents)->toBe(6000)     // R$ 60 já pagos
        ->and($receivable->balance_cents->cents)->toBe(14000)        // Saldo de R$ 140
        ->and($receivable->status)->toBe(ReceivableStatus::Partial)
        ->and($appointment->fresh()->payment_status)->toBe(PaymentStatus::Partial);
});
