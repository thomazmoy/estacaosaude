<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['consultations', 'exams', 'combos', 'therapies', 'dentistries'];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->decimal('convenio_price', 10, 2)->nullable()->after('price');
            });
        }
    }

    public function down(): void
    {
        $tables = ['consultations', 'exams', 'combos', 'therapies', 'dentistries'];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn('convenio_price');
            });
        }
    }
};
