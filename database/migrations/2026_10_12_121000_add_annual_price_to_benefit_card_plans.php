<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('benefit_card_plans', function (Blueprint $table) {
            $table->decimal('annual_price', 10, 2)->nullable()->after('monthly_price');
        });
    }

    public function down(): void
    {
        Schema::table('benefit_card_plans', function (Blueprint $table) {
            $table->dropColumn('annual_price');
        });
    }
};
