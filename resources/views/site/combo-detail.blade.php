@extends('layouts.site')

@section('meta_title', $model->meta_title ?? ($model->title . ' | Combos Promocionais | ' . $settings->clinic_name))
@section('meta_description', $model->meta_description ?? ($model->summary ?? 'Check-up e pacote preventivo ' . $model->title . ' na ' . $settings->clinic_name))

@section('content')
    @php
        $showPrices = ($settings->show_prices_on_site ?? true) && ($settings->show_combo_prices ?? true) && ($model->show_price ?? true);
        $hasDiscount = $showPrices && $model->original_price && $model->price && ($model->original_price > $model->price);
        $discountPercent = $hasDiscount ? round((($model->original_price - $model->price) / $model->original_price) * 100) : 0;
        $cleanWhatsapp = preg_replace('/[^0-9]/', '', $settings->whatsapp ?? '');
        $whatsappMessage = urlencode("Olá! Gostaria de mais informações e agendar o pacote *" . $model->title . "* na " . $settings->clinic_name . ".");
    @endphp

    {{-- Hero Section / Cabeçalho do Serviço --}}
    <section class="relative bg-gradient-to-b from-sky-50/80 via-surface to-page/50 pt-10 pb-12 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-ink-muted mb-6 font-medium">
                <a href="{{ route('home') }}" class="hover:text-brand transition-colors">Início</a>
                <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('combos') }}" class="hover:text-brand transition-colors">Combos Promocionais</a>
                <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-ink truncate font-semibold">{{ $model->title }}</span>
            </nav>

            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 bg-sky-100/80 border border-sky-200/70 text-brand-strong text-xs font-bold px-3 py-1.5 rounded-full mb-4 shadow-2xs">
                    <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span>Área / Especialidade: {{ $model->specialty ?? 'Check-up Preventivo Integrado' }}</span>
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-ink tracking-tight leading-tight mb-4">
                    {{ $model->title }}
                </h1>
                @if($model->summary)
                    <p class="text-base sm:text-lg text-ink-muted leading-relaxed font-normal">
                        {{ $model->summary }}
                    </p>
                @endif
            </div>
        </div>
    </section>

    {{-- Conteúdo Principal e Sidebar de Conversão --}}
    <section class="py-12 lg:py-16 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                {{-- Coluna Principal (Conteúdo e Procedimentos) --}}
                <div class="lg:col-span-8 space-y-10">

                    {{-- Imagem do Pacote --}}
                    @if($model->image_path)
                        <div class="relative rounded-3xl overflow-hidden shadow-lg border border-line max-h-[420px] bg-surface-muted group">
                            <img src="{{ asset('storage/' . ltrim($model->image_path, '/')) }}" alt="{{ $model->title }}" class="w-full h-full object-cover group-hover:scale-102 transition-transform duration-500">
                            @if($hasDiscount)
                                <div class="absolute top-4 right-4 bg-emerald-600 text-white text-xs font-black px-3.5 py-1.5 rounded-full shadow-lg flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                    <span>ECONOMIZE {{ $discountPercent }}%</span>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Box em Destaque: Procedimentos Inclusos no Pacote --}}
                    @if($model->items->isNotEmpty())
                        <div class="bg-gradient-to-br from-sky-50/90 via-page/60 to-surface border-2 border-sky-100 rounded-3xl p-6 sm:p-8 shadow-xs">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-5 border-b border-sky-100/80">
                                <div>
                                    <span class="text-xs font-bold text-brand-strong uppercase tracking-widest block mb-1">Pacote Completo</span>
                                    <h2 class="text-xl sm:text-2xl font-black text-ink tracking-tight flex items-center gap-2.5">
                                        <svg class="w-6 h-6 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                        Procedimentos Inclusos neste Pacote
                                    </h2>
                                </div>
                                <span class="self-start sm:self-auto bg-sky-600 text-white text-xs font-bold px-3.5 py-1.5 rounded-full shadow-2xs">
                                    {{ $model->items->count() }} {{ $model->items->count() === 1 ? 'Procedimento' : 'Procedimentos' }}
                                </span>
                            </div>

                            <p class="text-sm text-ink-muted mb-6">
                                Ao contratar este check-up integrado, você realiza todos os procedimentos abaixo com agilidade, laudos centralizados e excelente economia em relação aos exames avulsos:
                            </p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                @foreach($model->items as $index => $item)
                                    <div class="bg-surface border border-line/80 rounded-2xl p-4 flex items-start gap-3.5 shadow-2xs hover:border-sky-300 hover:shadow-xs transition-all">
                                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5 font-bold">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">
                                                {{ match($item->item_type) { 'consultation' => 'Consulta Médica', 'exam' => 'Exame Clínico', default => 'Procedimento' } }}
                                            </span>
                                            <h3 class="text-sm font-bold text-ink leading-snug">
                                                {{ $item->display_title }}
                                            </h3>
                                            <span class="text-[11px] text-emerald-600 font-semibold block mt-1">✓ 100% Incluso</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Descrição Detalhada Formatada (RichEditor TipTap) --}}
                    @if($model->content)
                        <div class="bg-surface border border-line rounded-3xl p-6 sm:p-8 shadow-xs space-y-4">
                            <h2 class="text-xl font-bold text-ink pb-3 border-b border-line flex items-center gap-2">
                                <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Detalhes e Orientações deste Check-up
                            </h2>
                            <div class="rich-text-content prose prose-slate max-w-none text-ink leading-relaxed text-sm sm:text-base">
                                {!! $model->content !!}
                            </div>
                        </div>
                    @endif

                    {{-- Diferenciais da Clínica Base --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4">
                        <div class="bg-page border border-line/80 rounded-2xl p-5 text-center">
                            <div class="w-10 h-10 rounded-xl bg-sky-100 text-brand mx-auto flex items-center justify-center mb-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h4 class="text-sm font-bold text-ink mb-1">Agilidade e Pontualidade</h4>
                            <p class="text-xs text-ink-muted">Fluxo otimizado para você realizar seus exames sem esperas cansativas.</p>
                        </div>
                        <div class="bg-page border border-line/80 rounded-2xl p-5 text-center">
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 mx-auto flex items-center justify-center mb-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <h4 class="text-sm font-bold text-ink mb-1">Médicos Titulados</h4>
                            <p class="text-xs text-ink-muted">Especialistas experientes e laudos precisos com rigor científico.</p>
                        </div>
                        <div class="bg-page border border-line/80 rounded-2xl p-5 text-center">
                            <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 mx-auto flex items-center justify-center mb-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            </div>
                            <h4 class="text-sm font-bold text-ink mb-1">Facilidade de Pagamento</h4>
                            <p class="text-xs text-ink-muted">Parcele no cartão de crédito ou aproveite descontos especiais no Pix.</p>
                        </div>
                    </div>

                </div>

                {{-- Coluna Lateral de Conversão (Sticky Sidebar) --}}
                <div class="lg:col-span-4 sticky top-28 space-y-6">

                    <div class="bg-surface rounded-3xl p-6 sm:p-7 border-2 border-sky-100 shadow-xl relative overflow-hidden">
                        {{-- Detalhe visual de destaque --}}
                        <div class="absolute top-0 right-0 w-32 h-32 bg-sky-50 rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>

                        <div class="relative z-10">
                            <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-brand-strong bg-sky-50 px-2.5 py-1 rounded-md mb-3">
                                Condição Especial do Pacote
                            </span>

                            {{-- Bloco de Preço --}}
                            <div class="mb-6 pb-6 border-b border-line">
                                @if($showPrices && ($model->price || $model->original_price || $model->benefit_card_price || $model->convenio_price !== null))
                                    <x-site.price-box
                                        :price="$model->price"
                                        :original-price="$model->original_price"
                                        :benefit-card-price="$model->benefit_card_price"
                                        :convenio-price="$model->convenio_price"
                                        payment-note="Valor total incluindo todos os procedimentos do pacote."
                                    />
                                @else
                                    <div class="py-2">
                                        <span class="text-xl font-bold text-ink block">Check-up Integrado</span>
                                        <p class="text-xs text-ink-muted mt-1">Consulte condições especiais de atendimento e formas facilitadas de pagamento.</p>
                                    </div>
                                @endif
                            </div>

                            {{-- Botões de Chamada para Ação (CTAs) --}}
                            <div class="space-y-3 mb-6">
                                @if($settings->online_booking_enabled ?? true)
                                    <a href="{{ route('agendamento') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-4 rounded-2xl shadow-lg shadow-emerald-600/20 hover:shadow-xl hover:shadow-emerald-600/30 hover:-translate-y-0.5 transition-all duration-200 text-sm sm:text-base text-center group">
                                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>Agendar Check-up Online</span>
                                    </a>

                                    @if($settings->whatsapp)
                                        <a href="https://wa.me/55{{ $cleanWhatsapp }}?text={{ $whatsappMessage }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 bg-page hover:bg-surface-muted text-ink hover:text-ink font-semibold px-5 py-3 rounded-2xl border border-line transition-colors text-xs sm:text-sm text-center">
                                            <x-site.whatsapp-icon class="w-4 h-4 text-emerald-500" />
                                            <span>Contato Via WhatsApp</span>
                                        </a>
                                    @endif
                                @elseif($settings->whatsapp)
                                    <a href="https://wa.me/55{{ $cleanWhatsapp }}?text={{ $whatsappMessage }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-4 rounded-2xl shadow-lg shadow-emerald-600/20 hover:shadow-xl hover:shadow-emerald-600/30 hover:-translate-y-0.5 transition-all duration-200 text-sm sm:text-base text-center group">
                                        <x-site.whatsapp-icon class="w-5 h-5 text-white" />
                                        <span>Agendar Check-up pelo WhatsApp</span>
                                    </a>
                                @endif
                            </div>

                            {{-- Selos de Garantia e Confiança --}}
                            <div class="space-y-2.5 pt-4 border-t border-line text-xs text-ink-muted">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Confirmação rápida por WhatsApp</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Horários flexíveis de segunda a sábado</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Atendimento acolhedor sem filas</span>
                                </div>
                            </div>

                            {{-- Destaque do Cartão de Benefícios --}}
                            @if($settings->benefit_card_enabled ?? true)
                                <div class="mt-6 p-4 rounded-2xl bg-surface-muted/60 border border-line">
                                    <div class="flex items-start gap-2.5">
                                        <div class="w-6 h-6 rounded-lg bg-surface border border-line text-brand flex items-center justify-center shrink-0 text-xs font-black shadow-2xs">
                                            <svg class="w-3.5 h-3.5 text-brand" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="text-xs font-bold text-ink block">Descontos no {{ $settings->benefit_card_title }}</span>
                                            <p class="text-[11px] text-ink-muted leading-tight mt-0.5">
                                                Apresente seu cartão na recepção para garantir descontos exclusivos neste check-up.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>

                    {{-- Card de Dúvidas / Fale Conosco Rápido --}}
                    <div class="bg-page border border-line/80 rounded-3xl p-5 text-center">
                        <span class="text-xs text-ink-muted block mb-1">Tire Suas Dúvidas</span>
                        <a href="tel:{{ preg_replace('/[^0-9]/', '', $settings->phone ?? '') }}" class="text-base font-bold text-brand-strong hover:text-brand-strong inline-flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ $settings->phone ?? '(91) 9810-0579' }}</span>
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </section>

    {{-- Banner CTA Final de Fechamento --}}
    <section class="bg-gradient-to-r from-sky-900 to-slate-900 py-14 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl sm:text-3xl font-black mb-3">Pronto para agendar o {{ $model->title }}?</h2>
            <p class="text-chrome-muted text-sm sm:text-base max-w-2xl mx-auto mb-8">
                Cuidar da saúde preventivamente é a melhor decisão. Escolha seu horário com rapidez e garanta o atendimento da nossa equipe médica.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                @if($settings->online_booking_enabled ?? true)
                    <a href="{{ route('agendamento') }}" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-sky-500 hover:bg-sky-400 text-white font-bold px-8 py-3.5 rounded-xl shadow-lg transition-all text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Agendar Agora Online</span>
                    </a>
                @elseif($settings->whatsapp)
                    <a href="https://wa.me/55{{ $cleanWhatsapp }}?text={{ $whatsappMessage }}" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-400 text-white font-bold px-8 py-3.5 rounded-xl shadow-lg transition-all text-sm">
                        <x-site.whatsapp-icon class="w-4 h-4 text-white" />
                        <span>Agendar pelo WhatsApp</span>
                    </a>
                @endif
                <a href="{{ route('combos') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white font-medium px-6 py-3.5 rounded-xl transition-colors text-sm">
                    <span>Ver Outros Check-ups</span>
                </a>
            </div>
        </div>
    </section>
@endsection
