@extends('layouts.site')

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-white py-12 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold text-sky-600 uppercase tracking-widest block mb-2">Artigos & Notícias</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Blog da Saúde</h1>
            <p class="text-base text-slate-600 mt-2 max-w-2xl">
                Conteúdos confiáveis sobre prevenção, hábitos saudáveis e orientações médicas preparados por nossa equipe.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <article class="bg-slate-50 border border-slate-200 rounded-3xl p-6 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-sky-600 uppercase tracking-wider block mb-2">Cardiologia</span>
                        <h2 class="text-lg font-bold text-slate-900 mb-2">5 Sinais Silenciosos de Problemas no Coração</h2>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            Entenda quando o cansaço excessivo, o inchaço nas pernas e a falta de ar merecem uma consulta preventiva com o cardiologista.
                        </p>
                    </div>
                    <a href="{{ route('consultas') }}" class="text-xs font-semibold text-sky-600 hover:text-sky-700">Ler orientação →</a>
                </article>

                <article class="bg-slate-50 border border-slate-200 rounded-3xl p-6 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-sky-600 uppercase tracking-wider block mb-2">Prevenção</span>
                        <h2 class="text-lg font-bold text-slate-900 mb-2">A Importância dos Exames Preventivos Periódicos</h2>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            O diagnóstico precoce em check-ups anuais aumenta em até 90% as chances de cura e controle de doenças crônicas.
                        </p>
                    </div>
                    <a href="{{ route('combos') }}" class="text-xs font-semibold text-sky-600 hover:text-sky-700">Ver check-ups →</a>
                </article>

                <article class="bg-slate-50 border border-slate-200 rounded-3xl p-6 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-sky-600 uppercase tracking-wider block mb-2">Dermatologia</span>
                        <h2 class="text-lg font-bold text-slate-900 mb-2">Regra ABCDE: Como Avaliar Pintas e Sinais na Pele</h2>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            Aprenda a regra básica de autoexame para identificar sinais suspeitos e quando procurar o médico dermatologista.
                        </p>
                    </div>
                    <a href="{{ route('consultas') }}" class="text-xs font-semibold text-sky-600 hover:text-sky-700">Agendar dermatologista →</a>
                </article>
            </div>
        </div>
    </section>
@endsection
