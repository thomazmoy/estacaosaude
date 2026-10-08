@extends('layouts.site')

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-white py-12 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold text-sky-600 uppercase tracking-widest block mb-2">Corpo Clínico</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Médicos e Especialistas</h1>
            <p class="text-base text-slate-600 mt-2 max-w-2xl">
                Profissionais titulados com dedicação, ética e respeito ao cuidado integral de cada paciente.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($teamMembers as $membro)
                    <div class="bg-slate-50 border border-slate-200/80 rounded-3xl p-6 flex flex-col justify-between hover:border-sky-300 transition-colors">
                        <div>
                            <div class="w-20 h-20 rounded-2xl bg-sky-100 text-sky-700 font-bold text-2xl flex items-center justify-center mb-6 shadow-2xs">
                                {{ strtoupper(substr($membro->name, 0, 1)) }}
                            </div>
                            <h2 class="text-xl font-bold text-slate-900 mb-1">{{ $membro->name }}</h2>
                            <span class="text-xs font-semibold text-sky-600 block mb-2">{{ $membro->role_title }}</span>
                            @if($membro->registration_number)
                                <span class="inline-block bg-white border border-slate-200 text-slate-600 text-[11px] font-mono px-2 py-0.5 rounded-md mb-4">
                                    {{ $membro->registration_number }}
                                </span>
                            @endif
                            <p class="text-xs text-slate-600 leading-relaxed">
                                {{ $membro->bio ?? 'Médico integrante do corpo clínico dedicado à atenção primária e procedimentos diagnósticos da clínica.' }}
                            </p>
                        </div>
                        <div class="pt-6 border-t border-slate-200/60 mt-6">
                            <a href="{{ route('agendamento') }}" class="w-full block text-center bg-sky-600 hover:bg-sky-700 text-white font-semibold text-xs py-2.5 rounded-xl transition-colors">
                                Agendar com este Médico
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
