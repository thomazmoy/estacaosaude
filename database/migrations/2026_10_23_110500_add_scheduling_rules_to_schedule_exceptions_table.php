<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedule_exceptions', function (Blueprint $table): void {
            $table->string('attendance_type')->nullable()->after('type'); // duration, continuous
            $table->unsignedSmallInteger('slot_minutes')->nullable()->after('attendance_type');
            $table->unsignedSmallInteger('continuous_slots')->nullable()->after('slot_minutes');
            $table->unsignedSmallInteger('buffer_minutes')->nullable()->after('continuous_slots');
            $table->unsignedSmallInteger('min_notice_hours')->nullable()->after('buffer_minutes');
        });
    }

    public function down(): void
    {
        Schema::table('schedule_exceptions', function (Blueprint $table): void {
            $table->dropColumn([
                'attendance_type',
                'slot_minutes',
                'continuous_slots',
                'buffer_minutes',
                'min_notice_hours',
            ]);
        });
    }
};
