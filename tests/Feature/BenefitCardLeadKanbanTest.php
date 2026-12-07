<?php

declare(strict_types=1);

use App\Enums\BenefitLeadStatus;
use App\Filament\Resources\BenefitCardLeads\Pages\ListBenefitCardLeads;
use App\Models\BenefitCardLead;
use App\Models\BenefitCardPlan;
use App\Models\User;
use Livewire\Livewire;

test('administrador consegue acessar a listagem de leads do cartão em modo tabela e kanban', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/benefit-card-leads')
        ->assertSuccessful();

    $this->actingAs($admin)
        ->get('/admin/benefit-card-leads?view=kanban')
        ->assertSuccessful()
        ->assertSee('Quadro Kanban de Leads do Cartão de Benefícios')
        ->assertSee('Novos Leads')
        ->assertSee('Em Contato')
        ->assertSee('Adesão Concluída')
        ->assertSee('Cancelado / Sem Interesse');
});

test('componente ListBenefitCardLeads permite alternar entre modo tabela e modo kanban', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(ListBenefitCardLeads::class)
        ->assertSet('viewMode', 'table')
        ->callAction('toggleViewMode')
        ->assertSet('viewMode', 'kanban')
        ->callAction('toggleViewMode')
        ->assertSet('viewMode', 'table');
});

test('getKanbanData de leads organiza registros nas 4 colunas corretas de BenefitLeadStatus', function () {
    $admin = User::factory()->admin()->create();

    $plan = BenefitCardPlan::create([
        'title' => 'Plano Família Ouro',
        'slug' => 'plano-familia-ouro',
        'description' => 'Plano completo',
        'monthly_price' => 79.90,
        'features' => ['Consultas com desconto', 'Exames prioritários'],
        'is_active' => true,
    ]);

    $leadNew = BenefitCardLead::create([
        'plan_id' => $plan->id,
        'name' => 'Lead Novo Teste',
        'phone' => '(91) 98888-1111',
        'email' => 'novo@lead.com',
        'status' => BenefitLeadStatus::New,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => 'ip_hash_1',
    ]);

    $leadContacted = BenefitCardLead::create([
        'plan_id' => $plan->id,
        'name' => 'Lead Contatado Teste',
        'phone' => '(91) 98888-2222',
        'email' => 'contato@lead.com',
        'status' => BenefitLeadStatus::Contacted,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => 'ip_hash_2',
    ]);

    $leadConverted = BenefitCardLead::create([
        'plan_id' => $plan->id,
        'name' => 'Lead Concluído Teste',
        'phone' => '(91) 98888-3333',
        'email' => 'concluido@lead.com',
        'status' => BenefitLeadStatus::Converted,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => 'ip_hash_3',
    ]);

    $leadCancelled = BenefitCardLead::create([
        'plan_id' => $plan->id,
        'name' => 'Lead Cancelado Teste',
        'phone' => '(91) 98888-4444',
        'email' => 'cancelado@lead.com',
        'status' => BenefitLeadStatus::Cancelled,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => 'ip_hash_4',
    ]);

    $component = Livewire::actingAs($admin)
        ->test(ListBenefitCardLeads::class)
        ->set('viewMode', 'kanban');

    /** @var ListBenefitCardLeads $instance */
    $instance = $component->instance();
    $kanbanData = $instance->getKanbanData();

    expect($kanbanData)->toHaveKeys([
        BenefitLeadStatus::New->value,
        BenefitLeadStatus::Contacted->value,
        BenefitLeadStatus::Converted->value,
        BenefitLeadStatus::Cancelled->value,
    ]);

    $newIds = collect($kanbanData[BenefitLeadStatus::New->value]['items'])->pluck('id');
    $contactedIds = collect($kanbanData[BenefitLeadStatus::Contacted->value]['items'])->pluck('id');
    $convertedIds = collect($kanbanData[BenefitLeadStatus::Converted->value]['items'])->pluck('id');
    $cancelledIds = collect($kanbanData[BenefitLeadStatus::Cancelled->value]['items'])->pluck('id');

    expect($newIds)->toContain($leadNew->id)
        ->and($contactedIds)->toContain($leadContacted->id)
        ->and($convertedIds)->toContain($leadConverted->id)
        ->and($cancelledIds)->toContain($leadCancelled->id);
});

test('card do kanban de leads pode ser movido entre todos os 4 status via updateLeadStatus', function () {
    $admin = User::factory()->admin()->create();

    $lead = BenefitCardLead::create([
        'name' => 'Maria Move Card',
        'phone' => '(91) 97777-8888',
        'email' => 'maria@move.com',
        'status' => BenefitLeadStatus::New,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => 'ip_hash_move',
    ]);

    $component = Livewire::actingAs($admin)
        ->test(ListBenefitCardLeads::class)
        ->set('viewMode', 'kanban');

    // 1. Move para Em Contato
    $component->call('updateLeadStatus', $lead->id, 'contacted');
    expect($lead->fresh()->status)->toBe(BenefitLeadStatus::Contacted);

    // 2. Move para Adesão Concluída
    $component->call('updateLeadStatus', $lead->id, 'converted');
    expect($lead->fresh()->status)->toBe(BenefitLeadStatus::Converted);

    // 3. Move para Cancelado
    $component->call('updateLeadStatus', $lead->id, 'cancelled');
    expect($lead->fresh()->status)->toBe(BenefitLeadStatus::Cancelled);

    // 4. Move de volta para Novo
    $component->call('updateLeadStatus', $lead->id, 'new');
    expect($lead->fresh()->status)->toBe(BenefitLeadStatus::New);
});

test('busca no modo kanban de leads filtra cards reativamente', function () {
    $admin = User::factory()->admin()->create();

    $lead1 = BenefitCardLead::create([
        'name' => 'Carlos Específico Lead',
        'phone' => '(91) 91111-2222',
        'email' => 'carlos@especifico.com',
        'status' => BenefitLeadStatus::New,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => 'ip_1',
    ]);

    $lead2 = BenefitCardLead::create([
        'name' => 'Fernanda Outra Pessoa',
        'phone' => '(91) 93333-4444',
        'email' => 'fernanda@outra.com',
        'status' => BenefitLeadStatus::New,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => 'ip_2',
    ]);

    $component = Livewire::actingAs($admin)
        ->test(ListBenefitCardLeads::class)
        ->set('viewMode', 'kanban')
        ->set('kanbanSearch', 'Carlos Específico');

    /** @var ListBenefitCardLeads $instance */
    $instance = $component->instance();
    $kanbanData = $instance->getKanbanData();

    $newNames = collect($kanbanData[BenefitLeadStatus::New->value]['items'])->pluck('name');

    expect($newNames)->toContain('Carlos Específico Lead')
        ->and($newNames)->not->toContain('Fernanda Outra Pessoa');
});
