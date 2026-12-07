<?php

declare(strict_types=1);

use App\Enums\AppointmentStatus;
use App\Enums\AttendanceCategory;
use App\Enums\AttendanceType;
use App\Filament\Resources\Clients\Pages\CreateClient;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Professional;
use App\Models\TeamMember;
use App\Models\User;
use App\Policies\ClientPolicy;
use Livewire\Livewire;

test('visitante não autenticado não acessa listagem de clientes e é redirecionado para login', function (): void {
    $response = $this->get('/admin/clients');

    $response->assertRedirect('/admin/login');
});

test('usuário admin autenticado consegue acessar a listagem de clientes', function (): void {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/clients')
        ->assertSuccessful();
});

test('usuário recepção autenticado consegue acessar a listagem e página de novo cliente', function (): void {
    $reception = User::factory()->reception()->create();

    $this->actingAs($reception)
        ->get('/admin/clients')
        ->assertSuccessful();

    $this->actingAs($reception)
        ->get('/admin/clients/create')
        ->assertSuccessful();
});

test('usuário editor não tem permissão para acessar clientes', function (): void {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->get('/admin/clients')
        ->assertForbidden();
});

test('client policy autoriza adequadamente por perfil', function (): void {
    $admin = User::factory()->admin()->create();
    $reception = User::factory()->reception()->create();
    $editor = User::factory()->editor()->create();
    $client = Client::factory()->create();

    $policy = new ClientPolicy;

    // Admin pode tudo
    expect($policy->viewAny($admin))->toBeTrue()
        ->and($policy->create($admin))->toBeTrue()
        ->and($policy->update($admin, $client))->toBeTrue()
        ->and($policy->delete($admin, $client))->toBeTrue();

    // Recepção pode visualizar, criar e editar, mas não excluir
    expect($policy->viewAny($reception))->toBeTrue()
        ->and($policy->create($reception))->toBeTrue()
        ->and($policy->update($reception, $client))->toBeTrue()
        ->and($policy->delete($reception, $client))->toBeFalse();

    // Editor não pode nada
    expect($policy->viewAny($editor))->toBeFalse()
        ->and($policy->create($editor))->toBeFalse()
        ->and($policy->update($editor, $client))->toBeFalse()
        ->and($policy->delete($editor, $client))->toBeFalse();
});

test('cliente possui relacionamentos, accessors e cálculo de idade funcionando', function (): void {
    $client = Client::factory()->create([
        'name' => 'Carlos Pereira',
        'cpf' => '12345678901',
        'phone' => '11987654321',
        'birth_date' => now()->subYears(30)->format('Y-m-d'),
    ]);

    expect($client->formatted_cpf)->toBe('123.456.789-01')
        ->and($client->formatted_phone)->toBe('(11) 98765-4321')
        ->and($client->whatsapp_url)->toBe('https://wa.me/5511987654321')
        ->and($client->age)->toBe(30);
});

test('agendamento pode ser vinculado a um cliente', function (): void {
    $client = Client::factory()->create();

    $member = TeamMember::create([
        'name' => 'Dr. Teste Agendamento',
        'slug' => 'equipe/dr-teste-agendamento',
        'role_title' => 'Cardiologista',
        'is_active' => true,
    ]);

    $prof = Professional::create([
        'team_member_id' => $member->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => 1,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => '2026-10-01',
        'end_date' => '2026-12-31',
        'start_time' => '08:00',
        'end_time' => '18:00',
        'slot_minutes' => 30,
        'days_of_week' => [1, 2, 3, 4, 5],
        'is_active' => true,
    ]);

    $appointment = Appointment::create([
        'client_id' => $client->id,
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => 1,
        'patient_name' => $client->name,
        'patient_phone' => $client->phone,
        'patient_email' => $client->email ?? 'paciente@teste.com',
        'starts_at' => now()->addDay()->setHour(10)->setMinute(0),
        'ends_at' => now()->addDay()->setHour(10)->setMinute(30),
        'status' => AppointmentStatus::Confirmed,
        'cancel_token_hash' => hash('sha256', 'test-token'),
        'consent_at' => now(),
        'consent_text' => 'Consentimento teste',
        'ip_hash' => hash('sha256', '127.0.0.1'),
    ]);

    expect($appointment->client)->not->toBeNull()
        ->and($appointment->client->id)->toBe($client->id)
        ->and($client->appointments)->toHaveCount(1);
});

test('formulário de clientes permite cadastrar nome social, estrangeiro com passaporte, como nos conheceu e responsáveis', function (): void {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $test = Livewire::test(CreateClient::class)
        ->fillForm([
            'is_foreign' => true,
        ]);

    $rgField = $test->instance()->form->getComponent('rg');
    expect($rgField->getLabel())->toBe('RG / Documento / Passaporte');

    $test->fillForm([
        'name' => 'Maria de Lourdes Santos',
        'social_name' => 'Malu Santos',
        'is_foreign' => true,
        'rg' => 'PASSPORT-XY123456',
        'birth_date' => '1995-05-20',
        'gender' => 'female',
        'referral_source' => 'Indicação de familiar',
        'phone' => '(11) 98888-7777',
        'email' => 'malu@exemplo.com',
        'is_active' => true,
        'guardians' => [
            [
                'name' => 'Roberto Santos',
                'relationship' => 'Pai',
                'phone' => '(11) 97777-6666',
                'is_legal' => true,
                'is_financial' => true,
            ],
        ],
    ])
        ->call('create');

    $test->assertHasNoFormErrors();

    $client = Client::where('email', 'malu@exemplo.com')->first();
    expect($client)->not->toBeNull()
        ->and($client->social_name)->toBe('Malu Santos')
        ->and($client->is_foreign)->toBeTrue()
        ->and($client->rg)->toBe('PASSPORT-XY123456')
        ->and($client->referral_source)->toBe('Indicação de familiar')
        ->and($client->guardians)->toBeArray()
        ->and($client->guardians[0]['name'])->toBe('Roberto Santos')
        ->and($client->guardians[0]['relationship'])->toBe('Pai')
        ->and($client->guardians[0]['is_legal'])->toBeTrue();
});
