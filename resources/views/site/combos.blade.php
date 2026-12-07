@extends('layouts.site')

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-surface py-12 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Prevenção Inteligente</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-ink tracking-tight">Combos Promocionais</h1>
            <p class="text-base text-ink-muted mt-2 max-w-2xl">
                Pacotes completos que integram consultas médicas e exames essenciais com valores promocionais e maior praticidade.
            </p>
        </div>
    </section>

    <section class="py-16 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-start">
                @foreach($combos as $combo)
                    <x-site.carousel-card
                        :is-grid="true"
                        :image-path="$combo->image_path"
                        placeholder="combo"
                        :title="$combo->title"
                        :badge="$combo->specialty ?: 'Check-up Completo'"
                        :summary="$combo->summary ?? 'Avaliação abrangente e estruturada para monitorar seu bem-estar e diagnosticar alterações precocemente.'"
                        :price="$combo->price"
                        :original-price="$combo->original_price"
                        :benefit-card-price="$combo->benefit_card_price" :convenio-price="$combo->convenio_price"
                        :show-price="$combo->show_price ?? true"
                        :item-url="url($combo->slug)"
                        :href="route('agendamento')"
                        cta="Agendar Combo"
                    />
                @endforeach
            </div>
        </div>
    </section>
@endsection
