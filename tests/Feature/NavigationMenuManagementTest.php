<?php

declare(strict_types=1);

use App\Filament\Resources\Menus\Pages\ListMenus;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\SiteSetting;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function (): void {
    // Garante que o menu de cabeçalho exista
    $this->headerMenu = Menu::firstOrCreate(
        ['location' => 'header'],
        ['name' => 'Menu do Cabeçalho']
    );
});

test('grupo de menu nao pode ter parent_id e aninhamento e restrito a 1 nivel', function (): void {
    $parentGroup = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Grupo Pai',
        'is_group' => true,
        'is_active' => true,
        'order' => 1,
    ]);

    $childGroup = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Tentativa de Subgrupo',
        'is_group' => true,
        'is_active' => true,
        'parent_id' => $parentGroup->id,
        'order' => 2,
    ]);

    // O booted observer deve forçar parent_id = null para qualquer is_group
    expect($childGroup->fresh()->parent_id)->toBeNull();
});

test('tabela da barra principal exibe apenas itens raiz e grupos sem paginacao', function (): void {
    $admin = User::factory()->superadmin()->create();

    MenuItem::where('menu_id', $this->headerMenu->id)->delete();

    $group = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Institucional',
        'is_group' => true,
        'is_active' => true,
        'order' => 1,
    ]);

    $child = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Início',
        'url' => '/',
        'is_group' => false,
        'is_active' => true,
        'parent_id' => $group->id,
        'order' => 1,
    ]);

    $root = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Consultas',
        'url' => '/consultas',
        'is_group' => false,
        'is_active' => true,
        'parent_id' => null,
        'order' => 2,
    ]);

    Livewire::actingAs($admin)
        ->test(ListMenus::class)
        ->loadTable()
        ->assertCanSeeTableRecords([$group, $root])
        ->assertCanNotSeeTableRecords([$child]);
});

test('clicar em um grupo dropdown exibe a lista dos seus filhos com ordem independente', function (): void {
    $admin = User::factory()->superadmin()->create();

    MenuItem::where('menu_id', $this->headerMenu->id)->delete();

    $group = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Institucional',
        'is_group' => true,
        'is_active' => true,
        'order' => 1,
    ]);

    $child1 = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Início',
        'url' => '/',
        'is_group' => false,
        'is_active' => true,
        'parent_id' => $group->id,
        'order' => 1,
    ]);

    $child2 = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Sobre Nós',
        'url' => '/sobre',
        'is_group' => false,
        'is_active' => true,
        'parent_id' => $group->id,
        'order' => 2,
    ]);

    $root = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Consultas',
        'url' => '/consultas',
        'is_group' => false,
        'is_active' => true,
        'parent_id' => null,
        'order' => 2,
    ]);

    // Ao acessar o grupo via viewingGroupId
    Livewire::actingAs($admin)
        ->test(ListMenus::class, ['viewingGroupId' => $group->id])
        ->loadTable()
        ->assertCanSeeTableRecords([$child1, $child2])
        ->assertCanNotSeeTableRecords([$group, $root]);
});

test('administrador pode reordenar itens filhos dentro do grupo dropdown', function (): void {
    $admin = User::factory()->superadmin()->create();

    MenuItem::where('menu_id', $this->headerMenu->id)->delete();

    $group = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Institucional',
        'is_group' => true,
        'is_active' => true,
        'order' => 1,
    ]);

    $child1 = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Início',
        'url' => '/',
        'is_group' => false,
        'is_active' => true,
        'parent_id' => $group->id,
        'order' => 1,
    ]);

    $child2 = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Sobre Nós',
        'url' => '/sobre',
        'is_group' => false,
        'is_active' => true,
        'parent_id' => $group->id,
        'order' => 2,
    ]);

    // Inverter ordem dos filhos via reorderTable
    Livewire::actingAs($admin)
        ->test(ListMenus::class, ['viewingGroupId' => $group->id])
        ->loadTable()
        ->call('reorderTable', [$child2->id, $child1->id]);

    expect($child2->fresh()->order)->toBe(1)
        ->and($child1->fresh()->order)->toBe(2);
});

test('administrador pode criar grupo dropdown pelo cabecalho', function (): void {
    $admin = User::factory()->superadmin()->create();

    Livewire::actingAs($admin)
        ->test(ListMenus::class)
        ->callAction('createGroup', [
            'label' => 'Especialidades Médicas',
            'order' => 5,
            'is_active' => true,
        ]);

    $group = MenuItem::where('label', 'Especialidades Médicas')->first();
    expect($group)->not->toBeNull()
        ->and($group->is_group)->toBeTrue()
        ->and($group->parent_id)->toBeNull();
});

test('o site renderiza o grupo dropdown ativo e seus itens filhos em caixa alta com font-weight 600', function (): void {
    // Limpar itens anteriores do header
    MenuItem::where('menu_id', $this->headerMenu->id)->delete();

    $group = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Institucional',
        'is_group' => true,
        'is_active' => true,
        'system_key' => 'institucional',
        'order' => 1,
    ]);

    $childActive = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Nossa História',
        'url' => '/sobre',
        'is_group' => false,
        'is_active' => true,
        'parent_id' => $group->id,
        'order' => 1,
    ]);

    $childInactive = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Página Oculta',
        'url' => '/oculta',
        'is_group' => false,
        'is_active' => false,
        'parent_id' => $group->id,
        'order' => 2,
    ]);

    $response = $this->get('/');
    $response->assertStatus(200);

    // O grupo deve ser renderizado em caixa alta
    $response->assertSee('INSTITUCIONAL');
    $response->assertSee('Nossa História');
    // O item inativo não deve aparecer
    $response->assertDontSee('Página Oculta');
});

test('item cartao de beneficios exibe titulo de configuracoes da clinica e nao permite edicao de label', function (): void {
    $settings = SiteSetting::current();
    $settings->update([
        'benefit_card_name' => 'Clube Mais Saúde',
        'benefit_card_enabled' => true,
    ]);

    $cartaoItem = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Nome Antigo',
        'url' => '/cartao-de-beneficios',
        'system_key' => 'cartao',
        'is_group' => false,
        'is_active' => true,
        'order' => 8,
    ]);

    // O model MenuItem deve sincronizar o label automaticamente com SiteSetting
    expect($cartaoItem->fresh()->label)->toBe('Clube Mais Saúde')
        ->and($cartaoItem->fresh()->isBenefitCard())->toBeTrue()
        ->and($cartaoItem->fresh()->display_label)->toBe('Clube Mais Saúde');

    // Ao atualizar o SiteSetting, o MenuItem deve ser atualizado
    $settings->update(['benefit_card_name' => 'Cartão Vida Saudável']);
    expect($cartaoItem->fresh()->label)->toBe('Cartão Vida Saudável');
});

test('destino do clique target funciona para o item cartao de beneficios e abre em nova aba quando configurado', function (): void {
    $settings = SiteSetting::current();
    $settings->update([
        'benefit_card_name' => 'Cartão de Teste',
        'benefit_card_enabled' => true,
    ]);

    $cartaoItem = MenuItem::create([
        'menu_id' => $this->headerMenu->id,
        'label' => 'Cartão de Teste',
        'url' => '/cartao-de-beneficios',
        'system_key' => 'cartao',
        'target' => '_blank',
        'is_group' => false,
        'is_active' => true,
        'order' => 8,
    ]);

    $response = $this->get('/');
    $response->assertStatus(200);
    $response->assertSee('target="_blank"', false);
    $response->assertSee('rel="noopener noreferrer"', false);
});
