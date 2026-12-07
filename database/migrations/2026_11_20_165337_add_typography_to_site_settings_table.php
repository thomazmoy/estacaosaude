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
            $table->string('heading_font', 60)->default('instrument-sans')->after('secondary_color');
            $table->string('body_font', 60)->default('instrument-sans')->after('heading_font');
            $table->string('font_scale', 20)->default('normal')->after('body_font');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn([
                'heading_font',
                'body_font',
                'font_scale',
            ]);
        });
    }
};
