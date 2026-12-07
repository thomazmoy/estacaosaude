<?php

declare(strict_types=1);

use App\Enums\AppointmentStatus;
use App\Enums\PublishStatus;
use App\Models\Appointment;
use App\Models\BenefitCardPlan;
use App\Models\Combo;
use App\Models\Consultation;
use App\Models\Exam;
use App\Models\Page;
use App\Models\Professional;
use App\Models\Redirect;
use App\Models\ScheduleRule;
use App\Models\SiteSetting;
use App\Models\Slug;
use App\Models\TeamMember;
use App\Models\User;
use Filament\Panel;
use Illuminate\Support\Facades\DB;

test('usuário admin tem acesso ao painel do filament', function () {
    $admin = User::factory()->admin()->create();

    $panel = mock(Panel::class);
    $panel->shouldReceive('getId')->andReturn('admin');

    expect($admin->canAccessPanel($panel))->toBeTrue();
});

test('usuário paciente ou comum não tem acesso ao painel administrativo', function () {
    $user = User::factory()->withoutRole()->create();

    $panel = mock(Panel::class);
    $panel->shouldReceive('getId')->andReturn('admin');

    expect($user->canAccessPanel($panel))->toBeFalse();
});

test('site setting criptografa a chave secreta do turnstile e provê singleton via current', function () {
    $setting = SiteSetting::current();
    expect($setting)->toBeInstanceOf(SiteSetting::class);

    $setting->update([
        'turnstile_secret_key' => '0x4AAAAAAASecretTestKey123',
    ]);

    $raw = DB::table('site_settings')->where('id', $setting->id)->value('turnstile_secret_key');
    // Não pode estar gravado em texto plano no banco
    expect($raw)->not->toBe('0x4AAAAAAASecretTestKey123');

    // Mas ao recuperar pelo model decriptografa automaticamente
    $refreshed = SiteSetting::find($setting->id);
    expect($refreshed)->not->toBeNull();
    expect($refreshed->turnstile_secret_key)->toBe('0x4AAAAAAASecretTestKey123');
});

test('models com trait HasSlug criam entrada na tabela slugs automaticamente', function () {
    $page = Page::create([
        'title' => 'Página Teste de Slugs',
        'slug' => 'pagina-teste-slugs',
        'status' => PublishStatus::Published,
    ]);

    $slugRecord = Slug::where('path', 'pagina-teste-slugs')->first();
    expect($slugRecord)->not->toBeNull();
    expect($slugRecord->sluggable_type)->toBe(Page::class);
    expect($slugRecord->sluggable_id)->toBe($page->id);
});

test('alterar slug em model com HasSlug cria registro de redirect 301', function () {
    $consultation = Consultation::create([
        'title' => 'Neurologia Adulto',
        'specialty' => 'Neurologia',
        'slug' => 'consultas/neurologia-adulto',
        'status' => PublishStatus::Published,
    ]);

    expect(Slug::where('path', 'consultas/neurologia-adulto')->exists())->toBeTrue();

    // Atualiza o slug
    $consultation->update([
        'slug' => 'consultas/neurologia-clinica',
    ]);

    // Verifica que o novo slug foi atualizado
    expect(Slug::where('path', 'consultas/neurologia-clinica')->exists())->toBeTrue();

    // Verifica que um redirect 301 foi registrado da URL antiga para a nova
    $redirect = Redirect::where('from_path', 'consultas/neurologia-adulto')->first();
    expect($redirect)->not->toBeNull();
    expect($redirect->to_path)->toBe('consultas/neurologia-clinica');
    expect($redirect->status_code)->toBe(301);
});

test('combo associa múltiplos itens de consultas e exames', function () {
    $consultation = Consultation::create([
        'title' => 'Oftalmologia',
        'specialty' => 'Oftalmologia',
        'slug' => 'consultas/oftalmologia',
        'status' => PublishStatus::Published,
    ]);

    $exam = Exam::create([
        'title' => 'Mapeamento de Retina',
        'slug' => 'exames/mapeamento-de-retina',
        'status' => PublishStatus::Published,
    ]);

    $combo = Combo::create([
        'title' => 'Combo Visão Saudável',
        'slug' => 'combos/visao-saudavel',
        'price' => 200.00,
        'status' => PublishStatus::Published,
    ]);

    $combo->items()->createMany([
        ['item_type' => 'consultation', 'item_id' => $consultation->id, 'order' => 1],
        ['item_type' => 'exam', 'item_id' => $exam->id, 'order' => 2],
    ]);

    expect($combo->items()->count())->toBe(2);
});

test('profissional possui regras de agenda e pode ser agendado', function () {
    $member = TeamMember::create([
        'name' => 'Dr. Fernando Torres',
        'slug' => 'equipe/dr-fernando-torres',
        'role_title' => 'Urologista',
        'is_active' => true,
    ]);

    $professional = Professional::create([
        'team_member_id' => $member->id,
        'slot_minutes' => 30,
        'accepts_online' => true,
    ]);

    ScheduleRule::create([
        'professional_id' => $professional->id,
        'weekday' => 1, // Segunda
        'start_time' => '09:00:00',
        'end_time' => '12:00:00',
        'is_active' => true,
    ]);

    expect($professional->scheduleRules()->count())->toBe(1);

    $appointment = Appointment::create([
        'professional_id' => $professional->id,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'starts_at' => now()->addDays(2)->setTime(9, 0, 0),
        'ends_at' => now()->addDays(2)->setTime(9, 30, 0),
        'status' => AppointmentStatus::Confirmed,
        'patient_name' => 'Carlos Silva',
        'patient_phone' => '(11) 99999-8888',
        'patient_email' => 'carlos@example.com',
        'cancel_token_hash' => hash('sha256', 'token-teste-123'),
        'consent_at' => now(),
        'consent_text' => 'Concordo com os termos de privacidade',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    expect($appointment->id)->toBeGreaterThan(0);
    expect($appointment->status)->toBe(AppointmentStatus::Confirmed);
});

test('apenas um plano de benefício pode ser marcado como mais popular', function () {
    $planA = BenefitCardPlan::create([
        'title' => 'Plano Teste A',
        'slug' => 'cartao-de-beneficios/plano-teste-a',
        'monthly_price' => 20.00,
        'is_popular' => true,
    ]);

    $planB = BenefitCardPlan::create([
        'title' => 'Plano Teste B',
        'slug' => 'cartao-de-beneficios/plano-teste-b',
        'monthly_price' => 40.00,
        'is_popular' => true,
    ]);

    expect($planB->fresh()->is_popular)->toBeTrue();
    expect($planA->fresh()->is_popular)->toBeFalse();
});
