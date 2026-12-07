<?php

use App\Enums\AppointmentStatus;
use App\Enums\ScheduleExceptionType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('professionals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_member_id')->unique()->constrained('team_members')->cascadeOnDelete();
            $table->unsignedSmallInteger('slot_minutes')->default(30);
            $table->unsignedSmallInteger('buffer_minutes')->default(0);
            $table->unsignedSmallInteger('min_notice_hours')->default(2);
            $table->unsignedSmallInteger('max_days_ahead')->default(60);
            $table->boolean('accepts_online')->default(true)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('professional_bookables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professional_id')->constrained('professionals')->cascadeOnDelete();
            $table->string('bookable_type'); // 'consultation', 'exam', 'combo'
            $table->unsignedBigInteger('bookable_id');
            $table->timestamps();

            $table->unique(['professional_id', 'bookable_type', 'bookable_id'], 'prof_bookable_unique');
        });

        Schema::create('schedule_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professional_id')->constrained('professionals')->cascadeOnDelete();
            $table->unsignedTinyInteger('weekday'); // 0 (Domingo) a 6 (Sábado)
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['professional_id', 'weekday']);
        });

        Schema::create('schedule_exceptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professional_id')->nullable()->constrained('professionals')->cascadeOnDelete();
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at')->index();
            $table->string('type')->default(ScheduleExceptionType::Block->value)->index();
            $table->string('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professional_id')->nullable()->constrained('professionals')->nullOnDelete();
            $table->string('bookable_type');
            $table->unsignedBigInteger('bookable_id');
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at')->index();
            $table->string('status')->default(AppointmentStatus::Pending->value)->index();
            $table->string('patient_name');
            $table->string('patient_phone');
            $table->string('patient_email');
            $table->text('notes')->nullable();
            $table->string('cancel_token_hash', 64)->unique();
            $table->timestamp('consent_at');
            $table->string('consent_text');
            $table->string('ip_hash', 64);
            $table->timestamps();

            // Proteção estrita contra concorrência e duplo agendamento no mesmo horário para o mesmo profissional
            $table->index(['professional_id', 'starts_at', 'status'], 'prof_starts_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('schedule_exceptions');
        Schema::dropIfExists('schedule_rules');
        Schema::dropIfExists('professional_bookables');
        Schema::dropIfExists('professionals');
    }
};
