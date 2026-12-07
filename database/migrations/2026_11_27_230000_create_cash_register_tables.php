<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_register_sessions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('clinic_unit_id')->constrained('clinic_units')->cascadeOnDelete();
            $table->foreignId('cash_account_id')->constrained('cash_accounts')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->comment('Operador que abriu o caixa');
            $table->foreignId('closed_by_user_id')->nullable()->constrained('users')->nullOnDelete()->comment('Operador que fechou o caixa');
            $table->string('status', 20)->default('open')->index();
            $table->timestamp('opened_at')->useCurrent();
            $table->timestamp('closed_at')->nullable();
            $table->bigInteger('opening_balance_cents')->default(0);
            $table->bigInteger('total_in_cents')->default(0);
            $table->bigInteger('total_out_cents')->default(0);
            $table->bigInteger('expected_balance_cents')->default(0);
            $table->bigInteger('counted_balance_cents')->nullable();
            $table->bigInteger('difference_cents')->nullable();
            $table->text('closing_notes')->nullable();
            $table->timestamps();

            $table->index(['clinic_unit_id', 'status']);
            $table->index(['cash_account_id', 'status']);
        });

        Schema::create('cash_register_movements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('cash_register_session_id')->constrained('cash_register_sessions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users');
            $table->string('type', 20); // suprimento, sangria
            $table->bigInteger('amount_cents');
            $table->string('reason');
            $table->foreignId('financial_transaction_id')->nullable()->constrained('financial_transactions')->nullOnDelete();
            $table->timestamps();

            $table->index(['cash_register_session_id', 'type']);
        });

        Schema::table('payments', function (Blueprint $table): void {
            $table->foreignId('cash_register_session_id')
                ->nullable()
                ->after('cash_account_id')
                ->constrained('cash_register_sessions')
                ->nullOnDelete();
        });

        Schema::table('financial_transactions', function (Blueprint $table): void {
            $table->foreignId('cash_register_session_id')
                ->nullable()
                ->after('cash_account_id')
                ->constrained('cash_register_sessions')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('financial_transactions', function (Blueprint $table): void {
            $table->dropForeign(['cash_register_session_id']);
            $table->dropColumn('cash_register_session_id');
        });

        Schema::table('payments', function (Blueprint $table): void {
            $table->dropForeign(['cash_register_session_id']);
            $table->dropColumn('cash_register_session_id');
        });

        Schema::dropIfExists('cash_register_movements');
        Schema::dropIfExists('cash_register_sessions');
    }
};
