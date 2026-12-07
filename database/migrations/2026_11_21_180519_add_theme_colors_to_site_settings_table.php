<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->string('accent_color', 7)->nullable()->after('secondary_color');
            $table->string('brand_palette', 30)->default('clinical')->after('accent_color');
            $table->string('background_preset', 30)->default('snow')->after('brand_palette');
            $table->string('background_color', 7)->nullable()->after('background_preset');
            $table->string('background_mode', 5)->default('light')->after('background_color');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn([
                'accent_color',
                'brand_palette',
                'background_preset',
                'background_color',
                'background_mode',
            ]);
        });
    }
};
