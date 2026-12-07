<x-filament-panels::page>
    @php
        $viewData = $this->getViewData();
        $report = $viewData['report'];
        $units = $viewData['units'];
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
                <label class="fi-fin-label">Categoria de Serviço</label>
                <select wire:model.live="selectedBookableType" class="fi-fin-select">
                    <option value="">Todas as Categorias</option>
                    <option value="consultation">Consultas Médicas</option>
                    <option value="exam">Exames Laboratoriais e Imagem</option>
                    <option value="combo">Combos / Check-ups</option>
                    <option value="dentistry">Odontologia</option>
                    <option value="therapy">Terapias</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Cards de Indicadores (KPIs) --}}
    <div class="fi-fin-kpi-grid">
        <div class="fi-fin-kpi-card fi-fin-kpi-sky">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Qtd. Procedimentos</span>
                <span class="fi-fin-badge fi-fin-badge-sky">Realizados</span>
            </div>
            <div class="fi-fin-kpi-value">{{ $report['total_count'] }}</div>
            <div class="fi-fin-kpi-subtitle">Total concluído no período</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-sky">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Receita Bruta</span>
                <span class="fi-fin-badge fi-fin-badge-sky">Bruto</span>
            </div>
            <div class="fi-fin-kpi-value" style="font-family: monospace;">{{ $report['gross_revenue']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">Antes de deduções e descontos</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-rose">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Descontos Concedidos</span>
                <span class="fi-fin-badge fi-fin-badge-rose">Descontos</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #e11d48; font-family: monospace;">{{ $report['total_discounts']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">Reduções comerciais aplicadas</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-emerald">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Receita Líquida</span>
                <span class="fi-fin-badge fi-fin-badge-emerald">Efetivo</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #059669; font-family: monospace;">{{ $report['net_revenue']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">Faturamento líquido final</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-amber">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Ticket Médio Geral</span>
                <span class="fi-fin-badge fi-fin-badge-amber">Média</span>
            </div>
            <div class="fi-fin-kpi-value" style="font-family: monospace;">{{ $report['average_ticket']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">Por atendimento realizado</div>
        </div>
    </div>

    {{-- Tabela de Procedimentos --}}
    <div class="fi-fin-table-wrapper">
        <div class="fi-fin-table-header">
            <h3 class="fi-fin-section-title" style="margin-bottom: 0;">Faturamento Analítico por Procedimento</h3>
            <span class="fi-fin-badge fi-fin-badge-gray">{{ count($report['procedures']) }} procedimento(s)</span>
        </div>

        <table class="fi-fin-table">
            <thead>
                <tr>
                    <th style="width: 130px;">Categoria</th>
                    <th>Procedimento / Serviço</th>
                    <th class="fi-fin-text-center">Qtd. Realizada</th>
                    <th class="fi-fin-text-right">Receita Bruta</th>
                    <th class="fi-fin-text-right">Descontos</th>
                    <th class="fi-fin-text-right">Receita Líquida</th>
                    <th class="fi-fin-text-right">Ticket Médio</th>
                    <th class="fi-fin-text-right" style="width: 100px;">% Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['procedures'] as $proc)
                    <tr>
                        <td>
                            @if($proc['type'] === 'consultation')
                                <span class="fi-fin-badge fi-fin-badge-sky">Consulta</span>
                            @elseif($proc['type'] === 'exam')
                                <span class="fi-fin-badge fi-fin-badge-emerald">Exame</span>
                            @elseif($proc['type'] === 'combo')
                                <span class="fi-fin-badge fi-fin-badge-purple">Combo</span>
                            @elseif($proc['type'] === 'dentistry')
                                <span class="fi-fin-badge fi-fin-badge-amber">Odonto</span>
                            @else
                                <span class="fi-fin-badge fi-fin-badge-gray">{{ ucfirst($proc['type']) }}</span>
                            @endif
                        </td>
                        <td><strong>{{ $proc['title'] }}</strong></td>
                        <td class="fi-fin-text-center font-bold">{{ $proc['count'] }}</td>
                        <td class="fi-fin-text-right" style="font-family: monospace;">{{ $proc['gross']->format() }}</td>
                        <td class="fi-fin-text-right" style="color: #e11d48; font-family: monospace;">{{ $proc['discounts']->format() }}</td>
                        <td class="fi-fin-text-right font-black" style="color: #059669; font-family: monospace; font-size: 0.95rem;">{{ $proc['net']->format() }}</td>
                        <td class="fi-fin-text-right" style="font-family: monospace;">{{ $proc['avg_ticket']->format() }}</td>
                        <td class="fi-fin-text-right font-bold">{{ number_format($proc['percentage'], 1, ',', '.') }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="fi-fin-text-center" style="padding: 2.5rem; color: #9ca3af;">
                            Nenhum procedimento faturado no período selecionado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
