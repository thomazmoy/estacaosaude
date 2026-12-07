<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->boolean('consultations_enabled')->default(true)->after('show_prices_on_site');
            $table->boolean('exams_enabled')->default(true)->after('consultations_enabled');
            $table->boolean('combos_enabled')->default(true)->after('exams_enabled');
            $table->boolean('therapies_enabled')->default(true)->after('combos_enabled');
            $table->boolean('dentistry_enabled')->default(true)->after('therapies_enabled');
            $table->boolean('team_enabled')->default(true)->after('dentistry_enabled');

            $table->boolean('show_consultation_prices')->default(true)->after('team_enabled');
            $table->boolean('show_exam_prices')->default(true)->after('show_consultation_prices');
            $table->boolean('show_combo_prices')->default(true)->after('show_exam_prices');
            $table->boolean('show_therapy_prices')->default(true)->after('show_combo_prices');
            $table->boolean('show_dentistry_prices')->default(true)->after('show_therapy_prices');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'consultations_enabled',
                'exams_enabled',
                'combos_enabled',
                'therapies_enabled',
                'dentistry_enabled',
                'team_enabled',
                'show_consultation_prices',
                'show_exam_prices',
                'show_combo_prices',
                'show_therapy_prices',
                'show_dentistry_prices',
            ]);
        });
    }
};
