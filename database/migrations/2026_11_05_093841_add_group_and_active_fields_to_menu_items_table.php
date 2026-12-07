<?php

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->boolean('is_group')->default(false)->after('parent_id');
            $table->boolean('is_active')->default(true)->after('is_group');
            $table->string('system_key')->nullable()->after('is_active');
            $table->string('url')->nullable()->change();
        });

        // Inicialização dos dados da barra de navegação com o grupo Institucional
        $headerMenu = Menu::firstOrCreate(
            ['location' => 'header'],
            ['title' => 'Menu Principal Superior']
        );

        if ($headerMenu->allItems()->count() === 0) {
            $institucionalGroup = MenuItem::create([
                'menu_id' => $headerMenu->id,
                'parent_id' => null,
                'is_group' => true,
                'is_active' => true,
                'system_key' => 'institucional',
                'label' => 'Institucional',
                'url' => null,
                'order' => 1,
            ]);

            $institucionalItems = [
                ['label' => 'Início', 'url' => '/', 'system_key' => 'inicio', 'order' => 1],
                ['label' => 'Sobre Nós', 'url' => '/sobre', 'system_key' => 'sobre', 'order' => 2],
                ['label' => 'Equipe Médica', 'url' => '/equipe', 'system_key' => 'equipe', 'order' => 3],
                ['label' => 'Blog da Saúde', 'url' => '/blog', 'system_key' => 'blog', 'order' => 4],
                ['label' => 'Contato', 'url' => '/contato', 'system_key' => 'contato', 'order' => 5],
            ];

            foreach ($institucionalItems as $item) {
                MenuItem::create([
                    'menu_id' => $headerMenu->id,
                    'parent_id' => $institucionalGroup->id,
                    'is_group' => false,
                    'is_active' => true,
                    'system_key' => $item['system_key'],
                    'label' => $item['label'],
                    'url' => $item['url'],
                    'order' => $item['order'],
                ]);
            }

            $mainBarItems = [
                ['label' => 'Consultas', 'url' => '/consultas', 'system_key' => 'consultas', 'order' => 2],
                ['label' => 'Exames', 'url' => '/exames', 'system_key' => 'exames', 'order' => 3],
                ['label' => 'Terapias', 'url' => '/terapias', 'system_key' => 'terapias', 'order' => 4],
                ['label' => 'Odontologia', 'url' => '/odontologia', 'system_key' => 'odontologia', 'order' => 5],
                ['label' => 'Combos', 'url' => '/combos', 'system_key' => 'combos', 'order' => 6],
                ['label' => 'Unidades', 'url' => '/contato#nossas-unidades', 'system_key' => 'unidades', 'order' => 7],
                ['label' => 'Cartão de Benefícios', 'url' => '/cartao-de-beneficios', 'system_key' => 'cartao', 'order' => 8],
            ];

            foreach ($mainBarItems as $item) {
                MenuItem::create([
                    'menu_id' => $headerMenu->id,
                    'parent_id' => null,
                    'is_group' => false,
                    'is_active' => true,
                    'system_key' => $item['system_key'],
                    'label' => $item['label'],
                    'url' => $item['url'],
                    'order' => $item['order'],
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn(['is_group', 'is_active', 'system_key']);
            $table->string('url')->nullable(false)->change();
        });
    }
};
