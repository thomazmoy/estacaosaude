<?php

declare(strict_types=1);

use App\Filament\Pages\Auth\Login;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

test('login do painel funciona normalmente quando turnstile esta desabilitado', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'turnstile_enabled' => false,
        'turnstile_site_key' => null,
        'turnstile_secret_key' => null,
    ]);

    $user = User::factory()->admin()->create([
        'email' => 'admin@clinicabase.test',
        'password' => bcrypt('password123'),
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'admin@clinicabase.test',
            'password' => 'password123',
        ])
        ->call('authenticate')
        ->assertHasNoErrors();

    expect(auth()->check())->toBeTrue()
        ->and(auth()->id())->toBe($user->id);
});

test('login do painel exibe widget do turnstile quando configurado e ativado', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '1x00000000000000000000AA',
        'turnstile_secret_key' => '1x0000000000000000000000000000000AA',
    ]);

    $response = $this->get('/admin/login');
    $response->assertSuccessful();
    $response->assertSee('1x00000000000000000000AA');
    $response->assertSee('cf-turnstile-script', false);
});

test('login do painel rejeita autenticacao quando turnstile esta ativo e token nao e fornecido', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '1x00000000000000000000AA',
        'turnstile_secret_key' => '1x0000000000000000000000000000000AA',
    ]);

    User::factory()->admin()->create([
        'email' => 'admin@clinicabase.test',
        'password' => bcrypt('password123'),
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'admin@clinicabase.test',
            'password' => 'password123',
        ])
        ->call('authenticate')
        ->assertHasErrors(['turnstileToken']);

    expect(auth()->check())->toBeFalse();
});

test('login do painel rejeita autenticacao quando token do turnstile e invalido', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '1x00000000000000000000AA',
        'turnstile_secret_key' => '1x0000000000000000000000000000000AA',
    ]);

    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => false], 200),
    ]);

    User::factory()->admin()->create([
        'email' => 'admin@clinicabase.test',
        'password' => bcrypt('password123'),
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'admin@clinicabase.test',
            'password' => 'password123',
        ])
        ->set('turnstileToken', 'invalid-token')
        ->call('authenticate')
        ->assertHasErrors(['turnstileToken']);

    expect(auth()->check())->toBeFalse();
});

test('login do painel autentica com sucesso quando turnstile e valido', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '1x00000000000000000000AA',
        'turnstile_secret_key' => '1x0000000000000000000000000000000AA',
    ]);

    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true], 200),
    ]);

    $user = User::factory()->admin()->create([
        'email' => 'admin@clinicabase.test',
        'password' => bcrypt('password123'),
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'admin@clinicabase.test',
            'password' => 'password123',
        ])
        ->set('turnstileToken', 'valid-turnstile-token')
        ->call('authenticate')
        ->assertHasNoErrors();

    expect(auth()->check())->toBeTrue()
        ->and(auth()->id())->toBe($user->id);
});
