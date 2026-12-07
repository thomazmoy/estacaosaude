<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Migra dados da tabela partners para convenios caso existam
        if (Schema::hasTable('partners') && Schema::hasTable('convenios')) {
            $partners = DB::table('partners')->get();
            foreach ($partners as $partner) {
                DB::table('convenios')->insert([
                    'name' => $partner->name,
                    'logo_path' => $partner->logo_path,
                    'website_url' => $partner->website_url,
                    'order' => $partner->order ?? 1,
                    'is_active' => (bool) ($partner->is_active ?? true),
                    'created_at' => $partner->created_at ?? now(),
                    'updated_at' => $partner->updated_at ?? now(),
                ]);
            }
        }

        // 2. Renomeia permissões de partners para convenios mantendo integridade com roles
        $permissionRenames = [
            'partners.view' => [
                'name' => 'Visualizar Convênios',
                'slug' => 'convenios.view',
                'description' => 'Permite consultar os convênios cadastrados.',
            ],
            'partners.create' => [
                'name' => 'Cadastrar Convênio',
                'slug' => 'convenios.create',
                'description' => 'Permite cadastrar novos convênios.',
            ],
            'partners.edit' => [
                'name' => 'Editar Convênio',
                'slug' => 'convenios.edit',
                'description' => 'Permite alterar dados, logotipo e status dos convênios.',
            ],
            'partners.delete' => [
                'name' => 'Excluir Convênio',
                'slug' => 'convenios.delete',
                'description' => 'Permite remover convênios.',
            ],
        ];

        foreach ($permissionRenames as $oldSlug => $newData) {
            DB::table('permissions')
                ->where('slug', $oldSlug)
                ->update([
                    'name' => $newData['name'],
                    'slug' => $newData['slug'],
                    'description' => $newData['description'],
                    'updated_at' => now(),
                ]);
        }

        // 3. Drop na tabela antiga partners
        Schema::dropIfExists('partners');
    }

    public function down(): void
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo_path');
            $table->string('website_url')->nullable();
            $table->unsignedInteger('order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $permissionRollbacks = [
            'convenios.view' => [
                'name' => 'Visualizar Parceiros e Convênios',
                'slug' => 'partners.view',
                'description' => 'Permite consultar os convênios e empresas parceiras cadastradas.',
            ],
            'convenios.create' => [
                'name' => 'Cadastrar Parceiro ou Convênio',
                'slug' => 'partners.create',
                'description' => 'Permite adicionar novos convênios ou logotipos de parceiros.',
            ],
            'convenios.edit' => [
                'name' => 'Editar Parceiro ou Convênio',
                'slug' => 'partners.edit',
                'description' => 'Permite alterar dados de parceiros e convênios.',
            ],
            'convenios.delete' => [
                'name' => 'Excluir Parceiro ou Convênio',
                'slug' => 'partners.delete',
                'description' => 'Permite remover convênios e parceiros.',
            ],
        ];

        foreach ($permissionRollbacks as $currentSlug => $oldData) {
            DB::table('permissions')
                ->where('slug', $currentSlug)
                ->update([
                    'name' => $oldData['name'],
                    'slug' => $oldData['slug'],
                    'description' => $oldData['description'],
                    'updated_at' => now(),
                ]);
        }
    }
};
