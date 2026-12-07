<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('convenio_prices', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('convenio_id')->constrained('convenios')->cascadeOnDelete();
            $table->string('procedure_type', 50)->comment('consultation, exam, combo, therapy, dentistry');
            $table->unsignedBigInteger('procedure_id');
            $table->string('code', 50)->nullable()->comment('Código TUSS ou código de tabela do convênio');
            $table->bigInteger('price_cents')->comment('Valor total faturado ao convênio (sem a coparticipação)');
            $table->bigInteger('copay_cents')->default(0)->comment('Coparticipação cobrada do paciente no balcão');
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['convenio_id', 'procedure_type', 'procedure_id'], 'conv_proc_idx');
        });

        Schema::create('insurance_batches', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('clinic_unit_id')->constrained('clinic_units')->cascadeOnDelete();
            $table->foreignId('convenio_id')->constrained('convenios')->cascadeOnDelete();
            $table->string('batch_number', 50)->unique();
            $table->string('competence', 7)->index()->comment('Ex: 2026-11');
            $table->string('status', 30)->default('draft')->index();
            $table->date('submission_date')->nullable();
            $table->date('payment_date')->nullable();
            $table->foreignId('cash_account_id')->nullable()->constrained('cash_accounts')->nullOnDelete();
            $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods')->nullOnDelete();
            $table->integer('total_items')->default(0);
            $table->bigInteger('total_expected_cents')->default(0);
            $table->bigInteger('total_glosa_cents')->default(0);
            $table->bigInteger('total_paid_cents')->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['clinic_unit_id', 'convenio_id', 'competence'], 'batch_unit_conv_comp_idx');
        });

        Schema::create('insurance_batch_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('insurance_batch_id')->constrained('insurance_batches')->cascadeOnDelete();
            $table->foreignId('receivable_id')->constrained('receivables')->cascadeOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->nullOnDelete();
            $table->string('guide_number', 60)->nullable();
            $table->string('authorization_code', 60)->nullable();
            $table->string('patient_name', 150);
            $table->string('procedure_name', 150);
            $table->bigInteger('expected_amount_cents');
            $table->bigInteger('glosa_amount_cents')->default(0);
            $table->bigInteger('paid_amount_cents')->default(0);
            $table->string('glosa_status', 30)->nullable();
            $table->string('glosa_reason', 255)->nullable();
            $table->text('appeal_notes')->nullable();
            $table->timestamps();

            $table->unique(['insurance_batch_id', 'receivable_id']);
        });

        Schema::table('receivables', function (Blueprint $table): void {
            $table->foreignId('insurance_batch_id')
                ->nullable()
                ->after('convenio_id')
                ->constrained('insurance_batches')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('receivables', function (Blueprint $table): void {
            $table->dropForeign(['insurance_batch_id']);
            $table->dropColumn('insurance_batch_id');
        });

        Schema::dropIfExists('insurance_batch_items');
        Schema::dropIfExists('insurance_batches');
        Schema::dropIfExists('convenio_prices');
    }
};
