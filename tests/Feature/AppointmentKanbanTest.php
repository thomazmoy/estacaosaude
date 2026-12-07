<?php

declare(strict_types=1);

use App\Enums\AppointmentStatus;
use App\Enums\AttendanceCategory;
use App\Enums\AttendanceType;
use App\Filament\Resources\Appointments\Pages\ListAppointments;
use App\Models\Appointment;
use App\Models\Professional;
use App\Models\TeamMember;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Livewire;

test('administrador consegue acessar a listagem de agendamentos no painel em modo tabela e kanban', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/appointments')
        ->assertSuccessful();

    $this->actingAs($admin)
        ->get('/admin/appointments?view=kanban')
        ->assertSuccessful()
        ->assertSee('cb-kanban-root')
        ->assertSee('Pendente')
        ->assertSee('Confirmado')
        ->assertSee('Realizado')
        ->assertSee('Não Compareceu')
        ->assertSee('Cancelado');
});

test('componente ListAppointments permite alternar entre modo tabela e modo kanban', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(ListAppointments::class)
        ->assertSet('viewMode', 'table')
        ->callAction('toggleViewMode')
        ->assertSet('viewMode', 'kanban')
        ->callAction('toggleViewMode')
        ->assertSet('viewMode', 'table');
});

test('getKanbanData organiza os agendamentos nas 5 colunas de status corretas', function () {
    $admin = User::factory()->admin()->create();

    $member = TeamMember::create([
        'name' => 'Dra. Roberta Médica',
        'slug' => 'equipe/dra-roberta-medica',
        'role_title' => 'Cardiologista',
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

    $baseData = [
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'bookable_title' => 'Consulta Cardiológica',
        'cancel_token_hash' => 'hash_test_1',
        'consent_at' => now(),
        'consent_text' => 'teste',
        'ip_hash' => '127.0.0.1',
    ];

    $aptPending = Appointment::create(array_merge($baseData, [
        'patient_name' => 'Paciente Pendente',
        'patient_email' => 'pendente@email.com',
        'patient_phone' => '(11) 98888-0001',
        'starts_at' => Carbon::now()->addHour(),
        'ends_at' => Carbon::now()->addHours(2),
        'status' => AppointmentStatus::Pending,
        'cancel_token_hash' => 'hash_pending',
    ]));

    $aptConfirmed = Appointment::create(array_merge($baseData, [
        'patient_name' => 'Paciente Confirmado',
        'patient_email' => 'confirmado@email.com',
        'patient_phone' => '(11) 98888-0002',
        'starts_at' => Carbon::now()->addHours(2),
        'ends_at' => Carbon::now()->addHours(3),
        'status' => AppointmentStatus::Confirmed,
        'cancel_token_hash' => 'hash_confirmed',
    ]));

    $aptCompleted = Appointment::create(array_merge($baseData, [
        'patient_name' => 'Paciente Realizado',
        'patient_email' => 'realizado@email.com',
        'patient_phone' => '(11) 98888-0003',
        'starts_at' => Carbon::now()->subDay(),
        'ends_at' => Carbon::now()->subDay()->addHour(),
        'status' => AppointmentStatus::Completed,
        'cancel_token_hash' => 'hash_completed',
    ]));

    $aptNoShow = Appointment::create(array_merge($baseData, [
        'patient_name' => 'Paciente Ausente',
        'patient_email' => 'ausente@email.com',
        'patient_phone' => '(11) 98888-0004',
        'starts_at' => Carbon::now()->subHours(5),
        'ends_at' => Carbon::now()->subHours(4),
        'status' => AppointmentStatus::NoShow,
        'cancel_token_hash' => 'hash_noshow',
    ]));

    $aptCancelled = Appointment::create(array_merge($baseData, [
        'patient_name' => 'Paciente Desistente',
        'patient_email' => 'desistente@email.com',
        'patient_phone' => '(11) 98888-0005',
        'starts_at' => Carbon::now()->addDays(2),
        'ends_at' => Carbon::now()->addDays(2)->addHour(),
        'status' => AppointmentStatus::Cancelled,
        'cancel_token_hash' => 'hash_cancelled',
    ]));

    $component = Livewire::actingAs($admin)
        ->test(ListAppointments::class)
        ->set('viewMode', 'kanban')
        ->set('kanbanDatePreset', 'todos')
        ->assertSet('viewMode', 'kanban');

    /** @var ListAppointments $instance */
    $instance = $component->instance();
    $kanbanData = $instance->getKanbanData();

    expect($kanbanData)->toHaveKeys([
        AppointmentStatus::Pending->value,
        AppointmentStatus::Confirmed->value,
        AppointmentStatus::Completed->value,
        AppointmentStatus::NoShow->value,
        AppointmentStatus::Cancelled->value,
    ]);

    $pendingIds = collect($kanbanData[AppointmentStatus::Pending->value]['items'])->pluck('id');
    $confirmedIds = collect($kanbanData[AppointmentStatus::Confirmed->value]['items'])->pluck('id');
    $completedIds = collect($kanbanData[AppointmentStatus::Completed->value]['items'])->pluck('id');
    $noShowIds = collect($kanbanData[AppointmentStatus::NoShow->value]['items'])->pluck('id');
    $cancelledIds = collect($kanbanData[AppointmentStatus::Cancelled->value]['items'])->pluck('id');

    expect($pendingIds)->toContain($aptPending->id)
        ->and($confirmedIds)->toContain($aptConfirmed->id)
        ->and($completedIds)->toContain($aptCompleted->id)
        ->and($noShowIds)->toContain($aptNoShow->id)
        ->and($cancelledIds)->toContain($aptCancelled->id);
});

test('card do kanban pode ser movido entre todos os 5 status via updateAppointmentStatus', function () {
    $admin = User::factory()->admin()->create();

    $member = TeamMember::create([
        'name' => 'Dr. Paulo Teste',
        'slug' => 'equipe/dr-paulo-teste',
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
        'professional_id' => $prof->id,
        'patient_name' => 'Carlos Move Card',
        'patient_email' => 'carlos@card.com',
        'patient_phone' => '(11) 97777-6666',
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'bookable_title' => 'Consulta Ortopédica',
        'starts_at' => Carbon::now()->addHour(),
        'ends_at' => Carbon::now()->addHours(2),
        'status' => AppointmentStatus::Pending,
        'cancel_token_hash' => 'hash_move',
        'consent_at' => now(),
        'consent_text' => 'teste',
        'ip_hash' => '127.0.0.1',
    ]);

    $component = Livewire::actingAs($admin)
        ->test(ListAppointments::class)
        ->set('viewMode', 'kanban');

    // 1. Move para Confirmado
    $component->call('updateAppointmentStatus', $appointment->id, 'confirmed');
    expect($appointment->fresh()->status)->toBe(AppointmentStatus::Confirmed);

    // 2. Move para Não Compareceu
    $component->call('updateAppointmentStatus', $appointment->id, 'no_show');
    expect($appointment->fresh()->status)->toBe(AppointmentStatus::NoShow);

    // 3. Move para Cancelado
    $component->call('updateAppointmentStatus', $appointment->id, 'cancelled');
    expect($appointment->fresh()->status)->toBe(AppointmentStatus::Cancelled);

    // 4. Move para Realizado
    $component->call('updateAppointmentStatus', $appointment->id, 'completed');
    expect($appointment->fresh()->status)->toBe(AppointmentStatus::Completed);

    // 5. Move de volta para Pendente
    $component->call('updateAppointmentStatus', $appointment->id, 'pending');
    expect($appointment->fresh()->status)->toBe(AppointmentStatus::Pending);
});

test('busca no modo kanban filtra cards de forma reativa', function () {
    $admin = User::factory()->admin()->create();

    $member = TeamMember::create([
        'name' => 'Dra. Juliana Busca',
        'slug' => 'equipe/dra-juliana-busca',
        'role_title' => 'Dermatologista',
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

    $apt1 = Appointment::create([
        'professional_id' => $prof->id,
        'patient_name' => 'Julio Silva Específico',
        'patient_email' => 'julio@silva.com',
        'patient_phone' => '(11) 94444-1111',
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'bookable_title' => 'Dermatologia',
        'starts_at' => Carbon::now()->addHour(),
        'ends_at' => Carbon::now()->addHours(2),
        'status' => AppointmentStatus::Pending,
        'cancel_token_hash' => 'hash_busca_1',
        'consent_at' => now(),
        'consent_text' => 'teste',
        'ip_hash' => '127.0.0.1',
    ]);

    $apt2 = Appointment::create([
        'professional_id' => $prof->id,
        'patient_name' => 'Mariana Oliveira Outra',
        'patient_email' => 'mariana@oliveira.com',
        'patient_phone' => '(11) 93333-2222',
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'bookable_title' => 'Dermatologia',
        'starts_at' => Carbon::now()->addHours(2),
        'ends_at' => Carbon::now()->addHours(3),
        'status' => AppointmentStatus::Pending,
        'cancel_token_hash' => 'hash_busca_2',
        'consent_at' => now(),
        'consent_text' => 'teste',
        'ip_hash' => '127.0.0.1',
    ]);

    $component = Livewire::actingAs($admin)
        ->test(ListAppointments::class)
        ->set('viewMode', 'kanban')
        ->set('kanbanSearch', 'Julio Silva');

    /** @var ListAppointments $instance */
    $instance = $component->instance();
    $kanbanData = $instance->getKanbanData();

    $pendingNames = collect($kanbanData[AppointmentStatus::Pending->value]['items'])->pluck('patient_name');

    expect($pendingNames)->toContain('Julio Silva Específico')
        ->and($pendingNames)->not->toContain('Mariana Oliveira Outra');
});

test('filtro por data no modo kanban restringe agendamentos pelo intervalo de inicio e fim', function () {
    $admin = User::factory()->admin()->create();

    $member = TeamMember::create([
        'name' => 'Dr. Fernando Data',
        'slug' => 'equipe/dr-fernando-data',
        'role_title' => 'Clínico',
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

    $base = [
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'bookable_title' => 'Consulta',
        'status' => AppointmentStatus::Pending,
        'consent_at' => now(),
        'consent_text' => 'teste',
        'ip_hash' => '127.0.0.1',
    ];

    Appointment::create(array_merge($base, [
        'patient_name' => 'Paciente Em 2 Dias',
        'patient_email' => 'p2@teste.com',
        'patient_phone' => '(11) 91111-1111',
        'starts_at' => Carbon::today()->addDays(2)->setTime(10, 0),
        'ends_at' => Carbon::today()->addDays(2)->setTime(10, 30),
        'cancel_token_hash' => 'token_p2',
    ]));

    Appointment::create(array_merge($base, [
        'patient_name' => 'Paciente Em 20 Dias',
        'patient_email' => 'p20@teste.com',
        'patient_phone' => '(11) 92222-2222',
        'starts_at' => Carbon::today()->addDays(20)->setTime(14, 0),
        'ends_at' => Carbon::today()->addDays(20)->setTime(14, 30),
        'cancel_token_hash' => 'token_p20',
    ]));

    $component = Livewire::actingAs($admin)
        ->test(ListAppointments::class)
        ->set('viewMode', 'kanban')
        ->set('kanbanDateStart', Carbon::today()->addDays(15)->format('Y-m-d'))
        ->set('kanbanDateEnd', Carbon::today()->addDays(25)->format('Y-m-d'));

    /** @var ListAppointments $instance */
    $instance = $component->instance();
    $kanbanData = $instance->getKanbanData();
    $names = collect($kanbanData[AppointmentStatus::Pending->value]['items'])->pluck('patient_name');

    expect($names)->toContain('Paciente Em 20 Dias')
        ->and($names)->not->toContain('Paciente Em 2 Dias');

    // Limpar filtro restaura o padrão de 7 dias
    $component->call('clearKanbanDateFilter');
    expect($component->get('kanbanDatePreset'))->toBe('7_dias')
        ->and($component->get('kanbanDateStart'))->toBe(Carbon::today()->format('Y-m-d'))
        ->and($component->get('kanbanDateEnd'))->toBe(Carbon::today()->addDays(7)->format('Y-m-d'));

    $instanceDefault = $component->instance();
    $kanbanDataDefault = $instanceDefault->getKanbanData();
    $defaultNames = collect($kanbanDataDefault[AppointmentStatus::Pending->value]['items'])->pluck('patient_name');

    expect($defaultNames)->toContain('Paciente Em 2 Dias')
        ->and($defaultNames)->not->toContain('Paciente Em 20 Dias');
});

test('filtro por data no modo tabela restringe agendamentos conforme o periodo selecionado', function () {
    $admin = User::factory()->admin()->create();

    $member = TeamMember::create([
        'name' => 'Dra. Gabriela Tabela',
        'slug' => 'equipe/dra-gabriela-tabela',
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

    $base = [
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'bookable_title' => 'Consulta',
        'status' => AppointmentStatus::Confirmed,
        'consent_at' => now(),
        'consent_text' => 'teste',
        'ip_hash' => '127.0.0.1',
    ];

    $aptOutubro = Appointment::create(array_merge($base, [
        'patient_name' => 'Criança Outubro',
        'patient_email' => 'crianca1@teste.com',
        'patient_phone' => '(11) 95555-1111',
        'starts_at' => '2026-10-10 09:00:00',
        'ends_at' => '2026-10-10 09:30:00',
        'cancel_token_hash' => 'token_crianca_1',
    ]));

    $aptNovembro = Appointment::create(array_merge($base, [
        'patient_name' => 'Criança Novembro',
        'patient_email' => 'crianca2@teste.com',
        'patient_phone' => '(11) 95555-2222',
        'starts_at' => '2026-11-15 09:00:00',
        'ends_at' => '2026-11-15 09:30:00',
        'cancel_token_hash' => 'token_crianca_2',
    ]));

    Livewire::actingAs($admin)
        ->test(ListAppointments::class)
        ->set('viewMode', 'table')
        ->filterTable('periodo', [
            'data_inicio' => '2026-10-01',
            'data_fim' => '2026-10-31',
        ])
        ->assertCanSeeTableRecords([$aptOutubro])
        ->assertCanNotSeeTableRecords([$aptNovembro]);
});

test('preset de periodo no modo kanban define datas e filtra agendamentos', function () {
    $admin = User::factory()->admin()->create();

    $member = TeamMember::create([
        'name' => 'Dra. Preset Kanban',
        'slug' => 'equipe/dra-preset-kanban',
        'role_title' => 'Clínica Geral',
        'is_active' => true,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => 1,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::today()->format('Y-m-d'),
        'end_date' => Carbon::today()->addMonths(6)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'days_of_week' => [1, 2, 3, 4, 5],
        'is_active' => true,
    ]);

    $base = [
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'bookable_title' => 'Consulta Geral',
        'status' => AppointmentStatus::Pending,
        'consent_at' => now(),
        'consent_text' => 'termo',
        'ip_hash' => '127.0.0.1',
    ];

    Appointment::create(array_merge($base, [
        'patient_name' => 'Paciente Em 3 Dias',
        'patient_email' => 'p3@teste.com',
        'patient_phone' => '(11) 95555-3333',
        'starts_at' => Carbon::today()->addDays(3)->setTime(10, 0),
        'ends_at' => Carbon::today()->addDays(3)->setTime(10, 30),
        'cancel_token_hash' => 'token_p3',
    ]));

    Appointment::create(array_merge($base, [
        'patient_name' => 'Paciente Em 20 Dias',
        'patient_email' => 'p20@teste.com',
        'patient_phone' => '(11) 95555-4444',
        'starts_at' => Carbon::today()->addDays(20)->setTime(10, 0),
        'ends_at' => Carbon::today()->addDays(20)->setTime(10, 30),
        'cancel_token_hash' => 'token_p20',
    ]));

    $component = Livewire::actingAs($admin)
        ->test(ListAppointments::class)
        ->set('viewMode', 'kanban')
        ->set('kanbanDatePreset', '7_dias');

    expect($component->get('kanbanDateStart'))->toBe(Carbon::today()->format('Y-m-d'))
        ->and($component->get('kanbanDateEnd'))->toBe(Carbon::today()->addDays(7)->format('Y-m-d'));

    /** @var ListAppointments $instance */
    $instance = $component->instance();
    $kanbanData = $instance->getKanbanData();
    $items = collect($kanbanData[AppointmentStatus::Pending->value]['items'])->pluck('patient_name');

    expect($items)->toContain('Paciente Em 3 Dias')
        ->and($items)->not->toContain('Paciente Em 20 Dias');

    // Ao alternar para todos, remove os filtros de data
    $component->set('kanbanDatePreset', 'todos');
    expect($component->get('kanbanDateStart'))->toBeNull()
        ->and($component->get('kanbanDateEnd'))->toBeNull();

    $instanceAll = $component->instance();
    $kanbanDataAll = $instanceAll->getKanbanData();
    $allItems = collect($kanbanDataAll[AppointmentStatus::Pending->value]['items'])->pluck('patient_name');

    expect($allItems)->toContain('Paciente Em 3 Dias')
        ->and($allItems)->toContain('Paciente Em 20 Dias');
});

test('filtro por tipo de atendimento no modo kanban e tabela restringe agendamentos', function () {
    $admin = User::factory()->admin()->create();

    $member = TeamMember::create([
        'name' => 'Dr. Tipo Atendimento',
        'slug' => 'equipe/dr-tipo-atendimento',
        'role_title' => 'Especialista',
        'is_active' => true,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => 1,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::today()->format('Y-m-d'),
        'end_date' => Carbon::today()->addMonths(6)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'days_of_week' => [1, 2, 3, 4, 5],
        'is_active' => true,
    ]);

    $base = [
        'professional_id' => $prof->id,
        'bookable_id' => 1,
        'status' => AppointmentStatus::Pending,
        'consent_at' => now(),
        'consent_text' => 'termo',
        'ip_hash' => '127.0.0.1',
        'starts_at' => Carbon::today()->addDays(2)->setTime(10, 0),
        'ends_at' => Carbon::today()->addDays(2)->setTime(10, 30),
    ];

    Appointment::create(array_merge($base, [
        'patient_name' => 'Paciente Consulta',
        'patient_email' => 'consulta@teste.com',
        'patient_phone' => '(11) 95555-1111',
        'bookable_type' => 'consultation',
        'bookable_title' => 'Consulta Médica',
        'cancel_token_hash' => 'tok_c',
    ]));

    Appointment::create(array_merge($base, [
        'patient_name' => 'Paciente Exame',
        'patient_email' => 'exame@teste.com',
        'patient_phone' => '(11) 95555-2222',
        'bookable_type' => 'exam',
        'bookable_title' => 'Hemograma Completo',
        'cancel_token_hash' => 'tok_e',
    ]));

    // 1. Kanban
    $component = Livewire::actingAs($admin)
        ->test(ListAppointments::class)
        ->set('viewMode', 'kanban')
        ->set('kanbanBookableType', 'exam');

    /** @var ListAppointments $instance */
    $instance = $component->instance();
    $kanbanData = $instance->getKanbanData();
    $pendingItems = collect($kanbanData[AppointmentStatus::Pending->value]['items'])->pluck('patient_name');

    expect($pendingItems)->toContain('Paciente Exame')
        ->and($pendingItems)->not->toContain('Paciente Consulta');

    // 2. Tabela
    Livewire::actingAs($admin)
        ->test(ListAppointments::class)
        ->set('viewMode', 'table')
        ->filterTable('bookable_type', 'consultation')
        ->assertCanSeeTableRecords(Appointment::where('bookable_type', 'consultation')->get())
        ->assertCanNotSeeTableRecords(Appointment::where('bookable_type', 'exam')->get());
});

test('modo kanban exibe o codigo de verificacao nos cards e permite buscar por ele', function () {
    $admin = User::factory()->admin()->create();

    $member = TeamMember::create([
        'name' => 'Dr. Kanban Código',
        'slug' => 'equipe/dr-kanban-codigo',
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

    $apt = Appointment::create([
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'bookable_title' => 'Consulta Código',
        'patient_name' => 'Carlos Code Tester',
        'patient_email' => 'carlos.code@teste.com',
        'patient_phone' => '(11) 99999-1234',
        'starts_at' => Carbon::now()->addHour(),
        'ends_at' => Carbon::now()->addHours(2),
        'status' => AppointmentStatus::Pending,
        'cancel_token_hash' => hash('sha256', 'token-kanban-code'),
        'consent_at' => now(),
        'consent_text' => 'teste',
        'ip_hash' => '127.0.0.1',
    ]);

    expect($apt->verification_code)->not->toBeNull();

    // Verifica que o código é exibido no HTML do card no modo Kanban
    $component = Livewire::actingAs($admin)
        ->test(ListAppointments::class)
        ->set('viewMode', 'kanban');

    $component->assertSeeHtml('cb-card-code-badge')
        ->assertSee($apt->verification_code);

    // Verifica que a busca pelo código de verificação filtra o card corretamente
    $component->set('kanbanSearch', $apt->verification_code);

    /** @var ListAppointments $instance */
    $instance = $component->instance();
    $kanbanData = $instance->getKanbanData();
    $pendingItems = collect($kanbanData[AppointmentStatus::Pending->value]['items'])->pluck('verification_code');

    expect($pendingItems)->toContain($apt->verification_code);
});
