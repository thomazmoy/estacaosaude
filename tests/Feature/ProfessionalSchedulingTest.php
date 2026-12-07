<?php

declare(strict_types=1);

use App\Enums\AppointmentStatus;
use App\Enums\AttendanceCategory;
use App\Enums\AttendanceType;
use App\Enums\PublishStatus;
use App\Filament\Resources\Professionals\Pages\CreateProfessional;
use App\Filament\Resources\Professionals\Pages\ListProfessionals;
use App\Models\Appointment;
use App\Models\ClinicUnit;
use App\Models\Combo;
use App\Models\Consultation;
use App\Models\Dentistry;
use App\Models\Exam;
use App\Models\Professional;
use App\Models\ProfessionalBookable;
use App\Models\TeamMember;
use App\Models\Therapy;
use App\Models\User;
use App\Services\ScheduleService;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

test('permite criar profissional da agenda no formato por duração', function () {
    $doctor = TeamMember::create([
        'name' => 'Dr. Marcelo Silva',
        'slug' => 'equipe/dr-marcelo-silva',
        'role_title' => 'Cardiologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Cardiológica',
        'specialty' => 'Cardiologia',
        'slug' => 'consultas/cardiologia',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-10-15',
        'end_date' => '2026-12-31',
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 45,
        'buffer_minutes' => 10,
        'min_notice_hours' => 3,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    expect($prof->refresh())
        ->start_date->format('Y-m-d')->toBe('2026-10-15')
        ->end_date->format('Y-m-d')->toBe('2026-12-31')
        ->start_time->toContain('08:00')
        ->end_time->toContain('18:00')
        ->slot_minutes->toBe(45)
        ->buffer_minutes->toBe(10)
        ->min_notice_hours->toBe(3)
        ->category->toBe(AttendanceCategory::Consultation)
        ->attendance_type->toBe(AttendanceType::Duration)
        ->bookable_title->toContain('Consulta Cardiológica');

    // Verifica sincronização automática com professional_bookables
    $bookable = ProfessionalBookable::where('professional_id', $prof->id)->first();
    expect($bookable)
        ->not->toBeNull()
        ->bookable_type->toBe('consultation')
        ->bookable_id->toBe($consultation->id);
});

test('permite criar profissional da agenda no formato contínuo', function () {
    $doctor = TeamMember::create([
        'name' => 'Dra. Ana Paula',
        'slug' => 'equipe/dra-ana-paula',
        'role_title' => 'Radiologista',
        'is_active' => true,
    ]);

    $exam = Exam::create([
        'title' => 'Ultrassonografia Abdominal',
        'slug' => 'exames/ultrassonografia-abdominal',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Exam,
        'bookable_id' => $exam->id,
        'attendance_type' => AttendanceType::Continuous,
        'start_date' => '2026-11-01',
        'end_date' => '2026-11-30',
        'start_time' => '08:00',
        'end_time' => '12:00',
        'continuous_slots' => 12,
        'buffer_minutes' => 0,
        'min_notice_hours' => 1,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    expect($prof->refresh())
        ->start_date->format('Y-m-d')->toBe('2026-11-01')
        ->end_date->format('Y-m-d')->toBe('2026-11-30')
        ->start_time->toContain('08:00')
        ->end_time->toContain('12:00')
        ->continuous_slots->toBe(12)
        ->category->toBe(AttendanceCategory::Exam)
        ->attendance_type->toBe(AttendanceType::Continuous)
        ->bookable_title->toBe('Ultrassonografia Abdominal');
});

test('Professional::getActiveBookablesForCategory lista apenas itens publicados para cada categoria', function () {
    $activeConsultation = Consultation::create([
        'title' => 'Consulta Geral',
        'specialty' => 'Clínica Geral',
        'slug' => 'consultas/clinica-geral-ativa',
        'status' => PublishStatus::Published,
    ]);
    $draftConsultation = Consultation::create([
        'title' => 'Consulta Rascunho',
        'specialty' => 'Clínica Geral',
        'slug' => 'consultas/clinica-geral-draft',
        'status' => PublishStatus::Draft,
    ]);

    $activeExam = Exam::create([
        'title' => 'Hemograma Completo',
        'slug' => 'exames/hemograma-completo-ativo',
        'status' => PublishStatus::Published,
    ]);
    $draftExam = Exam::create([
        'title' => 'Raio-X Rascunho',
        'slug' => 'exames/raio-x-draft',
        'status' => PublishStatus::Draft,
    ]);

    $activeCombo = Combo::create([
        'title' => 'Check-up Homem',
        'slug' => 'combos/check-up-homem-ativo',
        'status' => PublishStatus::Published,
    ]);

    $activeTherapy = Therapy::create([
        'title' => 'Sessão de Fisioterapia',
        'slug' => 'terapias/fisioterapia-ativa',
        'status' => PublishStatus::Published,
    ]);

    $activeDentistry = Dentistry::create([
        'title' => 'Limpeza Dental',
        'slug' => 'odontologia/limpeza-dental-ativa',
        'status' => PublishStatus::Published,
    ]);

    $consultationList = Professional::getActiveBookablesForCategory('consultation');
    expect($consultationList)
        ->toHaveKey($activeConsultation->id)
        ->not->toHaveKey($draftConsultation->id);

    $examList = Professional::getActiveBookablesForCategory('exam');
    expect($examList)
        ->toHaveKey($activeExam->id)
        ->not->toHaveKey($draftExam->id);

    $comboList = Professional::getActiveBookablesForCategory('combo');
    expect($comboList)->toHaveKey($activeCombo->id);

    $therapyList = Professional::getActiveBookablesForCategory('therapy');
    expect($therapyList)->toHaveKey($activeTherapy->id);

    $dentistryList = Professional::getActiveBookablesForCategory('dentistry');
    expect($dentistryList)->toHaveKey($activeDentistry->id);
});

test('administrador acessa a listagem e criação de profissionais da agenda no filament', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/professionals')
        ->assertSuccessful();

    $this->actingAs($admin)
        ->get('/admin/professionals/create')
        ->assertSuccessful();
});

test('impede salvar profissional quando intervalo de limpeza ultrapassa o tempo dividido por agendamento no modo contínuo', function () {
    $doctor = TeamMember::create([
        'name' => 'Dr. Fernando Dias',
        'slug' => 'equipe/dr-fernando-dias',
        'role_title' => 'Ortopedista',
        'is_active' => true,
    ]);

    $exam = Exam::create([
        'title' => 'Ressonância Magnética',
        'slug' => 'exames/ressonancia-magnetica',
        'status' => PublishStatus::Published,
    ]);

    // 08:00 às 10:00 = 120 min. 4 agendamentos = 30 min por vaga.
    // Buffer de 30 min ou mais deve lançar exceção.
    expect(function () use ($doctor, $exam) {
        Professional::create([
            'team_member_id' => $doctor->id,
            'category' => AttendanceCategory::Exam,
            'bookable_id' => $exam->id,
            'attendance_type' => AttendanceType::Continuous,
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(30)->format('Y-m-d'),
            'start_time' => '08:00',
            'end_time' => '10:00',
            'continuous_slots' => 4,
            'buffer_minutes' => 30, // igual a 30 min -> inválido!
            'min_notice_hours' => 0,
            'accepts_online' => true,
            'is_active' => true,
        ]);
    })->toThrow(InvalidArgumentException::class);
});

test('divide corretamente o tempo total diário em quantidade de agendamentos com intervalo de descanso no ScheduleService', function () {
    Carbon::setTestNow('2026-11-15 08:00:00');

    $doctor = TeamMember::create([
        'name' => 'Dra. Camila Soares',
        'slug' => 'equipe/dra-camila-soares',
        'role_title' => 'Oftalmologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Oftalmológica',
        'specialty' => 'Oftalmologia',
        'slug' => 'consultas/oftalmo-camila',
        'status' => PublishStatus::Published,
    ]);

    // 08:00 às 12:00 = 240 minutos.
    // Quantidade de agendamentos = 4 -> 60 minutos por divisão.
    // Intervalo de limpeza/descanso = 15 minutos -> 45 min atendimento + 15 min descanso.
    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Continuous,
        'start_date' => '2026-11-01',
        'end_date' => '2026-11-30',
        'start_time' => '08:00',
        'end_time' => '12:00',
        'continuous_slots' => 4,
        'buffer_minutes' => 15,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $service = app(ScheduleService::class);
    $slots = $service->getAvailableSlots($prof->id, '2026-11-20');

    expect($slots)->toBe(['08:00', '09:00', '10:00', '11:00']);

    Carbon::setTestNow();
});

test('permite excluir disponibilidade em Profissionais da Agenda mesmo com agendamento vinculado preservando o nome do profissional', function (): void {
    $doctor = TeamMember::create([
        'name' => 'Dr. Roberto Exclusão',
        'slug' => 'equipe/dr-roberto-exclusao',
        'role_title' => 'Neurologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Neurológica',
        'specialty' => 'Neurologia',
        'slug' => 'consultas/neurologia-roberto',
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
        'slot_minutes' => 30,
        'buffer_minutes' => 0,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => '2026-11-10 09:00:00',
        'ends_at' => '2026-11-10 09:30:00',
        'status' => AppointmentStatus::Pending,
        'patient_name' => 'Paciente Teste',
        'patient_phone' => '(91) 98888-7777',
        'patient_email' => 'paciente@teste.com',
        'cancel_token_hash' => hash('sha256', 'token-teste'),
        'consent_at' => now(),
        'consent_text' => 'Termo aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    $prof->delete();

    expect(Professional::find($prof->id))->toBeNull();

    $appointment->refresh();
    expect($appointment->professional_id)->toBeNull()
        ->and($appointment->professional_name)->toBe('Dr. Roberto Exclusão');
});

test('permite criar disponibilidade em Profissionais da Agenda sem vincular um médico (opcional)', function () {
    $consultation = Consultation::create([
        'title' => 'Exame de Sangue / Atendimento Geral',
        'specialty' => 'Laboratório',
        'slug' => 'consultas/laboratorio-geral',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => null,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-11-01',
        'end_date' => '2026-11-30',
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 30,
        'buffer_minutes' => 0,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    expect($prof->refresh()->team_member_id)->toBeNull()
        ->and($prof->teamMember)->toBeNull();
});

test('impede salvar disponibilidade com médico vinculado quando possui múltiplas unidades associadas', function () {
    $doctor = TeamMember::create([
        'name' => 'Dra. Camila Unidades',
        'slug' => 'equipe/dra-camila-unidades',
        'role_title' => 'Dermatologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Dermatológica',
        'specialty' => 'Dermatologia',
        'slug' => 'consultas/dermatologia-unidades',
        'status' => PublishStatus::Published,
    ]);

    $unit1 = ClinicUnit::factory()->create([
        'name' => 'Unidade Matriz',
        'slug' => 'unidade-matriz-teste',
        'is_active' => true,
        'is_headquarters' => true,
        'order' => 1,
    ]);

    $unit2 = ClinicUnit::factory()->create([
        'name' => 'Unidade Filial Centro',
        'slug' => 'unidade-filial-centro',
        'is_active' => true,
        'is_headquarters' => false,
        'order' => 2,
    ]);

    $prof = Professional::create([
        'team_member_id' => null,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-11-01',
        'end_date' => '2026-11-30',
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 30,
        'buffer_minutes' => 0,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $prof->clinicUnits()->attach([$unit1->id, $unit2->id]);

    expect(fn () => $prof->update(['team_member_id' => $doctor->id]))
        ->toThrow(ValidationException::class);
});

test('permite salvar disponibilidade com médico vinculado quando possui apenas uma unidade associada', function () {
    $doctor = TeamMember::create([
        'name' => 'Dr. Fernando Unica',
        'slug' => 'equipe/dr-fernando-unica',
        'role_title' => 'Ortopedista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Ortopédica',
        'specialty' => 'Ortopedia',
        'slug' => 'consultas/ortopedia-unica',
        'status' => PublishStatus::Published,
    ]);

    $unit = ClinicUnit::factory()->create([
        'name' => 'Unidade Bairro',
        'slug' => 'unidade-bairro-teste',
        'is_active' => true,
        'is_headquarters' => false,
        'order' => 1,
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
        'slot_minutes' => 30,
        'buffer_minutes' => 0,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $prof->clinicUnits()->attach([$unit->id]);

    expect($prof->refresh()->team_member_id)->toBe($doctor->id)
        ->and($prof->clinicUnits)->toHaveCount(1);
});

test('componente CreateProfessional limpa team_member_id quando mais de uma unidade for submetida', function () {
    $admin = User::factory()->admin()->create();

    $doctor = TeamMember::create([
        'name' => 'Dr. Lucas Livewire',
        'slug' => 'equipe/dr-lucas-livewire',
        'role_title' => 'Ginecologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Ginecológica',
        'specialty' => 'Ginecologia',
        'slug' => 'consultas/ginecologia-livewire',
        'status' => PublishStatus::Published,
    ]);

    $unit1 = ClinicUnit::factory()->create([
        'name' => 'Unidade Alpha',
        'slug' => 'unidade-alpha-livewire',
        'is_active' => true,
        'is_headquarters' => true,
        'order' => 1,
    ]);

    $unit2 = ClinicUnit::factory()->create([
        'name' => 'Unidade Beta',
        'slug' => 'unidade-beta-livewire',
        'is_active' => true,
        'is_headquarters' => false,
        'order' => 2,
    ]);

    Livewire::actingAs($admin)
        ->test(CreateProfessional::class)
        ->fillForm([
            'category' => 'consultation',
            'bookable_id' => $consultation->id,
            'team_member_id' => $doctor->id,
            'attendance_mode' => 'particular',
            'clinicUnits' => [$unit1->id, $unit2->id],
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(30)->format('Y-m-d'),
            'start_time' => '08:00',
            'end_time' => '12:00',
            'slot_minutes' => 30,
            'buffer_minutes' => 0,
            'min_notice_hours' => 0,
            'accepts_online' => true,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $created = Professional::where('bookable_id', $consultation->id)->first();
    expect($created)->not->toBeNull()
        ->and($created->team_member_id)->toBeNull();
});

test('componente CreateProfessional valida e rejeita team_member_id se houver multiplas unidades vinculadas', function () {
    $admin = User::factory()->admin()->create();

    $doctor = TeamMember::create([
        'name' => 'Dr. Bruno Validacao',
        'slug' => 'equipe/dr-bruno-validacao',
        'role_title' => 'Neurologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Neurológica',
        'specialty' => 'Neurologia',
        'slug' => 'consultas/neurologia-validacao',
        'status' => PublishStatus::Published,
    ]);

    $unit1 = ClinicUnit::factory()->create([
        'name' => 'Unidade Norte',
        'slug' => 'unidade-norte-val',
        'is_active' => true,
        'order' => 1,
    ]);

    $unit2 = ClinicUnit::factory()->create([
        'name' => 'Unidade Sul',
        'slug' => 'unidade-sul-val',
        'is_active' => true,
        'order' => 2,
    ]);

    Livewire::actingAs($admin)
        ->test(CreateProfessional::class)
        ->fillForm([
            'category' => 'consultation',
            'bookable_id' => $consultation->id,
            'team_member_id' => $doctor->id,
            'attendance_mode' => 'particular',
            'clinicUnits' => [$unit1->id, $unit2->id],
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(30)->format('Y-m-d'),
            'start_time' => '08:00',
            'end_time' => '12:00',
            'slot_minutes' => 30,
            'buffer_minutes' => 0,
            'min_notice_hours' => 0,
            'accepts_online' => true,
            'is_active' => true,
        ])
        ->assertFormSet(['team_member_id' => null]);
});

test('componente CreateProfessional permite ativar hide_professional_online e salva corretamente', function () {
    $admin = User::factory()->admin()->create();

    $doctor = TeamMember::create([
        'name' => 'Dra. Patricia Oculta',
        'slug' => 'equipe/dra-patricia-oculta',
        'role_title' => 'Oftalmologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Oftalmologia Teste',
        'specialty' => 'Oftalmologia',
        'slug' => 'consultas/oftalmologia-teste',
        'status' => PublishStatus::Published,
    ]);

    Livewire::actingAs($admin)
        ->test(CreateProfessional::class)
        ->fillForm([
            'category' => 'consultation',
            'bookable_id' => $consultation->id,
            'team_member_id' => $doctor->id,
            'hide_professional_online' => true,
            'attendance_mode' => 'particular',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(30)->format('Y-m-d'),
            'start_time' => '08:00',
            'end_time' => '12:00',
            'slot_minutes' => 30,
            'buffer_minutes' => 0,
            'min_notice_hours' => 0,
            'accepts_online' => true,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $created = Professional::where('bookable_id', $consultation->id)->first();
    expect($created)->not->toBeNull()
        ->and($created->team_member_id)->toBe($doctor->id)
        ->and($created->hide_professional_online)->toBeTrue();
});

test('página ListProfessionals renderiza tabela com filtros aprimorados', function () {
    $admin = User::factory()->admin()->create();

    $doctor = TeamMember::create([
        'name' => 'Dr. Henrique Filtro',
        'slug' => 'equipe/dr-henrique-filtro',
        'role_title' => 'Neurologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Neurologia Filtro',
        'specialty' => 'Neurologia',
        'slug' => 'consultas/neurologia-filtro',
        'status' => PublishStatus::Published,
    ]);

    $profWithDoctor = Professional::create([
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'team_member_id' => $doctor->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => now()->format('Y-m-d'),
        'end_date' => now()->addDays(20)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $profWithoutDoctor = Professional::create([
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'team_member_id' => null,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => now()->subDays(10)->format('Y-m-d'),
        'end_date' => now()->subDay()->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 30,
        'accepts_online' => false,
        'is_active' => true,
    ]);

    Livewire::actingAs($admin)
        ->test(ListProfessionals::class)
        ->assertCanSeeTableRecords([$profWithDoctor, $profWithoutDoctor])
        ->filterTable('team_member_id', $doctor->id)
        ->assertCanSeeTableRecords([$profWithDoctor])
        ->assertCanNotSeeTableRecords([$profWithoutDoctor])
        ->filterTable('team_member_id', null)
        ->filterTable('has_team_member', false)
        ->assertCanSeeTableRecords([$profWithoutDoctor])
        ->assertCanNotSeeTableRecords([$profWithDoctor])
        ->filterTable('has_team_member', null)
        ->filterTable('status_vigencia', 'vigente')
        ->assertCanSeeTableRecords([$profWithDoctor])
        ->assertCanNotSeeTableRecords([$profWithoutDoctor])
        ->filterTable('status_vigencia', 'expirado')
        ->assertCanSeeTableRecords([$profWithoutDoctor])
        ->assertCanNotSeeTableRecords([$profWithDoctor]);
});
