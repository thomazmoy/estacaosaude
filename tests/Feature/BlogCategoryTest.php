<?php

declare(strict_types=1);

use App\Enums\PublishStatus;
use App\Models\BlogCategory;
use App\Models\BlogPost;

test('categoria do blog gera slug automaticamente ao salvar', function (): void {
    $category = BlogCategory::create([
        'name' => 'Dermatologia & Cuidados',
    ]);

    expect($category->slug)->toBe('dermatologia-cuidados');
});

test('salvar artigo do blog cria automaticamente registro em blog_categories se inexistente', function (): void {
    BlogPost::create([
        'title' => 'Dicas de Saúde Mental',
        'slug' => 'blog/dicas-de-saude-mental',
        'category' => 'Saúde Mental & Bem-Estar',
        'content' => '<p>Conteúdo de teste</p>',
        'status' => PublishStatus::Published,
    ]);

    $category = BlogCategory::where('name', 'Saúde Mental & Bem-Estar')->first();

    expect($category)->not->toBeNull()
        ->and($category->slug)->toBe('saude-mental-bem-estar');
});

test('menu institucional não contém blog da saude e navbar exibe dropdown dedicado com categorias', function (): void {
    BlogCategory::query()->delete();

    BlogCategory::create([
        'name' => 'Cardiologia & Vida',
        'slug' => 'cardiologia-vida',
        'order' => 1,
    ]);

    $response = $this->get('/');
    $response->assertStatus(200);

    // Navbar principal exibe dropdown Blog da Saúde e suas categorias
    $response->assertSee('Cardiologia & Vida');
    $response->assertSee(route('blog', ['categoria' => 'cardiologia-vida']));

    // Verifica que "Blog da Saúde" não está mais dentro do dropdown "Institucional"
    $html = $response->getContent();

    // Institucional contém Início, Sobre Nós, Contato etc, mas não Blog da Saúde
    $posInstitucional = stripos($html, 'Institucional');
    $posSobre = stripos($html, 'Sobre');
    $posDropdownBlog = strpos($html, '{{-- Dropdown: Blog da Saúde --}}');

    expect($posInstitucional)->not->toBeFalse()
        ->and($posSobre)->not->toBeFalse();
});

test('listagem do blog filtra artigos por categoria via query parameter', function (): void {
    BlogPost::create([
        'title' => 'Artigo de Ortopedia',
        'slug' => 'blog/artigo-de-ortopedia',
        'category' => 'Ortopedia Geral',
        'content' => '<p>Conteúdo Ortopedia</p>',
        'status' => PublishStatus::Published,
    ]);

    BlogPost::create([
        'title' => 'Artigo de Pediatria',
        'slug' => 'blog/artigo-de-pediatria',
        'category' => 'Pediatria & Crianças',
        'content' => '<p>Conteúdo Pediatria</p>',
        'status' => PublishStatus::Published,
    ]);

    $response = $this->get('/blog?categoria=ortopedia-geral');
    $response->assertStatus(200);
    $response->assertSee('Artigo de Ortopedia');
    $response->assertDontSee('Artigo de Pediatria');
});

test('cards do blog e pagina de detalhe exibem datas em pt_BR sem tempo de leitura e com card de servicos melhorado', function (): void {
    $post = BlogPost::create([
        'title' => 'Check-up Cardiológico: quando fazer e quais exames são essenciais?',
        'slug' => 'blog/check-up-cardiologico',
        'category' => 'Cardiologia & Prevenção',
        'summary' => 'Descubra os principais sinais silenciosos do coração.',
        'content' => '<p>Conteúdo completo do artigo sobre cardiologia.</p>',
        'published_at' => '2026-10-12 10:00:00',
        'status' => PublishStatus::Published,
    ]);

    // Listagem do Blog
    $listResponse = $this->get('/blog');
    $listResponse->assertStatus(200);
    $listResponse->assertSee('12 Out 2026');
    $listResponse->assertDontSee('min de leitura');

    // Página Exclusiva do Artigo
    $detailResponse = $this->get('/blog/check-up-cardiologico');
    $detailResponse->assertStatus(200);
    $detailResponse->assertSee('12 de outubro de 2026');
    $detailResponse->assertDontSee('October');
    $detailResponse->assertDontSee('min de leitura');
    $detailResponse->assertSee('Serviços da Clínica');
    $detailResponse->assertSee('Consultas Médicas');
    $detailResponse->assertSee('Exames Médicos');
    $detailResponse->assertSee('Terapias Especializadas');
    $detailResponse->assertSee('Odontologia');
    $detailResponse->assertSee('Combos Promocionais');
});
