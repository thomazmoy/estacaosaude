<x-filament-panels::page>
    @php
        $viewData = $this->getViewData();
        $report = $viewData['report'];
        $units = $viewData['units'];
        $isSuperAdmin = auth()->user()?->isSuperAdmin();
    @endphp

    {{-- Filtros --}}
    <div class="fi-fin-card">
        <div class="fi-fin-filter-grid">
            <div class="fi-fin-filter-item">
                <label class="fi-fin-label">Data de Referência</label>
                <input type="date" wire:model.live="referenceDate" class="fi-fin-input">
            </div>

            @if($isSuperAdmin && count($units) > 0)
                <div class="fi-fin-filter-item">
                    <label class="fi-fin-label">Unidade da Clínica</label>
                    <select wire:model.live="selectedUnitId" class="fi-fin-select">
                        <option value="">Todas as Unidades (Consolidado)</option>
                        @foreach($units as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>
    </div>

    {{-- Cards KPIs --}}
    <div class="fi-fin-kpi-grid">
        <div class="fi-fin-kpi-card fi-fin-kpi-sky">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Total em Aberto</span>
                <span class="fi-fin-badge fi-fin-badge-sky">Títulos</span>
            </div>
            <div class="fi-fin-kpi-value" style="font-family: monospace;">{{ $report['total_open_cents']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">{{ $report['total_titles_count'] }} títulos cadastrados</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-rose">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Total Vencido em Atraso</span>
                <span class="fi-fin-badge fi-fin-badge-rose">Inadimplência</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #e11d48; font-family: monospace;">{{ $report['total_overdue_cents']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">{{ $report['overdue_titles_count'] }} títulos vencidos</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-amber">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Taxa de Inadimplência</span>
                <span class="fi-fin-badge fi-fin-badge-amber">Atraso %</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #d97706;">{{ $report['delinquency_rate'] }}%</div>
            <div class="fi-fin-kpi-subtitle">Vencido sobre o total em aberto</div>
        </div>
    </div>

    {{-- Tabela de Faixas de Atraso (Aging Buckets) --}}
    <div class="fi-fin-table-wrapper">
        <div class="fi-fin-table-header">
            <h3 class="fi-fin-section-title" style="margin-bottom: 0;">Estratificação por Faixas de Vencimento (Aging)</h3>
        </div>

        <table class="fi-fin-table">
            <thead>
                <tr>
                    <th>Faixa de Atraso</th>
                    <th class="fi-fin-text-center">Quantidade de Títulos</th>
                    <th class="fi-fin-text-right">Saldo Devedor Total</th>
                    <th class="fi-fin-text-right">% do Saldo em Aberto</th>
                </tr>
            </thead>
            <tbody>
                @foreach($report['buckets'] as $key => $bucket)
                    <tr>
                        <td>
                            @if($key === 'current')
                                <span class="fi-fin-badge fi-fin-badge-emerald">{{ $bucket['label'] }}</span>
                            @elseif($key === 'days_1_30')
                                <span class="fi-fin-badge fi-fin-badge-amber">{{ $bucket['label'] }}</span>
                            @else
                                <span class="fi-fin-badge fi-fin-badge-rose">{{ $bucket['label'] }}</span>
                            @endif
                        </td>
                        <td class="fi-fin-text-center font-bold">{{ $bucket['count'] }}</td>
                        <td class="fi-fin-text-right font-black" style="font-family: monospace; font-size: 0.95rem; {{ $key !== 'current' ? 'color: #e11d48;' : 'color: #059669;' }}">
                            {{ $bucket['amount']->format() }}
                        </td>
                        <td class="fi-fin-text-right font-bold">{{ $bucket['percentage'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Listagem Nominal de Títulos Vencidos --}}
    <div class="fi-fin-table-wrapper">
        <div class="fi-fin-table-header">
            <h3 class="fi-fin-section-title" style="margin-bottom: 0;">Títulos Vencidos em Aberto (Ordenados por Atraso)</h3>
            <span class="fi-fin-badge fi-fin-badge-rose">{{ count($report['overdue_receivables']) }} título(s)</span>
        </div>

        <table class="fi-fin-table">
            <thead>
                <tr>
                    <th style="width: 110px;">Nº Título</th>
                    <th>Paciente / Sacado</th>
                    <th>CPF</th>
                    <th>Telefone</th>
                    <th class="fi-fin-text-center">Vencimento</th>
                    <th class="fi-fin-text-center">Dias em Atraso</th>
                    <th class="fi-fin-text-right">Saldo Devedor</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['overdue_receivables'] as $item)
                    <tr>
                        <td style="font-family: monospace; font-weight: bold;">{{ $item['title_number'] }}</td>
                        <td>
                            <strong>{{ $item['client_name'] }}</strong>
                            @if(!empty($item['convenio_name']))
                                <span style="display: block; font-size: 0.75rem; color: #6b7280;">Convênio: {{ $item['convenio_name'] }}</span>
                            @endif
                        </td>
                        <td style="font-family: monospace; font-size: 0.85rem;">{{ $item['client_cpf'] }}</td>
                        <td>{{ $item['client_phone'] }}</td>
                        <td class="fi-fin-text-center">{{ $item['due_date']->format('d/m/Y') }}</td>
                        <td class="fi-fin-text-center font-black" style="color: #e11d48;">
                            {{ $item['days_overdue'] }} dias
                        </td>
                        <td class="fi-fin-text-right font-black" style="color: #e11d48; font-family: monospace; font-size: 0.95rem;">
                            {{ $item['balance']->format() }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="fi-fin-text-center" style="padding: 2.5rem; color: #9ca3af;">
                            Nenhum título vencido em aberto encontrado. Parabéns, inadimplência zerada!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
