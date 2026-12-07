@props(['settings'])

@php
    $headingFamily = $settings->getHeadingFontFamily();
    $bodyFamily = $settings->getBodyFontFamily();
    $fontScalePx = $settings->getFontScalePx();
    $fontsUrl = $settings->getFontsStylesheetUrl();
@endphp

<link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
<link rel="stylesheet" href="{{ $fontsUrl }}">
<style>
    :root {
        --font-body: {!! $bodyFamily !!};
        --font-heading: {!! $headingFamily !!};
        --font-size-base: {{ $fontScalePx }};
    }
</style>
