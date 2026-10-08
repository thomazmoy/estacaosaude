<?php

use App\Enums\BenefitLeadStatus;
use App\Enums\PublishStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('benefit_card_plans', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->decimal('monthly_price', 10, 2)->nullable();
            $table->json('benefits_list')->nullable();
            $table->longText('rules_content')->nullable();
            $table->unsignedInteger('order')->default(0)->index();
            $table->string('status')->default(PublishStatus::Published->value)->index();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('og_image')->nullable();
            $table->boolean('noindex')->default(false);
            $table->timestamps();
        });

        Schema::create('benefit_card_leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->nullable()->constrained('benefit_card_plans')->nullOnDelete();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default(BenefitLeadStatus::New->value)->index();
            $table->timestamp('consent_at');
            $table->string('consent_text');
            $table->string('ip_hash', 64);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('benefit_card_leads');
        Schema::dropIfExists('benefit_card_plans');
    }
};
