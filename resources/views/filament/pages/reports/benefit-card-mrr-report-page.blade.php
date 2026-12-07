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
        </div>
    </div>

    {{-- Cards KPIs --}}
    <div class="fi-fin-kpi-grid">
        <div class="fi-fin-kpi-card fi-fin-kpi-purple">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Assinaturas Ativas</span>
                <span class="fi-fin-badge fi-fin-badge-purple">Clube</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #6b21a8;">{{ $report['total_active'] }}</div>
            <div class="fi-fin-kpi-subtitle">Membros adimplentes</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-purple">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Receita Recorrente (MRR)</span>
                <span class="fi-fin-badge fi-fin-badge-purple">Mensal</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #6b21a8; font-family: monospace;">{{ $report['total_mrr']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">Faturamento recorrente/mês</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-emerald">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Novas Adesões</span>
                <span class="fi-fin-badge fi-fin-badge-emerald">Novas</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #059669;">+{{ $report['new_subscriptions'] }}</div>
            <div class="fi-fin-kpi-subtitle">Iniciadas no período</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-rose">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Cancelamentos (Churn)</span>
                <span class="fi-fin-badge fi-fin-badge-rose">Perdas</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #e11d48;">-{{ $report['cancelled_subscriptions'] }}</div>
            <div class="fi-fin-kpi-subtitle">Rescindidas no período</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-amber">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Suspensas / Atraso</span>
                <span class="fi-fin-badge fi-fin-badge-amber">Atraso</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #d97706;">{{ $report['suspended_subscriptions'] }}</div>
            <div class="fi-fin-kpi-subtitle">Aguardando regularização</div>
        </div>
    </div>

    {{-- Tabela por Plano --}}
    <div class="fi-fin-table-wrapper">
        <div class="fi-fin-table-header">
            <h3 class="fi-fin-section-title" style="margin-bottom: 0;">Distribuição e MRR por Plano de Benefícios</h3>
        </div>

        <table class="fi-fin-table">
            <thead>
                <tr>
                    <th>Plano de Benefícios</th>
                    <th class="fi-fin-text-center">Assinaturas Ativas</th>
                    <th class="fi-fin-text-right">Receita Recorrente (MRR)</th>
                    <th class="fi-fin-text-right" style="width: 140px;">% do MRR Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['by_plan'] as $plan)
                    <tr>
                        <td>
                            <strong style="font-size: 0.95rem;">{{ $plan['name'] }}</strong>
                        </td>
                        <td class="fi-fin-text-center font-bold">{{ $plan['active_count'] }}</td>
                        <td class="fi-fin-text-right font-black" style="color: #6b21a8; font-family: monospace; font-size: 0.95rem;">
                            {{ $plan['mrr']->format() }}
                        </td>
                        <td class="fi-fin-text-right font-bold">{{ number_format($plan['percentage'], 1, ',', '.') }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="fi-fin-text-center" style="padding: 2.5rem; color: #9ca3af;">
                            Nenhum plano cadastrado ou assinaturas ativas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
