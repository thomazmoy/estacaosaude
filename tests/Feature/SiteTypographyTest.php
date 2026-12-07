<?php

declare(strict_types=1);

use App\Filament\Pages\ManageSiteSettings;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\FontCatalog;
use Livewire\Livewire;

test('catalogo de fontes inclui Newsreader, deduplica URL e faz fallback seguro', function (): void {
    $all = FontCatalog::all();

    expect($all)->toHaveCount(16);
    expect($all)->toHaveKeys(['newsreader', 'league-spartan', 'quicksand', 'cormorant-garamond']);
    expect($all)->not->toHaveKeys(['instrument-sans', 'manrope', 'source-sans-3', 'josefin-sans']);
    expect(array_values(FontCatalog::options()))->toBe([
        'Cormorant Garamond',
        'DM Sans',
        'Inter',
        'Lato',
        'League Spartan',
        'Lora',
        'Montserrat',
        'Newsreader',
        'Nunito Sans',
        'Open Sans',
        'Outfit',
        'Playfair Display',
        'Plus Jakarta Sans',
        'Poppins',
        'Quicksand',
        'Roboto',
    ]);
    expect($all['newsreader']['family'])->toContain("'Newsreader'");

    $dedupedUrl = FontCatalog::stylesheetUrl('newsreader', 'newsreader');
    expect($dedupedUrl)->toBe('https://fonts.bunny.net/css?family=newsreader:400,500,600,700&display=swap');

    $combinedUrl = FontCatalog::stylesheetUrl('newsreader', 'plus-jakarta-sans');
    expect($combinedUrl)->toContain('newsreader:400,500,600,700|plus-jakarta-sans:');

    $fallback = FontCatalog::resolve('fonte-inexistente');
    expect($fallback['bunny_slug'])->toBe('inter');
});

test('painel administrativo salva configuracoes de tipografia e reflete no site institucional e agendamento', function (): void {
    $admin = User::factory()->superadmin()->create();
    $this->actingAs($admin);

    $settings = SiteSetting::current();
    $settings->update([
        'clinic_name' => 'Clínica Base',
        'benefit_card_name' => 'Cartão Saúde',
        'address_full' => 'Av. Principal, 100',
        'online_booking_enabled' => true,
    ]);

    Livewire::test(ManageSiteSettings::class)
        ->set('data.heading_font', 'newsreader')
        ->set('data.body_font', 'plus-jakarta-sans')
        ->set('data.font_scale', 'comfortable')
        ->call('save')
        ->assertHasNoFormErrors();

    $fresh = SiteSetting::current()->fresh();
    expect($fresh->heading_font)->toBe('newsreader');
    expect($fresh->body_font)->toBe('plus-jakarta-sans');
    expect($fresh->font_scale)->toBe('comfortable');

    $home = $this->get('/');
    $home->assertOk();
    $home->assertSee('https://fonts.bunny.net/css?family=newsreader:400,500,600,700|plus-jakarta-sans:400,500,600,700,800&display=swap');
    $home->assertSee("--font-heading: 'Newsreader'", false);
    $home->assertSee("--font-body: 'Plus Jakarta Sans'", false);
    $home->assertSee('--font-size-base: 17px;', false);

    $booking = $this->get('/agendamento-online');
    $booking->assertOk();
    $booking->assertSee("--font-heading: 'Newsreader'", false);
    $booking->assertSee("--font-body: 'Plus Jakarta Sans'", false);
});
