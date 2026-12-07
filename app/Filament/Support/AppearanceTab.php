<?php

declare(strict_types=1);

namespace App\Filament\Support;

use App\Support\FontCatalog;
use App\Support\ThemeCatalog;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;

final class AppearanceTab
{
    private const HEX_REGEX = '/^#[0-9a-fA-F]{6}$/';

    public static function make(): Tab
    {
        return Tab::make('Aparência & Cores')
            ->icon(Heroicon::OutlinedSwatch)
            ->schema([
                self::brandSection(),
                self::backgroundSection(),
                self::previewSection(),
                self::typographySection(),
            ]);
    }

    private static function brandSection(): Section
    {
        return Section::make('Cores da Marca')
            ->description('Escolha uma paleta pronta ou personalize. A primária colore botões, links e ícones; a secundária, a barra superior e o rodapé; o destaque, selos e promoções.')
            ->schema([
                Select::make('brand_palette')
                    ->label('Paleta de marca')
                    ->options(ThemeCatalog::brandPaletteOptions())
                    ->default(ThemeCatalog::DEFAULT_BRAND_PALETTE)
                    ->selectablePlaceholder(false)
                    ->live()
                    ->afterStateUpdated(function (?string $state, Set $set): void {
                        $palette = ThemeCatalog::brandPalettes()[$state ?? ''] ?? null;

                        if ($palette === null) {
                            return;
                        }

                        $set('primary_color', $palette['primary']);
                        $set('secondary_color', $palette['secondary']);
                        $set('accent_color', $palette['accent']);
                    }),
                Grid::make(3)->schema([
                    ColorPicker::make('primary_color')
                        ->label('Cor Primária')
                        ->default(ThemeCatalog::DEFAULT_PRIMARY)
                        ->regex(self::HEX_REGEX)
                        ->live()
                        ->afterStateUpdated(fn (Set $set) => $set('brand_palette', ThemeCatalog::CUSTOM_KEY)),
                    ColorPicker::make('secondary_color')
                        ->label('Cor Secundária')
                        ->default(ThemeCatalog::DEFAULT_SECONDARY)
                        ->regex(self::HEX_REGEX)
                        ->live()
                        ->afterStateUpdated(fn (Set $set) => $set('brand_palette', ThemeCatalog::CUSTOM_KEY)),
                    ColorPicker::make('accent_color')
                        ->label('Cor de Destaque')
                        ->default(ThemeCatalog::DEFAULT_ACCENT)
                        ->regex(self::HEX_REGEX)
                        ->live()
                        ->afterStateUpdated(fn (Set $set) => $set('brand_palette', ThemeCatalog::CUSTOM_KEY)),
                ]),
                Actions::make([
                    Action::make('resetBrandColors')
                        ->label('Restaurar cores padrão da marca')
                        ->color('gray')
                        ->action(function (Set $set): void {
                            $default = ThemeCatalog::brandPalettes()[ThemeCatalog::DEFAULT_BRAND_PALETTE];
                            $set('brand_palette', ThemeCatalog::DEFAULT_BRAND_PALETTE);
                            $set('primary_color', $default['primary']);
                            $set('secondary_color', $default['secondary']);
                            $set('accent_color', $default['accent']);
                        }),
                ]),
            ]);
    }

    private static function backgroundSection(): Section
    {
        return Section::make('Fundo do Site')
            ->description('Escolha um padrão de fundo claro ou escuro já configurado, ou defina uma cor própria.')
            ->schema([
                Select::make('background_preset')
                    ->label('Padrão de fundo')
                    ->options(ThemeCatalog::backgroundOptions())
                    ->default(ThemeCatalog::DEFAULT_BACKGROUND)
                    ->selectablePlaceholder(false)
                    ->live()
                    ->required(),
                Grid::make(2)
                    ->visible(fn (Get $get): bool => $get('background_preset') === ThemeCatalog::CUSTOM_KEY)
                    ->schema([
                        ColorPicker::make('background_color')
                            ->label('Cor de fundo personalizada')
                            ->regex(self::HEX_REGEX)
                            ->live()
                            ->required(fn (Get $get): bool => $get('background_preset') === ThemeCatalog::CUSTOM_KEY),
                        ToggleButtons::make('background_mode')
                            ->label('Modo do fundo')
                            ->options(['light' => 'Claro (texto escuro)', 'dark' => 'Escuro (texto claro)'])
                            ->default('light')
                            ->inline()
                            ->live(),
                    ]),
                Actions::make([
                    Action::make('resetBackground')
                        ->label('Restaurar fundo padrão')
                        ->color('gray')
                        ->action(function (Set $set): void {
                            $set('background_preset', ThemeCatalog::DEFAULT_BACKGROUND);
                            $set('background_color', null);
                            $set('background_mode', 'light');
                        }),
                ]),
            ]);
    }

    private static function previewSection(): Section
    {
        return Section::make('Pré-visualização e Acessibilidade')
            ->schema([
                Placeholder::make('theme_preview')
                    ->label('Pré-visualização em tempo real')
                    ->columnSpanFull()
                    ->content(fn (Get $get): HtmlString => self::previewHtml($get)),
                Placeholder::make('theme_contrast')
                    ->label('Verificação de contraste')
                    ->columnSpanFull()
                    ->content(fn (Get $get): HtmlString => self::contrastHtml($get)),
            ]);
    }

    private static function previewHtml(Get $get): HtmlString
    {
        $variables = self::variablesFromState($get);
        $primary = $variables['--brand-primary'];
        $onPrimary = $variables['--theme-on-primary'];

        $html = '<div style="border-radius:1rem;overflow:hidden;border:1px solid '.$variables['--theme-line'].';background:'.$variables['--theme-page'].';color:'.$variables['--theme-ink'].';">'
            .'<div style="background:'.$variables['--brand-secondary'].';color:#e2e8f0;font-size:.7rem;padding:.4rem 1rem;">Atendimento rápido · (00) 0000-0000</div>'
            .'<div style="background:'.$variables['--theme-surface'].';border-bottom:1px solid '.$variables['--theme-line'].';padding:.75rem 1rem;display:flex;gap:1.25rem;align-items:center;font-size:.8rem;">'
            .'<strong style="color:'.$variables['--theme-brand'].';">Clínica</strong>'
            .'<span style="color:'.$variables['--theme-ink-muted'].';">Consultas</span><span style="color:'.$variables['--theme-ink-muted'].';">Exames</span><span style="color:'.$variables['--theme-ink-muted'].';">Equipe</span></div>'
            .'<div style="padding:1.5rem;">'
            .'<span style="display:inline-block;background:'.$variables['--theme-accent'].';color:'.$variables['--theme-on-accent'].';font-size:.65rem;font-weight:700;padding:.2rem .6rem;border-radius:9999px;margin-bottom:.6rem;">MAIS ESCOLHIDO</span>'
            .'<h3 style="margin:0 0 .4rem 0;font-size:1.3rem;font-weight:800;color:'.$variables['--theme-ink'].';">Cuidado médico com tecnologia e precisão</h3>'
            .'<p style="margin:0 0 1rem 0;font-size:.9rem;color:'.$variables['--theme-ink-muted'].';">Agende sua consulta presencial ou online com especialistas dedicados ao seu bem-estar.</p>'
            .'<span style="display:inline-block;background:'.$primary.';color:'.$onPrimary.';font-weight:600;font-size:.85rem;padding:.55rem 1.1rem;border-radius:.65rem;margin-right:.75rem;">Agendar atendimento</span>'
            .'<a style="color:'.$variables['--theme-brand'].';font-size:.85rem;font-weight:600;">Saiba mais →</a>'
            .'<div style="margin-top:1rem;background:'.$variables['--theme-surface'].';border:1px solid '.$variables['--theme-line'].';border-radius:.8rem;padding:.9rem;font-size:.85rem;">'
            .'<strong>Cartão de benefícios</strong><div style="color:'.$variables['--theme-ink-muted'].';">Descontos em consultas e exames.</div></div>'
            .'</div></div>';

        return new HtmlString($html);
    }

    private static function contrastHtml(Get $get): HtmlString
    {
        $warnings = ThemeCatalog::contrastWarnings(
            $get('primary_color'),
            $get('accent_color'),
            $get('background_preset'),
            $get('background_color'),
            $get('background_mode'),
        );

        if ($warnings === []) {
            return new HtmlString('<span style="color:#15803d;font-weight:600;">✓ Contraste adequado nas combinações principais.</span>');
        }

        $items = implode('', array_map(static fn (string $warning): string => '<li>'.e($warning).'</li>', $warnings));

        return new HtmlString('<ul style="color:#b45309;font-size:.875rem;list-style:disc;padding-left:1.25rem;">'.$items.'</ul>');
    }

    /**
     * @return array<string, string>
     */
    private static function variablesFromState(Get $get): array
    {
        return ThemeCatalog::cssVariables(
            $get('primary_color'),
            $get('secondary_color'),
            $get('accent_color'),
            $get('background_preset'),
            $get('background_color'),
            $get('background_mode'),
        );
    }

    private static function typographySection(): Section
    {
        return
Section::make('Tipografia do Site Institucional')
    ->description('Personalize as fontes dos títulos e do corpo de texto do site público. As fontes são carregadas via Bunny Fonts (compatível com LGPD).')
    ->schema([
        Grid::make(3)->schema([
            Select::make('heading_font')
                ->label('Fonte dos Títulos')
                ->options(FontCatalog::options())
                ->default(FontCatalog::DEFAULT_KEY)
                ->searchable()
                ->selectablePlaceholder(false)
                ->live()
                ->required(),
            Select::make('body_font')
                ->label('Fonte do Corpo de Texto')
                ->options(FontCatalog::options())
                ->default(FontCatalog::DEFAULT_KEY)
                ->searchable()
                ->selectablePlaceholder(false)
                ->live()
                ->required(),
            Select::make('font_scale')
                ->label('Tamanho Base do Texto')
                ->options(FontCatalog::fontScaleOptions())
                ->default('normal')
                ->selectablePlaceholder(false)
                ->live()
                ->required(),
        ]),

        Placeholder::make('typography_preview')
            ->label('Pré-visualização em Tempo Real')
            ->columnSpanFull()
            ->content(function ($get): HtmlString {
                $headingKey = (string) ($get('heading_font') ?: FontCatalog::DEFAULT_KEY);
                $bodyKey = (string) ($get('body_font') ?: FontCatalog::DEFAULT_KEY);
                $scaleKey = (string) ($get('font_scale') ?: 'normal');

                $headingFont = FontCatalog::resolve($headingKey);
                $bodyFont = FontCatalog::resolve($bodyKey);
                $scalePx = FontCatalog::fontScalePx($scaleKey);
                $cssUrl = FontCatalog::stylesheetUrl($headingKey, $bodyKey);
                $primary = e((string) ($get('primary_color') ?: '#0284c7'));

                return new HtmlString('
                                <link rel="stylesheet" href="'.e($cssUrl).'">
                                <div style="border-radius: 1rem; border: 1px solid rgba(148, 163, 184, 0.25); background: #ffffff; color: #0f172a; padding: 1.5rem; font-family: '.$bodyFont['family'].'; font-size: '.$scalePx.';">
                                    <span style="display: inline-block; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: '.$primary.'; margin-bottom: 0.5rem;">Exemplo de Seção Institucional</span>
                                    <h3 style="font-family: '.$headingFont['family'].'; font-size: 1.5rem; font-weight: 800; line-height: 1.25; margin: 0 0 0.5rem 0; color: #0f172a;">
                                        Cuidado Médico Humanizado com Tecnologia e Precisão
                                    </h3>
                                    <p style="margin: 0 0 1rem 0; color: #475569; line-height: 1.6; font-size: 0.95em;">
                                        Agende sua consulta presencial ou online com especialistas dedicados ao seu bem-estar. Este texto demonstra como o corpo de texto será exibido aos visitantes.
                                    </p>
                                    <span style="display: inline-block; background: '.$primary.'; color: #ffffff; font-weight: 600; font-size: 0.85em; padding: 0.55rem 1.1rem; border-radius: 0.65rem;">
                                        Agendar Atendimento
                                    </span>
                                </div>
                            ');
            }),
    ]);
    }
}
