<?php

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
        Schema::table('professionals', function (Blueprint $table) {
            $table->string('category')->nullable()->after('team_member_id')->index();
            $table->unsignedBigInteger('bookable_id')->nullable()->after('category')->index();
            $table->string('attendance_type')->default('duration')->after('bookable_id')->index();
            $table->time('start_time')->nullable()->after('attendance_type');
            $table->time('end_time')->nullable()->after('start_time');
            $table->unsignedSmallInteger('slot_minutes')->nullable()->default(30)->change();

            $table->index('team_member_id', 'professionals_team_member_id_index');
            $table->dropUnique('professionals_team_member_id_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('professionals', function (Blueprint $table) {
            $table->unique('team_member_id', 'professionals_team_member_id_unique');
            $table->dropIndex('professionals_team_member_id_index');
            $table->unsignedSmallInteger('slot_minutes')->default(30)->change();
            $table->dropColumn([
                'category',
                'bookable_id',
                'attendance_type',
                'start_time',
                'end_time',
            ]);
        });
    }
};
