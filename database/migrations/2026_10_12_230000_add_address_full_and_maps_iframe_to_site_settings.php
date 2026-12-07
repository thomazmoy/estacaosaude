<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->text('address_full')->nullable()->after('email');
            $table->text('maps_iframe')->nullable()->after('maps_url');
        });

        // Migra o endereço existente para o novo campo address_full
        $setting = SiteSetting::first();
        if ($setting) {
            $parts = array_filter([
                trim(($setting->address_street ?? '').' '.($setting->address_number ?? '')),
                $setting->address_neighborhood ?? null,
                trim(($setting->address_city ?? '').($setting->address_state ? '/'.$setting->address_state : '')),
                $setting->address_zipcode ? 'CEP: '.$setting->address_zipcode : null,
            ]);

            if (! empty($parts)) {
                $setting->update([
                    'address_full' => implode(', ', $parts),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['address_full', 'maps_iframe']);
        });
    }
};
