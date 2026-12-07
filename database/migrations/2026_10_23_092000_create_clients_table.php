<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table): void {
            $table->id();

            // Identificação Pessoal
            $table->string('name')->index();
            $table->string('cpf', 14)->nullable()->unique();
            $table->string('rg', 30)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('gender', 20)->nullable(); // male, female, other

            // Contato
            $table->string('phone', 50)->index();
            $table->string('secondary_phone', 50)->nullable();
            $table->string('email')->nullable()->index();

            // Endereço Completo
            $table->string('zip_code', 20)->nullable();
            $table->string('street')->nullable();
            $table->string('number', 20)->nullable();
            $table->string('complement', 100)->nullable();
            $table->string('neighborhood', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 2)->nullable();

            // Ficha de Saúde / Observações Clínicas
            $table->string('blood_type', 10)->nullable(); // A+, A-, B+, B-, AB+, AB-, O+, O-
            $table->text('allergies')->nullable();
            $table->text('medications')->nullable();
            $table->text('notes')->nullable();

            // Status e LGPD
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('consent_at')->nullable();
            $table->string('consent_text')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
