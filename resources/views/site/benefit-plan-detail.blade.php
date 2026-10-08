@extends('layouts.site')

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-white py-12 border-b border-slate-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('cartao-de-beneficios') }}" class="text-xs font-semibold text-sky-600 hover:underline inline-flex items-center gap-1 mb-4">
                ← Voltar para o Cartão de Benefícios
            </a>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">{{ $model->title }}</h1>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <p class="text-lg text-slate-600">{{ $model->summary }}</p>

            <div class="bg-slate-50 border border-slate-200 rounded-3xl p-8">
                <span class="text-xs uppercase tracking-wider text-slate-500 font-bold block mb-1">Assinatura Mensal</span>
                <span class="text-4xl font-extrabold text-slate-900">R$ {{ number_format((float) ($model->monthly_price ?? 0), 2, ',', '.') }} /mês</span>
            </div>

            <a href="{{ route('cartao-de-beneficios') }}#solicitar" class="bg-sky-600 hover:bg-sky-700 text-white font-bold px-8 py-3.5 rounded-xl shadow-md transition-colors inline-block text-sm">
                Solicitar Contato para Contratação
            </a>
        </div>
    </section>
@endsection
