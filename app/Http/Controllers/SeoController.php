<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Slug;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $staticPaths = [
            '',
            'sobre',
            'consultas',
            'exames',
            'combos',
            'equipe',
            'blog',
            'cartao-de-beneficios',
            'contato',
            'agendamento-online',
        ];

        $dynamicSlugs = Slug::where('is_active', true)->pluck('path')->all();
        $allPaths = array_unique(array_merge($staticPaths, $dynamicSlugs));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.PHP_EOL;

        foreach ($allPaths as $path) {
            $url = url('/'.ltrim($path, '/'));
            $priority = $path === '' ? '1.0' : '0.8';

            $xml .= '  <url>'.PHP_EOL;
            $xml .= '    <loc>'.htmlspecialchars($url, ENT_XML1).'</loc>'.PHP_EOL;
            $xml .= '    <lastmod>'.date('Y-m-d').'</lastmod>'.PHP_EOL;
            $xml .= '    <changefreq>weekly</changefreq>'.PHP_EOL;
            $xml .= '    <priority>'.$priority.'</priority>'.PHP_EOL;
            $xml .= '  </url>'.PHP_EOL;
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml',
        ]);
    }

    public function robots(): Response
    {
        $content = "User-agent: *\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /agendamento/confirmado\n";
        $content .= "Disallow: /agendamento/cancelar/\n";
        $content .= "Allow: /\n\n";
        $content .= 'Sitemap: '.url('/sitemap.xml')."\n";

        return response($content, 200, [
            'Content-Type' => 'text/plain',
        ]);
    }
}
