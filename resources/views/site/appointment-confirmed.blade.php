<!DOCTYPE html>
<html lang="pt-BR" class="h-full bg-page">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Confirmação de Pré-Agendamento | {{ $settings->clinic_name }}</title>
    <meta name="description" content="Confirmação da sua solicitação de pré-agendamento na {{ $settings->clinic_name }}.">
    <meta name="robots" content="noindex, nofollow">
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

    {{-- Tema de Cores Personalizável (marca, fundo claro/escuro e destaque) --}}
    <x-site.theme-head :settings="$settings" />

    <style>

        body { font-family: var(--font-sans); }

        .only-print {
            display: none !important;
        }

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
            header, footer, .no-print {
                display: none !important;
            }
            .only-print {
                display: block !important;
            }
            main {
                padding: 0 !important;
            }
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
                            <span class="text-[10px] text-brand font-bold uppercase tracking-wider">Pré-Agendamento</span>
                        </div>
                    </div>
                @endif
            </a>

            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2 text-xs font-semibold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-full border border-emerald-200/60">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Ambiente Seguro
                </div>
            </div>
        </div>
    </header>

    {{-- Conteúdo Principal: Card de Confirmação de Pré-Agendamento --}}
    <main class="flex-1 py-10 sm:py-16 flex items-center">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 w-full">
            <div class="bg-surface rounded-3xl p-6 sm:p-10 border border-line/80 shadow-sm text-center print-card">
                
                {{-- Cabeçalho do Documento / Comprovante (Mostrado SOMENTE no Documento Salvo / Impresso) --}}
                <div class="only-print hidden print:block border-b border-line/80 pb-6 mb-6 text-center">
                    <div class="flex flex-col items-center justify-center">
                        @if($settings->logo_path)
                            <img src="{{ asset('storage/' . ltrim($settings->logo_path, '/')) }}" alt="{{ $settings->clinic_name }}" class="h-12 sm:h-14 w-auto object-contain mx-auto mb-2">
                        @else
                            <span class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-sky-600 to-teal-500 text-white flex items-center justify-center font-black text-xl shadow-sm mx-auto mb-2">
                                +
                            </span>
                        @endif
                        <span class="block text-xs text-ink-muted font-semibold tracking-wide">Comprovante de Solicitação de Pré-Agendamento</span>
                    </div>
                </div>

                {{-- Ícone de Sucesso --}}
                <div class="w-16 h-16 text-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg ring-6 no-print" style="background: var(--brand-primary); box-shadow: 0 10px 25px -5px color-mix(in srgb, var(--brand-primary) 35%, transparent); --tw-ring-color: color-mix(in srgb, var(--brand-primary) 15%, white);">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>

                {{-- Selo de Pré-Agendamento --}}
                @if($appointment?->status === \App\Enums\AppointmentStatus::AwaitingDeposit)
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 text-amber-700 dark:text-amber-300 text-xs font-bold border border-amber-500/20 mb-4">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse no-print"></span>
                        Aguardando Pagamento do Sinal
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight mb-3">
                        Garantia de Vaga — Pagamento de Sinal
                    </h1>

                    <p class="text-ink-muted text-sm leading-relaxed mb-6 max-w-lg mx-auto">
                        Para garantir o seu horário na agenda, é necessário efetuar o pagamento do sinal de agendamento dentro do prazo limite.
                    </p>

                    {{-- Card de Pagamento do Sinal via PIX --}}
                    <div class="bg-amber-50/70 border border-amber-200/80 rounded-2xl p-5 sm:p-6 mb-8 text-left space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-amber-200/60">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-amber-900 block">Valor do Sinal</span>
                                <span class="text-2xl font-black text-amber-900">
                                    {{ $appointment->deposit_amount_cents ? $appointment->deposit_amount_cents->toFormattedString() : 'R$ 0,00' }}
                                </span>
                            </div>
                            @if($appointment->deposit_expires_at)
                                <div class="text-left sm:text-right">
                                    <span class="text-xs font-bold uppercase tracking-wider text-amber-800 block">Pagar até</span>
                                    <span class="text-sm font-bold text-amber-950 font-mono bg-amber-100/80 px-2.5 py-1 rounded-md inline-block">
                                        {{ $appointment->deposit_expires_at->format('d/m/Y H:i') }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        @if($settings->deposit_pix_key)
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold uppercase tracking-wider text-amber-900 block">
                                    Chave PIX da Clínica ({{ strtoupper($settings->deposit_pix_key_type ?? 'PIX') }})
                                </label>
                                <div class="flex items-center gap-2">
                                    <input type="text" readonly value="{{ $settings->deposit_pix_key }}" id="pix-key-input"
                                           class="w-full text-xs sm:text-sm font-mono font-bold bg-white text-ink border border-amber-300 rounded-xl px-3.5 py-2.5 select-all focus:outline-none">
                                    <button type="button" onclick="navigator.clipboard.writeText('{{ $settings->deposit_pix_key }}'); this.innerText='Copiado!'; setTimeout(() => this.innerText='Copiar', 2000)"
                                            class="px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shrink-0 transition-colors cursor-pointer shadow-sm">
                                        Copiar
                                    </button>
                                </div>
                            </div>
                        @endif

                        @if($settings->deposit_payment_instructions)
                            <div class="text-xs text-amber-950/80 leading-relaxed bg-white/70 p-3.5 rounded-xl border border-amber-200/60">
                                <strong class="font-bold block mb-1 text-amber-900">Instruções:</strong>
                                {{ $settings->deposit_payment_instructions }}
                            </div>
                        @endif

                        <div class="text-[11px] text-amber-900/80 leading-normal pt-1">
                            <strong>Condições e Reembolso:</strong>
                            {{ $settings->deposit_refund_rules_text ?: 'O valor do sinal será abatido integralmente no comparecimento. Em caso de cancelamento com até 24h de antecedência, o valor é 100% reembolsado.' }}
                        </div>
                    </div>
                @else
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 text-amber-800 text-xs font-bold border border-amber-200/70 mb-4">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse no-print"></span>
                        Pré-Agendamento Solicitado
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight mb-3">
                        Pré-Agendamento Recebido com Sucesso
                    </h1>

                    <p class="text-ink-muted text-sm leading-relaxed mb-8 max-w-lg mx-auto">
                        Recebemos os dados do seu pré-agendamento. Nossa equipe de agendamento online entrará em contato para confirmar o atendimento.
                    </p>
                @endif

                {{-- Card com Detalhes da Solicitação --}}
                <div class="bg-page/80 rounded-2xl p-5 sm:p-6 border border-line/70 text-left mb-8 space-y-3.5 text-sm">
                    @if($appointment?->verification_code)
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 sm:p-4 rounded-xl border border-line bg-surface shadow-2xs">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider block text-ink">Código de Registro</span>
                                <span class="text-[11px] text-ink-muted font-normal">Informe este código para confirmação junto ao atendimento</span>
                            </div>
                            <span class="font-mono font-black text-sm sm:text-base px-3.5 py-1.5 rounded-lg border border-line bg-page text-brand tracking-wider text-center select-all">
                                {{ $appointment->verification_code }}
                            </span>
                        </div>
                    @endif

                    <div class="flex items-center justify-between border-b border-line/60 pb-3">
                        <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Data Solicitada</span>
                        <strong class="text-ink font-semibold">{{ $appointment?->starts_at?->format('d/m/Y') ?? 'A definir' }}</strong>
                    </div>

                    <div class="flex items-center justify-between border-b border-line/60 pb-3">
                        <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Horário Pretendido</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-xl font-black text-sm border border-line print-badge-brand"
                              style="background: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); color: var(--brand-primary); border-color: color-mix(in srgb, var(--brand-primary) 25%, var(--theme-line));">
                            {{ $appointment?->starts_at?->format('H:i') ?? 'A definir' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between border-b border-line/60 pb-3">
                        <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Modalidade</span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold border border-line print-badge-brand"
                              style="background: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); color: var(--brand-primary); border-color: color-mix(in srgb, var(--brand-primary) 25%, var(--theme-line));">
                            @if($appointment?->convenio_id || $appointment?->convenio_name)
                                Convênio: {{ $appointment->convenio_name ?? $appointment->convenio?->name }}
                            @else
                                Particular
                            @endif
                        </span>
                    </div>

                    @if($appointment?->patient_name)
                        <div class="flex items-center justify-between border-b border-line/60 pb-3">
                            <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Paciente</span>
                            <strong class="text-ink font-medium">{{ $appointment->patient_name }}</strong>
                        </div>
                    @endif

                    @if($appointment?->professional?->teamMember?->name && ! $appointment?->professional?->hide_professional_online)
                        <div class="flex items-center justify-between border-b border-line/60 pb-3">
                            <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Profissional / Médico</span>
                            <span class="text-ink font-semibold">{{ $appointment->professional->teamMember->name }}</span>
                        </div>
                    @endif

                    @if($appointment?->bookable_title || $appointment?->professional?->bookable_title)
                        <div class="flex items-center justify-between border-b border-line/60 pb-3">
                            <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Atendimento</span>
                            <span class="text-ink font-medium">{{ $appointment->bookable_title ?? $appointment->professional->bookable_title }}</span>
                        </div>
                    @endif

                    @if($appointment?->isOnline())
                        <div class="flex items-center justify-between border-b border-line/60 pb-3">
                            <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Canal</span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold border border-line print-badge-brand"
                                  style="background: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); color: var(--brand-primary); border-color: color-mix(in srgb, var(--brand-primary) 25%, var(--theme-line));">
                                <svg class="w-3.5 h-3.5 text-brand shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                </svg>
                                <span>Consulta Online (Telemedicina)</span>
                            </span>
                        </div>

                        <div class="flex items-start justify-between pt-1">
                            <span class="text-ink-muted text-xs font-medium uppercase tracking-wider shrink-0 mr-4">Orientações</span>
                            <span class="text-ink text-right text-xs leading-relaxed font-normal">
                                {{ $appointment->meeting_instructions ?: ($settings->telemedicine_instructions ?: 'O link da videochamada será enviado pela nossa equipe após a confirmação do agendamento. Esteja em ambiente silencioso e com documento com foto em mãos.') }}
                            </span>
                        </div>
                    @else
                        @if(($hasUnits ?? false) && ($appointment?->clinic_unit_id || $appointment?->clinic_unit_name))
                            <div class="flex items-center justify-between border-b border-line/60 pb-3">
                                <span class="text-ink-muted text-xs font-medium uppercase tracking-wider">Unidade</span>
                                <span class="text-ink font-semibold">{{ $appointment->clinic_unit_name ?? $appointment->clinicUnit?->name }}</span>
                            </div>
                        @endif

                        <div class="flex items-start justify-between pt-1">
                            <span class="text-ink-muted text-xs font-medium uppercase tracking-wider shrink-0 mr-4">Local de Atendimento</span>
                            <span class="text-ink text-right text-xs leading-relaxed font-normal">
                                {{ (($hasUnits ?? false) && $appointment?->clinicUnit?->address_full) ? $appointment->clinicUnit->address_full : $settings->formatted_address }}
                            </span>
                        </div>
                    @endif
                </div>

                @php
                    $unit = $appointment?->clinicUnit;
                    $targetWhatsApp = (($hasUnits ?? false) && ! empty($unit?->whatsapp))
                        ? $unit->whatsapp
                        : $settings->whatsapp;
                    $cleanTargetWhatsApp = preg_replace('/\D/', '', (string) $targetWhatsApp);
                    if (str_starts_with($cleanTargetWhatsApp, '55') && strlen($cleanTargetWhatsApp) > 11) {
                        $cleanTargetWhatsApp = substr($cleanTargetWhatsApp, 2);
                    }

                    $formattedDate = $appointment?->starts_at?->format('d/m/Y') ?? 'A definir';
                    $formattedTime = $appointment?->starts_at?->format('H:i') ?? 'A definir';
                    $patientName = $appointment?->patient_name;
                    $patientPhone = $appointment?->patient_phone;
                    $serviceTitle = $appointment?->bookable_title ?? $appointment?->professional?->bookable_title ?? 'Atendimento';
                    $doctorName = ($appointment?->professional?->teamMember?->name && ! $appointment?->professional?->hide_professional_online)
                        ? $appointment->professional->teamMember->name
                        : null;
                    $modalityText = ($appointment?->convenio_id || $appointment?->convenio_name)
                        ? 'Convênio: ' . ($appointment->convenio_name ?? $appointment->convenio?->name)
                        : 'Particular';
                    $unitName = (($hasUnits ?? false) && ($appointment?->clinic_unit_name || $unit?->name))
                        ? ($appointment->clinic_unit_name ?? $unit?->name)
                        : null;

                    $lines = [
                        "Olá! Realizei uma solicitação de pré-agendamento pelo site da {$settings->clinic_name} e gostaria de confirmar:",
                        "",
                        "📋 *Dados do Pré-Agendamento:*",
                    ];

                    if ($appointment?->verification_code) {
                        $lines[] = "• *Código de Registro:* {$appointment->verification_code}";
                    }
                    if ($patientName) {
                        $lines[] = "• *Paciente:* {$patientName}";
                    }
                    if ($patientPhone) {
                        $lines[] = "• *Telefone:* {$patientPhone}";
                    }
                    $lines[] = "• *Atendimento:* {$serviceTitle}";
                    if ($appointment?->isOnline()) {
                        $lines[] = "• *Canal:* Consulta Online (Telemedicina)";
                    }
                    if ($doctorName) {
                        $lines[] = "• *Profissional:* {$doctorName}";
                    }
                    $lines[] = "• *Modalidade:* {$modalityText}";
                    $lines[] = "• *Data:* {$formattedDate}";
                    $lines[] = "• *Horário:* {$formattedTime}";
                    if ($unitName) {
                        $lines[] = "• *Unidade:* {$unitName}";
                    }
                    $lines[] = "";
                    $lines[] = "Poderiam verificar a confirmação, por favor?";

                    $whatsAppMessage = implode("\n", $lines);
                    $whatsAppUrl = ! empty($cleanTargetWhatsApp)
                        ? "https://wa.me/55{$cleanTargetWhatsApp}?text=" . rawurlencode($whatsAppMessage)
                        : null;
                @endphp

                {{-- Botões de Ação: WhatsApp da Unidade, Salvar Comprovante e Retorno --}}
                <div class="space-y-3 no-print">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        {{-- Botão 1: Enviar para o WhatsApp da Unidade / Clínica --}}
                        @if($whatsAppUrl)
                            <a href="{{ $whatsAppUrl }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-3.5 rounded-2xl shadow-lg shadow-emerald-600/20 hover:shadow-xl hover:shadow-emerald-600/30 hover:-translate-y-0.5 transition-all duration-200 text-sm group"
                               title="{{ $unitName ? 'Enviar para o WhatsApp da unidade ' . $unitName : 'Enviar para o WhatsApp da clínica' }}">
                                <x-site.whatsapp-icon class="w-5 h-5 text-white" />
                                <span class="truncate">Enviar pelo WhatsApp</span>
                            </a>
                        @endif

                        {{-- Botão 2: Salvar Dados em PDF --}}
                        <button type="button" onclick="window.print()"
                                class="inline-flex items-center justify-center gap-2.5 bg-surface hover:bg-page text-ink font-bold px-5 py-3.5 rounded-2xl border-2 border-line hover:border-line shadow-sm transition-all duration-200 text-sm cursor-pointer hover:-translate-y-0.5">
                            <svg class="w-5 h-5 text-ink-muted shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            <span>Salvar Dados em PDF</span>
                        </button>
                    </div>

                    {{-- Botão 3: Voltar para a Página Inicial --}}
                    <div class="pt-2">
                        <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 text-ink-muted hover:text-ink font-medium px-4 py-2 text-xs transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span>Voltar para a Página Inicial</span>
                        </a>
                    </div>
                </div>

            </div>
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

</body>
</html>
