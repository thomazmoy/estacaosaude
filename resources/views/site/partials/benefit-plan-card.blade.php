@php
    $isPopular = (bool) $plano->is_popular;
    $hasAnnual = !empty($plano->annual_price) && (float) $plano->annual_price > 0;
    $annualEquivalentMonth = $hasAnnual ? ((float) $plano->annual_price / 12) : null;
    $discountPercent = ($hasAnnual && (float) $plano->monthly_price > 0)
        ? round((1 - ((float) $plano->annual_price / (12 * (float) $plano->monthly_price))) * 100)
        : 0;
@endphp

<div class="h-full w-full flex flex-col justify-between rounded-3xl p-7 sm:p-8 transition-all duration-300 relative {{ $isPopular ? 'border-2 border-sky-500 bg-gradient-to-b from-sky-50/70 via-surface to-surface shadow-xl ring-4 ring-sky-500/10' : 'bg-page border-2 border-line/90 hover:border-line shadow-sm hover:shadow-md' }}">

    {{-- Badge de Destaque Superior (Apenas o Plano Mais Popular) --}}
    @if($isPopular)
        <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-gradient-to-r from-sky-600 to-sky-500 text-white text-[11px] font-extrabold uppercase tracking-wider px-4 py-1 rounded-full shadow-md flex items-center gap-1.5 whitespace-nowrap z-10 border border-sky-300/30">
            <svg class="w-3.5 h-3.5 fill-accent" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <span>Mais Escolhido</span>
        </div>
    @endif

    {{-- Corpo Superior com Flex-1 para Manter Alturas 100% Homogêneas --}}
    <div class="flex-1 flex flex-col">
        {{-- Título do Plano e Badge de Custo-Benefício --}}
        <div class="flex items-center justify-between gap-2 mb-4 min-h-[32px]">
            <span class="{{ $isPopular ? 'bg-sky-600 text-white' : 'bg-sky-100 text-brand-strong' }} text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider truncate">
                {{ $plano->title }}
            </span>
            @if($isPopular)
                <span class="text-[10px] font-bold text-brand-strong bg-sky-100/90 px-2 py-0.5 rounded-md shrink-0">
                    Melhor Custo-Benefício
                </span>
            @endif
        </div>

        {{-- Bloco de Demonstração de Preço (Altura mínima de 76px para alinhamento) --}}
        <div class="mb-5 min-h-[76px] flex flex-col justify-center">
            {{-- Exibição Mensal --}}
            <div x-show="billing === 'monthly'" class="transition-opacity duration-200">
                <div class="flex items-baseline gap-1">
                    <span class="text-3xl sm:text-4xl font-extrabold text-ink">
                        R$ {{ number_format((float) ($plano->monthly_price ?? 0), 2, ',', '.') }}
                    </span>
                    <span class="text-xs text-ink-muted font-medium">/mês</span>
                </div>
                <span class="text-[11px] text-slate-400 block mt-1">Cobrança mensal sem carência</span>
            </div>

            {{-- Exibição Anual --}}
            <div x-show="billing === 'annual'" class="transition-opacity duration-200" style="display: none;">
                @if($hasAnnual)
                    <div class="flex items-baseline gap-1">
                        <span class="text-3xl sm:text-4xl font-extrabold text-ink">
                            R$ {{ number_format((float) $plano->annual_price, 2, ',', '.') }}
                        </span>
                        <span class="text-xs text-ink-muted font-medium">/ano</span>
                    </div>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-xs text-emerald-700 font-semibold">
                            R$ {{ number_format((float) $annualEquivalentMonth, 2, ',', '.') }}/mês
                        </span>
                        @if($discountPercent > 0)
                            <span class="text-[10px] font-bold bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded">
                                -{{ $discountPercent }}% OFF
                            </span>
                        @endif
                    </div>
                @else
                    <div class="flex items-baseline gap-1">
                        <span class="text-3xl sm:text-4xl font-extrabold text-ink">
                            R$ {{ number_format((float) (($plano->monthly_price ?? 0) * 12), 2, ',', '.') }}
                        </span>
                        <span class="text-xs text-ink-muted font-medium">/ano</span>
                    </div>
                    <span class="text-[11px] text-slate-400 block mt-1">Consulte parcelamento anual</span>
                @endif
            </div>
        </div>

        {{-- Resumo do Plano (Altura uniforme de 44px) --}}
        <div class="min-h-[44px] mb-5">
            <p class="text-xs text-ink-muted leading-relaxed">
                {{ $plano->summary ?: 'Proteção acessível e economia imediata para suas necessidades médicas regulares.' }}
            </p>
        </div>

        {{-- Vantagens Inclusas --}}
        @if(is_array($plano->benefits_list) && count($plano->benefits_list) > 0)
            <div class="border-t border-line/60 pt-4 mb-6 flex-1">
                <span class="text-xs font-bold text-ink block mb-3 uppercase tracking-wide">Vantagens Inclusas:</span>
                <ul class="space-y-2.5 text-xs text-ink">
                    @foreach($plano->benefits_list as $vantagem)
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-brand shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span class="leading-snug">{{ $vantagem }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @else
            <div class="flex-1"></div>
        @endif
    </div>

    {{-- Footer com Botões de Conversão e Link de Detalhes --}}
    <div class="border-t border-line/60 pt-5 mt-auto space-y-2.5">
        @if($settings->whatsapp)
            @php
                $cleanWhatsapp = preg_replace('/[^0-9]/', '', $settings->whatsapp);
                $wppPlanMessage = "Olá! Gostaria de contratar o plano *{$plano->title}* do {$settings->benefit_card_title} da {$settings->clinic_name}. Como posso prosseguir com a adesão?";
            @endphp
            <a href="https://wa.me/55{{ $cleanWhatsapp }}?text={{ urlencode($wppPlanMessage) }}"
               target="_blank" rel="noopener noreferrer"
               class="w-full inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3.5 px-4 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-xs sm:text-sm tracking-wide uppercase group">
                <x-site.whatsapp-icon class="w-4 h-4 text-white" />
                <span>CONTRATAR NO WHATSAPP</span>
            </a>
        @endif

        <a href="#solicitar"
           onclick="document.getElementById('plan_id').value = '{{ $plano->id }}';"
           class="w-full inline-flex items-center justify-center gap-2 {{ $isPopular ? 'bg-sky-600 hover:bg-sky-700 text-white shadow-sm hover:shadow-md' : 'bg-slate-900 hover:bg-sky-600 text-white shadow-xs' }} font-bold py-3 px-4 rounded-xl transition-all duration-200 text-xs sm:text-sm tracking-wide uppercase">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>QUERO ESTE PLANO</span>
        </a>

        <div class="text-center pt-1">
            <a href="{{ url($plano->slug) }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand hover:text-brand-strong transition-colors group">
                <span>Conhecer mais detalhes</span>
                <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</div>
