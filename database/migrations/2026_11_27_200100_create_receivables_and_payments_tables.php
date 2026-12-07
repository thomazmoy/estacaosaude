<?php

declare(strict_types=1);

use App\Enums\PaymentStatus;
use App\Enums\ReceivableStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Títulos a Receber (Receivables)
        Schema::create('receivables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_unit_id')->constrained('clinic_units')->cascadeOnDelete();
            $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->nullOnDelete();
            $table->foreignId('financial_category_id')->nullable()->constrained('financial_categories')->nullOnDelete();
            $table->foreignId('convenio_id')->nullable()->constrained('convenios')->nullOnDelete();
            $table->foreignId('cost_center_id')->nullable()->constrained('cost_centers')->nullOnDelete();

            $table->string('title_number')->nullable()->unique();
            $table->string('description');
            $table->unsignedSmallInteger('installment_number')->default(1);
            $table->unsignedSmallInteger('total_installments')->default(1);
            $table->date('due_date')->index();

            $table->unsignedBigInteger('original_amount_cents');
            $table->unsignedBigInteger('discount_cents')->default(0);
            $table->string('discount_reason')->nullable();
            $table->unsignedBigInteger('interest_cents')->default(0);
            $table->unsignedBigInteger('fine_cents')->default(0);
            $table->unsignedBigInteger('final_amount_cents');
            $table->unsignedBigInteger('paid_amount_cents')->default(0);
            $table->unsignedBigInteger('balance_cents')->default(0);

            $table->string('status')->default(ReceivableStatus::Open->value)->index();
            $table->dateTime('paid_at')->nullable()->index();
            $table->dateTime('cancelled_at')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->text('notes')->nullable();

            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['clinic_unit_id', 'status', 'due_date']);
            $table->index(['client_id', 'status']);
        });

        // 2. Pagamentos / Baixas (Payments)
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_unit_id')->constrained('clinic_units')->cascadeOnDelete();
            $table->foreignId('receivable_id')->constrained('receivables')->cascadeOnDelete();
            $table->foreignId('cash_account_id')->constrained('cash_accounts')->cascadeOnDelete();
            $table->foreignId('payment_method_id')->constrained('payment_methods')->cascadeOnDelete();

            $table->unsignedBigInteger('amount_cents');
            $table->unsignedBigInteger('fee_cents')->default(0);
            $table->unsignedBigInteger('net_amount_cents');
            $table->date('payment_date')->index();

            $table->string('status')->default(PaymentStatus::Paid->value)->index();
            $table->dateTime('refunded_at')->nullable();
            $table->string('refund_reason')->nullable();
            $table->foreignId('refunded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('received_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['clinic_unit_id', 'payment_date']);
        });

        // 3. Livro-Caixa e Movimentações Financeiras (Financial Transactions)
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_unit_id')->constrained('clinic_units')->cascadeOnDelete();
            $table->foreignId('cash_account_id')->constrained('cash_accounts')->cascadeOnDelete();
            $table->foreignId('financial_category_id')->nullable()->constrained('financial_categories')->nullOnDelete();
            $table->foreignId('cost_center_id')->nullable()->constrained('cost_centers')->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();

            $table->string('type'); // 'income', 'expense' (TransactionType)
            $table->unsignedBigInteger('amount_cents');
            $table->date('transaction_date')->index();
            $table->date('competence_date')->nullable();
            $table->string('description');
            $table->string('document_number')->nullable();
            $table->boolean('is_reconciled')->default(false);
            $table->boolean('is_refund')->default(false);

            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['clinic_unit_id', 'cash_account_id', 'transaction_date'], 'ft_unit_acc_date_idx');
            $table->index(['type', 'transaction_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_transactions');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('receivables');
    }
};
