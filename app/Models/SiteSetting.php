<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'clinic_name',
        'clinic_slogan',
        'logo_path',
        'favicon_path',
        'phone',
        'whatsapp',
        'email',
        'address_street',
        'address_number',
        'address_neighborhood',
        'address_city',
        'address_state',
        'address_zipcode',
        'opening_hours',
        'maps_url',
        'instagram_url',
        'facebook_url',
        'youtube_url',
        'linkedin_url',
        'turnstile_site_key',
        'turnstile_secret_key',
        'turnstile_enabled',
        'primary_color',
        'secondary_color',
    ];

    protected $hidden = [
        'turnstile_secret_key',
    ];

    protected function casts(): array
    {
        return [
            'turnstile_secret_key' => 'encrypted',
            'turnstile_enabled' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'clinic_name' => 'Clínica Base',
            'primary_color' => '#0284c7',
            'secondary_color' => '#0f172a',
        ]);
    }
}
