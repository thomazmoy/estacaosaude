@extends('layouts.site')

@section('landing_mode', true)

@section('meta_title', $settings->benefit_card_title . ' | ' . $settings->clinic_name)
@section('meta_description', 'Conheça o ' . $settings->benefit_card_title . ' da ' . $settings->clinic_name . '. Descontos de até 50% em consultas e exames médicos sem carência e sem fidelidade.')

@section('content')
    @php
        $cleanWhats = preg_replace('/[^0-9]/', '', $settings->whatsapp ?? '');
        $wppGeneralText = "Olá! Gostaria de conhecer e contratar o {$settings->benefit_card_title} da {$settings->clinic_name}. Quais planos estão disponíveis?";
        $wppGeneralUrl = $cleanWhats ? "https://wa.me/55{$cleanWhats}?text=" . urlencode($wppGeneralText) : '#solicitar';
    @endphp

    {{-- HERO SECTION DE ALTA CONVERSÃO DO CARTÃO DE BENEFÍCIOS --}}
    <section class="bg-gradient-to-b from-sky-50 via-surface to-page/50 pt-10 sm:pt-14 pb-16 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 {{ $settings->benefit_card_image_path ? 'lg:grid-cols-12 gap-10 lg:gap-14 items-center' : 'max-w-4xl mx-auto text-center' }}">
                <div class="{{ $settings->benefit_card_image_path ? 'lg:col-span-7' : '' }} space-y-5">
                    @if($settings->benefit_card_logo_path)
                        <div class="mb-3 {{ $settings->benefit_card_image_path ? '' : 'flex justify-center' }}">
                            <img src="{{ asset('storage/' . ltrim($settings->benefit_card_logo_path, '/')) }}"
                                 alt="{{ $settings->benefit_card_title }}"
                                 class="h-12 sm:h-14 w-auto max-w-[220px] object-contain">
                        </div>
                    @endif

                    <div class="inline-flex items-center gap-2 bg-sky-100 text-brand-strong text-xs font-extrabold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                        <span>⭐ Clube de Saúde e Descontos Exclusivos</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-ink tracking-tight leading-tight">
                        Cuidado de Qualidade com até <span class="text-brand">50% de Desconto</span> em Consultas e Exames
                    </h1>

                    <p class="text-base sm:text-lg text-ink-muted leading-relaxed max-w-2xl {{ $settings->benefit_card_image_path ? '' : 'mx-auto' }}">
                        Tenha acesso imediato a atendimentos médicos e laboratoriais na rede própria da <strong>{{ $settings->clinic_name }}</strong> com total economia, sem carência e sem consulta ao SPC/Serasa.
                    </p>

                    {{-- 4 Badges de Confiança no Hero com Cores Oficiais da Clínica --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                        <div class="bg-surface border border-line/90 rounded-2xl p-3.5 text-center shadow-xs">
                            <div class="w-10 h-10 rounded-xl bg-sky-100 text-brand flex items-center justify-center mx-auto mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <strong class="text-xs font-bold text-ink block">Sem Carência</strong>
                            <span class="text-[11px] text-ink-muted">Uso imediato</span>
                        </div>
                        <div class="bg-surface border border-line/90 rounded-2xl p-3.5 text-center shadow-xs">
                            <div class="w-10 h-10 rounded-xl bg-sky-100 text-brand flex items-center justify-center mx-auto mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <strong class="text-xs font-bold text-ink block">Sem Consulta SPC</strong>
                            <span class="text-[11px] text-ink-muted">Zero burocracia</span>
                        </div>
                        <div class="bg-surface border border-line/90 rounded-2xl p-3.5 text-center shadow-xs">
                            <div class="w-10 h-10 rounded-xl bg-sky-100 text-brand flex items-center justify-center mx-auto mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <strong class="text-xs font-bold text-ink block">Para Toda Família</strong>
                            <span class="text-[11px] text-ink-muted">Com dependentes</span>
                        </div>
                        <div class="bg-surface border border-line/90 rounded-2xl p-3.5 text-center shadow-xs">
                            <div class="w-10 h-10 rounded-xl bg-sky-100 text-brand flex items-center justify-center mx-auto mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            </div>
                            <strong class="text-xs font-bold text-ink block">Ativação Rápida</strong>
                            <span class="text-[11px] text-ink-muted">No WhatsApp</span>
                        </div>
                    </div>

                    {{-- Botões de Chamada no Hero --}}
                    <div class="pt-3 flex flex-col sm:flex-row items-stretch sm:items-center gap-3 {{ $settings->benefit_card_image_path ? '' : 'justify-center' }}">
                        @if($cleanWhats)
                            <a href="{{ $wppGeneralUrl }}"
                               target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold px-7 py-4 rounded-2xl shadow-md hover:shadow-lg transition-all duration-200 text-sm uppercase tracking-wide">
                                <x-site.whatsapp-icon class="w-5 h-5 text-white" />
                                <span>FALAR COM CONSULTOR NO WHATSAPP</span>
                            </a>
                        @endif

                        <a href="#planos"
                           class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-sky-600 text-white font-bold px-6 py-4 rounded-2xl shadow-xs hover:shadow-md transition-all duration-200 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            <span>CONHECER OS PLANOS</span>
                        </a>
                    </div>
                </div>

                @if($settings->benefit_card_image_path)
                    <div class="lg:col-span-5 flex justify-center lg:justify-end">
                        <div class="relative">
                            <div class="absolute -inset-2 bg-sky-200/50 rounded-3xl blur-xl -z-10"></div>
                            <img src="{{ asset('storage/' . ltrim($settings->benefit_card_image_path, '/')) }}"
                                 alt="{{ $settings->benefit_card_title }}"
                                 class="w-full max-w-sm sm:max-w-md h-auto rounded-3xl shadow-2xl object-contain border border-white">
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- SEÇÃO DE PLANOS DISPONÍVEIS COM SWITCH DE PREÇO MENSAL / ANUAL --}}
    <section id="planos" class="py-16 bg-surface border-b border-line" x-data="{ billing: 'monthly' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Escolha o Melhor Para Você</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-ink">
                    Planos Disponíveis do {{ $settings->benefit_card_title }}
                </h2>
                <p class="text-xs sm:text-sm text-ink-muted mt-2">
                    Todos os planos contam com ativação sem carência e atendimento direto via WhatsApp.
                </p>
            </div>
            
            {{-- Switch Interativo de Preço (Mensal x Anual) --}}
            <div class="flex flex-col items-center justify-center mb-14">
                <div class="inline-flex items-center bg-surface-muted p-1.5 rounded-2xl border border-line shadow-inner">
                    <button type="button"
                            @click="billing = 'monthly'"
                            :class="billing === 'monthly' ? 'bg-surface text-ink shadow-sm font-bold' : 'text-ink-muted hover:text-ink font-medium'"
                            class="px-5 py-2.5 rounded-xl text-xs sm:text-sm transition-all duration-200 flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" :class="billing === 'monthly' ? 'text-brand' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Plano Mensal</span>
                    </button>
                    <button type="button"
                            @click="billing = 'annual'"
                            :class="billing === 'annual' ? 'bg-sky-600 text-white shadow-md font-bold' : 'text-ink-muted hover:text-ink font-medium'"
                            class="px-5 py-2.5 rounded-xl text-xs sm:text-sm transition-all duration-200 flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" :class="billing === 'annual' ? 'text-white' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Plano Anual</span>
                        <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-md"
                              :class="billing === 'annual' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800'">
                            Economia
                        </span>
                    </button>
                </div>
                <p class="text-xs text-ink-muted mt-3 text-center">
                    <span x-show="billing === 'monthly'">Planos com cobrança mês a mês sem fidelidade abusiva.</span>
                    <span x-show="billing === 'annual'" class="text-emerald-700 font-medium">Economize optando pelo plano anual com pagamento facilitado!</span>
                </p>
            </div>

            @if(count($plans) <= 3)
                {{-- Exibição Direta em Grid (Sem carrossel quando há até 3 planos cadastrados) --}}
                <div class="grid grid-cols-1 {{ count($plans) === 1 ? 'max-w-md' : (count($plans) === 2 ? 'md:grid-cols-2 max-w-4xl' : 'md:grid-cols-2 lg:grid-cols-3 max-w-6xl') }} gap-8 mx-auto mb-16 items-stretch">
                    @foreach($plans as $plano)
                        @include('site.partials.benefit-plan-card', ['plano' => $plano])
                    @endforeach
                </div>
            @else
                {{-- Carrossel de Planos (Ativado quando há mais de 3 planos cadastrados) --}}
                <div x-data="{
                    currentIndex: 0,
                    total: {{ count($plans) }},
                    scrollNext() {
                        const track = this.$refs.track;
                        const card = track.firstElementChild;
                        const step = card ? card.offsetWidth + 24 : 360;
                        track.scrollBy({ left: step, behavior: 'smooth' });
                    },
                    scrollPrev() {
                        const track = this.$refs.track;
                        const card = track.firstElementChild;
                        const step = card ? card.offsetWidth + 24 : 360;
                        track.scrollBy({ left: -step, behavior: 'smooth' });
                    },
                    updateIndex() {
                        const track = this.$refs.track;
                        const card = track.firstElementChild;
                        const step = card ? card.offsetWidth + 24 : 360;
                        this.currentIndex = Math.min(this.total - 1, Math.max(0, Math.round(track.scrollLeft / step)));
                    }
                }" class="relative max-w-6xl mx-auto mb-16">

                    {{-- Botão Anterior (Lateral Esquerda ao Centro) --}}
                    <button type="button"
                            @click="scrollPrev()"
                            aria-label="Plano anterior"
                            class="absolute -left-3 sm:-left-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 sm:w-12 sm:h-12 rounded-full border border-line/90 bg-surface hover:bg-sky-50 text-ink hover:text-brand shadow-md hover:shadow-lg flex items-center justify-center transition-all duration-200 cursor-pointer active:scale-95 focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    {{-- Botão Próximo (Lateral Direita ao Centro) --}}
                    <button type="button"
                            @click="scrollNext()"
                            aria-label="Próximo plano"
                            class="absolute -right-3 sm:-right-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 sm:w-12 sm:h-12 rounded-full border border-line/90 bg-surface hover:bg-sky-50 text-ink hover:text-brand shadow-md hover:shadow-lg flex items-center justify-center transition-all duration-200 cursor-pointer active:scale-95 focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>

                    {{-- Trilho do Carrossel com Cards de Tamanho Homogêneo --}}
                    <div x-ref="track"
                         @scroll.debounce.80ms="updateIndex()"
                         style="scrollbar-width: none; -ms-overflow-style: none;"
                         class="flex gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth pt-7 pb-6 px-4 -mx-4 sm:mx-0 items-stretch">
                        @foreach($plans as $plano)
                            <div class="w-[85vw] sm:w-[340px] md:w-[360px] shrink-0 snap-center h-full flex flex-col justify-between">
                                @include('site.partials.benefit-plan-card', ['plano' => $plano])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- SEÇÃO DE ECONOMIA REAL NA PRÁTICA --}}
    <section class="py-16 bg-page border-b border-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Custo-Benefício Comprovado</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-ink">
                    Por Que Vale a Pena Ter o {{ $settings->benefit_card_title }}?
                </h2>
                <p class="text-xs sm:text-sm text-ink-muted mt-2">
                    Faça as contas: o valor do plano se paga já no primeiro atendimento médico ou preventivo da sua família.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
                <div class="bg-surface rounded-3xl p-6 sm:p-7 border border-line/90 shadow-xs hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100 text-brand flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-ink mb-1">Consultas com Desconto</h3>
                    <p class="text-xs text-ink-muted mb-4">Clínica geral, cardiologia, ginecologia, pediatria, ortopedia e muito mais.</p>
                    <div class="bg-page p-3 rounded-2xl text-xs space-y-1.5 border border-line">
                        <div class="flex justify-between text-slate-400">
                            <span>Valor particular médio:</span>
                            <span class="line-through">R$ 200,00</span>
                        </div>
                        <div class="flex justify-between font-bold text-ink">
                            <span>Com o Cartão:</span>
                            <span class="text-emerald-600 font-extrabold">R$ 90,00</span>
                        </div>
                    </div>
                </div>

                <div class="bg-surface rounded-3xl p-6 sm:p-7 border border-line/90 shadow-xs hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100 text-brand flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-ink mb-1">Exames Laboratoriais</h3>
                    <p class="text-xs text-ink-muted mb-4">Hemograma completo, glicemia, colesterol, tireoide e check-ups preventivos.</p>
                    <div class="bg-page p-3 rounded-2xl text-xs space-y-1.5 border border-line">
                        <div class="flex justify-between text-slate-400">
                            <span>Valor particular médio:</span>
                            <span class="line-through">R$ 60,00</span>
                        </div>
                        <div class="flex justify-between font-bold text-ink">
                            <span>Com o Cartão:</span>
                            <span class="text-emerald-600 font-extrabold">R$ 25,00</span>
                        </div>
                    </div>
                </div>

                <div class="bg-surface rounded-3xl p-6 sm:p-7 border border-line/90 shadow-xs hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100 text-brand flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-ink mb-1">Exames de Imagem</h3>
                    <p class="text-xs text-ink-muted mb-4">Ultrassonografia, eletrocardiograma, raio-x e exames diagnósticos avançados.</p>
                    <div class="bg-page p-3 rounded-2xl text-xs space-y-1.5 border border-line">
                        <div class="flex justify-between text-slate-400">
                            <span>Valor particular médio:</span>
                            <span class="line-through">R$ 220,00</span>
                        </div>
                        <div class="flex justify-between font-bold text-ink">
                            <span>Com o Cartão:</span>
                            <span class="text-emerald-600 font-extrabold">R$ 110,00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- COMO FUNCIONA EM 3 PASSOS SIMPLES --}}
    <section class="py-16 bg-surface border-b border-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Simplicidade do Início ao Fim</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-ink">
                    Como Começar a Usar em 3 Passos
                </h2>
                <p class="text-xs sm:text-sm text-ink-muted mt-2">
                    Sem filas, sem contratos abusivos e sem burocracias bancárias.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                <div class="text-center space-y-3">
                    <div class="w-14 h-14 rounded-2xl bg-sky-100 text-brand-strong font-extrabold text-xl flex items-center justify-center mx-auto shadow-inner border border-sky-200/60">
                        1
                    </div>
                    <h3 class="text-base font-bold text-ink">Escolha o seu Plano</h3>
                    <p class="text-xs sm:text-sm text-ink-muted leading-relaxed">
                        Analise as opções acima e clique no botão de WhatsApp do plano que melhor atende suas necessidades.
                    </p>
                </div>

                <div class="text-center space-y-3">
                    <div class="w-14 h-14 rounded-2xl bg-sky-100 text-brand-strong font-extrabold text-xl flex items-center justify-center mx-auto shadow-inner border border-sky-200/60">
                        2
                    </div>
                    <h3 class="text-base font-bold text-ink">Ativação Rápida</h3>
                    <p class="text-xs sm:text-sm text-ink-muted leading-relaxed">
                        Confirme seus dados cadastrais no WhatsApp com nosso consultor em poucos minutos, sem consulta a crédito.
                    </p>
                </div>

                <div class="text-center space-y-3">
                    <div class="w-14 h-14 rounded-2xl bg-sky-100 text-brand-strong font-extrabold text-xl flex items-center justify-center mx-auto shadow-inner border border-sky-200/60">
                        3
                    </div>
                    <h3 class="text-base font-bold text-ink">Agende e Economize</h3>
                    <p class="text-xs sm:text-sm text-ink-muted leading-relaxed">
                        Seu cartão já fica ativo no mesmo dia para agendar consultas e exames com os descontos exclusivos.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- PERGUNTAS FREQUENTES (FAQ) --}}
    <section class="py-16 bg-page border-b border-line" x-data="{ activeFaq: null }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Tire suas Dúvidas</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-ink">Perguntas Frequentes sobre o Cartão</h2>
            </div>

            <div class="space-y-3">
                <div class="border border-line/90 rounded-2xl overflow-hidden bg-surface">
                    <button type="button" @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full flex items-center justify-between p-4 sm:p-5 text-left bg-page/50 hover:bg-surface-muted/80 transition-colors">
                        <span class="text-sm font-bold text-ink">O Cartão de Benefícios é um plano de saúde tradicional?</span>
                        <svg class="w-4 h-4 text-ink-muted transition-transform" :class="{ 'rotate-180': activeFaq === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="activeFaq === 1" x-cloak class="p-4 sm:p-5 text-xs sm:text-sm text-ink-muted leading-relaxed bg-surface border-t border-line">
                        Não é um plano de saúde nem assegura cobertura financeira total por sinistro. Trata-se de um cartão de descontos direto da clínica, garantindo acesso a consultas e exames com tabelas muito reduzidas (descontos de até 50%) na rede própria, sem burocracia ou intermediários.
                    </div>
                </div>

                <div class="border border-line/90 rounded-2xl overflow-hidden bg-surface">
                    <button type="button" @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full flex items-center justify-between p-4 sm:p-5 text-left bg-page/50 hover:bg-surface-muted/80 transition-colors">
                        <span class="text-sm font-bold text-ink">Preciso cumprir carência antes de agendar?</span>
                        <svg class="w-4 h-4 text-ink-muted transition-transform" :class="{ 'rotate-180': activeFaq === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="activeFaq === 2" x-cloak class="p-4 sm:p-5 text-xs sm:text-sm text-ink-muted leading-relaxed bg-surface border-t border-line">
                        Não há nenhuma carência! Imediatamente após a confirmação de sua adesão, você já pode marcar suas consultas médicas e exames com os valores promocionais.
                    </div>
                </div>

                <div class="border border-line/90 rounded-2xl overflow-hidden bg-surface">
                    <button type="button" @click="activeFaq = (activeFaq === 3 ? null : 3)" class="w-full flex items-center justify-between p-4 sm:p-5 text-left bg-page/50 hover:bg-surface-muted/80 transition-colors">
                        <span class="text-sm font-bold text-ink">Como funciona o cancelamento?</span>
                        <svg class="w-4 h-4 text-ink-muted transition-transform" :class="{ 'rotate-180': activeFaq === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="activeFaq === 3" x-cloak class="p-4 sm:p-5 text-xs sm:text-sm text-ink-muted leading-relaxed bg-surface border-t border-line">
                        No plano mensal você tem total liberdade para cancelar a qualquer momento sem pagamento de multa rescisória abusiva. Apenas pedimos o aviso prévio simples para encerrar a próxima cobrança.
                    </div>
                </div>

                <div class="border border-line/90 rounded-2xl overflow-hidden bg-surface">
                    <button type="button" @click="activeFaq = (activeFaq === 4 ? null : 4)" class="w-full flex items-center justify-between p-4 sm:p-5 text-left bg-page/50 hover:bg-surface-muted/80 transition-colors">
                        <span class="text-sm font-bold text-ink">Existe limite de consultas ou exames por mês?</span>
                        <svg class="w-4 h-4 text-ink-muted transition-transform" :class="{ 'rotate-180': activeFaq === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="activeFaq === 4" x-cloak class="p-4 sm:p-5 text-xs sm:text-sm text-ink-muted leading-relaxed bg-surface border-t border-line">
                        Não há limite mensal para o titular e dependentes cadastrados. Você pode consultar médicos e realizar exames preventivos sempre que necessário.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ÁREA DE CONTATO DO CARTÃO COM OS 2 CANAIS DISTINTOS (COM FUNDO CLARO E BORDAS SUAVES) --}}
    <section class="py-16 bg-gradient-to-b from-page via-surface to-page border-t border-line/70 text-ink">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div id="solicitar" class="max-w-3xl mx-auto bg-surface rounded-3xl p-8 sm:p-12 border border-line/80 shadow-lg">
                <div class="text-center mb-10">
                    <span class="inline-block bg-sky-100 text-brand-strong text-xs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider mb-2">
                        Atendimento Descomplicado
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-ink">Como Deseja Contratar ou Tirar Dúvidas?</h2>
                    <p class="text-xs sm:text-sm text-ink-muted mt-2 max-w-lg mx-auto">
                        Escolha o canal de sua preferência. Não solicitamos dados bancários nem CPF nesta etapa.
                    </p>
                </div>

                {{-- Canal 1: WhatsApp Direto --}}
                @if($settings->whatsapp)
                    <div class="mb-10 p-6 sm:p-7 rounded-2xl bg-emerald-50/70 border border-emerald-200 text-center shadow-xs">
                        <span class="text-xs uppercase tracking-wider text-emerald-800 font-extrabold block mb-2">Canal Recomendado (Atendimento Imediato)</span>
                        <p class="text-xs sm:text-sm text-emerald-900/80 mb-4 font-medium">Converse agora mesmo com nosso consultor comercial sem preencher formulários.</p>
                        <a href="{{ $wppGeneralUrl }}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-sm px-7 py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 uppercase tracking-wide">
                            <x-site.whatsapp-icon class="w-5 h-5 text-white" />
                            <span>Falar no WhatsApp Comercial</span>
                        </a>
                    </div>
                @endif

                {{-- Canal 2: Formulário de Contato do Cartão (Salva no Painel) --}}
                <div class="border-t border-line/80 pt-8">
                    <span class="text-xs uppercase tracking-wider text-ink font-bold block mb-4 text-center">Ou Preencha o Formulário para Retorno</span>

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6 text-xs">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('cartao-de-beneficios.lead') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="name" class="block text-xs font-semibold text-ink mb-1">Seu Nome Completo *</label>
                            <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Como prefere ser chamado"
                                   class="w-full bg-page/50 hover:bg-surface focus:bg-surface border border-line hover:border-line focus:border-sky-500 rounded-xl px-4 py-3 text-sm text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 transition-all shadow-2xs">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="phone" class="block text-xs font-semibold text-ink mb-1">Celular / WhatsApp com DDD *</label>
                                <input type="tel" name="phone" id="phone" required value="{{ old('phone') }}" placeholder="(11) 98765-4321" maxlength="15"
                                       data-mask="phone" oninput="maskPhone(this)"
                                       class="w-full bg-page/50 hover:bg-surface focus:bg-surface border border-line hover:border-line focus:border-sky-500 rounded-xl px-4 py-3 text-sm text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 transition-all shadow-2xs">
                            </div>
                            <div>
                                <label for="email" class="block text-xs font-semibold text-ink mb-1">Seu E-mail *</label>
                                <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="seu.email@exemplo.com"
                                       data-mask="email" oninput="maskEmail(this)"
                                       class="w-full bg-page/50 hover:bg-surface focus:bg-surface border border-line hover:border-line focus:border-sky-500 rounded-xl px-4 py-3 text-sm text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 transition-all shadow-2xs">
                            </div>
                        </div>

                        <div>
                            <label for="plan_id" class="block text-xs font-semibold text-ink mb-1">Plano de Interesse *</label>
                            <select name="plan_id" id="plan_id" required class="w-full bg-page/50 hover:bg-surface focus:bg-surface border border-line hover:border-line focus:border-sky-500 rounded-xl px-4 py-3 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-sky-500/20 transition-all shadow-2xs">
                                <option value="" disabled {{ old('plan_id') ? '' : 'selected' }}>Selecione o plano desejado...</option>
                                @foreach($plans as $p)
                                    <option value="{{ $p->id }}" {{ old('plan_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->title }}{{ $p->is_popular ? ' (Mais Escolhido)' : '' }} — R$ {{ number_format((float) $p->monthly_price, 2, ',', '.') }}/mês{{ $p->annual_price ? ' | R$ ' . number_format((float) $p->annual_price, 2, ',', '.') . '/ano' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-semibold text-ink mb-1">Dúvida ou Mensagem (Opcional)</label>
                            <textarea name="message" id="message" rows="2" placeholder="Gostaria de saber se o plano cobre exames de sangue..."
                                      class="w-full bg-page/50 hover:bg-surface focus:bg-surface border border-line hover:border-line focus:border-sky-500 rounded-xl px-4 py-3 text-sm text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 transition-all shadow-2xs">{{ old('message') }}</textarea>
                        </div>

                        <div>
                            <label class="flex items-start gap-2.5 cursor-pointer group">
                                <input type="checkbox" name="consent" required value="1" {{ old('consent') ? 'checked' : '' }}
                                       class="mt-1 w-4 h-4 rounded text-brand focus:ring-sky-500 border-line bg-surface shrink-0">
                                <span class="text-xs text-ink-muted leading-relaxed group-hover:text-ink transition-colors">
                                    Concordo com os <a href="{{ url('termos-de-uso') }}" target="_blank" class="text-brand hover:underline font-medium">Termos de Uso</a> e a <a href="{{ url('politica-de-privacidade') }}" target="_blank" class="text-brand hover:underline font-medium">Política de Privacidade</a>, autorizando o contato da equipe da clínica exclusivamente para informações sobre o {{ $settings->benefit_card_title }} em conformidade com a LGPD (Lei nº 13.709/2018).
                                </span>
                            </label>
                        </div>

                        @if($settings->turnstile_enabled && $settings->turnstile_site_key)
                            <div class="pt-2 flex justify-center">
                                <div class="cf-turnstile" data-sitekey="{{ $settings->turnstile_site_key }}" data-theme="light"></div>
                            </div>
                        @endif

                        <div class="pt-2">
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-extrabold py-3.5 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-sm uppercase tracking-wide">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                <span>Enviar e Solicitar Contato</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
