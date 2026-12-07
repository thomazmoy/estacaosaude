@props([
    'imagePath' => null,
    'placeholder',
    'title',
    'summary' => null,
    'badge' => null,
    'price' => null,
    'originalPrice' => null,
    'benefitCardPrice' => null,
    'convenioPrice' => null,
    'pricePrefix' => null,
    'itemUrl' => null,
    'url' => null,
    'href' => null,
    'cta' => 'Agendar',
    'accent' => 'sky',
    'isGrid' => false,
    'showPrice' => null,
])

@php
    $currentSettings = isset($settings) ? $settings : \App\Models\SiteSetting::current();
    $globalShowPrices = (bool) ($currentSettings->show_prices_on_site ?? true);

    $servicePriceEnabled = match ($placeholder ?? '') {
        'consulta' => (bool) ($currentSettings->show_consultation_prices ?? true),
        'exame' => (bool) ($currentSettings->show_exam_prices ?? true),
        'terapia' => (bool) ($currentSettings->show_therapy_prices ?? true),
        'odontologia' => (bool) ($currentSettings->show_dentistry_prices ?? true),
        'combo' => (bool) ($currentSettings->show_combo_prices ?? true),
        default => true,
    };
    $itemShowPrice = $showPrice === null ? true : (bool) $showPrice;
    $showPrices = $globalShowPrices && $servicePriceEnabled && $itemShowPrice;

    $img = $imagePath ? asset('storage/'.ltrim($imagePath, '/')) : asset('images/placeholders/'.$placeholder.'.jpg');
    $hasDiscount = $showPrices && $originalPrice && $price && (float) $originalPrice > (float) $price;
    $targetUrl = $itemUrl ?? $url ?? null;
    $onlineBookingEnabled = (bool) ($currentSettings->online_booking_enabled ?? true);
    $isDefaultAppointment = ! $href || $href === route('agendamento');
    $finalHref = ($onlineBookingEnabled || ! $isDefaultAppointment)
        ? ($href ?? route('agendamento'))
        : $currentSettings->getWhatsappAppointmentUrl(serviceName: $title);
    $isExternal = ! $onlineBookingEnabled && $isDefaultAppointment;
@endphp

{{-- Card com imagem e links --}}
<article @if(!$isGrid) data-card @endif
         class="{{ $isGrid ? 'w-full' : 'snap-start shrink-0 w-[82%] sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)]' }} bg-surface border border-line/80 hover:border-sky-300 rounded-2xl overflow-hidden shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col group">
    <div class="relative aspect-[4/3] overflow-hidden bg-surface-muted">
        @if($targetUrl)
            <a href="{{ $targetUrl }}" class="block w-full h-full" title="Ver detalhes de {{ $title }}">
        @endif
        <img src="{{ $img }}" alt="{{ $title }}" loading="lazy"
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
             onerror="this.onerror=null;this.src='{{ asset('images/placeholders/'.$placeholder.'.jpg') }}'">
        @if($targetUrl)
            </a>
        @endif
        @if($badge)
            <span class="absolute top-3 left-3 bg-surface/90 backdrop-blur text-brand-strong text-[11px] font-bold px-2.5 py-1 rounded-full shadow-xs pointer-events-none">{{ $badge }}</span>
        @endif
        @if($hasDiscount)
            <span class="absolute top-3 right-3 bg-emerald-500 text-white text-[11px] font-bold px-2.5 py-1 rounded-full shadow-xs pointer-events-none">
                -{{ round((1 - (float) $price / (float) $originalPrice) * 100) }}%
            </span>
        @endif
    </div>

    <div class="p-5 flex flex-col flex-1 justify-between">
        <div>
            <h3 class="text-lg font-bold text-ink mb-2 leading-snug">
                @if($targetUrl)
                    <a href="{{ $targetUrl }}" class="hover:text-brand transition-colors">
                        {{ $title }}
                    </a>
                @else
                    {{ $title }}
                @endif
            </h3>
            {{ $slot ?? '' }}
        </div>
        <div class="pt-3.5 mt-4 border-t border-line flex flex-col gap-2.5">
            {{-- Bloco de Preços (segue a modalidade definida em Configurações da Clínica) --}}
            @if($showPrices)
                @if($price || $originalPrice || $benefitCardPrice || $convenioPrice !== null)
                    <x-site.price-box
                        :price="$price"
                        :original-price="$originalPrice"
                        :benefit-card-price="$benefitCardPrice"
                        :convenio-price="$convenioPrice"
                        :compact="true"
                    />
                @else
                    <span class="text-xs text-slate-400 font-medium px-1">Consulte valor</span>
                @endif
            @endif

            {{-- Botões de Ação lado a lado --}}
            <div class="flex items-center gap-2">
                @if($targetUrl)
                    <a href="{{ $targetUrl }}" class="flex-1 inline-flex items-center justify-center text-xs font-semibold text-ink hover:text-brand bg-surface-muted hover:bg-line py-2.5 px-3 rounded-xl transition-all duration-200" title="Ver detalhes de {{ $title }}">
                        <span>Detalhes</span>
                    </a>
                @endif
                <a href="{{ $finalHref }}" target="_blank" rel="noopener noreferrer" class="{{ $targetUrl ? 'flex-1' : 'w-full' }} inline-flex items-center justify-center gap-1.5 text-xs font-semibold text-white {{ $isExternal ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-sky-600 hover:bg-sky-700' }} py-2.5 px-3 rounded-xl shadow-xs hover:shadow-md transition-all duration-200 shrink-0">
                    @if($isExternal)
                        <x-site.whatsapp-icon class="w-3.5 h-3.5 fill-current" />
                    @else
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    @endif
                    <span>{{ $cta }}</span>
                </a>
            </div>
        </div>
    </div>
</article>
