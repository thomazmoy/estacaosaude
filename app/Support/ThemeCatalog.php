<?php

declare(strict_types=1);

namespace App\Support;

final class ThemeCatalog
{
    public const DEFAULT_BRAND_PALETTE = 'clinical';

    public const DEFAULT_BACKGROUND = 'snow';

    public const CUSTOM_KEY = 'custom';

    public const DEFAULT_PRIMARY = '#0284c7';

    public const DEFAULT_SECONDARY = '#0f172a';

    public const DEFAULT_ACCENT = '#f59e0b';

    /**
     * @return array<string, array{label: string, primary: string, secondary: string, accent: string}>
     */
    public static function brandPalettes(): array
    {
        return [
            'clinical' => ['label' => 'Azul Clínico', 'primary' => '#0284c7', 'secondary' => '#0f172a', 'accent' => '#f59e0b'],
            'health' => ['label' => 'Verde Saúde', 'primary' => '#059669', 'secondary' => '#064e3b', 'accent' => '#f59e0b'],
            'teal' => ['label' => 'Turquesa', 'primary' => '#0d9488', 'secondary' => '#134e4a', 'accent' => '#f97316'],
            'wellness' => ['label' => 'Roxo Bem-estar', 'primary' => '#7c3aed', 'secondary' => '#3b0764', 'accent' => '#f59e0b'],
            'wine' => ['label' => 'Vinho', 'primary' => '#be123c', 'secondary' => '#4c0519', 'accent' => '#0ea5e9'],
            'graphite' => ['label' => 'Grafite', 'primary' => '#334155', 'secondary' => '#0f172a', 'accent' => '#14b8a6'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function brandPaletteOptions(): array
    {
        return [
            ...array_map(static fn (array $palette): string => $palette['label'], self::brandPalettes()),
            self::CUSTOM_KEY => 'Personalizada',
        ];
    }

    /**
     * @return array<string, array{
     *     label: string,
     *     mode: string,
     *     page: string,
     *     surface: string,
     *     surface_muted: string,
     *     line: string,
     *     ink: string,
     *     ink_muted: string
     * }>
     */
    public static function backgroundPresets(): array
    {
        return [
            'snow' => ['label' => 'Branco Neve', 'mode' => 'light', 'page' => '#f8fafc', 'surface' => '#ffffff', 'surface_muted' => '#f1f5f9', 'line' => '#e2e8f0', 'ink' => '#0f172a', 'ink_muted' => '#475569'],
            'mist' => ['label' => 'Cinza Névoa', 'mode' => 'light', 'page' => '#f3f4f6', 'surface' => '#ffffff', 'surface_muted' => '#e5e7eb', 'line' => '#d1d5db', 'ink' => '#111827', 'ink_muted' => '#4b5563'],
            'ice' => ['label' => 'Azul Gelo', 'mode' => 'light', 'page' => '#eff6ff', 'surface' => '#ffffff', 'surface_muted' => '#dbeafe', 'line' => '#bfdbfe', 'ink' => '#0f172a', 'ink_muted' => '#475569'],
            'cream' => ['label' => 'Creme Suave', 'mode' => 'light', 'page' => '#fbf7f0', 'surface' => '#fffdf9', 'surface_muted' => '#f3ece0', 'line' => '#e7dcc9', 'ink' => '#292524', 'ink_muted' => '#57534e'],
            'graphite' => ['label' => 'Grafite', 'mode' => 'dark', 'page' => '#18181b', 'surface' => '#27272a', 'surface_muted' => '#3f3f46', 'line' => '#52525b', 'ink' => '#fafafa', 'ink_muted' => '#d4d4d8'],
            'midnight' => ['label' => 'Azul Meia-noite', 'mode' => 'dark', 'page' => '#0b1220', 'surface' => '#131c2e', 'surface_muted' => '#1c2842', 'line' => '#2a3a5a', 'ink' => '#f1f5f9', 'ink_muted' => '#cbd5e1'],
            'black' => ['label' => 'Preto Profundo', 'mode' => 'dark', 'page' => '#09090b', 'surface' => '#121214', 'surface_muted' => '#1c1c1f', 'line' => '#2e2e33', 'ink' => '#fafafa', 'ink_muted' => '#d4d4d8'],
            'forest' => ['label' => 'Verde Floresta', 'mode' => 'dark', 'page' => '#0d1a14', 'surface' => '#14261d', 'surface_muted' => '#1c3328', 'line' => '#2b4a3a', 'ink' => '#ecfdf5', 'ink_muted' => '#bbd5c8'],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    public static function backgroundOptions(): array
    {
        $groups = ['Fundo claro' => [], 'Fundo escuro' => []];

        foreach (self::backgroundPresets() as $key => $preset) {
            $groups[$preset['mode'] === 'dark' ? 'Fundo escuro' : 'Fundo claro'][$key] = $preset['label'];
        }

        $groups['Outro'] = [self::CUSTOM_KEY => 'Personalizado'];

        return $groups;
    }

    /**
     * @return array{
     *     mode: string,
     *     page: string,
     *     surface: string,
     *     surface_muted: string,
     *     line: string,
     *     ink: string,
     *     ink_muted: string
     * }
     */
    public static function resolveBackground(?string $preset, ?string $customColor = null, ?string $customMode = null): array
    {
        $presets = self::backgroundPresets();

        if ($preset === self::CUSTOM_KEY && ThemeColors::isValidHex($customColor)) {
            return self::buildCustomBackground(
                ThemeColors::normalize($customColor, '#f8fafc'),
                $customMode === 'dark' ? 'dark' : 'light',
            );
        }

        $resolved = $presets[$preset ?? ''] ?? $presets[self::DEFAULT_BACKGROUND];
        unset($resolved['label']);

        return $resolved;
    }

    /**
     * @return array{
     *     mode: string,
     *     page: string,
     *     surface: string,
     *     surface_muted: string,
     *     line: string,
     *     ink: string,
     *     ink_muted: string
     * }
     */
    private static function buildCustomBackground(string $page, string $mode): array
    {
        if ($mode === 'dark') {
            return [
                'mode' => 'dark',
                'page' => $page,
                'surface' => ThemeColors::mix('#ffffff', $page, 6),
                'surface_muted' => ThemeColors::mix('#ffffff', $page, 11),
                'line' => ThemeColors::mix('#ffffff', $page, 18),
                'ink' => '#f1f5f9',
                'ink_muted' => '#cbd5e1',
            ];
        }

        return [
            'mode' => 'light',
            'page' => $page,
            'surface' => '#ffffff',
            'surface_muted' => ThemeColors::mix('#0f172a', $page, 6),
            'line' => ThemeColors::mix('#0f172a', $page, 14),
            'ink' => '#0f172a',
            'ink_muted' => '#475569',
        ];
    }

    /**
     * Gera todas as variáveis CSS do tema a partir das cores e do fundo escolhidos.
     *
     * @return array<string, string>
     */
    public static function cssVariables(?string $primary, ?string $secondary, ?string $accent, ?string $backgroundPreset, ?string $backgroundColor = null, ?string $backgroundMode = null): array
    {
        $primary = ThemeColors::normalize($primary, self::DEFAULT_PRIMARY);
        $secondary = ThemeColors::normalize($secondary, self::DEFAULT_SECONDARY);
        $accent = ThemeColors::normalize($accent, self::DEFAULT_ACCENT);
        $background = self::resolveBackground($backgroundPreset, $backgroundColor, $backgroundMode);
        $isDark = $background['mode'] === 'dark';
        $surface = $background['surface'];

        [$tint50, $tint100, $tint200] = $isDark ? [12, 20, 32] : [5, 12, 25];

        $tintHundred = ThemeColors::mix($primary, $surface, $tint100);
        $brandStrongBase = $isDark
            ? ThemeColors::mix($primary, '#ffffff', 70)
            : ThemeColors::mix($primary, '#000000', 80);

        $chrome = self::chromeBackground($secondary);

        return [
            '--brand-primary' => $primary,
            '--brand-secondary' => $secondary,
            '--brand-accent' => $accent,

            '--color-sky-950' => ThemeColors::mix($primary, '#000000', 40),
            '--color-sky-900' => ThemeColors::mix($primary, '#000000', 55),
            '--color-sky-800' => ThemeColors::mix($primary, '#000000', 70),
            '--color-sky-700' => ThemeColors::mix($primary, '#000000', 85),
            '--color-sky-600' => $primary,
            '--color-sky-500' => ThemeColors::mix($primary, '#ffffff', 85),
            '--color-sky-400' => ThemeColors::mix($primary, '#ffffff', 65),
            '--color-sky-300' => ThemeColors::mix($primary, '#ffffff', 45),
            '--color-sky-200' => ThemeColors::mix($primary, $surface, $tint200),
            '--color-sky-100' => $tintHundred,
            '--color-sky-50' => ThemeColors::mix($primary, $surface, $tint50),

            '--color-slate-950' => ThemeColors::mix($secondary, '#000000', 85),
            '--color-slate-900' => $secondary,
            '--color-slate-800' => ThemeColors::mix($secondary, '#000000', 80),
            '--color-slate-700' => ThemeColors::mix($secondary, '#000000', 65),

            '--theme-page' => $background['page'],
            '--theme-surface' => $surface,
            '--theme-surface-muted' => $background['surface_muted'],
            '--theme-line' => $background['line'],
            '--theme-ink' => $background['ink'],
            '--theme-ink-muted' => $background['ink_muted'],
            '--theme-brand' => ThemeColors::ensureContrast($primary, $surface),
            '--theme-brand-strong' => ThemeColors::ensureContrast($brandStrongBase, $tintHundred),
            '--theme-on-primary' => ThemeColors::readableTextOn($primary),
            '--theme-accent' => $accent,
            '--theme-accent-soft' => ThemeColors::mix($accent, $surface, $isDark ? 22 : 12),
            '--theme-accent-ink' => ThemeColors::ensureContrast($accent, ThemeColors::mix($accent, $surface, $isDark ? 22 : 12)),
            '--theme-on-accent' => ThemeColors::readableTextOn($accent),
            '--theme-color-scheme' => $background['mode'],

            '--theme-chrome' => $chrome,
            '--theme-chrome-line' => ThemeColors::mix('#ffffff', $chrome, 14),
            '--theme-chrome-ink' => ThemeColors::ensureContrast('#f8fafc', $chrome, 12.0),
            '--theme-chrome-muted' => ThemeColors::ensureContrast(ThemeColors::mix('#ffffff', $chrome, 82), $chrome, 8.5),
            '--theme-chrome-subtle' => ThemeColors::ensureContrast(ThemeColors::mix('#ffffff', $chrome, 68), $chrome, 6.0),
            '--theme-chrome-brand' => ThemeColors::ensureContrast(ThemeColors::mix($primary, '#ffffff', 55), $chrome, 7.0),
        ];
    }

    /**
     * Fundo do rodapé e da barra superior: usa a cor secundária, escurecida quando necessário para ser sempre escuro.
     */
    public static function chromeBackground(string $secondary): string
    {
        $color = $secondary;

        for ($weight = 100; $weight >= 20 && ThemeColors::luminance($color) > 0.05; $weight -= 10) {
            $color = ThemeColors::mix($secondary, '#000000', $weight);
        }

        return $color;
    }

    /**
     * Avisos de contraste (WCAG AA) para exibição no painel; não bloqueiam o salvamento.
     *
     * @return array<int, string>
     */
    public static function contrastWarnings(?string $primary, ?string $accent, ?string $backgroundPreset, ?string $backgroundColor = null, ?string $backgroundMode = null): array
    {
        $primary = ThemeColors::normalize($primary, self::DEFAULT_PRIMARY);
        $accent = ThemeColors::normalize($accent, self::DEFAULT_ACCENT);
        $background = self::resolveBackground($backgroundPreset, $backgroundColor, $backgroundMode);
        $warnings = [];

        $onPrimary = ThemeColors::contrastRatio('#ffffff', $primary);
        if ($onPrimary < ThemeColors::MIN_COMPONENT_CONTRAST) {
            $warnings[] = sprintf('Texto branco sobre a cor primária tem contraste %.1f:1 (mínimo recomendado 3:1 para botões). Os botões ficarão difíceis de ler; prefira um tom mais escuro.', $onPrimary);
        }

        $inkOnPage = ThemeColors::contrastRatio($background['ink'], $background['page']);
        if ($inkOnPage < ThemeColors::MIN_TEXT_CONTRAST) {
            $warnings[] = sprintf('O texto sobre o fundo escolhido tem contraste %.1f:1 (mínimo recomendado 4.5:1). Ajuste a cor de fundo ou o modo claro/escuro.', $inkOnPage);
        }

        $mutedOnPage = ThemeColors::contrastRatio($background['ink_muted'], $background['page']);
        if ($inkOnPage >= ThemeColors::MIN_TEXT_CONTRAST && $mutedOnPage < ThemeColors::MIN_TEXT_CONTRAST) {
            $warnings[] = sprintf('O texto secundário sobre o fundo escolhido tem contraste %.1f:1 (mínimo recomendado 4.5:1).', $mutedOnPage);
        }

        $onAccent = ThemeColors::contrastRatio(ThemeColors::readableTextOn($accent), $accent);
        if ($onAccent < ThemeColors::MIN_TEXT_CONTRAST) {
            $warnings[] = sprintf('Os selos com a cor de destaque terão contraste %.1f:1 (mínimo recomendado 4.5:1).', $onAccent);
        }

        return $warnings;
    }
}
