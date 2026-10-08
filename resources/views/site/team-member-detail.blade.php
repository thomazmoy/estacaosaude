@extends('layouts.site')

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-white py-12 border-b border-slate-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('equipe') }}" class="text-xs font-semibold text-sky-600 hover:underline inline-flex items-center gap-1 mb-4">
                ← Voltar para Equipe
            </a>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">{{ $model->name }}</h1>
            <span class="text-sm font-semibold text-sky-600 mt-1 block">{{ $model->role_title }}</span>
            @if($model->registration_number)
                <span class="inline-block bg-white border border-slate-200 text-slate-600 text-xs font-mono px-2.5 py-0.5 rounded-md mt-2">
                    {{ $model->registration_number }}
                </span>
            @endif
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="text-sm sm:text-base text-slate-700 leading-relaxed">
                {!! nl2br(e($model->bio ?? 'Profissional com sólida trajetória médica, dedicado ao diagnóstico preciso e acompanhamento continuado de seus pacientes.')) !!}
            </div>

            <div class="pt-6 border-t border-slate-200">
                <a href="{{ route('agendamento') }}" class="bg-sky-600 hover:bg-sky-700 text-white font-bold px-8 py-3.5 rounded-xl shadow-md transition-colors inline-block text-sm">
                    Agendar Horário com {{ $model->name }}
                </a>
            </div>
        </div>
    </section>
@endsection
