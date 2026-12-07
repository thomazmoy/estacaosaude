<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->foreignId('convenio_id')->nullable()->after('client_id')->constrained('convenios')->nullOnDelete();
            $table->string('convenio_name')->nullable()->after('convenio_id');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['convenio_id']);
            $table->dropColumn(['convenio_id', 'convenio_name']);
        });
    }
};
