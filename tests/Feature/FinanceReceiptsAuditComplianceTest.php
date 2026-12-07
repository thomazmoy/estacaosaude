<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Enums\CashAccountType;
use App\Enums\CommissionCalculationType;
use App\Enums\CommissionSettlementStatus;
use App\Enums\GlosaStatus;
use App\Enums\PaymentMethodType;
use App\Filament\Resources\Clients\Pages\EditClient;
use App\Filament\Resources\Clients\RelationManagers\ReceivablesRelationManager;
use App\Mail\PaymentReceiptMail;
use App\Mail\ReceivableReminderMail;
use App\Models\Appointment;
use App\Models\CashAccount;
use App\Models\Client;
use App\Models\ClinicUnit;
use App\Models\CommissionEntry;
use App\Models\CommissionRule;
use App\Models\Consultation;
use App\Models\Convenio;
use App\Models\FinancialAuditLog;
use App\Models\FinancialCategory;
use App\Models\PaymentMethod;
use App\Models\Professional;
use App\Models\Receivable;
use App\Models\TeamMember;
use App\Models\User;
use App\Services\Finance\BillingNotificationService;
use App\Services\Finance\CommissionService;
use App\Services\Finance\FinancialReportService;
use App\Services\Finance\InsuranceBatchService;
use App\Services\Finance\PayableService;
use App\Services\Finance\PaymentReceiptService;
use App\Services\Finance\ReceivableService;
use App\Support\Money;
use Database\Seeders\FinancialCadastresSeeder;
use DomainException;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    $this->seed(FinancialCadastresSeeder::class);
});

test('recibo de pagamento mascara CPF conforme LGPD, gera PDF valido e protege rotas por unidade e permissao', function () {
    $unitA = ClinicUnit::first();
    $unitB = ClinicUnit::factory()->create(['name' => 'Filial Norte']);

    $client = Client::create([
        'name' => 'Helena Vasconcelos',
        'cpf' => '123.456.789-01',
        'phone' => '(11) 98888-4444',
        'email' => 'helena@example.com',
    ]);

    $category = FinancialCategory::where('name', 'Consultas Médicas')->first();
    $receivable = Receivable::create([
        'clinic_unit_id' => $unitA->id,
        'client_id' => $client->id,
        'financial_category_id' => $category->id,
        'title_number' => 'TIT-REC-001',
        'description' => 'Atendimento Particular #901',
        'due_date' => today()->toDateString(),
        'original_amount_cents' => Money::fromDecimal(220.00),
        'final_amount_cents' => Money::fromDecimal(220.00),
        'paid_amount_cents' => Money::zero(),
        'balance_cents' => Money::fromDecimal(220.00),
    ]);

    $account = CashAccount::where('clinic_unit_id', $unitA->id)->where('type', CashAccountType::BankAccount)->first();
    $method = PaymentMethod::where('type', PaymentMethodType::Pix)->first();
    $financeUserA = User::factory()->finance()->forClinicUnit($unitA)->create();

    $payment = app(ReceivableService::class)->receive(
        receivable: $receivable,
        amount: Money::fromDecimal(220.00),
        account: $account,
        method: $method,
        paymentDate: today(),
        user: $financeUserA
    );

    $receiptService = app(PaymentReceiptService::class);
    $data = $receiptService->buildReceiptData($payment);

    expect($data['patient_cpf_masked'])->toBe('***.456.789-**')
        ->and($data['amount_formatted'])->toBe('R$ 220,00')
        ->and($data['receipt_number'])->toStartWith("REC-U{$unitA->id}-");

    $pdfOutput = $receiptService->generatePdf($payment)->output();
    expect(str_starts_with($pdfOutput, '%PDF'))->toBeTrue();

    // Usuário financeiro da mesma unidade acessa impressão e PDF
    $this->actingAs($financeUserA)
        ->get(route('finance.payments.receipt.print', $payment))
        ->assertOk()
        ->assertSee($data['receipt_number'])
        ->assertSee('***.456.789-**')
        ->assertDontSee('123.456.789-01');

    $this->actingAs($financeUserA)
        ->get(route('finance.payments.receipt.pdf', $payment))
        ->assertOk();

    // Usuário financeiro de outra unidade recebe 404/403 pelo escopo/policy
    $financeUserB = User::factory()->finance()->forClinicUnit($unitB)->create();
    $responseOtherUnit = $this->actingAs($financeUserB)
        ->get(route('finance.payments.receipt.print', $payment->id));
    expect(in_array($responseOtherUnit->status(), [403, 404], true))->toBeTrue();

    // Editor sem permissão financeira recebe 403
    $editorUser = User::factory()->editor()->forClinicUnit($unitA)->create();
    $this->actingAs($editorUser)
        ->get(route('finance.payments.receipt.print', $payment))
        ->assertForbidden();
});

test('envio de recibo por e-mail utiliza fila database, registra auditoria e barra pagamentos estornados', function () {
    Mail::fake();

    $unit = ClinicUnit::first();
    $financeUser = User::factory()->finance()->forClinicUnit($unit)->create();
    $client = Client::create([
        'name' => 'Ricardo Prado',
        'phone' => '(11) 97777-1234',
        'email' => 'ricardo.prado@example.com',
    ]);

    $category = FinancialCategory::where('name', 'Consultas Médicas')->first();
    $receivable = Receivable::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'financial_category_id' => $category->id,
        'title_number' => 'TIT-MAIL-001',
        'description' => 'Atendimento Particular #902',
        'due_date' => today()->toDateString(),
        'original_amount_cents' => Money::fromDecimal(180.00),
        'final_amount_cents' => Money::fromDecimal(180.00),
        'paid_amount_cents' => Money::zero(),
        'balance_cents' => Money::fromDecimal(180.00),
    ]);

    $account = CashAccount::where('clinic_unit_id', $unit->id)->where('type', CashAccountType::BankAccount)->first();
    $method = PaymentMethod::where('type', PaymentMethodType::Pix)->first();

    $payment = app(ReceivableService::class)->receive(
        receivable: $receivable,
        amount: Money::fromDecimal(180.00),
        account: $account,
        method: $method,
        paymentDate: today(),
        user: $financeUser
    );

    $sentEmail = app(PaymentReceiptService::class)->sendByEmail($payment, null, $financeUser);

    expect($sentEmail)->toBe('ricardo.prado@example.com');

    Mail::assertQueued(PaymentReceiptMail::class, fn (PaymentReceiptMail $mail): bool => $mail->hasTo('ricardo.prado@example.com'));

    expect(FinancialAuditLog::withoutGlobalScopes()->where('event', 'receipt.emailed')->exists())->toBeTrue();

    // Estorna e garante que não envia recibo de pagamento estornado
    $refunded = app(ReceivableService::class)->refund($payment, 'Cobrança duplicada', $financeUser);

    expect(fn () => app(PaymentReceiptService::class)->sendByEmail($refunded, null, $financeUser))
        ->toThrow(DomainException::class, 'estornado');
});

test('lembretes de cobranca geram link wa.me discreto e comando agendado enfileira D-1 e D+3 de forma idempotente', function () {
    Mail::fake();

    $unit = ClinicUnit::first();
    $category = FinancialCategory::where('name', 'Mensalidades do Cartão de Benefícios')->first();

    $clientUpcoming = Client::create([
        'name' => 'Camila Rocha',
        'phone' => '(11) 96666-8888',
        'email' => 'camila@example.com',
    ]);

    $clientOverdue = Client::create([
        'name' => 'Eduardo Alves',
        'phone' => '(21) 95555-7777',
        'email' => 'eduardo@example.com',
    ]);

    $recUpcoming = Receivable::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $clientUpcoming->id,
        'financial_category_id' => $category->id,
        'title_number' => 'MEN-001',
        'description' => 'Mensalidade Cardiologia Sensível',
        'due_date' => today()->addDay()->toDateString(),
        'original_amount_cents' => Money::fromDecimal(49.90),
        'final_amount_cents' => Money::fromDecimal(49.90),
        'paid_amount_cents' => Money::zero(),
        'balance_cents' => Money::fromDecimal(49.90),
    ]);

    $recOverdue = Receivable::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $clientOverdue->id,
        'financial_category_id' => $category->id,
        'title_number' => 'MEN-002',
        'description' => 'Exame Psiquiatria Confidencial',
        'due_date' => today()->subDays(3)->toDateString(),
        'original_amount_cents' => Money::fromDecimal(99.90),
        'final_amount_cents' => Money::fromDecimal(99.90),
        'paid_amount_cents' => Money::zero(),
        'balance_cents' => Money::fromDecimal(99.90),
    ]);

    $billingService = app(BillingNotificationService::class);
    $waUrl = $billingService->buildWhatsappReminderUrl($recOverdue);

    // Conformidade LGPD/CFM: link wa.me não expõe especialidade/descrição clínica sensível
    expect($waUrl)->not->toBeNull()
        ->and($waUrl)->toStartWith('https://wa.me/5521955557777?text=')
        ->and(rawurldecode($waUrl))->toContain('MEN-002')
        ->and(rawurldecode($waUrl))->not->toContain('Psiquiatria');

    // Executa comando agendado pela 1ª vez -> deve enfileirar 2 e-mails (D-1 e D+3)
    $this->artisan('finance:send-billing-reminders')
        ->expectsOutputToContain('2 lembrete(s)')
        ->assertSuccessful();

    Mail::assertQueued(ReceivableReminderMail::class, 2);

    // Executa novamente no mesmo dia -> idempotente (0 reenvios)
    $this->artisan('finance:send-billing-reminders')
        ->expectsOutputToContain('0 lembrete(s)')
        ->assertSuccessful();

    Mail::assertQueued(ReceivableReminderMail::class, 2);
});

test('log de auditoria financeira registra operacoes com antes/depois, isola unidades e e estritamente imutavel', function () {
    $unitA = ClinicUnit::first();
    $unitB = ClinicUnit::factory()->create(['name' => 'Unidade Sul']);
    $userA = User::factory()->finance()->forClinicUnit($unitA)->create();
    $userB = User::factory()->finance()->forClinicUnit($unitB)->create();

    $category = FinancialCategory::where('name', 'Consultas Médicas')->first();
    $receivable = Receivable::create([
        'clinic_unit_id' => $unitA->id,
        'financial_category_id' => $category->id,
        'title_number' => 'TIT-AUD-001',
        'description' => 'Consulta Particular',
        'due_date' => today()->toDateString(),
        'original_amount_cents' => Money::fromDecimal(300.00),
        'final_amount_cents' => Money::fromDecimal(300.00),
        'paid_amount_cents' => Money::zero(),
        'balance_cents' => Money::fromDecimal(300.00),
    ]);

    app(ReceivableService::class)->applyDiscount(
        receivable: $receivable,
        discount: Money::fromDecimal(30.00),
        reason: 'Desconto convênio familiar',
        user: $userA
    );

    $log = FinancialAuditLog::withoutGlobalScopes()
        ->where('event', 'receivable.discount_applied')
        ->first();

    expect($log)->not->toBeNull()
        ->and($log->user_id)->toBe($userA->id)
        ->and($log->clinic_unit_id)->toBe($unitA->id)
        ->and($log->before_state['final_amount_cents'])->toBe(30000)
        ->and($log->after_state['final_amount_cents'])->toBe(27000);

    // Imutabilidade: não pode editar nem excluir
    expect(fn () => $log->update(['description' => 'Adulterado']))->toThrow(DomainException::class, 'imutáveis');
    expect(fn () => $log->delete())->toThrow(DomainException::class, 'imutáveis');

    // Isolamento multiunidade via BelongsToClinicUnit
    $this->actingAs($userA);
    expect(FinancialAuditLog::count())->toBeGreaterThanOrEqual(1);

    $this->actingAs($userB);
    expect(FinancialAuditLog::count())->toBe(0);
});

test('conformidade LGPD oculta historico financeiro do paciente para perfis sem permissao financeira', function () {
    $unit = ClinicUnit::first();
    $client = Client::create([
        'name' => 'Paciente Sigilo LGPD',
        'phone' => '(11) 94444-0000',
    ]);

    $editorUser = User::factory()->editor()->forClinicUnit($unit)->create();
    $financeUser = User::factory()->finance()->forClinicUnit($unit)->create();

    $this->actingAs($editorUser);
    expect(ReceivablesRelationManager::canViewForRecord($client, EditClient::class))->toBeFalse();

    $this->actingAs($financeUser);
    expect(ReceivablesRelationManager::canViewForRecord($client, EditClient::class))->toBeTrue();
});

test('conciliacao de lote de convenio gera comissao medica, contabiliza glosa acatada no DRE e baixa de payable quita repasse', function () {
    $unit = ClinicUnit::first();
    $convenio = Convenio::factory()->create(['name' => 'Bradesco Saúde']);
    $financeUser = User::factory()->finance()->forClinicUnit($unit)->create();

    $member = TeamMember::create([
        'name' => 'Dra. Camila Convênio',
        'slug' => 'dra-camila-convenio',
        'role_title' => 'Cardiologista',
        'is_active' => true,
        'order' => 1,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'is_active' => true,
    ]);
    $prof->clinicUnits()->attach($unit->id);

    CommissionRule::create([
        'professional_id' => $prof->id,
        'calculation_type' => CommissionCalculationType::Percentage,
        'percentage' => 50.00,
        'deduct_payment_fees' => false,
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Cardiologia Convênio',
        'specialty' => 'Cardiologia',
        'slug' => 'cardiologia-convenio-f9',
        'price' => 250.00,
        'convenio_price' => 200.00,
        'is_active' => true,
    ]);

    $client = Client::create([
        'name' => 'Paciente Lote',
        'phone' => '(11) 93333-9999',
    ]);

    $appointment = Appointment::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'convenio_id' => $convenio->id,
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'status' => AppointmentStatus::Completed,
        'starts_at' => now(),
        'ends_at' => now()->addMinutes(30),
        'patient_name' => $client->name,
        'patient_phone' => $client->phone,
        'patient_email' => 'lote@example.com',
        'cancel_token_hash' => hash('sha256', fake()->uuid()),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    $receivable = Receivable::where('appointment_id', $appointment->id)->firstOrFail();

    $batchService = app(InsuranceBatchService::class);
    $batch = $batchService->createBatch($unit, $convenio, now()->format('Y-m'), [$receivable->id], null, $financeUser);
    $batchService->submitBatch($batch, today());

    $item = $batch->items()->firstOrFail();
    $account = CashAccount::where('clinic_unit_id', $unit->id)->where('type', CashAccountType::BankAccount)->firstOrFail();
    $method = PaymentMethod::where('type', PaymentMethodType::Convenio)->firstOrFail();

    // Concilia recebendo R$ 160,00 e acatando R$ 40,00 de glosa
    $batchService->reconcileBatch(
        batch: $batch,
        account: $account,
        method: $method,
        paymentDate: today(),
        reconciledItems: [[
            'item_id' => $item->id,
            'paid_cents' => 16000,
            'glosa_cents' => 4000,
            'glosa_status' => GlosaStatus::Accepted->value,
            'glosa_reason' => 'Guia sem assinatura',
        ]],
        user: $financeUser
    );

    // 1. Gerou comissão proporcional ao valor efetivamente pago pelo convênio (50% de R$ 160 = R$ 80)
    $entry = CommissionEntry::where('appointment_id', $appointment->id)->first();
    expect($entry)->not->toBeNull()
        ->and($entry->commission_amount_cents->cents)->toBe(8000);

    // 2. DRE contabiliza a glosa acatada de R$ 40,00 corretamente
    $dre = app(FinancialReportService::class)->getIncomeStatement(today()->startOfMonth(), today()->endOfMonth(), $unit->id);
    expect($dre['deductions']['Glosas de Convênios Acatadas']->cents)->toBe(4000);

    // 3. Fecha repasse, aprova (gera Payable) e ao pagar o Payable o repasse muda para Paid!
    $commService = app(CommissionService::class);
    $settlement = $commService->createSettlement($unit, $prof, today()->startOfMonth(), today()->endOfMonth());
    $settlement = $commService->approveSettlement($settlement, today()->addDays(5), $financeUser);

    expect($settlement->status)->toBe(CommissionSettlementStatus::Approved);

    app(PayableService::class)->pay(
        payable: $settlement->payable,
        amount: $settlement->payable->balance_cents,
        account: $account,
        method: PaymentMethod::where('type', PaymentMethodType::Pix)->firstOrFail(),
        paymentDate: today(),
        user: $financeUser
    );

    expect($settlement->fresh()->status)->toBe(CommissionSettlementStatus::Paid);
});

test('telas de criacao de contas a receber e contas a pagar renderizam sem erro de injecao de closure no Filament', function () {
    $unit = ClinicUnit::first();
    $financeUser = User::factory()->finance()->forClinicUnit($unit)->create();

    $this->actingAs($financeUser)
        ->get('/admin/receivables/create')
        ->assertOk();

    $this->actingAs($financeUser)
        ->get('/admin/payables/create')
        ->assertOk();
});
