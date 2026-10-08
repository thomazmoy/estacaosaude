@extends('layouts.site')

@section('content')
    {{-- Header da Página --}}
    <section class="bg-gradient-to-b from-sky-50 to-white py-12 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold text-sky-600 uppercase tracking-widest block mb-2">Quem Somos</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Sobre a {{ $settings->clinic_name }}</h1>
            <p class="text-base text-slate-600 mt-2 max-w-2xl">
                Dedicados à promoção da saúde e bem-estar integral com corpo clínico humanizado e tecnologia diagnóstica.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
                <div class="space-y-6">
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">
                        Nossa Missão é Democratizar o Acesso à Medicina de Alta Qualidade
                    </h2>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Fundada com o propósito de oferecer medicina humanizada sem barreiras burocráticas, a <strong>{{ $settings->clinic_name }}</strong> reúne profissionais qualificados de diversas especialidades e tecnologia para exames precisos em um só lugar.
                    </p>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Acreditamos que a prevenção é o caminho mais eficaz para a longevidade saudável. Por isso, aliamos consultas acolhedoras a pacotes preventivos acessíveis e canais ágeis de agendamento em tempo real.
                    </p>
                </div>
                <div class="bg-sky-50 rounded-3xl p-8 border border-sky-100">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="bg-white rounded-2xl p-6 shadow-xs border border-slate-100">
                            <span class="text-sky-600 font-extrabold text-2xl block mb-1">Missão</span>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Cuidar de cada paciente de forma individualizada, ética e com excelência médica acessível.
                            </p>
                        </div>
                        <div class="bg-white rounded-2xl p-6 shadow-xs border border-slate-100">
                            <span class="text-sky-600 font-extrabold text-2xl block mb-1">Visão</span>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Ser referência regional em resolutividade ambulatorial e diagnóstico precoce com acolhimento.
                            </p>
                        </div>
                        <div class="bg-white rounded-2xl p-6 shadow-xs border border-slate-100 sm:col-span-2">
                            <span class="text-sky-600 font-extrabold text-2xl block mb-1">Valores</span>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Ética médica, pontualidade, transparência de custos, inovação diagnóstica e respeito irrestrito ao paciente.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
