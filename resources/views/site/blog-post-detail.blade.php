@extends('layouts.site')

@section('meta_title', $model->meta_title ?? ($model->title . ' | Blog da Saúde | ' . ($settings->clinic_name ?? 'Clínica Base')))
@section('meta_description', $model->meta_description ?? ($model->summary ?? 'Leia nosso artigo sobre ' . $model->title . ' na ' . ($settings->clinic_name ?? 'Clínica Base') . '.'))

@section('content')
    @php
        $cleanWhatsapp = preg_replace('/[^0-9]/', '', $settings->whatsapp ?? '');
        $whatsappMessage = urlencode("Olá! Li o artigo *" . $model->title . "* no blog e gostaria de agendar uma avaliação na " . ($settings->clinic_name ?? 'Clínica Base') . ".");
    @endphp

    {{-- Breadcrumb e Topo do Artigo --}}
    <article class="bg-surface">
        <header class="bg-gradient-to-b from-sky-50/70 via-surface to-page/40 pt-10 pb-12 border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <nav class="flex items-center gap-2 text-xs text-ink-muted mb-6 font-medium">
                    <a href="{{ route('home') }}" class="hover:text-brand transition-colors">Início</a>
                    <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <a href="{{ route('blog') }}" class="hover:text-brand transition-colors">Blog da Saúde</a>
                    <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span class="text-ink truncate font-semibold">{{ $model->title }}</span>
                </nav>

                <div class="max-w-4xl">
                    @if($model->category)
                        <div class="inline-flex items-center gap-2 bg-sky-100/80 border border-sky-200/70 text-brand-strong text-xs font-bold px-3 py-1 rounded-full mb-4">
                            <span>{{ $model->category }}</span>
                        </div>
                    @endif

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-ink tracking-tight leading-tight mb-5">
                        {{ $model->title }}
                    </h1>

                    @if($model->summary)
                        <p class="text-base sm:text-lg text-ink-muted leading-relaxed font-normal mb-6">
                            {{ $model->summary }}
                        </p>
                    @endif

                    <div class="flex flex-wrap items-center gap-4 pt-4 border-t border-line/70 text-xs text-ink-muted font-medium">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-sky-600 text-white font-bold flex items-center justify-center text-xs shadow-xs">
                                {{ substr($model->author_name ?? 'CB', 0, 1) }}
                            </div>
                            <span class="text-ink font-semibold text-sm">{{ $model->author_name ?? 'Equipe Clínica Base' }}</span>
                        </div>
                        <span>•</span>
                        <time datetime="{{ ($model->published_at ?? $model->created_at)->toDateString() }}">
                            {{ ($model->published_at ?? $model->created_at)->locale('pt_BR')->translatedFormat('d \d\e F \d\e Y') }}
                        </time>
                    </div>
                </div>
            </div>
        </header>

        {{-- Conteúdo do Artigo e Barra Lateral --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                {{-- Corpo do Artigo --}}
                <div class="lg:col-span-8 space-y-8">
                    @if($model->image_path)
                        <div class="rounded-3xl overflow-hidden shadow-md border border-line max-h-[480px]">
                            <img src="{{ asset('storage/' . ltrim($model->image_path, '/')) }}" alt="{{ $model->title }}" class="w-full h-full object-cover">
                        </div>
                    @endif

                    <div class="bg-surface rounded-3xl p-6 sm:p-10 border border-line shadow-xs">
                        <div class="rich-text-content prose prose-slate max-w-none text-ink leading-relaxed text-base sm:text-lg">
                            {!! $model->content !!}
                        </div>
                    </div>

                    {{-- Caixa de Autor --}}
                    <div class="bg-page border border-line/80 rounded-3xl p-6 sm:p-8 flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-sky-600 text-white font-bold flex items-center justify-center text-lg shrink-0 shadow-sm">
                            {{ substr($model->author_name ?? 'CB', 0, 1) }}
                        </div>
                        <div>
                            <span class="text-xs font-bold text-brand uppercase tracking-wider block mb-1">Publicado por</span>
                            <h3 class="text-base font-bold text-ink">{{ $model->author_name ?? 'Equipe Clínica Base' }}</h3>
                            <p class="text-xs sm:text-sm text-ink-muted mt-1 leading-relaxed">
                                Conteúdo revisado e produzido com base em diretrizes médicas para levar informação de saúde segura e confiável à população.
                            </p>
                        </div>
                    </div>

                    {{-- Voltar para o Blog --}}
                    <div>
                        <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand hover:text-brand-strong transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            <span>Voltar para todos os artigos do Blog</span>
                        </a>
                    </div>
                </div>

                {{-- Sidebar de Conversão e Agendamento --}}
                <aside class="lg:col-span-4 sticky top-28 space-y-6">
                    <div class="bg-surface rounded-3xl p-6 sm:p-7 border-2 border-sky-100 shadow-xl relative overflow-hidden">
                        <div class="relative z-10">
                            <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-brand-strong bg-sky-50 px-2.5 py-1 rounded-md mb-3">
                                Cuidado Médico
                            </span>
                            <h3 class="text-xl font-bold text-ink mb-2">
                                Precisa de orientação médica personalizada?
                            </h3>
                            <p class="text-xs text-ink-muted leading-relaxed mb-6">
                                Agende uma consulta ou exame presencial com nossos médicos especialistas na {{ $settings->clinic_name ?? 'Clínica Base' }}.
                            </p>

                            <div class="space-y-3 mb-6">
                                @if($settings->online_booking_enabled ?? true)
                                    <a href="{{ route('agendamento') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-bold px-5 py-3.5 rounded-2xl shadow-md transition-all text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>Agendar Consulta Online</span>
                                    </a>

                                    @if($settings->whatsapp)
                                        <a href="https://wa.me/55{{ $cleanWhatsapp }}?text={{ $whatsappMessage }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 bg-page hover:bg-surface-muted text-ink font-semibold px-5 py-3 rounded-2xl border border-line transition-colors text-xs">
                                            <x-site.whatsapp-icon class="w-4 h-4 text-emerald-500" />
                                            <span>Dúvidas no WhatsApp</span>
                                        </a>
                                    @endif
                                @elseif($settings->whatsapp)
                                    <a href="https://wa.me/55{{ $cleanWhatsapp }}?text={{ $whatsappMessage }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-3.5 rounded-2xl shadow-md transition-all text-sm">
                                        <x-site.whatsapp-icon class="w-4 h-4 text-white" />
                                        <span>Agendar pelo WhatsApp</span>
                                    </a>
                                @endif
                            </div>

                            @if($settings->benefit_card_enabled ?? true)
                                <div class="p-3.5 rounded-2xl bg-surface-muted/60 border border-line text-xs">
                                    <span class="font-bold text-ink block mb-0.5">Economize em Consultas</span>
                                    <p class="text-[11px] text-ink-muted leading-tight">
                                        Conheça nosso Cartão de Benefícios e pague até 50% menos em consultas e exames.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Navegação Rápida de Serviços --}}
                    <div class="bg-surface border border-line/80 rounded-3xl p-6 shadow-sm relative overflow-hidden">
                        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-line">
                            <div class="w-10 h-10 rounded-2xl bg-sky-50 text-brand flex items-center justify-center shrink-0 border border-sky-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-brand uppercase tracking-wider block">Conheça Nossos</span>
                                <h4 class="text-base font-bold text-ink leading-tight">Serviços da Clínica</h4>
                            </div>
                        </div>

                        <ul class="space-y-2">
                            <li>
                                <a href="{{ route('consultas') }}" class="flex items-center justify-between p-2.5 rounded-2xl hover:bg-sky-50/70 border border-line hover:border-sky-200 transition-all duration-200 group">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-xl bg-sky-100/70 text-brand group-hover:bg-sky-600 group-hover:text-white flex items-center justify-center shrink-0 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        </div>
                                        <div class="truncate">
                                            <span class="text-xs font-bold text-ink group-hover:text-brand-strong block transition-colors">Consultas Médicas</span>
                                            <span class="text-[11px] text-ink-muted block truncate">Diversas especialidades médicas</span>
                                        </div>
                                    </div>
                                    <div class="w-6 h-6 rounded-lg bg-page group-hover:bg-sky-100 text-slate-400 group-hover:text-brand flex items-center justify-center shrink-0 transition-colors">
                                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </div>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('exames') }}" class="flex items-center justify-between p-2.5 rounded-2xl hover:bg-sky-50/70 border border-line hover:border-sky-200 transition-all duration-200 group">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-xl bg-indigo-100/70 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white flex items-center justify-center shrink-0 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </div>
                                        <div class="truncate">
                                            <span class="text-xs font-bold text-ink group-hover:text-brand-strong block transition-colors">Exames Médicos</span>
                                            <span class="text-[11px] text-ink-muted block truncate">Laboratoriais e de imagem</span>
                                        </div>
                                    </div>
                                    <div class="w-6 h-6 rounded-lg bg-page group-hover:bg-sky-100 text-slate-400 group-hover:text-brand flex items-center justify-center shrink-0 transition-colors">
                                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </div>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('terapias') }}" class="flex items-center justify-between p-2.5 rounded-2xl hover:bg-sky-50/70 border border-line hover:border-sky-200 transition-all duration-200 group">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-xl bg-teal-100/70 text-teal-600 group-hover:bg-teal-600 group-hover:text-white flex items-center justify-center shrink-0 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                        </div>
                                        <div class="truncate">
                                            <span class="text-xs font-bold text-ink group-hover:text-brand-strong block transition-colors">Terapias Especializadas</span>
                                            <span class="text-[11px] text-ink-muted block truncate">Reabilitação e acompanhamento</span>
                                        </div>
                                    </div>
                                    <div class="w-6 h-6 rounded-lg bg-page group-hover:bg-sky-100 text-slate-400 group-hover:text-brand flex items-center justify-center shrink-0 transition-colors">
                                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </div>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('odontologia') }}" class="flex items-center justify-between p-2.5 rounded-2xl hover:bg-sky-50/70 border border-line hover:border-sky-200 transition-all duration-200 group">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-xl bg-cyan-100/70 text-cyan-600 group-hover:bg-cyan-600 group-hover:text-white flex items-center justify-center shrink-0 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <div class="truncate">
                                            <span class="text-xs font-bold text-ink group-hover:text-brand-strong block transition-colors">Odontologia</span>
                                            <span class="text-[11px] text-ink-muted block truncate">Saúde e estética do sorriso</span>
                                        </div>
                                    </div>
                                    <div class="w-6 h-6 rounded-lg bg-page group-hover:bg-sky-100 text-slate-400 group-hover:text-brand flex items-center justify-center shrink-0 transition-colors">
                                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </div>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('combos') }}" class="flex items-center justify-between p-2.5 rounded-2xl hover:bg-sky-50/70 border border-line hover:border-sky-200 transition-all duration-200 group">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-xl bg-amber-100/70 text-amber-600 group-hover:bg-amber-500 group-hover:text-white flex items-center justify-center shrink-0 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        </div>
                                        <div class="truncate">
                                            <span class="text-xs font-bold text-ink group-hover:text-brand-strong block transition-colors">Combos Promocionais</span>
                                            <span class="text-[11px] text-ink-muted block truncate">Check-ups completos com desconto</span>
                                        </div>
                                    </div>
                                    <div class="w-6 h-6 rounded-lg bg-page group-hover:bg-sky-100 text-slate-400 group-hover:text-brand flex items-center justify-center shrink-0 transition-colors">
                                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                </aside>

            </div>
        </div>
    </article>
@endsection
