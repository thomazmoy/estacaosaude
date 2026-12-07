<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Enums\BenefitLeadStatus;
use App\Enums\CashAccountType;
use App\Enums\PaymentMethodType;
use App\Enums\ReceivableStatus;
use App\Enums\SubscriptionBillingCycle;
use App\Enums\SubscriptionStatus;
use App\Models\Appointment;
use App\Models\BenefitCardLead;
use App\Models\BenefitCardPlan;
use App\Models\CashAccount;
use App\Models\Client;
use App\Models\ClinicUnit;
use App\Models\Consultation;
use App\Models\PaymentMethod;
use App\Models\Receivable;
use App\Services\Finance\BenefitCardSubscriptionService;
use App\Services\Finance\ReceivableService;
use Database\Seeders\FinancialCadastresSeeder;

beforeEach(function () {
    $this->seed(FinancialCadastresSeeder::class);
});

function createPlanFixture(): BenefitCardPlan
{
    return BenefitCardPlan::create([
        'title' => 'Plano Individual Ouro',
        'slug' => 'plano-individual-ouro-'.fake()->unique()->numberBetween(100, 9999),
        'summary' => 'Plano completo com descontos exclusivos',
        'monthly_price' => 39.90,
        'annual_price' => 399.00,
        'order' => 1,
        'status' => 'published',
    ]);
}

test('adesao cria assinatura com numero unico, gera primeiro titulo e converte lead', function () {
    $unit = ClinicUnit::first();
    $plan = createPlanFixture();

    $client = Client::create([
        'clinic_unit_id' => $unit->id,
        'name' => 'Mariana Oliveira',
        'cpf' => fake()->unique()->numerify('###.###.###-##'),
        'phone' => '(11) 98765-4321',
        'birth_date' => '1995-05-15',
    ]);

    $lead = BenefitCardLead::create([
        'plan_id' => $plan->id,
        'name' => $client->name,
        'phone' => $client->phone,
        'status' => BenefitLeadStatus::New,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    $service = app(BenefitCardSubscriptionService::class);
    $subscription = $service->subscribe(
        client: $client,
        plan: $plan,
        unit: $unit,
        cycle: SubscriptionBillingCycle::Monthly,
        dueDay: 15,
        lead: $lead
    );

    expect($subscription)->not->toBeNull()
        ->and($subscription->status)->toBe(SubscriptionStatus::Active)
        ->and($subscription->subscription_number)->toStartWith("SUB-U{$unit->id}-")
        ->and($subscription->price_cents->cents)->toBe(3990)
        ->and($client->hasActiveBenefitCard())->toBeTrue();

    // Lead é convertido
    $lead->refresh();
    expect($lead->status)->toBe(BenefitLeadStatus::Converted);

    // Primeiro título a receber é emitido
    $receivable = Receivable::where('benefit_card_subscription_id', $subscription->id)->first();
    expect($receivable)->not->toBeNull()
        ->and($receivable->status)->toBe(ReceivableStatus::Open)
        ->and($receivable->original_amount_cents->cents)->toBe(3990)
        ->and($receivable->title_number)->toContain($subscription->subscription_number);
});

test('agendamento aplica preco com desconto do cartao quando cliente possui assinatura ativa', function () {
    $unit = ClinicUnit::first();
    $plan = createPlanFixture();

    $client = Client::create([
        'clinic_unit_id' => $unit->id,
        'name' => 'Carlos Souza',
        'cpf' => fake()->unique()->numerify('###.###.###-##'),
        'phone' => '(11) 97777-6666',
        'birth_date' => '1988-10-20',
    ]);

    // Cria assinatura ativa
    app(BenefitCardSubscriptionService::class)->subscribe(
        client: $client,
        plan: $plan,
        unit: $unit
    );

    $consultation = Consultation::create([
        'title' => 'Dermatologia',
        'specialty' => 'Dermatologia',
        'slug' => 'dermatologia-'.fake()->unique()->numberBetween(100, 9999),
        'price' => 200.00,
        'benefit_card_price' => 80.00, // 60% de desconto pelo Cartão
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'status' => AppointmentStatus::Completed,
        'starts_at' => now(),
        'ends_at' => now()->addMinutes(30),
        'patient_name' => $client->name,
        'patient_phone' => $client->phone,
        'patient_email' => 'carlos@teste.com',
        'cancel_token_hash' => hash('sha256', fake()->uuid()),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    $receivable = app(ReceivableService::class)->createFromAppointment($appointment);

    expect($receivable)->not->toBeNull()
        ->and($receivable->original_amount_cents->cents)->toBe(8000) // R$ 80,00 aplicado pelo cartão
        ->and($appointment->fresh()->final_price_cents->cents)->toBe(8000);
});

test('agendamento aplica preco cheio se cliente nao tem cartao ou se assinatura estiver suspensa', function () {
    $unit = ClinicUnit::first();
    $plan = createPlanFixture();

    $client = Client::create([
        'clinic_unit_id' => $unit->id,
        'name' => 'Lucas Lima',
        'cpf' => fake()->unique()->numerify('###.###.###-##'),
        'phone' => '(11) 96666-5555',
        'birth_date' => '1992-03-12',
    ]);

    $sub = app(BenefitCardSubscriptionService::class)->subscribe(
        client: $client,
        plan: $plan,
        unit: $unit
    );

    // Suspende a assinatura
    $sub->update(['status' => SubscriptionStatus::Suspended]);

    expect($client->hasActiveBenefitCard())->toBeFalse();

    $consultation = Consultation::create([
        'title' => 'Oftalmologia',
        'specialty' => 'Oftalmologia',
        'slug' => 'oftalmo-'.fake()->unique()->numberBetween(100, 9999),
        'price' => 250.00,
        'benefit_card_price' => 90.00,
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'status' => AppointmentStatus::Completed,
        'starts_at' => now(),
        'ends_at' => now()->addMinutes(30),
        'patient_name' => $client->name,
        'patient_phone' => $client->phone,
        'patient_email' => 'lucas@teste.com',
        'cancel_token_hash' => hash('sha256', fake()->uuid()),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    $receivable = app(ReceivableService::class)->createFromAppointment($appointment);

    expect($receivable)->not->toBeNull()
        ->and($receivable->original_amount_cents->cents)->toBe(25000); // R$ 250,00 integral
});

test('geracao de mensalidades e idempotente e nao gera duplicatas no mesmo mes', function () {
    $unit = ClinicUnit::first();
    $plan = createPlanFixture();

    $client = Client::create([
        'clinic_unit_id' => $unit->id,
        'name' => 'Fernanda Costa',
        'cpf' => fake()->unique()->numerify('###.###.###-##'),
        'phone' => '(11) 95555-4444',
        'birth_date' => '1985-07-22',
    ]);

    $sub = app(BenefitCardSubscriptionService::class)->subscribe(
        client: $client,
        plan: $plan,
        unit: $unit,
        dueDay: 10
    );

    $service = app(BenefitCardSubscriptionService::class);

    // O subscribe() já emitiu o título do mês atual.
    // Tentar gerar para o mês seguinte:
    $nextMonth = today()->copy()->addMonth();
    $generatedFirstTime = $service->generateMonthlyReceivables($nextMonth);
    expect($generatedFirstTime)->toBe(1);

    // Tentar gerar novamente no mesmo mês não deve criar duplicata:
    $generatedSecondTime = $service->generateMonthlyReceivables($nextMonth);
    expect($generatedSecondTime)->toBe(0);

    // Total de títulos da assinatura deve ser exatamente 2 (adesão + mês seguinte)
    expect($sub->receivables()->count())->toBe(2);
});

test('monitoramento de inadimplencia suspende assinatura com atraso superior a tolerancia e reativa apos quitacao', function () {
    $unit = ClinicUnit::first();
    $plan = createPlanFixture();

    $client = Client::create([
        'clinic_unit_id' => $unit->id,
        'name' => 'Roberto Inadimplente',
        'cpf' => fake()->unique()->numerify('###.###.###-##'),
        'phone' => '(11) 94444-3333',
        'birth_date' => '1980-01-01',
    ]);

    $sub = app(BenefitCardSubscriptionService::class)->subscribe(
        client: $client,
        plan: $plan,
        unit: $unit
    );

    // Localiza o título de adesão e simula que venceu há 20 dias (além da carência de 15 dias)
    $receivable = $sub->receivables()->first();
    $receivable->update([
        'due_date' => today()->subDays(20)->toDateString(),
    ]);

    $service = app(BenefitCardSubscriptionService::class);
    $suspendedCount = $service->checkDelinquencyAndSuspend(daysOverdueGrace: 15);

    $sub->refresh();
    expect($suspendedCount)->toBe(1)
        ->and($sub->status)->toBe(SubscriptionStatus::Suspended)
        ->and($sub->suspended_at)->not->toBeNull();

    // Agora o cliente comparece e quita a mensalidade em aberto
    $account = CashAccount::where('type', CashAccountType::BankAccount)->first();
    $method = PaymentMethod::where('type', PaymentMethodType::Cash)->first();

    app(ReceivableService::class)->receive(
        receivable: $receivable,
        amount: $receivable->final_amount_cents,
        account: $account,
        method: $method,
        paymentDate: now()->toDateString()
    );

    // Assinatura deve ser automaticamente reativada
    $sub->refresh();
    expect($sub->status)->toBe(SubscriptionStatus::Active)
        ->and($sub->suspended_at)->toBeNull()
        ->and($client->hasActiveBenefitCard())->toBeTrue();
});

test('cancelamento de assinatura inativa titulos futuros abertos', function () {
    $unit = ClinicUnit::first();
    $plan = createPlanFixture();

    $client = Client::create([
        'clinic_unit_id' => $unit->id,
        'name' => 'Beatriz Desistente',
        'cpf' => fake()->unique()->numerify('###.###.###-##'),
        'phone' => '(11) 93333-2222',
        'birth_date' => '1998-12-05',
    ]);

    $sub = app(BenefitCardSubscriptionService::class)->subscribe(
        client: $client,
        plan: $plan,
        unit: $unit
    );

    // Emite título para o mês que vem
    $service = app(BenefitCardSubscriptionService::class);
    $service->generateMonthlyReceivables(today()->addMonth());

    expect($sub->receivables()->where('status', ReceivableStatus::Open)->count())->toBe(2);

    // Cancela a assinatura
    $service->cancel($sub, 'Mudança de cidade');

    $sub->refresh();
    expect($sub->status)->toBe(SubscriptionStatus::Cancelled)
        ->and($sub->cancellation_reason)->toBe('Mudança de cidade');

    // Título futuro com vencimento > hoje foi cancelado
    $futureCancelled = $sub->receivables()
        ->where('due_date', '>', today()->toDateString())
        ->where('status', ReceivableStatus::Cancelled)
        ->exists();

    expect($futureCancelled)->toBeTrue();
});

test('comando artisan processa mensalidades e monitora atrasos', function () {
    $unit = ClinicUnit::first();
    $plan = createPlanFixture();

    $client = Client::create([
        'clinic_unit_id' => $unit->id,
        'name' => 'Cliente Cron',
        'cpf' => fake()->unique()->numerify('###.###.###-##'),
        'phone' => '(11) 92222-1111',
        'birth_date' => '1991-09-09',
    ]);

    app(BenefitCardSubscriptionService::class)->subscribe(
        client: $client,
        plan: $plan,
        unit: $unit
    );

    $this->artisan('finance:process-subscriptions --grace-days=15')
        ->expectsOutputToContain('mensalidade(s) gerada(s)')
        ->assertSuccessful();
});
