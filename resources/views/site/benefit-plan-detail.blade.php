@extends('layouts.site')

@section('landing_mode', true)

@section('meta_title', ($model->meta_title ?: 'Contratar ' . $model->title . ' | ' . $settings->benefit_card_title . ' ' . $settings->clinic_name))
@section('meta_description', ($model->meta_description ?: $model->summary ?: 'Contrate o ' . $model->title . ' do ' . $settings->benefit_card_title . ' da ' . $settings->clinic_name . '. Descontos imediatos de até 50% em consultas e exames sem carência.'))
@if($model->og_image)
    @section('og_image', asset('storage/' . ltrim($model->og_image, '/')))
@endif
@if($model->noindex)
    @section('meta_robots', 'noindex, nofollow')
@endif

@section('content')
    @php
        $cleanWhats = preg_replace('/[^0-9]/', '', $settings->whatsapp ?? '');
        $hasAnnual = !empty($model->annual_price) && (float) $model->annual_price > 0;
        $annualEquivalentMonth = $hasAnnual ? ((float) $model->annual_price / 12) : null;
        $discountPercent = ($hasAnnual && (float) $model->monthly_price > 0)
            ? round((1 - ((float) $model->annual_price / (12 * (float) $model->monthly_price))) * 100)
            : 0;

        // Mensagem Personalizada do WhatsApp para este Plano Específico
        $wppPlanText = "Olá! Tenho interesse em contratar o plano *{$model->title}* do {$settings->benefit_card_title} da {$settings->clinic_name}. Como posso ativar meu plano agora?";
        $wppPlanUrl = $cleanWhats ? "https://wa.me/55{$cleanWhats}?text=" . urlencode($wppPlanText) : '#solicitar';

        // Normalização de benefícios para garantir array seguro
        $benefits = [];
        if (is_array($model->benefits_list)) {
            $benefits = $model->benefits_list;
        } elseif (is_string($model->benefits_list)) {
            $decoded = json_decode($model->benefits_list, true);
            if (is_array($decoded)) {
                $benefits = $decoded;
            } else {
                $benefits = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $model->benefits_list))));
            }
        }
    @endphp

    {{-- HERO SECTION DE ALTA CONVERSÃO --}}
    <section class="bg-gradient-to-b from-sky-50 via-surface to-page/50 pt-8 sm:pt-12 pb-14 border-b border-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb minimalista --}}
            <nav class="flex items-center gap-2 text-xs text-ink-muted mb-6 flex-wrap">
                <a href="{{ route('cartao-de-beneficios') }}" class="hover:text-brand transition-colors inline-flex items-center gap-1 font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span>Todos os Planos</span>
                </a>
                <span class="text-slate-300">/</span>
                <span class="text-ink font-semibold truncate">{{ $model->title }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                {{-- Coluna de Apresentação e Argumentos de Conversão --}}
                <div class="lg:col-span-7 space-y-5">
                    {{-- Badges de Autoridade e Confiança --}}
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="bg-sky-100 text-brand-strong text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                            {{ $settings->benefit_card_title }}
                        </span>
                        @if($model->is_popular)
                            <span class="inline-flex items-center gap-1.5 bg-gradient-to-r from-accent to-accent/80 text-white text-xs font-extrabold px-3 py-1 rounded-full shadow-xs uppercase tracking-wide">
                                <svg class="w-3.5 h-3.5 fill-white" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span>Mais Escolhido</span>
                            </span>
                        @endif
                        <span class="text-xs text-emerald-700 bg-emerald-50 border border-emerald-200 font-semibold px-2.5 py-1 rounded-full flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Ativação Sem Carência
                        </span>
                    </div>

                    {{-- Headline Principal --}}
                    <div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-ink tracking-tight leading-tight">
                            {{ $model->title }}
                        </h1>
                        <p class="text-base sm:text-lg text-ink-muted leading-relaxed mt-3 font-normal">
                            {{ $model->summary ?: 'Cuide da sua saúde com tranquilidade e descontos imperdíveis de até 50% em consultas e exames na ' . $settings->clinic_name . '.' }}
                        </p>
                    </div>

                    {{-- 4 Badges de Confiança Imediata com Cores Oficiais da Clínica --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-1">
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
                            <strong class="text-xs font-bold text-ink block">Sem SPC/Serasa</strong>
                            <span class="text-[11px] text-ink-muted">Zero burocracia</span>
                        </div>
                        <div class="bg-surface border border-line/90 rounded-2xl p-3.5 text-center shadow-xs">
                            <div class="w-10 h-10 rounded-xl bg-sky-100 text-brand flex items-center justify-center mx-auto mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <strong class="text-xs font-bold text-ink block">Sem Limite</strong>
                            <span class="text-[11px] text-ink-muted">De consultas</span>
                        </div>
                        <div class="bg-surface border border-line/90 rounded-2xl p-3.5 text-center shadow-xs">
                            <div class="w-10 h-10 rounded-xl bg-sky-100 text-brand flex items-center justify-center mx-auto mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            </div>
                            <strong class="text-xs font-bold text-ink block">Ativação Rápida</strong>
                            <span class="text-[11px] text-ink-muted">Via WhatsApp</span>
                        </div>
                    </div>

                    {{-- CTAs Imediatos de Alta Conversão no Hero --}}
                    <div class="pt-3 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        @if($cleanWhats)
                            <a href="{{ $wppPlanUrl }}"
                               target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold px-7 py-4 rounded-2xl shadow-md hover:shadow-lg transition-all duration-200 text-sm uppercase tracking-wide">
                                <x-site.whatsapp-icon class="w-5 h-5 text-white" />
                                <span>CONTRATAR VIA WHATSAPP</span>
                            </a>
                        @endif

                        <a href="#solicitar"
                           class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-sky-600 text-white font-bold px-6 py-4 rounded-2xl shadow-xs hover:shadow-md transition-all duration-200 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            <span>Preencher Dados Online</span>
                        </a>
                    </div>
                </div>

                {{-- Card de Preço Lateral Flutuante --}}
                <div class="lg:col-span-5">
                    <div class="rounded-3xl p-7 sm:p-8 bg-surface border-2 border-sky-500 shadow-xl ring-4 ring-sky-500/10 relative">
                        @if($model->is_popular)
                            <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-sky-600 text-white text-[10px] font-extrabold uppercase tracking-widest px-4 py-1 rounded-full shadow-sm">
                                Plano Recomendado
                            </div>
                        @endif

                        <div class="text-center pb-5 border-b border-line">
                            <span class="text-xs uppercase tracking-wider text-ink-muted font-bold block mb-1">Valor do Plano</span>
                            <div class="flex items-baseline justify-center gap-1.5 mt-2">
                                <span class="text-4xl sm:text-5xl font-black text-ink">
                                    R$ {{ number_format((float) ($model->monthly_price ?? 0), 2, ',', '.') }}
                                </span>
                                <span class="text-sm text-ink-muted font-semibold">/mês</span>
                            </div>
                            <span class="text-xs text-slate-400 block mt-1">Cobrança mensal simples e sem taxa de adesão</span>
                        </div>

                        {{-- Bloco Anual com Economia Real --}}
                        @if($hasAnnual)
                            <div class="mt-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/90 text-center">
                                <div class="flex items-center justify-center gap-2 mb-1">
                                    <span class="text-xs uppercase tracking-wider text-emerald-800 font-extrabold">Opção Anual Econômica</span>
                                    @if($discountPercent > 0)
                                        <span class="text-[10px] font-extrabold bg-emerald-600 text-white px-2 py-0.5 rounded-full">
                                            -{{ $discountPercent }}% OFF
                                        </span>
                                    @endif
                                </div>
                                <div class="text-2xl font-black text-emerald-900">
                                    R$ {{ number_format((float) $model->annual_price, 2, ',', '.') }} <span class="text-xs font-semibold text-emerald-700">/ano</span>
                                </div>
                                <p class="text-xs text-emerald-700 mt-1 font-medium">
                                    Equivale a apenas R$ {{ number_format((float) $annualEquivalentMonth, 2, ',', '.') }}/mês no plano anual.
                                </p>
                            </div>
                        @endif

                        {{-- Botão Direto de WhatsApp dentro do Card de Preço --}}
                        <div class="mt-6 space-y-2.5">
                            @if($cleanWhats)
                                <a href="{{ $wppPlanUrl }}"
                                   target="_blank" rel="noopener noreferrer"
                                   class="w-full inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold py-3.5 px-6 rounded-xl shadow-md transition-all duration-200 text-xs sm:text-sm uppercase tracking-wide">
                                    <x-site.whatsapp-icon class="w-4 h-4 text-white" />
                                    <span>CONTRATAR ESTE PLANO</span>
                                </a>
                            @else
                                <a href="#solicitar"
                                   class="w-full inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-bold py-3.5 px-6 rounded-xl shadow-md transition-all duration-200 text-xs sm:text-sm uppercase tracking-wide">
                                    <span>SOLICITAR ADESÃO</span>
                                </a>
                            @endif
                            <p class="text-[11px] text-center text-slate-400">
                                Sem fidelidade mínima abusiva. Você cancela quando desejar.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SEÇÃO DE VANTAGENS INCLUSAS COM CHECKMARKS --}}
    <section class="py-16 bg-surface border-b border-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Transparência e Coberturas</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-ink">
                    Vantagens Inclusas no {{ $model->title }}
                </h2>
                <p class="text-xs sm:text-sm text-ink-muted mt-2">
                    Confira todos os benefícios e coberturas cadastrados exclusivamente para este plano.
                </p>
            </div>

            @if(count($benefits) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-4xl mx-auto">
                    @foreach($benefits as $vantagem)
                        <div class="flex items-start gap-3.5 p-4 sm:p-5 rounded-2xl bg-page border border-line/80 hover:border-sky-300 hover:bg-sky-50/40 transition-all duration-200 shadow-xs">
                            <div class="w-7 h-7 rounded-full bg-sky-100 text-brand flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4 stroke-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div>
                                <span class="text-sm font-bold text-ink block leading-snug">{{ $vantagem }}</span>
                                <span class="text-[11px] text-ink-muted block mt-0.5">Disponível imediatamente após a contratação</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="max-w-md mx-auto text-center p-8 rounded-2xl bg-page border border-line text-ink-muted text-sm">
                    Consulte nossa equipe via WhatsApp para obter a lista detalhada de vantagens deste plano.
                </div>
            @endif
        </div>
    </section>

    {{-- SEÇÃO DE ECONOMIA REAL NA PRÁTICA --}}
    <section class="py-16 bg-page border-b border-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Economia na Ponta do Lápis</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-ink">
                    Veja Quanto Você Economiza por Consulta e Exame
                </h2>
                <p class="text-xs sm:text-sm text-ink-muted mt-2">
                    Com apenas 1 procedimento realizado no mês, o valor da sua mensalidade já é 100% compensado.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
                <div class="bg-surface rounded-3xl p-6 sm:p-7 border border-line/90 shadow-xs hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100 text-brand flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <span class="text-xs font-extrabold uppercase text-brand tracking-wider block mb-1">Consultas Médicas</span>
                    <h3 class="text-base font-bold text-ink mb-3">Clínica Geral & Especialistas</h3>
                    <div class="space-y-2 text-xs border-t border-line pt-3">
                        <div class="flex justify-between items-center text-slate-400">
                            <span>Preço Particular Médio:</span>
                            <span class="line-through">R$ 200,00</span>
                        </div>
                        <div class="flex justify-between items-center font-bold text-ink">
                            <span>Com o Cartão:</span>
                            <span class="text-emerald-600 text-sm">R$ 90,00</span>
                        </div>
                        <div class="p-2 rounded-xl bg-emerald-50 text-emerald-800 font-bold text-center text-xs mt-3">
                            Economia de R$ 110 por consulta!
                        </div>
                    </div>
                </div>

                <div class="bg-surface rounded-3xl p-6 sm:p-7 border border-line/90 shadow-xs hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100 text-brand flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    </div>
                    <span class="text-xs font-extrabold uppercase text-brand tracking-wider block mb-1">Exames de Sangue</span>
                    <h3 class="text-base font-bold text-ink mb-3">Hemograma & Rotinas Laboratoriais</h3>
                    <div class="space-y-2 text-xs border-t border-line pt-3">
                        <div class="flex justify-between items-center text-slate-400">
                            <span>Preço Particular Médio:</span>
                            <span class="line-through">R$ 60,00</span>
                        </div>
                        <div class="flex justify-between items-center font-bold text-ink">
                            <span>Com o Cartão:</span>
                            <span class="text-emerald-600 text-sm">R$ 25,00</span>
                        </div>
                        <div class="p-2 rounded-xl bg-emerald-50 text-emerald-800 font-bold text-center text-xs mt-3">
                            Economia de mais de 55% no exame!
                        </div>
                    </div>
                </div>

                <div class="bg-surface rounded-3xl p-6 sm:p-7 border border-line/90 shadow-xs hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100 text-brand flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                    </div>
                    <span class="text-xs font-extrabold uppercase text-brand tracking-wider block mb-1">Diagnóstico por Imagem</span>
                    <h3 class="text-base font-bold text-ink mb-3">Ultrassonografia & Raios-X</h3>
                    <div class="space-y-2 text-xs border-t border-line pt-3">
                        <div class="flex justify-between items-center text-slate-400">
                            <span>Preço Particular Médio:</span>
                            <span class="line-through">R$ 220,00</span>
                        </div>
                        <div class="flex justify-between items-center font-bold text-ink">
                            <span>Com o Cartão:</span>
                            <span class="text-emerald-600 text-sm">R$ 110,00</span>
                        </div>
                        <div class="p-2 rounded-xl bg-emerald-50 text-emerald-800 font-bold text-center text-xs mt-3">
                            Economia de até 50% em exames!
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- COMO FUNCIONA A CONTRATAÇÃO EM 3 PASSOS SIMPLES --}}
    <section class="py-16 bg-surface border-b border-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Simples, Rápido e Sem Burocracia</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-ink">
                    Como Contratar o {{ $model->title }} em 3 Passos
                </h2>
                <p class="text-xs sm:text-sm text-ink-muted mt-2">
                    Esqueça filas, formulários intermináveis e exigências complicadas.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto relative">
                <div class="text-center space-y-3">
                    <div class="w-14 h-14 rounded-2xl bg-sky-100 text-brand-strong font-extrabold text-xl flex items-center justify-center mx-auto shadow-inner border border-sky-200/60">
                        1
                    </div>
                    <h3 class="text-base font-bold text-ink">Fale Conosco no WhatsApp</h3>
                    <p class="text-xs sm:text-sm text-ink-muted leading-relaxed">
                        Envie uma mensagem direta para nossa equipe informando o interesse no plano {{ $model->title }}.
                    </p>
                </div>

                <div class="text-center space-y-3">
                    <div class="w-14 h-14 rounded-2xl bg-sky-100 text-brand-strong font-extrabold text-xl flex items-center justify-center mx-auto shadow-inner border border-sky-200/60">
                        2
                    </div>
                    <h3 class="text-base font-bold text-ink">Cadastro em Minutos</h3>
                    <p class="text-xs sm:text-sm text-ink-muted leading-relaxed">
                        Não exigimos comprovante de renda nem consulta ao SPC/Serasa. Apenas seus dados cadastrais básicos.
                    </p>
                </div>

                <div class="text-center space-y-3">
                    <div class="w-14 h-14 rounded-2xl bg-sky-100 text-brand-strong font-extrabold text-xl flex items-center justify-center mx-auto shadow-inner border border-sky-200/60">
                        3
                    </div>
                    <h3 class="text-base font-bold text-ink">Use Imediatamente</h3>
                    <p class="text-xs sm:text-sm text-ink-muted leading-relaxed">
                        Zero carência! No mesmo dia você já pode agendar consultas médicas e exames com os descontos exclusivos.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- REGULAMENTO E CONDIÇÕES DO PLANO (Se cadastrado) --}}
    @if(filled($model->rules_content))
        <section class="py-14 bg-page border-b border-line">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl p-7 sm:p-9 bg-surface border border-line/90 shadow-xs">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 rounded-xl bg-surface-muted text-ink flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-ink">Regulamento e Condições do Plano</h2>
                            <span class="text-[11px] text-ink-muted">Transparência total nas regras do plano</span>
                        </div>
                    </div>
                    <div class="text-xs sm:text-sm text-ink leading-relaxed whitespace-pre-line border-t border-line pt-4">
                        {!! nl2br(e($model->rules_content)) !!}
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- PERGUNTAS FREQUENTES (FAQ) DO PLANO --}}
    <section class="py-16 bg-surface border-b border-line" x-data="{ activeFaq: null }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Dúvidas Frequentes</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-ink">Perguntas Respondidas sobre o {{ $model->title }}</h2>
            </div>

            <div class="space-y-3">
                <div class="border border-line rounded-2xl overflow-hidden">
                    <button type="button" @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full flex items-center justify-between p-4 sm:p-5 text-left bg-page hover:bg-surface-muted/80 transition-colors">
                        <span class="text-sm font-bold text-ink">Preciso pagar alguma taxa de adesão ou matrícula?</span>
                        <svg class="w-4 h-4 text-ink-muted transition-transform" :class="{ 'rotate-180': activeFaq === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="activeFaq === 1" x-cloak class="p-4 sm:p-5 text-xs sm:text-sm text-ink-muted leading-relaxed bg-surface border-t border-line">
                        Não! Não cobramos taxas ocultas de matrícula ou emissão. Você paga apenas o valor contratado do plano e já tem direito aos descontos imediatos.
                    </div>
                </div>

                <div class="border border-line rounded-2xl overflow-hidden">
                    <button type="button" @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full flex items-center justify-between p-4 sm:p-5 text-left bg-page hover:bg-surface-muted/80 transition-colors">
                        <span class="text-sm font-bold text-ink">Existe carência para utilizar o plano após a adesão?</span>
                        <svg class="w-4 h-4 text-ink-muted transition-transform" :class="{ 'rotate-180': activeFaq === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="activeFaq === 2" x-cloak class="p-4 sm:p-5 text-xs sm:text-sm text-ink-muted leading-relaxed bg-surface border-t border-line">
                        Zero carência! Assim que seu cadastro for concluído no WhatsApp ou online, seu plano é ativado no mesmo instante e você já pode agendar suas consultas e exames.
                    </div>
                </div>

                <div class="border border-line rounded-2xl overflow-hidden">
                    <button type="button" @click="activeFaq = (activeFaq === 3 ? null : 3)" class="w-full flex items-center justify-between p-4 sm:p-5 text-left bg-page hover:bg-surface-muted/80 transition-colors">
                        <span class="text-sm font-bold text-ink">Posso incluir dependentes da minha família?</span>
                        <svg class="w-4 h-4 text-ink-muted transition-transform" :class="{ 'rotate-180': activeFaq === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="activeFaq === 3" x-cloak class="p-4 sm:p-5 text-xs sm:text-sm text-ink-muted leading-relaxed bg-surface border-t border-line">
                        Sim! Durante a conversa no WhatsApp nossa equipe orientará sobre como incluir cônjuge, filhos ou dependentes com condições especiais.
                    </div>
                </div>

                <div class="border border-line rounded-2xl overflow-hidden">
                    <button type="button" @click="activeFaq = (activeFaq === 4 ? null : 4)" class="w-full flex items-center justify-between p-4 sm:p-5 text-left bg-page hover:bg-surface-muted/80 transition-colors">
                        <span class="text-sm font-bold text-ink">Há fidelidade obrigatória ou multa de cancelamento?</span>
                        <svg class="w-4 h-4 text-ink-muted transition-transform" :class="{ 'rotate-180': activeFaq === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="activeFaq === 4" x-cloak class="p-4 sm:p-5 text-xs sm:text-sm text-ink-muted leading-relaxed bg-surface border-t border-line">
                        No plano mensal você tem liberdade total para cancelar quando quiser, sem multas rescisórias abusivas. Queremos que você permaneça pela qualidade do atendimento.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SEÇÃO DE FECHAMENTO E ADESÃO COM OS 2 CANAIS (COM FUNDO CLARO) --}}
    <section id="solicitar" class="py-16 bg-gradient-to-b from-page via-surface to-page border-t border-line/70 text-ink">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-surface rounded-3xl p-8 sm:p-12 border border-line/80 shadow-lg">
                <div class="text-center mb-10">
                    <span class="inline-block bg-sky-100 text-brand-strong text-xs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider mb-2">
                        Adesão Descomplicada
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-ink">Como Deseja Contratar o {{ $model->title }}?</h2>
                    <p class="text-xs sm:text-sm text-ink-muted mt-2 max-w-lg mx-auto">
                        Atendimento rápido, seguro e sem compromisso. Não solicitamos dados bancários nem cobranças nesta etapa.
                    </p>
                </div>

                @if(session('success'))
                    <div class="mb-8 p-4 sm:p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-center text-sm font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Canal 1: WhatsApp Direto com Mensagem Personalizada do Plano --}}
                @if($cleanWhats)
                    <div class="mb-10 p-6 sm:p-8 rounded-2xl bg-emerald-50/70 border border-emerald-200 text-center shadow-xs">
                        <span class="text-xs uppercase tracking-wider text-emerald-800 font-extrabold block mb-2">Canal Recomendado (Atendimento Imediato)</span>
                        <p class="text-xs sm:text-sm text-emerald-900/80 mb-5 max-w-md mx-auto font-medium">
                            Fale agora mesmo com nosso consultor no WhatsApp já com a contratação do <strong>{{ $model->title }}</strong> selecionada.
                        </p>
                        <a href="{{ $wppPlanUrl }}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-sm px-8 py-4 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 uppercase tracking-wide">
                            <x-site.whatsapp-icon class="w-5 h-5 text-white" />
                            <span>CONTRATAR O {{ $model->title }} NO WHATSAPP</span>
                        </a>
                    </div>
                @endif

                {{-- Canal 2: Formulário Online de Contato / Retorno --}}
                <div class="border-t border-line/80 pt-8">
                    <span class="text-xs uppercase tracking-wider text-ink font-bold block mb-4 text-center">
                        Ou Solicite Retorno Telefônico / Online
                    </span>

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
                        <input type="hidden" name="plan_id" value="{{ $model->id }}">

                        <div>
                            <label for="lead_name" class="block text-xs font-semibold text-ink mb-1">Seu Nome Completo *</label>
                            <input type="text" name="name" id="lead_name" required value="{{ old('name') }}" placeholder="Como prefere ser chamado"
                                   class="w-full bg-page/50 hover:bg-surface focus:bg-surface border border-line hover:border-line focus:border-sky-500 rounded-xl px-4 py-3 text-sm text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 transition-all shadow-2xs">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="lead_phone" class="block text-xs font-semibold text-ink mb-1">Celular / WhatsApp com DDD *</label>
                                <input type="tel" name="phone" id="lead_phone" required value="{{ old('phone') }}" placeholder="(11) 98765-4321" maxlength="15"
                                       data-mask="phone" oninput="maskPhone(this)"
                                       class="w-full bg-page/50 hover:bg-surface focus:bg-surface border border-line hover:border-line focus:border-sky-500 rounded-xl px-4 py-3 text-sm text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 transition-all shadow-2xs">
                            </div>
                            <div>
                                <label for="lead_email" class="block text-xs font-semibold text-ink mb-1">Seu E-mail *</label>
                                <input type="email" name="email" id="lead_email" required value="{{ old('email') }}" placeholder="seu.email@exemplo.com"
                                       data-mask="email" oninput="maskEmail(this)"
                                       class="w-full bg-page/50 hover:bg-surface focus:bg-surface border border-line hover:border-line focus:border-sky-500 rounded-xl px-4 py-3 text-sm text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 transition-all shadow-2xs">
                            </div>
                        </div>

                        <div>
                            <label for="lead_message" class="block text-xs font-semibold text-ink mb-1">Dúvida ou Mensagem (Opcional)</label>
                            <textarea name="message" id="lead_message" rows="2" placeholder="Gostaria de saber como adicionar meus dependentes..."
                                      class="w-full bg-page/50 hover:bg-surface focus:bg-surface border border-line hover:border-line focus:border-sky-500 rounded-xl px-4 py-3 text-sm text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 transition-all shadow-2xs">{{ old('message') }}</textarea>
                        </div>

                        <div>
                            <label class="flex items-start gap-2.5 cursor-pointer group">
                                <input type="checkbox" name="consent" required value="1" {{ old('consent') ? 'checked' : '' }}
                                       class="mt-1 w-4 h-4 rounded text-brand focus:ring-sky-500 border-line bg-surface shrink-0">
                                <span class="text-xs text-ink-muted leading-relaxed group-hover:text-ink transition-colors">
                                    Concordo com os <a href="{{ url('termos-de-uso') }}" target="_blank" class="text-brand hover:underline font-medium">Termos de Uso</a> e a <a href="{{ url('politica-de-privacidade') }}" target="_blank" class="text-brand hover:underline font-medium">Política de Privacidade</a>, autorizando o contato da equipe da clínica exclusivamente para informações sobre o {{ $model->title }} do {{ $settings->benefit_card_title }} em conformidade com a LGPD (Lei nº 13.709/2018).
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
                                <span>SOLICITAR CONTATO PARA ESTE PLANO</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Link para outros planos --}}
            <div class="text-center pt-10 border-t border-line/80 mt-10">
                <a href="{{ route('cartao-de-beneficios') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-ink-muted hover:text-brand transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Ver todos os outros planos do {{ $settings->benefit_card_title }}</span>
                </a>
            </div>
        </div>
    </section>
@endsection
