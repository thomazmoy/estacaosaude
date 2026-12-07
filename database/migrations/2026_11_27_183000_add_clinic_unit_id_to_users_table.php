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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('clinic_unit_id')
                ->nullable()
                ->after('is_superadmin')
                ->constrained('clinic_units')
                ->nullOnDelete();
        });

        $unitId = DB::table('clinic_units')->where('is_headquarters', true)->value('id')
            ?? DB::table('clinic_units')->orderBy('id')->value('id');

        if ($unitId !== null) {
            DB::table('users')
                ->where('is_superadmin', false)
                ->whereNull('clinic_unit_id')
                ->update(['clinic_unit_id' => $unitId]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('clinic_unit_id');
        });
    }
};
