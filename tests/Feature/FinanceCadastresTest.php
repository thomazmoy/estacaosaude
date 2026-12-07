<?php

declare(strict_types=1);

use App\Enums\CashAccountType;
use App\Enums\PaymentMethodType;
use App\Enums\TransactionType;
use App\Filament\Resources\CashAccounts\Pages\CreateCashAccount;
use App\Filament\Resources\CostCenters\Pages\CreateCostCenter;
use App\Filament\Resources\FinancialCategories\Pages\CreateFinancialCategory;
use App\Filament\Resources\PaymentMethods\Pages\CreatePaymentMethod;
use App\Filament\Resources\Suppliers\Pages\CreateSupplier;
use App\Models\CashAccount;
use App\Models\ClinicUnit;
use App\Models\CostCenter;
use App\Models\FinancialCategory;
use App\Models\PaymentMethod;
use App\Models\Supplier;
use App\Models\User;
use App\Support\Money;
use Database\Seeders\FinancialCadastresSeeder;
use Livewire\Livewire;

test('seeder financeiro cadastra plano de contas, formas de pagamento, caixas e centros de custo', function () {
    $unit = ClinicUnit::factory()->create();

    $this->seed(FinancialCadastresSeeder::class);

    expect(FinancialCategory::where('type', TransactionType::Income)->count())->toBeGreaterThanOrEqual(5)
        ->and(FinancialCategory::where('type', TransactionType::Expense)->count())->toBeGreaterThanOrEqual(8)
        ->and(PaymentMethod::where('type', PaymentMethodType::Pix)->exists())->toBeTrue()
        ->and(PaymentMethod::where('type', PaymentMethodType::Cash)->exists())->toBeTrue()
        ->and(CashAccount::where('clinic_unit_id', $unit->id)->count())->toBeGreaterThanOrEqual(2)
        ->and(CostCenter::count())->toBeGreaterThanOrEqual(3);
});

test('categorias financeiras suportam hierarquia de grupos e subcategorias', function () {
    $parent = FinancialCategory::factory()->create([
        'name' => 'Receitas Operacionais',
        'type' => TransactionType::Income,
        'parent_id' => null,
    ]);

    $child = FinancialCategory::factory()->create([
        'name' => 'Consultas Presenciais',
        'type' => TransactionType::Income,
        'parent_id' => $parent->id,
    ]);

    expect($child->parent->id)->toBe($parent->id)
        ->and($parent->children->first()->id)->toBe($child->id);
});

test('contas de caixa e contas bancarias pertencem obrigatoriamente a uma unidade fisica', function () {
    $unitA = ClinicUnit::factory()->create(['name' => 'Unidade Belém']);
    $unitB = ClinicUnit::factory()->create(['name' => 'Unidade Ananindeua']);

    $accountA = CashAccount::factory()->create([
        'clinic_unit_id' => $unitA->id,
        'name' => 'Caixa Balcão Belém',
        'type' => CashAccountType::CashDrawer,
        'initial_balance_cents' => Money::fromDecimal(150.00),
        'current_balance_cents' => Money::fromDecimal(150.00),
    ]);

    expect($accountA->clinicUnit->name)->toBe('Unidade Belém')
        ->and($accountA->initial_balance_cents->cents)->toBe(15000)
        ->and($accountA->initial_balance_cents->format())->toBe('R$ 150,00');

    // Usuário da Unidade A não vê conta da Unidade B
    $userA = User::factory()->finance()->forClinicUnit($unitA)->create();
    $accountB = CashAccount::factory()->create(['clinic_unit_id' => $unitB->id]);

    $this->actingAs($userA);
    expect(CashAccount::whereKey($accountB->id)->exists())->toBeFalse()
        ->and(CashAccount::whereKey($accountA->id)->exists())->toBeTrue();

    // Superadministrador vê ambas
    $superadmin = User::factory()->superadmin()->create();
    $this->actingAs($superadmin);
    expect(CashAccount::count())->toBe(2);
});

test('politicas de seguranca barram usuarios sem permissao de cadastro financeiro', function () {
    $unit = ClinicUnit::factory()->create();
    $editor = User::factory()->editor()->forClinicUnit($unit)->create();
    $finance = User::factory()->finance()->forClinicUnit($unit)->create();

    $this->actingAs($editor);
    $this->get('/admin/financial-categories')->assertForbidden();
    $this->get('/admin/payment-methods')->assertForbidden();
    $this->get('/admin/cash-accounts')->assertForbidden();
    $this->get('/admin/suppliers')->assertForbidden();
    $this->get('/admin/cost-centers')->assertForbidden();

    $this->actingAs($finance);
    $this->get('/admin/financial-categories')->assertSuccessful();
    $this->get('/admin/payment-methods')->assertSuccessful();
    $this->get('/admin/cash-accounts')->assertSuccessful();
    $this->get('/admin/suppliers')->assertSuccessful();
    $this->get('/admin/cost-centers')->assertSuccessful();
});

test('consegue criar categoria financeira via painel Filament', function () {
    $unit = ClinicUnit::factory()->create();
    $finance = User::factory()->finance()->forClinicUnit($unit)->create();

    $this->actingAs($finance);

    Livewire::test(CreateFinancialCategory::class)
        ->fillForm([
            'name' => 'Consultas Psiquiátricas',
            'type' => TransactionType::Income,
            'order' => 5,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(FinancialCategory::where('name', 'Consultas Psiquiátricas')->exists())->toBeTrue();
});

test('consegue criar forma de pagamento com taxa e compensacao via painel Filament', function () {
    $unit = ClinicUnit::factory()->create();
    $finance = User::factory()->finance()->forClinicUnit($unit)->create();

    $this->actingAs($finance);

    Livewire::test(CreatePaymentMethod::class)
        ->fillForm([
            'name' => 'Cartão Santander Débito',
            'type' => PaymentMethodType::DebitCard,
            'fee_percentage' => 1.99,
            'compensation_days' => 1,
            'order' => 2,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $method = PaymentMethod::where('name', 'Cartão Santander Débito')->firstOrFail();
    expect($method->fee_percentage)->toBe(1.99)
        ->and($method->compensation_days)->toBe(1);
});

test('consegue criar conta caixa com saldo inicial convertido em centavos no painel Filament', function () {
    $unit = ClinicUnit::factory()->create();
    $finance = User::factory()->finance()->forClinicUnit($unit)->create();

    $this->actingAs($finance);

    Livewire::test(CreateCashAccount::class)
        ->fillForm([
            'clinic_unit_id' => $unit->id,
            'name' => 'Gaveta Principal Manhã',
            'type' => CashAccountType::CashDrawer,
            'initial_balance_cents' => '250,50',
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $account = CashAccount::where('name', 'Gaveta Principal Manhã')->firstOrFail();
    expect($account->initial_balance_cents->cents)->toBe(25050)
        ->and($account->current_balance_cents->cents)->toBe(25050)
        ->and($account->initial_balance_cents->format())->toBe('R$ 250,50');
});

test('consegue cadastrar fornecedor e centro de custo via painel Filament', function () {
    $unit = ClinicUnit::factory()->create();
    $finance = User::factory()->finance()->forClinicUnit($unit)->create();

    $this->actingAs($finance);

    Livewire::test(CreateSupplier::class)
        ->fillForm([
            'name' => 'Distribuidora Hospitalar Norte Ltda',
            'trade_name' => 'Hospitalar Norte',
            'document' => '12.345.678/0001-90',
            'phone' => '(91) 3222-1111',
            'email' => 'contato@hospitalarnorte.com.br',
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Supplier::where('name', 'Distribuidora Hospitalar Norte Ltda')->exists())->toBeTrue();

    Livewire::test(CreateCostCenter::class)
        ->fillForm([
            'name' => 'Centro Cirúrgico Ambulatorial',
            'code' => 'CC-AMB',
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(CostCenter::where('code', 'CC-AMB')->exists())->toBeTrue();
});
