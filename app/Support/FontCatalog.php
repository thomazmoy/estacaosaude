<?php

declare(strict_types=1);

namespace App\Support;

final class FontCatalog
{
    public const DEFAULT_KEY = 'inter';

    /**
     * @return array<string, array{
     *     label: string,
     *     family: string,
     *     bunny_slug: string,
     *     weights: array<int, int>,
     *     category: string
     * }>
     */
    public static function all(): array
    {
        return [
            'cormorant-garamond' => [
                'label' => 'Cormorant Garamond',
                'family' => "'Cormorant Garamond', Georgia, Cambria, serif",
                'bunny_slug' => 'cormorant-garamond',
                'weights' => [300, 400, 500, 600, 700],
                'category' => 'serif',
            ],
            'dm-sans' => [
                'label' => 'DM Sans',
                'family' => "'DM Sans', ui-sans-serif, system-ui, sans-serif",
                'bunny_slug' => 'dm-sans',
                'weights' => [400, 500, 600, 700, 800],
                'category' => 'sans-serif',
            ],
            'inter' => [
                'label' => 'Inter',
                'family' => "'Inter', ui-sans-serif, system-ui, sans-serif",
                'bunny_slug' => 'inter',
                'weights' => [400, 500, 600, 700, 800],
                'category' => 'sans-serif',
            ],
            'lato' => [
                'label' => 'Lato',
                'family' => "'Lato', ui-sans-serif, system-ui, sans-serif",
                'bunny_slug' => 'lato',
                'weights' => [400, 700, 900],
                'category' => 'sans-serif',
            ],
            'league-spartan' => [
                'label' => 'League Spartan',
                'family' => "'League Spartan', ui-sans-serif, system-ui, sans-serif",
                'bunny_slug' => 'league-spartan',
                'weights' => [400, 500, 600, 700, 800],
                'category' => 'sans-serif',
            ],
            'lora' => [
                'label' => 'Lora',
                'family' => "'Lora', Georgia, Cambria, serif",
                'bunny_slug' => 'lora',
                'weights' => [500, 600, 700],
                'category' => 'serif',
            ],
            'montserrat' => [
                'label' => 'Montserrat',
                'family' => "'Montserrat', ui-sans-serif, system-ui, sans-serif",
                'bunny_slug' => 'montserrat',
                'weights' => [400, 500, 600, 700, 800],
                'category' => 'sans-serif',
            ],
            'newsreader' => [
                'label' => 'Newsreader',
                'family' => "'Newsreader', Georgia, Cambria, serif",
                'bunny_slug' => 'newsreader',
                'weights' => [400, 500, 600, 700],
                'category' => 'serif',
            ],
            'nunito-sans' => [
                'label' => 'Nunito Sans',
                'family' => "'Nunito Sans', ui-sans-serif, system-ui, sans-serif",
                'bunny_slug' => 'nunito-sans',
                'weights' => [400, 600, 700, 800],
                'category' => 'sans-serif',
            ],
            'open-sans' => [
                'label' => 'Open Sans',
                'family' => "'Open Sans', ui-sans-serif, system-ui, sans-serif",
                'bunny_slug' => 'open-sans',
                'weights' => [400, 500, 600, 700, 800],
                'category' => 'sans-serif',
            ],
            'outfit' => [
                'label' => 'Outfit',
                'family' => "'Outfit', ui-sans-serif, system-ui, sans-serif",
                'bunny_slug' => 'outfit',
                'weights' => [400, 500, 600, 700, 800],
                'category' => 'sans-serif',
            ],
            'playfair-display' => [
                'label' => 'Playfair Display',
                'family' => "'Playfair Display', Georgia, Cambria, serif",
                'bunny_slug' => 'playfair-display',
                'weights' => [500, 600, 700, 800],
                'category' => 'serif',
            ],
            'plus-jakarta-sans' => [
                'label' => 'Plus Jakarta Sans',
                'family' => "'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif",
                'bunny_slug' => 'plus-jakarta-sans',
                'weights' => [400, 500, 600, 700, 800],
                'category' => 'sans-serif',
            ],
            'poppins' => [
                'label' => 'Poppins',
                'family' => "'Poppins', ui-sans-serif, system-ui, sans-serif",
                'bunny_slug' => 'poppins',
                'weights' => [400, 500, 600, 700, 800],
                'category' => 'sans-serif',
            ],
            'quicksand' => [
                'label' => 'Quicksand',
                'family' => "'Quicksand', ui-sans-serif, system-ui, sans-serif",
                'bunny_slug' => 'quicksand',
                'weights' => [300, 400, 500, 600, 700],
                'category' => 'sans-serif',
            ],
            'roboto' => [
                'label' => 'Roboto',
                'family' => "'Roboto', ui-sans-serif, system-ui, sans-serif",
                'bunny_slug' => 'roboto',
                'weights' => [400, 500, 700],
                'category' => 'sans-serif',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return array_map(
            static fn (array $font): string => $font['label'],
            self::all()
        );
    }

    /**
     * @return array<string, string>
     */
    public static function fontScaleOptions(): array
    {
        return [
            'compact' => 'Compacto (15px)',
            'normal' => 'Padrão (16px)',
            'comfortable' => 'Confortável (17px)',
        ];
    }

    public static function fontScalePx(?string $scale): string
    {
        return match ($scale) {
            'compact' => '15px',
            'comfortable' => '17px',
            default => '16px',
        };
    }

    /**
     * @return array{
     *     label: string,
     *     family: string,
     *     bunny_slug: string,
     *     weights: array<int, int>,
     *     category: string
     * }
     */
    public static function resolve(?string $key): array
    {
        $catalog = self::all();

        if ($key && isset($catalog[$key])) {
            return $catalog[$key];
        }

        return $catalog[self::DEFAULT_KEY];
    }

    public static function stylesheetUrl(?string $headingKey, ?string $bodyKey): string
    {
        $keys = array_values(array_unique([
            array_key_exists((string) $headingKey, self::all()) ? (string) $headingKey : self::DEFAULT_KEY,
            array_key_exists((string) $bodyKey, self::all()) ? (string) $bodyKey : self::DEFAULT_KEY,
        ]));

        $families = [];
        foreach ($keys as $key) {
            $font = self::resolve($key);
            $families[] = $font['bunny_slug'].':'.implode(',', $font['weights']);
        }

        return 'https://fonts.bunny.net/css?family='.implode('|', $families).'&display=swap';
    }
}
