<?php

declare(strict_types=1);

use App\Filament\Resources\Roles\Pages\CreateRole;
use App\Filament\Resources\Roles\Pages\EditRole;
use App\Filament\Resources\Roles\Schemas\RoleForm;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Policies\RolePolicy;
use App\Policies\UserPolicy;
use App\Support\FinancePermissions;
use App\Support\ReportPermissions;
use Livewire\Livewire;

test('superadministrador consegue acessar a listagem de perfis de acesso no painel', function () {
    $superadmin = User::factory()->superadmin()->create();

    $this->actingAs($superadmin)
        ->get('/admin/roles')
        ->assertSuccessful();
});

test('administrador comum sem superadmin é proibido de acessar a listagem de perfis', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/roles')
        ->assertForbidden();
});

test('editor de conteúdo é proibido de acessar a listagem de perfis', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->get('/admin/roles')
        ->assertForbidden();
});

test('role policy restringe ações exclusivamente ao superadministrador', function () {
    $superadmin = User::factory()->superadmin()->create();
    $regularAdmin = User::factory()->admin()->create();

    $systemRole = Role::firstOrCreate(
        ['slug' => 'test-system'],
        ['name' => 'Perfil Sistema', 'is_system' => true]
    );

    $customRole = Role::create([
        'name' => 'Perfil Customizado',
        'slug' => 'custom-role-test',
        'is_system' => false,
    ]);

    $policy = new RolePolicy;

    // Superadmin pode visualizar, criar e atualizar
    expect($policy->viewAny($superadmin))->toBeTrue()
        ->and($policy->create($superadmin))->toBeTrue()
        ->and($policy->update($superadmin, $customRole))->toBeTrue();

    // Regular admin NÃO pode
    expect($policy->viewAny($regularAdmin))->toBeFalse()
        ->and($policy->create($regularAdmin))->toBeFalse()
        ->and($policy->update($regularAdmin, $customRole))->toBeFalse();

    // Perfil do sistema NÃO pode ser deletado nem pelo superadmin
    expect($policy->delete($superadmin, $systemRole))->toBeFalse();

    // Perfil customizado PODE ser deletado pelo superadmin
    expect($policy->delete($superadmin, $customRole))->toBeTrue();

    // Regular admin NÃO pode deletar perfil customizado
    expect($policy->delete($regularAdmin, $customRole))->toBeFalse();
});

test('user policy impede exclusão ou alteração desautorizada do superadministrador', function () {
    $superadmin = User::factory()->superadmin()->create();
    $regularAdmin = User::factory()->admin()->create();

    $policy = new UserPolicy;

    // Regular admin não pode alterar o superadmin
    expect($policy->update($regularAdmin, $superadmin))->toBeFalse();

    // Regular admin não pode deletar o superadmin
    expect($policy->delete($regularAdmin, $superadmin))->toBeFalse();

    // Ninguém pode deletar o superadmin
    expect($policy->delete($superadmin, $superadmin))->toBeFalse();
});

test('usuário só tem acesso às funcionalidades com permissão ativa no seu perfil único', function () {
    // Cria perfil de Atendente apenas com permissão de agendamentos
    $atendenteRole = Role::create([
        'name' => 'Atendente Recepção',
        'slug' => 'atendente-recepcao',
        'is_system' => false,
    ]);

    $permAppointments = Permission::where('slug', 'appointments.view')->first();
    $atendenteRole->permissions()->attach($permAppointments->id);

    $user = User::factory()->create([
        'role_id' => $atendenteRole->id,
        'is_superadmin' => false,
    ]);

    // Permissão ativa no perfil
    expect($user->hasPermission('appointments.view'))->toBeTrue();

    // Permissões inativas no perfil
    expect($user->hasPermission('pages.manage'))->toBeFalse();
    expect($user->hasPermission('site_settings.manage'))->toBeFalse();
    expect($user->hasPermission('users.manage'))->toBeFalse();

    // Na requisição HTTP: consegue acessar appointments, mas é bloqueado nas outras
    $this->actingAs($user)
        ->get('/admin/appointments')
        ->assertSuccessful();

    $this->actingAs($user)
        ->get('/admin/pages')
        ->assertForbidden();

    $this->actingAs($user)
        ->get('/admin/manage-site-settings')
        ->assertForbidden();

    $this->actingAs($user)
        ->get('/admin/users')
        ->assertForbidden();
});

test('desativar uma permissão de um perfil bloqueia imediatamente o acesso para seus usuários', function () {
    $customRole = Role::create([
        'name' => 'Gestor Temporário',
        'slug' => 'gestor-temporario',
        'is_system' => false,
    ]);

    $permPages = Permission::where('slug', 'pages.view')->first();
    $customRole->permissions()->attach($permPages->id);

    $user = User::factory()->create([
        'role_id' => $customRole->id,
        'is_superadmin' => false,
    ]);

    // Com permissão ativa: acessa com sucesso
    $this->actingAs($user)
        ->get('/admin/pages')
        ->assertSuccessful();

    // Desativa a permissão do perfil
    $customRole->permissions()->detach($permPages->id);

    // Imediatamente o acesso é bloqueado (403 Forbidden)
    $this->actingAs($user->fresh())
        ->get('/admin/pages')
        ->assertForbidden();
});

test('formulário de perfil salva e sincroniza toggles separados por seção com sucesso', function () {
    $superadmin = User::factory()->superadmin()->create();

    $this->actingAs($superadmin);

    Livewire::test(CreateRole::class)
        ->fillForm([
            'name' => 'Perfil Teste Seções',
            'slug' => 'perfil-teste-secoes',
            'perm_appointments__view' => true,
            'perm_pages__view' => true,
            'perm_users__view' => false,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $role = Role::where('slug', 'perfil-teste-secoes')->first();
    expect($role)->not->toBeNull();
    expect($role->hasPermission('appointments.view'))->toBeTrue();
    expect($role->hasPermission('pages.view'))->toBeTrue();
    expect($role->hasPermission('users.view'))->toBeFalse();

    // Testa edição e desativação
    Livewire::test(EditRole::class, ['record' => $role->id])
        ->assertFormSet([
            'perm_appointments__view' => true,
            'perm_pages__view' => true,
            'perm_users__view' => false,
        ])
        ->fillForm([
            'perm_pages__view' => false,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($role->fresh()->hasPermission('pages.view'))->toBeFalse();
    expect($role->fresh()->hasPermission('appointments.view'))->toBeTrue();
});

test('formulário de perfil salva e sincroniza checkboxes das seções incluindo clientes e especialidades com sucesso', function () {
    $superadmin = User::factory()->superadmin()->create();

    $this->actingAs($superadmin);

    Livewire::test(CreateRole::class)
        ->fillForm([
            'name' => 'Perfil Compacto Checkbox',
            'slug' => 'perfil-compacto-checkbox',
            'is_system' => false,
            'perm_clients__view' => true,
            'perm_clients__create' => true,
            'perm_medical_specialties__view' => true,
            'perm_medical_specialties__create' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $role = Role::where('slug', 'perfil-compacto-checkbox')->first();
    expect($role)->not->toBeNull()
        ->and($role->hasPermission('clients.view'))->toBeTrue()
        ->and($role->hasPermission('clients.create'))->toBeTrue()
        ->and($role->hasPermission('clients.edit'))->toBeFalse()
        ->and($role->hasPermission('medical_specialties.view'))->toBeTrue()
        ->and($role->hasPermission('medical_specialties.create'))->toBeTrue();
});

test('todas as funcionalidades do projeto estão mapeadas no RoleForm getPermissionsStructure', function () {
    $structure = RoleForm::getPermissionsStructure();

    $mappedSlugs = [];
    foreach ($structure as $module) {
        foreach ($module['features'] as $feature) {
            foreach (array_keys($feature['permissions']) as $slug) {
                $mappedSlugs[] = $slug;
            }
        }
    }

    // Garante que clientes e especialidades médicas estão mapeados no formulário
    expect($mappedSlugs)->toContain('clients.view')
        ->and($mappedSlugs)->toContain('clients.create')
        ->and($mappedSlugs)->toContain('clients.edit')
        ->and($mappedSlugs)->toContain('clients.delete')
        ->and($mappedSlugs)->toContain('medical_specialties.view')
        ->and($mappedSlugs)->toContain('medical_specialties.create')
        ->and($mappedSlugs)->toContain('medical_specialties.edit')
        ->and($mappedSlugs)->toContain('medical_specialties.delete');

    // Garante que todas as permissões do módulo Financeiro e de Relatórios estão mapeadas no formulário
    foreach (FinancePermissions::slugs() as $slug) {
        expect($mappedSlugs)->toContain($slug);
    }

    foreach (ReportPermissions::slugs() as $slug) {
        expect($mappedSlugs)->toContain($slug);
    }
});

test('formulário de perfil salva e sincroniza permissões financeiras e de relatórios com sucesso', function () {
    $superadmin = User::factory()->superadmin()->create();

    $this->actingAs($superadmin);

    Livewire::test(CreateRole::class)
        ->fillForm([
            'name' => 'Perfil Financeiro e Relatórios',
            'slug' => 'perfil-financeiro-relatorios',
            'is_system' => false,
            'perm_finance__view' => true,
            'perm_receivables__receive' => true,
            'perm_cash_register__operate' => true,
            'perm_finance_reports__view' => true,
            'perm_reports__view' => true,
            'perm_reports__clinical__view' => true,
            'perm_reports__export' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $role = Role::where('slug', 'perfil-financeiro-relatorios')->first();
    expect($role)->not->toBeNull()
        ->and($role->hasPermission('finance.view'))->toBeTrue()
        ->and($role->hasPermission('receivables.receive'))->toBeTrue()
        ->and($role->hasPermission('cash_register.operate'))->toBeTrue()
        ->and($role->hasPermission('finance_reports.view'))->toBeTrue()
        ->and($role->hasPermission('reports.view'))->toBeTrue()
        ->and($role->hasPermission('reports.clinical.view'))->toBeTrue()
        ->and($role->hasPermission('reports.export'))->toBeTrue()
        ->and($role->hasPermission('payables.delete'))->toBeFalse();

    Livewire::test(EditRole::class, ['record' => $role->id])
        ->assertFormSet([
            'perm_finance__view' => true,
            'perm_reports__clinical__view' => true,
            'perm_payables__delete' => false,
        ])
        ->fillForm([
            'perm_reports__clinical__view' => false,
            'perm_reports__audit__view' => true,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($role->fresh()->hasPermission('reports.clinical.view'))->toBeFalse()
        ->and($role->fresh()->hasPermission('reports.audit.view'))->toBeTrue();
});
