<?php

declare(strict_types=1);

use App\Models\Consultation;
use App\Models\MedicalSpecialty;
use App\Models\User;

test('seção de especialidades médicas no painel administrativo carrega com sucesso para admin', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/medical-specialties')
        ->assertSuccessful();

    $this->actingAs($admin)
        ->get('/admin/medical-specialties/create')
        ->assertSuccessful();
});

test('página de criação e listagem de consultas médicas carrega com sucesso no painel', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/consultations')
        ->assertSuccessful();

    $this->actingAs($admin)
        ->get('/admin/consultations/create')
        ->assertSuccessful();
});

test('cadastrar consulta médica salva automaticamente a especialidade em medical_specialties', function () {
    $consultation = Consultation::create([
        'title' => 'Consulta Reumatologia',
        'specialty' => 'Reumatologia Avançada',
        'slug' => 'consulta/reumatologia-avancada',
        'price' => 150.00,
        'order' => 1,
    ]);

    expect(MedicalSpecialty::where('name', 'Reumatologia Avançada')->exists())->toBeTrue();
});

test('especialidade cadastrada previamente fica disponível no pool de especialidades', function () {
    MedicalSpecialty::firstOrCreate([
        'name' => 'Alergologia e Imunologia',
        'slug' => 'alergologia-e-imunologia',
    ]);

    $specialties = MedicalSpecialty::pluck('name')->toArray();
    expect($specialties)->toContain('Alergologia e Imunologia');
});
