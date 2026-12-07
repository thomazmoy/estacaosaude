<?php

declare(strict_types=1);

use App\Enums\PaymentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->unsignedBigInteger('price_cents')->default(0)->after('status');
            $table->unsignedBigInteger('discount_cents')->default(0)->after('price_cents');
            $table->unsignedBigInteger('final_price_cents')->default(0)->after('discount_cents');
            $table->string('payment_status')->default(PaymentStatus::Pending->value)->index()->after('final_price_cents');
            $table->string('discount_reason')->nullable()->after('payment_status');
            $table->foreignId('discount_by_user_id')->nullable()->after('discount_reason')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('discount_by_user_id');
            $table->dropColumn([
                'price_cents',
                'discount_cents',
                'final_price_cents',
                'payment_status',
                'discount_reason',
            ]);
        });
    }
};
