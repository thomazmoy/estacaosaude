@extends('layouts.site')

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-white py-12 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold text-sky-600 uppercase tracking-widest block mb-2">Prevenção Inteligente</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Combos e Check-ups de Saúde</h1>
            <p class="text-base text-slate-600 mt-2 max-w-2xl">
                Pacotes completos que integram consultas médicas e exames essenciais com valores promocionais e maior praticidade.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($combos as $combo)
                    <div class="bg-white border-2 border-slate-200 hover:border-sky-500 rounded-3xl p-7 shadow-sm hover:shadow-lg transition-all duration-200 flex flex-col justify-between relative">
                        <div>
                            <div class="flex justify-between items-start mb-4">
                                <span class="bg-sky-100 text-sky-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                    Check-up Completo
                                </span>
                                @if($combo->original_price && $combo->price && $combo->original_price > $combo->price)
                                    <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">
                                        Economia de R$ {{ number_format((float) ($combo->original_price - $combo->price), 2, ',', '.') }}
                                    </span>
                                @endif
                            </div>
                            <h2 class="text-2xl font-bold text-slate-900 mb-3">{{ $combo->title }}</h2>
                            <p class="text-xs text-slate-600 leading-relaxed mb-6">
                                {{ $combo->summary ?? 'Avaliação abrangente e estruturada para monitorar seu bem-estar e diagnosticar alterações precocemente.' }}
                            </p>

                            @if($combo->items->isNotEmpty())
                                <div class="border-t border-slate-100 pt-4 mb-6">
                                    <span class="text-xs font-bold text-slate-900 block mb-2 uppercase tracking-wide">Itens Inclusos:</span>
                                    <ul class="space-y-2 text-xs text-slate-700">
                                        @foreach($combo->items as $ci)
                                            <li class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-sky-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                <span>{{ $ci->custom_title ?? ucfirst($ci->item_type) }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <div class="border-t border-slate-100 pt-6">
                            <div class="flex items-baseline gap-2 mb-4">
                                @if($combo->original_price)
                                    <span class="text-sm text-slate-400 line-through">R$ {{ number_format((float) $combo->original_price, 2, ',', '.') }}</span>
                                @endif
                                <span class="text-3xl font-extrabold text-slate-900">
                                    R$ {{ number_format((float) ($combo->price ?? 0), 2, ',', '.') }}
                                </span>
                            </div>
                            <a href="{{ route('agendamento') }}" class="w-full block text-center bg-sky-600 hover:bg-sky-700 text-white font-semibold py-3 rounded-xl transition-colors shadow-xs">
                                Agendar este Combo
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
