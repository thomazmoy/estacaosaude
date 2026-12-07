<?php

declare(strict_types=1);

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
        Schema::table('clinic_units', function (Blueprint $table): void {
            $table->text('summary')->nullable()->after('opening_hours');
            $table->longText('description')->nullable()->after('summary');
            $table->json('features')->nullable()->after('description');
            $table->json('gallery')->nullable()->after('image_path');
            $table->string('meta_title')->nullable()->after('is_active');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->string('og_image')->nullable()->after('meta_description');
            $table->boolean('noindex')->default(false)->after('og_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clinic_units', function (Blueprint $table): void {
            $table->dropColumn([
                'summary',
                'description',
                'features',
                'gallery',
                'meta_title',
                'meta_description',
                'og_image',
                'noindex',
            ]);
        });
    }
};
