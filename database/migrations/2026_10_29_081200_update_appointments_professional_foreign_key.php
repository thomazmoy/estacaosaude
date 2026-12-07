<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table): void {
            if (! Schema::hasColumn('appointments', 'professional_name')) {
                $table->string('professional_name')->nullable()->after('professional_id');
            }
        });

        // Backfill professional_name for existing appointments
        $appointments = DB::table('appointments')
            ->whereNotNull('professional_id')
            ->whereNull('professional_name')
            ->get(['id', 'professional_id']);

        foreach ($appointments as $appointment) {
            $prof = DB::table('professionals')
                ->where('id', $appointment->professional_id)
                ->first(['team_member_id']);

            if ($prof && $prof->team_member_id) {
                $member = DB::table('team_members')
                    ->where('id', $prof->team_member_id)
                    ->first(['name']);

                if ($member && $member->name) {
                    DB::table('appointments')
                        ->where('id', $appointment->id)
                        ->update(['professional_name' => $member->name]);
                }
            }
        }

        if (DB::getDriverName() !== 'sqlite') {
            Schema::table('appointments', function (Blueprint $table): void {
                $table->dropForeign(['professional_id']);
            });
        }

        Schema::table('appointments', function (Blueprint $table): void {
            $table->unsignedBigInteger('professional_id')->nullable()->change();

            if (DB::getDriverName() !== 'sqlite') {
                $table->foreign('professional_id')
                    ->references('id')
                    ->on('professionals')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('appointments', 'professional_name')) {
            Schema::table('appointments', function (Blueprint $table): void {
                $table->dropColumn('professional_name');
            });
        }
    }
};
