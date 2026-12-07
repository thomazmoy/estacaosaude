<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('blog_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->unsignedInteger('order')->default(0)->index();
            $table->timestamps();
        });

        // Migrar categorias já existentes nos artigos do blog
        if (Schema::hasTable('blog_posts')) {
            $categories = DB::table('blog_posts')
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->pluck('category');

            foreach ($categories as $index => $categoryName) {
                $trimmed = trim((string) $categoryName);
                if ($trimmed !== '') {
                    DB::table('blog_categories')->insertOrIgnore([
                        'name' => $trimmed,
                        'slug' => Str::slug($trimmed),
                        'order' => $index + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_categories');
    }
};
