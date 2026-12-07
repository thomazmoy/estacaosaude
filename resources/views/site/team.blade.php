@extends('layouts.site')

@section('meta_title', 'Equipe Médica | ' . $settings->clinic_name)
@section('meta_description', 'Conheça os profissionais da Equipe Médica da ' . $settings->clinic_name . '. Profissionais titulados e dedicados ao cuidado atento da sua saúde.')

@section('content')
    {{-- Header / Hero da Equipe --}}
    <section class="relative bg-gradient-to-b from-sky-50 via-surface to-page/50 py-12 sm:py-16 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-ink-muted mb-4" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-brand transition-colors">Início</a>
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-brand-strong font-semibold">Equipe Médica</span>
            </nav>

            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-sky-100 text-brand-strong mb-3">
                <svg class="w-3.5 h-3.5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Equipe Médica
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-ink tracking-tight">
                Equipe Médica
            </h1>
            <p class="text-base sm:text-lg text-ink-muted mt-3 max-w-2xl leading-relaxed">
                Nossa Equipe Médica é formada por profissionais titulados e registrados no CRM, dedicados ao diagnóstico de alta precisão, empatia e cuidado integral com sua saúde.
            </p>
        </div>
    </section>

    {{-- Grid de Profissionais --}}
    <section class="py-16 sm:py-20 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($teamMembers as $membro)
                    <div class="group bg-page/70 hover:bg-surface border border-line/80 hover:border-sky-300 rounded-3xl p-6 sm:p-7 flex flex-col justify-between transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div>
                            {{-- Foto ou Avatar com Fallback Elegante --}}
                            <div class="relative mb-6 inline-block">
                                @if($membro->photo_path)
                                    <a href="{{ url($membro->slug) }}" class="block overflow-hidden rounded-2xl w-24 h-24 sm:w-28 sm:h-28 ring-4 ring-white shadow-md group-hover:ring-sky-100 transition-all">
                                        <img src="{{ asset('storage/' . ltrim($membro->photo_path, '/')) }}"
                                             alt="{{ $membro->name }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                             loading="lazy">
                                    </a>
                                @else
                                    <a href="{{ url($membro->slug) }}" class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl bg-gradient-to-br from-sky-500 to-sky-700 text-white font-bold text-3xl flex items-center justify-center ring-4 ring-white shadow-md block group-hover:scale-105 transition-transform duration-300">
                                        {{ strtoupper(substr($membro->name, 0, 1)) }}
                                    </a>
                                @endif

                                <span class="absolute -bottom-2 -right-2 bg-emerald-500 border-2 border-white text-white p-1 rounded-full shadow-xs" title="Profissional Ativo">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </div>

                            {{-- Informações do Médico --}}
                            <h2 class="text-xl font-bold text-ink group-hover:text-brand transition-colors mb-1">
                                <a href="{{ url($membro->slug) }}">{{ $membro->name }}</a>
                            </h2>

                            <span class="inline-block text-xs font-semibold text-brand-strong bg-sky-50 px-2.5 py-1 rounded-lg border border-sky-100 mb-2.5">
                                {{ $membro->role_title }}
                            </span>

                            @if($membro->registration_number)
                                <div class="mb-3">
                                    <span class="inline-flex items-center gap-1 bg-surface border border-line text-ink-muted text-[11px] font-mono px-2.5 py-0.5 rounded-md shadow-2xs">
                                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        {{ $membro->registration_number }}
                                    </span>
                                </div>
                            @endif

                            <p class="text-xs sm:text-sm text-ink-muted leading-relaxed line-clamp-3 mb-4">
                                {{ strip_tags($membro->bio ?? 'Médico integrante da Equipe Médica dedicado à atenção primária, diagnóstico e acompanhamento integral dos pacientes.') }}
                            </p>
                        </div>

                        {{-- Ações de Conversão --}}
                        <div class="pt-5 border-t border-line/70 mt-4 space-y-2">
                            <a href="{{ url($membro->slug) }}" class="w-full inline-flex items-center justify-center gap-1.5 bg-sky-50 hover:bg-sky-100 text-brand-strong font-semibold text-xs py-2.5 px-4 rounded-xl transition-colors duration-150">
                                <span>Ver Perfil & Detalhes</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            @if($settings->online_booking_enabled ?? true)
                                <a href="{{ route('agendamento') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-xs py-2.5 px-4 rounded-xl shadow-xs hover:shadow-md transition-all duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>Agendar Consulta</span>
                                </a>
                            @else
                                <a href="{{ $settings->getWhatsappAppointmentUrl(serviceName: 'consulta com ' . $membro->name . ($membro->role_title ? ' (' . $membro->role_title . ')' : '')) }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs py-2.5 px-4 rounded-xl shadow-xs hover:shadow-md transition-all duration-200">
                                    <x-site.whatsapp-icon class="w-4 h-4 text-white" />
                                    <span>Agendar no WhatsApp</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-ink-muted text-base">Nenhum profissional cadastrado no momento.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
