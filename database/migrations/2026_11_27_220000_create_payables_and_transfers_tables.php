<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payables', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('clinic_unit_id')->constrained('clinic_units')->cascadeOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignId('financial_category_id')->constrained('financial_categories')->restrictOnDelete();
            $table->foreignId('cost_center_id')->nullable()->constrained('cost_centers')->nullOnDelete();

            $table->string('title_number', 50)->unique();
            $table->string('document_number', 100)->nullable();
            $table->string('description', 255);
            $table->date('due_date');
            $table->date('competence_date')->nullable();

            $table->unsignedBigInteger('original_amount_cents');
            $table->unsignedBigInteger('discount_cents')->default(0);
            $table->unsignedBigInteger('interest_cents')->default(0);
            $table->unsignedBigInteger('fine_cents')->default(0);
            $table->unsignedBigInteger('final_amount_cents');
            $table->unsignedBigInteger('paid_amount_cents')->default(0);
            $table->unsignedBigInteger('balance_cents');

            $table->string('status', 30)->default('open');
            $table->unsignedSmallInteger('installment_number')->default(1);
            $table->unsignedSmallInteger('total_installments')->default(1);
            $table->foreignId('parent_id')->nullable()->constrained('payables')->cascadeOnDelete();

            $table->boolean('is_recurrent')->default(false);
            $table->string('recurrence_frequency', 20)->nullable();
            $table->date('recurrence_limit_date')->nullable();
            $table->date('last_generated_at')->nullable();

            $table->string('attachment_path', 255)->nullable();
            $table->text('notes')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['clinic_unit_id', 'due_date']);
            $table->index(['status', 'due_date']);
            $table->index('supplier_id');
        });

        Schema::create('payable_payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('payable_id')->constrained('payables')->cascadeOnDelete();
            $table->foreignId('cash_account_id')->constrained('cash_accounts')->restrictOnDelete();
            $table->foreignId('payment_method_id')->constrained('payment_methods')->restrictOnDelete();
            $table->unsignedBigInteger('amount_cents');
            $table->date('payment_date');
            $table->string('attachment_path', 255)->nullable();
            $table->string('notes', 255)->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['payable_id']);
            $table->index(['cash_account_id', 'payment_date']);
        });

        Schema::create('account_transfers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('from_clinic_unit_id')->constrained('clinic_units')->restrictOnDelete();
            $table->foreignId('to_clinic_unit_id')->constrained('clinic_units')->restrictOnDelete();
            $table->foreignId('from_cash_account_id')->constrained('cash_accounts')->restrictOnDelete();
            $table->foreignId('to_cash_account_id')->constrained('cash_accounts')->restrictOnDelete();
            $table->unsignedBigInteger('amount_cents');
            $table->date('transfer_date');
            $table->string('description', 255);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['from_cash_account_id', 'transfer_date']);
            $table->index(['to_cash_account_id', 'transfer_date']);
        });

        Schema::table('financial_transactions', function (Blueprint $table): void {
            $table->foreignId('payable_id')->nullable()->after('payment_id')->constrained('payables')->nullOnDelete();
            $table->foreignId('payable_payment_id')->nullable()->after('payable_id')->constrained('payable_payments')->nullOnDelete();
            $table->foreignId('account_transfer_id')->nullable()->after('payable_payment_id')->constrained('account_transfers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('financial_transactions', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('account_transfer_id');
            $table->dropConstrainedForeignId('payable_payment_id');
            $table->dropConstrainedForeignId('payable_id');
        });

        Schema::dropIfExists('account_transfers');
        Schema::dropIfExists('payable_payments');
        Schema::dropIfExists('payables');
    }
};
