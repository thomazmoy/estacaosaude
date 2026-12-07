<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_specialties', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->nullable();
            $table->timestamps();
        });

        // Migra as especialidades já cadastradas em membros da equipe e consultas
        if (Schema::hasTable('team_members')) {
            $existingRoles = DB::table('team_members')
                ->whereNotNull('role_title')
                ->where('role_title', '!=', '')
                ->pluck('role_title');

            $existingConsultations = Schema::hasTable('consultations')
                ? DB::table('consultations')->whereNotNull('specialty')->where('specialty', '!=', '')->pluck('specialty')
                : collect();

            $allSpecialties = $existingRoles->merge($existingConsultations)->unique()->filter();

            foreach ($allSpecialties as $specialtyName) {
                $trimmed = trim((string) $specialtyName);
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

    public function down(): void
    {
        Schema::dropIfExists('medical_specialties');
    }
};
