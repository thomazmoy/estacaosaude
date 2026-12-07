<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('clinic_unit_id')->nullable()->constrained('clinic_units')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event', 80)->index();
            $table->string('auditable_type', 120)->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->string('description', 255);
            $table->json('before_state')->nullable();
            $table->json('after_state')->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['clinic_unit_id', 'created_at'], 'fin_audit_unit_date_idx');
            $table->index(['auditable_type', 'auditable_id'], 'fin_audit_morph_idx');
            $table->index(['user_id', 'created_at'], 'fin_audit_user_date_idx');
        });

        Schema::table('receivables', function (Blueprint $table): void {
            $table->dateTime('last_reminder_sent_at')->nullable()->after('paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('receivables', function (Blueprint $table): void {
            $table->dropColumn('last_reminder_sent_at');
        });

        Schema::dropIfExists('financial_audit_logs');
    }
};
