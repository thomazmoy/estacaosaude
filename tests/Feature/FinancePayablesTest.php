<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CashAccountType;
use App\Enums\PayableStatus;
use App\Enums\PaymentMethodType;
use App\Enums\RecurrenceFrequency;
use App\Enums\TransactionType;
use App\Models\CashAccount;
use App\Models\ClinicUnit;
use App\Models\CostCenter;
use App\Models\FinancialCategory;
use App\Models\FinancialTransaction;
use App\Models\Payable;
use App\Models\PaymentMethod;
use App\Models\Supplier;
use App\Models\User;
use App\Policies\PayablePolicy;
use App\Services\Finance\PayableService;
use App\Support\Money;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $suffix = uniqid();
    $this->unit1 = ClinicUnit::create([
        'name' => 'Unidade Matriz',
        'slug' => 'unidade-matriz-'.$suffix,
        'address_full' => 'Av. Principal, 1000 - Centro',
        'is_headquarters' => true,
        'order' => 1,
    ]);

    $this->unit2 = ClinicUnit::create([
        'name' => 'Unidade Filial',
        'slug' => 'unidade-filial-'.$suffix,
        'address_full' => 'Rua Secundária, 200 - Bairro',
        'is_headquarters' => false,
        'order' => 2,
    ]);

    $this->bankAccount = CashAccount::create([
        'clinic_unit_id' => $this->unit1->id,
        'name' => 'Banco do Brasil Corrente',
        'type' => CashAccountType::BankAccount,
        'current_balance_cents' => Money::fromDecimal(1000.00),
        'is_active' => true,
    ]);

    $this->cashDrawer = CashAccount::create([
        'clinic_unit_id' => $this->unit1->id,
        'name' => 'Caixa Balcão Recepção',
        'type' => CashAccountType::CashDrawer,
        'current_balance_cents' => Money::fromDecimal(200.00),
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

    $this->category = FinancialCategory::create([
        'name' => 'Materiais e Insumos Médicos',
        'code' => '2.01.01',
        'type' => TransactionType::Expense,
        'is_active' => true,
    ]);

    $this->supplier = Supplier::create([
        'clinic_unit_id' => $this->unit1->id,
        'name' => 'Distribuidora Médica Brasil Ltda',
        'document' => '12.345.678/0001-90',
        'is_active' => true,
    ]);

    $this->costCenter = CostCenter::create([
        'clinic_unit_id' => $this->unit1->id,
        'name' => 'Ambulatório',
        'code' => 'CC-AMB-01',
        'is_active' => true,
    ]);
});

it('cria conta a pagar com calculo correto de saldo e numero de titulo gerado', function () {
    $service = new PayableService;

    $payable = $service->create([
        'clinic_unit_id' => $this->unit1->id,
        'supplier_id' => $this->supplier->id,
        'financial_category_id' => $this->category->id,
        'cost_center_id' => $this->costCenter->id,
        'description' => 'Compra de luvas e seringas descartáveis',
        'due_date' => Carbon::now()->addDays(15)->toDateString(),
        'original_amount_cents' => Money::fromDecimal(500.00),
        'discount_cents' => Money::fromDecimal(50.00),
        'fine_cents' => Money::fromDecimal(10.00),
    ]);

    expect($payable)->not->toBeNull()
        ->and($payable->original_amount_cents->cents)->toBe(50000)
        ->and($payable->discount_cents->cents)->toBe(5000)
        ->and($payable->fine_cents->cents)->toBe(1000)
        ->and($payable->final_amount_cents->cents)->toBe(46000) // 500 - 50 + 10 = 460
        ->and($payable->paid_amount_cents->cents)->toBe(0)
        ->and($payable->balance_cents->cents)->toBe(46000)
        ->and($payable->status)->toBe(PayableStatus::Open)
        ->and(str_starts_with($payable->title_number, "PAG-U{$this->unit1->id}-"))->toBeTrue();
});

it('parcela conta a pagar em N parcelas sem perda de centavos', function () {
    $service = new PayableService;

    $payable = $service->create([
        'clinic_unit_id' => $this->unit1->id,
        'financial_category_id' => $this->category->id,
        'description' => 'Serviço de Manutenção de Ar Condicionado',
        'due_date' => Carbon::now()->addDays(10)->toDateString(),
        'original_amount_cents' => Money::fromDecimal(100.00), // R$ 100 dividido em 3
    ]);

    $parcels = $service->createInstallments($payable, 3);

    expect($parcels)->toHaveCount(3);

    // Divisão de 10000 centavos em 3 partes: 3334, 3333, 3333
    $sumCents = $parcels->sum(fn (Payable $p) => $p->final_amount_cents->cents);
    expect($sumCents)->toBe(10000)
        ->and($parcels[0]->final_amount_cents->cents)->toBe(3334)
        ->and($parcels[1]->final_amount_cents->cents)->toBe(3333)
        ->and($parcels[2]->final_amount_cents->cents)->toBe(3333)
        ->and($parcels[1]->parent_id)->toBe($parcels[0]->id);
});

it('realiza baixa total de conta a pagar debitando a conta caixa e lancando despesa no livro-caixa', function () {
    $service = new PayableService;

    $payable = $service->create([
        'clinic_unit_id' => $this->unit1->id,
        'financial_category_id' => $this->category->id,
        'description' => 'Conta de Energia Elétrica',
        'due_date' => Carbon::now()->toDateString(),
        'original_amount_cents' => Money::fromDecimal(350.00),
    ]);

    expect($this->bankAccount->current_balance_cents->cents)->toBe(100000); // R$ 1.000

    $payment = $service->pay(
        payable: $payable,
        amount: Money::fromDecimal(350.00),
        account: $this->bankAccount,
        method: $this->pixMethod,
        paymentDate: Carbon::now()
    );

    expect($payment)->not->toBeNull()
        ->and($payment->amount_cents->cents)->toBe(35000)
        ->and($payable->fresh()->status)->toBe(PayableStatus::Paid)
        ->and($payable->fresh()->balance_cents->cents)->toBe(0)
        ->and($this->bankAccount->fresh()->current_balance_cents->cents)->toBe(65000); // 1000 - 350 = 650

    // Registro no livro-caixa
    $tx = FinancialTransaction::where('payable_payment_id', $payment->id)->first();
    expect($tx)->not->toBeNull()
        ->and($tx->type)->toBe(TransactionType::Expense)
        ->and($tx->amount_cents->cents)->toBe(35000);
});

it('realiza baixa parcial de conta a pagar mantendo saldo devedor e status Partial', function () {
    $service = new PayableService;

    $payable = $service->create([
        'clinic_unit_id' => $this->unit1->id,
        'financial_category_id' => $this->category->id,
        'description' => 'Serviços de Laboratório Externo',
        'due_date' => Carbon::now()->toDateString(),
        'original_amount_cents' => Money::fromDecimal(200.00),
    ]);

    $service->pay(
        payable: $payable,
        amount: Money::fromDecimal(80.00),
        account: $this->bankAccount,
        method: $this->pixMethod,
        paymentDate: Carbon::now()
    );

    expect($payable->fresh()->status)->toBe(PayableStatus::Partial)
        ->and($payable->fresh()->paid_amount_cents->cents)->toBe(8000)
        ->and($payable->fresh()->balance_cents->cents)->toBe(12000)
        ->and($this->bankAccount->fresh()->current_balance_cents->cents)->toBe(92000); // 1000 - 80 = 920
});

it('estorna pagamento de conta a pagar restituindo a conta bancaria e reabrindo o saldo', function () {
    $service = new PayableService;

    $payable = $service->create([
        'clinic_unit_id' => $this->unit1->id,
        'financial_category_id' => $this->category->id,
        'description' => 'Conserto de Impressora',
        'due_date' => Carbon::now()->toDateString(),
        'original_amount_cents' => Money::fromDecimal(150.00),
    ]);

    $payment = $service->pay(
        payable: $payable,
        amount: Money::fromDecimal(150.00),
        account: $this->bankAccount,
        method: $this->pixMethod,
        paymentDate: Carbon::now()
    );

    expect($this->bankAccount->fresh()->current_balance_cents->cents)->toBe(85000)
        ->and($payable->fresh()->status)->toBe(PayableStatus::Paid);

    // Estorno
    $service->refundPayment($payment, 'Pagamento em duplicidade');

    expect($this->bankAccount->fresh()->current_balance_cents->cents)->toBe(100000) // Restaurado para 1000
        ->and($payable->fresh()->status)->toBe(PayableStatus::Open)
        ->and($payable->fresh()->balance_cents->cents)->toBe(15000);

    // Transação de estorno registrada
    $refundTx = FinancialTransaction::where('payable_id', $payable->id)
        ->where('is_refund', true)
        ->first();
    expect($refundTx)->not->toBeNull()
        ->and($refundTx->type)->toBe(TransactionType::Income)
        ->and($refundTx->amount_cents->cents)->toBe(15000);
});

it('realiza transferencia entre contas de forma atomica com saida na origem e entrada no destino', function () {
    $service = new PayableService;

    expect($this->bankAccount->current_balance_cents->cents)->toBe(100000) // R$ 1.000
        ->and($this->cashDrawer->current_balance_cents->cents)->toBe(20000);  // R$ 200

    $transfer = $service->transfer(
        fromAccount: $this->bankAccount,
        toAccount: $this->cashDrawer,
        amount: Money::fromDecimal(250.00),
        transferDate: Carbon::now(),
        description: 'Saque para suprimento do caixa da recepção'
    );

    expect($transfer)->not->toBeNull()
        ->and($this->bankAccount->fresh()->current_balance_cents->cents)->toBe(75000) // 1000 - 250 = 750
        ->and($this->cashDrawer->fresh()->current_balance_cents->cents)->toBe(45000);  // 200 + 250 = 450

    // Duas transações registradas no livro-caixa com o mesmo transfer_id
    $txs = FinancialTransaction::where('account_transfer_id', $transfer->id)->get();
    expect($txs)->toHaveCount(2);

    $expenseTx = $txs->firstWhere('type', TransactionType::Expense);
    $incomeTx = $txs->firstWhere('type', TransactionType::Income);

    expect($expenseTx->cash_account_id)->toBe($this->bankAccount->id)
        ->and($incomeTx->cash_account_id)->toBe($this->cashDrawer->id);
});

it('gera titulos de contas a pagar recorrentes de forma idempotente', function () {
    $service = new PayableService;

    // Conta recorrente mensal com vencimento hoje
    $recurrent = $service->create([
        'clinic_unit_id' => $this->unit1->id,
        'financial_category_id' => $this->category->id,
        'description' => 'Aluguel do Imóvel da Unidade',
        'due_date' => Carbon::today()->subMonth()->toDateString(),
        'original_amount_cents' => Money::fromDecimal(2500.00),
        'is_recurrent' => true,
        'recurrence_frequency' => RecurrenceFrequency::Monthly,
    ]);

    $count = $service->generateRecurrences(Carbon::today());
    expect($count)->toBe(1);

    // Se rodar novamente, deve ser idempotente e não duplicar
    $countAgain = $service->generateRecurrences(Carbon::today());
    expect($countAgain)->toBe(0);
});

it('impede baixa com valor superior ao saldo ou valor zero', function () {
    $service = new PayableService;

    $payable = $service->create([
        'clinic_unit_id' => $this->unit1->id,
        'financial_category_id' => $this->category->id,
        'description' => 'Conta Teste Excedente',
        'due_date' => Carbon::now()->toDateString(),
        'original_amount_cents' => Money::fromDecimal(100.00),
    ]);

    expect(fn () => $service->pay(
        payable: $payable,
        amount: Money::fromDecimal(150.00), // Excede os R$ 100
        account: $this->bankAccount,
        method: $this->pixMethod,
        paymentDate: Carbon::now()
    ))->toThrow(\InvalidArgumentException::class);

    expect(fn () => $service->pay(
        payable: $payable,
        amount: Money::zero(), // Valor zero
        account: $this->bankAccount,
        method: $this->pixMethod,
        paymentDate: Carbon::now()
    ))->toThrow(\InvalidArgumentException::class);
});

it('impede transferencia entre a mesma conta', function () {
    $service = new PayableService;

    expect(fn () => $service->transfer(
        fromAccount: $this->bankAccount,
        toAccount: $this->bankAccount, // Mesma conta
        amount: Money::fromDecimal(50.00),
        transferDate: Carbon::now(),
        description: 'Transferência inválida para a mesma conta'
    ))->toThrow(\InvalidArgumentException::class);
});

it('permite acesso a contas a pagar apenas com permissao adequada', function () {
    $userWithoutPermission = User::factory()->create([
        'clinic_unit_id' => $this->unit1->id,
        'role_id' => null,
        'is_superadmin' => false,
    ]);

    $payable = Payable::create([
        'clinic_unit_id' => $this->unit1->id,
        'financial_category_id' => $this->category->id,
        'title_number' => 'PAG-TEST-001',
        'description' => 'Despesa Teste Permissão',
        'due_date' => now()->toDateString(),
        'original_amount_cents' => Money::fromDecimal(100.00),
        'final_amount_cents' => Money::fromDecimal(100.00),
        'balance_cents' => Money::fromDecimal(100.00),
    ]);

    $policy = new PayablePolicy;

    // Sem permissão: não pode visualizar nem pagar
    expect($policy->view($userWithoutPermission, $payable))->toBeFalse()
        ->and($policy->pay($userWithoutPermission, $payable))->toBeFalse();

    // Usuário de outra unidade não pode visualizar mesmo que tenha permissão
    $userOtherUnit = User::factory()->create([
        'clinic_unit_id' => $this->unit2->id,
        'is_superadmin' => false,
    ]);
    expect($policy->view($userOtherUnit, $payable))->toBeFalse();
});
