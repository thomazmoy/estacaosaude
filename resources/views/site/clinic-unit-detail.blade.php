@extends('layouts.site')

@section('meta_title', $model->meta_title ?: ($model->name . ' | Unidades | ' . $settings->clinic_name))
@section('meta_description', $model->meta_description ?: ($model->summary ?: 'Conheça a ' . $model->name . ' da ' . $settings->clinic_name . '. Consultórios modernos, equipe médica qualificada e agendamento fácil.'))
@section('meta_robots', $model->noindex ? 'noindex, nofollow' : 'index, follow')

@section('content')
    @php
        $cleanPhone = $model->clean_phone;
        $cleanWhatsapp = $model->clean_whatsapp;
        $bookingUrl = ($settings->online_booking_enabled ?? true)
            ? route('agendamento', ['unidade' => $model->slug])
            : ($cleanWhatsapp ? "https://wa.me/55{$cleanWhatsapp}?text=" . urlencode("Olá! Gostaria de agendar um atendimento na " . $model->name . ".") : $settings->getWhatsappAppointmentUrl(unitName: $model->name));

        $whatsappUrl = $cleanWhatsapp
            ? "https://wa.me/55{$cleanWhatsapp}?text=" . urlencode("Olá! Gostaria de tirar dúvidas sobre a " . $model->name . " da " . $settings->clinic_name . ".")
            : ($settings->whatsapp ? "https://wa.me/55" . preg_replace('/[^0-9]/', '', $settings->whatsapp) . "?text=" . urlencode("Olá! Gostaria de falar sobre a " . $model->name . ".") : null);

        $ogImage = $model->og_image
            ? asset('storage/' . ltrim($model->og_image, '/'))
            : ($model->image_path ? asset('storage/' . ltrim($model->image_path, '/')) : null);
    @endphp

    {{-- Schema.org JSON-LD para SEO Local e Google Meu Negócio --}}
    @push('head')
        <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@@type": "MedicalClinic",
            "name": "{{ $settings->clinic_name }} - {{ $model->name }}",
            "description": "{{ $model->summary ?: ($settings->clinic_name . ' - ' . $model->name) }}",
            "url": "{{ $model->public_url }}",
            @if($ogImage)
            "image": "{{ $ogImage }}",
            @endif
            @if($model->phone)
            "telephone": "{{ $model->phone }}",
            @endif
            @if($model->address_full)
            "address": {
                "@@type": "PostalAddress",
                "streetAddress": "{{ $model->address_full }}",
                "addressCountry": "BR"
            },
            @endif
            @if($model->maps_url)
            "hasMap": "{{ $model->maps_url }}",
            @endif
            @if($model->opening_hours)
            "openingHours": "{{ str_replace(["\r\n", "\n"], ', ', $model->opening_hours) }}",
            @endif
            "medicalSpecialty": {!! json_encode($professionals->pluck('specialty')->filter()->unique()->values()->all(), JSON_UNESCAPED_UNICODE) !!}
        }
        </script>
    @endpush

    {{-- Hero Section / Landing Page Header --}}
    <section class="relative bg-gradient-to-b from-sky-50 via-surface to-page/60 pt-8 pb-14 lg:py-16 border-b border-line overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs text-ink-muted mb-6 font-medium">
                <a href="{{ route('home') }}" class="hover:text-brand transition-colors">Início</a>
                <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('unidades') }}" class="hover:text-brand transition-colors">Nossas Unidades</a>
                <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-ink font-semibold truncate">{{ $model->name }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                {{-- Coluna de Texto e CTAs --}}
                <div class="lg:col-span-7 space-y-5">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($model->is_headquarters)
                            <span class="bg-amber-500 text-white text-xs font-black uppercase tracking-wider px-3 py-1 rounded-full shadow-sm flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                Matriz Principal
                            </span>
                        @else
                            <span class="bg-sky-600 text-white text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">
                                Unidade de Atendimento
                            </span>
                        @endif
                        <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Atendimento Ativo
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-ink tracking-tight leading-tight">
                        {{ $model->name }}
                    </h1>

                    @if($model->summary)
                        <p class="text-base sm:text-lg text-ink-muted leading-relaxed font-normal">
                            {{ $model->summary }}
                        </p>
                    @else
                        <p class="text-base sm:text-lg text-ink-muted leading-relaxed font-normal">
                            Instalações modernas com consultórios climatizados, equipamentos de alta precisão e corpo clínico qualificado pronto para oferecer o melhor cuidado à sua saúde.
                        </p>
                    @endif

                    {{-- Botões Principais de Conversão --}}
                    <div class="pt-3 flex flex-wrap items-center gap-3">
                        <a href="{{ $bookingUrl }}"
                           {{ ! ($settings->online_booking_enabled ?? true) ? 'target="_blank" rel="noopener noreferrer"' : '' }}
                           class="inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-xs sm:text-sm px-5 py-3 rounded-xl shadow-xs hover:shadow-md transition-all whitespace-nowrap"
                           style="background-color: var(--brand-primary, #058a3c);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Agendar Nesta Unidade</span>
                        </a>

                        @if($whatsappUrl)
                            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-2 bg-surface hover:bg-emerald-50 text-ink hover:text-emerald-700 font-semibold text-xs sm:text-sm px-5 py-3 rounded-xl border border-line shadow-2xs hover:border-emerald-300 transition-all whitespace-nowrap">
                                <x-site.whatsapp-icon class="w-4 h-4 text-emerald-600" />
                                <span>Contato Via WhatsApp</span>
                            </a>
                        @endif

                        @if($model->maps_url)
                            <a href="#como-chegar"
                               class="inline-flex items-center justify-center gap-1.5 bg-surface-muted hover:bg-line text-ink font-semibold text-xs sm:text-sm px-4 py-3 rounded-xl transition-colors whitespace-nowrap">
                                <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Como Chegar &darr;</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Coluna da Imagem Principal / Fachada --}}
                <div class="lg:col-span-5">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white bg-surface-muted group">
                        @if($model->image_path)
                            <img src="{{ asset('storage/' . ltrim($model->image_path, '/')) }}"
                                 alt="{{ $model->name }}"
                                 class="w-full h-[320px] sm:h-[380px] object-cover group-hover:scale-102 transition-transform duration-500">
                        @else
                            <div class="w-full h-[320px] sm:h-[380px] flex flex-col items-center justify-center text-white p-8 text-center"
                                 style="background: linear-gradient(135deg, var(--brand-primary, #058a3c) 0%, var(--brand-secondary, #202020) 100%);">
                                <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-xs flex items-center justify-center mb-3 border border-white/20">
                                    <svg class="w-8 h-8 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <span class="text-xs uppercase tracking-widest text-white/80 font-bold">{{ $settings->clinic_name }}</span>
                                <span class="text-2xl font-bold mt-1 text-white">{{ $model->name }}</span>
                                <span class="text-xs text-white/90 mt-2 max-w-xs leading-relaxed">{{ $model->address_full }}</span>
                            </div>
                        @endif

                        <div class="absolute bottom-4 left-4 right-4 bg-slate-900/80 backdrop-blur-md rounded-2xl p-4 text-white text-xs flex items-center justify-between">
                            <div>
                                <span class="text-slate-300 block text-[11px] uppercase tracking-wider">Unidade Clínica</span>
                                <span class="font-bold text-white text-sm">{{ $model->name }}</span>
                            </div>
                            @if($model->is_headquarters)
                                <span class="bg-amber-500 text-white font-bold px-2.5 py-1 rounded-lg text-[11px]">
                                    Matriz
                                </span>
                            @else
                                <span class="text-white font-bold px-2.5 py-1 rounded-lg text-[11px]" style="background-color: var(--brand-primary, #058a3c);">
                                    Filial
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Barra de Informações Rápidas e Contato --}}
    <section class="bg-surface border-b border-line py-6 sm:py-8 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Localização --}}
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-page border border-line">
                    <div class="w-12 h-12 rounded-xl bg-sky-100 text-brand flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[11px] uppercase font-bold text-ink-muted block tracking-wider">Endereço</span>
                        <p class="text-xs sm:text-sm font-semibold text-ink leading-snug mt-0.5">
                            {{ $model->address_full ?: 'Endereço disponível na recepção' }}
                        </p>
                        @if($model->maps_url)
                            <a href="{{ $model->maps_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-brand hover:underline inline-flex items-center gap-1 mt-1.5">
                                <span>Abrir no Google Maps</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Horários --}}
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-page border border-line">
                    <div class="w-12 h-12 rounded-xl bg-sky-100 text-brand flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <span class="text-[11px] uppercase font-bold text-ink-muted block tracking-wider">Funcionamento</span>
                        <div class="text-xs sm:text-sm font-semibold text-ink leading-relaxed mt-0.5">
                            {!! nl2br(e($model->opening_hours ?: "Segunda a Sexta: 07h às 19h\nSábado: 07h às 13h")) !!}
                        </div>
                    </div>
                </div>

                {{-- Contato Direto --}}
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-page border border-line">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <span class="text-[11px] uppercase font-bold text-ink-muted block tracking-wider">Canais da Unidade</span>
                        <div class="mt-1 space-y-1 text-xs sm:text-sm">
                            @if($model->phone)
                                <a href="tel:{{ $cleanPhone }}" class="font-bold text-ink hover:text-brand block">
                                    Tel: {{ $model->phone }}
                                </a>
                            @endif
                            @if($model->whatsapp)
                                <a href="https://wa.me/55{{ $cleanWhatsapp }}" target="_blank" rel="noopener noreferrer" class="font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1.5">
                                    <x-site.whatsapp-icon class="w-3.5 h-3.5 text-emerald-600" />
                                    <span>WhatsApp: {{ $model->whatsapp }}</span>
                                </a>
                            @endif
                            @if($model->email)
                                <a href="mailto:{{ $model->email }}" class="text-ink-muted hover:underline block text-xs truncate">
                                    {{ $model->email }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Seção de Infraestrutura & Diferenciais da Unidade --}}
    @if(!empty($model->features) && is_array($model->features))
        <section class="py-14 bg-surface border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Comodidade & Excelência</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">Diferenciais e Infraestrutura</h2>
                    <p class="text-sm text-ink-muted mt-2">Tudo pensado para que seu atendimento seja confortável, seguro e ágil.</p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach($model->features as $feature)
                        <div class="flex items-center gap-3 p-4 rounded-2xl bg-page border border-line/80 hover:bg-sky-50/50 hover:border-sky-200 transition-colors">
                            <div class="w-8 h-8 rounded-lg bg-sky-100 text-brand-strong flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="text-xs sm:text-sm font-semibold text-ink">{{ $feature }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Seção de Descrição Rica da Unidade --}}
    @if($model->description)
        <section class="py-16 bg-page/50 border-b border-line">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-surface rounded-3xl p-8 sm:p-12 border border-line/80 shadow-sm space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-line">
                        <div class="w-10 h-10 rounded-xl bg-sky-100 text-brand flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-ink">Sobre a {{ $model->name }}</h2>
                            <p class="text-xs text-ink-muted">Conheça nossa estrutura e padrão de atendimento.</p>
                        </div>
                    </div>

                    <div class="rich-text-content prose prose-slate max-w-none text-ink leading-relaxed text-sm sm:text-base">
                        {!! $model->description !!}
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Galeria de Fotos da Unidade --}}
    @if(!empty($model->gallery) && is_array($model->gallery))
        <section class="py-16 bg-surface border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Estrutura Física</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">Galeria de Fotos</h2>
                    <p class="text-sm text-ink-muted mt-2">Veja os espaços, recepção e consultórios preparados para receber você.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($model->gallery as $photo)
                        <div class="group relative rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 h-64 bg-surface-muted">
                            <img src="{{ asset('storage/' . ltrim($photo, '/')) }}"
                                 alt="Foto da {{ $model->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                                <span class="text-white text-xs font-semibold">{{ $model->name }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Localização & Como Chegar --}}
    <section id="como-chegar" class="py-16 bg-surface border-b border-line scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-page border border-line/90 rounded-3xl p-6 sm:p-10">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-8">
                    <div>
                        <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-1">Como Chegar</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">Localização da {{ $model->name }}</h2>
                        <p class="text-xs sm:text-sm text-ink-muted mt-1 max-w-xl">
                            {{ $model->address_full ?: $settings->formatted_address }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <a href="{{ $model->uber_ride_url }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 bg-slate-900 hover:bg-black text-white font-semibold text-xs sm:text-sm py-2.5 px-5 rounded-xl shadow-xs transition-colors"
                           title="Pedir corrida pelo Uber até a {{ $model->name }}">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17h.01M16 17h.01M9 11h6M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11m-14 0h14m-14 0a2 2 0 00-2 2v4a1 1 0 001 1h1a1 1 0 001-1v-1h10v1a1 1 0 001 1h1a1 1 0 001-1v-4a2 2 0 00-2-2"/></svg>
                            <span>Pedir Uber até a Unidade</span>
                        </a>

                        @if($model->address_full)
                            <a href="https://waze.com/ul?q={{ urlencode($model->address_full) }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 bg-line hover:bg-slate-300 text-ink font-semibold text-xs sm:text-sm py-2.5 px-4 rounded-xl transition-colors">
                                <span>Abrir no Waze</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Iframe do Google Maps --}}
                @if(filled($model->maps_iframe))
                    <div class="overflow-hidden rounded-2xl border border-line shadow-sm w-full h-[400px] sm:h-[480px] [&>iframe]:w-full [&>iframe]:h-full [&>iframe]:border-0">
                        {!! $model->maps_iframe !!}
                    </div>
                @elseif(filled($settings->maps_iframe) && $model->is_headquarters)
                    <div class="overflow-hidden rounded-2xl border border-line shadow-sm w-full h-[400px] sm:h-[480px] [&>iframe]:w-full [&>iframe]:h-full [&>iframe]:border-0">
                        {!! $settings->maps_iframe !!}
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-line p-10 text-center bg-surface space-y-3">
                        <svg class="w-10 h-10 text-slate-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <p class="text-sm font-semibold text-ink">Endereço completo para o seu navegador GPS:</p>
                        <p class="text-sm text-ink-muted max-w-md mx-auto">{{ $model->address_full ?: 'Entre em contato com nossa equipe para coordenadas e orientações.' }}</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Banner CTA Final de Conversão --}}
    <section class="py-14 sm:py-16 text-white relative overflow-hidden"
             style="background: linear-gradient(135deg, var(--brand-primary, #058a3c) 0%, var(--brand-secondary, #202020) 100%);">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5 relative z-10">
            <span class="inline-flex items-center gap-1.5 bg-white/15 border border-white/20 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                Atendimento Imediato
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight leading-tight text-white">
                Pronto para agendar na {{ $model->name }}?
            </h2>
            <p class="text-xs sm:text-sm text-slate-200 max-w-xl mx-auto font-normal leading-relaxed">
                Escolha a melhor data e horário para a sua consulta ou exame com total praticidade e segurança.
            </p>
            <div class="pt-3 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ $bookingUrl }}"
                   {{ ! ($settings->online_booking_enabled ?? true) ? 'target="_blank" rel="noopener noreferrer"' : '' }}
                   class="inline-flex items-center justify-center gap-2 bg-surface hover:bg-surface-muted font-bold text-xs sm:text-sm px-6 py-3 rounded-xl shadow-md transition-all whitespace-nowrap"
                   style="color: var(--brand-primary, #058a3c);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Agendar Agora</span>
                </a>

                @if($whatsappUrl)
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 bg-white/15 hover:bg-white/25 text-white font-semibold text-xs sm:text-sm px-6 py-3 rounded-xl border border-white/20 shadow-xs transition-all whitespace-nowrap">
                        <x-site.whatsapp-icon class="w-4 h-4 text-emerald-400" />
                        <span>Falar no WhatsApp</span>
                    </a>
                @endif
            </div>
        </div>
    </section>
@endsection
