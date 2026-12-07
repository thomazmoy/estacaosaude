@extends('layouts.site')

@section('meta_title', $model->meta_title ?: ($model->name . ' - ' . $model->role_title . ' | ' . $settings->clinic_name))
@section('meta_description', $model->meta_description ?: ($model->name . ' atua como ' . $model->role_title . ' na ' . $settings->clinic_name . '. ' . \Illuminate\Support\Str::limit(strip_tags($model->bio ?? 'Conheça o currículo e agende seu horário com nossos especialistas.'), 140)))
@section('meta_robots', $model->noindex ? 'noindex, nofollow' : 'index, follow')
@if($model->og_image)
    @section('og_image', asset('storage/' . ltrim($model->og_image, '/')))
@elseif($model->photo_path)
    @section('og_image', asset('storage/' . ltrim($model->photo_path, '/')))
@endif

@section('content')
    {{-- Header / Breadcrumb & Hero do Profissional --}}
    <section class="relative bg-gradient-to-b from-sky-50 via-surface to-page/60 py-10 sm:py-14 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs text-ink-muted mb-6" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-brand transition-colors">Início</a>
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('equipe') }}" class="hover:text-brand transition-colors">Equipe Médica</a>
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-brand-strong font-semibold truncate max-w-[200px] sm:max-w-none">{{ $model->name }}</span>
            </nav>

            {{-- Card Hero do Médico --}}
            <div class="bg-surface border border-line/80 rounded-3xl p-6 sm:p-8 lg:p-10 shadow-sm">
                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 sm:gap-8">
                    {{-- Foto do Médico --}}
                    <div class="relative flex-shrink-0">
                        @if($model->photo_path)
                            <div class="w-32 h-32 sm:w-40 sm:h-40 rounded-3xl overflow-hidden ring-4 ring-sky-50 shadow-md">
                                <img src="{{ asset('storage/' . ltrim($model->photo_path, '/')) }}"
                                     alt="{{ $model->name }}"
                                     class="w-full h-full object-cover"
                                     loading="eager">
                            </div>
                        @else
                            <div class="w-32 h-32 sm:w-40 sm:h-40 rounded-3xl bg-gradient-to-br from-sky-500 to-sky-700 text-white font-bold text-5xl flex items-center justify-center ring-4 ring-sky-50 shadow-md">
                                {{ strtoupper(substr($model->name, 0, 1)) }}
                            </div>
                        @endif

                        <span class="absolute -bottom-2 -right-2 bg-emerald-500 border-2 border-white text-white p-1.5 rounded-full shadow-xs" title="Profissional Ativo">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </span>
                    </div>

                    {{-- Dados e Títulos --}}
                    <div class="flex-1 text-center sm:text-left">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-sky-100 text-brand-strong mb-2">
                            <svg class="w-3.5 h-3.5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Equipe Médica
                        </div>

                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-ink tracking-tight">
                            {{ $model->name }}
                        </h1>

                        <p class="text-base sm:text-lg font-semibold text-brand mt-1">
                            {{ $model->role_title }}
                        </p>

                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 sm:gap-3 mt-3">
                            @if($model->registration_number)
                                <span class="inline-flex items-center gap-1.5 bg-surface-muted border border-line text-ink text-xs font-mono font-medium px-3 py-1 rounded-lg">
                                    <svg class="w-3.5 h-3.5 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    {{ $model->registration_number }}
                                </span>
                            @endif

                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium px-3 py-1 rounded-lg">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                Atendimento Presencial
                            </span>
                        </div>

                        {{-- Botões rápidos mobile --}}
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-3 mt-6 sm:hidden">
                            @if($settings->online_booking_enabled ?? true)
                                <a href="{{ route('agendamento') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-xs px-5 py-3 rounded-xl shadow-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>Agendar Consulta</span>
                                </a>
                                @if($settings->whatsapp)
                                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings->whatsapp) }}?text={{ rawurlencode('Olá! Gostaria de informações para agendar consulta com ' . $model->name . ' (' . $model->role_title . ').') }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs px-5 py-3 rounded-xl shadow-xs">
                                        <x-site.whatsapp-icon class="w-4 h-4 text-white" />
                                        <span>WhatsApp</span>
                                    </a>
                                @endif
                            @elseif($settings->whatsapp)
                                <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings->whatsapp) }}?text={{ rawurlencode('Olá! Gostaria de informações para agendar consulta com ' . $model->name . ' (' . $model->role_title . ').') }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs px-5 py-3 rounded-xl shadow-xs">
                                    <x-site.whatsapp-icon class="w-4 h-4 text-white" />
                                    <span>Agendar no WhatsApp</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Conteúdo Principal em 2 Colunas --}}
    <section class="py-12 sm:py-16 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                {{-- Coluna da Esquerda: Biografia e Conduta Médica (7 ou 8 cols) --}}
                <div class="lg:col-span-8 space-y-8">
                    {{-- Card: Biografia & Trajetória --}}
                    <div class="bg-page/60 border border-line/80 rounded-3xl p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-line/60">
                            <div class="w-10 h-10 rounded-xl bg-sky-100 text-brand-strong flex items-center justify-center font-bold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-ink">Sobre o Profissional</h2>
                                <p class="text-xs text-ink-muted">Qualificações acadêmicas e experiência clínica</p>
                            </div>
                        </div>

                        <div class="rich-text-content prose prose-slate max-w-none text-ink text-sm sm:text-base leading-relaxed">
                            @if(filled($model->bio))
                                {!! nl2br(e($model->bio)) !!}
                            @else
                                <p>
                                    {{ $model->name }} é especialista titulado em {{ $model->role_title }}, atuando ativamente na Equipe Médica da {{ $settings->clinic_name }}. Desenvolve assistência personalizada, com foco em diagnóstico precoce, acolhimento integral e condutas médicas embasadas nas mais recentes evidências científicas.
                                </p>
                            @endif
                        </div>
                    </div>

                    {{-- Card: Diferenciais do Atendimento --}}
                    <div class="bg-page/60 border border-line/80 rounded-3xl p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-line/60">
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-ink">Diferenciais e Abordagem Médica</h2>
                                <p class="text-xs text-ink-muted">O que você pode esperar durante a sua consulta</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-surface border border-line/70 rounded-2xl p-4.5">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-sky-50 text-brand flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-bold text-ink mb-1">Escuta Ativa & Humanizada</h3>
                                        <p class="text-xs text-ink-muted leading-relaxed">Tempo dedicado para entender seu histórico, rotina e sintomas de maneira aprofundada.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-surface border border-line/70 rounded-2xl p-4.5">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-sky-50 text-brand flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-bold text-ink mb-1">Diagnóstico Integrado</h3>
                                        <p class="text-xs text-ink-muted leading-relaxed">Possibilidade de solicitar e realizar exames laboratoriais e complementares na própria clínica.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-surface border border-line/70 rounded-2xl p-4.5">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-sky-50 text-brand flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-bold text-ink mb-1">Agilidade e Sem Filas</h3>
                                        <p class="text-xs text-ink-muted leading-relaxed">Atendimento com horários previamente agendados, proporcionando conforto e pontualidade.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-surface border border-line/70 rounded-2xl p-4.5">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-sky-50 text-brand flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-bold text-ink mb-1">Condições Acessíveis</h3>
                                        <p class="text-xs text-ink-muted leading-relaxed">Descontos diferenciados para associados do Cartão de Benefícios e opções facilitadas de pagamento.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Coluna da Direita: Card Sticky de Alta Conversão (4 cols) --}}
                <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
                    {{-- Card Principal de Agendamento --}}
                    <div class="bg-gradient-to-b from-sky-900 to-slate-900 text-white rounded-3xl p-6 sm:p-7 shadow-xl border border-sky-800/40 relative overflow-hidden">
                        {{-- Detalhes decorativos de fundo --}}
                        <div class="absolute -top-12 -right-12 w-36 h-36 bg-sky-500/20 rounded-full blur-2xl pointer-events-none"></div>

                        <div class="relative z-10">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-sky-500/30 text-sky-200 border border-sky-400/30 mb-3">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                Agendamento Aberto
                            </span>

                            <h3 class="text-xl font-extrabold text-white tracking-tight">
                                Agende com {{ $model->name }}
                            </h3>

                            <p class="text-xs text-slate-300 mt-2 leading-relaxed">
                                Escolha o melhor dia e horário para seu atendimento presencial. Confirmação rápida e sem burocracia.
                            </p>

                            {{-- Botão Principal de Agendamento --}}
                            <div class="mt-6 space-y-3">
                                @if($settings->online_booking_enabled ?? true)
                                    <a href="{{ route('agendamento') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 bg-sky-500 hover:bg-sky-400 text-white font-bold text-sm py-3.5 px-5 rounded-2xl shadow-lg hover:shadow-sky-500/30 transition-all duration-200 transform hover:-translate-y-0.5">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>Agendar Horário Online</span>
                                    </a>

                                    @if($settings->whatsapp)
                                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings->whatsapp) }}?text={{ rawurlencode('Olá! Gostaria de agendar uma consulta com ' . $model->name . ' (' . $model->role_title . ').') }}"
                                           target="_blank"
                                           rel="noopener"
                                           class="w-full inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-400 text-white font-bold text-sm py-3.5 px-5 rounded-2xl shadow-lg hover:shadow-emerald-500/30 transition-all duration-200 transform hover:-translate-y-0.5">
                                            <x-site.whatsapp-icon class="w-5 h-5 text-white" />
                                            <span>Agendar via WhatsApp</span>
                                        </a>
                                    @endif
                                @elseif($settings->whatsapp)
                                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings->whatsapp) }}?text={{ rawurlencode('Olá! Gostaria de agendar uma consulta com ' . $model->name . ' (' . $model->role_title . ').') }}"
                                       target="_blank"
                                       rel="noopener"
                                       class="w-full inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-400 text-white font-bold text-sm py-3.5 px-5 rounded-2xl shadow-lg hover:shadow-emerald-500/30 transition-all duration-200 transform hover:-translate-y-0.5">
                                        <x-site.whatsapp-icon class="w-5 h-5 text-white" />
                                        <span>Agendar Consulta via WhatsApp</span>
                                    </a>
                                @endif
                            </div>

                            {{-- Informações de Contato da Clínica --}}
                            <div class="pt-5 border-t border-slate-700/60 mt-6 space-y-2.5 text-xs text-slate-300">
                                @if($settings->phone)
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-sky-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                        <span>Telefone: {{ $settings->phone }}</span>
                                    </div>
                                @endif

                                @if($settings->formatted_address)
                                    <div class="flex items-start gap-2">
                                        <svg class="w-4 h-4 text-sky-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span>{{ $settings->formatted_address }}</span>
                                    </div>
                                @endif

                                @if($settings->opening_hours)
                                    <div class="flex items-start gap-2">
                                        <svg class="w-4 h-4 text-sky-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>{{ $settings->opening_hours }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Card Auxiliar de Apoio / Dúvidas --}}
                    <div class="bg-page border border-line/80 rounded-2xl p-5 text-center">
                        <p class="text-xs font-semibold text-ink">Dúvidas sobre o agendamento?</p>
                        <p class="text-[11px] text-ink-muted mt-1">Nossa equipe da recepção está pronta para orientar você sobre preparo e documentação necessária.</p>
                        <a href="{{ route('contato') }}" class="inline-flex items-center gap-1 text-xs font-bold text-brand hover:text-brand-strong mt-3 transition-colors">
                            <span>Falar com Atendimento</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
