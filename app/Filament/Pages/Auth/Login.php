<?php

declare(strict_types=1);

namespace App\Filament\Pages\Auth;

use App\Models\SiteSetting;
use App\Services\TurnstileService;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    public ?string $turnstileToken = null;

    public function form(Schema $schema): Schema
    {
        $components = [
            $this->getEmailFormComponent(),
            $this->getPasswordFormComponent(),
            $this->getRememberFormComponent(),
        ];

        $settings = SiteSetting::current();
        if ($this->isTurnstileEnabled($settings)) {
            $components[] = View::make('filament.auth.turnstile')
                ->viewData([
                    'siteKey' => $settings->turnstile_site_key,
                ]);
        }

        return $schema->components($components);
    }

    public function authenticate(): ?LoginResponse
    {
        $settings = SiteSetting::current();

        if ($this->isTurnstileEnabled($settings)) {
            $turnstile = app(TurnstileService::class);

            if (! $turnstile->verify($this->turnstileToken, request()->ip())) {
                $this->dispatch('reset-turnstile');
                $this->turnstileToken = null;

                throw ValidationException::withMessages([
                    'turnstileToken' => 'Validação anti-spam falhou. Por favor, confirme o desafio do Cloudflare Turnstile.',
                ]);
            }
        }

        try {
            return parent::authenticate();
        } catch (\Throwable $e) {
            if ($this->isTurnstileEnabled($settings)) {
                $this->dispatch('reset-turnstile');
                $this->turnstileToken = null;
            }

            throw $e;
        }
    }

    protected function isTurnstileEnabled(SiteSetting $settings): bool
    {
        return (bool) ($settings->turnstile_enabled && filled($settings->turnstile_site_key) && filled($settings->turnstile_secret_key));
    }
}
