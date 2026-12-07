<?php

declare(strict_types=1);

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $permissions = [
            [
                'name' => 'Visualizar Clientes / Pacientes',
                'slug' => 'clients.view',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite visualizar a lista e as fichas de cadastro dos clientes/pacientes.',
            ],
            [
                'name' => 'Cadastrar Cliente / Paciente',
                'slug' => 'clients.create',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite cadastrar novos clientes e pacientes na clínica.',
            ],
            [
                'name' => 'Editar Cliente / Paciente',
                'slug' => 'clients.edit',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite alterar dados cadastrais, contato, endereço e ficha de saúde do cliente.',
            ],
            [
                'name' => 'Excluir Cliente / Paciente',
                'slug' => 'clients.delete',
                'module' => 'Agenda & Atendimentos',
                'description' => 'Permite remover o cadastro do cliente/paciente.',
            ],
        ];

        $createdPermissions = [];
        foreach ($permissions as $permData) {
            $createdPermissions[$permData['slug']] = Permission::firstOrCreate(
                ['slug' => $permData['slug']],
                $permData
            );
        }

        // Vincula permissões ao Admin (todas)
        $adminRole = Role::where('slug', 'admin')->first();
        if ($adminRole) {
            $adminRole->permissions()->syncWithoutDetaching(
                collect($createdPermissions)->pluck('id')->toArray()
            );
        }

        // Vincula permissões à Recepção (view, create, edit)
        $receptionRole = Role::where('slug', 'recepcao')->first();
        if ($receptionRole) {
            $receptionRole->permissions()->syncWithoutDetaching([
                $createdPermissions['clients.view']->id,
                $createdPermissions['clients.create']->id,
                $createdPermissions['clients.edit']->id,
            ]);
        }

        // Vincula permissão de visualização ao Médico (view)
        $doctorRole = Role::where('slug', 'medico')->first();
        if ($doctorRole) {
            $doctorRole->permissions()->syncWithoutDetaching([
                $createdPermissions['clients.view']->id,
            ]);
        }
    }

    public function down(): void
    {
        $slugs = ['clients.view', 'clients.create', 'clients.edit', 'clients.delete'];
        Permission::whereIn('slug', $slugs)->delete();
    }
};
