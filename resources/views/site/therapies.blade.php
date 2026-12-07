@extends('layouts.site')

@section('meta_title', 'Terapias Especializadas | ' . ($settings->clinic_name ?? 'Clínica Base'))
@section('meta_description', 'Conheça nossos atendimentos em Fisioterapia, Psicologia, Nutrição e Fonoaudiologia. Cuidado humanizado e equipe qualificada.')

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-surface py-12 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Reabilitação & Bem-Estar</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-ink tracking-tight">Terapias Especializadas</h1>
            <p class="text-base text-ink-muted mt-2 max-w-2xl">
                Cuidado integral e multiprofissional com fisioterapeutas, psicólogos, nutricionistas e fonoaudiólogos para sua saúde física e mental.
            </p>

            {{-- Barra de Busca --}}
            <form action="{{ route('terapias') }}" method="GET" class="mt-6 max-w-md flex items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por terapia ou especialidade..."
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
                @forelse($therapies as $item)
                    <x-site.carousel-card
                        :is-grid="true"
                        :image-path="$item->image_path"
                        placeholder="terapia"
                        :title="$item->title"
                        :badge="$item->specialty ?? 'Terapia'"
                        :summary="$item->summary ?? 'Atendimento terapêutico especializado com plano individualizado de reabilitação e bem-estar.'"
                        :price="$item->price"
                        :original-price="$item->original_price"
                        :benefit-card-price="$item->benefit_card_price" :convenio-price="$item->convenio_price"
                        :show-price="$item->show_price ?? true"
                        price-prefix="A partir de"
                        :item-url="url($item->slug)"
                        :href="route('agendamento')"
                        cta="Agendar"
                    />
                @empty
                    <div class="col-span-3 text-center py-12 text-ink-muted">
                        Nenhuma terapia encontrada para o termo pesquisado.
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $therapies->links('pagination.site') }}
            </div>
        </div>
    </section>
@endsection
