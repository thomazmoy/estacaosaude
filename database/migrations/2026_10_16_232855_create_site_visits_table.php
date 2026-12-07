<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_visits', function (Blueprint $table): void {
            $table->id();
            $table->string('ip_hash', 64)->index();
            $table->string('path', 255)->index();
            $table->string('method', 10)->default('GET');
            $table->string('referer', 500)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->string('device', 20)->default('desktop')->index();
            $table->date('visited_at')->index();
            $table->timestamps();

            $table->index(['visited_at', 'ip_hash']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visits');
    }
};
