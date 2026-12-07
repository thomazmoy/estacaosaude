@extends('layouts.site')

@section('meta_title', 'Nossas Unidades | ' . $settings->clinic_name)
@section('meta_description', 'Conheça as unidades da ' . $settings->clinic_name . '. Infraestrutura moderna, consultórios completos e equipe especializada perto de você.')

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-b from-sky-50 via-surface to-page/50 py-12 lg:py-16 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-ink-muted mb-6 font-medium">
                <a href="{{ route('home') }}" class="hover:text-brand transition-colors">Início</a>
                <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-ink font-semibold">Nossas Unidades</span>
            </nav>

            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-1.5 bg-sky-100/90 text-brand-strong text-xs font-bold px-3 py-1.5 rounded-full mb-3 uppercase tracking-wider">
                    <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Rede de Atendimento</span>
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-ink tracking-tight leading-tight mb-4">
                    Nossas Unidades
                </h1>
                <p class="text-base sm:text-lg text-ink-muted leading-relaxed font-normal">
                    Estruturas modernas, consultórios equipados e atendimento humanizado distribuídos em pontos estratégicos para cuidar de você e da sua família com excelência e comodidade.
                </p>
            </div>
        </div>
    </section>

    {{-- Grid de Unidades --}}
    <section class="py-14 lg:py-20 bg-page/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($units as $unit)
                    @php
                        $cleanPhone = $unit->clean_phone;
                        $cleanWhatsapp = $unit->clean_whatsapp;
                        $bookingUrl = ($settings->online_booking_enabled ?? true)
                            ? route('agendamento', ['unidade' => $unit->slug])
                            : ($cleanWhatsapp ? "https://wa.me/55{$cleanWhatsapp}?text=" . urlencode("Olá! Gostaria de agendar um atendimento na " . $unit->name . ".") : $settings->getWhatsappAppointmentUrl(unitName: $unit->name));
                    @endphp

                    <article class="bg-surface rounded-3xl border border-line/90 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col overflow-hidden group">
                        {{-- Imagem da Unidade --}}
                        <div class="relative h-56 bg-surface-muted overflow-hidden shrink-0">
                            @if($unit->image_path)
                                <img src="{{ asset('storage/' . ltrim($unit->image_path, '/')) }}"
                                     alt="{{ $unit->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-white p-6 text-center"
                                     style="background: linear-gradient(135deg, var(--brand-primary, #058a3c) 0%, var(--brand-secondary, #202020) 100%);">
                                    <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-xs flex items-center justify-center mb-3">
                                        <svg class="w-7 h-7 text-sky-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    </div>
                                    <span class="text-xs uppercase tracking-widest text-sky-200 font-bold">Unidade Clínica</span>
                                    <span class="text-lg font-bold mt-1">{{ $unit->name }}</span>
                                </div>
                            @endif

                            {{-- Badges --}}
                            <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                                @if($unit->is_headquarters)
                                    <span class="bg-amber-500 text-white text-[11px] font-black uppercase tracking-wider px-3 py-1 rounded-full shadow-md flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        Matriz Principal
                                    </span>
                                @else
                                    <span class="bg-sky-600 text-white text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full shadow-md">
                                        Filial
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Conteúdo do Card --}}
                        <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between space-y-6">
                            <div class="space-y-4">
                                <div>
                                    <h2 class="text-xl sm:text-2xl font-bold text-ink group-hover:text-brand transition-colors">
                                        <a href="{{ $unit->public_url }}">{{ $unit->name }}</a>
                                    </h2>
                                    @if($unit->summary)
                                        <p class="text-xs sm:text-sm text-ink-muted mt-2 line-clamp-2 leading-relaxed">
                                            {{ $unit->summary }}
                                        </p>
                                    @endif
                                </div>

                                {{-- Informações de Endereço e Horários --}}
                                <div class="space-y-2.5 pt-2 border-t border-line text-xs text-ink-muted">
                                    @if($unit->address_full)
                                        <div class="flex items-start gap-2.5">
                                            <svg class="w-4 h-4 text-brand shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span class="leading-relaxed">{{ $unit->address_full }}</span>
                                        </div>
                                    @endif

                                    @if($unit->opening_hours)
                                        <div class="flex items-start gap-2.5">
                                            <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span class="leading-relaxed text-ink-muted">{{ Str::limit(str_replace(["\r\n", "\n"], ' • ', $unit->opening_hours), 80) }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Ações e Botões --}}
                            <div class="space-y-2.5 pt-4 border-t border-line">
                                <a href="{{ $unit->public_url }}"
                                   class="w-full inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-xs sm:text-sm py-3 px-4 rounded-xl shadow-xs hover:shadow-md transition-all duration-200">
                                    <span>Conhecer Unidade</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>

                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ $bookingUrl }}"
                                       {{ ! ($settings->online_booking_enabled ?? true) ? 'target="_blank" rel="noopener noreferrer"' : '' }}
                                       class="inline-flex items-center justify-center gap-1.5 bg-sky-50 hover:bg-sky-100 text-brand-strong font-semibold text-xs py-2.5 px-3 rounded-xl border border-sky-200/80 transition-colors">
                                        <svg class="w-3.5 h-3.5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>Agendar</span>
                                    </a>

                                    @if($unit->maps_url)
                                        <a href="{{ $unit->maps_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center justify-center gap-1.5 bg-surface-muted hover:bg-line text-ink font-semibold text-xs py-2.5 px-3 rounded-xl transition-colors">
                                            <svg class="w-3.5 h-3.5 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>Como Chegar</span>
                                        </a>
                                    @elseif($cleanWhatsapp)
                                        <a href="https://wa.me/55{{ $cleanWhatsapp }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center justify-center gap-1.5 bg-surface-muted hover:bg-line text-ink font-semibold text-xs py-2.5 px-3 rounded-xl transition-colors">
                                            <x-site.whatsapp-icon class="w-3.5 h-3.5 text-emerald-600" />
                                            <span>WhatsApp</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Banner Institucional de Infraestrutura Integrada --}}
    <section class="py-16 bg-surface border-t border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl p-8 sm:p-12 text-white relative overflow-hidden shadow-xl"
                 style="background: linear-gradient(135deg, var(--brand-primary, #058a3c) 0%, var(--brand-secondary, #202020) 100%);">
                <div class="relative z-10 max-w-2xl space-y-4">
                    <span class="inline-flex items-center gap-2 bg-white/15 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                        Prontuário Unificado
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Seus dados e exames conectados em qualquer unidade
                    </h2>
                    <p class="text-sm sm:text-base text-slate-200 leading-relaxed font-normal">
                        Você pode ser atendido em qualquer uma das nossas unidades sem perder seu histórico clínico. Nossos médicos têm acesso seguro aos seus exames anteriores e laudos de forma integrada.
                    </p>
                    <div class="pt-4 flex flex-wrap gap-4">
                        @if($settings->online_booking_enabled ?? true)
                            <a href="{{ route('agendamento') }}"
                               class="inline-flex items-center gap-2 bg-surface hover:bg-surface-muted font-bold text-xs sm:text-sm px-6 py-3 rounded-xl shadow-lg transition-colors"
                               style="color: var(--brand-primary, #058a3c);">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Agendar Consulta Online</span>
                            </a>
                        @endif
                        <a href="{{ route('contato') }}" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white font-semibold text-xs sm:text-sm px-6 py-3 rounded-xl transition-colors">
                            <span>Fale com Nossa Recepção</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Ícone de fundo decorativo --}}
                <div class="absolute right-0 bottom-0 translate-x-12 translate-y-12 text-white/5 pointer-events-none hidden lg:block">
                    <svg class="w-96 h-96" fill="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
        </div>
    </section>
@endsection
