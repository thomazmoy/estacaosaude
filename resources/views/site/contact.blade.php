@extends('layouts.site')

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-surface py-12 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Fale Conosco</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-ink tracking-tight">Canais de Atendimento e Localização</h1>
            <p class="text-base text-ink-muted mt-2 max-w-2xl">
                Estamos prontos para atender você. Tire suas dúvidas, envie sugestões ou venha nos visitar.
            </p>
        </div>
    </section>

    <section class="py-16 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                {{-- Informações de Contato e Mapa --}}
                <div class="lg:col-span-5 space-y-8">
                    <div class="bg-page rounded-3xl p-8 border border-line/80 space-y-6">
                        <h2 class="text-xl font-bold text-ink">Nossos Contatos</h2>

                        @if($settings->phone)
                            @php $cleanPhone = preg_replace('/[^0-9]/', '', $settings->phone); @endphp
                            <div class="flex items-start gap-4">
                                <a href="tel:{{ $cleanPhone }}" class="w-10 h-10 rounded-xl bg-sky-100 text-brand flex items-center justify-center shrink-0 hover:bg-sky-200 transition-colors" aria-label="Ligar para {{ $settings->phone }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </a>
                                <div>
                                    <span class="text-xs text-ink-muted block uppercase">Telefone Fixo</span>
                                    <a href="tel:{{ $cleanPhone }}" class="text-sm font-bold text-brand hover:underline">
                                        {{ $settings->phone }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if($settings->whatsapp)
                            @php $cleanWhatsApp = preg_replace('/[^0-9]/', '', $settings->whatsapp); @endphp
                            <div class="flex items-start gap-4">
                                <a href="https://wa.me/55{{ $cleanWhatsApp }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 hover:bg-emerald-200 transition-colors" aria-label="Conversar no WhatsApp">
                                    <x-site.whatsapp-icon class="w-5 h-5 text-emerald-600" />
                                </a>
                                <div>
                                    <span class="text-xs text-ink-muted block uppercase">WhatsApp Oficial</span>
                                    <a href="https://wa.me/55{{ $cleanWhatsApp }}" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-emerald-600 hover:underline">
                                        {{ $settings->whatsapp }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if($settings->email)
                            <div class="flex items-start gap-4">
                                <a href="mailto:{{ $settings->email }}" class="w-10 h-10 rounded-xl bg-line text-ink flex items-center justify-center shrink-0 hover:bg-slate-300 transition-colors" aria-label="Enviar e-mail para {{ $settings->email }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </a>
                                <div>
                                    <span class="text-xs text-ink-muted block uppercase">E-mail</span>
                                    <a href="mailto:{{ $settings->email }}" class="text-sm font-bold text-brand hover:underline">
                                        {{ $settings->email }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        @php
                            $headquarters = ($activeUnits ?? collect())->firstWhere('is_headquarters', true);
                            $matrizAddress = $headquarters?->address_full ?: $settings->formatted_address;
                            $matrizMapsUrl = $headquarters?->maps_url ?: $settings->maps_url;
                        @endphp

                        @if($matrizAddress)
                            <div class="flex items-start gap-4 pt-4 border-t border-line">
                                @if($matrizMapsUrl)
                                    <a href="{{ $matrizMapsUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-xl bg-sky-100 text-brand flex items-center justify-center shrink-0 hover:bg-sky-200 transition-colors" aria-label="Abrir endereço da matriz no Google Maps">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </a>
                                @else
                                    <div class="w-10 h-10 rounded-xl bg-sky-100 text-brand flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </div>
                                @endif
                                <div>
                                    <span class="text-xs text-ink-muted block uppercase font-semibold">Endereço da Matriz</span>
                                    <span class="text-xs text-ink leading-relaxed block mt-0.5">
                                        {{ $matrizAddress }}
                                    </span>
                                    @if($matrizMapsUrl)
                                        <a href="{{ $matrizMapsUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand hover:text-brand-strong mt-2">
                                            <span>Abrir no Google Maps</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Formulário de Envio de Mensagem --}}
                <div class="lg:col-span-7">
                    <div class="bg-surface border border-line rounded-3xl p-8 sm:p-10 shadow-sm">
                        <h2 class="text-2xl font-bold text-ink mb-2">Envie uma Mensagem</h2>
                        <p class="text-xs text-ink-muted mb-6">Nossa equipe retornará no seu e-mail ou telefone o mais breve possível.</p>

                        @if($errors->any())
                            <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 mb-6 text-xs">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contato.submit') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="contact_name" class="block text-xs font-semibold text-ink mb-1">Seu Nome *</label>
                                <input type="text" name="name" id="contact_name" required value="{{ old('name') }}" placeholder="Nome completo"
                                       class="w-full bg-page border border-line rounded-xl px-4 py-3 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-sky-500">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="contact_email" class="block text-xs font-semibold text-ink mb-1">Seu E-mail *</label>
                                    <input type="email" name="email" id="contact_email" required value="{{ old('email') }}" placeholder="seu.email@exemplo.com"
                                           data-mask="email" oninput="maskEmail(this)"
                                           class="w-full bg-page border border-line rounded-xl px-4 py-3 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-sky-500">
                                </div>
                                <div>
                                    <label for="contact_phone" class="block text-xs font-semibold text-ink mb-1">Celular / WhatsApp com DDD *</label>
                                    <input type="tel" name="phone" id="contact_phone" required value="{{ old('phone') }}" placeholder="(11) 98765-4321" maxlength="15"
                                           data-mask="phone" oninput="maskPhone(this)"
                                           class="w-full bg-page border border-line rounded-xl px-4 py-3 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-sky-500">
                                </div>
                            </div>

                            <div>
                                <label for="contact_subject" class="block text-xs font-semibold text-ink mb-1">Assunto *</label>
                                <input type="text" name="subject" id="contact_subject" required value="{{ old('subject') }}" placeholder="Dúvida sobre exames, horário, etc."
                                       class="w-full bg-page border border-line rounded-xl px-4 py-3 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-sky-500">
                            </div>

                            <div>
                                <label for="contact_message" class="block text-xs font-semibold text-ink mb-1">Mensagem *</label>
                                <textarea name="message" id="contact_message" rows="4" required placeholder="Como podemos ajudar você hoje?"
                                          class="w-full bg-page border border-line rounded-xl px-4 py-3 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-sky-500">{{ old('message') }}</textarea>
                            </div>

                            <div>
                                <label class="flex items-start gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="consent" required value="1" {{ old('consent') ? 'checked' : '' }}
                                           class="mt-1 w-4 h-4 rounded text-brand focus:ring-sky-500 border-line">
                                    <span class="text-xs text-ink-muted">
                                        Concordo com o tratamento dos dados informados para resposta ao meu contato conforme a LGPD.
                                    </span>
                                </label>
                            </div>

                            @if($settings->turnstile_enabled && $settings->turnstile_site_key)
                                <div class="pt-2 flex justify-center">
                                    <div class="cf-turnstile" data-sitekey="{{ $settings->turnstile_site_key }}" data-theme="light"></div>
                                </div>
                            @endif

                            <div class="pt-2">
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold py-3.5 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                    <span>Enviar Mensagem</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Seção de Localização com Mapa do Google --}}
    @if(($hasUnits ?? false) && isset($activeUnits) && $activeUnits->whereNotNull('maps_iframe')->isNotEmpty())
        <section class="pb-16 bg-surface">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                @foreach($activeUnits->whereNotNull('maps_iframe') as $unit)
                    @if(filled($unit->maps_iframe))
                        <div class="bg-page border border-line/80 rounded-3xl p-6 sm:p-8 lg:p-10">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                                <div>
                                    <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-1">Como Chegar</span>
                                    <h2 class="text-2xl font-bold text-ink">{{ $unit->name }}</h2>
                                    <p class="text-xs text-ink-muted mt-1">{{ $unit->address_full }}</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                                    <a href="{{ $unit->public_url }}"
                                       class="inline-flex items-center justify-center gap-1.5 bg-surface hover:bg-surface-muted text-ink font-semibold text-xs py-2.5 px-4 rounded-xl border border-line shadow-2xs transition-colors">
                                        <span>Conhecer Unidade</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>
                                    @if($unit->maps_url)
                                        <a href="{{ $unit->maps_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-xs py-2.5 px-4 rounded-xl shadow-xs transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>Traçar Rota no Google Maps</span>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="overflow-hidden rounded-2xl border border-line/90 shadow-sm w-full h-[380px] sm:h-[420px] [&>iframe]:w-full [&>iframe]:h-full [&>iframe]:border-0">
                                {!! $unit->maps_iframe !!}
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>
    @elseif(filled($settings->maps_iframe))
        <section class="pb-16 bg-surface">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-page border border-line/80 rounded-3xl p-6 sm:p-8 lg:p-10">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-1">Como Chegar</span>
                            <h2 class="text-2xl font-bold text-ink">Localização no Google Maps</h2>
                            <p class="text-xs text-ink-muted mt-1">{{ $settings->formatted_address }}</p>
                        </div>
                        @if($settings->maps_url)
                            <a href="{{ $settings->maps_url }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-xs py-2.5 px-5 rounded-xl shadow-xs transition-colors shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Traçar Rota no Google Maps</span>
                            </a>
                        @endif
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-line/90 shadow-sm w-full h-[400px] sm:h-[450px] [&>iframe]:w-full [&>iframe]:h-full [&>iframe]:border-0">
                        {!! $settings->maps_iframe !!}
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
