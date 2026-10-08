@extends('layouts.site')

@section('meta_title', $model->meta_title ?? ($model->title . ' | ' . $settings->clinic_name))

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-white py-12 border-b border-slate-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('combos') }}" class="text-xs font-semibold text-sky-600 hover:underline inline-flex items-center gap-1 mb-4">
                ← Voltar para Combos
            </a>
            <span class="text-xs font-bold text-sky-600 uppercase tracking-widest block mb-1">Check-up Completo</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">{{ $model->title }}</h1>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <p class="text-lg text-slate-600 leading-relaxed">{{ $model->summary }}</p>

            @if($model->items->isNotEmpty())
                <div class="bg-slate-50 border border-slate-200 rounded-3xl p-8">
                    <h2 class="text-lg font-bold text-slate-900 mb-4">Procedimentos Inclusos neste Pacote:</h2>
                    <ul class="space-y-3">
                        @foreach($model->items as $item)
                            <li class="flex items-center gap-3 text-sm text-slate-700">
                                <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>{{ $item->custom_title ?? ucfirst($item->item_type) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white border-2 border-sky-200 rounded-3xl p-8 flex flex-col sm:flex-row items-center justify-between gap-6 shadow-xs">
                <div>
                    @if($model->original_price)
                        <span class="text-sm text-slate-400 line-through block">De R$ {{ number_format((float) $model->original_price, 2, ',', '.') }}</span>
                    @endif
                    <span class="text-3xl font-extrabold text-slate-900">Por R$ {{ number_format((float) ($model->price ?? 0), 2, ',', '.') }}</span>
                </div>
                <a href="{{ route('agendamento') }}" class="w-full sm:w-auto bg-sky-600 hover:bg-sky-700 text-white font-bold px-8 py-3.5 rounded-xl shadow-md transition-colors text-center text-sm">
                    Agendar Check-up Online
                </a>
            </div>
        </div>
    </section>
@endsection
