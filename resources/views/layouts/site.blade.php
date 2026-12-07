<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    {{-- SEO Meta Tags --}}
    <title>@yield('meta_title', ($page->meta_title ?? null) ?: ($settings->clinic_name . ' | Saúde Integrada e Exames'))</title>
    <meta name="description" content="@yield('meta_description', ($page->meta_description ?? null) ?: ($settings->clinic_slogan ?? (($settings->online_booking_enabled ?? true) ? 'Cuidado médico de excelência, especialistas dedicados e agendamento online imediato.' : 'Cuidado médico de excelência, especialistas dedicados e atendimento humanizado.')))">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('meta_title', $settings->clinic_name)">
    <meta property="og:description" content="@yield('meta_description', $settings->clinic_slogan)">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">

    {{-- Twitter --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('meta_title', $settings->clinic_name)">
    <meta name="twitter:description" content="@yield('meta_description', $settings->clinic_slogan)">

    {{-- Favicon --}}
    @if($settings->favicon_path)
        <link rel="icon" href="{{ asset('storage/' . ltrim($settings->favicon_path, '/')) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif

    {{-- Tipografia Personalizável --}}
    <x-site.typography-head :settings="$settings" />

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Cloudflare Turnstile Script se habilitado --}}
    @if($settings->turnstile_enabled)
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif

    {{-- Schema.org MedicalClinic --}}
    <script type="application/ld+json">
    {
        "{!! '@context' !!}": "https://schema.org",
        "{!! '@type' !!}": "MedicalClinic",
        "name": "{{ $settings->clinic_name }}",
        "description": "{{ $settings->clinic_slogan }}",
        "url": "{{ url('/') }}",
        "telephone": "{{ $settings->phone }}",
        "address": {
            "{!! '@type' !!}": "PostalAddress",
            "streetAddress": "{{ $settings->formatted_address }}",
            "addressLocality": "{{ $settings->address_city ?? 'Belém' }}",
            "addressRegion": "{{ $settings->address_state ?? 'PA' }}",
            "postalCode": "{{ $settings->address_zipcode ?? '66812470' }}",
            "addressCountry": "BR"
        },
        @if(($hasUnits ?? false) && isset($activeUnits) && $activeUnits->isNotEmpty())
        "subOrganization": [
            @foreach($activeUnits as $unit)
            {
                "{!! '@type' !!}": "MedicalClinic",
                "name": "{{ $unit->name }}",
                "telephone": "{{ $unit->phone ?? $settings->phone }}",
                "address": "{{ $unit->address_full }}"
            }{{ ! $loop->last ? ',' : '' }}
            @endforeach
        ],
        @endif
        "openingHours": "Mo-Fr 07:00-19:00, Sa 07:00-13:00"
    }
    </script>

    {{-- Tema de Cores Personalizável (marca, fundo claro/escuro e destaque) --}}
    <x-site.theme-head :settings="$settings" />
</head>
<body class="bg-page text-ink antialiased font-sans flex flex-col min-h-screen">

    {{-- Top Bar de Atendimento Rápido e Redes Sociais --}}
    @if(! View::hasSection('landing_mode'))
    <div class="bg-chrome text-chrome-ink text-xs py-2 border-b border-chrome-line hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center gap-6">
                @if($settings->phone)
                    <a href="tel:{{ preg_replace('/[^0-9]/', '', $settings->phone) }}" class="flex items-center gap-1.5 hover:text-chrome-brand transition-colors">
                        <svg class="w-3.5 h-3.5 text-chrome-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>{{ $settings->phone }}</span>
                    </a>
                @endif
                @if($settings->whatsapp)
                    <a href="https://wa.me/55{{ preg_replace('/[^0-9]/', '', $settings->whatsapp) }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-1.5 hover:text-emerald-400 transition-colors">
                        <x-site.whatsapp-icon class="w-3.5 h-3.5 text-emerald-400" />
                        <span>WhatsApp: {{ $settings->whatsapp }}</span>
                    </a>
                @endif
            </div>
            <div class="flex items-center gap-2.5 -mr-1">
                    @if($settings->instagram_url)
                        <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer" class="text-chrome-muted hover:text-pink-400 transition-colors p-1" aria-label="Instagram">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    @endif
                    @if($settings->facebook_url)
                        <a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener noreferrer" class="text-chrome-muted hover:text-chrome-brand transition-colors p-1" aria-label="Facebook">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.374 14.5 5 15.5 5H18V0h-3.808C10.596 0 9 1.583 9 4.615V8z"/></svg>
                        </a>
                    @endif
                    @if($settings->linkedin_url)
                        <a href="{{ $settings->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="text-chrome-muted hover:text-blue-400 transition-colors p-1" aria-label="LinkedIn">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </a>
                    @endif
                    @if($settings->youtube_url)
                        <a href="{{ $settings->youtube_url }}" target="_blank" rel="noopener noreferrer" class="text-chrome-muted hover:text-red-500 transition-colors p-1" aria-label="YouTube">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Header de Alta Conversão ou Header Padrão --}}
    @if(View::hasSection('landing_mode'))
        {{-- Header Minimalista para Landing Pages: Apenas Logo e Suporte Discreto --}}
        <header class="bg-surface/95 backdrop-blur-md sticky top-0 z-40 border-b border-line shadow-xs">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    {{-- Logo Exclusiva (Sem distração de navegação) --}}
                    <a href="{{ route('home') }}" class="shrink-0 flex items-center gap-3 group" title="Página Inicial">
                        @if($settings->logo_path)
                            <img src="{{ asset('storage/' . ltrim($settings->logo_path, '/')) }}" alt="{{ $settings->clinic_name }}" class="h-10 sm:h-12 w-auto max-w-[170px] sm:max-w-[210px] object-contain group-hover:scale-105 transition-transform duration-200">
                        @else
                            <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-sky-600 text-white flex items-center justify-center font-bold text-xl shadow-md group-hover:scale-105 transition-transform duration-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </div>
                            <div class="block">
                                <span class="text-lg sm:text-xl font-bold tracking-tight text-ink block leading-tight">{{ $settings->clinic_name }}</span>
                                <span class="text-[11px] sm:text-xs text-brand font-medium tracking-wide">Saúde & Bem-Estar</span>
                            </div>
                        @endif
                    </a>

                    {{-- Suporte Discreto para Conversão Imediata --}}
                    <div class="flex items-center gap-2 sm:gap-3">
                        @if($settings->whatsapp)
                            @php $cleanHeaderWhats = preg_replace('/[^0-9]/', '', $settings->whatsapp); @endphp
                            <a href="https://wa.me/55{{ $cleanHeaderWhats }}?text={{ urlencode('Olá! Gostaria de falar com um consultor sobre os planos do ' . $settings->benefit_card_title . ' da ' . $settings->clinic_name . '.') }}"
                               target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-xs sm:text-sm px-3.5 sm:px-5 py-2.5 rounded-xl shadow-xs hover:shadow-md transition-all duration-200">
                                <x-site.whatsapp-icon class="w-4 h-4 text-white" />
                                <span class="hidden sm:inline">Falar com Consultor</span>
                                <span class="sm:hidden">WhatsApp</span>
                            </a>
                        @elseif($settings->phone)
                            <a href="tel:{{ preg_replace('/[^0-9]/', '', $settings->phone) }}"
                               class="inline-flex items-center gap-1.5 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-xs sm:text-sm px-4 py-2.5 rounded-xl shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>{{ $settings->phone }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </header>
    @else
    {{-- Header Padrão Institucional --}}
    <header class="bg-surface/95 backdrop-blur-md sticky top-0 z-40 border-b border-line shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-3 sm:gap-6 h-20">
                {{-- 1. Logo (Lado Esquerdo) --}}
                <a href="{{ route('home') }}" class="shrink-0 flex items-center gap-3 group">
                    @if($settings->logo_path)
                        <img src="{{ asset('storage/' . ltrim($settings->logo_path, '/')) }}" alt="{{ $settings->clinic_name }}" class="h-10 sm:h-12 w-auto max-w-[170px] sm:max-w-[210px] object-contain group-hover:scale-105 transition-transform duration-200">
                    @else
                        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-sky-600 text-white flex items-center justify-center font-bold text-xl shadow-md group-hover:scale-105 transition-transform duration-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <div class="hidden sm:block">
                            <span class="text-lg sm:text-xl font-bold tracking-tight text-ink block leading-tight">{{ $settings->clinic_name }}</span>
                            <span class="text-[11px] sm:text-xs text-brand font-medium tracking-wide">Saúde & Diagnósticos</span>
                        </div>
                    @endif
                </a>

                {{-- 2. Campo de Pesquisa Geral de Atendimentos (Centro) --}}
                @php
                    $headerSearchTerms = [];
                    if ($settings->consultations_enabled ?? true) { $headerSearchTerms[] = 'consulta'; }
                    if ($settings->exams_enabled ?? true) { $headerSearchTerms[] = 'exame'; }
                    if ($settings->therapies_enabled ?? true) { $headerSearchTerms[] = 'terapia'; }
                    if ($settings->dentistry_enabled ?? true) { $headerSearchTerms[] = 'odonto'; }
                    if ($settings->combos_enabled ?? true) { $headerSearchTerms[] = 'combo'; }

                    if (count($headerSearchTerms) > 1) {
                        $lastHeaderTerm = array_pop($headerSearchTerms);
                        $headerSearchPlaceholder = 'Buscar ' . implode(', ', $headerSearchTerms) . ' ou ' . $lastHeaderTerm . '...';
                    } elseif (count($headerSearchTerms) === 1) {
                        $headerSearchPlaceholder = 'Buscar ' . $headerSearchTerms[0] . '...';
                    } else {
                        $headerSearchPlaceholder = 'Buscar no site...';
                    }
                @endphp
                <div class="flex-1 max-w-xl mx-1 sm:mx-4 relative" x-data="headerSearch()">
                    <form action="{{ route('busca') }}" method="GET" @submit="onSubmit">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input 
                                type="search" 
                                name="q"
                                x-model="query"
                                @input.debounce.250ms="search()"
                                @focus="isOpen = query.length >= 2 && results.length > 0"
                                @click.outside="isOpen = false"
                                @keydown.escape="isOpen = false"
                                placeholder="{{ $headerSearchPlaceholder }}"
                                autocomplete="off"
                                class="w-full pl-10 pr-9 py-2 sm:py-2.5 bg-page/90 hover:bg-surface-muted/90 focus:bg-surface text-xs sm:text-sm text-ink placeholder-slate-400 border border-line rounded-full focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent transition-all shadow-inner"
                            >
                            <button 
                                type="button" 
                                x-show="query.length > 0" 
                                @click="clear()" 
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-ink-muted"
                                aria-label="Limpar busca"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </form>

                    {{-- Dropdown Flutuante de Sugestões Instantâneas --}}
                    <div 
                        x-show="isOpen" 
                        x-cloak 
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute left-0 right-0 top-full mt-2 bg-surface rounded-2xl shadow-2xl border border-line overflow-hidden z-50 max-h-[420px] flex flex-col"
                    >
                        {{-- Loading --}}
                        <div x-show="isLoading" class="p-6 text-center text-xs text-ink-muted flex items-center justify-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-brand" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>Buscando atendimentos...</span>
                        </div>

                        {{-- Lista de Resultados --}}
                        <div x-show="!isLoading && results.length > 0" class="overflow-y-auto divide-y divide-line py-1">
                            <template x-for="item in results" :key="item.url">
                                <a :href="item.url" class="flex items-center justify-between p-3 hover:bg-page transition-colors group">
                                    <div class="flex items-center gap-2.5 min-w-0 pr-3">
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full shrink-0" :class="item.badge" x-text="item.type"></span>
                                        <div class="truncate">
                                            <p class="text-xs sm:text-sm font-semibold text-ink group-hover:text-brand truncate" x-text="item.title"></p>
                                            <p class="text-[11px] text-slate-400 truncate" x-text="item.subtitle"></p>
                                        </div>
                                    </div>
                                    <div class="shrink-0 text-right flex items-center gap-1.5">
                                        <template x-if="item.price">
                                            <span class="text-xs font-bold text-ink" x-text="'R$ ' + Number(item.price).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2})"></span>
                                        </template>
                                        <svg class="w-4 h-4 text-slate-400 group-hover:text-brand transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </div>
                                </a>
                            </template>
                        </div>

                        {{-- Sem Resultados --}}
                        <div x-show="!isLoading && results.length === 0 && query.length >= 2" class="p-6 text-center text-xs text-ink-muted">
                            Nenhum atendimento localizado para "<span class="font-semibold text-ink" x-text="query"></span>".
                        </div>

                        {{-- Rodapé do dropdown --}}
                        <div x-show="results.length > 0" class="bg-page p-2.5 px-4 text-center border-t border-line text-[11px] text-ink-muted flex items-center justify-between">
                            <span><strong class="text-ink" x-text="results.length"></strong> sugestão(ões)</span>
                            <a :href="'{{ route('busca') }}?q=' + encodeURIComponent(query)" class="font-semibold text-brand hover:text-brand-strong flex items-center gap-1">
                                Ver todos os resultados &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                {{-- 3. Botão Agendar (Lado Direito) --}}
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    @if($settings->online_booking_enabled ?? true)
                        <a href="{{ route('agendamento') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 sm:gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-xs sm:text-sm px-3.5 sm:px-5 py-2.5 rounded-xl shadow-xs hover:shadow-md transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="hidden sm:inline">Agendar Online</span>
                            <span class="sm:hidden">Agendar</span>
                        </a>
                    @else
                        <a href="{{ $settings->getWhatsappAppointmentUrl() }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 sm:gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs sm:text-sm px-3.5 sm:px-5 py-2.5 rounded-xl shadow-xs hover:shadow-md transition-all duration-200">
                            <x-site.whatsapp-icon class="w-4 h-4 text-white" />
                            <span class="hidden sm:inline">Agendar no WhatsApp</span>
                            <span class="sm:hidden">WhatsApp</span>
                        </a>
                    @endif

                    <div class="lg:hidden flex items-center">
                        <button id="mobile-menu-btn" type="button" class="text-ink-muted hover:text-ink p-2 rounded-lg" aria-label="Abrir Menu">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Barra de Menu abaixo do Header com Itens Centralizados --}}
        <div class="border-t border-line bg-page/90 hidden lg:block">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-center py-1">
                    {{-- Dropdowns de Navegação com Itens Centralizados --}}
                    <nav class="flex items-center justify-center flex-wrap gap-1 xl:gap-2">
                        @if(isset($headerMenuItems) && $headerMenuItems->isNotEmpty())
                            @foreach($headerMenuItems as $navItem)
                                @if($navItem->system_key === 'consultas')
                                    {{-- Dropdown: Consultas Médicas --}}
                                    @if($settings->consultations_enabled ?? true)
                                        <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                            <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors {{ request()->is('consultas*') || request()->is('consulta/*') ? 'bg-surface shadow-xs' : '' }}" style="color: var(--brand-primary); font-weight: 600;">
                                                <span>{{ mb_strtoupper($navItem->label) }}</span>
                                                <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </button>
                                            <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-80 z-50">
                                                <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                                    @forelse($navConsultations->take(10) as $item)
                                                        <a href="{{ url($item->slug) }}" class="flex items-center justify-between px-4 py-2 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors">
                                                            <span class="truncate">{{ $item->title }}</span>
                                                            @if(($settings->show_prices_on_site ?? true) && ($settings->show_consultation_prices ?? true) && ($item->show_price ?? true) && $item->price)
                                                                <span class="text-[11px] font-semibold text-ink-muted ml-2 shrink-0">R$ {{ number_format($item->price, 2, ',', '.') }}</span>
                                                            @endif
                                                        </a>
                                                    @empty
                                                        <div class="px-4 py-2 text-xs text-slate-400">Nenhuma consulta cadastrada</div>
                                                    @endforelse
                                                    <div class="border-t border-line mt-1 pt-1.5 px-2">
                                                        <a href="{{ route('consultas') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-brand hover:bg-sky-50 rounded-lg transition-colors">
                                                            <span>Ver todas as consultas</span>
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @elseif($navItem->system_key === 'exames')
                                    {{-- Dropdown: Exames Médicos --}}
                                    @if($settings->exams_enabled ?? true)
                                        <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                            <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors {{ request()->is('exames*') || request()->is('exame/*') ? 'bg-surface shadow-xs' : '' }}" style="color: var(--brand-primary); font-weight: 600;">
                                                <span>{{ mb_strtoupper($navItem->label) }}</span>
                                                <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </button>
                                            <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-80 z-50">
                                                <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                                    @forelse($navExams->take(10) as $item)
                                                        <a href="{{ url($item->slug) }}" class="flex items-center justify-between px-4 py-2 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors">
                                                            <span class="truncate">{{ $item->title }}</span>
                                                            @if(($settings->show_prices_on_site ?? true) && ($settings->show_exam_prices ?? true) && ($item->show_price ?? true) && $item->price)
                                                                <span class="text-[11px] font-semibold text-ink-muted ml-2 shrink-0">R$ {{ number_format($item->price, 2, ',', '.') }}</span>
                                                            @endif
                                                        </a>
                                                    @empty
                                                        <div class="px-4 py-2 text-xs text-slate-400">Nenhum exame cadastrado</div>
                                                    @endforelse
                                                    <div class="border-t border-line mt-1 pt-1.5 px-2">
                                                        <a href="{{ route('exames') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-brand hover:bg-sky-50 rounded-lg transition-colors">
                                                            <span>Ver todos os exames</span>
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @elseif($navItem->system_key === 'terapias')
                                    {{-- Dropdown: Terapias Especializadas --}}
                                    @if($settings->therapies_enabled ?? true)
                                        <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                            <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors {{ request()->is('terapia*') ? 'bg-surface shadow-xs' : '' }}" style="color: var(--brand-primary); font-weight: 600;">
                                                <span>{{ mb_strtoupper($navItem->label) }}</span>
                                                <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </button>
                                            <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-80 z-50">
                                                <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                                    @forelse($navTherapies->take(10) as $item)
                                                        <a href="{{ url($item->slug) }}" class="flex items-center justify-between px-4 py-2 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors">
                                                            <span class="truncate">{{ $item->title }}</span>
                                                            @if(($settings->show_prices_on_site ?? true) && ($settings->show_therapy_prices ?? true) && ($item->show_price ?? true) && $item->price)
                                                                <span class="text-[11px] font-semibold text-ink-muted ml-2 shrink-0">R$ {{ number_format($item->price, 2, ',', '.') }}</span>
                                                            @endif
                                                        </a>
                                                    @empty
                                                        <div class="px-4 py-2 text-xs text-slate-400">Nenhum terapia cadastrada</div>
                                                    @endforelse
                                                    <div class="border-t border-line mt-1 pt-1.5 px-2">
                                                        <a href="{{ route('terapias') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-brand hover:bg-sky-50 rounded-lg transition-colors">
                                                            <span>Ver todos os terapias</span>
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @elseif($navItem->system_key === 'odontologia')
                                    {{-- Dropdown: Odontologia --}}
                                    @if($settings->dentistry_enabled ?? true)
                                        <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                            <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors {{ request()->is('odontologia*') ? 'bg-surface shadow-xs' : '' }}" style="color: var(--brand-primary); font-weight: 600;">
                                                <span>{{ mb_strtoupper($navItem->label) }}</span>
                                                <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </button>
                                            <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-80 z-50">
                                                <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                                    @forelse($navDentistries->take(10) as $item)
                                                        <a href="{{ url($item->slug) }}" class="flex items-center justify-between px-4 py-2 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors">
                                                            <span class="truncate">{{ $item->title }}</span>
                                                            @if(($settings->show_prices_on_site ?? true) && ($settings->show_dentistry_prices ?? true) && ($item->show_price ?? true) && $item->price)
                                                                <span class="text-[11px] font-semibold text-ink-muted ml-2 shrink-0">R$ {{ number_format($item->price, 2, ',', '.') }}</span>
                                                            @endif
                                                        </a>
                                                    @empty
                                                        <div class="px-4 py-2 text-xs text-slate-400">Nenhum procedimento cadastrado</div>
                                                    @endforelse
                                                    <div class="border-t border-line mt-1 pt-1.5 px-2">
                                                        <a href="{{ route('odontologia') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-brand hover:bg-sky-50 rounded-lg transition-colors">
                                                            <span>Ver todos os procedimentos</span>
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @elseif($navItem->system_key === 'combos')
                                    {{-- Dropdown: Combos Promocionais --}}
                                    @if($settings->combos_enabled ?? true)
                                        <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                            <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors {{ request()->is('combos*') || request()->is('combo/*') ? 'bg-surface shadow-xs' : '' }}" style="color: var(--brand-primary); font-weight: 600;">
                                                <span>{{ mb_strtoupper($navItem->label) }}</span>
                                                <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </button>
                                            <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-80 z-50">
                                                <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                                    @forelse($navCombos->take(10) as $item)
                                                        <a href="{{ url($item->slug) }}" class="flex items-center justify-between px-4 py-2 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors">
                                                            <span class="truncate">{{ $item->title }}</span>
                                                            @if(($settings->show_prices_on_site ?? true) && ($settings->show_combo_prices ?? true) && ($item->show_price ?? true) && $item->price)
                                                                <span class="text-[11px] font-semibold text-ink-muted ml-2 shrink-0">R$ {{ number_format($item->price, 2, ',', '.') }}</span>
                                                            @endif
                                                        </a>
                                                    @empty
                                                        <div class="px-4 py-2 text-xs text-slate-400">Nenhum combo cadastrado</div>
                                                    @endforelse
                                                    <div class="border-t border-line mt-1 pt-1.5 px-2">
                                                        <a href="{{ route('combos') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-brand hover:bg-sky-50 rounded-lg transition-colors">
                                                            <span>Ver todos os combos</span>
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @elseif($navItem->system_key === 'unidades')
                                    @if($hasUnits ?? false)
                                        {{-- Dropdown: Unidades da Clínica --}}
                                        <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                            <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors" style="color: var(--brand-primary); font-weight: 600;">
                                                <span>{{ mb_strtoupper($navItem->label) }}</span>
                                                <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </button>
                                            <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-80 z-50">
                                                <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                                    @foreach($activeUnits as $unit)
                                                        <a href="{{ $unit->public_url }}" class="flex items-start justify-between gap-2 px-4 py-2.5 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors">
                                                            <div class="min-w-0">
                                                                <span class="font-semibold block truncate">{{ $unit->name }}</span>
                                                                @if($unit->address_full)
                                                                    <span class="text-[11px] text-slate-400 block truncate mt-0.5">{{ $unit->address_full }}</span>
                                                                @endif
                                                            </div>
                                                            <span class="text-[11px] font-medium text-brand shrink-0 mt-0.5">Ver &rarr;</span>
                                                        </a>
                                                    @endforeach
                                                    <div class="border-t border-line mt-1 pt-1.5 px-2">
                                                        <a href="{{ route('unidades') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-brand hover:bg-sky-50 rounded-lg transition-colors">
                                                            <span>Conhecer todas as unidades</span>
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        {{-- Dropdown: Blog da Saúde (quando não há múltiplas unidades) --}}
                                        <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                            <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors {{ request()->is('blog*') ? 'bg-surface shadow-xs' : '' }}" style="color: var(--brand-primary); font-weight: 600;">
                                                <span>BLOG DA SAÚDE</span>
                                                <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </button>
                                            <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-80 z-50">
                                                <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                                    @forelse($navBlogCategories as $item)
                                                        <a href="{{ route('blog', ['categoria' => $item->slug]) }}" class="flex items-center justify-between px-4 py-2 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors">
                                                            <span class="truncate">{{ $item->name }}</span>
                                                            <svg class="w-3.5 h-3.5 text-slate-300 group-hover:text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                        </a>
                                                    @empty
                                                        <div class="px-4 py-2 text-xs text-slate-400">Nenhuma categoria cadastrada</div>
                                                    @endforelse
                                                    <div class="border-t border-line mt-1 pt-1.5 px-2">
                                                        <a href="{{ route('blog') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-brand hover:bg-sky-50 rounded-lg transition-colors">
                                                            <span>Ver todos os artigos</span>
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @elseif($navItem->system_key === 'cartao' || $navItem->url === '/cartao-de-beneficios')
                                    {{-- Botão Cartão de Benefícios --}}
                                    @if($settings->benefit_card_enabled ?? true)
                                        @php
                                            $cartaoUrl = $navItem->url ? (str_starts_with($navItem->url, 'http') ? $navItem->url : url($navItem->url)) : route('cartao-de-beneficios');
                                            $cartaoTarget = $navItem->target ?? '_self';
                                        @endphp
                                        <a href="{{ $cartaoUrl }}" target="{{ $cartaoTarget }}" @if($cartaoTarget === '_blank') rel="noopener noreferrer" @endif class="inline-flex items-center gap-1.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 active:from-amber-700 active:from-amber-800 text-white font-semibold text-xs xl:text-[13px] px-3.5 py-2 rounded-xl shadow-xs hover:shadow-md transition-all duration-200 ml-1.5 {{ request()->is('cartao-de-beneficios*') ? 'ring-2 ring-amber-400 ring-offset-1' : '' }}">
                                            @if($settings->benefit_card_logo_path)
                                                <img src="{{ asset('storage/' . ltrim($settings->benefit_card_logo_path, '/')) }}" alt="{{ $settings->benefit_card_title }}" class="h-4 w-auto max-w-[20px] object-contain">
                                            @else
                                                <svg class="w-3.5 h-3.5 text-amber-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                            @endif
                                            <span>{{ $settings->benefit_card_title }}</span>
                                        </a>
                                    @endif
                                @elseif($navItem->is_group)
                                    {{-- Dropdown de Grupo Customizado / Institucional --}}
                                    <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                        <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors" style="color: var(--brand-primary); font-weight: 600;">
                                            <span>{{ mb_strtoupper($navItem->label) }}</span>
                                            <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                        </button>
                                        @if($navItem->children->isNotEmpty())
                                            <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-64 z-50">
                                                <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                                    @foreach($navItem->children as $child)
                                                        @php
                                                            if ($child->url === '/equipe' && !($settings->team_enabled ?? true)) {
                                                                continue;
                                                            }
                                                            $childUrl = $child->url ? (str_starts_with($child->url, 'http') ? $child->url : url($child->url)) : '#';
                                                            $isCurrent = request()->is(ltrim($child->url ?? '', '/')) || (rtrim(request()->path(), '/') === '' && ($child->url === '/' || $child->url === ''));
                                                        @endphp
                                                        <a href="{{ $childUrl }}" target="{{ $child->target ?? '_self' }}" class="flex items-center px-4 py-2.5 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors {{ $isCurrent ? 'font-semibold text-brand bg-sky-50/50' : '' }}">
                                                            <span>{{ $child->label }}</span>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    {{-- Link Individual na Barra --}}
                                    @php
                                        $itemUrl = $navItem->url ? (str_starts_with($navItem->url, 'http') ? $navItem->url : url($navItem->url)) : '#';
                                        $isItemCurrent = request()->is(ltrim($navItem->url ?? '', '/')) || (rtrim(request()->path(), '/') === '' && ($navItem->url === '/' || $navItem->url === ''));
                                    @endphp
                                    <a href="{{ $itemUrl }}" target="{{ $navItem->target ?? '_self' }}" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors {{ $isItemCurrent ? 'bg-surface shadow-xs' : '' }}" style="color: var(--brand-primary); font-weight: 600;">
                                        <span>{{ mb_strtoupper($navItem->label) }}</span>
                                    </a>
                                @endif
                            @endforeach
                        @else
                            {{-- Dropdown: Institucional (Fallback) --}}
                            <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors {{ (request()->is('equipe*') && ($settings->team_enabled ?? true)) || request()->is('sobre') || request()->is('contato') || (($hasUnits ?? false) && request()->is('blog*')) ? 'bg-surface shadow-xs' : '' }}" style="color: var(--brand-primary); font-weight: 600;">
                                    <span>INSTITUCIONAL</span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-64 z-50">
                                    <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                        <a href="{{ route('home') }}" class="flex items-center px-4 py-2.5 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors {{ request()->routeIs('home') ? 'font-semibold text-brand bg-sky-50/50' : '' }}">
                                            <span>Início</span>
                                        </a>
                                        <a href="{{ route('sobre') }}" class="flex items-center px-4 py-2.5 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors {{ request()->is('sobre') ? 'font-semibold text-brand bg-sky-50/50' : '' }}">
                                            <span>Sobre Nós</span>
                                        </a>
                                        @if($settings->team_enabled ?? true)
                                            <a href="{{ route('equipe') }}" class="flex items-center px-4 py-2.5 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors {{ request()->is('equipe*') ? 'font-semibold text-brand bg-sky-50/50' : '' }}">
                                                <span>Equipe Médica</span>
                                            </a>
                                        @endif
                                        @if($hasUnits ?? false)
                                            <a href="{{ route('blog') }}" class="flex items-center px-4 py-2.5 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors {{ request()->is('blog*') ? 'font-semibold text-brand bg-sky-50/50' : '' }}">
                                                <span>Blog da Saúde</span>
                                            </a>
                                        @endif
                                        <a href="{{ route('contato') }}" class="flex items-center px-4 py-2.5 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors {{ request()->is('contato') ? 'font-semibold text-brand bg-sky-50/50' : '' }}">
                                            <span>Contato</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Dropdown: Consultas Médicas (Fallback) --}}
                            @if($settings->consultations_enabled ?? true)
                                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                    <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors {{ request()->is('consultas*') || request()->is('consulta/*') ? 'bg-surface shadow-xs' : '' }}" style="color: var(--brand-primary); font-weight: 600;">
                                        <span>CONSULTAS</span>
                                        <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                    <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-80 z-50">
                                        <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                            @forelse($navConsultations->take(10) as $item)
                                                <a href="{{ url($item->slug) }}" class="flex items-center justify-between px-4 py-2 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors">
                                                    <span class="truncate">{{ $item->title }}</span>
                                                    @if(($settings->show_prices_on_site ?? true) && ($settings->show_consultation_prices ?? true) && ($item->show_price ?? true) && $item->price)
                                                        <span class="text-[11px] font-semibold text-ink-muted ml-2 shrink-0">R$ {{ number_format($item->price, 2, ',', '.') }}</span>
                                                    @endif
                                                </a>
                                            @empty
                                                <div class="px-4 py-2 text-xs text-slate-400">Nenhuma consulta cadastrada</div>
                                            @endforelse
                                            <div class="border-t border-line mt-1 pt-1.5 px-2">
                                                <a href="{{ route('consultas') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-brand hover:bg-sky-50 rounded-lg transition-colors">
                                                    <span>Ver todas as consultas</span>
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Dropdown: Exames Médicos (Fallback) --}}
                            @if($settings->exams_enabled ?? true)
                                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                    <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors {{ request()->is('exames*') || request()->is('exame/*') ? 'bg-surface shadow-xs' : '' }}" style="color: var(--brand-primary); font-weight: 600;">
                                        <span>EXAMES</span>
                                        <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                    <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-80 z-50">
                                        <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                            @forelse($navExams->take(10) as $item)
                                                <a href="{{ url($item->slug) }}" class="flex items-center justify-between px-4 py-2 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors">
                                                    <span class="truncate">{{ $item->title }}</span>
                                                    @if(($settings->show_prices_on_site ?? true) && ($settings->show_exam_prices ?? true) && ($item->show_price ?? true) && $item->price)
                                                        <span class="text-[11px] font-semibold text-ink-muted ml-2 shrink-0">R$ {{ number_format($item->price, 2, ',', '.') }}</span>
                                                    @endif
                                                </a>
                                            @empty
                                                <div class="px-4 py-2 text-xs text-slate-400">Nenhum exame cadastrado</div>
                                            @endforelse
                                            <div class="border-t border-line mt-1 pt-1.5 px-2">
                                                <a href="{{ route('exames') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-brand hover:bg-sky-50 rounded-lg transition-colors">
                                                    <span>Ver todos os exames</span>
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Dropdown: Terapias Especializadas (Fallback) --}}
                            @if($settings->therapies_enabled ?? true)
                                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                    <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors {{ request()->is('terapia*') ? 'bg-surface shadow-xs' : '' }}" style="color: var(--brand-primary); font-weight: 600;">
                                        <span>TERAPIAS</span>
                                        <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                    <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-80 z-50">
                                        <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                            @forelse($navTherapies->take(10) as $item)
                                                <a href="{{ url($item->slug) }}" class="flex items-center justify-between px-4 py-2 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors">
                                                    <span class="truncate">{{ $item->title }}</span>
                                                    @if(($settings->show_prices_on_site ?? true) && ($settings->show_therapy_prices ?? true) && ($item->show_price ?? true) && $item->price)
                                                        <span class="text-[11px] font-semibold text-ink-muted ml-2 shrink-0">R$ {{ number_format($item->price, 2, ',', '.') }}</span>
                                                    @endif
                                                </a>
                                            @empty
                                                <div class="px-4 py-2 text-xs text-slate-400">Nenhum terapia cadastrada</div>
                                            @endforelse
                                            <div class="border-t border-line mt-1 pt-1.5 px-2">
                                                <a href="{{ route('terapias') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-brand hover:bg-sky-50 rounded-lg transition-colors">
                                                    <span>Ver todos os terapias</span>
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Dropdown: Odontologia (Fallback) --}}
                            @if($settings->dentistry_enabled ?? true)
                                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                    <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors {{ request()->is('odontologia*') ? 'bg-surface shadow-xs' : '' }}" style="color: var(--brand-primary); font-weight: 600;">
                                        <span>ODONTOLOGIA</span>
                                        <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                    <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-80 z-50">
                                        <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                            @forelse($navDentistries->take(10) as $item)
                                                <a href="{{ url($item->slug) }}" class="flex items-center justify-between px-4 py-2 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors">
                                                    <span class="truncate">{{ $item->title }}</span>
                                                    @if(($settings->show_prices_on_site ?? true) && ($settings->show_dentistry_prices ?? true) && ($item->show_price ?? true) && $item->price)
                                                        <span class="text-[11px] font-semibold text-ink-muted ml-2 shrink-0">R$ {{ number_format($item->price, 2, ',', '.') }}</span>
                                                    @endif
                                                </a>
                                            @empty
                                                <div class="px-4 py-2 text-xs text-slate-400">Nenhum procedimento cadastrado</div>
                                            @endforelse
                                            <div class="border-t border-line mt-1 pt-1.5 px-2">
                                                <a href="{{ route('odontologia') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-brand hover:bg-sky-50 rounded-lg transition-colors">
                                                    <span>Ver todos os procedimentos</span>
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Dropdown: Combos Promocionais (Fallback) --}}
                            @if($settings->combos_enabled ?? true)
                                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                    <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors {{ request()->is('combos*') || request()->is('combo/*') ? 'bg-surface shadow-xs' : '' }}" style="color: var(--brand-primary); font-weight: 600;">
                                        <span>COMBOS</span>
                                        <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                    <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-80 z-50">
                                        <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                            @forelse($navCombos->take(10) as $item)
                                                <a href="{{ url($item->slug) }}" class="flex items-center justify-between px-4 py-2 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors">
                                                    <span class="truncate">{{ $item->title }}</span>
                                                    @if(($settings->show_prices_on_site ?? true) && ($settings->show_combo_prices ?? true) && ($item->show_price ?? true) && $item->price)
                                                        <span class="text-[11px] font-semibold text-ink-muted ml-2 shrink-0">R$ {{ number_format($item->price, 2, ',', '.') }}</span>
                                                    @endif
                                                </a>
                                            @empty
                                                <div class="px-4 py-2 text-xs text-slate-400">Nenhum combo cadastrado</div>
                                            @endforelse
                                            <div class="border-t border-line mt-1 pt-1.5 px-2">
                                                <a href="{{ route('combos') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-brand hover:bg-sky-50 rounded-lg transition-colors">
                                                    <span>Ver todos os combos</span>
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($hasUnits ?? false)
                                {{-- Dropdown: Unidades da Clínica (Fallback) --}}
                                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                    <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors" style="color: var(--brand-primary); font-weight: 600;">
                                        <span>UNIDADES</span>
                                        <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                    <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-80 z-50">
                                        <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                            @foreach($activeUnits as $unit)
                                                <a href="{{ $unit->public_url }}" class="flex items-start justify-between gap-2 px-4 py-2.5 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors">
                                                    <div class="min-w-0">
                                                        <span class="font-semibold block truncate">{{ $unit->name }}</span>
                                                        @if($unit->address_full)
                                                            <span class="text-[11px] text-slate-400 block truncate mt-0.5">{{ $unit->address_full }}</span>
                                                        @endif
                                                    </div>
                                                    <span class="text-[11px] font-medium text-brand shrink-0 mt-0.5">Ver &rarr;</span>
                                                </a>
                                            @endforeach
                                            <div class="border-t border-line mt-1 pt-1.5 px-2">
                                                <a href="{{ route('unidades') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-brand hover:bg-sky-50 rounded-lg transition-colors">
                                                    <span>Conhecer todas as unidades</span>
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                {{-- Dropdown: Blog da Saúde (Fallback) --}}
                                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click.outside="open = false">
                                    <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3 py-2 text-xs xl:text-[13px] font-semibold uppercase tracking-wider rounded-lg hover:bg-surface/80 hover:opacity-80 transition-colors {{ request()->is('blog*') ? 'bg-surface shadow-xs' : '' }}" style="color: var(--brand-primary); font-weight: 600;">
                                        <span>BLOG DA SAÚDE</span>
                                        <svg class="w-3.5 h-3.5 transition-transform duration-200" style="color: var(--brand-primary);" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                    <div x-show="open" x-cloak x-transition class="absolute left-1/2 -translate-x-1/2 top-full pt-1 w-80 z-50">
                                        <div class="bg-surface rounded-xl shadow-xl border border-line/90 py-2 overflow-hidden">
                                            @forelse($navBlogCategories as $item)
                                                <a href="{{ route('blog', ['categoria' => $item->slug]) }}" class="flex items-center justify-between px-4 py-2 text-xs text-ink hover:bg-sky-50 hover:text-brand transition-colors">
                                                    <span class="truncate">{{ $item->name }}</span>
                                                    <svg class="w-3.5 h-3.5 text-slate-300 group-hover:text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                            @empty
                                                <div class="px-4 py-2 text-xs text-slate-400">Nenhuma categoria cadastrada</div>
                                            @endforelse
                                            <div class="border-t border-line mt-1 pt-1.5 px-2">
                                                <a href="{{ route('blog') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-brand hover:bg-sky-50 rounded-lg transition-colors">
                                                    <span>Ver todos os artigos</span>
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Botão Cartão de Benefícios (Fallback) --}}
                            @if($settings->benefit_card_enabled ?? true)
                                <a href="{{ route('cartao-de-beneficios') }}" class="inline-flex items-center gap-1.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 active:from-amber-700 active:to-amber-800 text-white font-semibold text-xs xl:text-[13px] px-3.5 py-2 rounded-xl shadow-xs hover:shadow-md transition-all duration-200 ml-1.5 {{ request()->is('cartao-de-beneficios*') ? 'ring-2 ring-amber-400 ring-offset-1' : '' }}">
                                    @if($settings->benefit_card_logo_path)
                                        <img src="{{ asset('storage/' . ltrim($settings->benefit_card_logo_path, '/')) }}" alt="{{ $settings->benefit_card_title }}" class="h-4 w-auto max-w-[20px] object-contain">
                                    @else
                                        <svg class="w-3.5 h-3.5 text-amber-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    @endif
                                    <span>{{ $settings->benefit_card_title }}</span>
                                </a>
                            @endif
                        @endif
                    </nav>
                    </nav>
                </div>
            </div>
        </div>

        {{-- Menu Mobile --}}
        <div id="mobile-menu" class="hidden lg:hidden bg-surface border-t border-line px-4 pt-3 pb-6 space-y-3">
            @if(($settings->consultations_enabled ?? true) || ($settings->exams_enabled ?? true) || ($settings->therapies_enabled ?? true) || ($settings->dentistry_enabled ?? true) || ($settings->combos_enabled ?? true))
                <div class="space-y-1">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3">Atendimentos</span>
                    @if($settings->consultations_enabled ?? true)
                        <a href="{{ route('consultas') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-ink hover:bg-page flex items-center justify-between">
                            <span>Consultas Médicas</span>
                            <span class="text-xs text-brand font-semibold">Ver todas &rarr;</span>
                        </a>
                    @endif
                    @if($settings->exams_enabled ?? true)
                        <a href="{{ route('exames') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-ink hover:bg-page flex items-center justify-between">
                            <span>Exames Médicos</span>
                            <span class="text-xs text-brand font-semibold">Ver todos &rarr;</span>
                        </a>
                    @endif
                    @if($settings->therapies_enabled ?? true)
                        <a href="{{ route('terapias') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-ink hover:bg-page flex items-center justify-between">
                            <span>Terapias Especializadas</span>
                            <span class="text-xs text-brand font-semibold">Ver todas &rarr;</span>
                        </a>
                    @endif
                    @if($settings->dentistry_enabled ?? true)
                        <a href="{{ route('odontologia') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-ink hover:bg-page flex items-center justify-between">
                            <span>Odontologia</span>
                            <span class="text-xs text-brand font-semibold">Ver todos &rarr;</span>
                        </a>
                    @endif
                    @if($settings->combos_enabled ?? true)
                        <a href="{{ route('combos') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-ink hover:bg-page flex items-center justify-between">
                            <span>Combos Promocionais</span>
                            <span class="text-xs text-brand font-semibold">Ver todos &rarr;</span>
                        </a>
                    @endif
                </div>
            @endif

            @if($hasUnits ?? false)
                {{-- Unidades no Menu Mobile --}}
                <div class="border-t border-line pt-2 space-y-1">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3">Unidades</span>
                    @foreach($activeUnits as $unit)
                        <a href="{{ $unit->public_url }}" class="block px-3 py-1.5 rounded-lg text-sm font-medium text-ink hover:bg-page flex items-center justify-between">
                            <span>{{ $unit->name }}</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endforeach
                    <a href="{{ route('unidades') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-brand hover:bg-page">
                        Ver todas as unidades &rarr;
                    </a>
                </div>
            @else
                {{-- Blog da Saúde no Menu Mobile --}}
                <div class="border-t border-line pt-2 space-y-1">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3">Blog da Saúde</span>
                    @forelse($navBlogCategories as $cat)
                        <a href="{{ route('blog', ['categoria' => $cat->slug]) }}" class="block px-3 py-1.5 rounded-lg text-sm font-medium text-ink hover:bg-page flex items-center justify-between">
                            <span>{{ $cat->name }}</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @empty
                    @endforelse
                    <a href="{{ route('blog') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-brand hover:bg-page">
                        Ver todos os artigos &rarr;
                    </a>
                </div>
            @endif

            <div class="border-t border-line pt-2 space-y-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3">Institucional</span>
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-ink hover:bg-page">Início</a>
                <a href="{{ route('sobre') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-ink hover:bg-page">Sobre Nós</a>
                @if($settings->team_enabled ?? true)
                    <a href="{{ route('equipe') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-ink hover:bg-page">Equipe Médica</a>
                @endif
                @if($hasUnits ?? false)
                    <a href="{{ route('blog') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-ink hover:bg-page">Blog da Saúde</a>
                @endif
                @if($settings->benefit_card_enabled ?? true)
                    <a href="{{ route('cartao-de-beneficios') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-amber-700 hover:bg-amber-50">{{ $settings->benefit_card_title }}</a>
                @endif
                <a href="{{ route('contato') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-ink hover:bg-page">Contato</a>
            </div>

            <div class="pt-2">
                @if($settings->online_booking_enabled ?? true)
                    <a href="{{ route('agendamento') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 w-full bg-sky-600 hover:bg-sky-700 text-white font-semibold py-3 px-6 rounded-xl shadow-md transition-all duration-200 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Agendar Horário Online</span>
                    </a>
                @else
                    <a href="{{ $settings->getWhatsappAppointmentUrl() }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 px-6 rounded-xl shadow-md transition-all duration-200 text-sm">
                        <x-site.whatsapp-icon class="w-4 h-4 text-white" />
                        <span>Agendar pelo WhatsApp</span>
                    </a>
                @endif
            </div>
        </div>
    </header>
    @endif

    @if(session('success'))
        <div class="bg-emerald-50 border-b border-emerald-200 text-emerald-800 px-4 py-3 text-center text-sm font-medium">
            <div class="max-w-7xl mx-auto flex items-center justify-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Footer de Alta Conversão ou Footer Padrão --}}
    @if(View::hasSection('landing_mode'))
        {{-- Footer Minimalista para Landing Pages de Alta Conversão (Mesma cor de background do footer institucional) --}}
        <footer class="bg-chrome text-chrome-muted py-10 border-t border-chrome-line mt-auto">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 border-b border-chrome-line/80 pb-6">
                    <div class="flex items-center gap-3">
                        @if($settings->logo_path)
                            <img src="{{ asset('storage/' . ltrim($settings->logo_path, '/')) }}" alt="{{ $settings->clinic_name }}" class="h-8 w-auto brightness-0 invert opacity-80">
                        @else
                            <span class="text-white font-bold text-base">{{ $settings->clinic_name }}</span>
                        @endif
                    </div>
                    <div class="text-xs text-chrome-muted flex items-center gap-4">
                        <a href="{{ route('home') }}" class="hover:text-white transition-colors underline underline-offset-4">Conhecer o site institucional da clínica &rarr;</a>
                    </div>
                </div>

                <div class="text-xs text-chrome-muted leading-relaxed max-w-2xl mx-auto">
                    {{ $settings->formatted_address }}
                    @if($settings->phone)
                        • Central: {{ $settings->phone }}
                    @endif
                </div>

                <div class="text-[11px] text-chrome-muted flex flex-wrap items-center justify-center gap-x-4 gap-y-2">
                    <a href="{{ url('politica-de-privacidade') }}" class="hover:text-chrome-ink transition-colors">Política de Privacidade</a>
                    <span>•</span>
                    <a href="{{ url('termos-de-uso') }}" class="hover:text-chrome-ink transition-colors">Termos de Uso</a>
                    <span>•</span>
                    <span>Conforme Diretrizes LGPD & Resoluções CFM</span>
                </div>

                <div class="text-[11px] text-chrome-muted pt-2 flex flex-col sm:flex-row items-center justify-between gap-2 border-t border-chrome-line/80">
                    <p>© {{ date('Y') }} {{ $settings->clinic_name }}. Todos os direitos reservados.</p>
                    <div class="flex items-center gap-1.5 text-chrome-muted">
                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Ambiente Seguro SSL</span>
                    </div>
                </div>
            </div>
        </footer>
    @else
    {{-- Footer Padrão Institucional Completo --}}
    <footer class="bg-chrome text-chrome-muted pt-16 pb-12 border-t border-chrome-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        @if($settings->logo_dark_path)
                            <img src="{{ asset('storage/' . ltrim($settings->logo_dark_path, '/')) }}" alt="{{ $settings->clinic_name }}" class="h-10 w-auto max-w-[200px] object-contain">
                        @elseif($settings->logo_path)
                            <img src="{{ asset('storage/' . ltrim($settings->logo_path, '/')) }}" alt="{{ $settings->clinic_name }}" class="h-10 w-auto max-w-[200px] object-contain">
                        @else
                            <div class="w-10 h-10 rounded-xl bg-sky-600 text-white flex items-center justify-center font-bold text-lg">
                                +
                            </div>
                            <span class="text-xl font-bold text-white">{{ $settings->clinic_name }}</span>
                        @endif
                    </div>
                    <p class="text-sm text-chrome-muted leading-relaxed">
                        {{ $settings->clinic_slogan ?? 'Cuidado integral à sua saúde com acolhimento, profissionais titulados e agilidade em exames e diagnósticos.' }}
                    </p>
                    <div class="pt-2 flex items-center gap-3">
                        @if($settings->instagram_url)
                            <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-lg bg-chrome-line hover:bg-sky-600 text-white flex items-center justify-center transition-colors" aria-label="Instagram">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                        @endif
                        @if($settings->facebook_url)
                            <a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-lg bg-chrome-line hover:bg-sky-600 text-white flex items-center justify-center transition-colors" aria-label="Facebook">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.374 14.5 5 15.5 5H18V0h-3.808C10.596 0 9 1.583 9 4.615V8z"/></svg>
                            </a>
                        @endif
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Navegação</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Início</a></li>
                        <li><a href="{{ route('sobre') }}" class="hover:text-white transition-colors">Sobre Nós</a></li>
                        @if($settings->consultations_enabled ?? true)
                            <li><a href="{{ route('consultas') }}" class="hover:text-white transition-colors">Consultas Médicas</a></li>
                        @endif
                        @if($settings->exams_enabled ?? true)
                            <li><a href="{{ route('exames') }}" class="hover:text-white transition-colors">Exames Médicos</a></li>
                        @endif
                        @if($settings->therapies_enabled ?? true)
                            <li><a href="{{ route('terapias') }}" class="hover:text-white transition-colors">Terapias Especializadas</a></li>
                        @endif
                        @if($settings->dentistry_enabled ?? true)
                            <li><a href="{{ route('odontologia') }}" class="hover:text-white transition-colors">Odontologia</a></li>
                        @endif
                        @if($settings->combos_enabled ?? true)
                            <li><a href="{{ route('combos') }}" class="hover:text-white transition-colors">Combos Promocionais</a></li>
                        @endif
                        @if($settings->team_enabled ?? true)
                            <li><a href="{{ route('equipe') }}" class="hover:text-white transition-colors">Equipe Médica</a></li>
                        @endif
                        @if($settings->convenios_enabled ?? true)
                            <li><a href="{{ route('home') }}#convenios" class="hover:text-white transition-colors">Convênios Atendidos</a></li>
                        @endif
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Serviços & Clube</h3>
                    <ul class="space-y-2 text-sm">
                        @if($settings->online_booking_enabled ?? true)
                            <li><a href="{{ route('agendamento') }}" target="_blank" rel="noopener noreferrer" class="text-chrome-brand hover:text-chrome-brand font-medium transition-colors">Agendamento Online 24h</a></li>
                        @else
                            <li><a href="{{ $settings->getWhatsappAppointmentUrl() }}" target="_blank" rel="noopener noreferrer" class="text-emerald-400 hover:text-emerald-300 font-medium transition-colors inline-flex items-center gap-1.5"><x-site.whatsapp-icon class="w-3.5 h-3.5" /><span>Agendamento via WhatsApp</span></a></li>
                        @endif
                        @if($settings->benefit_card_enabled ?? true)
                            <li><a href="{{ route('cartao-de-beneficios') }}" class="hover:text-white transition-colors">{{ $settings->benefit_card_title }}</a></li>
                        @endif
                        <li><a href="{{ route('blog') }}" class="hover:text-white transition-colors">Blog da Saúde</a></li>
                        <li><a href="{{ route('contato') }}" class="hover:text-white transition-colors">Fale Conosco & Mapa</a></li>
                        <li><a href="/admin/login" class="text-chrome-subtle hover:text-chrome-ink text-xs transition-colors">Portal do Colaborador</a></li>
                    </ul>
                </div>

                <div class="space-y-3 text-sm">
                    @if(($hasUnits ?? false) && isset($activeUnits) && $activeUnits->isNotEmpty())
                        <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Nossas Unidades</h3>
                        <div class="space-y-3">
                            @foreach($activeUnits as $unit)
                                <div class="text-xs border-b border-chrome-line/80 pb-2.5 last:border-b-0 last:pb-0">
                                    <a href="{{ $unit->public_url }}" class="text-white hover:text-chrome-brand font-semibold block transition-colors">{{ $unit->name }}</a>
                                    @if($unit->address_full)
                                        <span class="text-chrome-muted block leading-relaxed mt-0.5">{{ $unit->address_full }}</span>
                                    @endif
                                    @if($unit->maps_url)
                                        <a href="{{ $unit->maps_url }}" target="_blank" rel="noopener noreferrer" class="text-[11px] text-chrome-brand hover:text-chrome-brand hover:underline inline-flex items-center gap-1 mt-1">
                                            <span>Ver no mapa</span>
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                            <div class="pt-1">
                                <a href="{{ route('unidades') }}" class="text-[11px] text-chrome-brand hover:text-chrome-brand font-semibold inline-flex items-center gap-1">
                                    <span>Ver todas as unidades</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    @else
                        <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Onde Estamos</h3>
                        <p class="text-chrome-ink text-xs leading-relaxed">
                            {{ $settings->formatted_address }}
                        </p>
                        @if($settings->maps_url)
                            <a href="{{ $settings->maps_url }}" target="_blank" rel="noopener noreferrer" class="text-xs text-chrome-brand hover:text-chrome-brand hover:underline inline-flex items-center gap-1 mt-1">
                                <span>Abrir no Google Maps</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        @endif
                        <div class="pt-2 text-xs text-chrome-muted">
                            <strong class="text-white block mb-1">Horário de Atendimento:</strong>
                            {!! nl2br(e($settings->opening_hours ?? "Segunda a Sexta: 07h às 19h\nSábados: 07h às 13h")) !!}
                        </div>
                    @endif
                </div>
            </div>

            {{-- Lista de Páginas & Termos (em cima) --}}
            <div class="pt-8 border-t border-chrome-line text-xs text-chrome-muted flex flex-wrap items-center justify-center sm:justify-start gap-x-5 gap-y-2">
                @php
                    $legalPages = (isset($footerLegalPages) && $footerLegalPages->isNotEmpty())
                        ? $footerLegalPages
                        : \App\Models\LegalPage::where('status', \App\Enums\PublishStatus::Published)->orderBy('order')->orderBy('title')->get(['id', 'title', 'slug']);
                @endphp
                @if($legalPages->isNotEmpty())
                    @foreach($legalPages as $legalPage)
                        <a href="{{ url($legalPage->slug) }}" class="hover:text-white transition-colors">{{ $legalPage->title }}</a>
                        @if(! $loop->last)
                            <span class="text-chrome-subtle hidden sm:inline">•</span>
                        @endif
                    @endforeach
                @else
                    <a href="{{ url('politica-de-privacidade') }}" class="hover:text-white transition-colors">Política de Privacidade</a>
                    <span class="text-chrome-subtle hidden sm:inline">•</span>
                    <a href="{{ url('termos-de-uso') }}" class="hover:text-white transition-colors">Termos de Uso</a>
                @endif
            </div>

            {{-- Linha de Copyright e Navegação Segura (SSL) (embaixo) --}}
            <div class="pt-4 text-xs text-chrome-subtle flex flex-col sm:flex-row justify-between items-center gap-4">
                <p>© {{ date('Y') }} {{ $settings->clinic_name }}. Todos os direitos reservados. Conforme Resoluções do CFM e Diretrizes da LGPD.</p>
                <div class="flex items-center gap-1.5 text-chrome-muted font-medium shrink-0">
                    <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span>Navegação Segura (SSL)</span>
                </div>
            </div>
        </div>
    </footer>
    @endif

    @if($settings->whatsapp)
        @php
            $cleanWhatsapp = preg_replace('/[^0-9]/', '', $settings->whatsapp);
        @endphp
        <a href="https://wa.me/55{{ $cleanWhatsapp }}?text=Ol%C3%A1!%20Gostaria%20de%20informa%C3%A7%C3%B5es%20sobre%20atendimentos%20na%20{{ urlencode($settings->clinic_name) }}."
           target="_blank" rel="noopener noreferrer"
           class="fixed bottom-6 right-6 z-50 bg-emerald-500 hover:bg-emerald-600 text-white w-14 h-14 rounded-full shadow-lg hover:shadow-xl flex items-center justify-center transition-all duration-300 hover:scale-110 focus:outline-none focus:ring-4 focus:ring-emerald-300"
           aria-label="Falar no WhatsApp Comercial">
            <x-site.whatsapp-icon class="w-7 h-7 text-white" />
        </a>
    @endif

    <div id="lgpd-banner" class="fixed bottom-4 left-4 right-4 md:left-6 md:right-auto md:max-w-md z-50 bg-slate-900/95 backdrop-blur-md text-white p-5 rounded-2xl shadow-2xl border border-slate-700 hidden text-xs leading-relaxed">
        <p class="mb-3 text-slate-300">
            Utilizamos cookies essenciais para oferecer uma navegação segura e personalizada de acordo com a nossa <a href="{{ url('politica-de-privacidade') }}" class="text-sky-400 hover:text-sky-300 underline font-medium">Política de Privacidade</a> e em conformidade com a LGPD.
        </p>
        <div class="flex items-center gap-3">
            <button id="lgpd-accept-btn" type="button" class="bg-sky-500 hover:bg-sky-400 text-white font-semibold px-4 py-2 rounded-xl transition-colors">
                Concordar e Continuar
            </button>
        </div>
    </div>

    <script>
        function maskPhone(input) {
            let v = input.value.replace(/\D/g, '').slice(0, 11);
            if (!v) {
                input.value = '';
                return;
            }
            if (v.length <= 2) {
                input.value = '(' + v;
                return;
            }
            if (v.length <= 6) {
                input.value = '(' + v.slice(0, 2) + ') ' + v.slice(2);
                return;
            }
            if (v.length <= 10) {
                input.value = '(' + v.slice(0, 2) + ') ' + v.slice(2, 6) + '-' + v.slice(6);
                return;
            }
            input.value = '(' + v.slice(0, 2) + ') ' + v.slice(2, 7) + '-' + v.slice(7, 11);
        }

        function maskEmail(input) {
            input.value = input.value.toLowerCase().replace(/\s+/g, '');
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('input[data-mask="phone"]').forEach(function (el) {
                if (el.value) maskPhone(el);
                el.addEventListener('input', function () { maskPhone(this); });
            });
            document.querySelectorAll('input[data-mask="email"]').forEach(function (el) {
                if (el.value) maskEmail(el);
                el.addEventListener('input', function () { maskEmail(this); });
            });

            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            if (btn && menu) {
                btn.addEventListener('click', function () {
                    menu.classList.toggle('hidden');
                });
            }

            const banner = document.getElementById('lgpd-banner');
            const acceptBtn = document.getElementById('lgpd-accept-btn');
            if (banner && acceptBtn) {
                const isAccepted = localStorage.getItem('clinicabase_lgpd_accepted') === 'true' || 
                                   document.cookie.split('; ').some(row => row.startsWith('clinicabase_lgpd_accepted=true'));

                if (!isAccepted) {
                    banner.classList.remove('hidden');
                }

                acceptBtn.addEventListener('click', function () {
                    localStorage.setItem('clinicabase_lgpd_accepted', 'true');
                    document.cookie = 'clinicabase_lgpd_accepted=true; path=/; max-age=31536000; SameSite=Lax';
                    banner.classList.add('hidden');
                });
            }
        });
    </script>
</body>
</html>
