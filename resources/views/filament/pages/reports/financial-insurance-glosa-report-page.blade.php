<x-filament-panels::page>
    @php
        $viewData = $this->getViewData();
        $report = $viewData['report'];
        $units = $viewData['units'];
        $convenios = $viewData['convenios'];
        $isSuperAdmin = auth()->user()?->isSuperAdmin();
    @endphp

    {{-- Filtros Rápidos --}}
    <div class="fi-fin-card">
        <div class="fi-fin-filter-grid">
            <div class="fi-fin-filter-item">
                <label class="fi-fin-label">Data Inicial</label>
                <input type="date" wire:model.live="startDate" class="fi-fin-input">
            </div>

            <div class="fi-fin-filter-item">
                <label class="fi-fin-label">Data Final</label>
                <input type="date" wire:model.live="endDate" class="fi-fin-input">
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

            <div class="fi-fin-filter-item">
                <label class="fi-fin-label">Convênio / Operadora</label>
                <select wire:model.live="selectedConvenioId" class="fi-fin-select">
                    <option value="">Todos os Convênios</option>
                    @foreach($convenios as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Cards KPIs --}}
    <div class="fi-fin-kpi-grid">
        <div class="fi-fin-kpi-card fi-fin-kpi-sky">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Total de Lotes</span>
                <span class="fi-fin-badge fi-fin-badge-sky">Faturamento</span>
            </div>
            <div class="fi-fin-kpi-value">{{ $report['total_batches'] }}</div>
            <div class="fi-fin-kpi-subtitle">Lotes emitidos no período</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-sky">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Faturamento Esperado</span>
                <span class="fi-fin-badge fi-fin-badge-sky">Previsto</span>
            </div>
            <div class="fi-fin-kpi-value" style="font-family: monospace;">{{ $report['total_expected']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">Valor total das guias enviadas</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-emerald">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Valor Recebido / Pago</span>
                <span class="fi-fin-badge fi-fin-badge-emerald">Liquidado</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #059669; font-family: monospace;">{{ $report['total_paid']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">Quitado pelas operadoras</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-rose">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Glosas Aplicadas</span>
                <span class="fi-fin-badge fi-fin-badge-rose">{{ $report['glosa_rate'] }}% perda</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #e11d48; font-family: monospace;">{{ $report['total_glosa']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">Valores contestados/glosados</div>
        </div>
    </div>

    {{-- Tabela por Convênio --}}
    <div class="fi-fin-table-wrapper">
        <div class="fi-fin-table-header">
            <h3 class="fi-fin-section-title" style="margin-bottom: 0;">Faturamento e Taxa de Glosa por Operadora</h3>
            <span class="fi-fin-badge fi-fin-badge-gray">{{ count($report['by_convenio']) }} convênio(s)</span>
        </div>

        <table class="fi-fin-table">
            <thead>
                <tr>
                    <th>Convênio / Operadora</th>
                    <th class="fi-fin-text-center">Qtd. Lotes</th>
                    <th class="fi-fin-text-right">Faturamento Esperado</th>
                    <th class="fi-fin-text-right">Valor Recebido</th>
                    <th class="fi-fin-text-right">Glosas Aplicadas</th>
                    <th class="fi-fin-text-right" style="width: 130px;">Taxa de Glosa (%)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['by_convenio'] as $item)
                    <tr>
                        <td>
                            <strong style="font-size: 0.95rem;">{{ $item['name'] }}</strong>
                        </td>
                        <td class="fi-fin-text-center font-bold">{{ $item['batches_count'] }}</td>
                        <td class="fi-fin-text-right font-medium" style="font-family: monospace;">{{ $item['expected']->format() }}</td>
                        <td class="fi-fin-text-right font-black" style="color: #059669; font-family: monospace;">{{ $item['paid']->format() }}</td>
                        <td class="fi-fin-text-right font-black" style="color: #e11d48; font-family: monospace;">{{ $item['glosa']->format() }}</td>
                        <td class="fi-fin-text-right font-black" style="{{ $item['glosa_rate'] > 5 ? 'color: #e11d48;' : 'color: #059669;' }}">
                            {{ number_format($item['glosa_rate'], 1, ',', '.') }}%
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="fi-fin-text-center" style="padding: 2.5rem; color: #9ca3af;">
                            Nenhum faturamento de convênio registrado para o período e unidade.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
