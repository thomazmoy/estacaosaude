<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table): void {
            $table->string('confirmation_token', 64)->nullable()->unique()->after('verification_code');
            $table->timestamp('confirmed_at')->nullable()->after('telemedicine_consent_at');
            $table->string('confirmation_ip_hash', 64)->nullable()->after('ip_hash');
        });

        DB::table('appointments')
            ->whereNull('confirmation_token')
            ->orderBy('id')
            ->chunkById(100, function ($rows): void {
                foreach ($rows as $row) {
                    DB::table('appointments')
                        ->where('id', $row->id)
                        ->update(['confirmation_token' => Str::random(48)]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table): void {
            $table->dropUnique(['confirmation_token']);
            $table->dropColumn([
                'confirmation_token',
                'confirmed_at',
                'confirmation_ip_hash',
            ]);
        });
    }
};
