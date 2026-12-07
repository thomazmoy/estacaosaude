<?php

declare(strict_types=1);

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('appointments', 'verification_code')) {
            Schema::table('appointments', function (Blueprint $table): void {
                $table->string('verification_code', 32)->nullable()->after('status');
            });

            // Backfill em registros pré-existentes caso haja agendamentos no banco
            $existing = DB::table('appointments')->whereNull('verification_code')->get(['id', 'clinic_unit_id', 'starts_at']);
            foreach ($existing as $row) {
                $code = Appointment::generateVerificationCode(
                    $row->clinic_unit_id ? (int) $row->clinic_unit_id : null,
                    $row->starts_at ? Carbon::parse($row->starts_at) : null
                );
                DB::table('appointments')->where('id', $row->id)->update([
                    'verification_code' => $code,
                ]);
            }

            Schema::table('appointments', function (Blueprint $table): void {
                $table->unique('verification_code');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('appointments', 'verification_code')) {
            Schema::table('appointments', function (Blueprint $table): void {
                $table->dropUnique(['verification_code']);
                $table->dropColumn('verification_code');
            });
        }
    }
};
