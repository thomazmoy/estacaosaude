<?php

declare(strict_types=1);

use App\Enums\AppointmentStatus;
use App\Enums\PublishStatus;
use App\Models\Appointment;
use App\Models\BenefitCardLead;
use App\Models\BenefitCardPlan;
use App\Models\Consultation;
use App\Models\ContactMessage;
use App\Models\Professional;
use App\Models\Redirect;
use App\Models\ScheduleRule;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use Carbon\Carbon;

beforeEach(function (): void {
    SiteSetting::current()->update([
        'clinic_name' => 'Clínica Base de Testes',
        'turnstile_enabled' => false,
    ]);
});

test('as 10 páginas institucionais respondem com status 200', function (): void {
    $routes = [
        '/',
        '/sobre',
        '/consultas',
        '/exames',
        '/combos',
        '/equipe',
        '/blog',
        '/cartao-de-beneficios',
        '/contato',
        '/agendamento-online',
    ];

    foreach ($routes as $route) {
        $response = $this->get($route);
        $response->assertStatus(200);
    }
});

test('envio de lead do cartão de benefícios grava no banco e redireciona', function (): void {
    $plan = BenefitCardPlan::create([
        'title' => 'Plano Especial',
        'slug' => 'cartao-de-beneficios/plano-especial',
        'monthly_price' => 49.90,
        'status' => PublishStatus::Published,
    ]);

    $response = $this->post('/cartao-de-beneficios/lead', [
        'name' => 'Maria Silva',
        'phone' => '(11) 98888-7777',
        'email' => 'maria@teste.com',
        'plan_id' => $plan->id,
        'message' => 'Quero saber se inclui dependentes.',
        'consent' => '1',
    ]);

    $response->assertSessionHas('success');
    expect(BenefitCardLead::where('phone', '(11) 98888-7777')->exists())->toBeTrue();
});

test('envio de mensagem de contato grava no banco de dados', function (): void {
    $response = $this->post('/contato', [
        'name' => 'João Ferreira',
        'email' => 'joao@teste.com',
        'phone' => '(11) 97777-6666',
        'subject' => 'Dúvida sobre exames',
        'message' => 'Qual o tempo médio de entrega dos laudos?',
        'consent' => '1',
    ]);

    $response->assertSessionHas('success');
    expect(ContactMessage::where('email', 'joao@teste.com')->exists())->toBeTrue();
});

test('endpoint de horários disponíveis retorna slots da agenda', function (): void {
    $member = TeamMember::create([
        'name' => 'Dra. Vanessa',
        'slug' => 'equipe/dra-vanessa',
        'role_title' => 'Clínica Geral',
        'is_active' => true,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'slot_minutes' => 30,
        'accepts_online' => true,
    ]);

    // Data futura com dia da semana conhecido (próxima quarta-feira)
    $targetDate = Carbon::now()->next(Carbon::WEDNESDAY)->format('Y-m-d');
    $weekday = Carbon::parse($targetDate)->dayOfWeek;

    ScheduleRule::create([
        'professional_id' => $prof->id,
        'weekday' => $weekday,
        'start_time' => '14:00:00',
        'end_time' => '16:00:00',
        'is_active' => true,
    ]);

    $response = $this->getJson("/agendamento/horarios-disponiveis?professional_id={$prof->id}&date={$targetDate}");

    $response->assertStatus(200);
    $response->assertJsonStructure(['slots']);
    expect($response->json('slots'))->toContain('14:00', '14:30', '15:00', '15:30');
});

test('paciente consegue agendar horário online e depois cancelar via token', function (): void {
    $member = TeamMember::create([
        'name' => 'Dr. Bruno Santos',
        'slug' => 'equipe/dr-bruno-santos',
        'role_title' => 'Cardiologista',
        'is_active' => true,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'slot_minutes' => 30,
        'accepts_online' => true,
    ]);

    $targetDate = Carbon::now()->addDays(5)->format('Y-m-d');

    $response = $this->post('/agendamento/reservar', [
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'date' => $targetDate,
        'time' => '10:00',
        'patient_name' => 'Renata Lima',
        'patient_phone' => '(11) 95555-4444',
        'patient_email' => 'renata@teste.com',
        'consent' => '1',
    ]);

    $response->assertRedirect();
    $appointment = Appointment::where('patient_phone', '(11) 95555-4444')->first();
    expect($appointment)->not->toBeNull();
    expect($appointment->status)->toBe(AppointmentStatus::Pending);

    // Testa cancelamento
    // Busca o plain token enviado na URL de redirecionamento
    $redirectUrl = $response->headers->get('Location') ?? '';
    parse_str(parse_url($redirectUrl, PHP_URL_QUERY) ?? '', $queryParams);
    $plainToken = $queryParams['token'] ?? '';

    $cancelResponse = $this->get("/agendamento/cancelar/{$plainToken}");
    $cancelResponse->assertStatus(200);

    $appointment->refresh();
    expect($appointment->status)->toBe(AppointmentStatus::Cancelled);
});

test('redirecionamento 301 funciona para URLs alteradas no painel', function (): void {
    Redirect::create([
        'from_path' => 'especialidades/coracao',
        'to_path' => 'consultas/cardiologia',
        'status_code' => 301,
    ]);

    $response = $this->get('/especialidades/coracao');

    $response->assertStatus(301);
    $response->assertRedirect('/consultas/cardiologia');
});

test('slug catch-all resolve páginas e procedimentos dinâmicos', function (): void {
    $consultation = Consultation::create([
        'title' => 'Otorrinolaringologia Avançada',
        'specialty' => 'Otorrino',
        'slug' => 'consultas/otorrino-avancada',
        'status' => PublishStatus::Published,
    ]);

    $response = $this->get('/consultas/otorrino-avancada');

    $response->assertStatus(200);
    $response->assertSee('Otorrinolaringologia Avançada');
});

test('sitemap xml é gerado com cabeçalho correto e lista urls ativas', function (): void {
    $response = $this->get('/sitemap.xml');

    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'application/xml');
    $response->assertSee('<urlset', false);
    $response->assertSee('<loc>', false);
});

test('robots txt é gerado bloqueando rotas administrativas', function (): void {
    $response = $this->get('/robots.txt');

    $response->assertStatus(200);
    $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
    $response->assertSee('Disallow: /admin/');
    $response->assertSee('Sitemap:');
});
