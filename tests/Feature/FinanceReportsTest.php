<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Enums\CashAccountType;
use App\Enums\CommissionCalculationType;
use App\Enums\PaymentMethodType;
use App\Enums\PaymentStatus;
use App\Enums\ReceivableStatus;
use App\Enums\TransactionType;
use App\Exports\Finance\IncomeStatementExport;
use App\Exports\Finance\RevenueByProfessionalExport;
use App\Filament\Pages\IncomeStatementPage;
use App\Models\Appointment;
use App\Models\CashAccount;
use App\Models\Client;
use App\Models\ClinicUnit;
use App\Models\CommissionRule;
use App\Models\Consultation;
use App\Models\Convenio;
use App\Models\FinancialCategory;
use App\Models\FinancialTransaction;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Professional;
use App\Models\Receivable;
use App\Models\TeamMember;
use App\Models\User;
use App\Services\Finance\Export\FinancialPdfReportService;
use App\Services\Finance\FinancialReportService;
use App\Services\Finance\ReceivableService;
use App\Support\Money;
use Barryvdh\DomPDF\PDF;
use Database\Seeders\FinancialCadastresSeeder;

beforeEach(function () {
    $this->seed(FinancialCadastresSeeder::class);
});

function createConsultationFixture(float $price = 200.00): Consultation
{
    return Consultation::create([
        'title' => 'Clínica Geral Teste',
        'specialty' => 'Clínica Médica',
        'slug' => 'clinica-geral-'.fake()->unique()->numberBetween(100, 99999),
        'price' => $price,
        'convenio_price' => $price,
        'is_active' => true,
    ]);
}

test('calculo do DRE gerencial apura receita bruta, deducoes, receita liquida, despesas e resultado', function () {
    $unit = ClinicUnit::first();
    $service = app(FinancialReportService::class);

    $catConsultas = FinancialCategory::where('name', 'Consultas Médicas')->first();
    $catExames = FinancialCategory::where('name', 'Exames e Diagnósticos')->first();
    $catAluguel = FinancialCategory::where('name', 'Aluguel, Condomínio e IPTU')->first();
    $account = CashAccount::where('type', CashAccountType::BankAccount)->first();

    // 1. Lançamentos de Receita Bruta (R$ 500 em Consultas, R$ 300 em Exames = R$ 800)
    FinancialTransaction::create([
        'clinic_unit_id' => $unit->id,
        'cash_account_id' => $account->id,
        'financial_category_id' => $catConsultas->id,
        'type' => TransactionType::Income,
        'amount_cents' => Money::fromDecimal(500.00),
        'transaction_date' => today()->toDateString(),
        'description' => 'Receita consultas',
    ]);

    FinancialTransaction::create([
        'clinic_unit_id' => $unit->id,
        'cash_account_id' => $account->id,
        'financial_category_id' => $catExames->id,
        'type' => TransactionType::Income,
        'amount_cents' => Money::fromDecimal(300.00),
        'transaction_date' => today()->toDateString(),
        'description' => 'Receita exames',
    ]);

    // 2. Despesas Operacionais (R$ 200 de Aluguel)
    FinancialTransaction::create([
        'clinic_unit_id' => $unit->id,
        'cash_account_id' => $account->id,
        'financial_category_id' => $catAluguel->id,
        'type' => TransactionType::Expense,
        'amount_cents' => Money::fromDecimal(200.00),
        'transaction_date' => today()->toDateString(),
        'description' => 'Aluguel do mês',
    ]);

    // 3. Deduções: Desconto concedido de R$ 50,00 e taxa de cartão de R$ 20,00
    Receivable::create([
        'clinic_unit_id' => $unit->id,
        'financial_category_id' => $catConsultas->id,
        'title_number' => 'TIT-DESC-1',
        'description' => 'Título com desconto',
        'due_date' => today()->toDateString(),
        'original_amount_cents' => Money::fromDecimal(200.00),
        'discount_cents' => Money::fromDecimal(50.00),
        'final_amount_cents' => Money::fromDecimal(150.00),
        'paid_amount_cents' => Money::fromDecimal(150.00),
        'balance_cents' => Money::zero(),
        'status' => ReceivableStatus::Paid,
        'paid_at' => now(),
    ]);

    Payment::create([
        'clinic_unit_id' => $unit->id,
        'receivable_id' => Receivable::first()->id,
        'cash_account_id' => $account->id,
        'payment_method_id' => PaymentMethod::first()->id,
        'amount_cents' => Money::fromDecimal(150.00),
        'fee_cents' => Money::fromDecimal(20.00),
        'net_amount_cents' => Money::fromDecimal(130.00),
        'payment_date' => today()->toDateString(),
        'status' => PaymentStatus::Paid,
    ]);

    // Executa apuração DRE
    $dre = $service->getIncomeStatement(
        startDate: today()->startOfMonth(),
        endDate: today()->endOfMonth(),
        unitId: $unit->id
    );

    // Receita Bruta = 500 + 300 = 800
    expect($dre['total_gross_revenue']->cents)->toBe(80000);

    // Deduções = 50 (desconto) + 20 (taxa cartão) = 70
    expect($dre['total_deductions']->cents)->toBe(7000);

    // Receita Líquida = 800 - 70 = 730
    expect($dre['net_revenue']->cents)->toBe(73000);

    // Despesas = 200
    expect($dre['total_expenses']->cents)->toBe(20000);

    // Resultado = 730 - 200 = 530 (Lucro)
    expect($dre['operating_result']->cents)->toBe(53000)
        ->and($dre['operating_margin'])->toBeGreaterThan(70.0);
});

test('indicadores do dashboard financeiro calculam corretamente KPIs, inadimplencia e no-show', function () {
    $unit = ClinicUnit::first();
    $service = app(FinancialReportService::class);
    $account = CashAccount::where('type', CashAccountType::BankAccount)->first();

    // Saldo em conta
    $account->update(['current_balance_cents' => Money::fromDecimal(1500.00)]);

    // Receita e despesa do mês
    $catReceita = FinancialCategory::where('type', TransactionType::Income)->first();
    $catDespesa = FinancialCategory::where('type', TransactionType::Expense)->first();

    FinancialTransaction::create([
        'clinic_unit_id' => $unit->id,
        'cash_account_id' => $account->id,
        'financial_category_id' => $catReceita->id,
        'type' => TransactionType::Income,
        'amount_cents' => Money::fromDecimal(1000.00),
        'transaction_date' => today()->toDateString(),
        'description' => 'Entrada teste',
    ]);

    FinancialTransaction::create([
        'clinic_unit_id' => $unit->id,
        'cash_account_id' => $account->id,
        'financial_category_id' => $catDespesa->id,
        'type' => TransactionType::Expense,
        'amount_cents' => Money::fromDecimal(400.00),
        'transaction_date' => today()->toDateString(),
        'description' => 'Saida teste',
    ]);

    // Título a receber vencido há 5 dias (Inadimplência)
    Receivable::create([
        'clinic_unit_id' => $unit->id,
        'financial_category_id' => $catReceita->id,
        'title_number' => 'VENC-1',
        'description' => 'Mensalidade atrasada',
        'due_date' => today()->subDays(5)->toDateString(),
        'original_amount_cents' => Money::fromDecimal(150.00),
        'final_amount_cents' => Money::fromDecimal(150.00),
        'paid_amount_cents' => Money::zero(),
        'balance_cents' => Money::fromDecimal(150.00),
        'status' => ReceivableStatus::Open,
    ]);

    // Cria agendamentos: 2 realizados (R$ 200 cada) e 1 No-Show (R$ 200)
    $client = Client::create([
        'clinic_unit_id' => $unit->id,
        'name' => 'Cliente KPI',
        'phone' => '(11) 98888-1111',
    ]);

    $consultation = createConsultationFixture(200.00);

    for ($i = 0; $i < 2; $i++) {
        Appointment::create([
            'clinic_unit_id' => $unit->id,
            'client_id' => $client->id,
            'bookable_type' => 'consultation',
            'bookable_id' => $consultation->id,
            'status' => AppointmentStatus::Completed,
            'starts_at' => now(),
            'ends_at' => now()->addMinutes(30),
            'patient_name' => "Paciente {$i}",
            'patient_phone' => '(11) 98888-1111',
            'patient_email' => "p{$i}@teste.com",
            'cancel_token_hash' => hash('sha256', fake()->uuid()),
            'consent_at' => now(),
            'consent_text' => 'Aceito',
            'ip_hash' => hash('sha256', '127.0.0.1'),
            'price_cents' => Money::fromDecimal(200.00),
            'final_price_cents' => Money::fromDecimal(200.00),
        ]);
    }

    Appointment::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'status' => AppointmentStatus::NoShow,
        'starts_at' => now(),
        'ends_at' => now()->addMinutes(30),
        'patient_name' => 'Paciente Faltoso',
        'patient_phone' => '(11) 98888-1111',
        'patient_email' => 'faltoso@teste.com',
        'cancel_token_hash' => hash('sha256', fake()->uuid()),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
        'price_cents' => Money::fromDecimal(200.00),
        'final_price_cents' => Money::fromDecimal(200.00),
    ]);

    $stats = $service->getDashboardFinancialStats($unit->id);

    expect($stats['month_income']->cents)->toBe(100000)
        ->and($stats['month_expense']->cents)->toBe(40000)
        ->and($stats['month_result']->cents)->toBe(60000)
        ->and($stats['overdue_count'])->toBe(1)
        ->and($stats['overdue_amount']->cents)->toBe(15000)
        ->and($stats['average_ticket']->cents)->toBe(20000)
        ->and($stats['no_show_count'])->toBe(1)
        ->and($stats['no_show_lost_cents']->cents)->toBe(20000)
        ->and($stats['no_show_rate'])->toBeGreaterThan(30.0);
});

test('relatorio de receita por profissional calcula total faturado, comissoes e receita liquida da clinica', function () {
    $unit = ClinicUnit::first();
    $service = app(FinancialReportService::class);

    $member = TeamMember::create([
        'name' => 'Dr. Relatorio',
        'slug' => 'dr-relatorio-'.fake()->unique()->numberBetween(100, 999),
        'role_title' => 'Ortopedista',
        'registration_number' => 'CRM/SP 123456',
        'is_active' => true,
        'order' => 1,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'crm' => 'CRM/SP 123456',
        'specialty' => 'Ortopedia',
        'is_active' => true,
    ]);
    $prof->clinicUnits()->attach($unit->id);

    // Regra de comissão de 40%
    CommissionRule::create([
        'professional_id' => $prof->id,
        'calculation_type' => CommissionCalculationType::Percentage,
        'percentage' => 40.00,
        'is_active' => true,
    ]);

    $consultation = createConsultationFixture(300.00);

    $client = Client::create([
        'clinic_unit_id' => $unit->id,
        'name' => 'Paciente Ortopedia',
        'phone' => '(11) 97777-2222',
    ]);

    // Atendimento de R$ 300,00
    $appt = Appointment::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'status' => AppointmentStatus::Completed,
        'starts_at' => now(),
        'ends_at' => now()->addMinutes(30),
        'patient_name' => $client->name,
        'patient_phone' => $client->phone,
        'patient_email' => 'orto@teste.com',
        'cancel_token_hash' => hash('sha256', fake()->uuid()),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
        'price_cents' => Money::fromDecimal(300.00),
        'final_price_cents' => Money::fromDecimal(300.00),
    ]);

    // Baixa o recebimento, gerando o pagamento e a comissão de 40% (R$ 120,00) automaticamente
    $receivable = Receivable::where('appointment_id', $appt->id)->first();
    $account = CashAccount::where('type', CashAccountType::BankAccount)->first();
    $method = PaymentMethod::where('type', PaymentMethodType::Cash)->first();

    app(ReceivableService::class)->receive(
        receivable: $receivable,
        amount: Money::fromDecimal(300.00),
        account: $account,
        method: $method,
        paymentDate: now()->toDateString()
    );

    $data = $service->getRevenueByProfessional(today()->startOfMonth(), today()->endOfMonth(), $unit->id);

    expect($data)->toHaveCount(1);
    $item = $data->first();

    expect($item['name'])->toBe('Dr. Relatorio')
        ->and($item['appointments_count'])->toBe(1)
        ->and($item['total_billed']->cents)->toBe(30000)
        ->and($item['total_commission']->cents)->toBe(12000)
        ->and($item['net_clinic_revenue']->cents)->toBe(18000); // R$ 300 - R$ 120 = R$ 180 para a clínica
});

test('relatorio de receita por convenio segrega atendimentos particulares e operadoras', function () {
    $unit = ClinicUnit::first();
    $convenio = Convenio::factory()->create(['name' => 'Amil Saúde']);
    $service = app(FinancialReportService::class);

    $client = Client::create([
        'clinic_unit_id' => $unit->id,
        'name' => 'Paciente Convenio Relatorio',
        'phone' => '(11) 96666-3333',
    ]);

    $consultationPart = createConsultationFixture(150.00);
    $consultationConv = createConsultationFixture(100.00);

    // Atendimento Particular
    Appointment::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultationPart->id,
        'status' => AppointmentStatus::Completed,
        'starts_at' => now(),
        'ends_at' => now()->addMinutes(30),
        'patient_name' => 'Particular',
        'patient_phone' => '(11) 96666-3333',
        'patient_email' => 'part@teste.com',
        'cancel_token_hash' => hash('sha256', fake()->uuid()),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
        'price_cents' => Money::fromDecimal(150.00),
        'final_price_cents' => Money::fromDecimal(150.00),
    ]);

    // Atendimento Convênio
    Appointment::create([
        'clinic_unit_id' => $unit->id,
        'client_id' => $client->id,
        'convenio_id' => $convenio->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultationConv->id,
        'status' => AppointmentStatus::Completed,
        'starts_at' => now(),
        'ends_at' => now()->addMinutes(30),
        'patient_name' => 'Conveniado',
        'patient_phone' => '(11) 96666-3333',
        'patient_email' => 'conv@teste.com',
        'cancel_token_hash' => hash('sha256', fake()->uuid()),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
        'price_cents' => Money::fromDecimal(100.00),
        'final_price_cents' => Money::fromDecimal(100.00),
    ]);

    $data = $service->getRevenueByConvenio(today()->startOfMonth(), today()->endOfMonth(), $unit->id);

    $part = $data->firstWhere('is_convenio', false);
    $conv = $data->firstWhere('name', 'Amil Saúde');

    expect($part)->not->toBeNull()
        ->and($part['appointments_count'])->toBe(1)
        ->and($part['billed_amount']->cents)->toBe(15000);

    expect($conv)->not->toBeNull()
        ->and($conv['appointments_count'])->toBe(1)
        ->and($conv['billed_amount']->cents)->toBe(10000);
});

test('classes de exportacao Excel e servico PDF geram relatorios validos', function () {
    $unit = ClinicUnit::first();
    $start = today()->startOfMonth();
    $end = today()->endOfMonth();

    // 1. Export Excel DRE
    $dreExport = new IncomeStatementExport($start, $end, $unit->id);
    $headings = $dreExport->headings();
    $rows = $dreExport->array();

    expect($headings)->toContain('Classificação / Conta')
        ->and($rows)->not->toBeEmpty();

    // 2. Export Excel Profissionais
    $profExport = new RevenueByProfessionalExport($start, $end, $unit->id);
    expect($profExport->headings())->toContain('Profissional');

    // 3. Export PDF DRE
    $pdf = app(FinancialPdfReportService::class)->generateIncomeStatementPdf($start, $end, $unit->id);
    expect($pdf)->toBeInstanceOf(PDF::class);

    $output = $pdf->output();
    expect(strlen($output))->toBeGreaterThan(1000)
        ->and(str_starts_with($output, '%PDF'))->toBeTrue();
});

test('pagina do DRE gerencial e protegida por permissao de acesso', function () {
    $unit = ClinicUnit::first();

    $financeUser = User::factory()->finance()->forClinicUnit($unit)->create();
    $this->actingAs($financeUser);

    expect(IncomeStatementPage::canAccess())->toBeTrue();

    // Usuário sem permissões financeiras
    $regularUser = User::factory()->create([
        'clinic_unit_id' => $unit->id,
        'role_id' => null,
        'is_superadmin' => false,
    ]);
    $this->actingAs($regularUser);

    expect(IncomeStatementPage::canAccess())->toBeFalse();
});
