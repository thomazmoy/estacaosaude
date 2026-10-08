@extends('layouts.site')

@section('content')
    <section class="py-20 bg-slate-50 min-h-[70vh] flex items-center">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 mb-3">Agendamento Cancelado</h1>
            <p class="text-slate-600 text-sm mb-8 leading-relaxed">
                {{ $alreadyCancelled ? 'Este agendamento já havia sido cancelado anteriormente.' : 'Seu agendamento foi cancelado e o horário liberado na agenda da clínica.' }}
            </p>
            <a href="{{ route('agendamento') }}" class="bg-sky-600 hover:bg-sky-700 text-white font-semibold px-6 py-3 rounded-xl transition-colors text-sm">
                Fazer Novo Agendamento
            </a>
        </div>
    </section>
@endsection
