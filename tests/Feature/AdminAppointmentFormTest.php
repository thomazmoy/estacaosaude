<?php

declare(strict_types=1);

use App\Enums\AppointmentStatus;
use App\Enums\AttendanceCategory;
use App\Enums\AttendanceType;
use App\Enums\PublishStatus;
use App\Filament\Resources\Appointments\Pages\CreateAppointment;
use App\Filament\Resources\Appointments\Pages\EditAppointment;
use App\Filament\Resources\Appointments\Pages\ListAppointments;
use App\Filament\Resources\Appointments\Tables\AppointmentsTable;
use App\Filament\Resources\Professionals\Pages\CreateProfessional;
use App\Filament\Resources\Professionals\Pages\ListProfessionals;
use App\Models\Appointment;
use App\Models\ClinicUnit;
use App\Models\Consultation;
use App\Models\Professional;
use App\Models\TeamMember;
use App\Models\User;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Livewire\Livewire;

test('administrador consegue acessar a tela de criação de agendamento no painel', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/appointments/create')
        ->assertSuccessful();
});

test('componente CreateAppointment renderiza e permite cadastrar agendamento de acordo com a agenda do profissional', function () {
    $admin = User::factory()->admin()->create();

    $doctor = TeamMember::create([
        'name' => 'Dra. Beatriz Santos',
        'slug' => 'equipe/dra-beatriz-santos',
        'role_title' => 'Dermatologista',
        'registration_number' => 'CRM/SP 123456',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Dermatológica',
        'specialty' => 'Dermatologia',
        'slug' => 'consultas/consulta-dermatologica',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
        'start_time' => '09:00',
        'end_time' => '17:00',
        'slot_minutes' => 60,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $targetDate = Carbon::now()->next(Carbon::TUESDAY)->format('Y-m-d');

    $this->actingAs($admin);

    Livewire::test(CreateAppointment::class)
        ->fillForm([
            'bookable_type' => 'consultation',
            'bookable_id' => $consultation->id,
            'professional_id' => $prof->id,
            'status' => AppointmentStatus::Confirmed->value,
            'appointment_date' => $targetDate,
            'appointment_time' => '10:00',
            'starts_at' => "{$targetDate} 10:00",
            'ends_at' => "{$targetDate} 11:00",
            'patient_name' => 'Mariana Oliveira',
            'patient_phone' => '(11) 98765-4321',
            'patient_email' => 'mariana.oliveira@exemplo.com',
            'notes' => 'Paciente com queixa de alergia.',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $appointment = Appointment::where('patient_email', 'mariana.oliveira@exemplo.com')->first();
    expect($appointment)->not->toBeNull();
    expect($appointment->professional_id)->toBe($prof->id);
    expect($appointment->bookable_type)->toBe('consultation');
    expect($appointment->bookable_id)->toBe($consultation->id);
    expect($appointment->status)->toBe(AppointmentStatus::Confirmed);
    expect($appointment->starts_at->format('H:i'))->toBe('10:00');
    expect($appointment->ends_at->format('H:i'))->toBe('11:00');
    expect($appointment->consent_text)->not->toBeNull();
    expect($appointment->cancel_token_hash)->not->toBeNull();
});

test('componente EditAppointment carrega os dados e permite atualizar o agendamento', function () {
    $admin = User::factory()->admin()->create();

    $doctor = TeamMember::create([
        'name' => 'Dr. Fernando Silva',
        'slug' => 'equipe/dr-fernando-silva',
        'role_title' => 'Cardiologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Cardiologia Clínica',
        'specialty' => 'Cardiologia',
        'slug' => 'consultas/cardiologia-clinica',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $targetDate = Carbon::now()->next(Carbon::THURSDAY)->format('Y-m-d');

    $appointment = Appointment::create([
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => "{$targetDate} 14:00:00",
        'ends_at' => "{$targetDate} 14:30:00",
        'status' => AppointmentStatus::Pending,
        'patient_name' => 'Roberto Carlos',
        'patient_phone' => '(11) 91234-5678',
        'patient_email' => 'roberto@exemplo.com',
        'cancel_token_hash' => hash('sha256', 'token-edit-123'),
        'consent_at' => now(),
        'consent_text' => 'Consentimento interno.',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    $this->actingAs($admin);

    Livewire::test(EditAppointment::class, ['record' => $appointment->id])
        ->assertFormSet([
            'patient_name' => 'Roberto Carlos',
            'patient_email' => 'roberto@exemplo.com',
            'bookable_type' => 'consultation',
            'bookable_id' => $consultation->id,
            'professional_id' => $prof->id,
        ])
        ->fillForm([
            'patient_name' => 'Roberto Carlos Atualizado',
            'status' => AppointmentStatus::Confirmed->value,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($appointment->fresh()->patient_name)->toBe('Roberto Carlos Atualizado');
    expect($appointment->fresh()->status)->toBe(AppointmentStatus::Confirmed);
});

test('campo de medico carrega apenas um item mesmo com multiplas disponibilidades cadastradas para o mesmo profissional', function () {
    $admin = User::factory()->admin()->create();

    $doctor = TeamMember::create([
        'name' => 'Dra. Camila Duarte',
        'slug' => 'equipe/dra-camila-duarte',
        'role_title' => 'Ginecologista',
        'registration_number' => 'CRM/SP 998877',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Ginecológica',
        'specialty' => 'Ginecologia',
        'slug' => 'consultas/consulta-ginecologica',
        'status' => PublishStatus::Published,
    ]);

    // Cadastro 1: Manhã (08:00 às 12:00)
    $prof1 = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 30,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // Cadastro 2: Tarde (14:00 às 18:00) para o MESMO médico e procedimento
    $prof2 = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
        'start_time' => '14:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $this->actingAs($admin);

    $test = Livewire::test(CreateAppointment::class)
        ->set('data.bookable_type', 'consultation')
        ->set('data.bookable_id', $consultation->id);

    // O select de profissional deve conter exatamente 1 item para a Dra. Camila
    $profOptions = $test->instance()->form->getComponent('professional_id')->getOptions();

    expect($profOptions)->toHaveCount(1);
    expect(array_values($profOptions)[0])->toContain('Dra. Camila Duarte');
});

test('campos de data em agendamento e profissional usam formato brasileiro, iniciam no domingo e possuem icone de calendario', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    // Formulário de Agendamento
    $appointmentTest = Livewire::test(CreateAppointment::class);
    /** @var DatePicker $appointmentDateField */
    $appointmentDateField = $appointmentTest->instance()->form->getComponent('appointment_date');

    expect($appointmentDateField->getFirstDayOfWeek())->toBe(7)
        ->and($appointmentDateField->getDisplayFormat())->toBe('d/m/Y')
        ->and($appointmentDateField->getPrefixIcon())->toBe(Heroicon::OutlinedCalendar);

    // Formulário de Profissional da Agenda
    $professionalTest = Livewire::test(CreateProfessional::class);
    /** @var DatePicker $startDateField */
    $startDateField = $professionalTest->instance()->form->getComponent('start_date');
    /** @var DatePicker $endDateField */
    $endDateField = $professionalTest->instance()->form->getComponent('end_date');

    expect($startDateField->getFirstDayOfWeek())->toBe(7)
        ->and($startDateField->getDisplayFormat())->toBe('d/m/Y')
        ->and($startDateField->getPrefixIcon())->toBe(Heroicon::OutlinedCalendar);

    expect($endDateField->getFirstDayOfWeek())->toBe(7)
        ->and($endDateField->getDisplayFormat())->toBe('d/m/Y')
        ->and($endDateField->getPrefixIcon())->toBe(Heroicon::OutlinedCalendar);
});

test('profissional com hide_professional_online ativado aparece nas opcoes do painel administrativo com indicacao de oculto no site', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $doctor = TeamMember::create([
        'name' => 'Dr. Marcelo Oculto',
        'slug' => 'equipe/dr-marcelo-oculto',
        'role_title' => 'Cardiologista',
        'registration_number' => 'CRM 9988',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Cardiologia Privada',
        'specialty' => 'Cardiologia',
        'slug' => 'consultas/consulta-cardiologia-privada',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'slot_minutes' => 30,
        'accepts_online' => true,
        'hide_professional_online' => true,
        'is_active' => true,
    ]);

    $test = Livewire::test(CreateAppointment::class)
        ->fillForm([
            'bookable_type' => 'consultation',
            'bookable_id' => $consultation->id,
        ]);

    $profOptions = $test->instance()->form->getComponent('professional_id')->getOptions();

    expect($profOptions)->toHaveKey($prof->id)
        ->and($profOptions[$prof->id])->toContain('Dr. Marcelo Oculto')
        ->and($profOptions[$prof->id])->toContain('[Oculto no site]');
});

test('tabela de profissionais da agenda renderiza com sucesso e aplica ícone de olho cortado para profissional oculto', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $doctor = TeamMember::create([
        'name' => 'Dr. Lucas Almeida',
        'slug' => 'equipe/dr-lucas-almeida-test',
        'role_title' => 'Dermatologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Dermatologia',
        'specialty' => 'Dermatologia',
        'slug' => 'consultas/consulta-dermatologia-icon-test',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'slot_minutes' => 30,
        'accepts_online' => true,
        'hide_professional_online' => true,
        'is_active' => true,
    ]);

    $component = Livewire::test(ListProfessionals::class);
    $component->assertSuccessful();

    $table = $component->instance()->getTable();
    $col = $table->getColumn('teamMember.name');
    $col->record($prof);

    // Description não deve mais conter a frase 'Oculto no Agendamento Online'
    $description = $col->getDescriptionBelow();
    expect($description)->toBe('Dermatologista')
        ->and($description)->not->toContain('Oculto no Agendamento Online');

    // Deve conter o ícone OutlinedEyeSlash e tooltip
    $icon = $col->getIcon($prof->teamMember?->name);
    expect($icon)->toBe(Heroicon::OutlinedEyeSlash);

    $tooltip = $col->getTooltip($prof->teamMember?->name);
    expect($tooltip)->toBe('Oculto no Agendamento Online');
});

test('formulario de criacao gera automaticamente o codigo de agendamento e formulario de edicao mantem o campo desabilitado', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    // 1. Criação: ao carregar o formulário, verification_code já vem preenchido automaticamente
    $createTest = Livewire::test(CreateAppointment::class);
    $createCode = $createTest->get('data.verification_code');

    expect($createCode)->not->toBeEmpty();
    expect($createCode)->toMatch('/^[A-Z0-9]{3}-\d{4}-[23456789ABCDEFGHJKLMNPQRSTUVWXYZ]{6}$/');

    // 2. Edição: formulário carrega o código já existente e campo é desabilitado para edição
    $doctor = TeamMember::create([
        'name' => 'Dr. Validador Código',
        'slug' => 'equipe/dr-validador-codigo',
        'role_title' => 'Médico Clínico',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Código Teste',
        'specialty' => 'Geral',
        'slug' => 'consultas/consulta-codigo-teste',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'is_active' => true,
    ]);

    $existingApt = Appointment::create([
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => Carbon::now()->addDays(2)->format('Y-m-d 10:00:00'),
        'ends_at' => Carbon::now()->addDays(2)->format('Y-m-d 10:30:00'),
        'status' => AppointmentStatus::Confirmed,
        'patient_name' => 'Paciente Código Seguro',
        'patient_phone' => '(11) 98888-7777',
        'patient_email' => 'seguro@exemplo.com',
        'cancel_token_hash' => hash('sha256', 'token-seguro-123'),
        'consent_at' => now(),
        'consent_text' => 'Termo aceito.',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    $origCode = $existingApt->verification_code;
    expect($origCode)->not->toBeEmpty();

    $editTest = Livewire::test(EditAppointment::class, ['record' => $existingApt->id]);
    $editTest->assertFormSet([
        'verification_code' => $origCode,
    ]);

    // Verifica que o schema define verification_code como disabled
    $form = $editTest->instance()->form;
    $field = $form->getComponent('verification_code');
    expect($field)->not->toBeNull();
    expect($field->isDisabled())->toBeTrue();
});

test('tabela de agendamentos configura layout de filtros com 3 colunas e largura 4xl', function () {
    $table = new Table(new ListAppointments);
    AppointmentsTable::configure($table);

    expect($table->getFiltersFormColumns())->toBe(3);
    expect($table->getFiltersFormWidth())->toBe(Width::FourExtraLarge);

    // Sem unidades extras, clinic_unit_id fica oculto
    expect($table->getFilters())->toHaveKeys([
        'convenio_id',
        'bookable_type',
        'periodo',
        'status',
        'hide_professional_online',
    ]);

    // Com unidades extras registradas, clinic_unit_id passa a ser visível
    ClinicUnit::create([
        'name' => 'Unidade Filial Teste',
        'slug' => 'unidade-filial-teste',
        'address_full' => 'Rua das Flores, 123',
        'is_headquarters' => false,
        'is_active' => true,
    ]);

    $tableWithUnits = new Table(new ListAppointments);
    AppointmentsTable::configure($tableWithUnits);

    expect($tableWithUnits->getFilters())->toHaveKey('clinic_unit_id');
});
