<?php

declare(strict_types=1);

namespace App\Support;

final class ThemeColors
{
    public const MIN_TEXT_CONTRAST = 4.5;

    public const MIN_COMPONENT_CONTRAST = 3.0;

    public static function isValidHex(?string $color): bool
    {
        return is_string($color) && preg_match('/^#[0-9a-fA-F]{6}$/', $color) === 1;
    }

    public static function normalize(?string $color, string $fallback): string
    {
        return self::isValidHex($color) ? strtolower((string) $color) : strtolower($fallback);
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    public static function toRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');

        return [
            (int) hexdec(substr($hex, 0, 2)),
            (int) hexdec(substr($hex, 2, 2)),
            (int) hexdec(substr($hex, 4, 2)),
        ];
    }

    public static function toHex(int $red, int $green, int $blue): string
    {
        return sprintf(
            '#%02x%02x%02x',
            max(0, min(255, $red)),
            max(0, min(255, $green)),
            max(0, min(255, $blue)),
        );
    }

    /**
     * Mistura $colorA (com $weightA percentual) e $colorB, em sRGB, igual ao color-mix do CSS.
     */
    public static function mix(string $colorA, string $colorB, int $weightA): string
    {
        $weight = max(0, min(100, $weightA)) / 100;
        [$ar, $ag, $ab] = self::toRgb($colorA);
        [$br, $bg, $bb] = self::toRgb($colorB);

        return self::toHex(
            (int) round($ar * $weight + $br * (1 - $weight)),
            (int) round($ag * $weight + $bg * (1 - $weight)),
            (int) round($ab * $weight + $bb * (1 - $weight)),
        );
    }

    public static function luminance(string $hex): float
    {
        $channels = array_map(static function (int $value): float {
            $channel = $value / 255;

            return $channel <= 0.03928 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4;
        }, self::toRgb($hex));

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }

    public static function contrastRatio(string $foreground, string $background): float
    {
        $first = self::luminance($foreground);
        $second = self::luminance($background);

        return (max($first, $second) + 0.05) / (min($first, $second) + 0.05);
    }

    public static function isDark(string $hex): bool
    {
        return self::luminance($hex) < 0.18;
    }

    public static function readableTextOn(string $background): string
    {
        return self::contrastRatio('#ffffff', $background) >= self::contrastRatio('#0f172a', $background)
            ? '#ffffff'
            : '#0f172a';
    }

    /**
     * Aproxima $foreground de branco (fundo escuro) ou preto (fundo claro) até atingir o contraste mínimo.
     */
    public static function ensureContrast(string $foreground, string $background, float $minimum = self::MIN_TEXT_CONTRAST): string
    {
        $target = self::isDark($background) ? '#ffffff' : '#000000';
        $color = $foreground;

        for ($weight = 100; $weight >= 0 && self::contrastRatio($color, $background) < $minimum; $weight -= 5) {
            $color = self::mix($foreground, $target, $weight);
        }

        return $color;
    }
}
