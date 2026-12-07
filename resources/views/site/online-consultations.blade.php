@extends('layouts.site')

@section('content')
    <section class="bg-gradient-to-b from-sky-50/80 via-page to-surface py-14 sm:py-20 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-strong bg-sky-50 border border-sky-200/80 px-3 py-1 rounded-full uppercase tracking-wider mb-4">
                    <svg class="w-3.5 h-3.5 text-brand shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>
                    <span>Telemedicina — Resolução CFM nº 2.314/2022</span>
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-ink tracking-tight leading-tight">
                    Consulta Online com Especialistas, de onde você estiver
                </h1>
                <p class="text-base sm:text-lg text-ink-muted mt-4 leading-relaxed">
                    Atendimento médico por videoconferência com a mesma qualidade, sigilo e cuidado humanizado da nossa clínica física — sem deslocamentos e com agendamento rápido.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    @if($settings->online_booking_enabled ?? true)
                        <a href="{{ route('agendamento', ['modalidade' => 'online']) }}"
                           class="inline-flex items-center justify-center gap-2.5 bg-brand-primary hover:bg-sky-700 text-on-primary font-bold px-7 py-4 rounded-2xl shadow-lg shadow-sky-600/20 hover:-translate-y-0.5 transition-all text-sm sm:text-base">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span>Agendar Consulta Online</span>
                        </a>
                    @endif
                    <a href="#especialidades-online"
                       class="inline-flex items-center justify-center gap-2 bg-surface hover:bg-page text-ink font-bold px-6 py-4 rounded-2xl border border-line transition-colors text-sm sm:text-base">
                        Ver Especialidades Disponíveis
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Como Funciona em 3 Etapas --}}
    <section class="py-14 bg-surface border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-bold uppercase tracking-widest text-brand block mb-2">Passo a Passo</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">Como funciona sua Teleconsulta</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-page border border-line/80 rounded-3xl p-6">
                    <div class="w-10 h-10 rounded-xl bg-brand-primary text-on-primary font-black flex items-center justify-center mb-4">1</div>
                    <h3 class="text-lg font-bold text-ink mb-2">Escolha a Especialidade e Horário</h3>
                    <p class="text-sm text-ink-muted leading-relaxed">
                        Acesse o agendamento online, selecione o canal <strong>Consulta Online</strong> e escolha o médico e horário disponíveis.
                    </p>
                </div>

                <div class="bg-page border border-line/80 rounded-3xl p-6">
                    <div class="w-10 h-10 rounded-xl bg-brand-primary text-on-primary font-black flex items-center justify-center mb-4">2</div>
                    <h3 class="text-lg font-bold text-ink mb-2">Receba o Link da Sala Virtual</h3>
                    <p class="text-sm text-ink-muted leading-relaxed">
                        Após a confirmação, você receberá o link exclusivo da videochamada e as orientações de acesso pelo WhatsApp ou e-mail.
                    </p>
                </div>

                <div class="bg-page border border-line/80 rounded-3xl p-6">
                    <div class="w-10 h-10 rounded-xl bg-brand-primary text-on-primary font-black flex items-center justify-center mb-4">3</div>
                    <h3 class="text-lg font-bold text-ink mb-2">Realize sua Consulta com Segurança</h3>
                    <p class="text-sm text-ink-muted leading-relaxed">
                        No horário marcado, acesse o link pelo celular ou computador. Caso necessário, receitas e pedidos de exames podem ser emitidos digitalmente.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Especialidades Disponíveis --}}
    <section id="especialidades-online" class="py-16 bg-page/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10">
                <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Atendimento Remoto</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">Especialidades Disponíveis Online</h2>
            </div>

            @if($consultations->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-start">
                    @foreach($consultations as $item)
                        <x-site.carousel-card
                            :is-grid="true"
                            :image-path="$item->image_path"
                            placeholder="consulta"
                            :title="$item->title"
                            :badge="$item->specialty ?: 'Consulta Online'"
                            :summary="$item->summary ?? 'Atendimento médico por videoconferência com especialista.'"
                            :price="$item->telemedicine_price ?? $item->price"
                            :original-price="$item->original_price"
                            :benefit-card-price="$item->benefit_card_price"
                            :convenio-price="$item->convenio_price"
                            :show-price="$item->show_price ?? true"
                            price-prefix="A partir de"
                            :item-url="url($item->slug)"
                            :href="route('agendamento', ['modalidade' => 'online'])"
                            cta="Agendar Online"
                        />
                    @endforeach
                </div>
            @else
                <div class="bg-surface border border-line rounded-3xl p-10 text-center">
                    <p class="text-ink-muted text-sm mb-4">
                        No momento, nossas especialidades de telemedicina estão sendo configuradas pela equipe clínica.
                    </p>
                    <a href="{{ route('consultas') }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand hover:underline">
                        Ver todas as consultas presenciais →
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- Dúvidas Frequentes (FAQ) com Accordion idêntico ao Cartão de Benefícios --}}
    <section class="py-16 bg-page border-b border-line" x-data="{ activeFaq: null }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Tire suas Dúvidas</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-ink">Dúvidas Frequentes sobre Consulta Online</h2>
            </div>

            <div class="space-y-3">
                <div class="border border-line/90 rounded-2xl overflow-hidden bg-surface">
                    <button type="button" @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full flex items-center justify-between p-4 sm:p-5 text-left bg-page/50 hover:bg-surface-muted/80 transition-colors">
                        <span class="text-sm font-bold text-ink">As receitas e atestados digitais têm validade em farmácias?</span>
                        <svg class="w-4 h-4 text-ink-muted transition-transform" :class="{ 'rotate-180': activeFaq === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="activeFaq === 1" x-cloak class="p-4 sm:p-5 text-xs sm:text-sm text-ink-muted leading-relaxed bg-surface border-t border-line">
                        Sim. Conforme a Resolução CFM nº 2.314/2022, documentos emitidos por médicos com assinatura digital qualificada (padrão ICP-Brasil) possuem plena validade jurídica e são aceitos em farmácias e empresas de todo o Brasil.
                    </div>
                </div>

                <div class="border border-line/90 rounded-2xl overflow-hidden bg-surface">
                    <button type="button" @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full flex items-center justify-between p-4 sm:p-5 text-left bg-page/50 hover:bg-surface-muted/80 transition-colors">
                        <span class="text-sm font-bold text-ink">O que preciso para realizar a consulta?</span>
                        <svg class="w-4 h-4 text-ink-muted transition-transform" :class="{ 'rotate-180': activeFaq === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="activeFaq === 2" x-cloak class="p-4 sm:p-5 text-xs sm:text-sm text-ink-muted leading-relaxed bg-surface border-t border-line">
                        Um celular, tablet ou computador com câmera, microfone e conexão estável à internet, além de um documento oficial com foto para confirmação de identidade no início da chamada.
                    </div>
                </div>

                <div class="border border-line/90 rounded-2xl overflow-hidden bg-surface">
                    <button type="button" @click="activeFaq = (activeFaq === 3 ? null : 3)" class="w-full flex items-center justify-between p-4 sm:p-5 text-left bg-page/50 hover:bg-surface-muted/80 transition-colors">
                        <span class="text-sm font-bold text-ink">E se o médico precisar fazer um exame físico presencial?</span>
                        <svg class="w-4 h-4 text-ink-muted transition-transform" :class="{ 'rotate-180': activeFaq === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="activeFaq === 3" x-cloak class="p-4 sm:p-5 text-xs sm:text-sm text-ink-muted leading-relaxed bg-surface border-t border-line">
                        Caso o profissional identifique a necessidade de exame físico presencial para concluir o diagnóstico com máxima segurança, ele orientará você sobre os próximos passos para o atendimento na unidade da clínica.
                    </div>
                </div>

                <div class="border border-line/90 rounded-2xl overflow-hidden bg-surface">
                    <button type="button" @click="activeFaq = (activeFaq === 4 ? null : 4)" class="w-full flex items-center justify-between p-4 sm:p-5 text-left bg-page/50 hover:bg-surface-muted/80 transition-colors">
                        <span class="text-sm font-bold text-ink">Como recebo meus documentos e receitas após o atendimento?</span>
                        <svg class="w-4 h-4 text-ink-muted transition-transform" :class="{ 'rotate-180': activeFaq === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="activeFaq === 4" x-cloak class="p-4 sm:p-5 text-xs sm:text-sm text-ink-muted leading-relaxed bg-surface border-t border-line">
                        Ao término da teleconsulta, o médico assina digitalmente as receitas, pedidos de exames e laudos, enviando-os diretamente para o seu WhatsApp e e-mail cadastrados, prontos para impressão ou validação por QR Code.
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
