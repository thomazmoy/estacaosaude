<!DOCTYPE html>
<html lang="pt-BR" class="h-full bg-page">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Pré-Agendamento Online | {{ $settings->clinic_name }}</title>
    <meta name="description" content="Solicitação de pré-agendamento online rápido e seguro de consultas, exames, terapias e procedimentos na {{ $settings->clinic_name }}.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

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

    {{-- Cloudflare Turnstile se ativo --}}
    @if($settings->turnstile_enabled)
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif

    {{-- Tema de Cores Personalizável (marca, fundo claro/escuro e destaque) --}}
    <x-site.theme-head :settings="$settings" />

    <style>
        /* Cards Simples e Funcionais (Modalidade e Categoria) */
        .cb-modality-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid var(--theme-line, #e2e8f0);
            background: var(--theme-surface, #ffffff);
            color: var(--theme-ink, #334155);
            cursor: pointer;
            transition: all 0.18s ease;
            text-align: left;
        }

        .cb-modality-card:hover {
            border-color: var(--theme-line, #cbd5e1);
            background: var(--theme-surface-muted, #f8fafc);
        }

        .cb-modality-card.is-active {
            border-color: var(--brand-primary) !important;
            background: color-mix(in srgb, var(--brand-primary) 10%, var(--theme-surface, #ffffff)) !important;
            color: var(--brand-primary) !important;
            box-shadow: 0 0 0 1px var(--brand-primary);
        }

        /* Card de Escolha da Unidade da Clínica */
        .cb-unit-card {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1.5px solid var(--theme-line, #e2e8f0);
            background: var(--theme-surface, #ffffff);
            color: var(--theme-ink, #1e293b);
            cursor: pointer;
            transition: all 0.18s ease;
            text-align: left;
        }

        .cb-unit-card:hover {
            border-color: var(--theme-line, #cbd5e1);
            background: var(--theme-surface-muted, #f8fafc);
        }

        .cb-unit-card.is-active {
            border-color: var(--brand-primary) !important;
            background: color-mix(in srgb, var(--brand-primary) 10%, var(--theme-surface, #ffffff)) !important;
            box-shadow: 0 0 0 1px var(--brand-primary);
        }

        /* Card de Escolha do Convênio Credenciado */
        .cb-convenio-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
            padding: 12px;
            border-radius: 14px;
            border: 1.5px solid var(--theme-line, #e2e8f0);
            background: var(--theme-surface, #ffffff);
            color: var(--theme-ink, #1e293b);
            cursor: pointer;
            transition: all 0.18s ease;
            text-align: left;
        }

        .cb-convenio-card:hover {
            border-color: var(--theme-line, #cbd5e1);
            background: var(--theme-surface-muted, #f8fafc);
            transform: translateY(-1px);
        }

        .cb-convenio-card.is-active {
            border-color: var(--brand-primary) !important;
            background: color-mix(in srgb, var(--brand-primary) 10%, var(--theme-surface, #ffffff)) !important;
            box-shadow: 0 0 0 1px var(--brand-primary);
        }

        .cb-convenio-logo-box {
            width: 100%;
            height: 68px;
            border-radius: 10px;
            background: var(--theme-surface, #ffffff);
            border: 1px solid var(--theme-line, #f1f5f9);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 8px 14px;
        }

        .cb-convenio-card:hover .cb-convenio-logo-box {
            border-color: var(--theme-line, #e2e8f0);
        }

        .cb-convenio-card.is-active .cb-convenio-logo-box {
            background: var(--theme-surface, #ffffff);
            border-color: color-mix(in srgb, var(--brand-primary) 30%, var(--theme-line, #e2e8f0));
        }

        .cb-convenio-logo-img {
            max-height: 48px;
            max-width: 160px;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }

        .cb-category-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 12px 10px;
            border-radius: 12px;
            border: 1.5px solid var(--theme-line, #e2e8f0);
            background: var(--theme-surface, #ffffff);
            color: var(--theme-ink-muted, #475569);
            cursor: pointer;
            transition: all 0.18s ease;
            text-align: center;
        }

        .cb-category-card:hover {
            border-color: var(--theme-line, #cbd5e1);
            background: var(--theme-surface-muted, #f8fafc);
            color: var(--theme-ink, #0f172a);
        }

        .cb-category-card.is-active {
            border-color: var(--brand-primary) !important;
            background: color-mix(in srgb, var(--brand-primary) 10%, var(--theme-surface, #ffffff)) !important;
            color: var(--brand-primary) !important;
            box-shadow: 0 0 0 1px var(--brand-primary);
        }

        .cb-category-title {
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
        }

        .cb-category-card.is-active .cb-category-title {
            font-weight: 700;
        }

        /* Card de Resumo da Solicitação (Passo 3) */
        .cb-summary-card {
            border-radius: 14px;
            border: 1.5px solid var(--theme-line, #e2e8f0);
            background: var(--theme-surface, #ffffff);
            overflow: hidden;
        }

        .cb-summary-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 16px;
            border-bottom: 1px solid var(--theme-line, #e2e8f0);
            background: color-mix(in srgb, var(--brand-primary) 8%, var(--theme-surface-muted, #f8fafc));
        }

        .cb-summary-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1px;
            background-color: var(--theme-line, #e2e8f0);
        }

        @media (min-width: 640px) {
            .cb-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .cb-summary-cell {
            background-color: var(--theme-surface, #ffffff);
            padding: 12px 16px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 2px;
        }

        /* Combobox com Digitação */
        .cb-combobox-dropdown {
            background-color: var(--theme-surface, #ffffff) !important;
            border-color: var(--theme-line, #e2e8f0) !important;
            color: var(--theme-ink, #0f172a) !important;
            opacity: 1 !important;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.25), 0 8px 10px -6px rgba(0, 0, 0, 0.2) !important;
            z-index: 60 !important;
            scrollbar-width: thin;
            scrollbar-color: var(--theme-line, #cbd5e1) transparent;
        }
        .cb-combobox-dropdown::-webkit-scrollbar {
            width: 6px;
        }
        .cb-combobox-dropdown::-webkit-scrollbar-thumb {
            background-color: var(--theme-line, #cbd5e1);
            border-radius: 4px;
        }

        /* Stepper de Fases */
        .cb-stepper-active {
            background-color: var(--brand-primary) !important;
            color: var(--theme-on-primary, #ffffff) !important;
            box-shadow: 0 4px 14px color-mix(in srgb, var(--brand-primary) 35%, transparent) !important;
            outline: 4px solid color-mix(in srgb, var(--brand-primary) 18%, var(--theme-surface, white)) !important;
            transform: scale(1.05);
        }
        .cb-stepper-done {
            background-color: var(--theme-brand-strong, color-mix(in srgb, var(--brand-primary) 85%, black)) !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1) !important;
            outline: 4px solid color-mix(in srgb, var(--brand-primary) 15%, var(--theme-surface, white)) !important;
        }
        .cb-stepper-label-active {
            color: var(--brand-primary) !important;
            font-weight: 800 !important;
        }
        .cb-stepper-label-done {
            color: var(--theme-brand-strong, color-mix(in srgb, var(--brand-primary) 80%, black)) !important;
            font-weight: 700 !important;
        }

        body { font-family: var(--font-sans); }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-full flex flex-col bg-page text-ink antialiased" x-data="appointmentWizard()" x-cloak>

    {{-- Cabeçalho Focado: Apenas Logo, Segurança e Link de Retorno --}}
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
                        <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-sky-600 to-teal-500 text-white flex items-center justify-center font-black text-lg shadow-sm">
                            +
                        </span>
                        <div class="flex flex-col">
                            <span class="font-extrabold text-ink text-lg leading-tight tracking-tight">{{ $settings->clinic_name }}</span>
                            <span class="text-[10px] text-brand font-bold uppercase tracking-wider">Pré-Agendamento Online</span>
                        </div>
                    </div>
                @endif
            </a>

            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2 text-xs font-semibold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-full border border-emerald-200/60">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Ambiente 100% Seguro
                </div>
            </div>
        </div>
    </header>

    {{-- Conteúdo Principal: Funil de Agendamento --}}
    <main class="flex-1 py-8 sm:py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6">

            {{-- Indicador Numérico de Passos (Stepper de 4 Passos) --}}
            <div class="mb-8">
                {{-- Linha 1: Círculos com Barra de Conexão Centralizada Atrás --}}
                <div class="relative flex items-center justify-between">
                    {{-- Barra de Conexão Centralizada no Eixo dos Círculos --}}
                    <div class="absolute left-5 right-5 sm:left-[22px] sm:right-[22px] h-1 bg-line z-0 rounded-full pointer-events-none"
                         style="top: 50%; transform: translateY(-50%);">
                        {{-- Barra Ativa de Progresso com a cor primária da marca --}}
                        <div class="h-full rounded-full transition-all duration-500 ease-out"
                             style="background-color: var(--brand-primary);"
                             :style="'width: ' + ((step - 1) / 3 * 100) + '%;'"></div>
                    </div>

                    {{-- Círculo Passo 1 --}}
                    <div class="relative z-10 flex items-center justify-center cursor-pointer group" @click="goToStep(1)">
                        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 shadow-sm"
                             :class="{
                                 'cb-stepper-active': step === 1,
                                 'cb-stepper-done': step > 1,
                                 'bg-line text-ink-muted': step < 1
                             }">
                            <template x-if="step > 1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </template>
                            <template x-if="step <= 1">
                                <span>1</span>
                            </template>
                        </div>
                    </div>

                    {{-- Círculo Passo 2 --}}
                    <div class="relative z-10 flex items-center justify-center"
                         :class="canGoToStep2() ? 'cursor-pointer' : 'cursor-not-allowed opacity-80'"
                         @click="goToStep(2)">
                        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 shadow-sm"
                             :class="{
                                 'cb-stepper-active': step === 2,
                                 'cb-stepper-done': step > 2,
                                 'bg-surface text-slate-400 border-2 border-line': step < 2
                             }">
                            <template x-if="step > 2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </template>
                            <template x-if="step <= 2">
                                <span>2</span>
                            </template>
                        </div>
                    </div>

                    {{-- Círculo Passo 3 --}}
                    <div class="relative z-10 flex items-center justify-center"
                         :class="canGoToStep3() ? 'cursor-pointer' : 'cursor-not-allowed opacity-80'"
                         @click="goToStep(3)">
                        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 shadow-sm"
                             :class="{
                                 'cb-stepper-active': step === 3,
                                 'cb-stepper-done': step > 3,
                                 'bg-surface text-slate-400 border-2 border-line': step < 3
                             }">
                            <template x-if="step > 3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </template>
                            <template x-if="step <= 3">
                                <span>3</span>
                            </template>
                        </div>
                    </div>

                    {{-- Círculo Passo 4 --}}
                    <div class="relative z-10 flex items-center justify-center"
                         :class="canGoToStep4() ? 'cursor-pointer' : 'cursor-not-allowed opacity-80'"
                         @click="goToStep(4)">
                        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 shadow-sm"
                             :class="{
                                 'cb-stepper-active': step === 4,
                                 'bg-surface text-slate-400 border-2 border-line': step < 4
                             }">
                            <span>4</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Mensagens de Erro da Sessão (se houver) --}}
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-800 rounded-2xl p-4 mb-6 text-sm shadow-xs">
                    <strong class="font-bold block mb-1">Ops, houve um problema ao confirmar seu agendamento:</strong>
                    <ul class="list-disc pl-5 space-y-1 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Formulário e Container em Slide --}}
            <form action="{{ route('agendamento.store') }}" method="POST" id="appointment-form"
                  class="bg-surface rounded-3xl border border-line/90 shadow-sm relative">
                @csrf

                {{-- Campos Ocultos para Submissão Final --}}
                <input type="hidden" name="attendance_modality" :value="attendanceModality">
                @if($hasUnits)
                    <input type="hidden" name="unit_id" :value="attendanceModality === 'online' ? '' : unitId">
                @endif
                <input type="hidden" name="modalidade" :value="modality">
                <input type="hidden" name="convenio_id" :value="convenioId">
                <input type="hidden" name="bookable_type" :value="category">
                <input type="hidden" name="bookable_id" :value="bookableId">
                <input type="hidden" name="professional_id" :value="professionalId">
                <input type="hidden" name="date" :value="date">
                <input type="hidden" name="time" :value="time">

                {{-- PASSO 1: Unidade (quando ativa) e Modalidade de Atendimento (Particular ou Convênio / Plano de Saúde) --}}
                <div x-show="step === 1"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="p-6 sm:p-10 space-y-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider block mb-1" style="color: var(--brand-primary);">Passo 1 de 4</span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">Como você deseja ser atendido?</h1>
                        <p class="text-sm text-ink-muted mt-1">
                            @if($hasUnits)
                                Escolha a unidade de preferência e informe se o seu atendimento será particular ou por convênio / plano de saúde.
                            @else
                                Escolha se o seu atendimento será particular ou por convênio / plano de saúde.
                            @endif
                        </p>
                    </div>

                    @if($telemedicineEnabled)
                        {{-- 0. Escolha do Canal de Atendimento (Presencial ou Online) --}}
                        <div class="space-y-3 pb-4 border-b border-line">
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink">
                                Canal de Atendimento
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <button type="button" @click="selectAttendanceModality('in_person')"
                                        class="cb-modality-card"
                                        :class="attendanceModality === 'in_person' ? 'is-active' : ''">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        <div class="text-left">
                                            <span class="block text-sm font-bold leading-snug">Atendimento Presencial</span>
                                            <span class="block text-[11px] text-ink-muted font-normal">Na clínica física</span>
                                        </div>
                                    </div>
                                    <span class="w-4 h-4 rounded-full border flex items-center justify-center shrink-0 transition-colors"
                                          :style="attendanceModality === 'in_person' ? 'border-color: var(--brand-primary); background-color: var(--brand-primary); color: var(--theme-on-primary, #ffffff);' : 'border-color: var(--theme-line, #cbd5e1); background-color: var(--theme-surface, #ffffff);'">
                                        <svg x-show="attendanceModality === 'in_person'" class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                </button>

                                <button type="button" @click="selectAttendanceModality('online')"
                                        class="cb-modality-card"
                                        :class="attendanceModality === 'online' ? 'is-active' : ''">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        <div class="text-left">
                                            <span class="block text-sm font-bold leading-snug">Consulta Online</span>
                                            <span class="block text-[11px] text-ink-muted font-normal">Telemedicina por vídeo</span>
                                        </div>
                                    </div>
                                    <span class="w-4 h-4 rounded-full border flex items-center justify-center shrink-0 transition-colors"
                                          :style="attendanceModality === 'online' ? 'border-color: var(--brand-primary); background-color: var(--brand-primary); color: var(--theme-on-primary, #ffffff);' : 'border-color: var(--theme-line, #cbd5e1); background-color: var(--theme-surface, #ffffff);'">
                                        <svg x-show="attendanceModality === 'online'" class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                </button>
                            </div>
                        </div>

                        <div x-show="attendanceModality === 'online'" x-cloak
                             class="rounded-2xl border border-sky-200 bg-sky-50/70 p-4 flex items-start gap-3">
                            <svg class="w-5 h-5 shrink-0 mt-0.5" style="color: var(--brand-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <div class="text-xs text-ink leading-relaxed">
                                <strong class="font-bold text-ink block">Atendimento Remoto por Videoconferência</strong>
                                Você será atendido por vídeo sem precisar se deslocar até uma unidade física. O link da sala será disponibilizado após a confirmação.
                            </div>
                        </div>
                    @endif

                    @if($hasUnits)
                        {{-- 1. Escolha da Unidade da Clínica --}}
                        <div x-show="attendanceModality !== 'online'" class="space-y-3 pb-4 border-b border-line">
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink">
                                1. Em qual unidade você deseja ser atendido?
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <template x-for="unit in units" :key="unit.id">
                                    <button type="button" @click="selectUnit(unit)"
                                            class="cb-unit-card"
                                            :class="unitId == unit.id ? 'is-active' : ''">
                                        <div class="flex items-start gap-3 min-w-0">
                                            <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 mt-0.5 transition-colors"
                                                 :style="unitId == unit.id
                                                     ? 'background-color: var(--brand-primary); color: var(--theme-on-primary, #ffffff);'
                                                     : 'background-color: var(--theme-surface-muted, #f1f5f9); color: var(--theme-ink-muted, #475569);'">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                </svg>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <span class="block text-sm font-bold leading-snug"
                                                      :style="unitId == unit.id ? 'color: var(--brand-primary);' : 'color: var(--theme-ink);'"
                                                      x-text="unit.name"></span>
                                                <span x-show="unit.address_full"
                                                      class="block text-xs text-ink-muted leading-snug mt-0.5"
                                                      x-text="unit.address_full"></span>
                                            </div>
                                        </div>
                                        <span class="w-4 h-4 rounded-full border flex items-center justify-center shrink-0 mt-1 transition-colors"
                                              :style="unitId == unit.id ? 'border-color: var(--brand-primary); background-color: var(--brand-primary); color: var(--theme-on-primary, #ffffff);' : 'border-color: var(--theme-line, #cbd5e1); background-color: var(--theme-surface, #ffffff);'">
                                            <svg x-show="unitId == unit.id" class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        </span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    @endif

                    {{-- Escolha da Modalidade --}}
                    <div class="space-y-3">
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink">
                            {{ $hasUnits ? '2. Selecione a Modalidade:' : '1. Selecione a Modalidade:' }}
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            {{-- Card Particular --}}
                            <button type="button" @click="selectModality('particular')"
                                    class="cb-modality-card"
                                    :class="modality === 'particular' ? 'is-active' : ''">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span class="text-sm font-bold leading-snug">Particular</span>
                                </div>
                                <span class="w-4 h-4 rounded-full border flex items-center justify-center shrink-0 transition-colors"
                                      :style="modality === 'particular' ? 'border-color: var(--brand-primary); background-color: var(--brand-primary); color: var(--theme-on-primary, #ffffff);' : 'border-color: var(--theme-line, #cbd5e1); background-color: var(--theme-surface, #ffffff);'">
                                    <svg x-show="modality === 'particular'" class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </button>

                            {{-- Card Convênio --}}
                            <button type="button" @click="selectModality('convenio')"
                                    class="cb-modality-card"
                                    :class="modality === 'convenio' ? 'is-active' : ''">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    <span class="text-sm font-bold leading-snug">Convênio / Plano de Saúde</span>
                                </div>
                                <span class="w-4 h-4 rounded-full border flex items-center justify-center shrink-0 transition-colors"
                                      :style="modality === 'convenio' ? 'border-color: var(--brand-primary); background-color: var(--brand-primary); color: var(--theme-on-primary, #ffffff);' : 'border-color: var(--theme-line, #cbd5e1); background-color: var(--theme-surface, #ffffff);'">
                                    <svg x-show="modality === 'convenio'" class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </button>
                        </div>

                        {{-- Seleção do Convênio Credenciado --}}
                        <div x-show="modality === 'convenio'" x-transition.opacity.duration.250ms class="pt-4 space-y-3 border-t border-line">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-bold uppercase tracking-wider text-ink">
                                    {{ $hasUnits ? '3. Selecione o seu Plano / Convênio:' : '2. Selecione o seu Plano / Convênio:' }}
                                </label>
                                <span x-show="isLoadingConvenios" class="text-xs font-semibold flex items-center gap-1.5" style="color: var(--brand-primary);">
                                    <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                    Carregando convênios...
                                </span>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3" x-show="convenios.length > 0">
                                <template x-for="conv in convenios" :key="conv.id">
                                    <button type="button" @click="selectConvenio(conv)"
                                            class="cb-convenio-card"
                                            :class="convenioId == conv.id ? 'is-active' : ''">
                                        <div class="cb-convenio-logo-box">
                                            <template x-if="conv.logo_url">
                                                <img :src="conv.logo_url" :alt="conv.name" class="cb-convenio-logo-img">
                                            </template>
                                            <template x-if="!conv.logo_url">
                                                <svg class="w-7 h-7" style="color: var(--brand-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                                </svg>
                                            </template>
                                        </div>
                                        <div class="flex-1 flex items-center justify-between gap-2 w-full pt-0.5">
                                            <span class="text-xs sm:text-sm font-bold leading-snug text-left"
                                                  :style="convenioId == conv.id ? 'color: var(--brand-primary);' : 'color: var(--theme-ink);'"
                                                  x-text="conv.name"></span>
                                            <span class="w-4 h-4 rounded-full border flex items-center justify-center shrink-0 transition-colors"
                                                  :style="convenioId == conv.id ? 'border-color: var(--brand-primary); background-color: var(--brand-primary); color: var(--theme-on-primary, #ffffff);' : 'border-color: var(--theme-line, #cbd5e1); background-color: var(--theme-surface, #ffffff);'">
                                                <svg x-show="convenioId == conv.id" class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            </span>
                                        </div>
                                    </button>
                                </template>
                            </div>

                            <div x-show="convenios.length === 0 && !isLoadingConvenios" class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium">
                                Nenhum convênio com atendimento cadastrado para agendamento online no momento.
                            </div>
                        </div>
                    </div>

                    {{-- Botão de Avanço do Passo 1 --}}
                    <div class="pt-6 border-t border-line flex justify-end relative z-0">
                        <button type="button" @click="goToStep(2)" :disabled="!canGoToStep2()"
                                class="inline-flex items-center gap-2 px-7 py-3.5 rounded-2xl font-bold text-sm text-white transition-all shadow-md"
                                :class="canGoToStep2()
                                    ? 'cursor-pointer hover:opacity-95'
                                    : 'bg-slate-300 cursor-not-allowed opacity-75'"
                                :style="canGoToStep2() ? 'background-color: var(--brand-primary); box-shadow: 0 10px 25px -5px color-mix(in srgb, var(--brand-primary) 35%, transparent);' : ''">
                            <span>Avançar</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </div>

                {{-- PASSO 2: Tipo de Agendamento, Atendimento e Médico --}}
                <div x-show="step === 2"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="p-6 sm:p-10 space-y-6">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider block mb-1" style="color: var(--brand-primary);">Passo 2 de 4</span>
                                    <h2 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">O que você deseja agendar?</h2>
                                    <p class="text-sm text-ink-muted mt-1">Selecione o tipo de serviço para carregar os atendimentos e médicos especialistas disponíveis.</p>
                                    {{-- Modalidade selecionada no Passo 1 --}}
                                    <div class="mt-2 inline-flex flex-wrap items-center gap-2 px-3 py-1 rounded-lg text-xs font-semibold border border-line"
                                         style="background-color: color-mix(in srgb, var(--brand-primary) 10%, var(--theme-surface)); color: var(--theme-ink);">
                                        @if($hasUnits)
                                            <span x-show="unitName" x-text="'Unidade: ' + unitName"></span>
                                            <span x-show="unitName">•</span>
                                        @endif
                                        <span x-text="modality === 'convenio' ? 'Convênio: ' + (convenioName || 'Selecionado') : 'Modalidade: Particular'"></span>
                                        <span>•</span>
                                        <button type="button" @click="goToStep(1)" class="hover:underline font-bold cursor-pointer" style="color: var(--brand-primary);">Alterar</button>
                                    </div>
                                </div>

                                {{-- 1. Escolha o Tipo de Agendamento --}}
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2.5">
                                        1. Escolha o Tipo de Agendamento:
                                    </label>
                                    <div :class="attendanceModality === 'online' ? 'grid grid-cols-1 max-w-xs' : 'grid grid-cols-2 sm:grid-cols-5 gap-2.5'">
                                        @foreach($categories as $cat)
                                            <button type="button"
                                                    x-show="attendanceModality !== 'online' || {{ $cat['supports_online'] ? 'true' : 'false' }}"
                                                    @click="selectCategory('{{ $cat['id'] }}')"
                                                    class="cb-category-card"
                                                    :class="category === '{{ $cat['id'] }}' ? 'is-active' : ''">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $cat['svg_path'] }}"/></svg>
                                                <span class="cb-category-title">{{ $cat['name'] }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- 2. Select com Digitação de Atendimentos Cadastrados da Categoria --}}
                                <div x-show="category" x-transition.opacity.duration.300ms class="space-y-2 relative z-30">
                                    <div class="flex items-center justify-between">
                                        <label for="bookable-search-input" class="block text-xs font-bold uppercase tracking-wider text-ink">
                                            2. Selecione o Atendimento Desejado:
                                        </label>
                                        <span x-show="isLoadingAtendimentos" class="text-xs font-semibold flex items-center gap-1.5" style="color: var(--brand-primary);">
                                            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                            Carregando atendimentos...
                                        </span>
                                    </div>

                                    {{-- Combobox com Opção de Digitar --}}
                                    <div class="relative z-30" @click.outside="isAtendimentoOpen = false">
                                        <div class="relative flex items-center">
                                            <input
                                                id="bookable-search-input"
                                                type="text"
                                                x-model="searchAtendimento"
                                                @focus="isAtendimentoOpen = true"
                                                @input="isAtendimentoOpen = true; if (!searchAtendimento) { bookableId = ''; }"
                                                @keydown.escape="isAtendimentoOpen = false"
                                                :placeholder="isLoadingAtendimentos ? 'Carregando atendimentos...' : 'Digite para buscar ou selecione o atendimento...'"
                                                :disabled="isLoadingAtendimentos || atendimentos.length === 0"
                                                autocomplete="off"
                                                class="w-full bg-surface border border-line rounded-2xl py-3.5 text-sm font-medium text-ink focus:outline-none focus:ring-2 shadow-xs transition-all placeholder:text-slate-400 disabled:bg-page disabled:cursor-not-allowed"
                                                :class="isAtendimentoOpen ? 'ring-2' : ''"
                                                :style="isAtendimentoOpen ? 'border-color: var(--brand-primary); --tw-ring-color: color-mix(in srgb, var(--brand-primary) 30%, transparent); padding-left: 2.75rem !important; padding-right: 4.5rem !important;' : 'padding-left: 2.75rem !important; padding-right: 4.5rem !important;'"
                                            >

                                            {{-- Ícone de Busca à Esquerda --}}
                                            <div class="absolute left-4 pointer-events-none text-slate-400 flex items-center">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                                </svg>
                                            </div>

                                            {{-- Ações à Direita: Limpar e Abrir/Fechar Dropdown --}}
                                            <div class="absolute right-3 flex items-center gap-1">
                                                <button
                                                    type="button"
                                                    x-show="searchAtendimento"
                                                    @click="clearAtendimento()"
                                                    class="p-1 text-slate-400 hover:text-ink-muted rounded-lg hover:bg-surface-muted transition-colors"
                                                    title="Limpar seleção"
                                                >
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>

                                                <button
                                                    type="button"
                                                    @click="isAtendimentoOpen = !isAtendimentoOpen"
                                                    :disabled="isLoadingAtendimentos || atendimentos.length === 0"
                                                    class="p-1 text-slate-400 hover:text-ink-muted rounded-lg hover:bg-surface-muted transition-colors"
                                                    title="Abrir opções"
                                                >
                                                    <svg class="w-4 h-4 transition-transform duration-200" :class="isAtendimentoOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>

                                        {{-- Dropdown de Resultados da Digitação --}}
                                        <div
                                            x-show="isAtendimentoOpen && !isLoadingAtendimentos && atendimentos.length > 0"
                                            x-transition:enter="transition ease-out duration-150"
                                            x-transition:enter-start="opacity-0 translate-y-1"
                                            x-transition:enter-end="opacity-100 translate-y-0"
                                            x-transition:leave="transition ease-in duration-100"
                                            x-transition:leave-start="opacity-100 translate-y-0"
                                            x-transition:leave-end="opacity-0 translate-y-1"
                                            class="cb-combobox-dropdown absolute left-0 right-0 z-50 mt-1.5 w-full bg-surface rounded-2xl border border-line shadow-2xl max-h-64 overflow-y-auto py-1.5 focus:outline-none text-sm"
                                            x-cloak
                                        >
                                            <template x-for="item in filteredAtendimentos" :key="item.id">
                                                <div
                                                    @click="selectAtendimento(item)"
                                                    class="px-4 py-2.5 flex items-center justify-between cursor-pointer transition-colors bg-surface"
                                                    :class="bookableId == item.id
                                                        ? 'bg-surface-muted font-bold text-ink'
                                                        : 'hover:bg-page text-ink'"
                                                >
                                                    <div class="flex flex-col">
                                                        <span x-text="item.title" class="text-sm font-semibold"></span>
                                                        <span x-show="item.specialty && categoria !== 'consultation'" x-text="item.specialty" class="text-[11px] text-slate-400"></span>
                                                    </div>
                                                    <div class="flex items-center gap-2">
                                                        <span x-show="item.price" x-text="item.price" class="text-xs font-semibold px-2 py-0.5 rounded-full bg-surface-muted text-ink"></span>
                                                        <svg x-show="bookableId == item.id" class="w-4 h-4" style="color: var(--brand-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </template>

                                            <div x-show="filteredAtendimentos.length === 0" class="px-4 py-3 text-center text-xs text-ink-muted">
                                                Nenhum atendimento encontrado para "<span x-text="searchAtendimento" class="font-semibold"></span>".
                                            </div>
                                        </div>

                                        {{-- Fallback nativo oculto para manter sincronização e acessibilidade --}}
                                        <select id="bookable-select" style="display: none !important;" tabindex="-1" aria-hidden="true" :value="bookableId" @change="onAtendimentoChange($event)">
                                            <option value="" disabled :selected="!bookableId">Selecione o atendimento...</option>
                                            <template x-for="item in atendimentos" :key="item.id">
                                                <option :value="item.id" x-text="item.title + (item.price ? ' — ' + item.price : '')" :selected="bookableId == item.id"></option>
                                            </template>
                                        </select>
                                    </div>

                                    <p x-show="!isLoadingAtendimentos && atendimentos.length === 0 && category" class="text-xs text-amber-600">
                                        Nenhum atendimento ativo cadastrado nesta categoria no momento.
                                    </p>
                                </div>

                                {{-- Indicador de Carregamento dos Profissionais --}}
                                <div x-show="bookableId && isLoadingProfessionals" class="py-2 flex items-center gap-2 text-xs font-semibold text-brand">
                                    <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                    <span>Buscando médicos e profissionais disponíveis...</span>
                                </div>

                                {{-- 3. Lista de Médicos Cadastrados para este Atendimento (Somente exibido se houver profissionais cadastrados) --}}
                                <div x-show="bookableId && !isLoadingProfessionals && hasNamedProfessionals()" x-transition.opacity.duration.300ms class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <label class="block text-xs font-bold uppercase tracking-wider text-ink">
                                            3. Escolha o Médico / Profissional:
                                        </label>
                                    </div>

                                    {{-- Cards dos Profissionais --}}
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <template x-for="prof in professionals.filter(p => Boolean((p.has_team_member || p.team_member_id) && p.name && !p.hide_professional_online))" :key="prof.id">
                                            <div @click="selectProfessional(prof)"
                                                 class="flex items-center gap-3.5 p-3.5 rounded-2xl border-2 transition-all cursor-pointer text-left group"
                                                 :class="professionalId === prof.id
                                                     ? 'shadow-sm ring-2'
                                                     : 'border-line bg-surface hover:border-line hover:bg-page'"
                                                 :style="professionalId === prof.id
                                                     ? 'border-color: var(--brand-primary); background-color: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); --tw-ring-color: color-mix(in srgb, var(--brand-primary) 25%, transparent);'
                                                     : ''">
                                                {{-- Foto ou Avatar --}}
                                                <div class="w-12 h-12 rounded-xl bg-surface-muted border border-line shrink-0 overflow-hidden flex items-center justify-center">
                                                    <template x-if="prof.photo_url">
                                                        <img :src="prof.photo_url" :alt="prof.name" class="w-full h-full object-cover">
                                                    </template>
                                                    <template x-if="!prof.photo_url">
                                                        <span class="font-bold text-base" style="color: var(--brand-primary);" x-text="(prof.name || 'DR').substring(0, 2).toUpperCase()"></span>
                                                    </template>
                                                </div>

                                                <div class="min-w-0 flex-1">
                                                    <span class="block text-sm font-bold text-ink leading-snug" x-text="prof.name"></span>
                                                    <span class="block text-xs text-ink-muted leading-snug" x-text="prof.role_title || 'Especialista'"></span>
                                                    <span x-show="prof.registration" class="block text-[11px] font-semibold" style="color: var(--brand-primary);" x-text="prof.registration"></span>
                                                </div>

                                                {{-- Indicador de Seleção --}}
                                                <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center shrink-0 transition-colors"
                                                     :class="professionalId === prof.id ? 'text-white' : 'border-line bg-surface'"
                                                     :style="professionalId === prof.id ? 'border-color: var(--brand-primary); background-color: var(--brand-primary);' : ''">
                                                    <svg x-show="professionalId === prof.id" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                {{-- Alerta de nenhum profissional cadastrado para este atendimento --}}
                                <div x-show="!isLoadingProfessionals && professionals.length === 0 && bookableId"
                                     x-transition.opacity.duration.300ms
                                     class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs text-center">
                                    Não há profissionais ativos com horários disponíveis para este atendimento no momento. Por favor, selecione outro atendimento.
                                </div>

                            {{-- Botões de Navegação do Passo 2 --}}
                            <div class="pt-6 border-t border-line flex items-center justify-between relative z-0">
                                <button type="button" @click="goToStep(1)"
                                        class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl font-bold text-sm text-ink-muted hover:text-ink hover:bg-surface-muted transition-colors cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                                    <span>Voltar</span>
                                </button>

                                <button type="button" @click="goToStep(3)" :disabled="!canGoToStep3()"
                                        class="inline-flex items-center gap-2 px-7 py-3.5 rounded-2xl font-bold text-sm text-white transition-all shadow-md"
                                        :class="canGoToStep3()
                                            ? 'cursor-pointer hover:opacity-95'
                                            : 'bg-slate-300 cursor-not-allowed opacity-75'"
                                        :style="canGoToStep3() ? 'background-color: var(--brand-primary); box-shadow: 0 10px 25px -5px color-mix(in srgb, var(--brand-primary) 35%, transparent);' : ''">
                                    <span>Avançar</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </button>
                            </div>
                        </div>

                        {{-- PASSO 3: Escolha da Data e Horário --}}
                        <div x-show="step === 3"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="p-6 sm:p-10 space-y-6">
                            <div>
                                    <span class="text-xs font-bold uppercase tracking-wider block mb-1" style="color: var(--brand-primary);">Passo 3 de 4</span>
                                    <h2 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">Quando você prefere ser atendido?</h2>
                                    {{-- Resumo do atendimento escolhido --}}
                                    <div class="mt-2 inline-flex flex-wrap items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-semibold border border-line"
                                         style="background-color: color-mix(in srgb, var(--brand-primary) 10%, var(--theme-surface)); color: var(--theme-ink);">
                                        @if($hasUnits)
                                            <span x-show="unitName" x-text="unitName"></span>
                                            <span x-show="unitName">•</span>
                                        @endif
                                        <span x-text="modality === 'convenio' ? (convenioName || 'Convênio') : 'Particular'"></span>
                                        <span>•</span>
                                        <span x-text="getCategoryLabel()"></span>
                                        <span>•</span>
                                        <span x-text="bookableTitle"></span>
                                        <span x-show="professionalName">•</span>
                                        <span x-show="professionalName" class="font-bold" style="color: var(--brand-primary);" x-text="professionalName"></span>
                                    </div>
                                </div>

                                {{-- Seleção da Data (nunca para trás) --}}
                                <div>
                                    <label for="date-input" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">
                                        1. Selecione o Dia:
                                    </label>
                                    <div class="max-w-md">
                                        <input type="date" id="date-input" x-model="date" @change="loadSlots()" @input="loadSlots()"
                                               :min="minDate" :max="maxDate || null"
                                               class="w-full bg-surface border border-line rounded-2xl px-4 py-3.5 text-sm font-semibold text-ink focus:outline-none focus:ring-2 shadow-xs cursor-pointer"
                                               style="--tw-ring-color: var(--brand-primary);">
                                        <span class="text-[11px] text-slate-400 mt-1 block">Apenas datas de hoje em diante estão disponíveis para agendamento.</span>
                                    </div>
                                </div>

                                {{-- Horários Disponíveis --}}
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <label class="block text-xs font-bold uppercase tracking-wider text-ink">
                                            2. Selecione um Horário Disponível:
                                        </label>
                                        <span x-show="isLoadingSlots" class="text-xs font-semibold flex items-center gap-1.5" style="color: var(--brand-primary);">
                                            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                            Consultando horários...
                                        </span>
                                    </div>

                                    {{-- Grade dos Horários --}}
                                    <div x-show="!isLoadingSlots && slots.length > 0" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2.5">
                                        <template x-for="slot in slots" :key="slot">
                                            <button type="button" @click="selectSlot(slot)"
                                                    class="py-3 px-2 rounded-xl text-xs font-bold border-2 transition-all cursor-pointer text-center flex items-center justify-center gap-1"
                                                    :class="time === slot
                                                        ? 'text-white shadow-sm ring-2 scale-102'
                                                        : 'bg-surface text-ink border-line hover:border-line'"
                                                    :style="time === slot
                                                        ? 'background-color: var(--brand-primary); border-color: var(--brand-primary); --tw-ring-color: color-mix(in srgb, var(--brand-primary) 30%, transparent);'
                                                        : ''">
                                                <svg x-show="time === slot" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                <span x-text="slot"></span>
                                            </button>
                                        </template>
                                    </div>

                                    {{-- Alerta sem horários --}}
                                    <div x-show="!isLoadingSlots && slots.length === 0 && date"
                                         class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs text-center">
                                        Nenhum horário livre encontrado para <strong x-text="formatDate(date)"></strong>. Por favor, tente selecionar outra data.
                                    </div>

                                    {{-- Se nenhuma data selecionada --}}
                                    <div x-show="!date" class="p-4 rounded-2xl bg-page border border-line text-ink-muted text-xs text-center">
                                        Selecione a data acima para visualizar a grade de horários disponíveis.
                                    </div>
                                    {{-- Confirmação do Horário Selecionado --}}
                                    <div x-show="time" class="pt-1">
                                        <div class="inline-flex items-center gap-2 text-xs font-semibold px-3.5 py-2 rounded-xl border border-sky-200/80 bg-sky-50 text-brand-strong shadow-xs">
                                            <svg class="w-4 h-4 shrink-0 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                            <span>Horário selecionado: <strong class="font-bold" x-text="time"></strong> para o dia <strong class="font-bold" x-text="formatDate(date)"></strong></span>
                                        </div>
                                    </div>
                                </div>

                            {{-- Botões de Navegação do Passo 3 --}}
                            <div class="pt-6 border-t border-line flex items-center justify-between">
                                <button type="button" @click="goToStep(2)"
                                        class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl font-bold text-sm text-ink-muted hover:text-ink hover:bg-surface-muted transition-colors cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                                    <span>Voltar</span>
                                </button>

                                <button type="button" @click="goToStep(4)" :disabled="!canGoToStep4()"
                                        class="inline-flex items-center gap-2 px-7 py-3.5 rounded-2xl font-bold text-sm text-white transition-all shadow-md"
                                        :class="canGoToStep4()
                                            ? 'cursor-pointer hover:opacity-95'
                                            : 'bg-slate-300 cursor-not-allowed opacity-75'"
                                        :style="canGoToStep4() ? 'background-color: var(--brand-primary); box-shadow: 0 10px 25px -5px color-mix(in srgb, var(--brand-primary) 35%, transparent);' : ''">
                                    <span>Avançar</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </button>
                            </div>
                        </div>

                        {{-- PASSO 4: Dados Pessoais & Confirmação --}}
                        <div x-show="step === 4"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="p-6 sm:p-10 space-y-6">
                            <div>
                                    <span class="text-xs font-bold uppercase tracking-wider block mb-1" style="color: var(--brand-primary);">Passo 4 de 4 • Solicitação de Pré-Agendamento</span>
                                    <h2 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">Finalizar Pré-Agendamento</h2>
                                    <p class="text-sm text-ink-muted mt-1">Preencha seus dados de contato. Todo agendamento é um pré-agendamento confirmado pela nossa equipe.</p>
                                </div>

                                {{-- Card de Resumo da Solicitação --}}
                                <div class="cb-summary-card">
                                    {{-- Cabeçalho Compacto --}}
                                    <div class="cb-summary-header">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 shrink-0" style="color: var(--brand-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                            </svg>
                                            <span class="text-xs font-bold uppercase tracking-wider text-ink">Resumo da Solicitação</span>
                                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full border border-sky-200/80 bg-sky-50 text-brand-strong"
                                                  x-text="getCategoryLabel()"></span>
                                        </div>
                                        <button type="button" @click="goToStep(2)"
                                                class="text-xs font-semibold hover:underline inline-flex items-center gap-1 transition-colors cursor-pointer"
                                                style="color: var(--brand-primary);">
                                            <span>Editar</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                            </svg>
                                        </button>
                                    </div>

                                    {{-- Grade 2x2 Sem Truncamento --}}
                                    <div class="cb-summary-grid">
                                        @if($hasUnits)
                                            {{-- Unidade --}}
                                            <div class="cb-summary-cell sm:col-span-2">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Unidade de Atendimento</span>
                                                    <button type="button" @click="goToStep(1)"
                                                            class="text-[11px] font-semibold hover:underline cursor-pointer"
                                                            style="color: var(--brand-primary);">
                                                        Alterar unidade
                                                    </button>
                                                </div>
                                                <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 flex-wrap">
                                                    <strong class="text-sm font-bold text-ink" x-text="unitName"></strong>
                                                    <span x-show="unitAddress" class="text-xs text-ink-muted" x-text="unitAddress"></span>
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Atendimento --}}
                                        <div class="cb-summary-cell">
                                            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Atendimento</span>
                                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                                <strong class="text-sm font-bold text-ink" x-text="bookableTitle"></strong>
                                                <span x-show="bookablePrice" x-text="bookablePrice"
                                                      class="text-xs font-bold px-2 py-0.5 rounded-full bg-surface-muted text-ink shrink-0"></span>
                                            </div>
                                        </div>

                                        {{-- Especialista (Somente exibido se houver profissional com cadastro) --}}
                                        <div class="cb-summary-cell" x-show="professionalName">
                                            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Especialista</span>
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <strong class="text-sm font-bold text-ink" x-text="professionalName"></strong>
                                                <span x-show="professionalRole" class="text-xs text-ink-muted" x-text="'• ' + professionalRole"></span>
                                            </div>
                                        </div>

                                        {{-- Modalidade / Convênio --}}
                                        <div class="cb-summary-cell">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Modalidade</span>
                                                <button type="button" @click="goToStep(1)"
                                                        class="text-[11px] font-semibold hover:underline cursor-pointer"
                                                        style="color: var(--brand-primary);">
                                                    Alterar
                                                </button>
                                            </div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <strong class="text-sm font-bold text-ink"
                                                        x-text="modality === 'convenio' ? (convenioName || 'Convênio') : 'Particular'"></strong>
                                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full border border-line"
                                                      style="background-color: color-mix(in srgb, var(--brand-primary) 10%, var(--theme-surface)); color: var(--brand-primary); border-color: color-mix(in srgb, var(--brand-primary) 25%, var(--theme-line));"
                                                      x-text="modality === 'convenio' ? 'Plano de Saúde' : 'Atendimento Direto'"></span>
                                            </div>
                                        </div>

                                        {{-- Data e Horário --}}
                                        <div class="cb-summary-cell">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Data & Horário</span>
                                                <button type="button" @click="goToStep(3)"
                                                        class="text-[11px] font-semibold hover:underline cursor-pointer"
                                                        style="color: var(--brand-primary);">
                                                    Alterar horário
                                                </button>
                                            </div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <strong class="text-sm font-bold text-ink" x-text="formatDate(date)"></strong>
                                                <span class="text-xs text-slate-400">às</span>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-bold text-white"
                                                      style="background-color: var(--brand-primary);"
                                                      x-text="time"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Campos do Formulário --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="sm:col-span-2">
                                        <label for="patient_name" class="block text-xs font-bold uppercase tracking-wider text-ink mb-1">Nome Completo *</label>
                                        <input type="text" name="patient_name" id="patient_name" required value="{{ old('patient_name') }}"
                                               placeholder="Ex: Carlos Eduardo de Oliveira"
                                               class="w-full bg-page border border-line rounded-2xl px-4 py-3 text-sm text-ink focus:bg-surface focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all">
                                    </div>

                                    <div>
                                        <label for="patient_phone" class="block text-xs font-bold uppercase tracking-wider text-ink mb-1">Celular / WhatsApp *</label>
                                        <input type="tel" name="patient_phone" id="patient_phone" required value="{{ old('patient_phone') }}"
                                               placeholder="(11) 98765-4321" @input="formatPhone($event)"
                                               class="w-full bg-page border border-line rounded-2xl px-4 py-3 text-sm text-ink focus:bg-surface focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all">
                                    </div>

                                    <div>
                                        <label for="patient_email" class="block text-xs font-bold uppercase tracking-wider text-ink mb-1">E-mail *</label>
                                        <input type="email" name="patient_email" id="patient_email" required value="{{ old('patient_email') }}"
                                               placeholder="seu.email@exemplo.com"
                                               class="w-full bg-page border border-line rounded-2xl px-4 py-3 text-sm text-ink focus:bg-surface focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all">
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-ink mb-1">Observações ou Sintomas (Opcional)</label>
                                        <textarea name="notes" id="notes" rows="2"
                                                  placeholder="Descreva sintomas, necessidade de acessibilidade ou alguma observação importante..."
                                                  class="w-full bg-page border border-line rounded-2xl px-4 py-3 text-sm text-ink focus:bg-surface focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all">{{ old('notes') }}</textarea>
                                    </div>
                                </div>

                                {{-- Aviso de Sinal de Agendamento (Somente Particular) --}}
                                @if($settings->deposit_enabled ?? false)
                                    <div x-show="modality === 'particular'" x-cloak class="rounded-2xl border border-amber-200 bg-amber-50/70 p-4 text-xs text-amber-950 space-y-1.5">
                                        <div class="flex items-center gap-2 font-bold text-amber-900">
                                            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span>Informações sobre o Sinal de Garantia de Vaga</span>
                                        </div>
                                        <p class="leading-relaxed">
                                            {{ $settings->deposit_rules_text ?: 'Para atendimentos particulares, será solicitado o pagamento antecipado de uma taxa de sinal via PIX para garantia do horário. O valor será integralmente abatido no dia do atendimento.' }}
                                        </p>
                                        <p class="text-[11px] text-amber-900/80">
                                            <strong>Condições de Reembolso:</strong> {{ $settings->deposit_refund_rules_text ?: 'Cancelamentos com até 24h de antecedência têm 100% de reembolso.' }}
                                        </p>
                                    </div>
                                @endif

                                {{-- Consentimento LGPD --}}
                                <div class="pt-2 space-y-3">
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <input type="checkbox" name="consent" required value="1" {{ old('consent') ? 'checked' : '' }}
                                               class="mt-0.5 w-4 h-4 rounded border-line cursor-pointer"
                                               style="accent-color: var(--brand-primary);">
                                        <span class="text-xs text-ink-muted leading-normal">
                                            Concordo com o uso dos meus dados para contato e confirmação do agendamento pela equipe da clínica, conforme a LGPD e a <a href="{{ url('politica-de-privacidade') }}" target="_blank" rel="noopener noreferrer" class="underline font-semibold hover:opacity-80 transition-opacity" style="color: var(--brand-primary);" onclick="event.stopPropagation()">Política de Privacidade</a>.
                                        </span>
                                    </label>

                                    {{-- Consentimento TCLE Telemedicina (CFM nº 2.314/2022) --}}
                                    <div x-show="attendanceModality === 'online'" x-cloak
                                         class="rounded-2xl border border-sky-200 bg-sky-50/50 p-3.5">
                                        <label class="flex items-start gap-3 cursor-pointer">
                                            <input type="checkbox" name="telemedicine_consent" value="1"
                                                   :required="attendanceModality === 'online'"
                                                   {{ old('telemedicine_consent') ? 'checked' : '' }}
                                                   class="mt-0.5 w-4 h-4 rounded border-line cursor-pointer"
                                                   style="accent-color: var(--brand-primary);">
                                            <span class="text-xs text-ink leading-normal">
                                                <strong class="font-bold text-ink">Termo de Consentimento Livre e Esclarecido (Telemedicina — Resolução CFM nº 2.314/2022):</strong>
                                                {{ $settings->telemedicine_terms_text ?: 'Declaro estar ciente das características e limitações do atendimento médico à distância por videoconferência (incluindo a eventual necessidade de avaliação presencial caso o médico julgue necessário), autorizando a teleconsulta.' }}
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                {{-- Turnstile --}}
                                @if($settings->turnstile_enabled && $settings->turnstile_site_key)
                                    <div class="pt-2 flex justify-center">
                                        <div class="cf-turnstile" data-sitekey="{{ $settings->turnstile_site_key }}" data-theme="light"></div>
                                    </div>
                                @endif

                            {{-- Botões Finais de Submissão --}}
                            <div class="pt-6 border-t border-line flex items-center justify-between">
                                <button type="button" @click="goToStep(3)"
                                        class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl font-bold text-sm text-ink-muted hover:text-ink hover:bg-surface-muted transition-colors cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                                    <span>Voltar</span>
                                </button>

                                <button type="submit" id="submit-booking-btn"
                                        class="inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-2xl font-bold text-sm text-white shadow-lg hover:shadow-xl transition-all cursor-pointer hover:opacity-95"
                                        style="background-color: var(--brand-primary); box-shadow: 0 10px 25px -5px color-mix(in srgb, var(--brand-primary) 40%, transparent);">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>Enviar Pré-Agendamento</span>
                                </button>
                            </div>
                </div>
            </form>
        </div>
    </main>

    {{-- Rodapé Minimalista Focado --}}
    <footer class="bg-surface border-t border-line/80 py-6 text-center text-xs text-slate-400">
        <div class="max-w-5xl mx-auto px-4 space-y-3">
            @php
                $legalPages = (isset($footerLegalPages) && $footerLegalPages->isNotEmpty())
                    ? $footerLegalPages
                    : \App\Models\LegalPage::where('status', \App\Enums\PublishStatus::Published)->orderBy('order')->orderBy('title')->get(['id', 'title', 'slug']);
            @endphp
            @if($legalPages->isNotEmpty())
                <div class="flex flex-wrap items-center justify-center gap-y-2 py-1 text-xs text-ink-muted">
                    @foreach($legalPages as $legalPage)
                        <a href="{{ url($legalPage->slug) }}" target="_blank" rel="noopener noreferrer" class="hover:text-ink hover:underline transition-colors py-0.5 px-1.5 font-medium">
                            {{ $legalPage->title }}
                        </a>
                        @if(! $loop->last)
                            <span class="text-slate-300 select-none px-2" aria-hidden="true">•</span>
                        @endif
                    @endforeach
                </div>
            @endif

            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2 border-t border-line">
                <span>© {{ date('Y') }} {{ $settings->clinic_name }}. Todos os direitos reservados.</span>
                <div class="flex items-center gap-4 text-[11px] text-ink-muted">
                    <span>Conexão Segura 256-bit SSL</span>
                    <span>•</span>
                    <span>Conformidade LGPD</span>
                    <span>•</span>
                    <span>Resoluções CFM</span>
                </div>
            </div>
        </div>
    </footer>

    {{-- Lógica Reativa do Wizard --}}
    <script>
        function appointmentWizard() {
            return {
                step: 1,
                telemedicineEnabled: {{ $telemedicineEnabled ? 'true' : 'false' }},
                attendanceModality: @js(request()->query('modalidade') === 'online' && $telemedicineEnabled ? 'online' : 'in_person'),
                hasUnits: {{ $hasUnits ? 'true' : 'false' }},
                units: @js($unitsData ?? []),
                unitId: @js($initialUnit?->id ?? ''),
                unitName: @js($initialUnit?->name ?? ''),
                unitAddress: @js($initialUnit?->address_full ?? ''),
                hasConvenios: {{ $hasConvenios ? 'true' : 'false' }},
                modality: '',
                convenioId: '',
                convenioName: '',
                convenios: [],
                isLoadingConvenios: false,
                category: 'consultation',
                bookableId: '',
                bookableTitle: '',
                bookablePrice: '',
                searchAtendimento: '',
                isAtendimentoOpen: false,
                atendimentos: [],
                isLoadingAtendimentos: false,
                professionalId: '',
                professionalName: '',
                professionalRole: '',
                professionals: [],
                isLoadingProfessionals: false,
                date: '',
                minDate: '{{ date("Y-m-d") }}',
                maxDate: '',
                time: '',
                slots: [],
                isLoadingSlots: false,

                hasNamedProfessionals() {
                    return this.professionals.some(p => Boolean((p.has_team_member || p.team_member_id) && p.name && !p.hide_professional_online));
                },

                get filteredAtendimentos() {
                    if (!this.searchAtendimento || this.searchAtendimento.trim() === '') {
                        return this.atendimentos;
                    }
                    const q = this.searchAtendimento.toLowerCase().trim();
                    return this.atendimentos.filter(item => {
                        const title = (item.title || '').toLowerCase();
                        const specialty = (this.categoria !== 'consultation' && item.specialty ? item.specialty : '').toLowerCase();
                        return title.includes(q) || specialty.includes(q);
                    });
                },

                init() {
                    this.loadConvenios();
                    if (this.attendanceModality === 'online') {
                        this.category = 'consultation';
                    }
                    if (this.modality) {
                        this.loadAtendimentos();
                    }
                },

                selectAttendanceModality(mod) {
                    if (this.attendanceModality === mod) return;
                    this.attendanceModality = mod;
                    if (mod === 'online') {
                        this.category = 'consultation';
                    }
                    this.convenioId = '';
                    this.convenioName = '';
                    this.clearAtendimento();
                    this.loadConvenios();
                    this.loadAtendimentos();
                },

                selectUnit(unit) {
                    if (this.unitId == unit.id) return;
                    this.unitId = unit.id;
                    this.unitName = unit.name;
                    this.unitAddress = unit.address_full || '';
                    this.convenioId = '';
                    this.convenioName = '';
                    this.clearAtendimento();
                    this.loadConvenios();
                    this.loadAtendimentos();
                },

                selectModality(mod) {
                    if (this.modality === mod) return;
                    this.modality = mod;
                    this.convenioId = '';
                    this.convenioName = '';
                    this.clearAtendimento();
                    if (mod === 'convenio' && this.convenios.length === 0) {
                        this.loadConvenios();
                    }
                    this.loadAtendimentos();
                },

                selectConvenio(conv) {
                    if (this.convenioId == conv.id) return;
                    this.convenioId = conv.id;
                    this.convenioName = conv.name;
                    this.clearAtendimento();
                    this.loadAtendimentos();
                },

                async loadConvenios() {
                    this.isLoadingConvenios = true;
                    try {
                        let url = `/agendamento/convenios?attendance_modality=${this.attendanceModality}`;
                        if (this.attendanceModality !== 'online' && this.hasUnits && this.unitId) {
                            url += `&unit_id=${this.unitId}`;
                        }
                        const res = await fetch(url);
                        const data = await res.json();
                        this.convenios = data.convenios || [];
                    } catch (e) {
                        this.convenios = [];
                    } finally {
                        this.isLoadingConvenios = false;
                    }
                },

                selectCategory(cat) {
                    if (this.attendanceModality === 'online' && cat !== 'consultation') return;
                    if (this.category === cat) return;
                    this.category = cat;
                    this.clearAtendimento();
                    this.loadAtendimentos();
                },

                selectAtendimento(item) {
                    this.bookableId = item.id;
                    this.bookableTitle = item.title;
                    this.bookablePrice = item.price || '';
                    this.searchAtendimento = item.title + (item.price ? ' — ' + item.price : '');
                    this.isAtendimentoOpen = false;
                    this.professionalId = '';
                    this.professionalName = '';
                    this.professionalRole = '';
                    this.professionals = [];
                    this.date = '';
                    this.time = '';
                    this.slots = [];
                    this.loadProfessionals();
                },

                clearAtendimento() {
                    this.bookableId = '';
                    this.bookableTitle = '';
                    this.bookablePrice = '';
                    this.searchAtendimento = '';
                    this.isAtendimentoOpen = false;
                    this.professionalId = '';
                    this.professionalName = '';
                    this.professionalRole = '';
                    this.professionals = [];
                    this.date = '';
                    this.time = '';
                    this.slots = [];
                },

                async loadAtendimentos() {
                    if (!this.category || !this.modality) return;
                    this.isLoadingAtendimentos = true;
                    try {
                        let url = `/agendamento/atendimentos?categoria=${this.category}&modalidade=${this.modality}&attendance_modality=${this.attendanceModality}`;
                        if (this.modality === 'convenio' && this.convenioId) {
                            url += `&convenio_id=${this.convenioId}`;
                        }
                        if (this.attendanceModality !== 'online' && this.hasUnits && this.unitId) {
                            url += `&unit_id=${this.unitId}`;
                        }
                        const res = await fetch(url);
                        const data = await res.json();
                        this.atendimentos = data.items || [];
                        if (this.bookableId) {
                            const current = this.atendimentos.find(a => a.id == this.bookableId);
                            if (current) {
                                this.bookablePrice = current.price || '';
                                this.searchAtendimento = current.title + (current.price ? ' — ' + current.price : '');
                            } else {
                                this.clearAtendimento();
                            }
                        }
                    } catch (e) {
                        this.atendimentos = [];
                    } finally {
                        this.isLoadingAtendimentos = false;
                    }
                },

                onAtendimentoChange(event) {
                    const id = event.target.value;
                    const selected = this.atendimentos.find(a => a.id == id);
                    if (selected) {
                        this.selectAtendimento(selected);
                    } else {
                        this.clearAtendimento();
                    }
                },

                async loadProfessionals() {
                    if (!this.category || !this.bookableId) return;
                    this.isLoadingProfessionals = true;
                    try {
                        let url = `/agendamento/profissionais?categoria=${this.category}&bookable_id=${this.bookableId}&modalidade=${this.modality}&attendance_modality=${this.attendanceModality}`;
                        if (this.modality === 'convenio' && this.convenioId) {
                            url += `&convenio_id=${this.convenioId}`;
                        }
                        if (this.attendanceModality !== 'online' && this.hasUnits && this.unitId) {
                            url += `&unit_id=${this.unitId}`;
                        }
                        const res = await fetch(url);
                        const data = await res.json();
                        this.professionals = data.professionals || [];

                        // Se houver apenas 1 profissional com cadastro, ou se não houver nenhum com cadastro específico (agenda geral), seleciona automaticamente
                        const named = this.professionals.filter(p => Boolean((p.has_team_member || p.team_member_id) && p.name && !p.hide_professional_online));
                        if (named.length === 1) {
                            this.selectProfessional(named[0]);
                        } else if (named.length === 0 && this.professionals.length > 0) {
                            this.selectProfessional(this.professionals[0]);
                        }
                    } catch (e) {
                        this.professionals = [];
                    } finally {
                        this.isLoadingProfessionals = false;
                    }
                },

                selectProfessional(prof) {
                    this.professionalId = prof.id;
                    this.professionalName = prof.name || '';
                    this.professionalRole = prof.role_title || '';
                    this.minDate = prof.min_date || '{{ date("Y-m-d") }}';
                    this.maxDate = prof.max_date || '';
                    if (!this.date || this.date < this.minDate) {
                        this.date = this.minDate;
                    }
                    this.time = '';
                    this.slots = [];
                },

                async loadSlots() {
                    if (!this.professionalId || !this.date) {
                        this.slots = [];
                        return;
                    }
                    this.isLoadingSlots = true;
                    this.time = '';
                    try {
                        let url = `/agendamento/horarios-disponiveis?professional_id=${this.professionalId}&date=${this.date}&categoria=${this.category}&bookable_id=${this.bookableId}&modalidade=${this.modality}&attendance_modality=${this.attendanceModality}`;
                        if (this.modality === 'convenio' && this.convenioId) {
                            url += `&convenio_id=${this.convenioId}`;
                        }
                        if (this.attendanceModality !== 'online' && this.hasUnits && this.unitId) {
                            url += `&unit_id=${this.unitId}`;
                        }
                        const res = await fetch(url);
                        const data = await res.json();
                        this.slots = data.slots || [];
                    } catch (e) {
                        this.slots = [];
                    } finally {
                        this.isLoadingSlots = false;
                    }
                },

                selectSlot(slotTime) {
                    this.time = slotTime;
                },

                formatDate(dateStr) {
                    if (!dateStr) return '';
                    const parts = dateStr.split('-');
                    if (parts.length === 3) {
                        return `${parts[2]}/${parts[1]}/${parts[0]}`;
                    }
                    return dateStr;
                },

                getCategoryLabel() {
                    const map = {
                        'consultation': 'Consulta',
                        'exam': 'Exame',
                        'combo': 'Combo',
                        'therapy': 'Terapia',
                        'dentistry': 'Odontologia'
                    };
                    return map[this.category] || 'Atendimento';
                },

                formatPhone(e) {
                    let v = e.target.value.replace(/\D/g, '').substring(0, 11);
                    if (v.length > 10) {
                        v = v.replace(/^(\d{2})(\d{5})(\d{4})$/, '($1) $2-$3');
                    } else if (v.length > 6) {
                        v = v.replace(/^(\d{2})(\d{4})(\d{0,4})$/, '($1) $2-$3');
                    } else if (v.length > 2) {
                        v = v.replace(/^(\d{2})(\d{0,5})$/, '($1) $2');
                    }
                    e.target.value = v;
                },

                canGoToStep2() {
                    if (this.attendanceModality !== 'online' && this.hasUnits && !this.unitId) {
                        return false;
                    }
                    if (this.modality === 'convenio') {
                        return Boolean(this.convenioId);
                    }
                    return Boolean(this.modality === 'particular');
                },

                canGoToStep3() {
                    return Boolean(this.canGoToStep2() && this.category && this.bookableId && this.professionalId);
                },

                canGoToStep4() {
                    return Boolean(this.canGoToStep3() && this.date && this.time);
                },

                goToStep(s) {
                    if (s === 2 && !this.canGoToStep2()) return;
                    if (s === 3 && !this.canGoToStep3()) return;
                    if (s === 4 && !this.canGoToStep4()) return;
                    this.step = s;
                    if (s === 2 && this.attendanceModality === 'online') {
                        this.category = 'consultation';
                    }
                    if (s === 2 && this.atendimentos.length === 0 && !this.isLoadingAtendimentos) {
                        this.loadAtendimentos();
                    }
                    if (s === 3 && this.date && this.slots.length === 0) {
                        this.loadSlots();
                    }
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            };
        }
    </script>
</body>
</html>
