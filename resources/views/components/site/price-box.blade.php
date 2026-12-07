@props([
    'price' => null,
    'originalPrice' => null,
    'benefitCardPrice' => null,
    'convenioPrice' => null,
    'mode' => null,
    'cardName' => null,
    'compact' => false,
    'showCardLink' => null,
    'paymentNote' => null,
])

@php
    $currentSettings = isset($settings) ? $settings : \App\Models\SiteSetting::current();
    $mode = $mode ?: ($currentSettings->featured_price_mode ?? 'particular');
    $cardName = $cardName ?: ($currentSettings->benefit_card_name ?: 'Cartão de Benefícios');
    $showCardLink = $showCardLink ?? ! $compact;

    $priceValue = $price !== null && (float) $price > 0 ? (float) $price : null;
    $cardValue = $benefitCardPrice !== null && (float) $benefitCardPrice > 0 ? (float) $benefitCardPrice : null;
    $originalValue = $originalPrice !== null ? (float) $originalPrice : null;
    $benefitCardEnabled = (bool) ($currentSettings->benefit_card_enabled ?? true);
    $convenioEnabled = (bool) ($currentSettings->convenios_enabled ?? true);

    if (! $benefitCardEnabled) {
        $cardValue = null;
    }

    $baseValue = $priceValue ?? ($originalValue !== null && $originalValue > 0 ? $originalValue : null);

    $hasDiscount = $priceValue && $originalValue && $originalValue > $priceValue;
    $discountPercent = $hasDiscount ? (int) round((($originalValue - $priceValue) / $originalValue) * 100) : 0;
    $savings = $baseValue && $cardValue && $baseValue > $cardValue ? $baseValue - $cardValue : null;

    $format = fn (float $value): string => 'R$ '.number_format($value, 2, ',', '.');

    $particularRow = $baseValue ? [
        'tone' => 'particular',
        'label' => 'Particular',
        'value' => $format($baseValue),
        'old' => $hasDiscount ? $format($originalValue) : null,
        'badge' => $hasDiscount ? '-'.$discountPercent.'%' : null,
        'sub' => null,
    ] : null;

    $cardRow = $cardValue ? [
        'tone' => 'card',
        'label' => $cardName,
        'value' => $format($cardValue),
        'old' => null,
        'badge' => null,
        'sub' => $savings ? 'Economize '.$format($savings) : null,
    ] : null;

    $rows = match (true) {
        $mode === 'both' && $cardRow && $particularRow => [$particularRow, $cardRow],
        $mode === 'benefit_card' && $cardRow => [$cardRow],
        (bool) $particularRow => [$particularRow],
        (bool) $cardRow => [$cardRow],
        default => [],
    };

    $hasCardRow = collect($rows)->contains(fn (array $row): bool => $row['tone'] === 'card');
    $primaryCount = count($rows);

    if ($convenioEnabled && $convenioPrice !== null && $convenioPrice !== '') {
        $rows[] = [
            'tone' => 'convenio',
            'label' => 'Convênio',
            'value' => (float) $convenioPrice > 0 ? $format((float) $convenioPrice) : 'Cobertura integral',
            'old' => null,
            'badge' => null,
            'sub' => null,
        ];
    }

    $toneClasses = [
        'particular' => 'bg-surface',
        'card' => 'bg-emerald-50',
        'convenio' => 'bg-page',
    ];
@endphp

@if(count($rows) > 0)
    <div {{ $attributes }}>
        @php
            $hasConvenioRow = collect($rows)->contains(fn (array $row): bool => $row['tone'] === 'convenio');
            $showParticularLabel = $hasConvenioRow || $hasCardRow;
            $labelSize = $compact ? 'text-xs' : 'text-sm';
        @endphp
        <div class="{{ $compact ? 'flex flex-wrap items-end justify-between gap-x-4 gap-y-3' : 'flex flex-col gap-2' }}">
            @foreach($rows as $row)
                @php
                    $isFeatured = $row['tone'] === 'card' || ($row['tone'] === 'particular' && $primaryCount === 1);
                    $valueSize = $isFeatured
                        ? ($compact ? 'text-xl' : ($row['tone'] === 'card' ? 'text-xl' : 'text-3xl'))
                        : ($compact ? 'text-lg' : 'text-xl');
                    $valueColor = $row['tone'] === 'card' ? 'text-emerald-700' : 'text-ink';
                @endphp
                @if($row['tone'] === 'particular' && ! $compact && $showParticularLabel)
                    <div class="flex items-center justify-between gap-3 px-3 py-1">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 {{ $labelSize }} font-semibold text-ink-muted whitespace-nowrap">
                                <span>{{ $row['label'] }}</span>
                                @if($row['badge'])
                                    <span class="text-[10px] font-extrabold bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded-full">{{ $row['badge'] }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            @if($row['old'])
                                <div class="text-xs text-slate-400 line-through whitespace-nowrap leading-tight">{{ $row['old'] }}</div>
                            @endif
                            <div class="{{ $valueSize }} {{ $valueColor }} font-black tracking-tight whitespace-nowrap leading-tight">{{ $row['value'] }}</div>
                        </div>
                    </div>
                @elseif($row['tone'] === 'convenio' && ! $compact)
                    <div class="flex items-center justify-between gap-3 px-3 py-1">
                        <span class="{{ $labelSize }} font-semibold text-ink-muted whitespace-nowrap">{{ $row['label'] }}</span>
                        <span class="{{ $valueSize }} {{ $valueColor }} font-black tracking-tight whitespace-nowrap leading-tight">{{ $row['value'] }}</span>
                    </div>
                @elseif($row['tone'] === 'particular')
                    <div class="{{ $compact ? 'py-1' : 'py-1.5' }}">
                        @if($showParticularLabel)
                            <div class="{{ $labelSize }} font-semibold text-ink-muted leading-tight mb-0.5">{{ $row['label'] }}</div>
                        @endif
                        @if($row['old'])
                            <div class="{{ $labelSize }} text-slate-400 line-through whitespace-nowrap leading-tight mb-0.5">{{ $row['old'] }}</div>
                        @endif
                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                            <span class="{{ $valueSize }} {{ $valueColor }} font-black tracking-tight whitespace-nowrap leading-tight">{{ $row['value'] }}</span>
                            @if($row['badge'])
                                <span class="text-[10px] font-extrabold bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded-full whitespace-nowrap">{{ $row['badge'] }}</span>
                            @endif
                        </div>
                    </div>
                @elseif($row['tone'] === 'convenio')
                    <div class="ml-auto text-right {{ $compact ? 'py-1' : 'py-1.5' }}">
                        <div class="{{ $labelSize }} font-semibold text-ink-muted leading-tight mb-0.5">{{ $row['label'] }}</div>
                        <div class="{{ $valueSize }} {{ $valueColor }} font-black tracking-tight whitespace-nowrap leading-tight">{{ $row['value'] }}</div>
                    </div>
                @else
                    <div class="{{ $compact ? 'order-last basis-full' : '' }} bg-emerald-50 rounded-xl px-3 {{ $compact ? 'py-2.5' : 'py-3.5' }}">
                        <div class="flex items-center gap-1.5 {{ $compact ? 'text-xs' : 'text-sm' }} font-semibold text-emerald-900 leading-tight whitespace-nowrap">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                            <span>{{ $row['label'] }}</span>
                        </div>
                        <div class="mt-1 flex flex-wrap items-baseline justify-between gap-x-3 gap-y-0.5">
                            <span class="{{ $compact ? 'text-2xl' : 'text-4xl' }} text-emerald-700 font-black tracking-tight whitespace-nowrap leading-tight">{{ $row['value'] }}</span>
                            @if($row['sub'])
                                <span class="text-[11px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-md whitespace-nowrap">{{ $row['sub'] }}</span>
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        @if($hasCardRow && $showCardLink)
            <a href="{{ route('cartao-de-beneficios') }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-block text-xs font-bold text-emerald-700 hover:text-emerald-800 underline">Assinar o {{ $cardName }} &rarr;</a>
        @endif

        @if($paymentNote)
            <p class="text-[11px] text-ink-muted mt-2">{{ $paymentNote }}</p>
        @endif
    </div>
@endif
