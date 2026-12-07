<?php

declare(strict_types=1);

use App\Enums\AppointmentStatus;
use App\Enums\AttendanceCategory;
use App\Enums\AttendanceModality;
use App\Enums\AttendanceType;
use App\Enums\PublishStatus;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Professional;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;

test('pagina de pre-agendamento exibida apos reserva possui o titulo atualizado', function (): void {
    $settings = SiteSetting::current();
    $settings->update(['online_booking_enabled' => true]);

    $consultation = Consultation::create([
        'title' => 'Clínica Médica',
        'specialty' => 'Clínica Médica',
        'slug' => 'consulta/clinica-medica-conf',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => now()->addDays(3),
        'ends_at' => now()->addDays(3)->addMinutes(30),
        'status' => AppointmentStatus::Pending,
        'modality' => AttendanceModality::InPerson,
        'patient_name' => 'Marcos Silva',
        'patient_phone' => '(11) 99999-0000',
        'patient_email' => 'marcos@example.com',
        'cancel_token_hash' => hash('sha256', 'token-abc'),
        'consent_at' => now(),
        'consent_text' => 'Consentido',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    $res = $this->get(route('agendamento.confirmado', ['code' => $appointment->verification_code]));
    $res->assertOk();
    $res->assertSee('Pré-Agendamento Recebido com Sucesso');
    $res->assertDontSee('Solicitação Recebida com Sucesso!');
});

test('cliente consegue confirmar agendamento dentro do prazo de 24h com turnstile valido', function (): void {
    $settings = SiteSetting::current();
    $settings->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => 'site-key-test',
        'turnstile_secret_key' => 'secret-key-test',
    ]);

    $consultation = Consultation::create([
        'title' => 'Cardiologia',
        'specialty' => 'Cardiologia',
        'slug' => 'consulta/cardiologia-confirmacao',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => now()->addHours(48),
        'ends_at' => now()->addHours(48)->addMinutes(30),
        'status' => AppointmentStatus::Pending,
        'modality' => AttendanceModality::Online,
        'patient_name' => 'Carla Souza',
        'patient_phone' => '(11) 98888-7777',
        'patient_email' => 'carla@example.com',
        'cancel_token_hash' => hash('sha256', 'token-cancel-1'),
        'consent_at' => now(),
        'consent_text' => 'Consentido',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    $page = $this->get(route('agendamento.confirmar', ['token' => $appointment->confirmation_token]));
    $page->assertOk();
    $page->assertSee('Carla Souza');
    $page->assertSee('até 24h antes do atendimento');
    $page->assertSee('cf-turnstile');
    $page->assertSee('site-key-test');

    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::sequence()
            ->push(['success' => false], 200)
            ->push(['success' => true], 200),
    ]);

    // Falha se Turnstile não for validado
    $failTurnstile = $this->post(route('agendamento.confirmar.submit', ['token' => $appointment->confirmation_token]), [
        'cf-turnstile-response' => 'invalid-token',
    ]);
    $failTurnstile->assertSessionHasErrors('turnstile');
    expect($appointment->fresh()->status)->toBe(AppointmentStatus::Pending);

    // Falha se honeypot preenchido
    $failHoneypot = $this->post(route('agendamento.confirmar.submit', ['token' => $appointment->confirmation_token]), [
        'website' => 'http://spam.example.com',
        'cf-turnstile-response' => 'valid-token',
    ]);
    $failHoneypot->assertSessionHasErrors('security');
    expect($appointment->fresh()->status)->toBe(AppointmentStatus::Pending);

    // Sucesso com Turnstile válido
    $ok = $this->post(route('agendamento.confirmar.submit', ['token' => $appointment->confirmation_token]), [
        'cf-turnstile-response' => 'valid-token',
    ]);
    $ok->assertRedirect(route('agendamento.confirmar', ['token' => $appointment->confirmation_token]));
    $ok->assertSessionHas('confirmed_success');

    $fresh = $appointment->fresh();
    expect($fresh->status)->toBe(AppointmentStatus::Confirmed);
    expect($fresh->confirmed_at)->not->toBeNull();
    expect($fresh->confirmation_ip_hash)->not->toBeNull();

    $confirmedPage = $this->get(route('agendamento.confirmar', ['token' => $appointment->confirmation_token]));
    $confirmedPage->assertOk();
    $confirmedPage->assertSee('Presença Confirmada!');
    $confirmedPage->assertSee('Salvar em PDF');
});

test('bloqueia confirmacao quando faltam menos de 24 horas para o atendimento', function (): void {
    $settings = SiteSetting::current();
    $settings->update(['turnstile_enabled' => false]);

    $consultation = Consultation::create([
        'title' => 'Dermatologia',
        'specialty' => 'Dermatologia',
        'slug' => 'consulta/dermatologia-expirada',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'starts_at' => now()->addHours(12),
        'ends_at' => now()->addHours(12)->addMinutes(30),
        'status' => AppointmentStatus::Pending,
        'modality' => AttendanceModality::InPerson,
        'patient_name' => 'Lucas Mendes',
        'patient_phone' => '(11) 97777-6666',
        'patient_email' => 'lucas@example.com',
        'cancel_token_hash' => hash('sha256', 'token-cancel-2'),
        'consent_at' => now(),
        'consent_text' => 'Consentido',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    $page = $this->get(route('agendamento.confirmar', ['token' => $appointment->confirmation_token]));
    $page->assertOk();
    $page->assertSee('Prazo de Confirmação Expirado');
    $page->assertDontSee('Confirmar Meu Agendamento');

    $post = $this->post(route('agendamento.confirmar.submit', ['token' => $appointment->confirmation_token]));
    $post->assertSessionHasErrors('deadline');
    expect($appointment->fresh()->status)->toBe(AppointmentStatus::Pending);
});
