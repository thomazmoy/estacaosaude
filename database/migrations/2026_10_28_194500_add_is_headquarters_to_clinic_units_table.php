<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('clinic_units', 'is_headquarters')) {
            Schema::table('clinic_units', function (Blueprint $table): void {
                $table->boolean('is_headquarters')->default(false)->after('id');
            });
        }

        $settings = DB::table('site_settings')->first();
        if ($settings && ! DB::table('clinic_units')->where('is_headquarters', true)->exists()) {
            $address = $settings->address_full;
            if (! $address) {
                $parts = array_filter([
                    trim(($settings->address_street ?? '').' '.($settings->address_number ?? '')),
                    $settings->address_neighborhood ?? null,
                    trim(($settings->address_city ?? '').($settings->address_state ? '/'.$settings->address_state : '')),
                    $settings->address_zipcode ? 'CEP: '.$settings->address_zipcode : null,
                ]);
                $address = ! empty($parts) ? implode(', ', $parts) : 'Belém - PA';
            }

            DB::table('clinic_units')->insert([
                'is_headquarters' => true,
                'name' => 'Unidade Matriz',
                'slug' => 'unidade-matriz',
                'address_full' => $address,
                'phone' => $settings->phone ?? null,
                'whatsapp' => $settings->whatsapp ?? null,
                'email' => $settings->email ?? null,
                'opening_hours' => $settings->opening_hours ?? null,
                'maps_url' => $settings->maps_url ?? null,
                'maps_iframe' => $settings->maps_iframe ?? null,
                'image_path' => null,
                'order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('clinic_units', 'is_headquarters')) {
            DB::table('clinic_units')->where('is_headquarters', true)->delete();

            Schema::table('clinic_units', function (Blueprint $table): void {
                $table->dropColumn('is_headquarters');
            });
        }
    }
};
