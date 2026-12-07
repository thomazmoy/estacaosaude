<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Enums\GlosaStatus;
use App\Enums\InsuranceBatchStatus;
use App\Enums\PaymentMethodType;
use App\Enums\PublishStatus;
use App\Enums\ReceivableStatus;
use App\Enums\TransactionType;
use App\Filament\Resources\ConvenioPrices\Pages\CreateConvenioPrice;
use App\Models\Appointment;
use App\Models\CashAccount;
use App\Models\Client;
use App\Models\ClinicUnit;
use App\Models\Consultation;
use App\Models\Convenio;
use App\Models\ConvenioPrice;
use App\Models\FinancialTransaction;
use App\Models\PaymentMethod;
use App\Models\Receivable;
use App\Models\User;
use App\Services\Finance\InsuranceBatchService;
use App\Services\Finance\ReceivableService;
use App\Support\Money;
use Database\Seeders\FinancialCadastresSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(FinancialCadastresSeeder::class);
});

test('tabela de precos de convenio suporta preco faturado, coparticipacao e vigencia', function () {
    $convenio = Convenio::factory()->create(['name' => 'Unimed']);
    $consultation = Consultation::create([
        'title' => 'Clínica Geral',
        'specialty' => 'Clínica Médica',
        'slug' => 'clinica-geral-'.fake()->unique()->numberBetween(100, 999),
        'price' => 200.00,
        'convenio_price' => 120.00,
        'is_active' => true,
    ]);

    $priceContract = ConvenioPrice::create([
        'convenio_id' => $convenio->id,
        'procedure_type' => 'consultation',
        'procedure_id' => $consultation->id,
        'code' => '10101012',
        'price_cents' => Money::fromDecimal(110.00),
        'copay_cents' => Money::fromDecimal(30.00),
        'valid_from' => today()->subMonth(),
        'valid_until' => today()->addYear(),
        'is_active' => true,
    ]);

    $service = app(InsuranceBatchService::class);
    $found = $service->findPrice($convenio, 'consultation', $consultation->id);

    expect($found)->not->toBeNull()
        ->and($found->code)->toBe('10101012')
        ->and($found->price_cents->cents)->toBe(11000)
        ->and($found->copay_cents->cents)->toBe(3000)
        ->and($found->isValidAt())->toBeTrue();
});

test('agendamento com convenio e coparticipacao gera faturamento do convenio e coparticipacao no balcao', function () {
    $unit = ClinicUnit::factory()->create();
    $client = Client::factory()->create();
    $convenio = Convenio::factory()->create(['name' => 'Bradesco Saúde']);

    $consultation = Consultation::create([
        'title' => 'Ortopedia Especializada',
        'specialty' => 'Ortopedia',
        'slug' => 'ortopedia-especializada-'.fake()->unique()->numberBetween(100, 999),
        'price' => 250.00,
        'is_active' => true,
    ]);

    ConvenioPrice::create([
        'convenio_id' => $convenio->id,
        'procedure_type' => 'consultation',
        'procedure_id' => $consultation->id,
        'code' => '10102019',
        'price_cents' => Money::fromDecimal(140.00),
        'copay_cents' => Money::fromDecimal(40.00),
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'convenio_id' => $convenio->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => now()->addHour(),
        'ends_at' => now()->addHours(2),
        'status' => AppointmentStatus::Confirmed,
        'patient_name' => 'Paciente Convênio',
        'patient_phone' => '11999998888',
        'patient_email' => 'paciente@example.com',
        'cancel_token_hash' => hash('sha256', 'token-1'),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    $service = app(ReceivableService::class);
    $convenioReceivable = $service->createFromAppointment($appointment);

    expect($convenioReceivable)->not->toBeNull()
        ->and($convenioReceivable->convenio_id)->toBe($convenio->id)
        ->and($convenioReceivable->original_amount_cents->cents)->toBe(14000) // 140.00 para o convenio
        ->and($convenioReceivable->balance_cents->cents)->toBe(14000);

    // Coparticipação devida pelo paciente no balcão
    $copayReceivable = Receivable::where('appointment_id', $appointment->id)
        ->whereNull('convenio_id')
        ->first();

    expect($copayReceivable)->not->toBeNull()
        ->and($copayReceivable->original_amount_cents->cents)->toBe(4000) // 40.00 cobrados do paciente
        ->and($copayReceivable->description)->toContain('Coparticipação');
});

test('cria lote de faturamento mensal vinculando titulos elegiveis e calculando total faturado', function () {
    $unit = ClinicUnit::factory()->create();
    $convenio = Convenio::factory()->create();
    $user = User::factory()->finance()->forClinicUnit($unit)->create();

    $rec1 = Receivable::factory()->create([
        'clinic_unit_id' => $unit->id,
        'convenio_id' => $convenio->id,
        'original_amount_cents' => Money::fromDecimal(100.00),
        'final_amount_cents' => Money::fromDecimal(100.00),
        'balance_cents' => Money::fromDecimal(100.00),
    ]);

    $rec2 = Receivable::factory()->create([
        'clinic_unit_id' => $unit->id,
        'convenio_id' => $convenio->id,
        'original_amount_cents' => Money::fromDecimal(150.00),
        'final_amount_cents' => Money::fromDecimal(150.00),
        'balance_cents' => Money::fromDecimal(150.00),
    ]);

    $service = app(InsuranceBatchService::class);
    $batch = $service->createBatch(
        unit: $unit,
        convenio: $convenio,
        competence: '2026-11',
        receivableIds: [$rec1->id, $rec2->id],
        notes: 'Lote Novembro/2026',
        user: $user
    );

    expect($batch->status)->toBe(InsuranceBatchStatus::Draft)
        ->and($batch->total_items)->toBe(2)
        ->and($batch->total_expected_cents->cents)->toBe(25000)
        ->and($batch->total_paid_cents->cents)->toBe(0)
        ->and($batch->total_glosa_cents->cents)->toBe(0)
        ->and($batch->items)->toHaveCount(2);

    $rec1->refresh();
    $rec2->refresh();
    expect($rec1->insurance_batch_id)->toBe($batch->id)
        ->and($rec2->insurance_batch_id)->toBe($batch->id);
});

test('envio de lote altera status para submitted e registra data de envio', function () {
    $unit = ClinicUnit::factory()->create();
    $convenio = Convenio::factory()->create();
    $user = User::factory()->finance()->forClinicUnit($unit)->create();

    $rec = Receivable::factory()->create([
        'clinic_unit_id' => $unit->id,
        'convenio_id' => $convenio->id,
    ]);

    $service = app(InsuranceBatchService::class);
    $batch = $service->createBatch($unit, $convenio, '2026-11', [$rec->id], user: $user);

    $submitted = $service->submitBatch($batch, today());

    expect($submitted->status)->toBe(InsuranceBatchStatus::Submitted)
        ->and($submitted->submission_date)->not->toBeNull()
        ->and($submitted->isSubmitted())->toBeTrue();
});

test('apontamento de glosa e recurso em guia do lote', function () {
    $unit = ClinicUnit::factory()->create();
    $convenio = Convenio::factory()->create();
    $user = User::factory()->finance()->forClinicUnit($unit)->create();

    $rec = Receivable::factory()->create([
        'clinic_unit_id' => $unit->id,
        'convenio_id' => $convenio->id,
        'original_amount_cents' => Money::fromDecimal(200.00),
        'final_amount_cents' => Money::fromDecimal(200.00),
        'balance_cents' => Money::fromDecimal(200.00),
    ]);

    $service = app(InsuranceBatchService::class);
    $batch = $service->createBatch($unit, $convenio, '2026-11', [$rec->id], user: $user);
    $service->submitBatch($batch);

    $item = $batch->items()->firstOrFail();

    // Aponta glosa de 50.00
    $glosaItem = $service->applyGlosa($item, Money::fromDecimal(50.00), 'Ausência de carimbo médico');

    expect($glosaItem->glosa_amount_cents->cents)->toBe(5000)
        ->and($glosaItem->glosa_status)->toBe(GlosaStatus::Pending)
        ->and($glosaItem->glosa_reason)->toBe('Ausência de carimbo médico');

    $batch->refresh();
    expect($batch->total_glosa_cents->cents)->toBe(5000);

    // Interpõe recurso
    $appealedItem = $service->appealGlosa($glosaItem, 'Carimbo consta no verso da guia devidamente rubricado.');

    expect($appealedItem->glosa_status)->toBe(GlosaStatus::Appealed)
        ->and($appealedItem->appeal_notes)->toContain('Carimbo consta no verso');
});

test('conciliacao e liquidacao de lote credita conta bancaria, lanca no livro-caixa e baixa os titulos', function () {
    $unit = ClinicUnit::factory()->create();
    $convenio = Convenio::factory()->create();
    $user = User::factory()->finance()->forClinicUnit($unit)->create();
    $account = CashAccount::factory()->create([
        'clinic_unit_id' => $unit->id,
        'current_balance_cents' => Money::fromDecimal(1000.00),
    ]);
    $method = PaymentMethod::where('type', PaymentMethodType::Pix)->firstOrFail();

    $rec1 = Receivable::factory()->create([
        'clinic_unit_id' => $unit->id,
        'convenio_id' => $convenio->id,
        'original_amount_cents' => Money::fromDecimal(200.00),
        'final_amount_cents' => Money::fromDecimal(200.00),
        'balance_cents' => Money::fromDecimal(200.00),
    ]);

    $rec2 = Receivable::factory()->create([
        'clinic_unit_id' => $unit->id,
        'convenio_id' => $convenio->id,
        'original_amount_cents' => Money::fromDecimal(300.00),
        'final_amount_cents' => Money::fromDecimal(300.00),
        'balance_cents' => Money::fromDecimal(300.00),
    ]);

    $service = app(InsuranceBatchService::class);
    $batch = $service->createBatch($unit, $convenio, '2026-11', [$rec1->id, $rec2->id], user: $user);
    $service->submitBatch($batch);

    $items = $batch->items;

    // Item 1: pago integral (200.00). Item 2: pago 260.00 com glosa aceita de 40.00
    $reconciliationData = [
        [
            'item_id' => $items[0]->id,
            'paid_cents' => 20000,
            'glosa_cents' => 0,
            'glosa_status' => null,
            'glosa_reason' => null,
        ],
        [
            'item_id' => $items[1]->id,
            'paid_cents' => 26000,
            'glosa_cents' => 4000,
            'glosa_status' => GlosaStatus::Accepted->value,
            'glosa_reason' => 'Taxa de serviço glosada',
        ],
    ];

    $liquidated = $service->reconcileBatch(
        batch: $batch,
        account: $account,
        method: $method,
        paymentDate: today(),
        reconciledItems: $reconciliationData,
        user: $user
    );

    expect($liquidated->status)->toBe(InsuranceBatchStatus::PartiallyGlosado)
        ->and($liquidated->total_paid_cents->cents)->toBe(46000) // 200 + 260 = 460
        ->and($liquidated->total_glosa_cents->cents)->toBe(4000); // 40

    $account->refresh();
    expect($account->current_balance_cents->cents)->toBe(146000); // 1000 + 460 = 1460

    // Livro-caixa possui transação consolidada de entrada
    $tx = FinancialTransaction::where('cash_account_id', $account->id)
        ->where('type', TransactionType::Income)
        ->where('amount_cents', 46000)
        ->first();

    expect($tx)->not->toBeNull()
        ->and($tx->description)->toContain($convenio->name);

    // Título 1 está totalmente pago
    $rec1->refresh();
    expect($rec1->status)->toBe(ReceivableStatus::Paid)
        ->and($rec1->paid_amount_cents->cents)->toBe(20000)
        ->and($rec1->balance_cents->cents)->toBe(0);

    // Título 2 foi pago parcialmente e o resíduo glosado
    $rec2->refresh();
    expect($rec2->paid_amount_cents->cents)->toBe(26000);
});

test('cancelamento de lote nao liquidado libera titulos para novo faturamento', function () {
    $unit = ClinicUnit::factory()->create();
    $convenio = Convenio::factory()->create();
    $user = User::factory()->finance()->forClinicUnit($unit)->create();

    $rec = Receivable::factory()->create([
        'clinic_unit_id' => $unit->id,
        'convenio_id' => $convenio->id,
    ]);

    $service = app(InsuranceBatchService::class);
    $batch = $service->createBatch($unit, $convenio, '2026-11', [$rec->id], user: $user);

    expect($rec->fresh()->insurance_batch_id)->toBe($batch->id);

    $service->cancelBatch($batch, 'Erro na competência');

    expect($batch->fresh()->status)->toBe(InsuranceBatchStatus::Cancelled)
        ->and($rec->fresh()->insurance_batch_id)->toBeNull();
});

test('formulario de criacao de preco de convenio renderiza e suporta selecao reativa de procedimento', function () {
    $unit = ClinicUnit::factory()->create();
    $user = User::factory()->admin()->forClinicUnit($unit)->create();

    Consultation::create([
        'title' => 'Cardiologia Clínica',
        'specialty' => 'Cardiologia',
        'slug' => 'cardiologia-clinica-teste-'.uniqid(),
        'status' => PublishStatus::Published,
    ]);

    $this->actingAs($user);

    Livewire::test(CreateConvenioPrice::class)
        ->assertSuccessful()
        ->set('data.procedure_type', 'consultation')
        ->assertSuccessful();
});
