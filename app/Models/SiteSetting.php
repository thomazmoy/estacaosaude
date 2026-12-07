<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\FontCatalog;
use App\Support\ThemeCatalog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $fillable = [
        'clinic_name',
        'clinic_slogan',
        'logo_path',
        'logo_dark_path',
        'favicon_path',
        'phone',
        'whatsapp',
        'email',
        'address_full',
        'address_street',
        'address_number',
        'address_neighborhood',
        'address_city',
        'address_state',
        'address_zipcode',
        'opening_hours',
        'maps_url',
        'maps_iframe',
        'instagram_url',
        'facebook_url',
        'youtube_url',
        'linkedin_url',
        'turnstile_site_key',
        'turnstile_secret_key',
        'turnstile_enabled',
        'benefit_card_enabled',
        'benefit_card_name',
        'benefit_card_logo_path',
        'benefit_card_image_path',
        'convenios_enabled',
        'units_enabled',
        'online_booking_enabled',
        'deposit_enabled',
        'deposit_type',
        'deposit_amount',
        'deposit_pix_key_type',
        'deposit_pix_key',
        'deposit_payment_instructions',
        'deposit_expiration_hours',
        'deposit_refund_hours_limit',
        'deposit_rules_text',
        'deposit_refund_rules_text',
        'telemedicine_enabled',
        'telemedicine_default_platform',
        'telemedicine_terms_text',
        'telemedicine_instructions',
        'show_prices_on_site',
        'featured_price_mode',
        'consultations_enabled',
        'exams_enabled',
        'combos_enabled',
        'therapies_enabled',
        'dentistry_enabled',
        'team_enabled',
        'show_consultation_prices',
        'show_exam_prices',
        'show_combo_prices',
        'show_therapy_prices',
        'show_dentistry_prices',
        'primary_color',
        'secondary_color',
        'accent_color',
        'brand_palette',
        'background_preset',
        'background_color',
        'background_mode',
        'heading_font',
        'body_font',
        'font_scale',
    ];

    protected $hidden = [
        'turnstile_secret_key',
    ];

    protected static function booted(): void
    {
        static::saved(function (SiteSetting $settings): void {
            if (Schema::hasTable('clinic_units')) {
                ClinicUnit::syncHeadquarters($settings);
            }

            if (Schema::hasTable('menu_items') && filled($settings->benefit_card_name)) {
                MenuItem::where('system_key', 'cartao')
                    ->orWhere('url', '/cartao-de-beneficios')
                    ->update(['label' => $settings->benefit_card_name]);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'turnstile_secret_key' => 'encrypted',
            'turnstile_enabled' => 'boolean',
            'benefit_card_enabled' => 'boolean',
            'convenios_enabled' => 'boolean',
            'units_enabled' => 'boolean',
            'online_booking_enabled' => 'boolean',
            'deposit_enabled' => 'boolean',
            'deposit_amount' => 'float',
            'deposit_expiration_hours' => 'integer',
            'deposit_refund_hours_limit' => 'integer',
            'telemedicine_enabled' => 'boolean',
            'show_prices_on_site' => 'boolean',
            'featured_price_mode' => 'string',
            'consultations_enabled' => 'boolean',
            'exams_enabled' => 'boolean',
            'combos_enabled' => 'boolean',
            'therapies_enabled' => 'boolean',
            'dentistry_enabled' => 'boolean',
            'team_enabled' => 'boolean',
            'show_consultation_prices' => 'boolean',
            'show_exam_prices' => 'boolean',
            'show_combo_prices' => 'boolean',
            'show_therapy_prices' => 'boolean',
            'show_dentistry_prices' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'clinic_name' => 'Clínica Base',
            'benefit_card_name' => 'Cartão de Benefícios',
            'primary_color' => '#0284c7',
            'secondary_color' => '#0f172a',
        ]);
    }

    public function getLogoBase64(?bool $preferDark = false): ?string
    {
        $path = ($preferDark && filled($this->logo_dark_path)) ? $this->logo_dark_path : $this->logo_path;

        if (blank($path)) {
            return null;
        }

        $fullPath = storage_path('app/public/'.ltrim((string) $path, '/'));
        if (! file_exists($fullPath)) {
            $fullPath = public_path('storage/'.ltrim((string) $path, '/'));
        }

        if (! file_exists($fullPath)) {
            return null;
        }

        $mime = mime_content_type($fullPath) ?: 'image/png';
        $data = file_get_contents($fullPath);

        if ($data === false) {
            return null;
        }

        return 'data:'.$mime.';base64,'.base64_encode($data);
    }

    /**
     * @return array<string, string>
     */
    public function getThemeCssVariables(): array
    {
        return ThemeCatalog::cssVariables(
            $this->primary_color,
            $this->secondary_color,
            $this->accent_color,
            $this->background_preset,
            $this->background_color,
            $this->background_mode,
        );
    }

    public function getHeadingFontFamily(): string
    {
        return FontCatalog::resolve($this->heading_font)['family'];
    }

    public function getBodyFontFamily(): string
    {
        return FontCatalog::resolve($this->body_font)['family'];
    }

    public function getFontScalePx(): string
    {
        return FontCatalog::fontScalePx($this->font_scale);
    }

    public function getFontsStylesheetUrl(): string
    {
        return FontCatalog::stylesheetUrl($this->heading_font, $this->body_font);
    }

    public function getBenefitCardTitleAttribute(): string
    {
        return filled($this->benefit_card_name) ? trim((string) $this->benefit_card_name) : 'Cartão de Benefícios';
    }

    public function getFormattedAddressAttribute(): string
    {
        if (filled($this->address_full)) {
            return $this->address_full;
        }

        $parts = array_filter([
            trim(($this->address_street ?? '').' '.($this->address_number ?? '')),
            $this->address_neighborhood ?? null,
            trim(($this->address_city ?? '').($this->address_state ? '/'.$this->address_state : '')),
            $this->address_zipcode ? 'CEP: '.$this->address_zipcode : null,
        ]);

        return ! empty($parts) ? implode(', ', $parts) : 'Belém - PA';
    }

    public function getWhatsappAppointmentUrl(?string $serviceName = null, ?string $unitName = null, ?string $phone = null): string
    {
        $rawPhone = $phone ?: $this->whatsapp;
        $digits = preg_replace('/\D/', '', (string) ($rawPhone ?? ''));
        if (blank($digits)) {
            return '#';
        }

        if (strlen((string) $digits) <= 11 && ! str_starts_with((string) $digits, '55')) {
            $digits = '55'.$digits;
        }

        $clinicName = $this->clinic_name ?: 'Clínica Base';

        if (filled($serviceName) && filled($unitName)) {
            $message = "Olá! Gostaria de informações e agendar {$serviceName} na unidade {$unitName} da {$clinicName}.";
        } elseif (filled($serviceName)) {
            $message = "Olá! Gostaria de informações e agendar {$serviceName} na {$clinicName}.";
        } elseif (filled($unitName)) {
            $message = "Olá! Gostaria de informações e agendar um atendimento na unidade {$unitName} da {$clinicName}.";
        } else {
            $message = "Olá! Gostaria de informações e agendar um atendimento na {$clinicName}.";
        }

        return 'https://wa.me/'.$digits.'?text='.rawurlencode($message);
    }
}
