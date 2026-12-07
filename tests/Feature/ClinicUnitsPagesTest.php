<?php

declare(strict_types=1);

use App\Enums\AttendanceCategory;
use App\Enums\AttendanceMode;
use App\Enums\AttendanceType;
use App\Enums\PublishStatus;
use App\Models\ClinicUnit;
use App\Models\Consultation;
use App\Models\Professional;
use App\Models\Redirect;
use App\Models\SiteSetting;
use App\Models\Slug;
use App\Models\TeamMember;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    SiteSetting::current()->update([
        'units_enabled' => true,
        'online_booking_enabled' => true,
        'whatsapp' => '(91) 98888-7777',
        'phone' => '(91) 3222-1111',
    ]);
});

test('pagina /unidades lista todas as unidades ativas quando o recurso esta ativo', function (): void {
    $branch = ClinicUnit::factory()->create([
        'name' => 'Unidade Nazaré',
        'slug' => 'unidades/unidade-nazare',
        'address_full' => 'Av. Nazaré, 500 - Nazaré, Belém - PA',
        'phone' => '(91) 3344-5566',
        'whatsapp' => '(91) 98111-2233',
        'summary' => 'Unidade central com ampla estrutura de atendimento.',
        'features' => ['Estacionamento Gratuito', 'Acessibilidade PCD', 'Wi-Fi'],
        'order' => 2,
        'is_active' => true,
    ]);

    $response = $this->get(route('unidades'));

    $response->assertSuccessful();
    $response->assertSee('Nossas Unidades');
    $response->assertSee('Unidade Matriz');
    $response->assertSee('Unidade Nazaré');
    $response->assertDontSee('Estacionamento Gratuito');
    $response->assertSee('Conhecer Unidade');
    $response->assertSee(url('unidades/unidade-nazare'));
});

test('pagina /unidades retorna 404 quando units_enabled for falso ou quando nao ha unidades registradas alem da matriz', function (): void {
    // Apenas matriz existe
    $this->get(route('unidades'))->assertNotFound();

    // Cria filial mas desativa units_enabled
    ClinicUnit::factory()->create([
        'name' => 'Unidade Umarizal',
        'slug' => 'unidades/unidade-umarizal',
        'is_active' => true,
    ]);

    SiteSetting::current()->update(['units_enabled' => false]);

    $this->get(route('unidades'))->assertNotFound();
});

test('landing page /unidades/{slug} renderiza informacoes completas da unidade, diferenciais e nao exibe secao de profissionais', function (): void {
    $branch = ClinicUnit::factory()->create([
        'name' => 'Unidade Marco',
        'slug' => 'unidades/unidade-marco',
        'address_full' => 'Travessa Humaitá, 1200 - Marco, Belém - PA',
        'phone' => '(91) 3276-0000',
        'whatsapp' => '(91) 98222-3344',
        'opening_hours' => "Segunda a Sexta: 07h às 19h\nSábado: 07h às 13h",
        'summary' => 'Consultórios modernos e equipe dedicada no bairro do Marco.',
        'description' => '<p>Estrutura completa com equipamentos de última geração e atendimento humanizado.</p>',
        'features' => ['Acessibilidade PCD', 'Salas Climatizadas', 'Coleta Laboratorial'],
        'maps_url' => 'https://maps.google.com/?q=Marco+Belem',
        'order' => 2,
        'is_active' => true,
    ]);

    $doctor = TeamMember::create([
        'name' => 'Dra. Vanessa Cardiologista',
        'slug' => 'equipe/dra-vanessa-cardiologista',
        'role_title' => 'Cardiologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Cardiológica',
        'specialty' => 'Cardiologia',
        'slug' => 'consultas/consulta-cardiologica-marco',
        'status' => PublishStatus::Published,
        'price' => 200.00,
        'show_price' => true,
    ]);

    $professional = Professional::create([
        'team_member_id' => $doctor->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_mode' => AttendanceMode::Both,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $branch->professionals()->attach($professional->id);

    $response = $this->get('/unidades/unidade-marco');

    $response->assertSuccessful();
    $response->assertSee('Unidade Marco');
    $response->assertSee('Travessa Humaitá, 1200');
    $response->assertDontSee('Profissionais Nesta Unidade');
    $response->assertDontSee('Dra. Vanessa Cardiologista');
    $response->assertSee('Salas Climatizadas');
    $response->assertSee('Coleta Laboratorial');
    $response->assertSee('Agendar Nesta Unidade');
    $response->assertSee('Contato Via WhatsApp');
    $response->assertSee('Como Chegar');
    $response->assertSee('Pedir Uber até a Unidade');
    $response->assertSee('m.uber.com/ul');
});

test('variacao de prefixo /unidade/{slug} e resolvida corretamente', function (): void {
    $branch = ClinicUnit::factory()->create([
        'name' => 'Unidade Pedreira',
        'slug' => 'unidades/unidade-pedreira',
        'is_active' => true,
    ]);

    $response = $this->get('/unidade/unidade-pedreira');

    $response->assertSuccessful();
    $response->assertSee('Unidade Pedreira');
});

test('landing page de unidade inativa ou com units_enabled desativado retorna 404', function (): void {
    $inactiveBranch = ClinicUnit::factory()->create([
        'name' => 'Unidade Inativa',
        'slug' => 'unidades/unidade-inativa',
        'is_active' => false,
    ]);

    $this->get('/unidades/unidade-inativa')->assertNotFound();

    $activeBranch = ClinicUnit::factory()->create([
        'name' => 'Unidade Ativa',
        'slug' => 'unidades/unidade-ativa',
        'is_active' => true,
    ]);

    SiteSetting::current()->update(['units_enabled' => false]);

    $this->get('/unidades/unidade-ativa')->assertNotFound();
});

test('mudanca de slug da unidade gera redirecionamento 301 automatico', function (): void {
    $branch = ClinicUnit::factory()->create([
        'name' => 'Unidade Batista Campos',
        'slug' => 'unidades/unidade-batista-campos',
        'is_active' => true,
    ]);

    // Altera o slug
    $branch->update([
        'slug' => 'unidades/unidade-bc-centro',
    ]);

    expect(Redirect::where('from_path', 'unidades/unidade-batista-campos')->where('to_path', 'unidades/unidade-bc-centro')->exists())->toBeTrue();
    expect(Slug::where('path', 'unidades/unidade-bc-centro')->where('is_active', true)->exists())->toBeTrue();

    // Acessar URL antiga deve retornar 301 para a nova
    $response = $this->get('/unidades/unidade-batista-campos');
    $response->assertRedirect('/unidades/unidade-bc-centro');
    $response->assertStatus(301);

    // Acessar a nova URL deve retornar 200
    $this->get('/unidades/unidade-bc-centro')->assertSuccessful();
});

test('sitemap inclui /unidades e landing pages quando ativas e exclui quando desativadas', function (): void {
    $branch = ClinicUnit::factory()->create([
        'name' => 'Unidade Reduto',
        'slug' => 'unidades/unidade-reduto',
        'is_active' => true,
    ]);

    $response = $this->get('/sitemap.xml');
    $response->assertSuccessful();
    $response->assertSee(url('unidades'));
    $response->assertSee(url('unidades/unidade-reduto'));

    SiteSetting::current()->update(['units_enabled' => false]);

    $responseOff = $this->get('/sitemap.xml');
    $responseOff->assertSuccessful();
    $responseOff->assertDontSee(url('unidades'));
    $responseOff->assertDontSee(url('unidades/unidade-reduto'));
});
