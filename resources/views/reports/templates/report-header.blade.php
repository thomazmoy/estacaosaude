@php
    $siteSetting = \App\Models\SiteSetting::current();
    $logoBase64 = $siteSetting->getLogoBase64();
@endphp
<div class="header">
    <table style="width: 100%; border: none; margin: 0; padding: 0;">
        <tr>
            <td style="border: none; padding: 0; vertical-align: top;">
                @if($logoBase64)
                    <div style="margin-bottom: 6px;">
                        <img src="{{ $logoBase64 }}" alt="{{ $siteSetting->clinic_name ?? 'Clínica Base' }}" style="max-height: 48px; max-width: 200px; object-fit: contain;">
                    </div>
                @else
                    <div class="clinic-name">{{ $siteSetting->clinic_name ?? 'Clínica Base' }}</div>
                @endif
                <div class="report-title">{{ $title }}</div>
                @if(!empty($subtitle))
                    <div style="font-size: 11px; color: #4b5563; margin-top: 2px;">{{ $subtitle }}</div>
                @endif
            </td>
            <td style="border: none; padding: 0; vertical-align: top; text-align: right;">
                <div class="meta-info"><strong>Unidade:</strong> {{ $unit ? $unit->name : 'Todas as Unidades (Consolidado)' }}</div>
                @if(isset($startDate) && isset($endDate))
                    <div class="meta-info"><strong>Período:</strong> {{ $startDate->format('d/m/Y') }} a {{ $endDate->format('d/m/Y') }}</div>
                @endif
                <div class="meta-info"><strong>Emissão:</strong> {{ $emittedAt->format('d/m/Y H:i') }} | <strong>Por:</strong> {{ $emittedBy?->name ?? 'Sistema' }}</div>
            </td>
        </tr>
    </table>
</div>
