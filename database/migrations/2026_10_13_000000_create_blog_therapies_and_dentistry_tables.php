<?php

use App\Enums\PublishStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Artigos do Blog
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('content')->nullable();
            $table->string('image_path')->nullable();
            $table->string('author_name')->nullable();
            $table->string('category')->nullable()->index();
            $table->string('status')->default(PublishStatus::Published->value)->index();
            $table->unsignedInteger('order')->default(0)->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('og_image')->nullable();
            $table->boolean('noindex')->default(false);
            $table->timestamps();
        });

        // 2. Terapias (Fisioterapia, Psicologia, Fonoaudiologia, etc.)
        Schema::create('therapies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('specialty')->nullable()->index();
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('content')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('original_price', 10, 2)->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('order')->default(0)->index();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('og_image')->nullable();
            $table->boolean('noindex')->default(false);
            $table->string('status')->default(PublishStatus::Published->value)->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        // 3. Odontologia (Procedimentos e Tratamentos Odontológicos)
        Schema::create('dentistries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('specialty')->nullable()->index();
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('content')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('original_price', 10, 2)->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('order')->default(0)->index();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('og_image')->nullable();
            $table->boolean('noindex')->default(false);
            $table->string('status')->default(PublishStatus::Published->value)->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dentistries');
        Schema::dropIfExists('therapies');
        Schema::dropIfExists('blog_posts');
    }
};
