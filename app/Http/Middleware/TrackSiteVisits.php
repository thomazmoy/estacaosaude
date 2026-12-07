<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TrackSiteVisits
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            $this->recordVisit($request);
        }

        return $response;
    }

    protected function shouldTrack(Request $request, Response $response): bool
    {
        if ($request->method() !== 'GET') {
            return false;
        }

        if ($response->getStatusCode() >= 400) {
            return false;
        }

        $path = trim($request->path(), '/');

        // Ignora rotas do painel, Livewire, assets e utilitárias
        if (
            str_starts_with($path, 'admin')
            || str_starts_with($path, 'livewire')
            || str_starts_with($path, 'storage')
            || str_starts_with($path, 'build')
            || str_starts_with($path, 'api')
            || str_starts_with($path, '_')
        ) {
            return false;
        }

        // Ignora extensões de arquivos estáticos
        $extension = pathinfo($path, PATHINFO_EXTENSION);
        if (in_array(strtolower($extension), ['png', 'jpg', 'jpeg', 'svg', 'webp', 'gif', 'ico', 'css', 'js', 'woff', 'woff2', 'ttf', 'map'], true)) {
            return false;
        }

        return true;
    }

    protected function recordVisit(Request $request): void
    {
        try {
            $salt = config('app.key', 'clinicabase-visit-salt');
            $ip = $request->ip() ?? '127.0.0.1';
            $ipHash = hash('sha256', $ip.$salt);

            $userAgent = (string) ($request->userAgent() ?? '');
            $device = 'desktop';

            if (preg_match('/(tablet|ipad|playbook)|(android(?!.*(mobi|opera mini)))/i', $userAgent)) {
                $device = 'tablet';
            } elseif (preg_match('/(mobile|ipod|iphone|android|blackberry|iemobile|opera mini)/i', $userAgent)) {
                $device = 'mobile';
            }

            SiteVisit::create([
                'ip_hash' => $ipHash,
                'path' => '/'.ltrim($request->path(), '/'),
                'method' => 'GET',
                'referer' => Str::limit((string) $request->header('referer'), 500, ''),
                'user_agent' => Str::limit($userAgent, 500, ''),
                'device' => $device,
                'visited_at' => now()->toDateString(),
            ]);
        } catch (\Throwable) {
            // Em caso de exceção de gravação, não interrompe a requisição do usuário
        }
    }
}
