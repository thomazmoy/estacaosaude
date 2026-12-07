<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table): void {
            $table->string('modality', 30)->default('in_person')->index()->after('status');
            $table->string('meeting_url', 500)->nullable()->after('notes');
            $table->text('meeting_instructions')->nullable()->after('meeting_url');
            $table->timestamp('telemedicine_consent_at')->nullable()->after('consent_at');
        });

        Schema::table('consultations', function (Blueprint $table): void {
            $table->boolean('telemedicine_available')->default(false)->after('show_price');
            $table->decimal('telemedicine_price', 10, 2)->nullable()->after('telemedicine_available');
            $table->text('telemedicine_instructions')->nullable()->after('telemedicine_price');
        });

        Schema::table('professionals', function (Blueprint $table): void {
            $table->string('telemedicine_mode', 30)->default('in_person_only')->index()->after('attendance_mode');
            $table->string('telemedicine_room_url', 500)->nullable()->after('telemedicine_mode');
        });

        Schema::table('site_settings', function (Blueprint $table): void {
            $table->boolean('telemedicine_enabled')->default(true)->after('online_booking_enabled');
            $table->string('telemedicine_default_platform', 50)->default('google_meet')->after('telemedicine_enabled');
            $table->text('telemedicine_terms_text')->nullable()->after('telemedicine_default_platform');
            $table->text('telemedicine_instructions')->nullable()->after('telemedicine_terms_text');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn([
                'telemedicine_enabled',
                'telemedicine_default_platform',
                'telemedicine_terms_text',
                'telemedicine_instructions',
            ]);
        });

        Schema::table('professionals', function (Blueprint $table): void {
            $table->dropIndex(['telemedicine_mode']);
            $table->dropColumn([
                'telemedicine_mode',
                'telemedicine_room_url',
            ]);
        });

        Schema::table('consultations', function (Blueprint $table): void {
            $table->dropColumn([
                'telemedicine_available',
                'telemedicine_price',
                'telemedicine_instructions',
            ]);
        });

        Schema::table('appointments', function (Blueprint $table): void {
            $table->dropIndex(['modality']);
            $table->dropColumn([
                'modality',
                'meeting_url',
                'meeting_instructions',
                'telemedicine_consent_at',
            ]);
        });
    }
};
