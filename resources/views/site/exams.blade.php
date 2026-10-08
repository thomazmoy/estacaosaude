@extends('layouts.site')

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-white py-12 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold text-sky-600 uppercase tracking-widest block mb-2">Diagnóstico Preciso</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Exames Laboratoriais e Imagem</h1>
            <p class="text-base text-slate-600 mt-2 max-w-2xl">
                Parque tecnológico completo para análises clínicas, ultrassonografia e avaliações cardiológicas com laudos rápidos.
            </p>

            <form action="{{ route('exames') }}" method="GET" class="mt-6 max-w-md flex items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por exame (ex: Sangue, ECG, Ultrassom)..."
                       class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500">
                <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
                    Buscar
                </button>
            </form>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($exams as $item)
                    <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-6 flex flex-col justify-between hover:border-sky-300 transition-colors">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900 mb-2">{{ $item->title }}</h2>
                            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                {{ $item->summary ?? 'Exame realizado com equipamentos calibrados e supervisão biomédica qualificada.' }}
                            </p>
                            @if($item->preparation)
                                <div class="bg-amber-50 border border-amber-200/70 rounded-xl p-3 mb-4 text-xs text-amber-900">
                                    <strong class="block font-semibold mb-0.5">Preparo Necessário:</strong>
                                    {{ $item->preparation }}
                                </div>
                            @endif
                        </div>
                        <div class="pt-4 border-t border-slate-200/60 flex items-center justify-between">
                            @if($item->price)
                                <div>
                                    <span class="text-[10px] text-slate-400 block uppercase">Preço</span>
                                    <span class="text-lg font-bold text-slate-900">R$ {{ number_format((float) $item->price, 2, ',', '.') }}</span>
                                </div>
                            @else
                                <span class="text-xs text-slate-500">Consulte valor</span>
                            @endif
                            <a href="{{ route('agendamento') }}" class="bg-sky-600 hover:bg-sky-700 text-white font-semibold text-xs px-4 py-2 rounded-xl transition-colors">
                                Agendar Exame
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12 text-slate-500">
                        Nenhum exame encontrado para o termo pesquisado.
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $exams->links() }}
            </div>
        </div>
    </section>
@endsection
