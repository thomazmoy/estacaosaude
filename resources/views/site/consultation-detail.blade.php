@extends('layouts.site')

@section('meta_title', $model->meta_title ?? ($model->title . ' | ' . $settings->clinic_name))
@section('meta_description', $model->meta_description ?? ($model->summary ?? 'Agende sua consulta de ' . $model->title . ' na ' . $settings->clinic_name))

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-white py-12 border-b border-slate-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('consultas') }}" class="text-xs font-semibold text-sky-600 hover:underline inline-flex items-center gap-1 mb-4">
                ← Voltar para Consultas
            </a>
            <span class="text-xs font-bold text-sky-600 uppercase tracking-widest block mb-1">{{ $model->specialty }}</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">{{ $model->title }}</h1>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="prose prose-slate max-w-none text-sm sm:text-base leading-relaxed mb-12">
                <p class="text-lg text-slate-600 font-medium mb-6">
                    {{ $model->summary }}
                </p>
                <div>
                    {!! nl2br(e($model->content ?? 'Consulta com médico especialista para anamnese aprofundada, exame físico, avaliação de exames anteriores e conduta terapêutica personalizada.')) !!}
                </div>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-3xl p-8 flex flex-col sm:flex-row items-center justify-between gap-6">
                <div>
                    @if($model->price)
                        <span class="text-xs text-slate-500 block uppercase">Investimento</span>
                        <span class="text-3xl font-extrabold text-slate-900">R$ {{ number_format((float) $model->price, 2, ',', '.') }}</span>
                    @else
                        <span class="text-base font-bold text-slate-900">Consulte condições de atendimento</span>
                    @endif
                </div>
                <a href="{{ route('agendamento') }}" class="w-full sm:w-auto bg-sky-600 hover:bg-sky-700 text-white font-bold px-8 py-3.5 rounded-xl shadow-md transition-colors text-center text-sm">
                    Agendar Horário Online
                </a>
            </div>
        </div>
    </section>
@endsection
