<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TurnstileService
{
    public function verify(?string $responseToken, ?string $remoteIp = null): bool
    {
        $setting = SiteSetting::current();

        if (! $setting->turnstile_enabled) {
            return true;
        }

        if (empty($responseToken) || empty($setting->turnstile_secret_key)) {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(5)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => $setting->turnstile_secret_key,
                'response' => $responseToken,
                'remoteip' => $remoteIp,
            ]);

            return (bool) ($response->json('success') ?? false);
        } catch (\Throwable $e) {
            Log::warning('Falha ao validar token do Cloudflare Turnstile: '.$e->getMessage());

            return false;
        }
    }
}
