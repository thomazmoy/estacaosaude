<?php

declare(strict_types=1);

use App\Models\Dentistry;
use App\Models\Redirect;
use App\Models\SiteSetting;
use Database\Seeders\DentistriesSeeder;

beforeEach(function (): void {
    SiteSetting::current()->update([
        'clinic_name' => 'Clínica Base de Testes',
        'turnstile_enabled' => false,
    ]);
});

test('seeder de odontologia cadastra os 8 procedimentos com SEO e estrutura de conversão', function (): void {
    $this->seed(DentistriesSeeder::class);

    $expectedProcedures = [
        'Clareamento Dental',
        'Facetas e Lentes de Contato Dental',
        'Implantes Dentários',
        'Aparelhos Ortodônticos',
        'Tratamento de Canal',
        'Extração Dentária',
        'Limpeza Dental',
        'Prótese Dentária',
    ];

    expect(Dentistry::count())->toBe(8);

    foreach ($expectedProcedures as $title) {
        $procedure = Dentistry::where('title', $title)->first();
        expect($procedure)->not->toBeNull()
            ->and($procedure->slug)->toStartWith('odontologia/')
            ->and($procedure->summary)->not->toBeEmpty()
            ->and($procedure->content)->toContain($title)
            ->and($procedure->content)->toContain('Principais condições tratadas pelo '.$title)
            ->and($procedure->content)->toContain('Por que agendar seu '.$title)
            ->and($procedure->price)->not->toBeNull()
            ->and($procedure->original_price)->not->toBeNull()
            ->and($procedure->meta_title)->toContain($title)
            ->and($procedure->meta_description)->toContain($title);

        $response = $this->get('/'.$procedure->slug);
        $response->assertStatus(200);
        $response->assertSee($title);
    }

    // Verifica se os redirecionamentos 301 de URLs legadas foram registrados
    $legacyRedirect = Redirect::where('from_path', 'odontologia/limpeza-dental-profilaxia')->first();
    expect($legacyRedirect)->not->toBeNull()
        ->and($legacyRedirect->to_path)->toBe('odontologia/limpeza-dental')
        ->and($legacyRedirect->status_code)->toBe(301);
});
