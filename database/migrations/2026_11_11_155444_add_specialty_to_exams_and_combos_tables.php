<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table): void {
            $table->string('specialty')->nullable()->index()->after('title');
        });

        Schema::table('combos', function (Blueprint $table): void {
            $table->string('specialty')->nullable()->index()->after('title');
        });

        // Sincroniza especialidades/áreas já cadastradas em terapias e odontologia para medical_specialties
        if (Schema::hasTable('medical_specialties')) {
            $therapies = Schema::hasTable('therapies')
                ? DB::table('therapies')->whereNotNull('specialty')->where('specialty', '!=', '')->pluck('specialty')
                : collect();

            $dentistries = Schema::hasTable('dentistries')
                ? DB::table('dentistries')->whereNotNull('specialty')->where('specialty', '!=', '')->pluck('specialty')
                : collect();

            $all = $therapies->merge($dentistries)->unique()->filter();

            foreach ($all as $name) {
                $trimmed = trim((string) $name);
                if ($trimmed !== '') {
                    DB::table('medical_specialties')->insertOrIgnore([
                        'name' => $trimmed,
                        'slug' => Str::slug($trimmed),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('combos', function (Blueprint $table): void {
            $table->dropColumn('specialty');
        });

        Schema::table('exams', function (Blueprint $table): void {
            $table->dropColumn('specialty');
        });
    }
};
