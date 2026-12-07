<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Configurações Globais de Sinal em site_settings
        Schema::table('site_settings', function (Blueprint $table) {
            $table->boolean('deposit_enabled')->default(false)->after('online_booking_enabled');
            $table->string('deposit_type')->default('fixed')->after('deposit_enabled'); // 'fixed', 'percentage'
            $table->decimal('deposit_amount', 10, 2)->default(0.00)->after('deposit_type');
            $table->string('deposit_pix_key_type')->nullable()->after('deposit_amount');
            $table->string('deposit_pix_key')->nullable()->after('deposit_pix_key_type');
            $table->text('deposit_payment_instructions')->nullable()->after('deposit_pix_key');
            $table->unsignedSmallInteger('deposit_expiration_hours')->default(24)->after('deposit_payment_instructions');
            $table->unsignedSmallInteger('deposit_refund_hours_limit')->default(24)->after('deposit_expiration_hours');
            $table->text('deposit_rules_text')->nullable()->after('deposit_refund_hours_limit');
            $table->text('deposit_refund_rules_text')->nullable()->after('deposit_rules_text');
        });

        // 2. Sobrescrita de valor de sinal por procedimento
        $procedureTables = ['consultations', 'exams', 'combos', 'therapies', 'dentistries'];
        foreach ($procedureTables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->decimal('deposit_amount', 10, 2)->nullable()->after('price');
            });
        }

        // 3. Campos de controle de sinal em appointments
        Schema::table('appointments', function (Blueprint $table) {
            $table->boolean('deposit_required')->default(false)->after('final_price_cents');
            $table->unsignedBigInteger('deposit_amount_cents')->default(0)->after('deposit_required');
            $table->string('deposit_status')->default('none')->index()->after('deposit_amount_cents'); // 'none', 'pending', 'paid', 'refunded', 'forfeited', 'expired'
            $table->dateTime('deposit_expires_at')->nullable()->index()->after('deposit_status');
            $table->dateTime('deposit_paid_at')->nullable()->after('deposit_expires_at');
            $table->foreignId('deposit_payment_id')->nullable()->after('deposit_paid_at')->constrained('payments')->nullOnDelete();
            $table->dateTime('deposit_refunded_at')->nullable()->after('deposit_payment_id');
            $table->string('deposit_refund_reason')->nullable()->after('deposit_refunded_at');
            $table->dateTime('deposit_terms_accepted_at')->nullable()->after('deposit_refund_reason');
            $table->string('deposit_terms_ip_hash', 64)->nullable()->after('deposit_terms_accepted_at');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('deposit_payment_id');
            $table->dropColumn([
                'deposit_required',
                'deposit_amount_cents',
                'deposit_status',
                'deposit_expires_at',
                'deposit_paid_at',
                'deposit_refunded_at',
                'deposit_refund_reason',
                'deposit_terms_accepted_at',
                'deposit_terms_ip_hash',
            ]);
        });

        $procedureTables = ['consultations', 'exams', 'combos', 'therapies', 'dentistries'];
        foreach ($procedureTables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('deposit_amount');
            });
        }

        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'deposit_enabled',
                'deposit_type',
                'deposit_amount',
                'deposit_pix_key_type',
                'deposit_pix_key',
                'deposit_payment_instructions',
                'deposit_expiration_hours',
                'deposit_refund_hours_limit',
                'deposit_rules_text',
                'deposit_refund_rules_text',
            ]);
        });
    }
};
