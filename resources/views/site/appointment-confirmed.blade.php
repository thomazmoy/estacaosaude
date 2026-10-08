@extends('layouts.site')

@section('content')
    <section class="py-20 bg-slate-50 min-h-[70vh] flex items-center">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-3">Agendamento Realizado com Sucesso!</h1>
            <p class="text-slate-600 text-sm mb-8 leading-relaxed">
                Seu horário foi reservado em nosso sistema. Enviamos uma confirmação para seu e-mail e nossa recepção estará aguardando você.
            </p>

            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm text-left mb-8 space-y-3 text-sm">
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="text-slate-500 text-xs">Data da Consulta:</span>
                    <strong class="text-slate-900">{{ $date }}</strong>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="text-slate-500 text-xs">Horário Previsto:</span>
                    <strong class="text-sky-600 font-extrabold text-base">{{ $time }}</strong>
                </div>
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="text-slate-500 text-xs">Local:</span>
                    <span class="text-slate-800 text-right">{{ $settings->address_street }} {{ $settings->address_number }}, {{ $settings->address_city }}</span>
                </div>
                <div class="pt-2 text-xs text-slate-500 leading-relaxed">
                    <strong>Recomendação:</strong> Chegue com 15 minutos de antecedência com documento com foto. Caso precise cancelar, utilize o link seguro abaixo.
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('home') }}" class="bg-sky-600 hover:bg-sky-700 text-white font-semibold px-6 py-3 rounded-xl transition-colors text-sm">
                    Voltar para a Página Inicial
                </a>
                @if($token)
                    <a href="{{ route('agendamento.cancel', ['token' => $token]) }}" onclick="return confirm('Deseja realmente cancelar este agendamento?')" class="text-xs text-slate-500 hover:text-red-600 py-3 transition-colors">
                        Cancelar Agendamento
                    </a>
                @endif
            </div>
        </div>
    </section>
@endsection
