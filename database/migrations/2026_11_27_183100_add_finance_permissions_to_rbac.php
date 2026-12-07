<?php

declare(strict_types=1);

use App\Models\Permission;
use App\Models\Role;
use App\Support\FinancePermissions;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        foreach (FinancePermissions::definitions() as $definition) {
            Permission::firstOrCreate(['slug' => $definition['slug']], $definition);
        }

        $financeRole = Role::firstOrCreate(
            ['slug' => 'financeiro'],
            [
                'name' => 'Financeiro',
                'description' => 'Gestão financeira da unidade: recebimentos, despesas, caixa, comissões e relatórios.',
                'is_system' => true,
            ]
        );

        $financeRole->permissions()->syncWithoutDetaching(
            Permission::whereIn('slug', FinancePermissions::financeRoleSlugs())->pluck('id')->all()
        );

        $adminRole = Role::where('slug', 'admin')->first();
        $adminRole?->permissions()->syncWithoutDetaching(
            Permission::whereIn('slug', FinancePermissions::slugs())->pluck('id')->all()
        );

        $receptionRole = Role::where('slug', 'recepcao')->first();
        $receptionRole?->permissions()->syncWithoutDetaching(
            Permission::whereIn('slug', FinancePermissions::receptionSlugs())->pluck('id')->all()
        );
    }

    public function down(): void
    {
        Role::where('slug', 'financeiro')->delete();
        Permission::whereIn('slug', FinancePermissions::slugs())->delete();
    }
};
