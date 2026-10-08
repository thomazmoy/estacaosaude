@extends('layouts.site')

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-b from-sky-50/70 via-white to-slate-50 py-16 lg:py-24 overflow-hidden border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-sky-100/80 text-sky-800 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                        Atendimento com Agilidade e Respeito
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        Cuidado médico integral para <span class="text-sky-600">você e sua família</span>.
                    </h1>
                    <p class="text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        {{ $settings->clinic_slogan ?? 'Consultas em diversas especialidades, exames laboratoriais e diagnósticos por imagem com agendamento online rápido e sem filas.' }}
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                        <a href="{{ route('agendamento') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold px-7 py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Agendar Consulta Online
                        </a>
                        <a href="{{ route('consultas') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-semibold px-7 py-3.5 rounded-xl shadow-xs transition-colors">
                            Ver Especialidades
                        </a>
                    </div>

                    {{-- Badges de Confiança --}}
                    <div class="pt-6 border-t border-slate-200/60 grid grid-cols-3 gap-4 text-center lg:text-left">
                        <div>
                            <span class="block text-2xl font-bold text-slate-900">+20</span>
                            <span class="text-xs text-slate-500">Especialidades</span>
                        </div>
                        <div>
                            <span class="block text-2xl font-bold text-slate-900">100%</span>
                            <span class="text-xs text-slate-500">Agenda em Tempo Real</span>
                        </div>
                        <div>
                            <span class="block text-2xl font-bold text-slate-900">Zero</span>
                            <span class="text-xs text-slate-500">Filas de Espera</span>
                        </div>
                    </div>
                </div>

                {{-- Card Hero de Agendamento Direto --}}
                <div class="lg:col-span-5">
                    <div class="bg-white rounded-3xl p-7 shadow-xl border border-slate-100 relative">
                        <div class="absolute -top-3 -right-3 bg-emerald-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-md uppercase tracking-wide">
                            Agenda Aberta
                        </div>
                        <h2 class="text-xl font-bold text-slate-900 mb-2">Agendamento Fácil</h2>
                        <p class="text-xs text-slate-500 mb-6">Escolha o serviço e encontre o profissional ideal para hoje ou nos próximos dias.</p>

                        <div class="space-y-4">
                            <a href="{{ route('agendamento') }}" class="flex items-center justify-between p-4 rounded-2xl bg-sky-50/70 hover:bg-sky-100/80 border border-sky-100 transition-colors group">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-sky-600 text-white flex items-center justify-center font-bold">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7 7z"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-slate-900 group-hover:text-sky-700">Consulta Presencial</h3>
                                        <p class="text-xs text-slate-500">Cardiologia, Dermato, Gineco e mais</p>
                                    </div>
                                </div>
                                <svg class="w-5 h-5 text-sky-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            <a href="{{ route('exames') }}" class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 hover:bg-slate-100 border border-slate-200 transition-colors group">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-700 text-white flex items-center justify-center font-bold">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-slate-900">Exames Laboratoriais</h3>
                                        <p class="text-xs text-slate-500">Sangue, Urina, Ultrassom, ECG</p>
                                    </div>
                                </div>
                                <svg class="w-5 h-5 text-slate-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            <a href="{{ route('combos') }}" class="flex items-center justify-between p-4 rounded-2xl bg-amber-50/70 hover:bg-amber-100/80 border border-amber-200 transition-colors group">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-slate-900 group-hover:text-amber-800">Check-ups & Combos</h3>
                                        <p class="text-xs text-slate-500">Pacotes com desconto promocional</p>
                                    </div>
                                </div>
                                <svg class="w-5 h-5 text-amber-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Destaque Especialidades Médicas --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <span class="text-xs font-bold text-sky-600 uppercase tracking-widest">Especialidades</span>
                    <h2 class="text-3xl font-extrabold text-slate-900 mt-1">Consultas Mais Procuradas</h2>
                </div>
                <a href="{{ route('consultas') }}" class="mt-4 md:mt-0 text-sm font-semibold text-sky-600 hover:text-sky-700 flex items-center gap-1 group">
                    Ver todas as especialidades
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($consultations as $item)
                    <div class="bg-slate-50 hover:bg-sky-50/40 border border-slate-200/80 hover:border-sky-300 rounded-2xl p-6 transition-all duration-200 flex flex-col justify-between group">
                        <div>
                            <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-sky-600 mb-4 shadow-2xs group-hover:bg-sky-600 group-hover:text-white transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $item->title }}</h3>
                            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                {{ $item->summary ?? 'Atendimento especializado com diagnóstico e plano de tratamento individualizado.' }}
                            </p>
                        </div>
                        <div class="pt-4 border-t border-slate-200/60 flex items-center justify-between">
                            @if($item->price)
                                <div>
                                    <span class="text-[10px] text-slate-400 block uppercase">A partir de</span>
                                    <span class="text-base font-extrabold text-slate-900">R$ {{ number_format((float) $item->price, 2, ',', '.') }}</span>
                                </div>
                            @else
                                <span class="text-xs text-slate-500 font-medium">Consulte valor</span>
                            @endif
                            <a href="{{ route('agendamento') }}" class="text-xs font-semibold text-sky-600 hover:text-sky-700 bg-white hover:bg-sky-50 border border-sky-200 px-3 py-1.5 rounded-lg transition-colors">
                                Agendar
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Seção do Cartão de Benefícios / Clube --}}
    <section class="py-16 bg-gradient-to-br from-slate-900 via-slate-800 to-sky-950 text-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-block bg-amber-400/20 text-amber-300 border border-amber-400/30 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                        Economize na sua Saúde
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                        Conheça o Cartão de Benefícios da {{ $settings->clinic_name }}.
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
                        <a href="{{ route('cartao-de-beneficios') }}" class="bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold text-sm px-6 py-3 rounded-xl shadow-lg transition-colors">
                            Quero Saber Mais
                        </a>
                        @if($settings->whatsapp)
                            @php $cleanPhone = preg_replace('/[^0-9]/', '', $settings->whatsapp); @endphp
                            <a href="https://wa.me/55{{ $cleanPhone }}?text=Ol%C3%A1!%20Gostaria%20de%20informa%C3%A7%C3%B5es%20sobre%20o%20Cart%C3%A3o%20de%20Benef%C3%ADcios." target="_blank" rel="noopener noreferrer" class="bg-white/10 hover:bg-white/20 text-white font-semibold text-sm px-6 py-3 rounded-xl border border-white/20 transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                Contratar pelo WhatsApp
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Card visual de simulação do cartão --}}
                <div class="lg:col-span-5 flex justify-center">
                    <div class="w-full max-w-sm rounded-3xl p-8 bg-gradient-to-tr from-sky-600 to-sky-400 text-white shadow-2xl relative border border-sky-300/30 overflow-hidden transform hover:-translate-y-1 transition-transform">
                        <div class="flex justify-between items-start mb-12">
                            <div>
                                <span class="text-xs uppercase tracking-widest text-sky-100 font-semibold">Cartão Saúde</span>
                                <h3 class="text-xl font-bold">{{ $settings->clinic_name }}</h3>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center font-bold">
                                +
                            </div>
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
                </div>
            </div>
        </div>
    </section>

    {{-- Depoimentos de Pacientes --}}
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-12">
                <span class="text-xs font-bold text-sky-600 uppercase tracking-widest">Avaliações</span>
                <h2 class="text-3xl font-extrabold text-slate-900 mt-1">O que dizem os nossos pacientes</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($testimonials as $depoimento)
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
                        <div>
                            {{-- Estrelas --}}
                            <div class="flex items-center gap-1 text-amber-400 mb-4">
                                @for($i = 0; $i < ($depoimento->rating ?? 5); $i++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed italic mb-6">
                                "{{ $depoimento->content }}"
                            </p>
                        </div>
                        <div class="border-t border-slate-100 pt-3">
                            <span class="font-bold text-sm text-slate-900 block">{{ $depoimento->author_name }}</span>
                            <span class="text-xs text-slate-500">{{ $depoimento->author_subtitle ?? 'Paciente' }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
