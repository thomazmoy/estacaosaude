<x-filament-panels::page>
    @php
        $data = $this->getCashFlowData();
        $isSuperAdmin = auth()->user()?->isSuperAdmin();
        $units = \App\Models\ClinicUnit::where('is_active', true)->orderBy('name')->get();
        $isRealizedNetPositive = ! $data['realized_net']->isNegative();
        $isProjectedNetPositive = ! $data['projected_net']->isNegative();
    @endphp

    {{-- Filtros do Período --}}
    <div class="fi-fin-card">
        <div class="fi-fin-filter-grid">
            @if($isSuperAdmin && $units->count() > 1)
                <div class="fi-fin-filter-item">
                    <label class="fi-fin-label">Unidade da Clínica</label>
                    <select wire:model.live="selectedUnitId" class="fi-fin-select">
                        @foreach($units as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="fi-fin-filter-item">
                <label class="fi-fin-label">Data Inicial</label>
                <input type="date" wire:model.live="startDate" class="fi-fin-input">
            </div>

            <div class="fi-fin-filter-item">
                <label class="fi-fin-label">Data Final</label>
                <input type="date" wire:model.live="endDate" class="fi-fin-input">
            </div>
        </div>
    </div>

    {{-- Seção 1: Fluxo de Caixa Realizado (Regime de Caixa) --}}
    <div style="margin-bottom: 2rem;">
        <div class="fi-fin-section-title">
            <span class="fi-fin-badge fi-fin-badge-emerald">REGIME EFETIVO</span>
            <span>1. Fluxo de Caixa Realizado (Entradas e Saídas Liquidadas)</span>
        </div>

        <div class="fi-fin-kpi-grid">
            {{-- Entradas Realizadas --}}
            <div class="fi-fin-kpi-card fi-fin-kpi-emerald">
                <div class="fi-fin-kpi-header">
                    <span class="fi-fin-kpi-title">Entradas Efetivadas</span>
                    <span class="fi-fin-badge fi-fin-badge-emerald">+ RECEITAS</span>
                </div>
                <div class="fi-fin-kpi-value" style="color: #059669;">
                    {{ $data['realized_income']->format() }}
                </div>
                <div class="fi-fin-kpi-subtitle">
                    Total recebido e creditado em contas/caixa no período
                </div>
            </div>

            {{-- Saídas Realizadas --}}
            <div class="fi-fin-kpi-card fi-fin-kpi-rose">
                <div class="fi-fin-kpi-header">
                    <span class="fi-fin-kpi-title">Saídas Efetivadas</span>
                    <span class="fi-fin-badge fi-fin-badge-rose">- DESPESAS</span>
                </div>
                <div class="fi-fin-kpi-value" style="color: #dc2626;">
                    {{ $data['realized_expense']->format() }}
                </div>
                <div class="fi-fin-kpi-subtitle">
                    Total de despesas pagas e baixadas no período
                </div>
            </div>

            {{-- Saldo Líquido Realizado --}}
            <div class="fi-fin-kpi-card {{ $isRealizedNetPositive ? 'fi-fin-kpi-sky' : 'fi-fin-kpi-rose' }}">
                <div class="fi-fin-kpi-header">
                    <span class="fi-fin-kpi-title">Resultado Líquido Realizado</span>
                    <span class="fi-fin-badge {{ $isRealizedNetPositive ? 'fi-fin-badge-sky' : 'fi-fin-badge-rose' }}">
                        {{ $isRealizedNetPositive ? 'SUPERÁVIT' : 'DÉFICIT' }}
                    </span>
                </div>
                <div class="fi-fin-kpi-value" style="color: {{ $isRealizedNetPositive ? '#0284c7' : '#dc2626' }};">
                    {{ $data['realized_net']->format() }}
                </div>
                <div class="fi-fin-kpi-subtitle">
                    Entradas líquidas menos despesas pagas
                </div>
            </div>
        </div>
    </div>

    {{-- Seção 2: Previsão e Projeção Futura (A Vencer no Período) --}}
    <div>
        <div class="fi-fin-section-title">
            <span class="fi-fin-badge fi-fin-badge-sky">PREVISÃO & PROJEÇÃO</span>
            <span>2. Projeção Futura (Títulos a Vencer no Período Selecionado)</span>
        </div>

        <div class="fi-fin-kpi-grid">
            {{-- A Receber Previsto --}}
            <div class="fi-fin-kpi-card fi-fin-kpi-sky">
                <div class="fi-fin-kpi-header">
                    <span class="fi-fin-kpi-title">A Receber Previsto</span>
                    <span class="fi-fin-badge fi-fin-badge-sky">PREVISÃO</span>
                </div>
                <div class="fi-fin-kpi-value">
                    {{ $data['projected_income']->format() }}
                </div>
                <div class="fi-fin-kpi-subtitle">
                    Títulos a receber em aberto com vencimento no período
                </div>
            </div>

            {{-- A Pagar Previsto --}}
            <div class="fi-fin-kpi-card fi-fin-kpi-amber">
                <div class="fi-fin-kpi-header">
                    <span class="fi-fin-kpi-title">A Pagar Previsto</span>
                    <span class="fi-fin-badge fi-fin-badge-amber">CONTAS A PAGAR</span>
                </div>
                <div class="fi-fin-kpi-value" style="color: #d97706;">
                    {{ $data['projected_expense']->format() }}
                </div>
                <div class="fi-fin-kpi-subtitle">
                    Despesas e boletos com vencimento pendente no período
                </div>
            </div>

            {{-- Projeção Consolidada Final --}}
            <div class="fi-fin-kpi-card {{ $isProjectedNetPositive ? 'fi-fin-kpi-purple' : 'fi-fin-kpi-rose' }}">
                <div class="fi-fin-kpi-header">
                    <span class="fi-fin-kpi-title">Resultado Projetado Final</span>
                    <span class="fi-fin-badge {{ $isProjectedNetPositive ? 'fi-fin-badge-emerald' : 'fi-fin-badge-rose' }}">
                        {{ $isProjectedNetPositive ? 'PROJEÇÃO POSITIVA' : 'ATENÇÃO AO CAIXA' }}
                    </span>
                </div>
                <div class="fi-fin-kpi-value" style="color: {{ $isProjectedNetPositive ? '#7c3aed' : '#dc2626' }};">
                    {{ $data['projected_net']->format() }}
                </div>
                <div class="fi-fin-kpi-subtitle">
                    Saldo consolidado estimado (Realizado + Previsto)
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
