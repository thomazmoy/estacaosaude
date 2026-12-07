<?php

declare(strict_types=1);

use App\Enums\AttendanceCategory;
use App\Enums\AttendanceType;
use App\Enums\PublishStatus;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Professional;
use App\Models\TeamMember;
use App\Services\ScheduleService;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

test('retorna apenas 1 card por médico no endpoint de profissionais mesmo com múltiplas disponibilidades cadastradas', function () {
    $doctor = TeamMember::create([
        'name' => 'Dra. Carolina Mendes',
        'slug' => 'equipe/dra-carolina-mendes-teste',
        'role_title' => 'Cardiologista',
        'registration_number' => 'CRM/SP 142.890 - RQE 45.120',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Cardiologista',
        'specialty' => 'Cardiologia',
        'slug' => 'consultas/cardiologia-teste-multi',
        'status' => PublishStatus::Published,
        'price' => 169.00,
    ]);

    // Cadastro 1: Manhã (08:00 às 12:00)
    $prof1 = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(15)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 60,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // Cadastro 2: Tarde (14:00 às 18:00) - sem sobreposição de horário
    $prof2 = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
        'start_time' => '14:00',
        'end_time' => '18:00',
        'slot_minutes' => 60,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $response = $this->getJson("/agendamento/profissionais?categoria=consultation&bookable_id={$consultation->id}");

    $response->assertStatus(200);
    $data = $response->json('professionals');

    // Deve conter exatamente 1 card para a Dra. Carolina Mendes
    expect(count($data))->toBe(1);
    expect($data[0]['name'])->toBe('Dra. Carolina Mendes');
    expect($data[0]['team_member_id'])->toBe($doctor->id);
    expect($data[0]['role_title'])->toBe('Cardiologista');
    expect($data[0]['registration'])->toBe('CRM/SP 142.890 - RQE 45.120');
    // max_date consolidada deve cobrir até o dia 30
    expect($data[0]['max_date'])->toBe(Carbon::now()->addDays(30)->format('Y-m-d'));
});

test('reúne todos os horários livres cadastrados nos diferentes agendamentos do mesmo médico', function () {
    $doctor = TeamMember::create([
        'name' => 'Dra. Carolina Mendes',
        'slug' => 'equipe/dra-carolina-mendes-slots',
        'role_title' => 'Cardiologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Cardiologia Clínica',
        'specialty' => 'Cardiologia',
        'slug' => 'consultas/cardio-clinica-slots',
        'status' => PublishStatus::Published,
    ]);

    $targetDate = Carbon::now()->next(Carbon::TUESDAY)->format('Y-m-d');

    // Cadastro 1: Manhã (08:00 às 11:00) -> 08:00, 09:00, 10:00
    $prof1 = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(15)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '11:00',
        'slot_minutes' => 60,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // Cadastro 2: Tarde (14:00 às 16:00) -> 14:00, 15:00
    $prof2 = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(15)->format('Y-m-d'),
        'start_time' => '14:00',
        'end_time' => '16:00',
        'slot_minutes' => 60,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $service = app(ScheduleService::class);
    $slots = $service->getAvailableSlots($prof1->id, $targetDate, 'consultation', $consultation->id);

    // Deve retornar a união dos dois cadastros ordenados
    expect($slots)->toBe(['08:00', '09:00', '10:00', '14:00', '15:00']);

    // Se consultado via API /agendamento/horarios-disponiveis
    $response = $this->getJson("/agendamento/horarios-disponiveis?professional_id={$prof1->id}&date={$targetDate}&categoria=consultation&bookable_id={$consultation->id}");
    $response->assertStatus(200);
    $response->assertJson(['slots' => ['08:00', '09:00', '10:00', '14:00', '15:00']]);
});

test('reserva horário proveniente do segundo cadastro e associa ao registro correto', function () {
    $doctor = TeamMember::create([
        'name' => 'Dra. Carolina Mendes',
        'slug' => 'equipe/dra-carolina-mendes-reserva',
        'role_title' => 'Cardiologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Geral Cardio',
        'specialty' => 'Cardiologia',
        'slug' => 'consultas/consulta-geral-cardio',
        'status' => PublishStatus::Published,
    ]);

    $targetDate = Carbon::now()->next(Carbon::WEDNESDAY)->format('Y-m-d');

    // Cadastro 1: Manhã
    $prof1 = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(15)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '11:00',
        'slot_minutes' => 60,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // Cadastro 2: Tarde
    $prof2 = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(15)->format('Y-m-d'),
        'start_time' => '14:00',
        'end_time' => '17:00',
        'slot_minutes' => 60,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // Envia reserva passando o id do card ($prof1->id), mas para um horário da tarde (15:00, pertencente a $prof2)
    $response = $this->post('/agendamento/reservar', [
        'modalidade' => 'particular',
        'professional_id' => $prof1->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'date' => $targetDate,
        'time' => '15:00',
        'patient_name' => 'Carlos Souza',
        'patient_phone' => '(11) 98765-4321',
        'patient_email' => 'carlos@exemplo.com',
        'notes' => 'Atendimento vespertino',
        'consent' => '1',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();

    $appointment = Appointment::where('patient_email', 'carlos@exemplo.com')->first();
    expect($appointment)->not->toBeNull();
    expect($appointment->professional_id)->toBe($prof2->id); // Foi associado com precisão ao cadastro da tarde!
    expect($appointment->starts_at->format('H:i'))->toBe('15:00');
});

test('impede cadastrar duas disponibilidades com sobreposição de dias e horários para o mesmo médico', function () {
    $doctor = TeamMember::create([
        'name' => 'Dr. Rogério Castro',
        'slug' => 'equipe/dr-rogerio-castro',
        'role_title' => 'Neurologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Neurologia',
        'specialty' => 'Neurologia',
        'slug' => 'consultas/neurologia-teste',
        'status' => PublishStatus::Published,
    ]);

    // Primeiro cadastro ativo: 20/10 a 30/10, das 08:00 às 14:00
    Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-10-20',
        'end_date' => '2026-10-30',
        'start_time' => '08:00',
        'end_time' => '14:00',
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // Tentativa de segundo cadastro para o mesmo médico em datas e horários sobrepostos (22/10 a 25/10, das 10:00 às 16:00)
    expect(function () use ($doctor, $consultation) {
        Professional::create([
            'team_member_id' => $doctor->id,
            'category' => AttendanceCategory::Consultation,
            'bookable_id' => $consultation->id,
            'attendance_type' => AttendanceType::Duration,
            'start_date' => '2026-10-22',
            'end_date' => '2026-10-25',
            'start_time' => '10:00',
            'end_time' => '16:00',
            'slot_minutes' => 30,
            'accepts_online' => true,
            'is_active' => true,
        ]);
    })->toThrow(ValidationException::class);
});
