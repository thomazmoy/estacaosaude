<?php

use App\Enums\PublishStatus;
use App\Models\BenefitCardLead;
use App\Models\BenefitCardPlan;
use App\Models\ContactMessage;
use App\Models\SiteSetting;

test('formulario da pagina de contato exige nome, email, celular/whatsapp e assunto', function (): void {
    // 1. Envio vazio deve falhar com erros nos campos obrigatórios
    $response = $this->from('/contato')->post('/contato', []);

    $response->assertRedirect('/contato');
    $response->assertSessionHasErrors(['name', 'email', 'phone', 'subject', 'message', 'consent']);

    // 2. Envio sem celular/whatsapp deve falhar
    $resWithoutPhone = $this->from('/contato')->post('/contato', [
        'name' => 'Paciente Teste',
        'email' => 'paciente@teste.com',
        'subject' => 'Dúvida Geral',
        'message' => 'Minha mensagem de teste.',
        'consent' => '1',
    ]);
    $resWithoutPhone->assertSessionHasErrors(['phone']);

    // 3. Envio sem assunto deve falhar
    $resWithoutSubject = $this->from('/contato')->post('/contato', [
        'name' => 'Paciente Teste',
        'email' => 'paciente@teste.com',
        'phone' => '(11) 98765-4321',
        'message' => 'Minha mensagem de teste.',
        'consent' => '1',
    ]);
    $resWithoutSubject->assertSessionHasErrors(['subject']);

    // 4. Envio completo com todos os campos obrigatórios tem sucesso
    $resValid = $this->from('/contato')->post('/contato', [
        'name' => 'Paciente Teste',
        'email' => 'paciente@teste.com',
        'phone' => '(11) 98765-4321',
        'subject' => 'Dúvida Geral',
        'message' => 'Minha mensagem de teste.',
        'consent' => '1',
    ]);
    $resValid->assertSessionHas('success');
    expect(ContactMessage::where('email', 'paciente@teste.com')->exists())->toBeTrue();
});

test('formulario do cartao de beneficios exige nome, email, celular/whatsapp e plano de interesse', function (): void {
    $plan = BenefitCardPlan::create([
        'title' => 'Plano Ouro Teste',
        'slug' => 'cartao-de-beneficios/plano-ouro-teste',
        'monthly_price' => 59.90,
        'status' => PublishStatus::Published,
    ]);

    // 1. Envio vazio deve falhar com erros nos campos obrigatórios
    $response = $this->from('/cartao-de-beneficios')->post('/cartao-de-beneficios/lead', []);

    $response->assertRedirect('/cartao-de-beneficios');
    $response->assertSessionHasErrors(['name', 'email', 'phone', 'plan_id', 'consent']);

    // 2. Envio sem email deve falhar
    $resWithoutEmail = $this->from('/cartao-de-beneficios')->post('/cartao-de-beneficios/lead', [
        'name' => 'Titular Teste',
        'phone' => '(11) 98765-4321',
        'plan_id' => $plan->id,
        'consent' => '1',
    ]);
    $resWithoutEmail->assertSessionHasErrors(['email']);

    // 3. Envio sem plano de interesse deve falhar
    $resWithoutPlan = $this->from('/cartao-de-beneficios')->post('/cartao-de-beneficios/lead', [
        'name' => 'Titular Teste',
        'email' => 'titular@teste.com',
        'phone' => '(11) 98765-4321',
        'consent' => '1',
    ]);
    $resWithoutPlan->assertSessionHasErrors(['plan_id']);

    // 4. Envio completo com todos os campos obrigatórios tem sucesso
    $resValid = $this->from('/cartao-de-beneficios')->post('/cartao-de-beneficios/lead', [
        'name' => 'Titular Teste',
        'email' => 'titular@teste.com',
        'phone' => '(11) 98765-4321',
        'plan_id' => $plan->id,
        'consent' => '1',
    ]);
    $resValid->assertSessionHas('success');
    expect(BenefitCardLead::where('email', 'titular@teste.com')->exists())->toBeTrue();
});

test('paginas de contato e cartao de beneficios renderizam atributos de mascara e required nos campos', function (): void {
    // 1. Página de Contato
    $contactHtml = $this->get('/contato')->getContent();
    expect($contactHtml)->toContain('id="contact_email"')
        ->and($contactHtml)->toContain('id="contact_phone"')
        ->and($contactHtml)->toContain('id="contact_subject"')
        ->and($contactHtml)->toContain('maskPhone(this)')
        ->and($contactHtml)->toContain('maskEmail(this)')
        ->and($contactHtml)->toContain('Celular / WhatsApp com DDD *')
        ->and($contactHtml)->toContain('Assunto *');

    // 2. Página de Cartão de Benefícios
    $benefitHtml = $this->get('/cartao-de-beneficios')->getContent();
    expect($benefitHtml)->toContain('id="phone"')
        ->and($benefitHtml)->toContain('id="email"')
        ->and($benefitHtml)->toContain('id="plan_id"')
        ->and($benefitHtml)->toContain('maskPhone(this)')
        ->and($benefitHtml)->toContain('maskEmail(this)')
        ->and($benefitHtml)->toContain('Celular / WhatsApp com DDD *')
        ->and($benefitHtml)->toContain('Seu E-mail *')
        ->and($benefitHtml)->toContain('Plano de Interesse *');
});

test('pagina de contato renderiza itens de telefone e email clicaveis como links com tel e mailto', function (): void {
    SiteSetting::current()->update([
        'phone' => '(91) 98150-0579',
        'whatsapp' => '(91) 98150-0579',
        'email' => 'contato@moystation.com',
    ]);

    $response = $this->get('/contato');
    $response->assertStatus(200);

    $html = $response->getContent();

    expect($html)->toContain('href="tel:91981500579"')
        ->and($html)->toContain('(91) 98150-0579')
        ->and($html)->toContain('href="https://wa.me/5591981500579"')
        ->and($html)->toContain('href="mailto:contato@moystation.com"')
        ->and($html)->toContain('contato@moystation.com');
});

test('checkbox de consentimento da pagina do cartao de beneficios vem desmarcado como padrao e possui required', function (): void {
    $response = $this->get('/cartao-de-beneficios');
    $response->assertStatus(200);

    $html = $response->getContent();

    expect($html)->toContain('name="consent"')
        ->and($html)->toContain('name="consent" required value="1"')
        ->and($html)->not->toContain('name="consent" required value="1" checked');
});
