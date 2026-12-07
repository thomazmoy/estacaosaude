@extends('layouts.site')

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-surface py-12 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Diagnóstico Preciso</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-ink tracking-tight">Exames Médicos</h1>
            <p class="text-base text-ink-muted mt-2 max-w-2xl">
                Parque tecnológico completo para análises clínicas, ultrassonografia e avaliações cardiológicas com laudos rápidos.
            </p>

            <form action="{{ route('exames') }}" method="GET" class="mt-6 max-w-md flex items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por exame (ex: Sangue, ECG, Ultrassom)..."
                       class="w-full bg-surface border border-line rounded-xl px-4 py-2.5 text-sm text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500">
                <button type="submit" class="inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-sm px-5 py-2.5 rounded-xl shadow-xs hover:shadow-md transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Buscar</span>
                </button>
            </form>
        </div>
    </section>

    <section class="py-16 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-start">
                @forelse($exams as $item)
                    <x-site.carousel-card
                        :is-grid="true"
                        :image-path="$item->image_path"
                        placeholder="exame"
                        :title="$item->title"
                        :badge="$item->specialty ?: 'Exame'"
                        :summary="$item->summary ?? 'Exame realizado com tecnologia de ponta e laudo ágil.'"
                        :price="$item->price"
                        :original-price="$item->original_price"
                        :benefit-card-price="$item->benefit_card_price" :convenio-price="$item->convenio_price"
                        :show-price="$item->show_price ?? true"
                        price-prefix="A partir de"
                        :item-url="url($item->slug)"
                        :href="route('agendamento')"
                        cta="Agendar Exame"
                    >
                        @if($item->preparation)
                            <div class="bg-surface-muted/60 border border-line rounded-xl p-2.5 mt-3 text-xs text-ink-muted">
                                <strong class="block font-semibold text-ink mb-0.5">Preparo:</strong>
                                <span class="line-clamp-2">{{ $item->preparation }}</span>
                            </div>
                        @endif
                    </x-site.carousel-card>
                @empty
                    <div class="col-span-3 text-center py-12 text-ink-muted">
                        Nenhum exame encontrado para o termo pesquisado.
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $exams->links('pagination.site') }}
            </div>
        </div>
    </section>
@endsection
