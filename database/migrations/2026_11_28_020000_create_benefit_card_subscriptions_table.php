<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('benefit_card_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_unit_id')->constrained('clinic_units');
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->foreignId('benefit_card_plan_id')->constrained('benefit_card_plans');
            $table->foreignId('benefit_card_lead_id')->nullable()->constrained('benefit_card_leads')->nullOnDelete();
            $table->string('subscription_number')->unique();
            $table->string('billing_cycle')->default('monthly');
            $table->string('status')->default('active')->index();
            $table->unsignedInteger('price_cents');
            $table->unsignedTinyInteger('due_day')->default(10);
            $table->date('starts_at');
            $table->date('renews_at')->nullable();
            $table->date('expires_at')->nullable();
            $table->timestamp('suspended_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['clinic_unit_id', 'status']);
            $table->index(['client_id', 'status']);
        });

        Schema::table('receivables', function (Blueprint $table) {
            $table->foreignId('benefit_card_subscription_id')
                ->nullable()
                ->after('convenio_id')
                ->constrained('benefit_card_subscriptions')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('receivables', function (Blueprint $table) {
            $table->dropForeign(['benefit_card_subscription_id']);
            $table->dropColumn('benefit_card_subscription_id');
        });

        Schema::dropIfExists('benefit_card_subscriptions');
    }
};
