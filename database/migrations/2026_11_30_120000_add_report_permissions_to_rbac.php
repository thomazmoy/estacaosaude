<?php

declare(strict_types=1);

use App\Models\Permission;
use App\Models\Role;
use App\Support\ReportPermissions;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        foreach (ReportPermissions::definitions() as $definition) {
            Permission::firstOrCreate(['slug' => $definition['slug']], $definition);
        }

        $adminRole = Role::where('slug', 'admin')->first();
        $adminRole?->permissions()->syncWithoutDetaching(
            Permission::whereIn('slug', ReportPermissions::slugs())->pluck('id')->all()
        );

        $financeRole = Role::where('slug', 'financeiro')->first();
        $financeRole?->permissions()->syncWithoutDetaching(
            Permission::whereIn('slug', ReportPermissions::financeRoleSlugs())->pluck('id')->all()
        );

        $receptionRole = Role::where('slug', 'recepcao')->first();
        $receptionRole?->permissions()->syncWithoutDetaching(
            Permission::whereIn('slug', ReportPermissions::receptionSlugs())->pluck('id')->all()
        );

        $doctorRole = Role::where('slug', 'medico')->first();
        $doctorRole?->permissions()->syncWithoutDetaching(
            Permission::whereIn('slug', ReportPermissions::doctorSlugs())->pluck('id')->all()
        );
    }

    public function down(): void
    {
        Permission::whereIn('slug', ReportPermissions::slugs())->delete();
    }
};
