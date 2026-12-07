<?php

declare(strict_types=1);

use App\Enums\AttendanceCategory;
use App\Enums\AttendanceType;
use App\Enums\PublishStatus;
use App\Enums\ScheduleExceptionType;
use App\Filament\Resources\ScheduleExceptions\Pages\CreateScheduleException;
use App\Models\Appointment;
use App\Models\ClinicUnit;
use App\Models\Consultation;
use App\Models\Professional;
use App\Models\ScheduleException;
use App\Models\TeamMember;
use App\Models\User;
use App\Services\ScheduleService;
use Carbon\Carbon;

test('agenda padrão cadastrada com data inicial e final gera horários de segunda a sexta, mas sábado e domingo não', function () {
    Carbon::setTestNow('2026-11-01 07:00:00');
    $doctor = TeamMember::create([
        'name' => 'Dr. Eduardo Vasconcelos',
        'slug' => 'equipe/dr-eduardo-vasconcelos',
        'role_title' => 'Ortopedista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Ortopedia Geral',
        'specialty' => 'Ortopedia',
        'slug' => 'consultas/ortopedia-geral-weekend-test',
        'status' => PublishStatus::Published,
    ]);

    // Cadastro cobrindo período que inclui dias de semana e fins de semana
    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-11-01', // Domingo
        'end_date' => '2026-11-30',
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 60,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $service = app(ScheduleService::class);

    // 1. Quarta-feira (04/11/2026) -> Dia útil: DEVE gerar horários normais
    $wednesdaySlots = $service->getAvailableSlots($prof->id, '2026-11-04', 'consultation', $consultation->id);
    expect($wednesdaySlots)->toBe(['08:00', '09:00', '10:00', '11:00']);

    // 2. Sábado (07/11/2026) -> Fim de semana: NÃO deve gerar horários por padrão
    $saturdaySlots = $service->getAvailableSlots($prof->id, '2026-11-07', 'consultation', $consultation->id);
    expect($saturdaySlots)->toBe([]);

    // 3. Domingo (08/11/2026) -> Fim de semana: NÃO deve gerar horários por padrão
    $sundaySlots = $service->getAvailableSlots($prof->id, '2026-11-08', 'consultation', $consultation->id);
    expect($sundaySlots)->toBe([]);
});

test('libera horários no sábado e domingo somente quando cadastrado em Exceções & Bloqueios como Horário Extra', function () {
    Carbon::setTestNow('2026-11-10 08:00:00');

    $doctor = TeamMember::create([
        'name' => 'Dra. Beatriz Santos',
        'slug' => 'equipe/dra-beatriz-santos',
        'role_title' => 'Pediatra',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Pediatria Geral',
        'specialty' => 'Pediatria',
        'slug' => 'consultas/pediatria-geral-weekend-test',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-11-01',
        'end_date' => '2026-11-30',
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 60,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $service = app(ScheduleService::class);

    // Antes de cadastrar a exceção: Sábado 14/11/2026 não tem vagas
    $beforeSlots = $service->getAvailableSlots($prof->id, '2026-11-14', 'consultation', $consultation->id);
    expect($beforeSlots)->toBe([]);

    // Cadastra Horário Extra no sábado: 14/11/2026 das 08:00 às 11:00
    ScheduleException::create([
        'professional_id' => $prof->id,
        'starts_at' => '2026-11-14 08:00:00',
        'ends_at' => '2026-11-14 11:00:00',
        'type' => ScheduleExceptionType::Extra->value,
        'reason' => 'Plantão Especial de Sábado',
    ]);

    // Agora o sábado 14/11/2026 DEVE ter horários disponíveis com base na exceção!
    $afterSaturdaySlots = $service->getAvailableSlots($prof->id, '2026-11-14', 'consultation', $consultation->id);
    expect($afterSaturdaySlots)->toBe(['08:00', '09:00', '10:00']);

    // O domingo 15/11/2026 continua sem horários porque não tem exceção cadastrada
    $sundaySlots = $service->getAvailableSlots($prof->id, '2026-11-15', 'consultation', $consultation->id);
    expect($sundaySlots)->toBe([]);

    // Cadastra Horário Extra no domingo: 15/11/2026 das 09:00 às 11:00
    ScheduleException::create([
        'professional_id' => $prof->id,
        'starts_at' => '2026-11-15 09:00:00',
        'ends_at' => '2026-11-15 11:00:00',
        'type' => ScheduleExceptionType::Extra->value,
        'reason' => 'Plantão Especial de Domingo',
    ]);

    $afterSundaySlots = $service->getAvailableSlots($prof->id, '2026-11-15', 'consultation', $consultation->id);
    expect($afterSundaySlots)->toBe(['09:00', '10:00']);

    Carbon::setTestNow();
});

test('permite reservar pré-agendamento em horário extra de sábado', function () {
    Carbon::setTestNow('2026-11-20 07:00:00');

    $doctor = TeamMember::create([
        'name' => 'Dr. Gabriel Ramos',
        'slug' => 'equipe/dr-gabriel-ramos',
        'role_title' => 'Ginecologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Ginecologia',
        'specialty' => 'Ginecologia',
        'slug' => 'consultas/ginecologia-weekend-test',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-11-01',
        'end_date' => '2026-11-30',
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 60,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // Cadastra Horário Extra no sábado 21/11/2026
    ScheduleException::create([
        'professional_id' => $prof->id,
        'starts_at' => '2026-11-21 08:00:00',
        'ends_at' => '2026-11-21 12:00:00',
        'type' => ScheduleExceptionType::Extra->value,
        'reason' => 'Atendimento Sábado',
    ]);

    // Realiza a reserva no sábado às 09:00
    $response = $this->post('/agendamento/reservar', [
        'modalidade' => 'particular',
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'date' => '2026-11-21',
        'time' => '09:00',
        'patient_name' => 'Juliana Lima',
        'patient_phone' => '(11) 97777-6666',
        'patient_email' => 'juliana@exemplo.com',
        'notes' => 'Atendimento de sábado',
        'consent' => '1',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();

    $appointment = Appointment::where('patient_email', 'juliana@exemplo.com')->first();
    expect($appointment)->not->toBeNull();
    expect($appointment->professional_id)->toBe($prof->id);
    expect($appointment->starts_at->format('Y-m-d H:i'))->toBe('2026-11-21 09:00');
});

test('horário extra com regra de duração customizada gera slots com a duração da exceção e não da grade semanal padrão', function () {
    Carbon::setTestNow('2026-11-20 07:00:00');
    $doctor = TeamMember::create([
        'name' => 'Dr. Fernando Dias',
        'slug' => 'equipe/dr-fernando-dias',
        'role_title' => 'Dermatologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Dermatologia Clínica',
        'specialty' => 'Dermatologia',
        'slug' => 'consultas/dermatologia-clinica-extra-rules',
        'status' => PublishStatus::Published,
    ]);

    // Padrão semanal de 60 minutos
    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-11-01',
        'end_date' => '2026-11-30',
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 60,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // Cadastra Horário Extra no sábado 28/11/2026 das 08:00 às 09:00 com slots de 15 minutos!
    ScheduleException::create([
        'professional_id' => $prof->id,
        'starts_at' => '2026-11-28 08:00:00',
        'ends_at' => '2026-11-28 09:00:00',
        'type' => ScheduleExceptionType::Extra->value,
        'attendance_type' => AttendanceType::Duration,
        'slot_minutes' => 15,
        'min_notice_hours' => 0,
        'buffer_minutes' => 0,
        'reason' => 'Mutirão de Checkup Rápido',
    ]);

    $service = app(ScheduleService::class);
    $slots = $service->getAvailableSlots($prof->id, '2026-11-28', 'consultation', $consultation->id);

    // Deve gerar slots a cada 15 min (08:00, 08:15, 08:30, 08:45)
    expect($slots)->toBe(['08:00', '08:15', '08:30', '08:45']);
});

test('horário extra com regra de formato contínuo gera slots divididos e respeita configurações da exceção', function () {
    Carbon::setTestNow('2026-11-20 07:00:00');
    $doctor = TeamMember::create([
        'name' => 'Dra. Camila Nogueira',
        'slug' => 'equipe/dra-camila-nogueira',
        'role_title' => 'Oftalmologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Oftalmologia Geral',
        'specialty' => 'Oftalmologia',
        'slug' => 'consultas/oftalmologia-geral-continuous-extra',
        'status' => PublishStatus::Published,
    ]);

    // Padrão semanal por duração de 30 minutos
    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-11-01',
        'end_date' => '2026-11-30',
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 30,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // Cadastra Horário Extra no domingo 29/11/2026 das 08:00 às 10:00 (120 min) no modo CONTÍNUO com 4 vagas
    ScheduleException::create([
        'professional_id' => $prof->id,
        'starts_at' => '2026-11-29 08:00:00',
        'ends_at' => '2026-11-29 10:00:00',
        'type' => ScheduleExceptionType::Extra->value,
        'attendance_type' => AttendanceType::Continuous,
        'continuous_slots' => 4,
        'buffer_minutes' => 5,
        'min_notice_hours' => 0,
        'reason' => 'Plantão Especial de Domingo Contínuo',
    ]);

    $service = app(ScheduleService::class);
    $slots = $service->getAvailableSlots($prof->id, '2026-11-29', 'consultation', $consultation->id);

    // 120 min dividido por 4 = 30 min cada slot (08:00, 08:30, 09:00, 09:30)
    expect($slots)->toBe(['08:00', '08:30', '09:00', '09:30']);
});

test('página de listagem de exceções de agenda no painel carrega com sucesso para usuário admin', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/schedule-exceptions')
        ->assertSuccessful();
});

test('horário extra em sábado após o end_date do cadastro expande max_date e gera vagas disponíveis', function () {
    Carbon::setTestNow('2026-10-26 07:00:00');
    $doctor = TeamMember::create([
        'name' => 'Dra. Luiza Castro',
        'slug' => 'equipe/dra-luiza-castro',
        'role_title' => 'Cardiologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Cardiologia Preventiva',
        'specialty' => 'Cardiologia',
        'slug' => 'consultas/cardiologia-preventiva-extra-test',
        'status' => PublishStatus::Published,
    ]);

    // Cadastro que termina na sexta-feira 2026-10-30
    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-10-26',
        'end_date' => '2026-10-30',
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // Horário Extra no sábado 2026-10-31 das 08:00 às 10:00 (após o end_date regular)
    ScheduleException::create([
        'professional_id' => $prof->id,
        'starts_at' => '2026-10-31 08:00:00',
        'ends_at' => '2026-10-31 10:00:00',
        'type' => ScheduleExceptionType::Extra->value,
        'slot_minutes' => 30,
        'min_notice_hours' => 0,
        'reason' => 'Sábado Extra',
    ]);

    // 1. Endpoint de profissionais deve retornar max_date expandido para 2026-10-31
    $response = $this->getJson("/agendamento/profissionais?categoria=consultation&bookable_id={$consultation->id}");
    $response->assertOk();
    $data = $response->json('professionals.0');
    expect($data['max_date'])->toBe('2026-10-31');

    // 2. ScheduleService deve retornar os slots do sábado 2026-10-31
    $service = app(ScheduleService::class);
    $slots = $service->getAvailableSlots($prof->id, '2026-10-31', 'consultation', $consultation->id);
    expect($slots)->toBe(['08:00', '08:30', '09:00', '09:30']);
});

test('campo professional_id em ScheduleExceptionForm formata opções no padrão Tipo de Atendimento / Categoria / Profissional / DataHora / Unidade para bloqueios', function () {
    $doctor = TeamMember::create([
        'name' => 'Dra. Carolina Mendes',
        'slug' => 'equipe/dra-carolina-mendes-test',
        'role_title' => 'Cardiologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Cardiologista',
        'specialty' => 'Cardiologia',
        'slug' => 'consultas/cardiologista-cardio-test',
        'status' => PublishStatus::Published,
    ]);

    $unit = ClinicUnit::factory()->create([
        'name' => 'Unidade Centro',
    ]);

    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-10-30',
        'end_date' => '2026-11-06',
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);
    $prof->clinicUnits()->attach($unit->id);

    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $component = Livewire::test(CreateScheduleException::class);
    $tabs = $component->instance()->form->getComponents()[0];
    $tipoTab = $tabs->getChildComponentContainer()->getComponents()[0];
    $grid = $tipoTab->getChildComponentContainer()->getComponents()[0];
    $professionalSelect = $grid->getChildComponentContainer()->getComponents()[1];

    // Executa a closure do getOptionLabelFromRecordUsing
    $closure = (new ReflectionClass($professionalSelect))->getProperty('getOptionLabelFromRecordUsing')->getValue($professionalSelect);
    $label = $closure($prof, fn ($field) => 'block');

    expect($label)->toBe('Consulta / Cardiologista / Dra. Carolina Mendes / 08:00 às 18:00 (30/10/2026 a 06/11/2026) / Unidade Centro');

    // Quando oculto no site
    $prof->update(['hide_professional_online' => true]);
    $labelHidden = $closure($prof->fresh(['teamMember', 'clinicUnits']), fn ($field) => 'block');
    expect($labelHidden)->toBe('Consulta / Cardiologista / Dra. Carolina Mendes [Oculto no site] / 08:00 às 18:00 (30/10/2026 a 06/11/2026) / Unidade Centro');

    // Quando sem unidade específica (Todas as Unidades)
    $prof->clinicUnits()->detach();
    $labelAllUnits = $closure($prof->fresh(['teamMember', 'clinicUnits']), fn ($field) => 'block');
    expect($labelAllUnits)->toBe('Consulta / Cardiologista / Dra. Carolina Mendes [Oculto no site] / 08:00 às 18:00 (30/10/2026 a 06/11/2026) / Todas as Unidades');

    // Em Horário Extra, deve mostrar a mesma formatação
    $labelExtra = $closure($prof->fresh(['teamMember', 'clinicUnits']), fn ($field) => 'extra');
    expect($labelExtra)->toBe($labelAllUnits);
});

test('ao selecionar profissional da agenda em Horário Extra preenche automaticamente Data & Horário e Formato & Regras', function () {
    $doctor = TeamMember::create([
        'name' => 'Dr. Fernando Dias',
        'slug' => 'equipe/dr-fernando-dias-test',
        'role_title' => 'Neurologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Neurológica',
        'specialty' => 'Neurologia',
        'slug' => 'consultas/consulta-neurologica-test',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Continuous,
        'start_date' => '2026-11-15',
        'end_date' => '2026-11-20',
        'start_time' => '09:00',
        'end_time' => '17:00',
        'slot_minutes' => 40,
        'continuous_slots' => 12,
        'min_notice_hours' => 4,
        'buffer_minutes' => 10,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $component = Livewire::test(CreateScheduleException::class)
        ->fillForm([
            'type' => ScheduleExceptionType::Extra->value,
        ])
        ->set('data.professional_id', $prof->id);

    $component->assertFormSet([
        'starts_at' => '2026-11-15 09:00',
        'ends_at' => '2026-11-20 17:00',
        'attendance_type' => 'continuous',
        'continuous_slots' => 12,
        'min_notice_hours' => 4,
        'buffer_minutes' => 10,
    ]);
});
