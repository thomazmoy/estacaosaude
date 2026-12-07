@props(['settings'])

@php
    $themeVariables = $settings->getThemeCssVariables();
    $colorScheme = $themeVariables['--theme-color-scheme'];
    unset($themeVariables['--theme-color-scheme']);
@endphp

<meta name="theme-color" content="{{ $themeVariables['--brand-primary'] }}">
<style>
    :root {
        color-scheme: {{ $colorScheme }};
@foreach($themeVariables as $variableName => $variableValue)
        {{ $variableName }}: {{ $variableValue }};
@endforeach
    }

    .bg-brand-primary { background-color: var(--brand-primary); }
    .text-brand-primary { color: var(--brand-primary); }
    .border-brand-primary { border-color: var(--brand-primary); }
    .hover\:bg-brand-primary:hover { background-color: var(--brand-primary); }

    .bg-brand-secondary { background-color: var(--brand-secondary); }
    .text-brand-secondary { color: var(--brand-secondary); }
    .border-brand-secondary { border-color: var(--brand-secondary); }
</style>
