<?php

declare(strict_types=1);

use App\Filament\Pages\ManageSiteSettings;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\ThemeCatalog;
use App\Support\ThemeColors;
use Livewire\Livewire;

test('calculos de cor: contraste, mistura e garantia de legibilidade', function (): void {
    expect(ThemeColors::contrastRatio('#000000', '#ffffff'))->toBeGreaterThan(20.9);
    expect(ThemeColors::mix('#ffffff', '#000000', 50))->toBe('#808080');
    expect(ThemeColors::readableTextOn('#0f172a'))->toBe('#ffffff');
    expect(ThemeColors::readableTextOn('#fde047'))->toBe('#0f172a');
    expect(ThemeColors::isValidHex('#0284C7'))->toBeTrue();
    expect(ThemeColors::isValidHex('azul'))->toBeFalse();
    expect(ThemeColors::normalize('invalido', '#0284c7'))->toBe('#0284c7');

    $readable = ThemeColors::ensureContrast('#38bdf8', '#ffffff');
    expect(ThemeColors::contrastRatio($readable, '#ffffff'))->toBeGreaterThanOrEqual(4.5);
});

test('todos os presets de fundo e paletas de marca tem contraste adequado e variaveis completas', function (): void {
    foreach (ThemeCatalog::backgroundPresets() as $key => $preset) {
        expect(ThemeColors::contrastRatio($preset['ink'], $preset['page']))->toBeGreaterThanOrEqual(4.5, $key);
        expect(ThemeColors::contrastRatio($preset['ink_muted'], $preset['surface']))->toBeGreaterThanOrEqual(4.5, $key);
    }

    foreach (ThemeCatalog::brandPalettes() as $key => $palette) {
        expect(ThemeColors::contrastRatio('#ffffff', $palette['primary']))->toBeGreaterThanOrEqual(ThemeColors::MIN_COMPONENT_CONTRAST, $key);
    }

    $variables = ThemeCatalog::cssVariables('#0284c7', '#0f172a', '#f59e0b', 'midnight');
    expect($variables)->toHaveKeys(['--theme-page', '--theme-surface', '--theme-ink', '--theme-brand', '--color-sky-600', '--theme-accent']);
    expect($variables['--theme-color-scheme'])->toBe('dark');
    expect(ThemeColors::contrastRatio($variables['--theme-brand'], $variables['--theme-surface']))->toBeGreaterThanOrEqual(4.5);
});

test('fundo personalizado gera tokens por modo e aviso de contraste', function (): void {
    $dark = ThemeCatalog::resolveBackground('custom', '#101828', 'dark');
    expect($dark['mode'])->toBe('dark')->and($dark['page'])->toBe('#101828');

    $light = ThemeCatalog::resolveBackground('custom', '#ffffff', 'light');
    expect($light['ink'])->toBe('#0f172a');

    $fallback = ThemeCatalog::resolveBackground('inexistente');
    expect($fallback['page'])->toBe('#f8fafc');

    expect(ThemeCatalog::contrastWarnings('#0284c7', '#f59e0b', 'snow'))->toBe([]);
    expect(ThemeCatalog::contrastWarnings('#fde047', '#f59e0b', 'snow'))->not->toBeEmpty();
    expect(ThemeCatalog::contrastWarnings('#0284c7', '#f59e0b', 'custom', '#808080', 'light'))->not->toBeEmpty();
});

test('painel salva cores, destaque e fundo escuro e o site aplica o tema', function (): void {
    $this->actingAs(User::factory()->superadmin()->create());

    SiteSetting::current()->update([
        'clinic_name' => 'Clínica Base',
        'benefit_card_name' => 'Cartão Saúde',
        'address_full' => 'Av. Principal, 100',
    ]);

    Livewire::test(ManageSiteSettings::class)
        ->set('data.heading_font', 'inter')
        ->set('data.body_font', 'inter')
        ->set('data.primary_color', '#059669')
        ->set('data.secondary_color', '#064e3b')
        ->set('data.accent_color', '#f97316')
        ->set('data.background_preset', 'midnight')
        ->call('save')
        ->assertHasNoFormErrors();

    $fresh = SiteSetting::current()->fresh();
    expect($fresh->accent_color)->toBe('#f97316')->and($fresh->background_preset)->toBe('midnight');

    $home = $this->get('/');
    $home->assertOk();
    $home->assertSee('--brand-primary: #059669;', false);
    $home->assertSee('--brand-accent: #f97316;', false);
    $home->assertSee('--theme-page: #0b1220;', false);
    $home->assertSee('color-scheme: dark;', false);

    $booking = $this->get('/agendamento-online');
    $booking->assertOk();
    $booking->assertSee('--brand-primary: #059669;', false);
    $booking->assertSee('--brand-accent: #f97316;', false);
    $booking->assertSee('--theme-page: #0b1220;', false);
    $booking->assertSee('color-scheme: dark;', false);
});

test('painel rejeita cor invalida e exige cor quando o fundo e personalizado', function (): void {
    $this->actingAs(User::factory()->superadmin()->create());

    Livewire::test(ManageSiteSettings::class)
        ->set('data.primary_color', 'azul')
        ->call('save')
        ->assertHasFormErrors(['primary_color']);

    Livewire::test(ManageSiteSettings::class)
        ->set('data.background_preset', 'custom')
        ->set('data.background_color', null)
        ->call('save')
        ->assertHasFormErrors(['background_color' => 'required']);
});

test('paginas publicas respondem com todos os presets de fundo', function (): void {
    foreach (array_keys(ThemeCatalog::backgroundPresets()) as $preset) {
        SiteSetting::current()->update(['background_preset' => $preset]);

        $this->get('/')->assertOk()->assertSee('--theme-page:', false);
        $this->get('/agendamento-online')->assertOk();
    }
});

test('rodape e barra superior sao sempre escuros e com texto legivel em qualquer secundaria', function (): void {
    foreach (['#0f172a', '#064e3b', '#fef08a', '#ffffff', '#16a34a'] as $secondary) {
        $variables = ThemeCatalog::cssVariables('#0284c7', $secondary, '#f59e0b', 'snow');
        $chrome = $variables['--theme-chrome'];

        expect(ThemeColors::isDark($chrome))->toBeTrue($secondary);
        expect(ThemeColors::contrastRatio($variables['--theme-chrome-muted'], $chrome))->toBeGreaterThanOrEqual(7.0, $secondary);
        expect(ThemeColors::contrastRatio($variables['--theme-chrome-subtle'], $chrome))->toBeGreaterThanOrEqual(4.5, $secondary);
        expect(ThemeColors::contrastRatio($variables['--theme-chrome-brand'], $chrome))->toBeGreaterThanOrEqual(4.5, $secondary);
    }
});
