<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Categorias Financeiras (Plano de Contas)
        Schema::create('financial_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // 'income', 'expense' (TransactionType)
            $table->foreignId('parent_id')->nullable()->constrained('financial_categories')->nullOnDelete();
            $table->unsignedInteger('order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['type', 'is_active']);
        });

        // 2. Formas de Pagamento
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // 'cash', 'pix', 'credit_card', 'debit_card', 'bank_slip', 'convenio', 'other'
            $table->decimal('fee_percentage', 5, 2)->default(0.00);
            $table->unsignedSmallInteger('compensation_days')->default(0);
            $table->unsignedInteger('order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['type', 'is_active']);
        });

        // 3. Contas de Caixa e Contas Bancárias (obrigatório por unidade física)
        Schema::create('cash_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_unit_id')->constrained('clinic_units')->cascadeOnDelete();
            $table->string('name');
            $table->string('type'); // 'cash_drawer', 'bank_account', 'card_machine', 'digital_wallet', 'other'
            $table->bigInteger('initial_balance_cents')->default(0);
            $table->bigInteger('current_balance_cents')->default(0);
            $table->string('bank_name')->nullable();
            $table->string('agency')->nullable();
            $table->string('account_number')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['clinic_unit_id', 'is_active']);
        });

        // 4. Fornecedores
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_unit_id')->nullable()->constrained('clinic_units')->nullOnDelete();
            $table->string('name');
            $table->string('trade_name')->nullable();
            $table->string('document')->nullable(); // CPF ou CNPJ
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('contact_person')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['clinic_unit_id', 'is_active']);
        });

        // 5. Centros de Custo
        Schema::create('cost_centers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_unit_id')->nullable()->constrained('clinic_units')->nullOnDelete();
            $table->string('name');
            $table->string('code')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['clinic_unit_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cost_centers');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('cash_accounts');
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('financial_categories');
    }
};
