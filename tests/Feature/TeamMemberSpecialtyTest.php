<?php

declare(strict_types=1);

use App\Models\MedicalSpecialty;
use App\Models\TeamMember;
use App\Models\User;

test('cadastrar membro da equipe salva automaticamente a especialidade na tabela medical_specialties', function () {
    $doctor = TeamMember::create([
        'name' => 'Dra. Beatriz Santos',
        'slug' => 'equipe/dra-beatriz-santos',
        'role_title' => 'Endocrinologista Pediátrica',
        'is_active' => true,
    ]);

    expect(MedicalSpecialty::where('name', 'Endocrinologista Pediátrica')->exists())->toBeTrue();
});

test('especialidades salvas ficam disponíveis para seleção em novos cadastros', function () {
    MedicalSpecialty::firstOrCreate([
        'name' => 'Neurologista Clínico',
        'slug' => 'neurologista-clinico',
    ]);

    $allSpecialties = MedicalSpecialty::pluck('name')->toArray();
    expect($allSpecialties)->toContain('Neurologista Clínico');

    $doctor = TeamMember::create([
        'name' => 'Dr. Lucas Viana',
        'slug' => 'equipe/dr-lucas-viana',
        'role_title' => 'Neurologista Clínico',
        'is_active' => true,
    ]);

    expect($doctor->role_title)->toBe('Neurologista Clínico');
});

test('página de listagem e criação de equipe médica no painel carrega com sucesso para admin', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/team-members')
        ->assertSuccessful();

    $this->actingAs($admin)
        ->get('/admin/team-members/create')
        ->assertSuccessful();
});
