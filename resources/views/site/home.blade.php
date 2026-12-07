@extends('layouts.site')

@section('content')
    {{-- Carrossel de Banners (cadastrados no painel) --}}
    @if($banners->isNotEmpty())
        <section id="banner-carousel" class="relative bg-slate-900" aria-label="Destaques"
                 x-data="{
                    current: 0,
                    total: {{ $banners->count() }},
                    timer: null,
                    init() { this.start(); },
                    start() { if (this.total > 1) { this.timer = setInterval(() => this.next(), 6000); } },
                    stop() { clearInterval(this.timer); },
                    next() { this.current = (this.current + 1) % this.total; },
                    prev() { this.current = (this.current - 1 + this.total) % this.total; }
                 }"
                 @mouseenter="stop()" @mouseleave="start()">
            <div class="relative w-full h-[660px] overflow-hidden">
                @foreach($banners as $i => $banner)
                    @php
                        $desktop = asset('storage/'.ltrim($banner->image_desktop, '/'));
                        $mobile = $banner->image_mobile ? asset('storage/'.ltrim($banner->image_mobile, '/')) : $desktop;
                    @endphp
                    <div x-show="current === {{ $i }}"
                         x-transition:enter="transition ease-out duration-700"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-500 absolute inset-0"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         @if($i > 0) x-cloak @endif
                         class="absolute inset-0">
                        <picture>
                            <source media="(max-width: 639px)" srcset="{{ $mobile }}">
                            <img src="{{ $desktop }}" alt="{{ $banner->title ?? 'Banner' }}"
                                 class="w-full h-full object-cover" @if($i > 0) loading="lazy" @endif>
                        </picture>
                        <div class="absolute inset-0 bg-gradient-to-t sm:bg-gradient-to-r from-slate-900/80 via-slate-900/30 to-transparent flex items-end sm:items-center pb-14 sm:pb-0">
                            <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">
                                <div class="max-w-2xl lg:max-w-3xl space-y-4 text-white">
                                    @if($banner->title)
                                        <h2 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight drop-shadow-sm">{{ $banner->title }}</h2>
                                    @endif
                                    @if($banner->subtitle)
                                        <p class="text-base sm:text-lg lg:text-xl text-slate-100/95 font-medium leading-relaxed drop-shadow-sm">{{ $banner->subtitle }}</p>
                                    @endif
                                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                                        @if($settings->online_booking_enabled ?? true)
                                            <a href="{{ route('agendamento') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold px-6 py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                <span>Agenda Online</span>
                                            </a>
                                        @else
                                            <a href="{{ $settings->getWhatsappAppointmentUrl() }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                                                <x-site.whatsapp-icon class="w-5 h-5 text-white" />
                                                <span>Agendar no WhatsApp</span>
                                            </a>
                                        @endif
                                        <a href="{{ route('sobre') }}" class="inline-flex items-center justify-center gap-2 bg-surface hover:bg-surface-muted text-ink font-semibold px-6 py-3.5 rounded-xl shadow-md transition-all duration-200">
                                            <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span>Sobre a Clínica</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($banners->count() > 1)
                <div class="absolute bottom-4 inset-x-0 flex justify-center gap-2">
                    @foreach($banners as $i => $banner)
                        <button type="button" @click="current = {{ $i }}" aria-label="Ir para o banner {{ $i + 1 }}"
                                :class="current === {{ $i }} ? 'bg-surface w-6' : 'bg-white/50 w-2.5'"
                                class="h-2.5 rounded-full transition-all duration-300"></button>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    {{-- Seção Institucional: Sobre a Clínica (Cards de Destaque) --}}
    <section class="py-12 lg:py-16 bg-surface border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center space-y-3 mb-10 sm:mb-12">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-50 text-brand-strong text-xs font-semibold tracking-wide uppercase border border-sky-100">
                    <svg class="w-3.5 h-3.5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    Conheça a {{ $settings->clinic_name }}
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-ink tracking-tight">
                    Cuidado médico de excelência, tecnologia diagnóstica e atendimento humano.
                </h2>
                <p class="text-sm sm:text-base text-ink-muted leading-relaxed">
                    Dedicados à sua saúde com estrutura completa, profissionais experientes e foco permanente no seu bem-estar e no de sua família.
                </p>
            </div>

            {{-- Grid de Cards Informativos --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Card 1: Atendimento Humanizado --}}
                <div class="bg-gradient-to-b from-surface to-sky-50/40 rounded-2xl p-6 border border-line/80 shadow-xs hover:shadow-md hover:border-sky-200 transition-all duration-200 flex flex-col justify-between group">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-sky-100 text-brand flex items-center justify-center group-hover:scale-105 group-hover:bg-sky-600 group-hover:text-white transition-all duration-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-ink">Atendimento Humanizado</h3>
                        <p class="text-xs sm:text-sm text-ink-muted leading-relaxed">
                            Cuidado individualizado com acolhimento, escuta atenta e respeito integral a cada paciente desde a recepção.
                        </p>
                    </div>
                </div>

                {{-- Card 2: Corpo Clínico Especializado --}}
                <div class="bg-gradient-to-b from-surface to-sky-50/40 rounded-2xl p-6 border border-line/80 shadow-xs hover:shadow-md hover:border-sky-200 transition-all duration-200 flex flex-col justify-between group">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-sky-100 text-brand flex items-center justify-center group-hover:scale-105 group-hover:bg-sky-600 group-hover:text-white transition-all duration-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-ink">Corpo Clínico Dedicado</h3>
                        <p class="text-xs sm:text-sm text-ink-muted leading-relaxed">
                            Especialistas capacitados e experientes em constante aprimoramento para diagnósticos precisos e tratamentos seguros.
                        </p>
                    </div>
                </div>

                {{-- Card 3: Tecnologia e Diagnóstico --}}
                <div class="bg-gradient-to-b from-surface to-sky-50/40 rounded-2xl p-6 border border-line/80 shadow-xs hover:shadow-md hover:border-sky-200 transition-all duration-200 flex flex-col justify-between group">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-sky-100 text-brand flex items-center justify-center group-hover:scale-105 group-hover:bg-sky-600 group-hover:text-white transition-all duration-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-ink">Tecnologia Diagnóstica</h3>
                        <p class="text-xs sm:text-sm text-ink-muted leading-relaxed">
                            Infraestrutura moderna e exames precisos com laudos ágeis para orientar a melhor conduta médica e preventiva.
                        </p>
                    </div>
                </div>

                {{-- Card 4: Pontualidade e Praticidade --}}
                <div class="bg-gradient-to-b from-surface to-sky-50/40 rounded-2xl p-6 border border-line/80 shadow-xs hover:shadow-md hover:border-sky-200 transition-all duration-200 flex flex-col justify-between group">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-sky-100 text-brand flex items-center justify-center group-hover:scale-105 group-hover:bg-sky-600 group-hover:text-white transition-all duration-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-ink">Agilidade e Pontualidade</h3>
                        <p class="text-xs sm:text-sm text-ink-muted leading-relaxed">
                            Compromisso com o seu tempo: agendamentos otimizados, processos sem burocracia e pontualidade no atendimento.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Chamada para Ação: Botão Agendamento --}}
            <div class="mt-10 sm:mt-12 flex items-center justify-center">
                @if($settings->online_booking_enabled ?? true)
                    <a href="{{ route('agendamento') }}" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-sky-600 hover:bg-sky-700 text-white font-semibold px-8 py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-sm sm:text-base">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Agendamento Online</span>
                    </a>
                @else
                    <a href="{{ $settings->getWhatsappAppointmentUrl() }}" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-8 py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-sm sm:text-base">
                        <x-site.whatsapp-icon class="w-5 h-5 text-white" />
                        <span>Agendar no WhatsApp</span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-b from-sky-50/70 via-surface to-page py-16 lg:py-24 overflow-hidden border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-sky-100/80 text-brand-strong text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                        Atendimento com Agilidade e Respeito
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-ink tracking-tight leading-tight">
                        Cuidado médico integral para <span class="text-brand">você e sua família</span>.
                    </h1>
                    <p class="text-lg text-ink-muted leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        {{ $settings->clinic_slogan ?? (($settings->online_booking_enabled ?? true) ? 'Consultas em diversas especialidades, exames laboratoriais e diagnósticos por imagem com agendamento online rápido e sem filas.' : 'Consultas em diversas especialidades, exames laboratoriais e diagnósticos por imagem com atendimento humanizado e sem filas.') }}
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                        @if($settings->online_booking_enabled ?? true)
                            <a href="{{ route('agendamento') }}" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold px-7 py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Agendar Consulta Online</span>
                            </a>
                        @else
                            <a href="{{ $settings->getWhatsappAppointmentUrl() }}" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-7 py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                                <x-site.whatsapp-icon class="w-5 h-5 text-white" />
                                <span>Agendar Consulta no WhatsApp</span>
                            </a>
                        @endif
                        @if($settings->consultations_enabled ?? true)
                            <a href="{{ route('consultas') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-surface hover:bg-page text-ink border border-line hover:border-line font-semibold px-7 py-3.5 rounded-xl shadow-xs transition-all duration-200">
                                <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                <span>Consultas Médicas</span>
                            </a>
                        @endif
                    </div>

                    {{-- Badges de Confiança --}}
                    <div class="pt-6 border-t border-line/60 grid grid-cols-3 gap-4 text-center lg:text-left">
                        <div>
                            <span class="block text-2xl font-bold text-ink">+20</span>
                            <span class="text-xs text-ink-muted">Especialidades</span>
                        </div>
                        <div>
                            <span class="block text-2xl font-bold text-ink">100%</span>
                            <span class="text-xs text-ink-muted">Agenda em Tempo Real</span>
                        </div>
                        <div>
                            <span class="block text-2xl font-bold text-ink">Zero</span>
                            <span class="text-xs text-ink-muted">Filas de Espera</span>
                        </div>
                    </div>
                </div>

                {{-- Imagem Institucional Hero --}}
                <div class="lg:col-span-5 relative">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-line/80 bg-surface group">
                        <img src="{{ asset('images/hero-clinic.jpg') }}"
                             alt="Atendimento Médico Humanizado na {{ $settings->clinic_name }}"
                             class="w-full h-[380px] sm:h-[420px] object-cover group-hover:scale-105 transition-transform duration-700">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent pointer-events-none"></div>

                        {{-- Selo Flutuante de Confiança / Humanização --}}
                        <div class="absolute bottom-5 left-5 right-5 bg-surface/95 backdrop-blur-md rounded-2xl p-4 shadow-lg border border-white/60 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-xs">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <div class="truncate">
                                    <span class="block text-xs font-bold uppercase tracking-wider text-emerald-600">Medicina Humanizada</span>
                                    <span class="block text-sm font-bold text-ink truncate">Atendimento com Excelência</span>
                                </div>
                            </div>
                            <span class="shrink-0 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Ativo
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Carrossel de Consultas --}}
    @if($settings->consultations_enabled ?? true)
        <x-site.carousel id="carrossel-consultas" eyebrow="Atendimento Clínico" title="Consultas Médicas"
                         :link-href="route('consultas')" link-label="Ver todas as Consultas Médicas" bg="bg-surface">
            @foreach($consultations as $item)
                <x-site.carousel-card :image-path="$item->image_path" placeholder="consulta"
                                      :title="$item->title" :badge="$item->specialty"
                                      :summary="$item->summary ?? 'Atendimento especializado com diagnóstico e plano de tratamento individualizado.'"
                                      :price="$item->price" :original-price="$item->original_price" :benefit-card-price="$item->benefit_card_price" :convenio-price="$item->convenio_price" price-prefix="A partir de"
                                      :show-price="$item->show_price ?? true"
                                      :item-url="url($item->slug)"
                                      cta="Agendar" />
            @endforeach
        </x-site.carousel>
    @endif

    {{-- Carrossel de Exames --}}
    @if($settings->exams_enabled ?? true)
        <x-site.carousel id="carrossel-exames" eyebrow="Diagnóstico Preciso" title="Exames Médicos"
                         :link-href="route('exames')" link-label="Ver todos os Exames Médicos" bg="bg-page">
            @foreach($exams as $item)
                <x-site.carousel-card :image-path="$item->image_path" placeholder="exame"
                                      :title="$item->title" :badge="$item->specialty ?: 'Exame'"
                                      :summary="$item->summary ?? 'Exame realizado com tecnologia de ponta e laudo ágil.'"
                                      :price="$item->price" :original-price="$item->original_price" :benefit-card-price="$item->benefit_card_price" :convenio-price="$item->convenio_price" price-prefix="A partir de"
                                      :show-price="$item->show_price ?? true"
                                      :item-url="url($item->slug)"
                                      cta="Agendar" />
            @endforeach
        </x-site.carousel>
    @endif

    {{-- Carrossel de Terapia --}}
    @if($settings->therapies_enabled ?? true)
        <x-site.carousel id="carrossel-terapias" eyebrow="Reabilitação & Bem-Estar" title="Terapias Especializadas"
                         :link-href="route('terapias')" link-label="Ver todas as Terapias Especializadas" bg="bg-surface">
            @foreach($therapies as $item)
                <x-site.carousel-card :image-path="$item->image_path" placeholder="terapia"
                                      :title="$item->title" :badge="$item->specialty ?? 'Terapia'"
                                      :summary="$item->summary ?? 'Tratamentos especializados com foco na reabilitação integral e qualidade de vida.'"
                                      :price="$item->price" :original-price="$item->original_price" :benefit-card-price="$item->benefit_card_price" :convenio-price="$item->convenio_price" price-prefix="A partir de"
                                      :show-price="$item->show_price ?? true"
                                      :item-url="url($item->slug)"
                                      cta="Agendar" />
            @endforeach
        </x-site.carousel>
    @endif

    {{-- Carrossel de Odontologia --}}
    @if($settings->dentistry_enabled ?? true)
        <x-site.carousel id="carrossel-odontologia" eyebrow="Saúde Bucal" title="Odontologia"
                         :link-href="route('odontologia')" link-label="Ver todos os procedimentos de Odontologia" bg="bg-page">
            @foreach($dentistries as $item)
                <x-site.carousel-card :image-path="$item->image_path" placeholder="odontologia"
                                      :title="$item->title" :badge="$item->specialty ?? 'Odontologia'"
                                      :summary="$item->summary ?? 'Cuidado completo para o seu sorriso com dentistas experientes e tecnologia moderna.'"
                                      :price="$item->price" :original-price="$item->original_price" :benefit-card-price="$item->benefit_card_price" :convenio-price="$item->convenio_price" price-prefix="A partir de"
                                      :show-price="$item->show_price ?? true"
                                      :item-url="url($item->slug)"
                                      cta="Agendar" />
            @endforeach
        </x-site.carousel>
    @endif

    {{-- Carrossel de Combos --}}
    @if($settings->combos_enabled ?? true)
        <x-site.carousel id="carrossel-combos" eyebrow="Economia & Prevenção" title="Combos Promocionais"
                         :link-href="route('combos')" link-label="Ver todos os Combos Promocionais" bg="bg-surface">
            @foreach($combos as $item)
                <x-site.carousel-card :image-path="$item->image_path" placeholder="combo"
                                      :title="$item->title" :badge="$item->specialty ?: 'Combo'"
                                      :summary="$item->summary ?? 'Pacote completo com consultas e exames em valor promocional.'"
                                      :price="$item->price" :original-price="$item->original_price" :benefit-card-price="$item->benefit_card_price" :convenio-price="$item->convenio_price"
                                      :show-price="$item->show_price ?? true"
                                      :item-url="url($item->slug)"
                                      cta="Agendar combo" />
            @endforeach
        </x-site.carousel>
    @endif

    {{-- Seção do Cartão de Benefícios / Clube (Opcional) --}}
    @if($settings->benefit_card_enabled ?? true)
        <section class="py-16 bg-gradient-to-br from-slate-900 via-slate-800 to-sky-950 text-white relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-7 space-y-6">
                        @if($settings->benefit_card_logo_path)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . ltrim($settings->benefit_card_logo_path, '/')) }}"
                                     alt="{{ $settings->benefit_card_title }}"
                                     class="h-12 sm:h-14 w-auto max-w-[220px] object-contain">
                            </div>
                        @endif
                        <span class="inline-block bg-accent/20 text-accent border border-accent/30 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                            Economize na sua Saúde
                        </span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                            Conheça o {{ $settings->benefit_card_title }} da {{ $settings->clinic_name }}.
                        </h2>
                        <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                            Descontos exclusivos de até 50% em consultas médicas e exames laboratoriais na rede própria da clínica. Sem limite de idade, sem carência para início do uso e sem mensalidades abusivas.
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-slate-200 pt-2">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Sem Carência — Use no mesmo dia
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Planos Individual e Familiar
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Agendamento prioritário
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                WhatsApp exclusivo para marcações
                            </div>
                        </div>
                        <div class="pt-4 flex flex-wrap gap-4">
                            <a href="{{ route('cartao-de-beneficios') }}" class="inline-flex items-center justify-center gap-2 bg-accent hover:bg-accent/90 text-on-accent font-bold text-sm px-7 py-3.5 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                                <svg class="w-5 h-5 text-ink" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <span>Quero Saber Mais</span>
                            </a>
                            @if($settings->whatsapp)
                                @php $cleanPhone = preg_replace('/[^0-9]/', '', $settings->whatsapp); @endphp
                                <a href="https://wa.me/55{{ $cleanPhone }}?text={{ urlencode('Olá! Gostaria de informações sobre o ' . $settings->benefit_card_title . '.') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white font-semibold text-sm px-7 py-3.5 rounded-xl border border-white/20 transition-all duration-200">
                                    <x-site.whatsapp-icon class="w-5 h-5 text-emerald-400" />
                                    <span>Contratar pelo WhatsApp</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Card visual ou foto real do cartão --}}
                    <div class="lg:col-span-5 flex justify-center">
                        @if($settings->benefit_card_image_path)
                            <div class="w-full max-w-md transform hover:-translate-y-1 transition-transform">
                                <img src="{{ asset('storage/' . ltrim($settings->benefit_card_image_path, '/')) }}"
                                     alt="{{ $settings->benefit_card_title }}"
                                     class="w-full h-auto rounded-3xl shadow-2xl object-contain">
                            </div>
                        @else
                            <div class="w-full max-w-sm rounded-3xl p-8 bg-gradient-to-tr from-sky-600 to-sky-400 text-white shadow-2xl relative border border-sky-300/30 overflow-hidden transform hover:-translate-y-1 transition-transform">
                                <div class="flex justify-between items-start mb-12 gap-4">
                                    <div>
                                        <span class="text-xs uppercase tracking-widest text-sky-100 font-semibold">{{ $settings->benefit_card_title }}</span>
                                        <h3 class="text-xl font-bold">{{ $settings->clinic_name }}</h3>
                                    </div>
                                    @if($settings->benefit_card_logo_path)
                                        <img src="{{ asset('storage/' . ltrim($settings->benefit_card_logo_path, '/')) }}"
                                             alt="{{ $settings->benefit_card_title }}"
                                             class="h-10 w-auto max-w-[110px] object-contain bg-surface/95 px-2.5 py-1.5 rounded-xl shadow-xs">
                                    @else
                                        <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center font-bold">
                                            +
                                        </div>
                                    @endif
                                </div>
                                <div class="space-y-1 mb-8">
                                    <span class="text-[10px] uppercase tracking-wider text-sky-100 block">Titular Autorizado</span>
                                    <span class="text-lg font-mono tracking-wider">MARIA DE SOUZA</span>
                                </div>
                                <div class="flex justify-between items-end border-t border-white/20 pt-4 text-xs text-sky-100">
                                    <span>Válido em toda a rede</span>
                                    <span class="font-bold text-white">SEM CARÊNCIA</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Carrossel de Depoimentos de Pacientes --}}
    @if(isset($testimonials) && $testimonials->isNotEmpty())
        <x-site.carousel id="carrossel-depoimentos" eyebrow="Avaliações & Experiências" title="O que dizem os nossos pacientes" bg="bg-page">
            @foreach($testimonials as $depoimento)
                <div data-card
                     class="snap-start shrink-0 w-[85%] sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] bg-surface rounded-2xl p-6 sm:p-7 border border-line/80 shadow-xs hover:shadow-md transition-all duration-300 flex flex-col justify-between self-stretch">
                    <div>
                        {{-- Estrelas --}}
                        <div class="flex items-center gap-1 text-accent mb-4" aria-label="Avaliação: {{ $depoimento->rating ?? 5 }} de 5 estrelas">
                            @for($i = 0; $i < ($depoimento->rating ?? 5); $i++)
                                <svg class="w-4 h-4 fill-current text-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-xs sm:text-sm text-ink leading-relaxed italic mb-6">
                            "{{ $depoimento->content }}"
                        </p>
                    </div>
                    <div class="border-t border-line pt-4 flex items-center gap-3.5">
                        @if($depoimento->author_photo)
                            <img src="{{ asset('storage/' . ltrim($depoimento->author_photo, '/')) }}"
                                 alt="{{ $depoimento->author_name }}"
                                 loading="lazy"
                                 class="w-11 h-11 rounded-full object-cover shrink-0 border border-line shadow-2xs">
                        @else
                            <div class="w-11 h-11 rounded-full bg-surface-muted border border-line shrink-0 flex items-center justify-center font-bold text-sm text-brand">
                                {{ Str::upper(mb_substr($depoimento->author_name, 0, 2)) }}
                            </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <span class="font-bold text-sm text-ink block truncate">{{ $depoimento->author_name }}</span>
                            <span class="text-xs text-ink-muted block truncate">{{ $depoimento->author_subtitle ?? 'Paciente' }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </x-site.carousel>
    @endif

    {{-- Convênios Atendidos --}}
    @if(($settings->convenios_enabled ?? true) && isset($convenios) && $convenios->isNotEmpty())
        <section id="convenios" class="py-16 bg-surface border-t border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12">
                    <span class="text-xs font-bold text-brand uppercase tracking-widest">Planos & Rede Credenciada</span>
                    <h2 class="text-3xl font-extrabold text-ink mt-1">Convênios Atendidos</h2>
                    <p class="text-sm text-ink-muted mt-2">
                        Atendemos as principais operadoras de saúde e planos do país com agilidade e cobertura completa para você e sua família.
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6 items-center">
                    @foreach($convenios as $convenio)
                        <div class="bg-page hover:bg-surface border border-line/80 hover:border-sky-300 rounded-2xl p-5 flex items-center justify-center text-center shadow-xs hover:shadow-md transition-all duration-300 group aspect-[3/1.8]">
                            @if($convenio->website_url)
                                <a href="{{ $convenio->website_url }}" target="_blank" rel="noopener noreferrer" class="w-full h-full flex items-center justify-center p-2" title="{{ $convenio->name }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center p-2">
                            @endif

                            @if($convenio->logo_path)
                                <img src="{{ asset('storage/' . ltrim($convenio->logo_path, '/')) }}"
                                     alt="{{ $convenio->name }}"
                                     loading="lazy"
                                     class="max-h-12 max-w-full object-contain filter grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-300">
                            @else
                                <span class="font-bold text-sm text-ink group-hover:text-brand transition-colors">{{ $convenio->name }}</span>
                            @endif

                            @if($convenio->website_url)
                                </a>
                            @else
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- Aviso sobre Reembolso e Planos Não Listados --}}
                <div class="mt-12 bg-gradient-to-r from-sky-50 via-sky-50/50 to-page border border-sky-100 rounded-3xl p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="space-y-1 text-center md:text-left">
                        <h3 class="text-base font-bold text-ink flex items-center justify-center md:justify-start gap-2">
                            <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Não encontrou seu plano de saúde na lista?
                        </h3>
                        <p class="text-xs sm:text-sm text-ink-muted max-w-2xl">
                            Emitimos nota fiscal detalhada e documentação médica completa para você solicitar <strong>reembolso</strong> junto à sua operadora, além de valores acessíveis no particular.
                        </p>
                    </div>
                    @if($settings->whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings->whatsapp) }}?text={{ urlencode('Olá, gostaria de saber se a clínica atende meu convênio.') }}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs sm:text-sm px-6 py-3 rounded-xl shadow-xs hover:shadow-md transition-all duration-200 shrink-0">
                            <x-site.whatsapp-icon class="w-4 h-4 text-white" />
                            <span>Consultar Cobertura</span>
                        </a>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if(($hasUnits ?? false) && isset($activeUnits) && $activeUnits->isNotEmpty())
        {{-- Chamada para Conhecer as Unidades --}}
        <section id="unidades" class="py-16 sm:py-20 bg-page/80 border-t border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative bg-surface rounded-3xl border border-line/90 shadow-sm overflow-hidden p-8 sm:p-12 lg:p-16">
                    {{-- Detalhe decorativo sutil de fundo com a cor da marca --}}
                    <div class="absolute top-0 right-0 w-96 h-96 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none opacity-30"
                         style="background: radial-gradient(circle, color-mix(in srgb, var(--brand-primary, #058a3c) 30%, transparent) 0%, transparent 70%);"></div>

                    <div class="relative z-10 max-w-3xl mx-auto text-center space-y-6">
                        <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider px-3.5 py-1.5 rounded-full"
                              style="background-color: color-mix(in srgb, var(--brand-primary, #058a3c) 12%, white); color: var(--brand-primary, #058a3c);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <span>Estrutura & Endereços</span>
                        </span>

                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-ink tracking-tight leading-tight">
                            Conheça Nossas Unidades de Atendimento
                        </h2>

                        <p class="text-sm sm:text-base text-ink-muted leading-relaxed font-normal max-w-2xl mx-auto">
                            A {{ $settings->clinic_name }} conta com consultórios modernos, equipamentos de alta precisão e equipe qualificada distribuída em pontos estratégicos para cuidar de você e da sua família com excelência e comodidade.
                        </p>

                        {{-- Lista das Unidades Ativas em Badges --}}
                        <div class="pt-2 flex flex-wrap items-center justify-center gap-2 sm:gap-3">
                            @foreach($activeUnits as $u)
                                <a href="{{ $u->public_url }}"
                                   class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold bg-page hover:bg-surface text-ink hover:text-ink px-4 py-2 rounded-xl border border-line hover:border-line shadow-2xs hover:shadow-xs transition-all duration-200">
                                    <svg class="w-4 h-4 text-brand shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>{{ $u->name }}</span>
                                    @if($u->is_headquarters)
                                        <span class="text-[10px] uppercase font-bold tracking-wider bg-accent-soft text-accent-ink px-2 py-0.5 rounded-md">Matriz</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>

                        {{-- Botão de Chamada para a Página de Unidades --}}
                        <div class="pt-4 flex flex-wrap items-center justify-center gap-4">
                            <a href="{{ route('unidades') }}"
                               class="inline-flex items-center justify-center gap-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold text-sm sm:text-base px-8 py-4 rounded-xl shadow-md hover:shadow-lg transition-all duration-200"
                               style="background-color: var(--brand-primary, #058a3c);">
                                <span>Conhecer todas as unidades</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
