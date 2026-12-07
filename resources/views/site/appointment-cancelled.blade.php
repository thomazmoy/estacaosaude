@extends('layouts.site')

@section('content')
    <section class="py-20 bg-page min-h-[70vh] flex items-center">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-ink mb-3">Agendamento Cancelado</h1>
            <p class="text-ink-muted text-sm mb-6 leading-relaxed">
                {{ $alreadyCancelled ? 'Este agendamento já havia sido cancelado anteriormente.' : 'Seu agendamento foi cancelado e o horário liberado na agenda da clínica.' }}
            </p>

            @if(!empty($depositRefundInfo))
                <div class="mb-8 p-4 rounded-2xl text-left text-xs border {{ $depositRefundInfo['eligible_for_refund'] ? 'bg-emerald-50 text-emerald-950 border-emerald-200' : 'bg-amber-50 text-amber-950 border-amber-200' }}">
                    <strong class="font-bold block text-sm mb-1">
                        {{ $depositRefundInfo['eligible_for_refund'] ? '✓ Reembolso de Sinal Aprovado (100%)' : 'Aviso sobre a Taxa de Sinal' }}
                    </strong>
                    <p class="leading-relaxed">
                        @if($depositRefundInfo['eligible_for_refund'])
                            Como o cancelamento foi realizado com mais de 24 horas de antecedência em relação ao horário do atendimento, o valor do sinal será integralmente estornado pela equipe financeira da clínica.
                        @else
                            Como o cancelamento ocorreu com menos de 24 horas de antecedência do horário agendado, conforme a política informada na contratação, o valor do sinal não é passível de restituição.
                        @endif
                    </p>
                </div>
            @endif
            @if($settings->online_booking_enabled ?? true)
                <a href="{{ route('agendamento') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold px-7 py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Fazer Novo Agendamento</span>
                </a>
            @else
                <a href="{{ $settings->getWhatsappAppointmentUrl() }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-7 py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-sm">
                    <x-site.whatsapp-icon class="w-5 h-5 text-white" />
                    <span>Reagendar no WhatsApp</span>
                </a>
            @endif
        </div>
    </section>
@endsection
