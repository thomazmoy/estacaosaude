<!DOCTYPE html>
<html lang="pt-BR" class="h-full bg-page">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Confirmação de Agendamento | {{ $settings->clinic_name }}</title>
    <meta name="description" content="Confirme o seu atendimento pré-agendado na {{ $settings->clinic_name }}.">
    <meta name="robots" content="noindex, nofollow">
    <link rel="canonical" href="{{ url()->current() }}">

    @if($settings->favicon_path)
        <link rel="icon" href="{{ asset('storage/' . ltrim($settings->favicon_path, '/')) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif

    <x-site.typography-head :settings="$settings" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if($settings->turnstile_enabled && $settings->turnstile_site_key)
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif

    {{-- Tema de Cores Personalizável (marca, fundo claro/escuro e destaque) --}}
    <x-site.theme-head :settings="$settings" />

    <style>
        body { font-family: var(--font-sans); }
        .only-print { display: none !important; }
        @media print {
            :root {
                --theme-page: #ffffff !important;
                --theme-surface: #ffffff !important;
                --theme-ink: #0f172a !important;
                --theme-ink-muted: #334155 !important;
                --theme-line: #cbd5e1 !important;
            }
            body {
                background: #ffffff !important;
                color: #0f172a !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            header, footer, .no-print { display: none !important; }
            .only-print { display: block !important; }
            main { padding: 0 !important; }
            .print-card {
                background: #ffffff !important;
                color: #0f172a !important;
                border: 1.5px solid #94a3b8 !important;
                box-shadow: none !important;
                border-radius: 12px !important;
                padding: 24px !important;
                max-width: 100% !important;
            }
            .print-card * {
                box-shadow: none !important;
            }
            .print-card [class*="text-ink-muted"],
            .print-card .text-ink-muted,
            .print-card span.text-ink-muted {
                color: #334155 !important;
                font-weight: 600 !important;
            }
            .print-card strong,
            .print-card .text-ink,
            .print-card h1,
            .print-card h2 {
                color: #0f172a !important;
            }
            .print-card .border-line,
            .print-card [class*="border-line"] {
                border-color: #cbd5e1 !important;
            }
            .print-card .bg-page,
            .print-card [class*="bg-page"] {
                background-color: #f8fafc !important;
            }
            .print-badge-brand {
                background: color-mix(in srgb, var(--brand-primary) 12%, #ffffff) !important;
                color: var(--brand-primary) !important;
                border: 1px solid color-mix(in srgb, var(--brand-primary) 30%, #cbd5e1) !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body class="min-h-full flex flex-col bg-page text-ink antialiased">

    <header class="bg-surface border-b border-line/80 sticky top-0 z-40 shadow-xs">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 transition-opacity hover:opacity-90">
                @php
                    $isDarkTheme = ($settings->getThemeCssVariables()['--theme-color-scheme'] ?? 'light') === 'dark';
                    $headerLogo = ($isDarkTheme && $settings->logo_dark_path) ? $settings->logo_dark_path : $settings->logo_path;
                @endphp
                @if($headerLogo)
                    <img src="{{ asset('storage/' . ltrim($headerLogo, '/')) }}" alt="{{ $settings->clinic_name }}" class="h-10 sm:h-12 w-auto object-contain">
                @else
                    <div class="flex items-center gap-2">
                        <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-sky-600 to-teal-500 text-white flex items-center justify-center font-black text-lg shadow-sm">+</span>
                        <div class="flex flex-col">
                            <span class="font-extrabold text-ink text-lg leading-tight tracking-tight">{{ $settings->clinic_name }}</span>
                            <span class="text-[10px] text-brand font-bold uppercase tracking-wider">Confirmação</span>
                        </div>
                    </div>
                @endif
            </a>

            <div class="flex items-center gap-2 text-xs font-semibold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-full border border-emerald-200/60">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Ambiente Seguro
            </div>
        </div>
    </header>

    <main class="flex-1 py-10 sm:py-16 flex items-center">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 w-full">
            <div class="bg-surface rounded-3xl p-6 sm:p-10 border border-line/80 shadow-sm text-center print-card">

                {{-- Cabeçalho do Comprovante para Impressão / PDF --}}
                <div class="only-print hidden print:block border-b border-line/80 pb-6 mb-6 text-center">
                    <div class="flex flex-col items-center justify-center">
                        @if($settings->logo_path)
                            <img src="{{ asset('storage/' . ltrim($settings->logo_path, '/')) }}" alt="{{ $settings->clinic_name }}" class="h-12 sm:h-14 w-auto object-contain mx-auto mb-2">
                        @else
                            <span class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-sky-600 to-teal-500 text-white flex items-center justify-center font-black text-xl shadow-sm mx-auto mb-2">+</span>
                        @endif
                        <span class="text-sm font-bold text-ink">{{ $settings->clinic_name }}</span>
                        <span class="block text-xs text-ink-muted font-semibold tracking-wide">Comprovante de Presença Confirmada</span>
                    </div>
                </div>

                @if(session('confirmed_success'))
                    <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-semibold">
                        {{ session('confirmed_success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-xs text-left">
                        <strong class="font-bold block mb-1">Não foi possível concluir a confirmação:</strong>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($appointment->status === \App\Enums\AppointmentStatus::Confirmed)
                    <div class="w-16 h-16 bg-emerald-500 text-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200 mb-3">
                        Agendamento Confirmado
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight mb-2">
                        Presença Confirmada!
                    </h1>
                    <p class="text-ink-muted text-sm leading-relaxed mb-8 max-w-lg mx-auto">
                        @if($appointment->isOnline())
                            Seu agendamento está confirmado. Nossa equipe enviará o link de acesso à videochamada antes do horário marcado.
                        @else
                            Seu agendamento está confirmado. Aguardamos você na data e horário marcados.
                        @endif
                    </p>
                @elseif($appointment->status === \App\Enums\AppointmentStatus::Cancelled)
                    <div class="w-16 h-16 bg-red-500 text-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight mb-2">
                        Agendamento Cancelado
                    </h1>
                    <p class="text-ink-muted text-sm leading-relaxed mb-8 max-w-lg mx-auto">
                        Este agendamento encontra-se cancelado e não pode mais ser confirmado por este link.
                    </p>
                @elseif($isExpired)
                    <div class="w-16 h-16 bg-amber-500 text-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight mb-2">
                        Prazo de Confirmação Expirado
                    </h1>
                    <p class="text-ink-muted text-sm leading-relaxed mb-8 max-w-lg mx-auto">
                        A confirmação pelo link deve ser realizada com pelo menos <strong>24 horas de antecedência</strong>. Entre em contato com a clínica para verificar a disponibilidade do seu horário.
                    </p>
                @else
                    <div class="w-16 h-16 text-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg" style="background: var(--brand-primary);">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 text-amber-800 text-xs font-bold border border-amber-200/70 mb-4">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        Aguardando Confirmação
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight mb-3">
                        Confirme seu Agendamento
                    </h1>
                    <p class="text-ink-muted text-sm leading-relaxed mb-6 max-w-lg mx-auto">
                        Confira o resumo do seu atendimento pré-agendado abaixo e clique no botão para confirmar sua presença.
                    </p>

                    <div class="mb-8 rounded-2xl bg-amber-50/90 border border-amber-200 px-4 py-3 text-xs sm:text-sm text-amber-900 text-left flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>
                            <strong>Lembrete importante:</strong> Esta confirmação deve ser realizada <strong>até 24h antes do atendimento</strong> para garantir a reserva do seu horário.
                        </span>
                    </div>
                @endif

                {{-- Resumo do Atendimento --}}
                <div class="bg-page/80 rounded-2xl p-5 sm:p-6 border border-line/70 text-left mb-8 space-y-3.5 text-sm">
                    @if($appointment->verification_code)
                        <div class="flex items-center justify-between border-b border-line/60 pb-3">
                            <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Código de Registro</span>
                            <span class="font-mono font-black text-sm text-ink px-2.5 py-1 rounded-lg bg-surface border border-line">{{ $appointment->verification_code }}</span>
                        </div>
                    @endif

                    <div class="flex items-center justify-between border-b border-line/60 pb-3">
                        <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Paciente</span>
                        <strong class="text-ink font-semibold">{{ $appointment->patient_name }}</strong>
                    </div>

                    <div class="flex items-center justify-between border-b border-line/60 pb-3">
                        <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Atendimento</span>
                        <span class="text-ink font-semibold">{{ $appointment->bookable_title ?? $appointment->professional?->bookable_title ?? 'Atendimento' }}</span>
                    </div>

                    @if($appointment->professional?->teamMember?->name && ! $appointment->professional?->hide_professional_online)
                        <div class="flex items-center justify-between border-b border-line/60 pb-3">
                            <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Profissional</span>
                            <span class="text-ink font-semibold">{{ $appointment->professional->teamMember->name }}</span>
                        </div>
                    @endif

                    <div class="flex items-center justify-between border-b border-line/60 pb-3">
                        <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Data</span>
                        <strong class="text-ink font-semibold">{{ $appointment->starts_at?->format('d/m/Y') }}</strong>
                    </div>

                    <div class="flex items-center justify-between border-b border-line/60 pb-3">
                        <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Horário</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-xl font-black text-sm border border-line print-badge-brand"
                              style="background: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); color: var(--brand-primary); border-color: color-mix(in srgb, var(--brand-primary) 25%, var(--theme-line));">
                            {{ $appointment->starts_at?->format('H:i') }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between border-b border-line/60 pb-3">
                        <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Modalidade</span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold border border-line print-badge-brand"
                              style="background: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); color: var(--brand-primary); border-color: color-mix(in srgb, var(--brand-primary) 25%, var(--theme-line));">
                            {{ $appointment->convenio_id || $appointment->convenio_name ? 'Convênio: '.($appointment->convenio_name ?? $appointment->convenio?->name) : 'Particular' }}
                        </span>
                    </div>

                    @if($appointment->isOnline())
                        <div class="flex items-center justify-between pt-1">
                            <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Canal</span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold border border-line print-badge-brand"
                                  style="background: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); color: var(--brand-primary); border-color: color-mix(in srgb, var(--brand-primary) 25%, var(--theme-line));">
                                <svg class="w-3.5 h-3.5 text-brand shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                </svg>
                                <span>Consulta Online (Telemedicina)</span>
                            </span>
                        </div>
                    @else
                        @if(($hasUnits ?? false) && ($appointment->clinic_unit_id || $appointment->clinic_unit_name))
                            <div class="flex items-center justify-between border-b border-line/60 pb-3">
                                <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Unidade</span>
                                <span class="text-ink font-semibold">{{ $appointment->clinic_unit_name ?? $appointment->clinicUnit?->name }}</span>
                            </div>
                        @endif
                        <div class="flex items-start justify-between pt-1">
                            <span class="text-ink-muted text-xs font-medium uppercase tracking-wider shrink-0 mr-4">Local</span>
                            <span class="text-ink text-right text-xs leading-relaxed">
                                {{ (($hasUnits ?? false) && $appointment->clinicUnit?->address_full) ? $appointment->clinicUnit->address_full : $settings->formatted_address }}
                            </span>
                        </div>
                    @endif
                </div>

                @if($canConfirm)
                    <form action="{{ route('agendamento.confirmar.submit', ['token' => $appointment->confirmation_token]) }}" method="POST" class="space-y-5">
                        @csrf
                        {{-- Honeypot anti-bot --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="website">Não preencher</label>
                            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                        </div>

                        @if($settings->turnstile_enabled && $settings->turnstile_site_key)
                            <div class="flex justify-center">
                                <div class="cf-turnstile" data-sitekey="{{ $settings->turnstile_site_key }}" data-theme="light"></div>
                            </div>
                        @endif

                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2.5 text-white font-bold px-6 py-4 rounded-2xl shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-sm sm:text-base cursor-pointer"
                                style="background-color: var(--brand-primary);">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Confirmar Meu Agendamento</span>
                        </button>
                    </form>
                @else
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 no-print">
                        @if($appointment->status === \App\Enums\AppointmentStatus::Confirmed)
                            <button type="button" onclick="window.print()"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-surface hover:bg-page text-ink font-bold px-6 py-3.5 rounded-2xl border-2 border-line hover:border-line shadow-sm transition-all duration-200 text-sm cursor-pointer hover:-translate-y-0.5">
                                <svg class="w-5 h-5 text-ink-muted shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                </svg>
                                <span>Salvar em PDF</span>
                            </button>
                        @endif
                        <a href="{{ route('home') }}"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-surface-muted hover:bg-line text-ink font-bold px-6 py-3.5 rounded-2xl transition-colors text-sm">
                            Voltar para o Site
                        </a>
                    </div>
                @endif

            </div>
        </div>
    </main>

</body>
</html>
