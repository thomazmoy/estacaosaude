<?php

declare(strict_types=1);

use App\Enums\ContactMessageStatus;
use App\Filament\Resources\ContactMessages\Pages\ListContactMessages;
use App\Models\ContactMessage;
use App\Models\User;
use Livewire\Livewire;

test('administrador consegue acessar a listagem de mensagens em modo tabela e kanban', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/contact-messages')
        ->assertSuccessful();

    $this->actingAs($admin)
        ->get('/admin/contact-messages?view=kanban')
        ->assertSuccessful()
        ->assertSee('Contato do Site')
        ->assertSee('Novas Mensagens')
        ->assertSee('Em Contato')
        ->assertSee('Finalizadas')
        ->assertSee('Canceladas');
});

test('componente ListContactMessages permite alternar entre modo tabela e modo kanban', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(ListContactMessages::class)
        ->assertSet('viewMode', 'table')
        ->callAction('toggleViewMode')
        ->assertSet('viewMode', 'kanban')
        ->callAction('toggleViewMode')
        ->assertSet('viewMode', 'table');
});

test('getKanbanData de mensagens organiza registros nas 4 colunas corretas de ContactMessageStatus', function () {
    $admin = User::factory()->admin()->create();

    $msgNew = ContactMessage::create([
        'name' => 'Mensagem Nova',
        'email' => 'nova@mensagem.com',
        'phone' => '(91) 91111-0001',
        'subject' => 'Dúvida sobre exames',
        'message' => 'Gostaria de saber os valores',
        'status' => ContactMessageStatus::New,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => 'hash_1',
    ]);

    $msgContacted = ContactMessage::create([
        'name' => 'Mensagem Contatada',
        'email' => 'contato@mensagem.com',
        'phone' => '(91) 91111-0002',
        'subject' => 'Horário de atendimento',
        'message' => 'Qual o horário do sábado?',
        'status' => ContactMessageStatus::Contacted,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => 'hash_2',
    ]);

    $msgFinished = ContactMessage::create([
        'name' => 'Mensagem Finalizada',
        'email' => 'finalizada@mensagem.com',
        'phone' => '(91) 91111-0003',
        'subject' => 'Elogio',
        'message' => 'Excelente atendimento',
        'status' => ContactMessageStatus::Finished,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => 'hash_3',
    ]);

    $msgCancelled = ContactMessage::create([
        'name' => 'Mensagem Cancelada',
        'email' => 'cancelada@mensagem.com',
        'phone' => '(91) 91111-0004',
        'subject' => 'Cancelamento',
        'message' => 'Desconsidere meu contato',
        'status' => ContactMessageStatus::Cancelled,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => 'hash_4',
    ]);

    $component = Livewire::actingAs($admin)
        ->test(ListContactMessages::class)
        ->set('viewMode', 'kanban');

    /** @var ListContactMessages $instance */
    $instance = $component->instance();
    $kanbanData = $instance->getKanbanData();

    expect($kanbanData)->toHaveKeys([
        ContactMessageStatus::New->value,
        ContactMessageStatus::Contacted->value,
        ContactMessageStatus::Finished->value,
        ContactMessageStatus::Cancelled->value,
    ]);

    $newIds = collect($kanbanData[ContactMessageStatus::New->value]['items'])->pluck('id');
    $contactedIds = collect($kanbanData[ContactMessageStatus::Contacted->value]['items'])->pluck('id');
    $finishedIds = collect($kanbanData[ContactMessageStatus::Finished->value]['items'])->pluck('id');
    $cancelledIds = collect($kanbanData[ContactMessageStatus::Cancelled->value]['items'])->pluck('id');

    expect($newIds)->toContain($msgNew->id)
        ->and($contactedIds)->toContain($msgContacted->id)
        ->and($finishedIds)->toContain($msgFinished->id)
        ->and($cancelledIds)->toContain($msgCancelled->id);
});

test('card do kanban de mensagens pode ser movido entre todos os 4 status via updateMessageStatus', function () {
    $admin = User::factory()->admin()->create();

    $msg = ContactMessage::create([
        'name' => 'Roberto Mensagem Move',
        'email' => 'roberto@move.com',
        'phone' => '(91) 92222-3333',
        'subject' => 'Consulta',
        'message' => 'Gostaria de agendar',
        'status' => ContactMessageStatus::New,
        'is_read' => false,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => 'hash_move',
    ]);

    $component = Livewire::actingAs($admin)
        ->test(ListContactMessages::class)
        ->set('viewMode', 'kanban');

    // 1. Move para Em Contato (deve marcar is_read como true)
    $component->call('updateMessageStatus', $msg->id, 'contacted');
    expect($msg->fresh()->status)->toBe(ContactMessageStatus::Contacted)
        ->and($msg->fresh()->is_read)->toBeTrue();

    // 2. Move para Finalizado
    $component->call('updateMessageStatus', $msg->id, 'finished');
    expect($msg->fresh()->status)->toBe(ContactMessageStatus::Finished);

    // 3. Move para Cancelado
    $component->call('updateMessageStatus', $msg->id, 'cancelled');
    expect($msg->fresh()->status)->toBe(ContactMessageStatus::Cancelled);

    // 4. Move de volta para Novo
    $component->call('updateMessageStatus', $msg->id, 'new');
    expect($msg->fresh()->status)->toBe(ContactMessageStatus::New);
});

test('busca no modo kanban de mensagens filtra cards reativamente', function () {
    $admin = User::factory()->admin()->create();

    $msg1 = ContactMessage::create([
        'name' => 'Luciana Mensagem Específica',
        'email' => 'luciana@especifica.com',
        'phone' => '(91) 95555-6666',
        'subject' => 'Exame de Sangue',
        'message' => 'Orçamento de hemograma',
        'status' => ContactMessageStatus::New,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => 'hash_b1',
    ]);

    $msg2 = ContactMessage::create([
        'name' => 'Marcos Outro Remetente',
        'email' => 'marcos@outro.com',
        'phone' => '(91) 97777-8888',
        'subject' => 'Dentista',
        'message' => 'Clareamento dental',
        'status' => ContactMessageStatus::New,
        'consent_at' => now(),
        'consent_text' => 'Aceito',
        'ip_hash' => 'hash_b2',
    ]);

    $component = Livewire::actingAs($admin)
        ->test(ListContactMessages::class)
        ->set('viewMode', 'kanban')
        ->set('kanbanSearch', 'Luciana Mensagem');

    /** @var ListContactMessages $instance */
    $instance = $component->instance();
    $kanbanData = $instance->getKanbanData();

    $newNames = collect($kanbanData[ContactMessageStatus::New->value]['items'])->pluck('name');

    expect($newNames)->toContain('Luciana Mensagem Específica')
        ->and($newNames)->not->toContain('Marcos Outro Remetente');
});
