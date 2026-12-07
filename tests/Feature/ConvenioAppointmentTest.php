<?php

declare(strict_types=1);

use App\Enums\AppointmentStatus;
use App\Enums\AttendanceCategory;
use App\Enums\AttendanceMode;
use App\Enums\AttendanceType;
use App\Enums\PublishStatus;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Convenio;
use App\Models\Professional;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Services\ScheduleService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    SiteSetting::current()->update([
        'convenios_enabled' => true,
    ]);
});

function makeTeamMember(string $name = 'Dr. Teste', string $slug = 'dr-teste'): TeamMember
{
    return TeamMember::create([
        'name' => $name,
        'slug' => $slug.'-'.uniqid(),
        'role_title' => 'Médico',
        'is_active' => true,
    ]);
}

function makeConsultation(string $title = 'Cardiologia', ?float $price = 250.00, ?float $convenioPrice = null): Consultation
{
    return Consultation::create([
        'title' => $title,
        'specialty' => $title,
        'slug' => 'consultas/'.Str::slug($title).'-'.uniqid(),
        'status' => PublishStatus::Published,
        'price' => $price,
        'convenio_price' => $convenioPrice,
    ]);
}

function makeProfessional(TeamMember $member, Consultation $consultation, array $overrides = []): Professional
{
    return Professional::create(array_merge([
        'team_member_id' => $member->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_mode' => AttendanceMode::Both,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 30,
        'buffer_minutes' => 0,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ], $overrides));
}

test('endpoint /agendamento/convenios lista apenas convenios com profissionais ativos e online', function () {
    // Convênio com profissional online elegível
    $convenioComAgenda = Convenio::factory()->create(['name' => 'Unimed Nacional', 'is_active' => true]);
    $teamMember = makeTeamMember();
    $consultation = makeConsultation();

    $prof = makeProfessional($teamMember, $consultation, [
        'attendance_mode' => AttendanceMode::Both,
    ]);
    $prof->convenios()->attach($convenioComAgenda->id);

    // Convênio ativo MAS sem nenhum profissional vinculado
    Convenio::factory()->create(['name' => 'Bradesco Saúde Sem Agenda', 'is_active' => true]);

    // Convênio inativo com profissional
    $convenioInativo = Convenio::factory()->create(['name' => 'Amil Inativo', 'is_active' => false]);
    $prof->convenios()->attach($convenioInativo->id);

    $response = $this->getJson(route('agendamento.convenios'));

    $response->assertSuccessful();
    $response->assertJsonCount(1, 'convenios');
    $response->assertJsonFragment(['name' => 'Unimed Nacional']);
    $response->assertJsonMissing(['name' => 'Bradesco Saúde Sem Agenda']);
    $response->assertJsonMissing(['name' => 'Amil Inativo']);
});

test('endpoint /agendamento/convenios retorna vazio quando convenios_enabled for falso nas configuracoes', function () {
    SiteSetting::first()->update(['convenios_enabled' => false]);

    $convenio = Convenio::factory()->create(['name' => 'SulAmérica', 'is_active' => true]);
    $teamMember = makeTeamMember();
    $consultation = makeConsultation();
    $prof = makeProfessional($teamMember, $consultation, [
        'attendance_mode' => AttendanceMode::Convenio,
    ]);
    $prof->convenios()->attach($convenio->id);

    $response = $this->getJson(route('agendamento.convenios'));

    $response->assertSuccessful();
    $response->assertJsonCount(0, 'convenios');
});

test('endpoint /agendamento/atendimentos filtra por modalidade e exibe preco de convenio', function () {
    $convenio = Convenio::factory()->create(['name' => 'Golden Cross', 'is_active' => true]);
    $teamMember = makeTeamMember();

    // Consulta A: cadastrada com profissional em BOTH para o Golden Cross
    $consultaA = makeConsultation('Cardiologia Geral', 250.00, 50.00);
    $profA = makeProfessional($teamMember, $consultaA, [
        'attendance_mode' => AttendanceMode::Both,
    ]);
    $profA->convenios()->attach($convenio->id);

    // Consulta B: exclusiva Particular
    $consultaB = makeConsultation('Dermatologia Estética', 350.00, null);
    $teamMember2 = makeTeamMember('Dra. Secundária', 'dra-secundaria');
    makeProfessional($teamMember2, $consultaB, [
        'attendance_mode' => AttendanceMode::Particular,
        'start_time' => '13:00',
        'end_time' => '17:00',
    ]);

    // Busca como convênio
    $respConvenio = $this->getJson(route('agendamento.atendimentos', [
        'categoria' => 'consultation',
        'modalidade' => 'convenio',
        'convenio_id' => $convenio->id,
    ]));

    $respConvenio->assertSuccessful();
    $respConvenio->assertJsonFragment([
        'id' => $consultaA->id,
        'price' => 'R$ 50,00 (Convênio)',
    ]);
    $respConvenio->assertJsonMissing([
        'id' => $consultaB->id,
    ]);

    // Busca como particular: ambas as consultas aparecem pois profA é BOTH e profB é Particular
    $respParticular = $this->getJson(route('agendamento.atendimentos', [
        'categoria' => 'consultation',
        'modalidade' => 'particular',
    ]));

    $respParticular->assertSuccessful();
    $respParticular->assertJsonFragment([
        'id' => $consultaA->id,
        'price' => 'R$ 250,00',
    ]);
    $respParticular->assertJsonFragment([
        'id' => $consultaB->id,
        'price' => 'R$ 350,00',
    ]);
});

test('mesmo profissional com attendance_mode both disponibiliza horarios para particular e convenio com bloqueio unificado', function () {
    $convenio = Convenio::factory()->create(['is_active' => true]);
    $teamMember = makeTeamMember();
    $consultation = makeConsultation();

    // Profissional configurado como BOTH, segunda a sexta das 08:00 às 09:00, slots de 30 min (08:00 e 08:30)
    $prof = makeProfessional($teamMember, $consultation, [
        'attendance_mode' => AttendanceMode::Both,
        'start_time' => '08:00',
        'end_time' => '09:00',
        'slot_minutes' => 30,
    ]);
    $prof->convenios()->attach($convenio->id);

    $nextMonday = Carbon::now()->next(Carbon::MONDAY)->format('Y-m-d');
    $service = app(ScheduleService::class);

    // 1. Horários disponíveis para particular
    $slotsParticular = $service->getAvailableSlots(
        $prof->id,
        $nextMonday,
        'consultation',
        $consultation->id,
        onlineOnly: true,
        modality: 'particular'
    );
    expect($slotsParticular)->toContain('08:00', '08:30');

    // 2. Horários disponíveis para convênio
    $slotsConvenio = $service->getAvailableSlots(
        $prof->id,
        $nextMonday,
        'consultation',
        $consultation->id,
        onlineOnly: true,
        modality: 'convenio',
        convenioId: $convenio->id
    );
    expect($slotsConvenio)->toContain('08:00', '08:30');

    // 3. Reserva o horário das 08:00 como Particular
    Appointment::create([
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => "{$nextMonday} 08:00:00",
        'ends_at' => "{$nextMonday} 08:30:00",
        'status' => AppointmentStatus::Confirmed,
        'patient_name' => 'Maria Silva',
        'patient_phone' => '(11) 99999-9999',
        'patient_email' => 'maria@exemplo.com',
        'cancel_token_hash' => hash('sha256', 'token-particular'),
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    // 4. Verifica que o horário das 08:00 ficou bloqueado também para o Convênio!
    $slotsConvenioPosReserva = $service->getAvailableSlots(
        $prof->id,
        $nextMonday,
        'consultation',
        $consultation->id,
        onlineOnly: true,
        modality: 'convenio',
        convenioId: $convenio->id
    );
    expect($slotsConvenioPosReserva)->not->toContain('08:00');
    expect($slotsConvenioPosReserva)->toContain('08:30');
});

test('agendamento online com convenio persiste convenio_id e convenio_name snapshot', function () {
    $convenio = Convenio::factory()->create(['name' => 'Allianz Saúde', 'is_active' => true]);
    $teamMember = makeTeamMember();
    $consultation = makeConsultation();

    $prof = makeProfessional($teamMember, $consultation, [
        'attendance_mode' => AttendanceMode::Both,
    ]);
    $prof->convenios()->attach($convenio->id);

    $targetDate = Carbon::now()->next(Carbon::TUESDAY)->format('Y-m-d');

    $payload = [
        'modalidade' => 'convenio',
        'convenio_id' => $convenio->id,
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'date' => $targetDate,
        'time' => '09:00',
        'patient_name' => 'Roberto Carlos',
        'patient_phone' => '(11) 98888-7777',
        'patient_email' => 'roberto@exemplo.com',
        'consent' => '1',
    ];

    $response = $this->post(route('agendamento.store'), $payload);

    $response->assertRedirect();
    $this->assertDatabaseHas('appointments', [
        'patient_name' => 'Roberto Carlos',
        'convenio_id' => $convenio->id,
        'convenio_name' => 'Allianz Saúde',
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
    ]);
});

test('rejeita agendamento com convenio se o profissional nao aceitar o convenio', function () {
    $convenioAceito = Convenio::factory()->create(['name' => 'Convenio A', 'is_active' => true]);
    $convenioNaoAceito = Convenio::factory()->create(['name' => 'Convenio B', 'is_active' => true]);

    $teamMember = makeTeamMember();
    $consultation = makeConsultation();

    $prof = makeProfessional($teamMember, $consultation, [
        'attendance_mode' => AttendanceMode::Convenio,
    ]);
    $prof->convenios()->attach($convenioAceito->id);

    $targetDate = Carbon::now()->next(Carbon::WEDNESDAY)->format('Y-m-d');

    $payload = [
        'modalidade' => 'convenio',
        'convenio_id' => $convenioNaoAceito->id,
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'date' => $targetDate,
        'time' => '09:00',
        'patient_name' => 'Ana Paula',
        'patient_phone' => '(11) 97777-6666',
        'patient_email' => 'ana@exemplo.com',
        'consent' => '1',
    ];

    $response = $this->post(route('agendamento.store'), $payload);

    $response->assertSessionHasErrors('schedule');
    $this->assertDatabaseMissing('appointments', [
        'patient_name' => 'Ana Paula',
    ]);
});
