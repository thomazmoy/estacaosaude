<?php

declare(strict_types=1);

use App\Support\FontCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * O padrão original ('instrument-sans') não existe mais no FontCatalog e invalidava o formulário do painel.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->string('heading_font', 60)->default(FontCatalog::DEFAULT_KEY)->change();
            $table->string('body_font', 60)->default(FontCatalog::DEFAULT_KEY)->change();
        });

        $validKeys = array_keys(FontCatalog::all());

        foreach (['heading_font', 'body_font'] as $column) {
            DB::table('site_settings')
                ->whereNotIn($column, $validKeys)
                ->update([$column => FontCatalog::DEFAULT_KEY]);
        }
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->string('heading_font', 60)->default('instrument-sans')->change();
            $table->string('body_font', 60)->default('instrument-sans')->change();
        });
    }
};
