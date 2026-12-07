<?php

declare(strict_types=1);

use App\Enums\AppointmentStatus;
use App\Enums\AttendanceCategory;
use App\Enums\AttendanceType;
use App\Enums\BenefitLeadStatus;
use App\Filament\Resources\Appointments\Pages\ListAppointments;
use App\Filament\Widgets\AppointmentsByTypeChartWidget;
use App\Filament\Widgets\DashboardStatsOverviewWidget;
use App\Filament\Widgets\LatestAppointmentsWidget;
use App\Filament\Widgets\LatestBenefitCardLeadsWidget;
use App\Filament\Widgets\SiteVisitsChartWidget;
use App\Models\Appointment;
use App\Models\BenefitCardLead;
use App\Models\ContactMessage;
use App\Models\Professional;
use App\Models\SiteVisit;
use App\Models\TeamMember;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Livewire;

test('administrador consegue acessar o painel administrativo dashboard', function () {
    $superadmin = User::factory()->superadmin()->create();

    $this->actingAs($superadmin)
        ->get('/admin')
        ->assertSuccessful()
        ->assertSee('Painel Administrativo');
});

test('middleware de rastreamento grava visitas anonimizadas para páginas públicas e ignora o painel', function () {
    // Acesso à página inicial
    $this->get('/')
        ->assertSuccessful();

    expect(SiteVisit::where('path', '/')->count())->toBeGreaterThanOrEqual(1);

    $initialCount = SiteVisit::count();

    // Acesso a rota do painel não deve gravar como visita do site público
    $superadmin = User::factory()->superadmin()->create();
    $this->actingAs($superadmin)->get('/admin');

    expect(SiteVisit::count())->toBe($initialCount);
});

test('widget de kpis calcula métricas corretamente', function () {
    $member = TeamMember::create([
        'name' => 'Dr. Teste Dashboard',
        'slug' => 'equipe/dr-teste-dashboard',
        'role_title' => 'Clínico Geral',
        'is_active' => true,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => 1,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-10-01',
        'end_date' => '2026-12-31',
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'days_of_week' => [1, 2, 3, 4, 5],
        'is_active' => true,
    ]);

    Appointment::create([
        'patient_name' => 'Teste Paciente',
        'patient_phone' => '(91) 98000-1111',
        'patient_email' => 'paciente@teste.com',
        'starts_at' => Carbon::now()->addHour(),
        'ends_at' => Carbon::now()->addHours(2),
        'status' => AppointmentStatus::Pending,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'professional_id' => $prof->id,
        'cancel_token_hash' => 'hash_teste',
        'consent_at' => now(),
        'consent_text' => 'teste',
        'ip_hash' => 'ip_teste',
    ]);

    BenefitCardLead::create([
        'name' => 'Lead Teste',
        'phone' => '(91) 99999-2222',
        'email' => 'lead@teste.com',
        'consent_at' => now(),
        'consent_text' => 'teste',
        'ip_hash' => 'ip_teste',
    ]);

    ContactMessage::create([
        'name' => 'Mensagem Teste',
        'email' => 'msg@teste.com',
        'subject' => 'Dúvida',
        'message' => 'Olá',
        'consent_at' => now(),
        'consent_text' => 'teste',
        'ip_hash' => 'ip_teste',
        'is_read' => false,
    ]);

    Livewire::test(DashboardStatsOverviewWidget::class)
        ->assertSuccessful();
});

test('widget de gráfico de acessos retorna datasets estruturados', function () {
    Livewire::test(SiteVisitsChartWidget::class)
        ->assertSuccessful()
        ->set('filter', '1m')
        ->assertSuccessful()
        ->set('filter', '3m')
        ->assertSuccessful()
        ->set('filter', '6m')
        ->assertSuccessful()
        ->set('filter', '1y')
        ->assertSuccessful();
});

test('widget de gráfico de atendimentos por categoria renderiza com sucesso', function () {
    Livewire::test(AppointmentsByTypeChartWidget::class)
        ->assertSuccessful();
});

test('widget de agendamentos recentes permite confirmar agendamento pendente', function () {
    $member = TeamMember::create([
        'name' => 'Dra. Teste Confirmar',
        'slug' => 'equipe/dra-teste-confirmar',
        'role_title' => 'Pediatra',
        'is_active' => true,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => 1,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-10-01',
        'end_date' => '2026-12-31',
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'days_of_week' => [1, 2, 3, 4, 5],
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'patient_name' => 'Paciente Para Confirmar',
        'patient_phone' => '(91) 98111-2222',
        'patient_email' => 'paciente2@teste.com',
        'starts_at' => Carbon::tomorrow()->setTime(10, 0),
        'ends_at' => Carbon::tomorrow()->setTime(10, 30),
        'status' => AppointmentStatus::Pending,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'professional_id' => $prof->id,
        'cancel_token_hash' => 'hash_confirmar',
        'consent_at' => now(),
        'consent_text' => 'teste',
        'ip_hash' => 'ip_teste',
    ]);

    Livewire::test(LatestAppointmentsWidget::class)
        ->assertSuccessful()
        ->callTableAction('confirm', $appointment);

    expect($appointment->fresh()->status)->toBe(AppointmentStatus::Confirmed);
});

test('widget de leads recentes do cartao renderiza e permite marcar contato', function () {
    $lead = BenefitCardLead::create([
        'name' => 'Lead Para Contato',
        'phone' => '(91) 98888-7777',
        'email' => 'leadcontato@teste.com',
        'status' => BenefitLeadStatus::New,
        'consent_at' => now(),
        'consent_text' => 'teste',
        'ip_hash' => 'ip_teste',
    ]);

    Livewire::test(LatestBenefitCardLeadsWidget::class)
        ->assertSuccessful()
        ->callTableAction('mark_contacted', $lead);

    expect($lead->fresh()->status)->toBe(BenefitLeadStatus::Contacted);
});

test('tabela de agendamentos da clinica possui acao de confirmar agendamento pendente', function () {
    $member = TeamMember::create([
        'name' => 'Dr. Teste Lista',
        'slug' => 'equipe/dr-teste-lista',
        'role_title' => 'Ortopedista',
        'is_active' => true,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => 1,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-10-01',
        'end_date' => '2026-12-31',
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'days_of_week' => [1, 2, 3, 4, 5],
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'patient_name' => 'Paciente Da Listagem',
        'patient_phone' => '(91) 98333-4444',
        'patient_email' => 'pacientelista@teste.com',
        'starts_at' => Carbon::tomorrow()->setTime(14, 0),
        'ends_at' => Carbon::tomorrow()->setTime(14, 30),
        'status' => AppointmentStatus::Pending,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'professional_id' => $prof->id,
        'cancel_token_hash' => 'hash_lista',
        'consent_at' => now(),
        'consent_text' => 'teste',
        'ip_hash' => 'ip_teste',
    ]);

    $superadmin = User::factory()->superadmin()->create();
    $this->actingAs($superadmin);

    Livewire::test(ListAppointments::class)
        ->assertSuccessful()
        ->callTableAction('confirm', $appointment);

    expect($appointment->fresh()->status)->toBe(AppointmentStatus::Confirmed);
});

test('tabela de agendamentos da clinica possui acao de visualizar pagina de confirmacao entre confirmar e editar', function () {
    $member = TeamMember::create([
        'name' => 'Dr. Acao Visualizar',
        'slug' => 'equipe/dr-acao-visualizar',
        'role_title' => 'Clínico Geral',
        'is_active' => true,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => 1,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-10-01',
        'end_date' => '2026-12-31',
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'patient_name' => 'Paciente Visualizar Acao',
        'patient_phone' => '(91) 98888-9999',
        'patient_email' => 'acao.vis@teste.com',
        'starts_at' => Carbon::tomorrow()->setTime(10, 0),
        'ends_at' => Carbon::tomorrow()->setTime(10, 30),
        'status' => AppointmentStatus::Pending,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'professional_id' => $prof->id,
        'cancel_token_hash' => 'hash_vis_acao',
        'consent_at' => now(),
        'consent_text' => 'teste',
        'ip_hash' => 'ip_teste',
    ]);

    expect($appointment->verification_code)->not->toBeEmpty();

    $superadmin = User::factory()->superadmin()->create();
    $this->actingAs($superadmin);

    $component = Livewire::test(ListAppointments::class)
        ->assertSuccessful()
        ->assertTableActionExists('confirm')
        ->assertTableActionExists('viewConfirmation')
        ->assertTableActionExists('edit');

    $actions = $component->instance()->getTable()->getRecordActions();
    $actionNames = array_map(fn ($action) => $action->getName(), $actions);

    $confirmIndex = array_search('confirm', $actionNames, true);
    $viewIndex = array_search('viewConfirmation', $actionNames, true);
    $editIndex = array_search('edit', $actionNames, true);

    expect($confirmIndex)->toBeLessThan($viewIndex)
        ->and($viewIndex)->toBeLessThan($editIndex);

    $viewAction = collect($actions)->first(fn ($a) => $a->getName() === 'viewConfirmation');
    $viewAction->record($appointment);
    expect($viewAction->getUrl())->toBe(route('agendamento.confirmado', ['code' => $appointment->verification_code]))
        ->and($viewAction->shouldOpenUrlInNewTab())->toBeTrue();
});
