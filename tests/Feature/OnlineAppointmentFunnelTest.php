<?php

declare(strict_types=1);

use App\Enums\AppointmentStatus;
use App\Enums\AttendanceCategory;
use App\Enums\AttendanceType;
use App\Enums\PublishStatus;
use App\Models\Appointment;
use App\Models\ClinicUnit;
use App\Models\Consultation;
use App\Models\LegalPage;
use App\Models\Professional;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use Carbon\Carbon;

test('página de agendamento online carrega com sucesso', function () {
    $response = $this->get('/agendamento-online');

    $response->assertStatus(200);
    $response->assertSee('Passo 1 de 4');
    $response->assertSee('Passo 2 de 4');
    $response->assertSee('Passo 3 de 4');
    $response->assertSee('Passo 4 de 4');
    $response->assertSee('Como você deseja ser atendido?');
    $response->assertSee('O que você deseja agendar?');
    $response->assertSee('Consulta');
    $response->assertSee('Exame');
    $response->assertSee('Combo');
    $response->assertSee('Terapia');
    $response->assertSee('Odontologia');
    $response->assertDontSee('Aviso Importante sobre o seu Pré-Agendamento');
    $response->assertDontSee('Voltar ao Site');
    $response->assertSee('bookable-search-input');
    $response->assertSee('cb-category-card');
    $response->assertSee('cb-convenio-card');
});

test('endpoint de atendimentos retorna apenas itens publicados da categoria', function () {
    $active = Consultation::create([
        'title' => 'Cardiologia Especial',
        'specialty' => 'Cardiologia',
        'slug' => 'consultas/cardio-especial',
        'status' => PublishStatus::Published,
        'price' => 250.00,
    ]);

    $draft = Consultation::create([
        'title' => 'Cardiologia Rascunho',
        'specialty' => 'Cardiologia',
        'slug' => 'consultas/cardio-draft',
        'status' => PublishStatus::Draft,
    ]);

    $response = $this->getJson('/agendamento/atendimentos?categoria=consultation');

    $response->assertStatus(200);
    $response->assertJsonFragment(['id' => $active->id]);
    $response->assertJsonMissing(['id' => $draft->id]);
});

test('endpoint de profissionais retorna os médicos vinculados ao atendimento', function () {
    $member = TeamMember::create([
        'name' => 'Dra. Luiza Martins',
        'slug' => 'equipe/dra-luiza-martins',
        'role_title' => 'Dermatologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Dermatologia Clínica',
        'specialty' => 'Dermatologia',
        'slug' => 'consultas/dermatologia-clinica',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $response = $this->getJson("/agendamento/profissionais?categoria=consultation&bookable_id={$consultation->id}");

    $response->assertStatus(200);
    $response->assertJsonFragment([
        'id' => $prof->id,
        'name' => 'Dra. Luiza Martins',
        'has_team_member' => true,
    ]);
});

test('endpoint de profissionais retorna has_team_member false quando não há profissional vinculado', function () {
    $consultation = Consultation::create([
        'title' => 'Pediatria Geral',
        'specialty' => 'Pediatria',
        'slug' => 'consultas/pediatria-geral-sem-medico',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => null,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $response = $this->getJson("/agendamento/profissionais?categoria=consultation&bookable_id={$consultation->id}");

    $response->assertStatus(200);
    $response->assertJsonFragment([
        'id' => $prof->id,
        'name' => '',
        'has_team_member' => false,
        'team_member_id' => null,
    ]);
});

test('endpoint de profissionais oculta dados do médico quando hide_professional_online está ativado', function () {
    $member = TeamMember::create([
        'name' => 'Dr. Fernando Silva',
        'slug' => 'equipe/dr-fernando-silva',
        'role_title' => 'Ortopedista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Ortopedia Geral',
        'specialty' => 'Ortopedia',
        'slug' => 'consultas/ortopedia-geral-oculto',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 30,
        'accepts_online' => true,
        'hide_professional_online' => true,
        'is_active' => true,
    ]);

    $response = $this->getJson("/agendamento/profissionais?categoria=consultation&bookable_id={$consultation->id}");

    $response->assertStatus(200);
    $response->assertJsonFragment([
        'id' => $prof->id,
        'name' => '',
        'has_team_member' => false,
        'hide_professional_online' => true,
    ]);
});

test('paciente consegue enviar e confirmar agendamento pelo funil', function () {
    $member = TeamMember::create([
        'name' => 'Dr. Bruno Albuquerque',
        'slug' => 'equipe/dr-bruno-albuquerque',
        'role_title' => 'Clínico Geral',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Geral',
        'specialty' => 'Clínica Médica',
        'slug' => 'consultas/consulta-geral-funil',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '17:00',
        'slot_minutes' => 30,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $targetDate = Carbon::now()->addDays(2)->format('Y-m-d');

    $response = $this->post('/agendamento/reservar', [
        'modalidade' => 'particular',
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'date' => $targetDate,
        'time' => '09:00',
        'patient_name' => 'Mariana Oliveira',
        'patient_phone' => '(11) 99887-7665',
        'patient_email' => 'mariana@exemplo.com',
        'notes' => 'Primeira consulta na clínica',
        'consent' => '1',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();
    $redirectUrl = $response->headers->get('Location') ?? '';
    expect($redirectUrl)->toContain('/agendamento/confirmado?token=')
        ->and($redirectUrl)->not->toContain('&data=')
        ->and($redirectUrl)->not->toContain('&hora=');

    $appointment = Appointment::where('patient_email', 'mariana@exemplo.com')->first();
    expect($appointment)
        ->not->toBeNull()
        ->patient_name->toBe('Mariana Oliveira')
        ->status->toBe(AppointmentStatus::Pending)
        ->starts_at->format('H:i')->toBe('09:00');
});

test('página de confirmação de pré-agendamento exibe dados da solicitação e botões de ação com logo e pdf', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'logo_path' => 'logos/clinica-logo-teste.png',
        'clinic_name' => 'Clínica Base Médica',
    ]);

    $plainToken = 'test-token-valid-confirmed-page';
    $tokenHash = hash('sha256', $plainToken);

    Appointment::create([
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'starts_at' => Carbon::parse('2026-10-20 14:30:00'),
        'ends_at' => Carbon::parse('2026-10-20 15:00:00'),
        'status' => AppointmentStatus::Pending,
        'patient_name' => 'Paciente Teste Confirmado',
        'patient_phone' => '(11) 97777-6666',
        'patient_email' => 'confirmado@teste.com',
        'cancel_token_hash' => $tokenHash,
        'consent_at' => now(),
        'consent_text' => 'Consentimento teste',
        'ip_hash' => 'iphash123',
    ]);

    $response = $this->get("/agendamento/confirmado?token={$plainToken}");

    $response->assertStatus(200);
    $response->assertSee('Pré-Agendamento Recebido com Sucesso');
    $response->assertSee('Pré-Agendamento Solicitado');
    $response->assertSee('Salvar Dados em PDF');
    $response->assertSee('logos/clinica-logo-teste.png');
    $response->assertSee('Clínica Base Médica');
    $response->assertSee('Comprovante de Solicitação de Pré-Agendamento');
    $response->assertSee('only-print', false);
    $response->assertSee('window.print()', false);
    $response->assertSee('Voltar para a Página Inicial');
    $response->assertDontSee('Cancelar Agendamento');
});

test('botão de WhatsApp na confirmação envia para o WhatsApp da unidade em que ocorrerá o atendimento e inclui código de registro', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'whatsapp' => '(11) 91111-1111',
        'units_enabled' => true,
    ]);

    $unitA = ClinicUnit::create([
        'name' => 'Unidade Centro',
        'slug' => 'unidade-centro',
        'whatsapp' => '(11) 92222-2222',
        'address_full' => 'Rua Centro, 100',
        'is_active' => true,
        'order' => 1,
    ]);

    $unitB = ClinicUnit::create([
        'name' => 'Unidade Jardins',
        'slug' => 'unidade-jardins',
        'whatsapp' => '(11) 93333-3333',
        'address_full' => 'Av. Jardins, 500',
        'is_active' => true,
        'order' => 2,
    ]);

    $plainToken = 'test-token-unit-whatsapp-12345';
    $tokenHash = hash('sha256', $plainToken);

    $appointment = Appointment::create([
        'clinic_unit_id' => $unitB->id,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'starts_at' => Carbon::parse('2026-11-20 15:30:00'),
        'ends_at' => Carbon::parse('2026-11-20 16:00:00'),
        'status' => AppointmentStatus::Pending,
        'patient_name' => 'Lucas Peixoto',
        'patient_phone' => '(11) 98888-7777',
        'patient_email' => 'lucas@exemplo.com',
        'cancel_token_hash' => $tokenHash,
        'consent_at' => now(),
        'consent_text' => 'Consentimento teste',
        'ip_hash' => 'iphash123',
    ]);

    expect($appointment->verification_code)->not->toBeNull();
    expect($appointment->verification_code)->toStartWith('JAR-2026-');

    $response = $this->get("/agendamento/confirmado?token={$plainToken}");

    $response->assertStatus(200);
    $response->assertSee('Salvar Dados em PDF');
    $response->assertSee('Enviar pelo WhatsApp');
    // Verifica que o código de registro está exibido na tela/documento e no texto do WhatsApp
    $response->assertSee($appointment->verification_code);
    $response->assertSee(rawurlencode($appointment->verification_code), false);
    // Verifica que o link do WhatsApp foi montado com o número da Unidade B (93333-3333), e NÃO o da Unidade A ou geral
    $response->assertSee('https://wa.me/5511933333333?text=', false);
    $response->assertDontSee('https://wa.me/5511922222222', false);
    $response->assertDontSee('https://wa.me/5511911111111', false);
    $response->assertSee('Lucas Peixoto');
    $response->assertSee('Unidade Jardins');
});

test('código de verificação interna é seguro, não se repete no decorrer dos anos e diferencia por cada unidade', function () {
    $unitCentro = ClinicUnit::create([
        'name' => 'Unidade Centro Histórico',
        'slug' => 'unidade-centro-historico',
        'address_full' => 'Rua do Centro, 123',
        'is_active' => true,
    ]);

    $unitBarra = ClinicUnit::create([
        'name' => 'Unidade Barra da Tijuca',
        'slug' => 'unidade-barra-da-tijuca',
        'address_full' => 'Av. das Américas, 456',
        'is_active' => true,
    ]);

    $codeCentro2026 = Appointment::generateVerificationCode($unitCentro->id, Carbon::parse('2026-05-10'));
    $codeCentro2027 = Appointment::generateVerificationCode($unitCentro->id, Carbon::parse('2027-05-10'));
    $codeBarra2026 = Appointment::generateVerificationCode($unitBarra->id, Carbon::parse('2026-08-15'));
    $codeSemUnidade = Appointment::generateVerificationCode(null, Carbon::parse('2026-01-01'));

    expect($codeCentro2026)->toMatch('/^CEN-2026-[23456789ABCDEFGHJKLMNPQRSTUVWXYZ]{6}$/');
    expect($codeCentro2027)->toMatch('/^CEN-2027-[23456789ABCDEFGHJKLMNPQRSTUVWXYZ]{6}$/');
    expect($codeBarra2026)->toMatch('/^BAR-2026-[23456789ABCDEFGHJKLMNPQRSTUVWXYZ]{6}$/');
    expect($codeSemUnidade)->toMatch('/^CLI-2026-[23456789ABCDEFGHJKLMNPQRSTUVWXYZ]{6}$/');

    // Testar unicidade em lote para prevenir duplicidade no decorrer do tempo
    $generated = [];
    for ($i = 0; $i < 100; $i++) {
        $code = Appointment::generateVerificationCode($unitCentro->id, Carbon::parse('2026-11-10'));
        expect(in_array($code, $generated, true))->toBeFalse();
        $generated[] = $code;
    }
    expect(count($generated))->toBe(100);
});

test('botão de WhatsApp na confirmação faz fallback para o WhatsApp da clínica quando não há unidade', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'whatsapp' => '(11) 99999-8888',
        'units_enabled' => false,
    ]);

    $plainToken = 'test-token-fallback-whatsapp-999';
    $tokenHash = hash('sha256', $plainToken);

    Appointment::create([
        'clinic_unit_id' => null,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'starts_at' => Carbon::parse('2026-11-20 10:00:00'),
        'ends_at' => Carbon::parse('2026-11-20 10:30:00'),
        'status' => AppointmentStatus::Pending,
        'patient_name' => 'Beatriz Santos',
        'patient_phone' => '(11) 94444-5555',
        'patient_email' => 'beatriz@exemplo.com',
        'cancel_token_hash' => $tokenHash,
        'consent_at' => now(),
        'consent_text' => 'Consentimento teste',
        'ip_hash' => 'iphash123',
    ]);

    $response = $this->get("/agendamento/confirmado?token={$plainToken}");

    $response->assertStatus(200);
    $response->assertSee('Enviar pelo WhatsApp');
    $response->assertSee('https://wa.me/5511999998888?text=', false);
});

test('link de confirmacao e antifraude: manipular query params data e hora nao altera os dados reais do agendamento', function () {
    $plainToken = 'antifraude-token-teste-12345';
    $tokenHash = hash('sha256', $plainToken);

    $appointment = Appointment::create([
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'starts_at' => Carbon::parse('2026-11-20 10:00:00'),
        'ends_at' => Carbon::parse('2026-11-20 10:30:00'),
        'status' => AppointmentStatus::Pending,
        'patient_name' => 'Renata Antifraude',
        'patient_phone' => '(11) 94444-5555',
        'patient_email' => 'renata@exemplo.com',
        'cancel_token_hash' => $tokenHash,
        'consent_at' => now(),
        'consent_text' => 'Consentimento teste',
        'ip_hash' => 'iphash123',
    ]);

    // Tenta manipular a data e hora na URL após &data e &hora
    $response = $this->get("/agendamento/confirmado?token={$plainToken}&data=25%2F12%2F2030&hora=23%3A59");

    $response->assertStatus(200);
    // Deve exibir exclusivamente a data e hora gravadas no banco de dados
    $response->assertSee('20/11/2026');
    $response->assertSee('10:00');
    // Não pode permitir exibir a data fraudada passada na query string
    $response->assertDontSee('25/12/2030');
    $response->assertDontSee('23:59');
});

test('acesso a confirmacao sem token ou codigo valido redireciona impedindo emissao de comprovante falso', function () {
    // 1. Acesso sem parâmetros
    $response1 = $this->get('/agendamento/confirmado');
    $response1->assertRedirect(route('agendamento'));

    // 2. Acesso com dados falsos via query string sem agendamento no banco
    $response2 = $this->get('/agendamento/confirmado?data=10/11/2026&hora=14:00');
    $response2->assertRedirect(route('agendamento'));

    // 3. Acesso com token inexistente
    $response3 = $this->get('/agendamento/confirmado?token=token-inexistente-xyz');
    $response3->assertRedirect(route('agendamento'));
});

test('link publico de confirmacao funciona tanto via token quanto via codigo de registro', function () {
    $plainToken = 'token-publico-verificacao-888';
    $tokenHash = hash('sha256', $plainToken);

    $appointment = Appointment::create([
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'starts_at' => Carbon::parse('2026-11-22 16:00:00'),
        'ends_at' => Carbon::parse('2026-11-22 16:30:00'),
        'status' => AppointmentStatus::Pending,
        'patient_name' => 'Juliana Link Publico',
        'patient_phone' => '(11) 97777-8888',
        'patient_email' => 'juliana@exemplo.com',
        'cancel_token_hash' => $tokenHash,
        'consent_at' => now(),
        'consent_text' => 'Consentimento teste',
        'ip_hash' => 'iphash123',
    ]);

    expect($appointment->verification_code)->not->toBeEmpty();

    // 1. Acesso por query token
    $resToken = $this->get("/agendamento/confirmado?token={$plainToken}");
    $resToken->assertStatus(200);
    $resToken->assertSee('Juliana Link Publico');
    $resToken->assertSee($appointment->verification_code);

    // 2. Acesso público por query codigo
    $resCodigo = $this->get("/agendamento/confirmado?codigo={$appointment->verification_code}");
    $resCodigo->assertStatus(200);
    $resCodigo->assertSee('Juliana Link Publico');

    // 3. Acesso público por rota limpa com o código
    $resPath = $this->get("/agendamento/confirmado/{$appointment->verification_code}");
    $resPath->assertStatus(200);
    $resPath->assertSee('Juliana Link Publico');
});

test('página de agendamento online exibe link da política de privacidade no checkbox lgpd e páginas legais no footer', function () {
    LegalPage::create([
        'title' => 'Política de Privacidade Teste',
        'slug' => 'politica-de-privacidade-teste',
        'order' => 1,
        'content' => '<p>Conteúdo da política</p>',
        'status' => PublishStatus::Published,
        'published_at' => now(),
    ]);

    $response = $this->get('/agendamento-online');

    $response->assertStatus(200);
    $response->assertSee('Concordo com o uso dos meus dados para contato e confirmação do agendamento pela equipe da clínica, conforme a LGPD e a');
    $response->assertSee('Política de Privacidade');
    $response->assertSee('politica-de-privacidade-teste');
});

test('página de agendamento online inicia com modalidade sem marcação padrão', function () {
    $response = $this->get('/agendamento-online');

    $response->assertStatus(200);
    $response->assertSee("modality: ''", false);
    $response->assertDontSee("modality: 'particular'", false);
});

test('reserva de agendamento exige que uma modalidade seja selecionada', function () {
    $member = TeamMember::create([
        'name' => 'Dr. Carlos Mendes',
        'slug' => 'equipe/dr-carlos-mendes',
        'role_title' => 'Clínico Geral',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Consulta Geral Modalidade',
        'specialty' => 'Clínica Médica',
        'slug' => 'consultas/consulta-geral-modalidade',
        'status' => PublishStatus::Published,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '17:00',
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $response = $this->post('/agendamento/reservar', [
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'date' => Carbon::now()->addDay()->format('Y-m-d'),
        'time' => '09:00',
        'patient_name' => 'Carlos Alberto',
        'patient_phone' => '(11) 98765-4321',
        'patient_email' => 'carlos@exemplo.com',
        'consent' => '1',
    ]);

    $response->assertSessionHasErrors(['modalidade']);
});

test('deactivateExpiredOnlineBookings desativa switch accepts_online quando data/hora final de disponibilidade já passou', function () {
    $consultation = Consultation::create([
        'title' => 'Consulta Expirada Teste',
        'specialty' => 'Cardiologia',
        'slug' => 'consultas/cardio-expirada-teste',
        'status' => PublishStatus::Published,
    ]);

    // 1. Passou da data final (ontem)
    $expiredByDate = Professional::create([
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->subDays(10)->format('Y-m-d'),
        'end_date' => Carbon::now()->subDay()->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // 2. Data é hoje, mas passou da hora final
    $expiredByTime = Professional::create([
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
        'end_date' => Carbon::now()->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '10:00',
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // 3. Data é hoje, mas a hora final ainda não passou
    $futureToday = Professional::create([
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->subDays(2)->format('Y-m-d'),
        'end_date' => Carbon::now()->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '22:00',
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // 4. Data final no futuro
    $futureDate = Professional::create([
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(15)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // 5. Sem data final (indeterminado)
    $indefinite = Professional::create([
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => null,
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    // Força accepts_online = true para simular registros gravados antes do vencimento
    $expiredByDate->updateQuietly(['accepts_online' => true]);
    $expiredByTime->updateQuietly(['accepts_online' => true]);

    // Simulando que agora são 12:00 no dia de hoje
    $simulatedNow = Carbon::today()->setTime(12, 0, 0);

    $updatedCount = Professional::deactivateExpiredOnlineBookings($simulatedNow);
    expect($updatedCount)->toBe(2);

    expect($expiredByDate->fresh()->accepts_online)->toBeFalse();
    expect($expiredByTime->fresh()->accepts_online)->toBeFalse();
    expect($futureToday->fresh()->accepts_online)->toBeTrue();
    expect($futureDate->fresh()->accepts_online)->toBeTrue();
    expect($indefinite->fresh()->accepts_online)->toBeTrue();
});

test('profissional com disponibilidade expirada não é retornado no endpoint de profissionais e atendimentos', function () {
    $member = TeamMember::create([
        'name' => 'Dra. Gabriela Teste',
        'slug' => 'equipe/dra-gabriela-teste',
        'role_title' => 'Ginecologista',
        'is_active' => true,
    ]);

    $consultation = Consultation::create([
        'title' => 'Ginecologia Expirada',
        'specialty' => 'Ginecologia',
        'slug' => 'consultas/ginecologia-expirada',
        'status' => PublishStatus::Published,
    ]);

    $expiredProf = Professional::create([
        'team_member_id' => $member->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->subDays(20)->format('Y-m-d'),
        'end_date' => Carbon::now()->subDays(2)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 30,
        'accepts_online' => true,
        'is_active' => true,
    ]);

    $response = $this->getJson("/agendamento/profissionais?categoria=consultation&bookable_id={$consultation->id}");

    $response->assertStatus(200);
    $response->assertJsonMissing(['id' => $expiredProf->id]);
    expect($expiredProf->fresh()->accepts_online)->toBeFalse();
});

test('artisan command professionals:deactivate-expired executa com sucesso', function () {
    $this->artisan('professionals:deactivate-expired')
        ->assertSuccessful();
});

test('atendimentos online suportam apenas consultas medicas com telemedicina habilitada', function () {
    $inPersonOnly = Consultation::create([
        'title' => 'Consulta Presencial Sem Telemedicina',
        'specialty' => 'Cardiologia',
        'slug' => 'consultas/presencial-sem-telemedicina',
        'status' => PublishStatus::Published,
        'telemedicine_available' => false,
    ]);

    $telemedConsult = Consultation::create([
        'title' => 'Consulta Com Telemedicina Ativa',
        'specialty' => 'Clínica Geral',
        'slug' => 'consultas/com-telemedicina-ativa',
        'status' => PublishStatus::Published,
        'telemedicine_available' => true,
    ]);

    // Quando attendance_modality é online, categorias diferentes de consultation retornam vazio
    $therapyRes = $this->getJson('/agendamento/atendimentos?categoria=therapy&attendance_modality=online');
    $therapyRes->assertStatus(200);
    $therapyRes->assertJson(['items' => []]);

    // Para consultation no modo online, apenas consultas com telemedicina ativa são listadas
    $consultRes = $this->getJson('/agendamento/atendimentos?categoria=consultation&attendance_modality=online');
    $consultRes->assertStatus(200);
    $consultRes->assertJsonFragment(['id' => $telemedConsult->id, 'title' => 'Consulta Com Telemedicina Ativa']);
    $consultRes->assertJsonMissing(['id' => $inPersonOnly->id]);
});
