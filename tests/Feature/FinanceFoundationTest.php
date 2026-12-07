<?php

declare(strict_types=1);

use App\Enums\PaymentStatus;
use App\Enums\ReceivableStatus;
use App\Enums\TransactionType;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Models\ClinicUnit;
use App\Models\Concerns\BelongsToClinicUnit;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\FinancePermissions;
use App\Support\Money;
use App\Support\MoneyCast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Maatwebsite\Excel\Excel;

class ScopedFinanceFixture extends Model
{
    use BelongsToClinicUnit;

    protected $table = 'scoped_finance_fixtures';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['amount_cents' => MoneyCast::class];
    }
}

beforeEach(function () {
    Schema::create('scoped_finance_fixtures', function ($table) {
        $table->id();
        $table->foreignId('clinic_unit_id')->nullable();
        $table->unsignedBigInteger('amount_cents')->nullable();
    });
});

test('todas as permissões financeiras são cadastradas no módulo Financeiro', function () {
    foreach (FinancePermissions::slugs() as $slug) {
        expect(Permission::where('slug', $slug)->value('module'))->toBe('Financeiro');
    }
});

test('perfis recebem apenas as permissões financeiras adequadas', function () {
    $admin = Role::where('slug', 'admin')->firstOrFail();
    $finance = Role::where('slug', 'financeiro')->firstOrFail();
    $reception = Role::where('slug', 'recepcao')->firstOrFail();
    $editor = Role::where('slug', 'editor')->firstOrFail();

    foreach (FinancePermissions::slugs() as $slug) {
        expect($admin->hasPermission($slug))->toBeTrue()
            ->and($finance->hasPermission($slug))->toBeTrue()
            ->and($editor->hasPermission($slug))->toBeFalse();
    }

    expect($reception->hasPermission('receivables.receive'))->toBeTrue()
        ->and($reception->hasPermission('cash_register.operate'))->toBeTrue()
        ->and($reception->hasPermission('payables.pay'))->toBeFalse()
        ->and($reception->hasPermission('cash_register.close'))->toBeFalse()
        ->and($reception->hasPermission('finance_reports.view'))->toBeFalse()
        ->and($finance->hasPermission('units.edit'))->toBeFalse();
});

test('usuário comum sem unidade não acessa o financeiro', function () {
    $unit = ClinicUnit::factory()->create();

    $withoutUnit = User::factory()->finance()->create();
    $withUnit = User::factory()->finance()->forClinicUnit($unit)->create();
    $superadmin = User::factory()->superadmin()->create();

    expect($withoutUnit->canAccessFinance())->toBeFalse()
        ->and($withUnit->canAccessFinance())->toBeTrue()
        ->and($superadmin->canAccessFinance())->toBeTrue()
        ->and($withUnit->clinicUnit->is($unit))->toBeTrue()
        ->and($unit->users)->toHaveCount(1);
});

test('somente o superadministrador acessa outras unidades', function () {
    $unitA = ClinicUnit::factory()->create();
    $unitB = ClinicUnit::factory()->create();

    $user = User::factory()->finance()->forClinicUnit($unitA)->create();
    $superadmin = User::factory()->superadmin()->create();

    expect($user->canAccessClinicUnit($unitA->id))->toBeTrue()
        ->and($user->canAccessClinicUnit($unitB->id))->toBeFalse()
        ->and($user->canAccessClinicUnit(null))->toBeFalse()
        ->and($superadmin->canAccessClinicUnit($unitB->id))->toBeTrue();
});

test('escopo por unidade restringe registros ao usuário autenticado', function () {
    $unitA = ClinicUnit::factory()->create();
    $unitB = ClinicUnit::factory()->create();

    ScopedFinanceFixture::create(['clinic_unit_id' => $unitA->id]);
    ScopedFinanceFixture::create(['clinic_unit_id' => $unitB->id]);

    expect(ScopedFinanceFixture::count())->toBe(2);

    $this->actingAs(User::factory()->finance()->forClinicUnit($unitA)->create());
    expect(ScopedFinanceFixture::pluck('clinic_unit_id')->all())->toBe([$unitA->id]);

    $this->actingAs(User::factory()->finance()->create());
    expect(ScopedFinanceFixture::count())->toBe(0);

    $this->actingAs(User::factory()->superadmin()->create());
    expect(ScopedFinanceFixture::count())->toBe(2);
});

test('registros criados por usuário comum ficam sempre na unidade dele', function () {
    $unitA = ClinicUnit::factory()->create();
    $unitB = ClinicUnit::factory()->create();

    $this->actingAs(User::factory()->finance()->forClinicUnit($unitA)->create());

    $record = ScopedFinanceFixture::create(['clinic_unit_id' => $unitB->id]);

    expect($record->clinic_unit_id)->toBe($unitA->id);
});

test('cast Money converte centavos e rejeita decimais ambíguos', function () {
    $record = ScopedFinanceFixture::create(['amount_cents' => Money::fromDecimal(12.5)]);

    expect($record->fresh()->amount_cents)->toBeInstanceOf(Money::class)
        ->and($record->fresh()->amount_cents->cents)->toBe(1250);

    ScopedFinanceFixture::create(['amount_cents' => 12.5]);
})->throws(InvalidArgumentException::class);

test('enums financeiros possuem rótulos em português', function () {
    expect(TransactionType::Income->getLabel())->toBe('Entrada')
        ->and(TransactionType::Expense->sign())->toBe(-1)
        ->and(PaymentStatus::Partial->getLabel())->toBe('Parcialmente Pago')
        ->and(ReceivableStatus::Disallowed->getLabel())->toBe('Glosado')
        ->and(ReceivableStatus::Overdue->isOutstanding())->toBeTrue()
        ->and(ReceivableStatus::Paid->isOutstanding())->toBeFalse();
});

test('formulário de usuário exige unidade para usuários comuns', function () {
    $unit = ClinicUnit::factory()->create();
    $superadmin = User::factory()->superadmin()->create();
    $roleId = Role::where('slug', 'financeiro')->value('id');

    $this->actingAs($superadmin);

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'Financeiro Sem Unidade',
            'email' => 'sem-unidade@example.com',
            'role_id' => $roleId,
            'password' => 'senha-segura-123',
        ])
        ->call('create')
        ->assertHasFormErrors(['clinic_unit_id' => 'required']);

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'Financeiro Com Unidade',
            'email' => 'com-unidade@example.com',
            'role_id' => $roleId,
            'clinic_unit_id' => $unit->id,
            'password' => 'senha-segura-123',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(User::where('email', 'com-unidade@example.com')->value('clinic_unit_id'))->toBe($unit->id);
});

test('pacotes de PDF e Excel estão disponíveis', function () {
    $pdf = app('dompdf.wrapper')->loadHTML('<p>Relatório</p>')->output();

    expect(str_starts_with($pdf, '%PDF'))->toBeTrue()
        ->and(class_exists(Excel::class))->toBeTrue()
        ->and(app(Excel::class))->toBeInstanceOf(Excel::class);
});
