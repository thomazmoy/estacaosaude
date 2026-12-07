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
            if (! Schema::hasColumn('site_settings', 'benefit_card_name')) {
                $table->string('benefit_card_name')->default('Cartão de Benefícios')->after('benefit_card_enabled');
            }
            if (! Schema::hasColumn('site_settings', 'benefit_card_logo_path')) {
                $table->string('benefit_card_logo_path')->nullable()->after('benefit_card_name');
            }
            if (! Schema::hasColumn('site_settings', 'benefit_card_image_path')) {
                $table->string('benefit_card_image_path')->nullable()->after('benefit_card_logo_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $columns = array_filter([
                Schema::hasColumn('site_settings', 'benefit_card_name') ? 'benefit_card_name' : null,
                Schema::hasColumn('site_settings', 'benefit_card_logo_path') ? 'benefit_card_logo_path' : null,
                Schema::hasColumn('site_settings', 'benefit_card_image_path') ? 'benefit_card_image_path' : null,
            ]);

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
