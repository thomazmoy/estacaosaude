<?php

declare(strict_types=1);

use App\Enums\PublishStatus;
use App\Filament\Pages\ManageSiteSettings;
use App\Models\Consultation;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\User;
use Livewire\Livewire;

test('quando o agendamento online esta ativado a pagina responde com 200 e links de agendamento online estao visiveis', function (): void {
    $settings = SiteSetting::current();
    $settings->update([
        'online_booking_enabled' => true,
        'whatsapp' => '(91) 98888-7777',
    ]);

    $response = $this->get('/agendamento-online');
    $response->assertStatus(200);

    $home = $this->get('/');
    $home->assertStatus(200);
    $home->assertSee(route('agendamento'));
    $home->assertSee('Agendar Online');

    $sitemap = $this->get('/sitemap.xml');
    $sitemap->assertStatus(200);
    $sitemap->assertSee('/agendamento-online');
});

test('quando o agendamento online esta desativado a pagina retorna 404 e as rotas de reserva sao bloqueadas', function (): void {
    $settings = SiteSetting::current();
    $settings->update([
        'online_booking_enabled' => false,
        'whatsapp' => '(91) 98888-7777',
    ]);

    $this->get('/agendamento-online')->assertStatus(404);
    $this->get('/agendamento/convenios')->assertStatus(404);
    $this->get('/agendamento/atendimentos')->assertStatus(404);
    $this->get('/agendamento/profissionais')->assertStatus(404);
    $this->get('/agendamento/horarios-disponiveis')->assertStatus(404);
    $this->post('/agendamento/reservar', [])->assertStatus(404);

    // Slug catch-all para agendamento-online
    Page::firstOrCreate(
        ['slug' => 'agendamento-online'],
        ['title' => 'Agendamento Online', 'is_published' => true]
    );
    $this->get('/agendamento-online')->assertStatus(404);

    // Sitemap não deve listar a rota
    $sitemap = $this->get('/sitemap.xml');
    $sitemap->assertStatus(200);
    $sitemap->assertDontSee('/agendamento-online');
});

test('quando o agendamento online esta desativado os botoes do site institucional sao substituidos por links de whatsapp', function (): void {
    $settings = SiteSetting::current();
    $settings->update([
        'online_booking_enabled' => false,
        'whatsapp' => '(91) 98888-7777',
    ]);

    $home = $this->get('/');
    $home->assertStatus(200);
    $home->assertDontSee(route('agendamento'));
    $home->assertDontSee('Agendamento Online 24h');
    $home->assertSee('Agendar no WhatsApp');
    $home->assertSee('Agendamento via WhatsApp');
    $home->assertSee('https://wa.me/5591988887777');

    // Testar página de detalhe de consulta
    $consultation = Consultation::create([
        'title' => 'Cardiologia Clínica',
        'specialty' => 'Cardiologia',
        'slug' => 'consulta/cardiologia-clinica-switch-test',
        'status' => PublishStatus::Published,
    ]);

    $detail = $this->get('/consulta/cardiologia-clinica-switch-test');
    $detail->assertStatus(200);
    $detail->assertDontSee('Agendar Consulta Online');
    $detail->assertDontSee('Agendar Agora Online');
    $detail->assertSee('Agendar Consulta pelo WhatsApp');
    $detail->assertSee('Agendar pelo WhatsApp');
    $detail->assertSee('https://wa.me/5591988887777');
    $detail->assertSee('12.04 2c-5.46', false);

    // Contato e Sobre também exibem o ícone
    $contact = $this->get('/contato');
    $contact->assertStatus(200);
    $contact->assertSee('12.04 2c-5.46', false);

    $about = $this->get('/sobre');
    $about->assertStatus(200);
    $about->assertSee('12.04 2c-5.46', false);
});

test('o switch de agendamento online esta disponivel nas configuracoes da clinica no painel administrativo', function (): void {
    $admin = User::factory()->superadmin()->create();
    $this->actingAs($admin);

    $settings = SiteSetting::current();
    $settings->update([
        'clinic_name' => 'Clínica Base',
        'benefit_card_name' => 'Cartão Saúde',
        'address_full' => 'Av. Principal, 100',
        'online_booking_enabled' => true,
    ]);

    $test = Livewire::test(ManageSiteSettings::class);
    $test->assertFormFieldExists('online_booking_enabled');

    $test->set('data.online_booking_enabled', false)
        ->call('save')
        ->assertHasNoFormErrors();

    expect($settings->fresh()->online_booking_enabled)->toBeFalse();
});
