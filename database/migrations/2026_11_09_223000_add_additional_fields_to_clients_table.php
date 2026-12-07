<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table): void {
            $table->string('social_name')->nullable()->after('name');
            $table->boolean('is_foreign')->default(false)->after('cpf');
            $table->string('referral_source')->nullable()->after('gender');
            $table->json('guardians')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table): void {
            $table->dropColumn([
                'social_name',
                'is_foreign',
                'referral_source',
                'guardians',
            ]);
        });
    }
};
