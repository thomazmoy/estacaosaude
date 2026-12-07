<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commission_rules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('professional_id')->constrained('professionals')->cascadeOnDelete();
            $table->string('procedure_type', 50)->nullable()->comment('consultation, exam, combo, therapy, dentistry');
            $table->unsignedBigInteger('procedure_id')->nullable();
            $table->foreignId('convenio_id')->nullable()->constrained('convenios')->nullOnDelete();
            $table->string('calculation_type', 20)->default('percentage');
            $table->decimal('percentage', 5, 2)->nullable();
            $table->bigInteger('fixed_amount_cents')->nullable();
            $table->boolean('deduct_payment_fees')->default(false)->comment('Subtrai taxas de maquininha/cartão antes do cálculo');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['professional_id', 'procedure_type', 'procedure_id'], 'comm_rule_prof_proc_idx');
        });

        Schema::create('commission_settlements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('clinic_unit_id')->constrained('clinic_units')->cascadeOnDelete();
            $table->foreignId('professional_id')->constrained('professionals')->cascadeOnDelete();
            $table->string('settlement_number', 50)->unique();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status', 30)->default('draft')->index();
            $table->integer('total_appointments')->default(0);
            $table->bigInteger('total_billed_cents')->default(0);
            $table->bigInteger('total_commission_cents')->default(0);
            $table->foreignId('payable_id')->nullable()->constrained('payables')->nullOnDelete();
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['clinic_unit_id', 'professional_id', 'status'], 'settlement_unit_prof_idx');
        });

        Schema::create('commission_entries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('clinic_unit_id')->constrained('clinic_units')->cascadeOnDelete();
            $table->foreignId('professional_id')->constrained('professionals')->cascadeOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->nullOnDelete();
            $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
            $table->foreignId('commission_settlement_id')->nullable()->constrained('commission_settlements')->nullOnDelete();
            $table->string('status', 30)->default('pending')->index();
            $table->string('calculation_type', 20);
            $table->bigInteger('base_amount_cents');
            $table->decimal('commission_rate', 5, 2)->nullable();
            $table->bigInteger('commission_amount_cents');
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_reason', 255)->nullable();
            $table->timestamps();

            $table->index(['clinic_unit_id', 'professional_id', 'status'], 'comm_entry_unit_prof_idx');
            $table->index('payment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_entries');
        Schema::dropIfExists('commission_settlements');
        Schema::dropIfExists('commission_rules');
    }
};
