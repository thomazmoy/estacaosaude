<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CashAccountType;
use App\Enums\CashMovementType;
use App\Enums\CashRegisterStatus;
use App\Enums\PaymentMethodType;
use App\Enums\TransactionType;
use App\Models\CashAccount;
use App\Models\ClinicUnit;
use App\Models\FinancialTransaction;
use App\Models\PaymentMethod;
use App\Models\Receivable;
use App\Models\User;
use App\Services\Finance\CashRegisterService;
use App\Services\Finance\ReceivableService;
use App\Support\Money;
use Database\Seeders\FinancialCadastresSeeder;
use DomainException;
use InvalidArgumentException;

beforeEach(function () {
    $this->seed(FinancialCadastresSeeder::class);
});

test('operador pode abrir sessao de caixa com troco inicial', function () {
    $unit = ClinicUnit::factory()->create();
    $account = CashAccount::factory()->create([
        'clinic_unit_id' => $unit->id,
        'type' => CashAccountType::CashDrawer,
        'initial_balance_cents' => Money::fromDecimal(100.00),
        'current_balance_cents' => Money::fromDecimal(100.00),
    ]);
    $user = User::factory()->finance()->forClinicUnit($unit)->create();

    $service = app(CashRegisterService::class);
    $session = $service->openSession($unit, $account, $user, Money::fromDecimal(100.00));

    expect($session->status)->toBe(CashRegisterStatus::Open)
        ->and($session->opening_balance_cents->cents)->toBe(10000)
        ->and($session->total_in_cents->cents)->toBe(0)
        ->and($session->total_out_cents->cents)->toBe(0)
        ->and($session->expected_balance_cents->cents)->toBe(10000)
        ->and($session->clinic_unit_id)->toBe($unit->id)
        ->and($session->cash_account_id)->toBe($account->id)
        ->and($session->user_id)->toBe($user->id)
        ->and($session->isOpen())->toBeTrue();
});

test('nao permite abrir duas sessoes concorrentes para a mesma conta de caixa', function () {
    $unit = ClinicUnit::factory()->create();
    $account = CashAccount::factory()->create([
        'clinic_unit_id' => $unit->id,
        'type' => CashAccountType::CashDrawer,
    ]);
    $user = User::factory()->finance()->forClinicUnit($unit)->create();

    $service = app(CashRegisterService::class);
    $service->openSession($unit, $account, $user, Money::fromDecimal(50.00));

    expect(fn () => $service->openSession($unit, $account, $user, Money::fromDecimal(50.00)))
        ->toThrow(DomainException::class, 'Já existe uma sessão de caixa aberta');
});

test('nao permite abrir sessao para conta de outra unidade', function () {
    $unitA = ClinicUnit::factory()->create();
    $unitB = ClinicUnit::factory()->create();
    $accountB = CashAccount::factory()->create([
        'clinic_unit_id' => $unitB->id,
        'type' => CashAccountType::CashDrawer,
    ]);
    $userA = User::factory()->finance()->forClinicUnit($unitA)->create();

    $service = app(CashRegisterService::class);

    expect(fn () => $service->openSession($unitA, $accountB, $userA, Money::zero()))
        ->toThrow(InvalidArgumentException::class, 'não pertence à unidade');
});

test('suprimento adiciona dinheiro ao caixa, credita conta e lanca no livro-caixa', function () {
    $unit = ClinicUnit::factory()->create();
    $account = CashAccount::factory()->create([
        'clinic_unit_id' => $unit->id,
        'type' => CashAccountType::CashDrawer,
        'current_balance_cents' => Money::fromDecimal(100.00),
    ]);
    $user = User::factory()->finance()->forClinicUnit($unit)->create();

    $service = app(CashRegisterService::class);
    $session = $service->openSession($unit, $account, $user, Money::fromDecimal(100.00));

    $movement = $service->addMovement(
        session: $session,
        user: $user,
        type: CashMovementType::Suprimento,
        amount: Money::fromDecimal(50.00),
        reason: 'Reforço de moedas para troco'
    );

    $session->refresh();
    $account->refresh();

    expect($movement->type)->toBe(CashMovementType::Suprimento)
        ->and($movement->amount_cents->cents)->toBe(5000)
        ->and($session->total_in_cents->cents)->toBe(5000)
        ->and($session->expected_balance_cents->cents)->toBe(15000)
        ->and($account->current_balance_cents->cents)->toBe(15000);

    // Livro-caixa possui transação de entrada associada à sessão
    $tx = FinancialTransaction::where('id', $movement->financial_transaction_id)->first();
    expect($tx)->not->toBeNull()
        ->and($tx->type)->toBe(TransactionType::Income)
        ->and($tx->amount_cents->cents)->toBe(5000)
        ->and($tx->cash_register_session_id)->toBe($session->id);
});

test('sangria retira dinheiro do caixa, debita conta e lanca no livro-caixa', function () {
    $unit = ClinicUnit::factory()->create();
    $account = CashAccount::factory()->create([
        'clinic_unit_id' => $unit->id,
        'type' => CashAccountType::CashDrawer,
        'current_balance_cents' => Money::fromDecimal(500.00),
    ]);
    $user = User::factory()->finance()->forClinicUnit($unit)->create();

    $service = app(CashRegisterService::class);
    $session = $service->openSession($unit, $account, $user, Money::fromDecimal(100.00));

    $movement = $service->addMovement(
        session: $session,
        user: $user,
        type: CashMovementType::Sangria,
        amount: Money::fromDecimal(200.00),
        reason: 'Transferência de excesso para cofre de segurança'
    );

    $session->refresh();
    $account->refresh();

    expect($movement->type)->toBe(CashMovementType::Sangria)
        ->and($movement->amount_cents->cents)->toBe(20000)
        ->and($session->total_out_cents->cents)->toBe(20000)
        ->and($session->expected_balance_cents->cents)->toBe(-10000) // 100 abertura - 200 sangria
        ->and($account->current_balance_cents->cents)->toBe(30000);

    // Livro-caixa possui transação de despesa associada à sessão
    $tx = FinancialTransaction::where('id', $movement->financial_transaction_id)->first();
    expect($tx)->not->toBeNull()
        ->and($tx->type)->toBe(TransactionType::Expense)
        ->and($tx->amount_cents->cents)->toBe(20000)
        ->and($tx->cash_register_session_id)->toBe($session->id);
});

test('nao permite sangria ou suprimento em sessao fechada', function () {
    $unit = ClinicUnit::factory()->create();
    $account = CashAccount::factory()->create([
        'clinic_unit_id' => $unit->id,
        'type' => CashAccountType::CashDrawer,
        'current_balance_cents' => Money::fromDecimal(200.00),
    ]);
    $user = User::factory()->finance()->forClinicUnit($unit)->create();

    $service = app(CashRegisterService::class);
    $session = $service->openSession($unit, $account, $user, Money::fromDecimal(200.00));
    $service->closeSession($session, $user, Money::fromDecimal(200.00));

    expect(fn () => $service->addMovement(
        session: $session,
        user: $user,
        type: CashMovementType::Sangria,
        amount: Money::fromDecimal(50.00),
        reason: 'Tentativa em caixa fechado'
    ))->toThrow(DomainException::class, 'Não é permitido lançar movimentações em uma sessão de caixa fechada');
});

test('fechamento de caixa confere valores e apura divergencia positiva sobra', function () {
    $unit = ClinicUnit::factory()->create();
    $account = CashAccount::factory()->create([
        'clinic_unit_id' => $unit->id,
        'type' => CashAccountType::CashDrawer,
        'current_balance_cents' => Money::fromDecimal(100.00),
    ]);
    $user = User::factory()->finance()->forClinicUnit($unit)->create();

    $service = app(CashRegisterService::class);
    $session = $service->openSession($unit, $account, $user, Money::fromDecimal(100.00));

    // Suprimento de 50.00 -> Esperado = 150.00
    $service->addMovement($session, $user, CashMovementType::Suprimento, Money::fromDecimal(50.00), 'Troco');

    // Fechamento informando 160.00 contado (sobra de 10.00)
    $closed = $service->closeSession(
        session: $session,
        user: $user,
        countedBalance: Money::fromDecimal(160.00),
        closingNotes: 'Sobra de R$ 10,00 constatada na conferência de moedas'
    );

    expect($closed->status)->toBe(CashRegisterStatus::Closed)
        ->and($closed->closed_at)->not->toBeNull()
        ->and($closed->closed_by_user_id)->toBe($user->id)
        ->and($closed->expected_balance_cents->cents)->toBe(15000)
        ->and($closed->counted_balance_cents->cents)->toBe(16000)
        ->and($closed->difference_cents->cents)->toBe(1000) // +10.00
        ->and($closed->closing_notes)->toContain('Sobra de R$ 10,00');
});

test('fechamento de caixa confere valores e apura divergencia negativa falta', function () {
    $unit = ClinicUnit::factory()->create();
    $account = CashAccount::factory()->create([
        'clinic_unit_id' => $unit->id,
        'type' => CashAccountType::CashDrawer,
        'current_balance_cents' => Money::fromDecimal(200.00),
    ]);
    $user = User::factory()->finance()->forClinicUnit($unit)->create();

    $service = app(CashRegisterService::class);
    $session = $service->openSession($unit, $account, $user, Money::fromDecimal(200.00));

    // Fechamento informando 180.00 contado (falta de 20.00)
    $closed = $service->closeSession(
        session: $session,
        user: $user,
        countedBalance: Money::fromDecimal(180.00),
        closingNotes: 'Falta de R$ 20,00 identificada'
    );

    expect($closed->status)->toBe(CashRegisterStatus::Closed)
        ->and($closed->expected_balance_cents->cents)->toBe(20000)
        ->and($closed->counted_balance_cents->cents)->toBe(18000)
        ->and($closed->difference_cents->cents)->toBe(-2000); // -20.00
});

test('bloqueia recebimento em dinheiro quando o caixa fisico estiver fechado', function () {
    $unit = ClinicUnit::factory()->create();
    $account = CashAccount::factory()->create([
        'clinic_unit_id' => $unit->id,
        'type' => CashAccountType::CashDrawer,
    ]);
    $method = PaymentMethod::where('type', PaymentMethodType::Cash)->firstOrFail();
    $financeUser = User::factory()->finance()->forClinicUnit($unit)->create();

    $receivable = Receivable::factory()->create([
        'clinic_unit_id' => $unit->id,
        'original_amount_cents' => Money::fromDecimal(100.00),
        'final_amount_cents' => Money::fromDecimal(100.00),
        'balance_cents' => Money::fromDecimal(100.00),
    ]);

    $service = app(ReceivableService::class);

    expect(fn () => $service->receive(
        receivable: $receivable,
        amount: Money::fromDecimal(100.00),
        account: $account,
        method: $method,
        paymentDate: now(),
        user: $financeUser
    ))->toThrow(DomainException::class, 'está com o caixa fechado');
});

test('recebimento com caixa aberto vincula sessao e atualiza total_in do caixa', function () {
    $unit = ClinicUnit::factory()->create();
    $account = CashAccount::factory()->create([
        'clinic_unit_id' => $unit->id,
        'type' => CashAccountType::CashDrawer,
        'current_balance_cents' => Money::fromDecimal(50.00),
    ]);
    $method = PaymentMethod::where('type', PaymentMethodType::Cash)->firstOrFail();
    $financeUser = User::factory()->finance()->forClinicUnit($unit)->create();

    $cashService = app(CashRegisterService::class);
    $session = $cashService->openSession($unit, $account, $financeUser, Money::fromDecimal(50.00));

    $receivable = Receivable::factory()->create([
        'clinic_unit_id' => $unit->id,
        'original_amount_cents' => Money::fromDecimal(120.00),
        'final_amount_cents' => Money::fromDecimal(120.00),
        'balance_cents' => Money::fromDecimal(120.00),
    ]);

    $recService = app(ReceivableService::class);
    $payment = $recService->receive(
        receivable: $receivable,
        amount: Money::fromDecimal(120.00),
        account: $account,
        method: $method,
        paymentDate: now(),
        user: $financeUser
    );

    $session->refresh();

    expect($payment->cash_register_session_id)->toBe($session->id)
        ->and($session->total_in_cents->cents)->toBe(12000)
        ->and($session->expected_balance_cents->cents)->toBe(17000); // 50 troco + 120 entrada
});

test('reabertura de sessao fechada exige justificativa e restaura status aberto', function () {
    $unit = ClinicUnit::factory()->create();
    $account = CashAccount::factory()->create([
        'clinic_unit_id' => $unit->id,
        'type' => CashAccountType::CashDrawer,
        'current_balance_cents' => Money::fromDecimal(100.00),
    ]);
    $user = User::factory()->finance()->forClinicUnit($unit)->create();

    $service = app(CashRegisterService::class);
    $session = $service->openSession($unit, $account, $user, Money::fromDecimal(100.00));
    $closed = $service->closeSession($session, $user, Money::fromDecimal(100.00));

    expect($closed->isClosed())->toBeTrue();

    $reopened = $service->reopenSession($closed, $user, 'Reaberto para estorno de lançamento incorreto');

    expect($reopened->isOpen())->toBeTrue()
        ->and($reopened->closed_at)->toBeNull()
        ->and($reopened->closing_notes)->toContain('Reaberto para estorno');
});
