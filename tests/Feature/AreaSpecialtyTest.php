<?php

declare(strict_types=1);

use App\Enums\PublishStatus;
use App\Filament\Resources\Appointments\Pages\CreateAppointment;
use App\Filament\Resources\Combos\Pages\CreateCombo;
use App\Filament\Resources\Consultations\Pages\CreateConsultation;
use App\Filament\Resources\Dentistries\Pages\CreateDentistry;
use App\Filament\Resources\Exams\Pages\CreateExam;
use App\Filament\Resources\MedicalSpecialties\MedicalSpecialtyResource;
use App\Filament\Resources\Professionals\Pages\CreateProfessional;
use App\Filament\Resources\TeamMembers\Pages\CreateTeamMember;
use App\Filament\Resources\Therapies\Pages\CreateTherapy;
use App\Models\Combo;
use App\Models\Consultation;
use App\Models\Dentistry;
use App\Models\Exam;
use App\Models\MedicalSpecialty;
use App\Models\Professional;
use App\Models\SiteSetting;
use App\Models\Therapy;
use App\Models\User;
use Filament\Forms\Components\Select;
use Livewire\Livewire;

beforeEach(function (): void {
    SiteSetting::current()->update([
        'clinic_name' => 'Clínica Base de Testes',
        'turnstile_enabled' => false,
        'online_booking_enabled' => true,
    ]);
});

test('salvar exame com especialidade cadastra automaticamente em medical_specialties', function (): void {
    $exam = Exam::create([
        'title' => 'Ecocardiograma Tridimensional',
        'specialty' => 'Cardiologia Diagnóstica',
        'slug' => 'exames/ecocardiograma-tridimensional',
        'status' => PublishStatus::Published,
    ]);

    expect($exam->specialty)->toBe('Cardiologia Diagnóstica');

    $specialty = MedicalSpecialty::where('name', 'Cardiologia Diagnóstica')->first();
    expect($specialty)->not->toBeNull()
        ->and($specialty->slug)->toBe('cardiologia-diagnostica');
});

test('salvar combo com especialidade cadastra automaticamente em medical_specialties', function (): void {
    $combo = Combo::create([
        'title' => 'Check-up Homem 40+',
        'specialty' => 'Saúde Masculina',
        'slug' => 'combos/check-up-homem-40-plus',
        'status' => PublishStatus::Published,
    ]);

    expect($combo->specialty)->toBe('Saúde Masculina');

    $specialty = MedicalSpecialty::where('name', 'Saúde Masculina')->first();
    expect($specialty)->not->toBeNull()
        ->and($specialty->slug)->toBe('saude-masculina');
});

test('salvar terapia e odontologia sincroniza especialidade em medical_specialties', function (): void {
    $therapy = Therapy::create([
        'title' => 'Fisioterapia Respiratória',
        'specialty' => 'Pneumologia & Reabilitação',
        'slug' => 'terapia/fisioterapia-respiratoria',
        'status' => PublishStatus::Published,
    ]);

    $dentistry = Dentistry::create([
        'title' => 'Tratamento Endodôntico',
        'specialty' => 'Endodontia Avançada',
        'slug' => 'odontologia/tratamento-endodontico',
        'status' => PublishStatus::Published,
    ]);

    expect(MedicalSpecialty::where('name', 'Pneumologia & Reabilitação')->exists())->toBeTrue()
        ->and(MedicalSpecialty::where('name', 'Endodontia Avançada')->exists())->toBeTrue();
});

test('professional getActiveBookablesForCategory formata título com área/especialidade para todos os 5 tipos', function (): void {
    $consultation = Consultation::create([
        'title' => 'Clínica Geral',
        'specialty' => 'Medicina Interna',
        'slug' => 'consulta/clinica-geral',
        'status' => PublishStatus::Published,
    ]);

    $exam = Exam::create([
        'title' => 'Ultrassonografia Abdominal',
        'specialty' => 'Diagnóstico por Imagem',
        'slug' => 'exames/ultrassonografia-abdominal',
        'status' => PublishStatus::Published,
    ]);

    $combo = Combo::create([
        'title' => 'Check-up Mulher',
        'specialty' => 'Ginecologia Preventiva',
        'slug' => 'combos/check-up-mulher',
        'status' => PublishStatus::Published,
    ]);

    $therapy = Therapy::create([
        'title' => 'Sessão de Psicoterapia',
        'specialty' => 'Psicologia Clínica',
        'slug' => 'terapia/sessao-psicoterapia',
        'status' => PublishStatus::Published,
    ]);

    $dentistry = Dentistry::create([
        'title' => 'Clareamento a Laser',
        'specialty' => 'Estética Dental',
        'slug' => 'odontologia/clareamento-laser',
        'status' => PublishStatus::Published,
    ]);

    $consultations = Professional::getActiveBookablesForCategory('consultation');
    $exams = Professional::getActiveBookablesForCategory('exam');
    $combos = Professional::getActiveBookablesForCategory('combo');
    $therapies = Professional::getActiveBookablesForCategory('therapy');
    $dentistries = Professional::getActiveBookablesForCategory('dentistry');

    expect($consultations[$consultation->id])->toBe('Clínica Geral')
        ->and($exams[$exam->id])->toBe('Ultrassonografia Abdominal (Diagnóstico por Imagem)')
        ->and($combos[$combo->id])->toBe('Check-up Mulher (Ginecologia Preventiva)')
        ->and($therapies[$therapy->id])->toBe('Sessão de Psicoterapia (Psicologia Clínica)')
        ->and($dentistries[$dentistry->id])->toBe('Clareamento a Laser (Estética Dental)');
});

test('endpoint de agendamento retorna apenas o atendimento para consultas e especialidade para os demais', function (): void {
    $consultation = Consultation::create([
        'title' => 'Pediatra',
        'specialty' => 'Pediatria',
        'slug' => 'consulta/pediatra',
        'status' => PublishStatus::Published,
        'price' => 159.00,
    ]);

    $exam = Exam::create([
        'title' => 'Hemograma Completo',
        'specialty' => 'Hematologia Laboratorial',
        'slug' => 'exames/hemograma-completo',
        'status' => PublishStatus::Published,
        'price' => 45.00,
    ]);

    $combo = Combo::create([
        'title' => 'Combo Cardioprotect',
        'specialty' => 'Cardiologia',
        'slug' => 'combos/cardioprotect',
        'status' => PublishStatus::Published,
        'price' => 250.00,
    ]);

    $responseConsultation = $this->getJson(route('agendamento.atendimentos', ['categoria' => 'consultation']));
    $responseConsultation->assertOk()
        ->assertJsonFragment([
            'id' => $consultation->id,
            'title' => 'Pediatra',
            'specialty' => null,
        ]);

    $responseExam = $this->getJson(route('agendamento.atendimentos', ['categoria' => 'exam']));
    $responseExam->assertOk()
        ->assertJsonFragment([
            'id' => $exam->id,
            'title' => 'Hemograma Completo (Hematologia Laboratorial)',
            'specialty' => 'Hematologia Laboratorial',
        ]);

    $responseCombo = $this->getJson(route('agendamento.atendimentos', ['categoria' => 'combo']));
    $responseCombo->assertOk()
        ->assertJsonFragment([
            'id' => $combo->id,
            'title' => 'Combo Cardioprotect (Cardiologia)',
            'specialty' => 'Cardiologia',
        ]);
});

test('busca publica e sugestoes localizam exames e combos por especialidade', function (): void {
    Exam::create([
        'title' => 'Raio-X de Tórax',
        'specialty' => 'Radiologia Digital',
        'slug' => 'exames/raio-x-torax',
        'status' => PublishStatus::Published,
    ]);

    Combo::create([
        'title' => 'Pacote Pré-Natal',
        'specialty' => 'Obstetrícia Cuidadosa',
        'slug' => 'combos/pre-natal',
        'status' => PublishStatus::Published,
    ]);

    // Busca na página de exames
    $this->get(route('exames', ['q' => 'Radiologia']))
        ->assertOk()
        ->assertSee('Raio-X de Tórax')
        ->assertSee('Radiologia Digital');

    // Busca na página de combos
    $this->get(route('combos', ['q' => 'Obstetrícia']))
        ->assertOk()
        ->assertSee('Pacote Pré-Natal')
        ->assertSee('Obstetrícia Cuidadosa');

    // Busca global
    $this->get(route('busca', ['q' => 'Radiologia']))
        ->assertOk()
        ->assertSee('Raio-X de Tórax')
        ->assertSee('Radiologia Digital');

    // Sugestões instantâneas JSON
    $this->getJson(route('busca.sugestoes', ['q' => 'Obstetrícia']))
        ->assertOk()
        ->assertJsonFragment([
            'title' => 'Pacote Pré-Natal',
            'subtitle' => 'Obstetrícia Cuidadosa',
        ]);
});

test('medical specialty resource possui labels atualizados para Área / Especialidade', function (): void {
    expect(MedicalSpecialtyResource::getNavigationLabel())->toBe('Áreas / Especialidades')
        ->and(MedicalSpecialtyResource::getModelLabel())->toBe('Área / Especialidade')
        ->and(MedicalSpecialtyResource::getPluralModelLabel())->toBe('Áreas / Especialidades');
});

test('formularios de consultas, exames, combos, terapias e odontologia possuem o campo specialty', function (): void {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $pages = [
        CreateConsultation::class,
        CreateExam::class,
        CreateCombo::class,
        CreateTherapy::class,
        CreateDentistry::class,
    ];

    foreach ($pages as $pageClass) {
        $test = Livewire::test($pageClass);
        $field = $test->instance()->form->getComponent('specialty');

        expect($field)->toBeInstanceOf(Select::class)
            ->and($field->getLabel())->toBe('Área / Especialidade');
    }
});

test('campo bookable_id em agendamentos e profissionais e role_title em equipe medica usam label Especialidade', function (): void {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $appointmentTest = Livewire::test(CreateAppointment::class);
    $appointmentField = $appointmentTest->instance()->form->getComponent('bookable_id');
    expect($appointmentField->getLabel())->toBe('Especialidade');

    $professionalTest = Livewire::test(CreateProfessional::class);
    $professionalField = $professionalTest->instance()->form->getComponent('bookable_id');
    expect($professionalField->getLabel())->toBe('Especialidade');

    $teamMemberTest = Livewire::test(CreateTeamMember::class);
    $teamMemberField = $teamMemberTest->instance()->form->getComponent('role_title');
    expect($teamMemberField->getLabel())->toBe('Especialidade');
});

test('paginas exclusivas dos atendimentos exibem botao com texto Contato Via WhatsApp', function (): void {
    SiteSetting::current()->update([
        'whatsapp' => '(11) 99999-8888',
        'online_booking_enabled' => true,
    ]);

    Consultation::create([
        'title' => 'Cardiologista Teste',
        'specialty' => 'Cardiologia',
        'slug' => 'consulta/cardiologista-teste',
        'status' => PublishStatus::Published,
    ]);

    Exam::create([
        'title' => 'Eletrocardiograma Teste',
        'slug' => 'exames/eletrocardiograma-teste',
        'status' => PublishStatus::Published,
    ]);

    Combo::create([
        'title' => 'Check-up Basico Teste',
        'slug' => 'combos/check-up-basico-teste',
        'status' => PublishStatus::Published,
    ]);

    Therapy::create([
        'title' => 'Fisioterapia Esportiva Teste',
        'slug' => 'terapia/fisioterapia-esportiva-teste',
        'status' => PublishStatus::Published,
    ]);

    Dentistry::create([
        'title' => 'Profilaxia Dental Teste',
        'slug' => 'odontologia/profilaxia-dental-teste',
        'status' => PublishStatus::Published,
    ]);

    $this->get('/consulta/cardiologista-teste')->assertOk()->assertSee('Contato Via WhatsApp');
    $this->get('/exames/eletrocardiograma-teste')->assertOk()->assertSee('Contato Via WhatsApp');
    $this->get('/combos/check-up-basico-teste')->assertOk()->assertSee('Contato Via WhatsApp');
    $this->get('/terapia/fisioterapia-esportiva-teste')->assertOk()->assertSee('Contato Via WhatsApp');
    $this->get('/odontologia/profilaxia-dental-teste')->assertOk()->assertSee('Contato Via WhatsApp');
});

test('paginas de detalhe exibem nome do cartao configurado e texto Tire Suas Duvidas', function (): void {
    SiteSetting::current()->update([
        'whatsapp' => '(11) 99999-8888',
        'phone' => '(11) 3333-4444',
        'benefit_card_enabled' => true,
        'benefit_card_name' => 'Cartão Estação Saúde +',
    ]);

    Consultation::create([
        'title' => 'Nutrologia Avançada',
        'specialty' => 'Nutrologia',
        'slug' => 'consulta/nutrologia-avancada',
        'status' => PublishStatus::Published,
    ]);

    Exam::create([
        'title' => 'Ultrassonografia Pélvica',
        'slug' => 'exames/ultrassonografia-pelvica',
        'status' => PublishStatus::Published,
    ]);

    Combo::create([
        'title' => 'Check-up Mulher Completo',
        'slug' => 'combos/check-up-mulher-completo',
        'status' => PublishStatus::Published,
    ]);

    Therapy::create([
        'title' => 'Fonoaudiologia Integrada',
        'slug' => 'terapia/fonoaudiologia-integrada',
        'status' => PublishStatus::Published,
    ]);

    Dentistry::create([
        'title' => 'Clareamento Dental a Laser',
        'slug' => 'odontologia/clareamento-dental-a-laser',
        'status' => PublishStatus::Published,
    ]);

    $routes = [
        '/consulta/nutrologia-avancada',
        '/exames/ultrassonografia-pelvica',
        '/combos/check-up-mulher-completo',
        '/terapia/fonoaudiologia-integrada',
        '/odontologia/clareamento-dental-a-laser',
    ];

    foreach ($routes as $route) {
        $res = $this->get($route);
        $res->assertOk();
        $res->assertSee('Tire Suas Dúvidas');
        $res->assertSee('Descontos no Cartão Estação Saúde +');
        $res->assertDontSee('Cartão Clube');
    }
});
