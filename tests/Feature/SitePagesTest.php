<?php

declare(strict_types=1);

use App\Enums\AppointmentStatus;
use App\Enums\PublishStatus;
use App\Filament\Resources\BenefitCardPlans\Pages\CreateBenefitCardPlan;
use App\Filament\Resources\Combos\Pages\CreateCombo;
use App\Filament\Resources\Consultations\Pages\CreateConsultation;
use App\Filament\Resources\Dentistries\Pages\CreateDentistry;
use App\Filament\Resources\Exams\Pages\CreateExam;
use App\Filament\Resources\Therapies\Pages\CreateTherapy;
use App\Models\Appointment;
use App\Models\BenefitCardLead;
use App\Models\BenefitCardPlan;
use App\Models\BlogPost;
use App\Models\Combo;
use App\Models\Consultation;
use App\Models\ContactMessage;
use App\Models\Dentistry;
use App\Models\Exam;
use App\Models\LegalPage;
use App\Models\Page;
use App\Models\Professional;
use App\Models\Redirect;
use App\Models\ScheduleRule;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Therapy;
use App\Models\User;
use Carbon\Carbon;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Livewire\Livewire;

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
        'modalidade' => 'particular',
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

test('páginas de terapias e odontologia respondem com 200 e exibem carrosséis na home', function (): void {
    $response = $this->get('/');
    $response->assertStatus(200);
    $response->assertSee('carrossel-terapias');
    $response->assertSee('carrossel-odontologia');

    $respTerapias = $this->get('/terapias');
    $respTerapias->assertStatus(200);
    $respTerapias->assertSee('Terapias Especializadas');

    $respOdonto = $this->get('/odontologia');
    $respOdonto->assertStatus(200);
    $respOdonto->assertSee('Odontologia');
});

test('páginas de detalhes de terapia, odontologia e blog resolvem via slug', function (): void {
    $therapy = Therapy::create([
        'title' => 'Fisioterapia Teste',
        'slug' => 'terapia/fisioterapia-teste',
        'status' => PublishStatus::Published,
        'price' => 80.00,
    ]);
    $resp = $this->get('/terapia/fisioterapia-teste');
    $resp->assertStatus(200);
    $resp->assertSee('Fisioterapia Teste');

    $dentistry = Dentistry::create([
        'title' => 'Limpeza Dental Teste',
        'slug' => 'odontologia/limpeza-dental-teste',
        'status' => PublishStatus::Published,
        'price' => 90.00,
    ]);
    $resp = $this->get('/odontologia/limpeza-dental-teste');
    $resp->assertStatus(200);
    $resp->assertSee('Limpeza Dental Teste');

    $blogPost = BlogPost::create([
        'title' => 'Artigo Exemplo de Saúde',
        'slug' => 'blog/artigo-exemplo-saude',
        'status' => PublishStatus::Published,
        'content' => '<p>Conteúdo de teste do artigo.</p>',
    ]);
    $resp = $this->get('/blog/artigo-exemplo-saude');
    $resp->assertStatus(200);
    $resp->assertSee('Artigo Exemplo de Saúde');
});

test('busca de atendimentos e sugestões instantâneas funcionam corretamente', function (): void {
    Consultation::create([
        'title' => 'Cardiologia Pediátrica',
        'specialty' => 'Cardiologia',
        'slug' => 'consultas/cardiologia-pediatrica',
        'status' => PublishStatus::Published,
        'price' => 180.00,
    ]);

    $suggestionsResp = $this->getJson('/busca/sugestoes?q=Cardio');
    $suggestionsResp->assertStatus(200);
    $suggestionsResp->assertJsonFragment([
        'type' => 'Consulta',
        'title' => 'Cardiologia Pediátrica',
    ]);

    // Quando show_prices_on_site é desativado nas configurações, o preço não deve ser exposto nas sugestões
    $settings = SiteSetting::current();
    $settings->update(['show_prices_on_site' => false]);

    $suggestionsWithoutPrice = $this->getJson('/busca/sugestoes?q=Cardio');
    $suggestionsWithoutPrice->assertStatus(200);
    $item = collect($suggestionsWithoutPrice->json('results'))->firstWhere('title', 'Cardiologia Pediátrica');
    expect($item['price'])->toBeNull();

    $settings->update(['show_prices_on_site' => true]);

    $searchResp = $this->get('/busca?q=Cardio');
    $searchResp->assertStatus(200);
    $searchResp->assertSee('Cardiologia Pediátrica');
    $searchResp->assertSee('Consultas Médicas');
});

test('páginas legais da nova seção de conformidade respondem com 200 e resolvem via slug dinâmico', function (): void {
    $privacy = LegalPage::updateOrCreate(
        ['slug' => 'politica-de-privacidade'],
        [
            'title' => 'Política de Privacidade',
            'content' => '<p>Diretrizes de privacidade e proteção de dados LGPD da clínica.</p>',
            'status' => PublishStatus::Published,
            'published_at' => now(),
        ]
    );

    $terms = LegalPage::updateOrCreate(
        ['slug' => 'termos-de-uso'],
        [
            'title' => 'Termos de Uso',
            'content' => '<p>Termos de uso dos serviços digitais da clínica.</p>',
            'status' => PublishStatus::Published,
            'published_at' => now(),
        ]
    );

    // 1. Respostas 200 nas páginas
    $privacyResp = $this->get('/politica-de-privacidade');
    $privacyResp->assertStatus(200);
    $privacyResp->assertSee('Política de Privacidade');
    $privacyResp->assertSee('Diretrizes de privacidade e proteção de dados LGPD');

    $termsResp = $this->get('/termos-de-uso');
    $termsResp->assertStatus(200);
    $termsResp->assertSee('Termos de Uso');
    $termsResp->assertSee('Termos de uso dos serviços digitais');

    // 2. Banner LGPD e rodapé na home contêm link correto para politica-de-privacidade
    $homeResp = $this->get('/');
    $homeResp->assertStatus(200);
    $homeResp->assertSee(url('politica-de-privacidade'));
    $homeResp->assertSee(url('termos-de-uso'));

    // 3. Criação de nova página legal personalizada e resolução dinâmica
    $customLegal = LegalPage::create([
        'title' => 'Código de Ética e Conduta Médica',
        'slug' => 'codigo-de-etica',
        'content' => '<p>Diretrizes de integridade, conduta e ética médica da instituição.</p>',
        'status' => PublishStatus::Published,
        'published_at' => now(),
    ]);

    $customResp = $this->get('/codigo-de-etica');
    $customResp->assertStatus(200);
    $customResp->assertSee('Código de Ética e Conduta Médica');
    $customResp->assertSee('Diretrizes de integridade, conduta e ética médica');
});

test('páginas legais no rodapé respeitam a ordem definida pela coluna order', function (): void {
    LegalPage::query()->delete();

    LegalPage::create([
        'title' => 'Segunda Página no Footer',
        'slug' => 'segunda-pagina',
        'content' => '<p>Conteúdo</p>',
        'status' => PublishStatus::Published,
        'order' => 2,
    ]);

    LegalPage::create([
        'title' => 'Primeira Página no Footer',
        'slug' => 'primeira-pagina',
        'content' => '<p>Conteúdo</p>',
        'status' => PublishStatus::Published,
        'order' => 1,
    ]);

    $response = $this->get('/');
    $response->assertStatus(200);

    $html = $response->getContent();
    $posPrimeira = strpos($html, 'Primeira Página no Footer');
    $posSegunda = strpos($html, 'Segunda Página no Footer');

    expect($posPrimeira)->not->toBeFalse()
        ->and($posSegunda)->not->toBeFalse()
        ->and($posPrimeira)->toBeLessThan($posSegunda);
});

test('página cartão de benefícios exibe grid direto para até 3 planos e carrossel para mais de 3 planos', function (): void {
    BenefitCardPlan::query()->delete();

    $plan1 = BenefitCardPlan::create([
        'title' => 'Plano Premium VIP',
        'slug' => 'cartao-de-beneficios/plano-premium-vip',
        'summary' => 'Resumo do plano de alta cobertura',
        'monthly_price' => 79.90,
        'annual_price' => 799.00,
        'benefits_list' => [
            'Até 50% de desconto em consultas',
            'Sem limite de utilização',
            'Central de agendamento prioritária',
        ],
        'status' => PublishStatus::Published,
        'order' => 1,
    ]);

    // Com até 3 planos: exibe grid direto sem carrossel e sem texto "Carrossel de Opções"
    $response = $this->get('/cartao-de-beneficios');
    $response->assertStatus(200);
    $response->assertDontSee('Carrossel de Opções');
    $response->assertDontSee('x-ref="track"', false);
    $response->assertSee('QUERO ESTE PLANO');
    $response->assertSee('Conhecer mais detalhes');
    $response->assertSee(url('cartao-de-beneficios/plano-premium-vip'));

    // Criando mais 3 planos (total 4 planos) -> ativa o carrossel sem o texto de opções
    for ($i = 2; $i <= 4; $i++) {
        BenefitCardPlan::create([
            'title' => "Plano Teste {$i}",
            'slug' => "cartao-de-beneficios/plano-teste-{$i}",
            'monthly_price' => 50 + $i,
            'status' => PublishStatus::Published,
            'order' => $i,
        ]);
    }

    $response4 = $this->get('/cartao-de-beneficios');
    $response4->assertStatus(200);
    $response4->assertDontSee('Carrossel de Opções');
    $response4->assertSee('x-ref="track"', false);
});

test('página exclusiva do plano exibe detalhes completos, lista de vantagens e formulário de adesão', function (): void {
    BenefitCardPlan::query()->delete();

    $plan = BenefitCardPlan::create([
        'title' => 'Plano Diamante Saúde',
        'slug' => 'cartao-de-beneficios/plano-diamante-saude',
        'summary' => 'Cobertura completa para exames e consultas avançadas',
        'monthly_price' => 99.90,
        'annual_price' => 999.00,
        'benefits_list' => [
            'Até 50% de desconto em consultas',
            'Até 40% de desconto em exames laboratoriais',
            'Sem limite de utilização',
            'Sem período de carência',
            'Central de agendamento prioritária',
        ],
        'rules_content' => "Regra 1: Ativação em até 24h.\nRegra 2: Sem carência prévia.",
        'status' => PublishStatus::Published,
    ]);

    $response = $this->get('/cartao-de-beneficios/plano-diamante-saude');
    $response->assertStatus(200);

    // Título e resumo
    $response->assertSee('Plano Diamante Saúde');
    $response->assertSee('Cobertura completa para exames e consultas avançadas');

    // Valores
    $response->assertSee('99,90');
    $response->assertSee('999,00');

    // Vantagens inclusas da lista
    $response->assertSee('Vantagens Inclusas no Plano Diamante Saúde');
    $response->assertSee('Até 50% de desconto em consultas');
    $response->assertSee('Até 40% de desconto em exames laboratoriais');
    $response->assertSee('Central de agendamento prioritária');

    // Regulamento
    $response->assertSee('Regulamento e Condições do Plano');
    $response->assertSee('Regra 1: Ativação em até 24h.');

    // Formulário de adesão e CTA
    $response->assertSee('SOLICITAR CONTATO PARA ESTE PLANO');
    $response->assertSee('name="plan_id" value="'.$plan->id.'"', false);
});

test('campo lista de benefícios no formulário de planos do painel administrativo usa TagsInput', function (): void {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $test = Livewire::test(CreateBenefitCardPlan::class);
    $benefitsField = $test->instance()->form->getComponent('benefits_list');

    expect($benefitsField)->toBeInstanceOf(TagsInput::class);
});

test('formulários de consultas, exames, terapias, odontologia e combos possuem switch show_price ativo por padrão', function (): void {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $pages = [
        CreateConsultation::class,
        CreateExam::class,
        CreateTherapy::class,
        CreateDentistry::class,
        CreateCombo::class,
    ];

    foreach ($pages as $pageClass) {
        $test = Livewire::test($pageClass);
        $field = $test->instance()->form->getComponent('show_price');

        expect($field)->toBeInstanceOf(Toggle::class)
            ->and($test->get('data.show_price'))->toBeTrue();
    }
});

test('formulários de consultas, exames, terapias, odontologia e combos possuem o campo benefit_card_price na aba de valores e preços', function (): void {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $pages = [
        CreateConsultation::class,
        CreateExam::class,
        CreateTherapy::class,
        CreateDentistry::class,
        CreateCombo::class,
    ];

    foreach ($pages as $pageClass) {
        $test = Livewire::test($pageClass);
        $field = $test->instance()->form->getComponent('benefit_card_price');

        expect($field)->toBeInstanceOf(TextInput::class)
            ->and($field->getLabel())->toContain('Cartão de Benefícios');
    }
});

test('switch show_price oculta o valor no site institucional somente do atendimento específico desativado', function (): void {
    Consultation::create([
        'title' => 'Consulta Visível',
        'specialty' => 'Clínica Médica',
        'slug' => 'consulta/consulta-visivel',
        'price' => 215.00,
        'show_price' => true,
        'status' => PublishStatus::Published,
    ]);

    Consultation::create([
        'title' => 'Consulta Sem Preço',
        'specialty' => 'Neurologia',
        'slug' => 'consulta/consulta-sem-preco',
        'price' => 389.00,
        'show_price' => false,
        'status' => PublishStatus::Published,
    ]);

    Exam::create([
        'title' => 'Exame Sem Preço',
        'slug' => 'exames/exame-sem-preco',
        'price' => 412.00,
        'show_price' => false,
        'status' => PublishStatus::Published,
    ]);

    Therapy::create([
        'title' => 'Terapia Sem Preço',
        'specialty' => 'Fisioterapia',
        'slug' => 'terapia/terapia-sem-preco',
        'price' => 173.00,
        'show_price' => false,
        'status' => PublishStatus::Published,
    ]);

    Dentistry::create([
        'title' => 'Odonto Sem Preço',
        'specialty' => 'Implante',
        'slug' => 'odontologia/odonto-sem-preco',
        'price' => 645.00,
        'show_price' => false,
        'status' => PublishStatus::Published,
    ]);

    Combo::create([
        'title' => 'Combo Sem Preço',
        'slug' => 'combo/combo-sem-preco',
        'price' => 598.00,
        'show_price' => false,
        'status' => PublishStatus::Published,
    ]);

    // 1. Listagem de consultas exibe o preço da Consulta Visível e oculta o da Consulta Sem Preço
    $listResp = $this->get('/consultas');
    $listResp->assertStatus(200);
    $listResp->assertSee('215,00');
    $listResp->assertDontSee('389,00');

    // 2. Páginas de detalhes individuais respeitam show_price de cada atendimento
    $this->get('/consulta/consulta-visivel')
        ->assertStatus(200)
        ->assertSee('215,00');

    $this->get('/consulta/consulta-sem-preco')
        ->assertStatus(200)
        ->assertDontSee('389,00');

    $this->get('/exames/exame-sem-preco')
        ->assertStatus(200)
        ->assertDontSee('412,00');

    $this->get('/terapia/terapia-sem-preco')
        ->assertStatus(200)
        ->assertDontSee('173,00');

    $this->get('/odontologia/odonto-sem-preco')
        ->assertStatus(200)
        ->assertDontSee('645,00');

    $this->get('/combo/combo-sem-preco')
        ->assertStatus(200)
        ->assertDontSee('598,00');

    // 3. Sugestões de busca instantânea respeitam show_price individualmente
    $suggestionsResp = $this->getJson('/busca/sugestoes?q=Consulta');
    $suggestionsResp->assertStatus(200);
    $results = collect($suggestionsResp->json('results'));

    $visivel = $results->firstWhere('title', 'Consulta Visível');
    $semPreco = $results->firstWhere('title', 'Consulta Sem Preço');

    expect($visivel['price'])->toBe('215.00')
        ->and($semPreco['price'])->toBeNull();
});

test('personaliza nome, logo e foto do Cartão de Benefícios no site institucional', function (): void {
    SiteSetting::current()->update([
        'benefit_card_enabled' => true,
        'benefit_card_name' => 'Clube Mais Saúde VIP',
        'benefit_card_logo_path' => 'settings/benefit-card/logo-cartao.png',
        'benefit_card_image_path' => 'settings/benefit-card/foto-cartao.png',
    ]);

    $this->get('/')
        ->assertStatus(200)
        ->assertSee('Clube Mais Saúde VIP')
        ->assertSee('settings/benefit-card/logo-cartao.png')
        ->assertSee('settings/benefit-card/foto-cartao.png');

    $this->get('/cartao-de-beneficios')
        ->assertStatus(200)
        ->assertSee('Clube Mais Saúde VIP')
        ->assertSee('settings/benefit-card/logo-cartao.png')
        ->assertSee('settings/benefit-card/foto-cartao.png');
});

test('landing page do cartao e planos individuais possuem header com apenas logo, footer minimalista e whatsapp personalizado', function (): void {
    SiteSetting::current()->update([
        'benefit_card_enabled' => true,
        'benefit_card_name' => 'Cartão Saúde Total',
        'whatsapp' => '(11) 98765-4321',
        'clinic_name' => 'Clínica Base Exemplo',
    ]);

    $plano = BenefitCardPlan::create([
        'title' => 'Plano Ouro Especial',
        'slug' => 'cartao-de-beneficios/plano-ouro-especial',
        'monthly_price' => 79.90,
        'annual_price' => 799.00,
        'benefits_list' => ['Desconto em consultas', 'Exames laboratoriais'],
        'summary' => 'O plano ideal para quem busca economia imediata.',
        'rules_content' => 'Regras simples e diretas.',
        'is_active' => true,
    ]);

    // 1. Teste da Landing Page Exclusiva do Plano
    $respPlano = $this->get('/cartao-de-beneficios/plano-ouro-especial');
    $respPlano->assertStatus(200);

    // Mensagem personalizada do WhatsApp na página do plano
    $mensagemEsperadaPlano = urlencode('Olá! Tenho interesse em contratar o plano *Plano Ouro Especial* do Cartão Saúde Total da Clínica Base Exemplo. Como posso ativar meu plano agora?');
    $respPlano->assertSee($mensagemEsperadaPlano, false);

    // Header de landing page: tem a logo e link de suporte, mas não tem o campo de busca institucional nem dropdowns
    $respPlano->assertSee('CONTRATAR VIA WHATSAPP');
    $respPlano->assertDontSee('placeholder="Buscar consulta, exame, terapia, odonto ou combo..."', false);
    $respPlano->assertDontSee('Agendar Horário Online');

    // Footer minimalista: não tem o menu de 4 colunas com "Navegação" e "Serviços & Clube"
    $respPlano->assertSee('Conhecer o site institucional da clínica');
    $respPlano->assertDontSee('Portal do Colaborador');

    // 2. Teste da Landing Page Principal do Cartão
    $respCartao = $this->get('/cartao-de-beneficios');
    $respCartao->assertStatus(200);

    // Na listagem do cartão, o botão do WhatsApp de cada plano tem mensagem personalizada
    $mensagemEsperadaCard = urlencode('Olá! Gostaria de contratar o plano *Plano Ouro Especial* do Cartão Saúde Total da Clínica Base Exemplo. Como posso prosseguir com a adesão?');
    $respCartao->assertSee($mensagemEsperadaCard, false);
    $respCartao->assertSee('CONTRATAR NO WHATSAPP');

    // Header e Footer minimalistas no cartão também
    $respCartao->assertDontSee('placeholder="Buscar consulta, exame, terapia, odonto ou combo..."', false);
    $respCartao->assertSee('Conhecer o site institucional da clínica');
    $respCartao->assertDontSee('Portal do Colaborador');
});

test('botoes de agendamento online abrem em nova aba com target blank e rel noopener', function (): void {
    $response = $this->get('/');
    $response->assertStatus(200);

    // O botão principal do cabeçalho e os CTAs da home devem ter target="_blank"
    expect($response->getContent())->toContain(route('agendamento'))
        ->toContain('target="_blank"')
        ->toContain('rel="noopener noreferrer"');
});

test('configuracao de modalidade de preco em destaque altera exibicao de precos no site', function (): void {
    $settings = SiteSetting::current();

    Consultation::create([
        'title' => 'Cardiologia Especial',
        'specialty' => 'Cardiologia',
        'slug' => 'consulta/cardiologia-especial',
        'price' => 200.00,
        'benefit_card_price' => 120.00,
        'show_price' => true,
        'status' => PublishStatus::Published,
    ]);

    // 1. Modo Padrão: 'particular'
    $settings->update([
        'featured_price_mode' => 'particular',
        'benefit_card_name' => 'Cartão Vida',
    ]);

    $respParticular = $this->get('/consulta/cardiologia-especial');
    $respParticular->assertStatus(200);
    $respParticular->assertSee('200,00');

    // 2. Modo: 'benefit_card'
    $settings->update([
        'featured_price_mode' => 'benefit_card',
    ]);

    $respCard = $this->get('/consulta/cardiologia-especial');
    $respCard->assertStatus(200);
    $respCard->assertSee('120,00');
    $respCard->assertSee('Cartão Vida');

    // 3. Modo: 'both'
    $settings->update([
        'featured_price_mode' => 'both',
    ]);

    $respBoth = $this->get('/consulta/cardiologia-especial');
    $respBoth->assertStatus(200);
    $respBoth->assertSee('200,00');
    $respBoth->assertSee('120,00');
    $respBoth->assertSee('Cartão Vida');
});

test('valor de convenio aparece como opcao nos cards e na pagina do atendimento quando convenios estao habilitados', function (): void {
    $settings = SiteSetting::current();
    $settings->update(['featured_price_mode' => 'particular', 'convenios_enabled' => true]);

    Consultation::create([
        'title' => 'Ortopedia Convenio',
        'specialty' => 'Ortopedia',
        'slug' => 'consulta/ortopedia-convenio',
        'price' => 300.00,
        'convenio_price' => 45.00,
        'show_price' => true,
        'status' => PublishStatus::Published,
    ]);

    $this->get('/consulta/ortopedia-convenio')
        ->assertOk()
        ->assertSee('Convênio')
        ->assertSee('45,00')
        ->assertSee('300,00');

    $this->get('/consultas')
        ->assertOk()
        ->assertSee('45,00');

    $settings->update(['convenios_enabled' => false]);

    $this->get('/consulta/ortopedia-convenio')
        ->assertOk()
        ->assertDontSee('45,00')
        ->assertSee('300,00');
});

test('modalidade particular mostra valor original e promocional, ou apenas o original quando nao ha promocional', function (): void {
    SiteSetting::current()->update(['featured_price_mode' => 'particular']);

    Consultation::create([
        'title' => 'Dermato Promo',
        'specialty' => 'Dermatologia',
        'slug' => 'consulta/dermato-promo',
        'original_price' => 160.00,
        'price' => 139.00,
        'show_price' => true,
        'status' => PublishStatus::Published,
    ]);

    Consultation::create([
        'title' => 'Dermato Original',
        'specialty' => 'Dermatologia',
        'slug' => 'consulta/dermato-original',
        'original_price' => 180.00,
        'price' => null,
        'show_price' => true,
        'status' => PublishStatus::Published,
    ]);

    $this->get('/consulta/dermato-promo')
        ->assertOk()
        ->assertSee('160,00')
        ->assertSee('139,00');

    $this->get('/consulta/dermato-original')
        ->assertOk()
        ->assertSee('180,00')
        ->assertDontSee('Consulte valores e disponibilidade');

    $this->get('/consultas')
        ->assertOk()
        ->assertSee('180,00')
        ->assertSee('139,00');
});

test('paginacao do site institucional usa o layout em portugues', function (): void {
    foreach (range(1, 13) as $number) {
        Consultation::create([
            'title' => 'Consulta Paginada '.$number,
            'specialty' => 'Clinica',
            'slug' => 'consulta/consulta-paginada-'.$number,
            'price' => 100.00,
            'show_price' => true,
            'order' => $number,
            'status' => PublishStatus::Published,
        ]);
    }

    $this->get('/consultas')
        ->assertOk()
        ->assertSee('Mostrando')
        ->assertSee('resultados')
        ->assertSee('Próxima')
        ->assertSee('Anterior')
        ->assertDontSee('Showing');
});

test('todos os depoimentos publicados sao exibidos na home com foto e iniciais', function (): void {
    Testimonial::query()->delete();

    $withPhoto = Testimonial::create([
        'author_name' => 'Ana Clara com Foto',
        'author_subtitle' => 'Belém, PA',
        'author_photo' => 'testimonials/foto-teste.jpg',
        'content' => 'Atendimento excelente e humanizado.',
        'rating' => 5,
        'order' => 1,
        'status' => PublishStatus::Published,
    ]);

    $withoutPhoto = Testimonial::create([
        'author_name' => 'Bruno Sem Foto',
        'author_subtitle' => 'Ananindeua, PA',
        'author_photo' => null,
        'content' => 'Muito satisfeito com os exames.',
        'rating' => 5,
        'order' => 2,
        'status' => PublishStatus::Published,
    ]);

    $third = Testimonial::create([
        'author_name' => 'Carlos Terceiro',
        'author_subtitle' => 'Paciente',
        'author_photo' => null,
        'content' => 'Excelente clínica.',
        'rating' => 5,
        'order' => 3,
        'status' => PublishStatus::Published,
    ]);

    $fourth = Testimonial::create([
        'author_name' => 'Daniela Quarta',
        'author_subtitle' => 'Paciente',
        'author_photo' => null,
        'content' => 'Recomendo a todos.',
        'rating' => 5,
        'order' => 4,
        'status' => PublishStatus::Published,
    ]);

    $draft = Testimonial::create([
        'author_name' => 'Eduardo Rascunho',
        'author_subtitle' => 'Oculto',
        'author_photo' => null,
        'content' => 'Não deve aparecer.',
        'rating' => 5,
        'order' => 5,
        'status' => PublishStatus::Draft,
    ]);

    $response = $this->get('/');
    $response->assertOk();
    $response->assertSee('carrossel-depoimentos');

    // Todos os 4 publicados devem ser exibidos
    $response->assertSee('Ana Clara com Foto');
    $response->assertSee('testimonials/foto-teste.jpg');
    $response->assertSee('Bruno Sem Foto');
    $response->assertSee('Carlos Terceiro');
    $response->assertSee('Daniela Quarta');

    // Rascunho não deve aparecer
    $response->assertDontSee('Eduardo Rascunho');
});

test('pagina sobre exibe apresentacao completa, diferenciais e galeria de fotos da clinica', function (): void {
    $page = Page::updateOrCreate(
        ['slug' => 'sobre'],
        [
            'title' => 'Sobre Nós',
            'content' => 'História completa da Clínica Estação Saúde para teste.',
            'image_path' => 'pages/fachada-clinica.jpg',
            'gallery' => [
                'pages/gallery/consultorio-1.jpg',
                'pages/gallery/recepcao.jpg',
            ],
            'status' => PublishStatus::Published,
        ]
    );

    $response = $this->get('/sobre');
    $response->assertOk();
    $response->assertSee('História completa da Clínica Estação Saúde para teste.');
    $response->assertSee('pages/fachada-clinica.jpg');
    $response->assertSee('pages/gallery/consultorio-1.jpg');
    $response->assertSee('pages/gallery/recepcao.jpg');
    $response->assertSee('Missão, Visão e Valores');
    $response->assertSee('Conheça as Instalações da Clínica');
    $response->assertSee('Diferenciais Que Fazem a Diferença');
});

test('formulario de edicao de paginas no filament esta configurado com abas', function (): void {
    $superadmin = User::factory()->superadmin()->create();
    $page = Page::firstOrCreate(
        ['slug' => 'sobre'],
        ['title' => 'Sobre Nós', 'status' => PublishStatus::Published]
    );

    $this->actingAs($superadmin);

    $response = $this->get('/admin/pages/'.$page->getKey().'/edit');
    $response->assertSuccessful();
    $response->assertSee('Conteúdo & Identificação');
    $response->assertSee('Imagens da Clínica & Galeria');
    $response->assertSee('SEO & Publicação');
});
