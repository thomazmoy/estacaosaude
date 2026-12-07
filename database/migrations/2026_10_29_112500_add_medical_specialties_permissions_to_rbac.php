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
                'name' => 'Visualizar Especialidades Médicas',
                'slug' => 'medical_specialties.view',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite visualizar o catálogo de especialidades médicas da clínica.',
            ],
            [
                'name' => 'Cadastrar Especialidade Médica',
                'slug' => 'medical_specialties.create',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite cadastrar novas especialidades médicas no catálogo.',
            ],
            [
                'name' => 'Editar Especialidade Médica',
                'slug' => 'medical_specialties.edit',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite alterar o nome, slug e configurações da especialidade.',
            ],
            [
                'name' => 'Excluir Especialidade Médica',
                'slug' => 'medical_specialties.delete',
                'module' => 'Serviços & Procedimentos',
                'description' => 'Permite remover uma especialidade médica do catálogo.',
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
            $adminRole->permissions()->syncWithoutDetaching([
                $createdPermissions['medical_specialties.view']->id,
                $createdPermissions['medical_specialties.create']->id,
                $createdPermissions['medical_specialties.edit']->id,
                $createdPermissions['medical_specialties.delete']->id,
            ]);
        }
    }

    public function down(): void
    {
        $slugs = [
            'medical_specialties.view',
            'medical_specialties.create',
            'medical_specialties.edit',
            'medical_specialties.delete',
        ];

        Permission::whereIn('slug', $slugs)->delete();
    }
};
