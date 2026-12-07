<?php

declare(strict_types=1);

use App\Enums\AttendanceCategory;
use App\Enums\AttendanceModality;
use App\Enums\AttendanceType;
use App\Enums\PublishStatus;
use App\Enums\TelemedicineMode;
use App\Models\Appointment;
use App\Models\ClinicUnit;
use App\Models\Consultation;
use App\Models\Professional;
use App\Models\ScheduleRule;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Services\ScheduleService;
use Carbon\Carbon;

test('pagina institucional de consulta online responde 200 quando ativa e 404 quando desativada', function (): void {
    $settings = SiteSetting::current();
    $settings->update(['telemedicine_enabled' => true]);

    $onlineConsultation = Consultation::create([
        'title' => 'Cardiologia Online',
        'specialty' => 'Cardiologia',
        'slug' => 'consulta/cardiologia-online',
        'telemedicine_available' => true,
        'status' => PublishStatus::Published,
    ]);

    $inPersonOnly = Consultation::create([
        'title' => 'Ortopedia Presencial',
        'specialty' => 'Ortopedia',
        'slug' => 'consulta/ortopedia-presencial',
        'telemedicine_available' => false,
        'status' => PublishStatus::Published,
    ]);

    $response = $this->get('/consulta-online');
    $response->assertStatus(200);
    $response->assertSee($onlineConsultation->title);
    expect($response->viewData('consultations')->pluck('title')->all())
        ->toContain($onlineConsultation->title)
        ->not->toContain($inPersonOnly->title);

    $settings->update(['telemedicine_enabled' => false]);
    $this->get('/consulta-online')->assertStatus(404);
});

test('endpoints de agendamento filtram apenas consultas e profissionais de telemedicina quando attendance_modality e online', function (): void {
    $settings = SiteSetting::current();
    $settings->update([
        'online_booking_enabled' => true,
        'telemedicine_enabled' => true,
        'show_prices_on_site' => true,
        'show_consultation_prices' => true,
    ]);

    $onlineConsultation = Consultation::create([
        'title' => 'Psicologia',
        'specialty' => 'Psicologia',
        'slug' => 'consulta/psicologia',
        'price' => 200.00,
        'telemedicine_available' => true,
        'telemedicine_price' => 150.00,
        'status' => PublishStatus::Published,
    ]);

    $presencialConsultation = Consultation::create([
        'title' => 'Dermatologia',
        'specialty' => 'Dermatologia',
        'slug' => 'consulta/dermatologia',
        'price' => 250.00,
        'telemedicine_available' => false,
        'status' => PublishStatus::Published,
    ]);

    $drOnline = TeamMember::create([
        'name' => 'Dra. Maria Online',
        'slug' => 'equipe/dra-maria-online',
        'role_title' => 'Psicóloga',
        'is_active' => true,
    ]);

    $profOnline = Professional::create([
        'team_member_id' => $drOnline->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $onlineConsultation->id,
        'attendance_type' => AttendanceType::Duration,
        'telemedicine_mode' => TelemedicineMode::OnlineOnly,
        'telemedicine_room_url' => 'https://meet.google.com/abc-defg-hij',
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $atendimentosRes = $this->getJson('/agendamento/atendimentos?categoria=consultation&modalidade=particular&attendance_modality=online');
    $atendimentosRes->assertOk();
    $atendimentosRes->assertJsonFragment(['title' => 'Psicologia', 'price' => 'R$ 150,00']);
    $atendimentosRes->assertJsonMissing(['title' => 'Dermatologia']);

    $profsRes = $this->getJson("/agendamento/profissionais?categoria=consultation&bookable_id={$onlineConsultation->id}&modalidade=particular&attendance_modality=online");
    $profsRes->assertOk();
    $profsRes->assertJsonFragment(['id' => $profOnline->id, 'name' => 'Dra. Maria Online']);
});

test('permite reservar consulta online sem selecionar unidade fisica e exige TCLE de telemedicina', function (): void {
    $settings = SiteSetting::current();
    $settings->update([
        'online_booking_enabled' => true,
        'telemedicine_enabled' => true,
        'units_enabled' => true,
        'turnstile_enabled' => false,
    ]);

    ClinicUnit::create([
        'name' => 'Unidade Matriz',
        'slug' => 'matriz',
        'address_full' => 'Rua Teste, 100 - Centro',
        'is_headquarters' => true,
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Clínica Geral',
        'specialty' => 'Clínica Médica',
        'slug' => 'consulta/clinica-geral',
        'telemedicine_available' => true,
        'telemedicine_instructions' => 'Acesse 5 minutos antes com documento.',
        'status' => PublishStatus::Published,
    ]);

    $doctor = TeamMember::create([
        'name' => 'Dr. João Telemedicina',
        'slug' => 'equipe/dr-joao-telemedicina',
        'role_title' => 'Clínico Geral',
        'is_active' => true,
    ]);

    $prof = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'telemedicine_mode' => TelemedicineMode::Both,
        'telemedicine_room_url' => 'https://meet.google.com/tele-med-123',
        'slot_minutes' => 30,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $targetDate = Carbon::tomorrow();
    ScheduleRule::create([
        'professional_id' => $prof->id,
        'weekday' => $targetDate->dayOfWeek,
        'start_time' => '09:00',
        'end_time' => '12:00',
        'is_active' => true,
    ]);

    $scheduleService = app(ScheduleService::class);
    $slots = $scheduleService->getAvailableSlots(
        $prof->id,
        $targetDate->format('Y-m-d'),
        'consultation',
        $consultation->id,
        onlineOnly: true,
        attendanceModality: 'online',
    );
    expect($slots)->toContain('09:00');

    // Sem telemedicine_consent deve falhar
    $failResponse = $this->post('/agendamento/reservar', [
        'attendance_modality' => 'online',
        'modalidade' => 'particular',
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'date' => $targetDate->format('Y-m-d'),
        'time' => '09:00',
        'patient_name' => 'Ana Paula',
        'patient_phone' => '(11) 99999-8888',
        'patient_email' => 'ana@example.com',
        'consent' => '1',
    ]);
    $failResponse->assertSessionHasErrors('telemedicine_consent');

    // Com telemedicine_consent e sem unit_id deve funcionar
    $okResponse = $this->post('/agendamento/reservar', [
        'attendance_modality' => 'online',
        'modalidade' => 'particular',
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'date' => $targetDate->format('Y-m-d'),
        'time' => '09:00',
        'patient_name' => 'Ana Paula',
        'patient_phone' => '(11) 99999-8888',
        'patient_email' => 'ana@example.com',
        'consent' => '1',
        'telemedicine_consent' => '1',
    ]);
    $okResponse->assertRedirect();

    $appointment = Appointment::latest('id')->first();
    expect($appointment)->not->toBeNull();
    expect($appointment->modality)->toBe(AttendanceModality::Online);
    expect($appointment->clinic_unit_id)->toBeNull();
    expect($appointment->meeting_url)->toBe('https://meet.google.com/tele-med-123');
    expect($appointment->meeting_instructions)->toBe('Acesse 5 minutos antes com documento.');
    expect($appointment->telemedicine_consent_at)->not->toBeNull();

    $confirmedResponse = $this->get($okResponse->headers->get('Location'));
    $confirmedResponse->assertStatus(200);
    $confirmedResponse->assertSee('Consulta Online (Telemedicina)');
    $confirmedResponse->assertDontSee('https://meet.google.com/tele-med-123');
});

test('profissional cadastrado como somente online aparece em consulta online e nao aparece em presencial', function (): void {
    $settings = SiteSetting::current();
    $settings->update([
        'online_booking_enabled' => true,
        'telemedicine_enabled' => true,
    ]);

    $onlineOnlyConsultation = Consultation::create([
        'title' => 'Psiquiatria Telemedicina',
        'specialty' => 'Psiquiatria',
        'slug' => 'consulta/psiquiatria-telemedicina',
        'telemedicine_available' => false,
        'status' => PublishStatus::Published,
    ]);

    $presencialConsultation = Consultation::create([
        'title' => 'Ortopedia Presencial',
        'specialty' => 'Ortopedia',
        'slug' => 'consulta/ortopedia-presencial',
        'telemedicine_available' => false,
        'status' => PublishStatus::Published,
    ]);

    $drOnline = TeamMember::create([
        'name' => 'Dr. Online Exclusivo',
        'slug' => 'equipe/dr-online-exclusivo',
        'role_title' => 'Psiquiatra',
        'is_active' => true,
    ]);

    $profOnline = Professional::create([
        'team_member_id' => $drOnline->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $onlineOnlyConsultation->id,
        'attendance_type' => AttendanceType::Duration,
        'telemedicine_mode' => TelemedicineMode::OnlineOnly,
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $drPresencial = TeamMember::create([
        'name' => 'Dr. Presencial Exclusivo',
        'slug' => 'equipe/dr-presencial-exclusivo',
        'role_title' => 'Ortopedista',
        'is_active' => true,
    ]);

    $profPresencial = Professional::create([
        'team_member_id' => $drPresencial->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $presencialConsultation->id,
        'attendance_type' => AttendanceType::Duration,
        'telemedicine_mode' => TelemedicineMode::InPersonOnly,
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // Página institucional /consulta-online deve exibir Psiquiatria Telemedicina mesmo sem flag manual no Consultation
    $pageRes = $this->get('/consulta-online');
    $pageRes->assertOk();
    expect($pageRes->viewData('consultations')->pluck('title')->all())
        ->toContain('Psiquiatria Telemedicina')
        ->not->toContain('Ortopedia Presencial');

    // No funil ONLINE deve aparecer apenas Psiquiatria Telemedicina e Dr. Online Exclusivo
    $onlineItems = $this->getJson('/agendamento/atendimentos?categoria=consultation&modalidade=particular&attendance_modality=online');
    $onlineItems->assertOk();
    $onlineItems->assertJsonFragment(['title' => 'Psiquiatria Telemedicina']);
    $onlineItems->assertJsonMissing(['title' => 'Ortopedia Presencial']);

    $onlineProfs = $this->getJson("/agendamento/profissionais?categoria=consultation&bookable_id={$onlineOnlyConsultation->id}&modalidade=particular&attendance_modality=online");
    $onlineProfs->assertOk();
    $onlineProfs->assertJsonFragment(['id' => $profOnline->id]);

    // No funil PRESENCIAL NÃO deve aparecer Psiquiatria Telemedicina nem Dr. Online Exclusivo
    $presencialItems = $this->getJson('/agendamento/atendimentos?categoria=consultation&modalidade=particular&attendance_modality=in_person');
    $presencialItems->assertOk();
    $presencialItems->assertJsonFragment(['title' => 'Ortopedia Presencial']);
    $presencialItems->assertJsonMissing(['title' => 'Psiquiatria Telemedicina']);

    $presencialProfs = $this->getJson("/agendamento/profissionais?categoria=consultation&bookable_id={$onlineOnlyConsultation->id}&modalidade=particular&attendance_modality=in_person");
    $presencialProfs->assertOk();
    $presencialProfs->assertJsonMissing(['id' => $profOnline->id]);
});
