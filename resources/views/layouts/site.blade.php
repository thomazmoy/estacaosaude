<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    {{-- SEO Meta Tags --}}
    <title>@yield('meta_title', ($page->meta_title ?? null) ?: ($settings->clinic_name . ' | Saúde Integrada e Exames'))</title>
    <meta name="description" content="@yield('meta_description', ($page->meta_description ?? null) ?: ($settings->clinic_slogan ?? 'Cuidado médico de excelência, especialistas dedicados e agendamento online imediato.'))">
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
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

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
            "streetAddress": "{{ $settings->address_street }} {{ $settings->address_number }}",
            "addressLocality": "{{ $settings->address_city }}",
            "addressRegion": "{{ $settings->address_state }}",
            "postalCode": "{{ $settings->address_zipcode }}",
            "addressCountry": "BR"
        },
        "openingHours": "Mo-Fr 07:00-19:00, Sa 07:00-13:00"
    }
    </script>

    <style>
        :root {
            --brand-primary: {{ $settings->primary_color ?? '#0284c7' }};
            --brand-secondary: {{ $settings->secondary_color ?? '#0f172a' }};
        }
        .bg-brand-primary { background-color: var(--brand-primary); }
        .text-brand-primary { color: var(--brand-primary); }
        .border-brand-primary { border-color: var(--brand-primary); }
        .hover\:bg-brand-primary:hover { background-color: var(--brand-primary); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans flex flex-col min-h-screen">

    {{-- Top Bar de Atendimento Rápido --}}
    <div class="bg-slate-900 text-slate-300 text-xs py-2 px-4 border-b border-slate-800 hidden md:block">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-6">
                @if($settings->phone)
                    <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $settings->phone }}
                    </span>
                @endif
                @if($settings->whatsapp)
                    <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        WhatsApp: {{ $settings->whatsapp }}
                    </span>
                @endif
                @if($settings->opening_hours)
                    <span class="text-slate-400">
                        Atendimento: Segunda a Sexta das 07h às 19h
                    </span>
                @endif
            </div>
            <div class="flex items-center gap-4">
                @if($settings->address_city)
                    <span class="text-slate-400">
                        {{ $settings->address_neighborhood }}, {{ $settings->address_city }} - {{ $settings->address_state }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Header Principal --}}
    <header class="bg-white/95 backdrop-blur-md sticky top-0 z-40 border-b border-slate-100 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-xl bg-sky-600 text-white flex items-center justify-center font-bold text-xl shadow-md group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div>
                        <span class="text-xl font-bold tracking-tight text-slate-900 block leading-tight">{{ $settings->clinic_name }}</span>
                        <span class="text-xs text-sky-600 font-medium tracking-wide">Saúde & Diagnósticos</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-7 text-sm font-medium text-slate-600">
                    <a href="{{ route('home') }}" class="hover:text-sky-600 transition-colors py-2 {{ request()->is('/') ? 'text-sky-600 font-semibold' : '' }}">Início</a>
                    <a href="{{ route('sobre') }}" class="hover:text-sky-600 transition-colors py-2 {{ request()->is('sobre') ? 'text-sky-600 font-semibold' : '' }}">Sobre</a>
                    <a href="{{ route('consultas') }}" class="hover:text-sky-600 transition-colors py-2 {{ request()->is('consultas*') ? 'text-sky-600 font-semibold' : '' }}">Consultas</a>
                    <a href="{{ route('exames') }}" class="hover:text-sky-600 transition-colors py-2 {{ request()->is('exames*') ? 'text-sky-600 font-semibold' : '' }}">Exames</a>
                    <a href="{{ route('combos') }}" class="hover:text-sky-600 transition-colors py-2 {{ request()->is('combos*') ? 'text-sky-600 font-semibold' : '' }}">Combos</a>
                    <a href="{{ route('equipe') }}" class="hover:text-sky-600 transition-colors py-2 {{ request()->is('equipe*') ? 'text-sky-600 font-semibold' : '' }}">Equipe</a>
                    <a href="{{ route('cartao-de-beneficios') }}" class="hover:text-sky-600 transition-colors py-2 flex items-center gap-1.5 {{ request()->is('cartao-de-beneficios*') ? 'text-sky-600 font-semibold' : '' }}">
                        Cartão
                        <span class="bg-amber-100 text-amber-800 text-[10px] font-bold px-1.5 py-0.5 rounded-full uppercase">Clube</span>
                    </a>
                    <a href="{{ route('blog') }}" class="hover:text-sky-600 transition-colors py-2 {{ request()->is('blog*') ? 'text-sky-600 font-semibold' : '' }}">Blog</a>
                    <a href="{{ route('contato') }}" class="hover:text-sky-600 transition-colors py-2 {{ request()->is('contato') ? 'text-sky-600 font-semibold' : '' }}">Contato</a>
                </nav>

                <div class="hidden sm:flex items-center gap-3">
                    <a href="{{ route('agendamento') }}" class="inline-flex items-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-sm px-5 py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Agendar Online
                    </a>
                </div>

                <div class="lg:hidden flex items-center">
                    <button id="mobile-menu-btn" type="button" class="text-slate-600 hover:text-slate-900 p-2 rounded-lg" aria-label="Abrir Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="hidden lg:hidden bg-white border-b border-slate-200 px-4 pt-2 pb-6 space-y-2">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-50">Início</a>
            <a href="{{ route('sobre') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-50">Sobre Nós</a>
            <a href="{{ route('consultas') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-50">Consultas Médicas</a>
            <a href="{{ route('exames') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-50">Exames Diagnósticos</a>
            <a href="{{ route('combos') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-50">Combos & Check-ups</a>
            <a href="{{ route('equipe') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-50">Corpo Clínico</a>
            <a href="{{ route('cartao-de-beneficios') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-amber-700 hover:bg-amber-50">Cartão de Benefícios</a>
            <a href="{{ route('blog') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-50">Blog da Saúde</a>
            <a href="{{ route('contato') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-slate-50">Contato</a>
            <div class="pt-4">
                <a href="{{ route('agendamento') }}" class="block text-center w-full bg-sky-600 text-white font-semibold py-3 rounded-xl shadow-sm">Agendar Horário Online</a>
            </div>
        </div>
    </header>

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

    <footer class="bg-slate-900 text-slate-400 pt-16 pb-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-sky-600 text-white flex items-center justify-center font-bold text-lg">
                            +
                        </div>
                        <span class="text-xl font-bold text-white">{{ $settings->clinic_name }}</span>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        {{ $settings->clinic_slogan ?? 'Cuidado integral à sua saúde com acolhimento, profissionais titulados e agilidade em exames e diagnósticos.' }}
                    </p>
                    <div class="pt-2 flex items-center gap-3">
                        @if($settings->instagram_url)
                            <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-sky-600 text-white flex items-center justify-center transition-colors" aria-label="Instagram">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                        @endif
                        @if($settings->facebook_url)
                            <a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-sky-600 text-white flex items-center justify-center transition-colors" aria-label="Facebook">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.374 14.5 5 15.5 5H18V0h-3.808C10.596 0 9 1.583 9 4.615V8z"/></svg>
                            </a>
                        @endif
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Navegação</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Início</a></li>
                        <li><a href="{{ route('sobre') }}" class="hover:text-white transition-colors">Sobre a Clínica</a></li>
                        <li><a href="{{ route('consultas') }}" class="hover:text-white transition-colors">Especialidades Médicas</a></li>
                        <li><a href="{{ route('exames') }}" class="hover:text-white transition-colors">Exames Laboratoriais</a></li>
                        <li><a href="{{ route('combos') }}" class="hover:text-white transition-colors">Combos e Check-ups</a></li>
                        <li><a href="{{ route('equipe') }}" class="hover:text-white transition-colors">Corpo Clínico</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Serviços & Clube</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('agendamento') }}" class="text-sky-400 hover:text-sky-300 font-medium transition-colors">Agendamento Online 24h</a></li>
                        <li><a href="{{ route('cartao-de-beneficios') }}" class="hover:text-white transition-colors">Cartão de Benefícios</a></li>
                        <li><a href="{{ route('blog') }}" class="hover:text-white transition-colors">Blog da Saúde</a></li>
                        <li><a href="{{ route('contato') }}" class="hover:text-white transition-colors">Fale Conosco & Mapa</a></li>
                        <li><a href="/admin/login" class="text-slate-500 hover:text-slate-300 text-xs transition-colors">Portal do Colaborador</a></li>
                    </ul>
                </div>

                <div class="space-y-3 text-sm">
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Onde Estamos</h3>
                    <p class="text-slate-300">
                        {{ $settings->address_street }} {{ $settings->address_number }}<br>
                        {{ $settings->address_neighborhood }} - {{ $settings->address_city }}/{{ $settings->address_state }}<br>
                        CEP: {{ $settings->address_zipcode }}
                    </p>
                    <div class="pt-2 text-xs text-slate-400">
                        <strong class="text-white block mb-1">Horário de Atendimento:</strong>
                        {!! nl2br(e($settings->opening_hours ?? "Segunda a Sexta: 07h às 19h\nSábados: 07h às 13h")) !!}
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-800 text-xs text-slate-500 flex flex-col md:flex-row justify-between items-center gap-4">
                <p>© {{ date('Y') }} {{ $settings->clinic_name }}. Todos os direitos reservados. Conforme Resoluções do CFM e Diretrizes da LGPD.</p>
                <div class="flex items-center gap-6">
                    <a href="/sobre" class="hover:text-slate-400 transition-colors">Privacidade & Termos</a>
                    <span>•</span>
                    <span>Ambiente Seguro</span>
                </div>
            </div>
        </div>
    </footer>

    @if($settings->whatsapp)
        @php
            $cleanWhatsapp = preg_replace('/[^0-9]/', '', $settings->whatsapp);
        @endphp
        <a href="https://wa.me/55{{ $cleanWhatsapp }}?text=Ol%C3%A1!%20Gostaria%20de%20informa%C3%A7%C3%B5es%20sobre%20atendimentos%20na%20{{ urlencode($settings->clinic_name) }}."
           target="_blank" rel="noopener noreferrer"
           class="fixed bottom-6 right-6 z-50 bg-emerald-500 hover:bg-emerald-600 text-white w-14 h-14 rounded-full shadow-lg hover:shadow-xl flex items-center justify-center transition-all duration-300 hover:scale-110 focus:outline-none focus:ring-4 focus:ring-emerald-300"
           aria-label="Falar no WhatsApp Comercial">
            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm10.639-5.748c-.287-.144-1.696-.837-1.959-.933-.263-.096-.454-.144-.645.144-.191.287-.743.933-.911 1.124-.167.191-.335.215-.622.072-.287-.144-1.21-.446-2.305-1.423-.852-.76-1.427-1.7-1.594-1.987-.167-.287-.018-.442.126-.585.13-.129.287-.335.43-.502.144-.167.191-.287.287-.478.096-.191.048-.359-.024-.502-.072-.144-.645-1.554-.885-2.129-.233-.561-.47-.485-.645-.494l-.55-.01c-.191 0-.502.072-.765.359-.263.287-1.004.981-1.004 2.392s1.028 2.774 1.171 2.965c.144.191 2.022 3.088 4.899 4.331.685.296 1.219.472 1.637.605.688.219 1.314.188 1.808.114.551-.082 1.696-.693 1.935-1.363.239-.67.239-1.244.167-1.363-.072-.119-.263-.191-.55-.335z"/></svg>
        </a>
    @endif

    <div id="lgpd-banner" class="fixed bottom-4 left-4 right-4 md:left-6 md:right-auto md:max-w-md z-50 bg-slate-900/95 backdrop-blur-md text-white p-5 rounded-2xl shadow-2xl border border-slate-700 hidden text-xs leading-relaxed">
        <p class="mb-3 text-slate-300">
            Utilizamos cookies essenciais para oferecer uma navegação segura e personalizada de acordo com a nossa Política de Privacidade e em conformidade com a LGPD.
        </p>
        <div class="flex items-center gap-3">
            <button id="lgpd-accept-btn" type="button" class="bg-sky-500 hover:bg-sky-400 text-white font-semibold px-4 py-2 rounded-xl transition-colors">
                Concordar e Continuar
            </button>
            <a href="{{ route('sobre') }}" class="text-slate-400 hover:text-white underline">Saiba mais</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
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
                if (!localStorage.getItem('clinicabase_lgpd_accepted')) {
                    banner.classList.remove('hidden');
                }
                acceptBtn.addEventListener('click', function () {
                    localStorage.setItem('clinicabase_lgpd_accepted', 'true');
                    banner.classList.add('hidden');
                });
            }
        });
    </script>
</body>
</html>
