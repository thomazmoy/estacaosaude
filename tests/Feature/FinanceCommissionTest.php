<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Enums\CashAccountType;
use App\Enums\CommissionCalculationType;
use App\Enums\CommissionEntryStatus;
use App\Enums\CommissionSettlementStatus;
use App\Enums\PayableStatus;
use App\Enums\PaymentMethodType;
use App\Enums\PublishStatus;
use App\Filament\Resources\CommissionRules\Pages\CreateCommissionRule;
use App\Models\Appointment;
use App\Models\CashAccount;
use App\Models\Client;
use App\Models\ClinicUnit;
use App\Models\CommissionEntry;
use App\Models\CommissionRule;
use App\Models\Consultation;
use App\Models\PaymentMethod;
use App\Models\Professional;
use App\Models\TeamMember;
use App\Models\User;
use App\Services\Finance\CommissionService;
use App\Services\Finance\ReceivableService;
use App\Support\Money;
use Database\Seeders\FinancialCadastresSeeder;
use Illuminate\Support\Str;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(FinancialCadastresSeeder::class);
});

function createProfessionalFixture(ClinicUnit $unit, string $name = 'Dr. Silva'): Professional
{
    $member = TeamMember::create([
        'name' => $name,
        'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 9999),
        'role_title' => 'Médico',
        'is_active' => true,
        'order' => 1,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'crm' => 'CRM/SP '.fake()->unique()->numerify('######'),
        'specialty' => 'Cardiologia',
        'is_active' => true,
    ]);

    $prof->clinicUnits()->attach($unit->id);

    return $prof;
}

test('calculo de comissao respeita regra percentual bruta e liquida de taxas de pagamento', function () {
    $unit = ClinicUnit::first();
    $prof = createProfessionalFixture($unit, 'Dra. Ana');

    // Regra com dedução de taxa de operadora (líquido)
    CommissionRule::create([
        'professional_id' => $prof->id,
        'calculation_type' => CommissionCalculationType::Percentage,
        'percentage' => 40.00,
        'deduct_payment_fees' => true,
        'is_active' => true,
    ]);

    $service = app(CommissionService::class);

    // Recebimento de R$ 200,00 com taxa de R$ 10,00 -> base = R$ 190,00 -> 40% = R$ 76,00
    $calc = $service->calculateCommission(
        professional: $prof,
        receivedAmount: Money::fromDecimal(200.00),
        feeAmount: Money::fromDecimal(10.00)
    );

    expect($calc['amount']->cents)->toBe(7600)
        ->and($calc['base']->cents)->toBe(19000)
        ->and($calc['rate'])->toBe(40.0);

    // Agora regra sem dedução de taxas (bruto)
    $prof->commissionRules()->delete();
    CommissionRule::create([
        'professional_id' => $prof->id,
        'calculation_type' => CommissionCalculationType::Percentage,
        'percentage' => 50.00,
        'deduct_payment_fees' => false,
        'is_active' => true,
    ]);

    // R$ 200,00 -> 50% = R$ 100,00
    $calcBruto = $service->calculateCommission(
        professional: $prof,
        receivedAmount: Money::fromDecimal(200.00),
        feeAmount: Money::fromDecimal(10.00)
    );

    expect($calcBruto['amount']->cents)->toBe(10000)
        ->and($calcBruto['base']->cents)->toBe(20000);
});

test('calculo de comissao com valor fixo calcula proporcionalidade em recebimentos parciais', function () {
    $unit = ClinicUnit::first();
    $prof = createProfessionalFixture($unit, 'Dr. Roberto');

    CommissionRule::create([
        'professional_id' => $prof->id,
        'calculation_type' => CommissionCalculationType::FixedAmount,
        'fixed_amount_cents' => Money::fromDecimal(80.00),
        'is_active' => true,
    ]);

    $service = app(CommissionService::class);

    // Recebimento total: R$ 300 de R$ 300 -> comissão fixa R$ 80,00
    $calcTotal = $service->calculateCommission(
        professional: $prof,
        receivedAmount: Money::fromDecimal(300.00),
        feeAmount: Money::zero(),
        totalProcedurePrice: Money::fromDecimal(300.00)
    );

    expect($calcTotal['amount']->cents)->toBe(8000);

    // Recebimento parcial: R$ 150 de R$ 300 (50%) -> comissão R$ 40,00
    $calcParcial = $service->calculateCommission(
        professional: $prof,
        receivedAmount: Money::fromDecimal(150.00),
        feeAmount: Money::zero(),
        totalProcedurePrice: Money::fromDecimal(300.00)
    );

    expect($calcParcial['amount']->cents)->toBe(4000);
});

test('hierarquia de regras seleciona a regra mais especifica por procedimento', function () {
    $unit = ClinicUnit::first();
    $prof = createProfessionalFixture($unit, 'Dr. Especialista');

    $consultation = Consultation::create([
        'title' => 'Cardiologia Avançada',
        'specialty' => 'Cardiologia',
        'slug' => 'cardio-avancada-'.fake()->unique()->numberBetween(100, 999),
        'price' => 300.00,
        'is_active' => true,
    ]);

    // 1. Regra geral padrão: 30%
    CommissionRule::create([
        'professional_id' => $prof->id,
        'calculation_type' => CommissionCalculationType::Percentage,
        'percentage' => 30.00,
        'is_active' => true,
    ]);

    // 2. Regra por tipo (consultation): 40%
    CommissionRule::create([
        'professional_id' => $prof->id,
        'procedure_type' => 'consultation',
        'calculation_type' => CommissionCalculationType::Percentage,
        'percentage' => 40.00,
        'is_active' => true,
    ]);

    // 3. Regra por procedimento específico: 60%
    CommissionRule::create([
        'professional_id' => $prof->id,
        'procedure_type' => 'consultation',
        'procedure_id' => $consultation->id,
        'calculation_type' => CommissionCalculationType::Percentage,
        'percentage' => 60.00,
        'is_active' => true,
    ]);

    $service = app(CommissionService::class);

    // Procedimento específico bate na regra de 60%
    $ruleExata = $service->findRule($prof, 'consultation', $consultation->id);
    expect($ruleExata)->not->toBeNull()
        ->and((float) $ruleExata->percentage)->toBe(60.0);

    // Outra consulta bate na regra de 40%
    $ruleTipo = $service->findRule($prof, 'consultation', 99999);
    expect($ruleTipo)->not->toBeNull()
        ->and((float) $ruleTipo->percentage)->toBe(40.0);

    // Exame bate na regra geral de 30%
    $ruleGeral = $service->findRule($prof, 'exam', 1);
    expect($ruleGeral)->not->toBeNull()
        ->and((float) $ruleGeral->percentage)->toBe(30.0);
});

test('recebimento no ReceivableService cria lancamento de comissao pendente no regime de caixa', function () {
    $unit = ClinicUnit::first();
    $prof = createProfessionalFixture($unit, 'Dr. Plantonista');

    // Regra: 50% sobre o recebimento (sem dedução de taxas)
    CommissionRule::create([
        'professional_id' => $prof->id,
        'calculation_type' => CommissionCalculationType::Percentage,
        'percentage' => 50.00,
        'deduct_payment_fees' => false,
        'is_active' => true,
    ]);

    $client = Client::create([
        'clinic_unit_id' => $unit->id,
        'name' => 'Paciente Comissao',
        'cpf' => fake()->unique()->numerify('###.###.###-##'),
        'phone' => '(11) 98888-7777',
        'birth_date' => '1990-01-01',
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Plantão',
        'specialty' => 'Clínica Médica',
        'slug' => 'consulta-plantao-'.fake()->unique()->numberBetween(100, 999),
        'price' => 250.00,
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'status' => AppointmentStatus::Completed,
        'starts_at' => now(),
        'ends_at' => now()->addMinutes(30),
        'patient_name' => $client->name,
        'patient_phone' => '(11) 98888-7777',
        'patient_email' => 'paciente.comissao@teste.com',
        'cancel_token_hash' => hash('sha256', fake()->uuid()),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
        'price_cents' => Money::fromDecimal(250.00),
        'final_price_cents' => Money::fromDecimal(250.00),
    ]);

    $receivableService = app(ReceivableService::class);
    $receivable = $receivableService->createFromAppointment($appointment);

    $account = CashAccount::where('type', CashAccountType::BankAccount)->first();
    $method = PaymentMethod::where('type', PaymentMethodType::Cash)->first();

    // Recebe R$ 250,00
    $payment = $receivableService->receive(
        receivable: $receivable,
        amount: Money::fromDecimal(250.00),
        account: $account,
        method: $method,
        paymentDate: now()->toDateString()
    );

    // Verifica que gerou CommissionEntry
    $entry = CommissionEntry::where('payment_id', $payment->id)->first();
    expect($entry)->not->toBeNull()
        ->and($entry->status)->toBe(CommissionEntryStatus::Pending)
        ->and($entry->professional_id)->toBe($prof->id)
        ->and($entry->commission_amount_cents->cents)->toBe(12500) // 50% de 250 = 125
        ->and($entry->base_amount_cents->cents)->toBe(25000);
});

test('estorno de recebimento cancela lancamento de comissao', function () {
    $unit = ClinicUnit::first();
    $prof = createProfessionalFixture($unit, 'Dr. Estorno');

    CommissionRule::create([
        'professional_id' => $prof->id,
        'calculation_type' => CommissionCalculationType::Percentage,
        'percentage' => 30.00,
        'deduct_payment_fees' => false,
        'is_active' => true,
    ]);

    $client = Client::create([
        'clinic_unit_id' => $unit->id,
        'name' => 'Paciente Estorno',
        'cpf' => fake()->unique()->numerify('###.###.###-##'),
        'phone' => '(11) 98888-7777',
        'birth_date' => '1990-01-01',
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Teste',
        'specialty' => 'Clínica Geral',
        'slug' => 'consulta-teste-'.fake()->unique()->numberBetween(100, 999),
        'price' => 100.00,
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'status' => AppointmentStatus::Completed,
        'starts_at' => now(),
        'ends_at' => now()->addMinutes(30),
        'patient_name' => $client->name,
        'patient_phone' => '(11) 98888-7777',
        'patient_email' => 'paciente.estorno@teste.com',
        'cancel_token_hash' => hash('sha256', fake()->uuid()),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
        'price_cents' => Money::fromDecimal(100.00),
        'final_price_cents' => Money::fromDecimal(100.00),
    ]);

    $receivableService = app(ReceivableService::class);
    $receivable = $receivableService->createFromAppointment($appointment);
    $account = CashAccount::where('type', CashAccountType::BankAccount)->first();
    $method = PaymentMethod::where('type', PaymentMethodType::Cash)->first();

    $payment = $receivableService->receive(
        receivable: $receivable,
        amount: Money::fromDecimal(100.00),
        account: $account,
        method: $method,
        paymentDate: now()->toDateString()
    );

    $entry = CommissionEntry::where('payment_id', $payment->id)->first();
    expect($entry->status)->toBe(CommissionEntryStatus::Pending);

    // Realiza estorno do recebimento
    $receivableService->refund($payment, 'Desistência do atendimento');

    $entry->refresh();
    expect($entry->status)->toBe(CommissionEntryStatus::Cancelled)
        ->and($entry->cancellation_reason)->toBe('Desistência do atendimento');
});

test('fechamento de repasse agrupa lancamentos, gera conta a pagar ao aprovar e cancelamento restaura pendencias', function () {
    $unit = ClinicUnit::first();
    $prof = createProfessionalFixture($unit, 'Dr. Fechamento');

    CommissionRule::create([
        'professional_id' => $prof->id,
        'calculation_type' => CommissionCalculationType::Percentage,
        'percentage' => 50.00,
        'deduct_payment_fees' => false,
        'is_active' => true,
    ]);

    $client = Client::create([
        'clinic_unit_id' => $unit->id,
        'name' => 'Paciente Grupo',
        'cpf' => fake()->unique()->numerify('###.###.###-##'),
        'phone' => '(11) 98888-7777',
        'birth_date' => '1990-01-01',
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Repasse',
        'specialty' => 'Clínica Geral',
        'slug' => 'consulta-repasse-'.fake()->unique()->numberBetween(100, 999),
        'price' => 200.00,
        'is_active' => true,
    ]);

    $receivableService = app(ReceivableService::class);
    $account = CashAccount::where('type', CashAccountType::BankAccount)->first();
    $method = PaymentMethod::where('type', PaymentMethodType::Cash)->first();

    // Cria 2 atendimentos com recebimentos
    for ($i = 1; $i <= 2; $i++) {
        $appt = Appointment::create([
            'clinic_unit_id' => $unit->id,
            'client_id' => $client->id,
            'professional_id' => $prof->id,
            'bookable_type' => 'consultation',
            'bookable_id' => $consultation->id,
            'status' => AppointmentStatus::Completed,
            'starts_at' => now(),
            'ends_at' => now()->addMinutes(30),
            'patient_name' => "{$client->name} {$i}",
            'patient_phone' => '(11) 98888-7777',
            'patient_email' => "paciente{$i}@teste.com",
            'cancel_token_hash' => hash('sha256', fake()->uuid()),
            'consent_at' => now(),
            'consent_text' => 'Aceito',
            'ip_hash' => hash('sha256', '127.0.0.1'),
            'price_cents' => Money::fromDecimal(200.00),
            'final_price_cents' => Money::fromDecimal(200.00),
        ]);

        $rec = $receivableService->createFromAppointment($appt);
        $receivableService->receive($rec, Money::fromDecimal(200.00), $account, $method, now()->toDateString());
    }

    $service = app(CommissionService::class);

    // 1. Cria fechamento de repasse
    $settlement = $service->createSettlement(
        unit: $unit,
        professional: $prof,
        startDate: now()->startOfMonth(),
        endDate: now()->endOfMonth(),
        notes: 'Fechamento quinzenal'
    );

    expect($settlement->status)->toBe(CommissionSettlementStatus::Draft)
        ->and($settlement->total_appointments)->toBe(2)
        ->and($settlement->total_billed_cents->cents)->toBe(40000)
        ->and($settlement->total_commission_cents->cents)->toBe(20000) // 50% de 400 = 200
        ->and($settlement->entries()->count())->toBe(2);

    // 2. Aprova repasse e verifica geração do Payable
    $settlement = $service->approveSettlement(
        settlement: $settlement,
        dueDate: now()->addDays(5)
    );

    expect($settlement->status)->toBe(CommissionSettlementStatus::Approved)
        ->and($settlement->payable_id)->not->toBeNull()
        ->and($settlement->payable->original_amount_cents->cents)->toBe(20000)
        ->and($settlement->payable->status)->toBe(PayableStatus::Open);

    // 3. Cancela o repasse e verifica reversão
    $settlement = $service->cancelSettlement($settlement, 'Ajuste de comissão solicitado');

    expect($settlement->status)->toBe(CommissionSettlementStatus::Cancelled)
        ->and($settlement->payable->status)->toBe(PayableStatus::Cancelled);

    // Lançamentos retornam ao status Pending desvinculados do fechamento
    $entries = CommissionEntry::where('professional_id', $prof->id)->get();
    foreach ($entries as $e) {
        expect($e->status)->toBe(CommissionEntryStatus::Pending)
            ->and($e->commission_settlement_id)->toBeNull();
    }
});

test('isolamento multi-unidade em fechamentos de repasse impede apuracao cruzada de lancamentos', function () {
    $unitA = ClinicUnit::first();
    $unitB = ClinicUnit::factory()->create(['name' => 'Unidade Filial Campinas']);

    $prof = createProfessionalFixture($unitA, 'Dr. Multiunidade');
    $prof->clinicUnits()->attach($unitB->id);

    CommissionRule::create([
        'professional_id' => $prof->id,
        'calculation_type' => CommissionCalculationType::Percentage,
        'percentage' => 40.00,
        'deduct_payment_fees' => false,
        'is_active' => true,
    ]);

    // Cria lancamento pendente na Unidade A
    $clientA = Client::create([
        'clinic_unit_id' => $unitA->id,
        'name' => 'Paciente Unidade A',
        'cpf' => fake()->unique()->numerify('###.###.###-##'),
        'phone' => '(11) 98888-7777',
        'birth_date' => '1990-01-01',
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Geral',
        'specialty' => 'Clínica Geral',
        'slug' => 'consulta-geral-'.fake()->unique()->numberBetween(100, 999),
        'price' => 150.00,
        'is_active' => true,
    ]);

    $apptA = Appointment::create([
        'clinic_unit_id' => $unitA->id,
        'client_id' => $clientA->id,
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'status' => AppointmentStatus::Completed,
        'starts_at' => now(),
        'ends_at' => now()->addMinutes(30),
        'patient_name' => $clientA->name,
        'patient_phone' => '(11) 98888-7777',
        'patient_email' => 'pacienteA@teste.com',
        'cancel_token_hash' => hash('sha256', fake()->uuid()),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
        'price_cents' => Money::fromDecimal(150.00),
        'final_price_cents' => Money::fromDecimal(150.00),
    ]);

    $receivableService = app(ReceivableService::class);
    $accountA = CashAccount::where('clinic_unit_id', $unitA->id)->where('type', CashAccountType::BankAccount)->first();
    $method = PaymentMethod::where('type', PaymentMethodType::Cash)->first();

    $recA = $receivableService->createFromAppointment($apptA);
    $receivableService->receive($recA, Money::fromDecimal(150.00), $accountA, $method, now()->toDateString());

    $service = app(CommissionService::class);

    // Tenta fechar repasse para o profissional na Unidade B onde não há atendimentos
    expect(fn () => $service->createSettlement(
        unit: $unitB,
        professional: $prof,
        startDate: now()->startOfMonth(),
        endDate: now()->endOfMonth()
    ))->toThrow(\DomainException::class, 'Nenhum lançamento de comissão pendente encontrado');
});

test('formulario de criacao de regra de comissao renderiza e suporta selecao reativa de procedimento', function () {
    $unit = ClinicUnit::factory()->create();
    $user = User::factory()->admin()->forClinicUnit($unit)->create();

    Consultation::create([
        'title' => 'Clínica Geral',
        'specialty' => 'Clínica Geral',
        'slug' => 'clinica-geral-teste-comm-'.uniqid(),
        'status' => PublishStatus::Published,
    ]);

    $this->actingAs($user);

    Livewire::test(CreateCommissionRule::class)
        ->assertSuccessful()
        ->set('data.procedure_type', 'consultation')
        ->assertSuccessful();
});
