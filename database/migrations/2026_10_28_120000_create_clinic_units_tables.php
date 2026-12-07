<?php

declare(strict_types=1);

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinic_units', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('address_full');
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->text('opening_hours')->nullable();
            $table->string('maps_url')->nullable();
            $table->text('maps_iframe')->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('clinic_unit_professional', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('clinic_unit_id')->constrained('clinic_units')->cascadeOnDelete();
            $table->foreignId('professional_id')->constrained('professionals')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['clinic_unit_id', 'professional_id']);
        });

        Schema::table('appointments', function (Blueprint $table): void {
            $table->foreignId('clinic_unit_id')->nullable()->after('convenio_name')->constrained('clinic_units')->nullOnDelete();
            $table->string('clinic_unit_name')->nullable()->after('clinic_unit_id');
        });

        Schema::table('site_settings', function (Blueprint $table): void {
            $table->boolean('units_enabled')->default(true)->after('convenios_enabled');
        });

        if (Schema::hasTable('permissions') && Schema::hasTable('roles')) {
            $permissions = [
                [
                    'name' => 'Visualizar Unidades da Clínica',
                    'slug' => 'units.view',
                    'module' => 'Conteúdo Institucional',
                    'description' => 'Permite visualizar as unidades cadastradas da clínica.',
                ],
                [
                    'name' => 'Cadastrar Unidade da Clínica',
                    'slug' => 'units.create',
                    'module' => 'Conteúdo Institucional',
                    'description' => 'Permite cadastrar novas unidades da clínica.',
                ],
                [
                    'name' => 'Editar Unidade da Clínica',
                    'slug' => 'units.edit',
                    'module' => 'Conteúdo Institucional',
                    'description' => 'Permite editar endereço, contatos e configurações da unidade.',
                ],
                [
                    'name' => 'Excluir Unidade da Clínica',
                    'slug' => 'units.delete',
                    'module' => 'Conteúdo Institucional',
                    'description' => 'Permite excluir unidades da clínica.',
                ],
            ];

            $createdPermissions = [];
            foreach ($permissions as $permData) {
                $createdPermissions[$permData['slug']] = Permission::firstOrCreate(
                    ['slug' => $permData['slug']],
                    $permData
                );
            }

            $adminRole = Role::where('slug', 'admin')->first();
            if ($adminRole) {
                $adminRole->permissions()->syncWithoutDetaching(
                    collect($createdPermissions)->pluck('id')->toArray()
                );
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('permissions')) {
            Permission::whereIn('slug', ['units.view', 'units.create', 'units.edit', 'units.delete'])->delete();
        }

        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn('units_enabled');
        });

        Schema::table('appointments', function (Blueprint $table): void {
            $table->dropForeign(['clinic_unit_id']);
            $table->dropColumn(['clinic_unit_id', 'clinic_unit_name']);
        });

        Schema::dropIfExists('clinic_unit_professional');
        Schema::dropIfExists('clinic_units');
    }
};
