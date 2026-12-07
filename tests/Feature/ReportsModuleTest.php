<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Enums\CommissionCalculationType;
use App\Enums\CommissionEntryStatus;
use App\Enums\PublishStatus;
use App\Enums\ReceivableStatus;
use App\Enums\SubscriptionBillingCycle;
use App\Enums\SubscriptionStatus;
use App\Exports\Clinical\AppointmentsReportExport;
use App\Exports\Clinical\NoShowReportExport;
use App\Exports\Finance\AgingReceivablesExport;
use App\Exports\Finance\InsuranceGlosaReportExport;
use App\Exports\Finance\ProfessionalCommissionReportExport;
use App\Exports\Finance\RevenueByProcedureExport;
use App\Exports\Patients\BenefitCardSubscriptionsReportExport;
use App\Exports\Patients\BirthdayClientsExport;
use App\Filament\Pages\Reports\ReportsHubPage;
use App\Models\Appointment;
use App\Models\BenefitCardPlan;
use App\Models\BenefitCardSubscription;
use App\Models\CashAccount;
use App\Models\Client;
use App\Models\ClinicUnit;
use App\Models\CommissionEntry;
use App\Models\Consultation;
use App\Models\Convenio;
use App\Models\InsuranceBatch;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Professional;
use App\Models\Receivable;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\User;
use App\Services\Reports\ClinicalReportService;
use App\Services\Reports\FinancialAnalyticsService;
use App\Services\Reports\PatientAnalyticsService;
use App\Support\Money;
use Carbon\Carbon;
use Database\Seeders\FinancialCadastresSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(FinancialCadastresSeeder::class);
});

if (! function_exists('Tests\Feature\createConsultationFixture')) {
    function createConsultationFixture(float $price = 250.00): Consultation
    {
        return Consultation::create([
            'title' => 'Clínica Geral Teste',
            'specialty' => 'Clínica Médica',
            'slug' => 'clinica-geral-'.uniqid(),
            'price' => $price,
            'convenio_price' => $price,
            'status' => PublishStatus::Published,
        ]);
    }
}

if (! function_exists('Tests\Feature\createTestAppointment')) {
    function createTestAppointment(array $attributes): Appointment
    {
        return Appointment::create(array_merge([
            'patient_name' => 'Paciente Teste',
            'patient_phone' => '(91) 98888-0000',
            'patient_email' => 'paciente@teste.com',
            'cancel_token_hash' => hash('sha256', uniqid('', true)),
            'consent_at' => now(),
            'consent_text' => 'Termos aceitos',
            'ip_hash' => hash('sha256', '127.0.0.1'),
        ], $attributes));
    }
}

test('central de relatorios hub exige permissao reports.view ou superadmin', function () {
    $unit = ClinicUnit::first();
    $admin = User::factory()->create([
        'clinic_unit_id' => $unit->id,
        'is_superadmin' => true,
    ]);

    $this->actingAs($admin);
    expect(ReportsHubPage::canAccess())->toBeTrue();

    $commonUser = User::factory()->withoutRole()->create([
        'clinic_unit_id' => $unit->id,
        'is_superadmin' => false,
    ]);
    $this->actingAs($commonUser);
    expect(ReportsHubPage::canAccess())->toBeFalse();
});

test('clinical report service apura resumo de atendimentos e produtividade medica corretamente', function () {
    $unit = ClinicUnit::first();
    $consultation = createConsultationFixture(250.00);

    $teamMember = TeamMember::create([
        'name' => 'Dra. Beatriz Santos',
        'slug' => 'dra-beatriz-santos',
        'role_title' => 'Médica',
        'is_active' => true,
    ]);
    $prof = Professional::create([
        'team_member_id' => $teamMember->id,
        'crm' => '12345-PA',
        'is_active' => true,
    ]);

    $client = Client::create([
        'name' => 'Carlos Alberto Silva',
        'phone' => '(91) 98888-7777',
        'is_active' => true,
    ]);

    $now = Carbon::parse('2026-11-15 10:00:00');

    // 1 atendimento concluído
    createTestAppointment([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => $now,
        'ends_at' => $now->copy()->addMinutes(30),
        'status' => AppointmentStatus::Completed,
        'price_cents' => Money::fromDecimal(250.00),
        'final_price_cents' => Money::fromDecimal(250.00),
    ]);

    // 1 falta (no-show)
    createTestAppointment([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => $now->copy()->addDays(1),
        'ends_at' => $now->copy()->addDays(1)->addMinutes(30),
        'status' => AppointmentStatus::NoShow,
        'price_cents' => Money::fromDecimal(250.00),
        'final_price_cents' => Money::fromDecimal(250.00),
    ]);

    $service = app(ClinicalReportService::class);
    $start = Carbon::parse('2026-11-01');
    $end = Carbon::parse('2026-11-30');

    $summary = $service->getAppointmentsSummary($start, $end, $unit->id);

    expect($summary['total'])->toBe(2)
        ->and($summary['completed_count'])->toBe(1)
        ->and($summary['no_show_count'])->toBe(1)
        ->and($summary['completed_rate'])->toBe(50.0)
        ->and($summary['no_show_rate'])->toBe(50.0)
        ->and($summary['total_billed']->cents)->toBe(25000);

    // Exportação em Excel
    $export = new AppointmentsReportExport($start, $end, $unit->id);
    $rows = $export->array();
    expect(count($rows))->toBeGreaterThanOrEqual(2);
});

test('clinical report service apura relatorio de no-show com perda estimada', function () {
    $unit = ClinicUnit::first();
    $consultation = createConsultationFixture(180.00);

    $teamMember = TeamMember::create(['name' => 'Dr. Fernando', 'slug' => 'dr-fernando', 'role_title' => 'Médico', 'is_active' => true]);
    $prof = Professional::create(['team_member_id' => $teamMember->id, 'crm' => '99887-PA', 'is_active' => true]);
    $client = Client::create(['name' => 'Mariana Lima', 'phone' => '(91) 97777-6666', 'is_active' => true]);

    $now = Carbon::parse('2026-11-20 14:00:00');

    createTestAppointment([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => $now,
        'ends_at' => $now->copy()->addMinutes(30),
        'status' => AppointmentStatus::NoShow,
        'price_cents' => Money::fromDecimal(180.00),
        'final_price_cents' => Money::fromDecimal(180.00),
    ]);

    $service = app(ClinicalReportService::class);
    $start = Carbon::parse('2026-11-01');
    $end = Carbon::parse('2026-11-30');

    $report = $service->getNoShowReport($start, $end, $unit->id);

    expect($report['total_scheduled'])->toBe(1)
        ->and($report['no_show_count'])->toBe(1)
        ->and($report['lost_revenue']->cents)->toBe(18000)
        ->and($report['no_shows'])->toHaveCount(1);

    $export = new NoShowReportExport($start, $end, $unit->id);
    $rows = $export->array();
    expect(count($rows))->toBe(2);
});

test('financial analytics service calcula aging de inadimplencia com buckets de atraso', function () {
    $unit = ClinicUnit::first();
    $client = Client::create(['name' => 'Devedor Teste', 'cpf' => '12345678900', 'phone' => '(91) 91111-2222', 'is_active' => true]);

    $ref = Carbon::parse('2026-11-30');

    // Título a vencer (due_date no futuro)
    Receivable::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'due_date' => Carbon::parse('2026-12-10'),
        'original_amount_cents' => Money::fromDecimal(300.00),
        'final_amount_cents' => Money::fromDecimal(300.00),
        'paid_amount_cents' => Money::zero(),
        'balance_cents' => Money::fromDecimal(300.00),
        'status' => ReceivableStatus::Open,
        'description' => 'Consulta futura',
    ]);

    // Título vencido há 15 dias (faixa 1-30)
    Receivable::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'due_date' => Carbon::parse('2026-11-15'),
        'original_amount_cents' => Money::fromDecimal(200.00),
        'final_amount_cents' => Money::fromDecimal(200.00),
        'paid_amount_cents' => Money::zero(),
        'balance_cents' => Money::fromDecimal(200.00),
        'status' => ReceivableStatus::Open,
        'description' => 'Exame atrasado 15 dias',
    ]);

    // Título vencido há 45 dias (faixa 31-60)
    Receivable::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'due_date' => Carbon::parse('2026-10-16'),
        'original_amount_cents' => Money::fromDecimal(500.00),
        'final_amount_cents' => Money::fromDecimal(500.00),
        'paid_amount_cents' => Money::zero(),
        'balance_cents' => Money::fromDecimal(500.00),
        'status' => ReceivableStatus::Open,
        'description' => 'Procedimento atrasado 45 dias',
    ]);

    $service = app(FinancialAnalyticsService::class);
    $report = $service->getAgingReceivablesReport($unit->id, $ref);

    expect($report['total_open_cents']->cents)->toBe(100000)
        ->and($report['total_overdue_cents']->cents)->toBe(70000)
        ->and($report['overdue_titles_count'])->toBe(2)
        ->and($report['buckets']['current']['count'])->toBe(1)
        ->and($report['buckets']['days_1_30']['count'])->toBe(1)
        ->and($report['buckets']['days_31_60']['count'])->toBe(1);

    $export = new AgingReceivablesExport($unit->id, $ref);
    $rows = $export->array();
    expect(count($rows))->toBe(3);
});

test('financial analytics service apura faturamento por procedimento e servico', function () {
    $unit = ClinicUnit::first();
    $consultation = createConsultationFixture(300.00);
    $now = Carbon::parse('2026-11-10 10:00:00');

    createTestAppointment([
        'clinic_unit_id' => $unit->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => $now,
        'ends_at' => $now->copy()->addMinutes(30),
        'status' => AppointmentStatus::Completed,
        'price_cents' => Money::fromDecimal(300.00),
        'discount_cents' => Money::fromDecimal(50.00),
        'final_price_cents' => Money::fromDecimal(250.00),
    ]);

    $service = app(FinancialAnalyticsService::class);
    $report = $service->getProcedureRevenueReport(Carbon::parse('2026-11-01'), Carbon::parse('2026-11-30'), $unit->id);

    expect($report['total_count'])->toBe(1)
        ->and($report['gross_revenue']->cents)->toBe(30000)
        ->and($report['total_discounts']->cents)->toBe(5000)
        ->and($report['net_revenue']->cents)->toBe(25000);

    $export = new RevenueByProcedureExport(Carbon::parse('2026-11-01'), Carbon::parse('2026-11-30'), $unit->id);
    expect($export->array())->toHaveCount(2);
});

test('financial analytics service apura faturamento e glosas de convenios', function () {
    $unit = ClinicUnit::first();
    $convenio = Convenio::create(['name' => 'Unimed Teste', 'is_active' => true]);

    InsuranceBatch::create([
        'clinic_unit_id' => $unit->id,
        'convenio_id' => $convenio->id,
        'batch_number' => 'LOTE-202611-001',
        'competence' => '2026-11',
        'total_items' => 1,
        'total_expected_cents' => Money::fromDecimal(1000.00),
        'total_paid_cents' => Money::fromDecimal(850.00),
        'total_glosa_cents' => Money::fromDecimal(150.00),
    ]);

    $service = app(FinancialAnalyticsService::class);
    $report = $service->getInsuranceGlosaReport(Carbon::parse('2026-11-01'), Carbon::parse('2026-11-30'), $unit->id);

    expect($report['total_batches'])->toBe(1)
        ->and($report['total_expected']->cents)->toBe(100000)
        ->and($report['total_paid']->cents)->toBe(85000)
        ->and($report['total_glosa']->cents)->toBe(15000)
        ->and($report['glosa_rate'])->toBe(15.0);

    $export = new InsuranceGlosaReportExport(Carbon::parse('2026-11-01'), Carbon::parse('2026-11-30'), $unit->id);
    expect($export->array())->toHaveCount(2);
});

test('financial analytics service apura comissoes e repasses analiticos', function () {
    $unit = ClinicUnit::first();
    $client = Client::create(['name' => 'Paciente Comissao', 'phone' => '(91) 91234-5678', 'is_active' => true]);
    $teamMember = TeamMember::create(['name' => 'Dr. Gabriel', 'slug' => 'dr-gabriel', 'role_title' => 'Médico', 'is_active' => true]);
    $prof = Professional::create(['team_member_id' => $teamMember->id, 'crm' => '55443-PA', 'is_active' => true]);
    $method = PaymentMethod::first();
    $cashAccount = CashAccount::first();

    $receivable = Receivable::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'due_date' => now(),
        'original_amount_cents' => Money::fromDecimal(200.00),
        'final_amount_cents' => Money::fromDecimal(200.00),
        'paid_amount_cents' => Money::fromDecimal(200.00),
        'balance_cents' => Money::zero(),
        'status' => ReceivableStatus::Paid,
        'description' => 'Consulta Dr. Gabriel',
    ]);

    $payment = Payment::create([
        'clinic_unit_id' => $unit->id,
        'receivable_id' => $receivable->id,
        'payment_method_id' => $method->id,
        'cash_account_id' => $cashAccount->id,
        'amount_cents' => Money::fromDecimal(200.00),
        'net_amount_cents' => Money::fromDecimal(200.00),
        'payment_date' => now(),
    ]);

    CommissionEntry::create([
        'clinic_unit_id' => $unit->id,
        'professional_id' => $prof->id,
        'payment_id' => $payment->id,
        'status' => CommissionEntryStatus::Pending,
        'calculation_type' => CommissionCalculationType::Percentage,
        'base_amount_cents' => Money::fromDecimal(200.00),
        'commission_rate' => 40.0,
        'commission_amount_cents' => Money::fromDecimal(80.00),
    ]);

    $service = app(FinancialAnalyticsService::class);
    $report = $service->getCommissionAnalyticsReport(Carbon::parse('2026-11-01'), Carbon::parse('2026-11-30'), $unit->id);

    expect($report['total_entries'])->toBe(1)
        ->and($report['total_commission']->cents)->toBe(8000)
        ->and($report['total_pending']->cents)->toBe(8000)
        ->and($report['total_paid']->cents)->toBe(0);

    $export = new ProfessionalCommissionReportExport(Carbon::parse('2026-11-01'), Carbon::parse('2026-11-30'), $unit->id);
    expect($export->array())->toHaveCount(2);
});

test('patient analytics service lista aniversariantes do mes com link para whatsapp', function () {
    $c1 = Client::create([
        'name' => 'Renata Oliveira',
        'birth_date' => Carbon::parse('1990-11-15'),
        'phone' => '(91) 98888-1111',
        'is_active' => true,
    ]);

    $c2 = Client::create([
        'name' => 'Marcos Dias',
        'birth_date' => Carbon::parse('1985-05-20'),
        'phone' => '(91) 98888-2222',
        'is_active' => true,
    ]);

    $service = app(PatientAnalyticsService::class);
    $report = $service->getBirthdayClientsReport(11); // Novembro

    expect($report['total_birthdays'])->toBe(1)
        ->and($report['clients']->first()['name'])->toBe('Renata Oliveira')
        ->and($report['clients']->first()['day'])->toBe(15)
        ->and($report['clients']->first()['whatsapp_url'])->toContain('https://wa.me/5591988881111');

    $export = new BirthdayClientsExport(11);
    expect($export->array())->toHaveCount(2);
});

test('patient analytics service apura metricas do cartao clube e mrr', function () {
    $unit = ClinicUnit::first();
    $client = Client::create(['name' => 'Assinante Clube', 'phone' => '(91) 99999-0000', 'is_active' => true]);
    $plan = BenefitCardPlan::create([
        'title' => 'Plano Ouro Individual',
        'slug' => 'plano-ouro-individual',
        'monthly_price' => 49.90,
        'annual_price' => 499.00,
        'status' => PublishStatus::Published,
    ]);

    BenefitCardSubscription::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'benefit_card_plan_id' => $plan->id,
        'subscription_number' => 'SUB-001',
        'billing_cycle' => SubscriptionBillingCycle::Monthly,
        'status' => SubscriptionStatus::Active,
        'price_cents' => Money::fromDecimal(49.90),
        'due_day' => 10,
        'starts_at' => Carbon::parse('2026-11-01'),
    ]);

    $service = app(PatientAnalyticsService::class);
    $report = $service->getBenefitCardMRRReport(Carbon::parse('2026-11-01'), Carbon::parse('2026-11-30'), $unit->id);

    expect($report['total_active'])->toBe(1)
        ->and($report['total_mrr']->cents)->toBe(4990)
        ->and($report['new_subscriptions'])->toBe(1);

    $export = new BenefitCardSubscriptionsReportExport(Carbon::parse('2026-11-01'), Carbon::parse('2026-11-30'), $unit->id);
    expect($export->array())->toHaveCount(2);
});

test('report header exibe logo da clinica no lugar do texto clinica base', function () {
    $setting = SiteSetting::current();

    // Cenário 1: Sem logo cadastrada, faz fallback para o nome da clínica
    $setting->update(['logo_path' => null, 'clinic_name' => 'Clínica Saúde Vital']);
    $viewWithoutLogo = view('reports.templates.report-header', [
        'title' => 'Relatório Geral Teste',
        'unit' => null,
        'startDate' => Carbon::parse('2026-11-01'),
        'endDate' => Carbon::parse('2026-11-30'),
        'emittedAt' => now(),
        'emittedBy' => null,
    ])->render();

    expect($viewWithoutLogo)->toContain('Clínica Saúde Vital')
        ->and($viewWithoutLogo)->not->toContain('<img src="data:image');

    // Cenário 2: Com logo cadastrada, exibe a tag <img> com base64 da logo
    $fakeLogoContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    Storage::disk('public')->put('settings/test-logo.png', $fakeLogoContent);

    $setting->update(['logo_path' => 'settings/test-logo.png']);
    expect($setting->getLogoBase64())->toContain('data:image/png;base64,');

    $viewWithLogo = view('reports.templates.report-header', [
        'title' => 'Relatório Geral Teste',
        'unit' => null,
        'startDate' => Carbon::parse('2026-11-01'),
        'endDate' => Carbon::parse('2026-11-30'),
        'emittedAt' => now(),
        'emittedBy' => null,
    ])->render();

    expect($viewWithLogo)->toContain('<img src="data:image/png;base64,')
        ->and($viewWithLogo)->not->toContain('<div class="clinic-name">Clínica Base</div>');
});
