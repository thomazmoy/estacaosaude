<?php

declare(strict_types=1);

use App\Enums\AttendanceCategory;
use App\Enums\AttendanceMode;
use App\Enums\AttendanceType;
use App\Enums\PublishStatus;
use App\Models\ClinicUnit;
use App\Models\Consultation;
use App\Models\Convenio;
use App\Models\Professional;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    SiteSetting::current()->update([
        'units_enabled' => true,
        'convenios_enabled' => true,
    ]);
});

function createUnitTeamMember(string $name = 'Dr. Carlos Unidade'): TeamMember
{
    return TeamMember::create([
        'name' => $name,
        'slug' => Str::slug($name).'-'.uniqid(),
        'role_title' => 'Cardiologista',
        'is_active' => true,
    ]);
}

function createUnitConsultation(string $title = 'Cardiologia'): Consultation
{
    return Consultation::create([
        'title' => $title,
        'specialty' => $title,
        'slug' => 'consultas/'.Str::slug($title).'-'.uniqid(),
        'status' => PublishStatus::Published,
        'price' => 220.00,
        'show_price' => true,
    ]);
}

function createUnitProfessional(TeamMember $member, Consultation $consultation, array $overrides = []): Professional
{
    return Professional::create(array_merge([
        'team_member_id' => $member->id,
        'category' => AttendanceCategory::Consultation,
        'bookable_id' => $consultation->id,
        'attendance_mode' => AttendanceMode::Both,
        'attendance_type' => AttendanceType::Duration,
        'start_date' => Carbon::now()->format('Y-m-d'),
        'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '12:00',
        'slot_minutes' => 30,
        'buffer_minutes' => 0,
        'min_notice_hours' => 0,
        'accepts_online' => true,
        'is_active' => true,
    ], $overrides));
}

test('sem unidades cadastradas nao exibe nenhuma referencia a unidades no site nem no agendamento online', function (): void {
    expect(ClinicUnit::hasRegisteredUnits())->toBeFalse();
    expect(ClinicUnit::where('is_headquarters', true)->exists())->toBeTrue();

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertDontSee('Nossas Unidades')
        ->assertDontSee('Conhecer todas as unidades')
        ->assertSee('Ver todos os artigos');

    $this->get(route('sobre'))
        ->assertSuccessful()
        ->assertDontSee('Nossas Unidades');

    $this->get(route('contato'))
        ->assertSuccessful()
        ->assertDontSee('Nossas Unidades');

    $this->get(route('agendamento'))
        ->assertSuccessful()
        ->assertDontSee('Em qual unidade você deseja ser atendido?')
        ->assertSee('1. Selecione a Modalidade:');
});

test('com unidades cadastradas e units_enabled ativo exibe Unidade Matriz e unidades filiais no site e no passo 1 do agendamento online', function (): void {
    SiteSetting::current()->update([
        'address_full' => 'Rua Padre Júlio Maria, 1122 - Icoaraci, Belém - PA',
        'phone' => '(91) 3222-0000',
    ]);

    $unitFilial = ClinicUnit::factory()->create([
        'name' => 'Unidade Ananindeua',
        'address_full' => 'Rod. BR-316, Km 8 - Centro, Ananindeua - PA',
        'order' => 1,
        'is_active' => true,
    ]);

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Nossas Unidades')
        ->assertSee('Unidade Matriz')
        ->assertSee($unitFilial->name)
        ->assertSee('Conhecer todas as unidades')
        ->assertSee('Blog da Saúde')
        ->assertDontSee('Ver todos os artigos');

    $this->get(route('sobre'))
        ->assertSuccessful()
        ->assertSee('Nossas Unidades')
        ->assertSee('Unidade Matriz')
        ->assertSee($unitFilial->name);

    $this->get(route('contato'))
        ->assertSuccessful()
        ->assertSee('Nossas Unidades')
        ->assertSee('Unidade Matriz')
        ->assertSee($unitFilial->name);

    $this->get(route('agendamento'))
        ->assertSuccessful()
        ->assertSee('1. Em qual unidade você deseja ser atendido?')
        ->assertSee('2. Selecione a Modalidade:')
        ->assertSee('Unidade Matriz')
        ->assertSee('Rua Padre Júlio Maria, 1122 - Icoaraci, Belém - PA')
        ->assertSee($unitFilial->name);
});

test('sincroniza configuracoes da clinica com a Unidade Matriz na ordem 1 e impede sua edicao ou exclusao', function (): void {
    $settings = SiteSetting::current();
    $settings->update([
        'address_full' => 'Av. Nazaré, 1000 - Nazaré, Belém - PA',
        'phone' => '(91) 3333-4444',
        'whatsapp' => '5591999998888',
        'opening_hours' => 'Seg a Sex: 07h às 19h',
    ]);

    $filial = ClinicUnit::factory()->create([
        'name' => 'Unidade Filial 1',
    ]);

    $headquarters = ClinicUnit::where('is_headquarters', true)->firstOrFail();

    expect($headquarters->name)->toBe('Unidade Matriz')
        ->and($headquarters->order)->toBe(1)
        ->and($filial->refresh()->order)->toBe(2)
        ->and($headquarters->address_full)->toBe('Av. Nazaré, 1000 - Nazaré, Belém - PA')
        ->and($headquarters->phone)->toBe('(91) 3333-4444')
        ->and($headquarters->whatsapp)->toBe('5591999998888')
        ->and($headquarters->opening_hours)->toBe('Seg a Sex: 07h às 19h')
        ->and($headquarters->is_active)->toBeTrue();

    // Tentar deletar a matriz não deve removê-la do banco
    $headquarters->delete();
    expect(ClinicUnit::where('is_headquarters', true)->exists())->toBeTrue();
});

test('desativar o switch units_enabled oculta toda referencia a unidades no site institucional e no agendamento online', function (): void {
    $unit = ClinicUnit::factory()->create([
        'name' => 'Unidade Filial Sul',
        'address_full' => 'Av. Nazaré, 800 - Nazaré',
        'is_active' => true,
    ]);

    SiteSetting::current()->update([
        'units_enabled' => false,
    ]);

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertDontSee('Nossas Unidades')
        ->assertDontSee('Conhecer todas as unidades')
        ->assertSee('Ver todos os artigos')
        ->assertDontSee($unit->name);

    $this->get(route('sobre'))
        ->assertSuccessful()
        ->assertDontSee('Nossas Unidades')
        ->assertDontSee($unit->name);

    $this->get(route('contato'))
        ->assertSuccessful()
        ->assertDontSee('Nossas Unidades')
        ->assertDontSee($unit->name);

    $this->get(route('agendamento'))
        ->assertSuccessful()
        ->assertDontSee('Em qual unidade você deseja ser atendido?')
        ->assertDontSee($unit->name)
        ->assertSee('1. Selecione a Modalidade:');
});

test('filtra atendimentos, profissionais e convenios por unidade no agendamento online', function (): void {
    $unitA = ClinicUnit::factory()->create(['name' => 'Unidade A', 'is_active' => true]);
    $unitB = ClinicUnit::factory()->create(['name' => 'Unidade B', 'is_active' => true]);

    $convenioA = Convenio::factory()->create(['name' => 'Unimed A', 'is_active' => true]);
    $convenioB = Convenio::factory()->create(['name' => 'Bradesco B', 'is_active' => true]);

    $consultaA = createUnitConsultation('Cardiologia Unidade A');
    $consultaB = createUnitConsultation('Dermatologia Unidade B');

    $docA = createUnitTeamMember('Dr. Médico A');
    $profA = createUnitProfessional($docA, $consultaA);
    $profA->clinicUnits()->attach($unitA->id);
    $profA->convenios()->attach($convenioA->id);

    $docB = createUnitTeamMember('Dra. Médica B');
    $profB = createUnitProfessional($docB, $consultaB, [
        'start_time' => '14:00',
        'end_time' => '18:00',
    ]);
    $profB->clinicUnits()->attach($unitB->id);
    $profB->convenios()->attach($convenioB->id);

    // 1. Convenios filtrados por Unidade A
    $this->getJson(route('agendamento.convenios', ['unit_id' => $unitA->id]))
        ->assertSuccessful()
        ->assertJsonFragment(['name' => 'Unimed A'])
        ->assertJsonMissing(['name' => 'Bradesco B']);

    // 2. Atendimentos filtrados por Unidade A
    $this->getJson(route('agendamento.atendimentos', [
        'categoria' => 'consultation',
        'modalidade' => 'particular',
        'unit_id' => $unitA->id,
    ]))
        ->assertSuccessful()
        ->assertJsonFragment(['id' => $consultaA->id])
        ->assertJsonMissing(['id' => $consultaB->id]);

    // 3. Profissionais filtrados por Unidade B
    $this->getJson(route('agendamento.profissionais', [
        'categoria' => 'consultation',
        'bookable_id' => $consultaB->id,
        'modalidade' => 'particular',
        'unit_id' => $unitB->id,
    ]))
        ->assertSuccessful()
        ->assertJsonFragment(['name' => 'Dra. Médica B'])
        ->assertJsonMissing(['name' => 'Dr. Médico A']);
});

test('exige unit_id no agendamento online quando houver unidades ativas e persiste clinic_unit_id e clinic_unit_name', function (): void {
    $unit = ClinicUnit::factory()->create([
        'name' => 'Unidade Umarizal',
        'address_full' => 'Av. Doca de Souza Franco, 400 - Umarizal',
        'is_active' => true,
    ]);

    $member = createUnitTeamMember('Dr. Henrique');
    $consultation = createUnitConsultation('Ortopedia');
    $prof = createUnitProfessional($member, $consultation);
    $prof->clinicUnits()->attach($unit->id);

    $targetDate = Carbon::now()->next(Carbon::WEDNESDAY)->format('Y-m-d');

    // Sem unit_id falha na validação quando há unidades ativas
    $this->post(route('agendamento.store'), [
        'modalidade' => 'particular',
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'date' => $targetDate,
        'time' => '09:00',
        'patient_name' => 'Fernanda Lima',
        'patient_phone' => '(91) 98888-1111',
        'patient_email' => 'fernanda@exemplo.com',
        'consent' => '1',
    ])->assertSessionHasErrors('unit_id');

    // Com unit_id grava o agendamento com clinic_unit_id e clinic_unit_name
    $response = $this->post(route('agendamento.store'), [
        'unit_id' => $unit->id,
        'modalidade' => 'particular',
        'professional_id' => $prof->id,
        'bookable_type' => 'consultation',
        'bookable_id' => $consultation->id,
        'date' => $targetDate,
        'time' => '09:00',
        'patient_name' => 'Fernanda Lima',
        'patient_phone' => '(91) 98888-1111',
        'patient_email' => 'fernanda@exemplo.com',
        'consent' => '1',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('appointments', [
        'patient_name' => 'Fernanda Lima',
        'clinic_unit_id' => $unit->id,
        'clinic_unit_name' => 'Unidade Umarizal',
    ]);
});
