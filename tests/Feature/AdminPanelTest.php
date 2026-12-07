<?php

declare(strict_types=1);

use App\Models\User;
use App\Policies\UserPolicy;

test('visitante não autenticado é redirecionado para a tela de login do painel', function () {
    $response = $this->get('/admin');

    $response->assertRedirect('/admin/login');
});

test('página de login do painel administrativo carrega com sucesso', function () {
    $response = $this->get('/admin/login');

    $response->assertSuccessful();
});

test('usuário admin autenticado consegue acessar o dashboard do painel', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin')
        ->assertSuccessful();
});

test('usuário admin autenticado consegue acessar a listagem de usuários', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/users')
        ->assertSuccessful();
});

test('usuário admin autenticado consegue acessar a página de configurações do site', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/manage-site-settings')
        ->assertSuccessful();
});

test('usuário editor autenticado não tem permissão para acessar as configurações do site', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->get('/admin/manage-site-settings')
        ->assertForbidden();
});

test('user policy impede usuário de excluir a si próprio', function () {
    $admin = User::factory()->admin()->create();
    $other = User::factory()->editor()->create();

    $policy = new UserPolicy;

    // Admin pode excluir outro usuário
    expect($policy->delete($admin, $other))->toBeTrue();

    // Mas não pode excluir a si mesmo
    expect($policy->delete($admin, $admin))->toBeFalse();
});

test('usuário admin autenticado consegue acessar todas as seções de conteúdo e agenda', function () {
    $admin = User::factory()->admin()->create();

    $routes = [
        '/admin/pages',
        '/admin/consultations',
        '/admin/exams',
        '/admin/therapies',
        '/admin/dentistries',
        '/admin/combos',
        '/admin/blog-posts',
        '/admin/team-members',
        '/admin/testimonials',
        '/admin/banners',
        '/admin/convenios',
        '/admin/menus',
        '/admin/benefit-card-plans',
        '/admin/benefit-card-leads',
        '/admin/contact-messages',
        '/admin/professionals',
        '/admin/appointments',
        '/admin/schedule-exceptions',
    ];

    foreach ($routes as $route) {
        $this->actingAs($admin)
            ->get($route)
            ->assertSuccessful();
    }
});

test('usuário admin autenticado consegue acessar a criação de agendamentos no painel', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/appointments/create')
        ->assertSuccessful();
});
