<x-filament-panels::page>
    @php
        $viewData = $this->getViewData();
        $report = $viewData['report'];
        $units = $viewData['units'];
        $professionals = $viewData['professionals'];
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
                <label class="fi-fin-label">Profissional de Saúde</label>
                <select wire:model.live="selectedProfessionalId" class="fi-fin-select">
                    <option value="">Todos os Profissionais</option>
                    @foreach($professionals as $id => $name)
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
                <span class="fi-fin-kpi-title">Procedimentos Apurados</span>
                <span class="fi-fin-badge fi-fin-badge-sky">Atendimentos</span>
            </div>
            <div class="fi-fin-kpi-value">{{ $report['total_entries'] }}</div>
            <div class="fi-fin-kpi-subtitle">Lançamentos de comissão gerados</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-sky">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Base Faturada Total</span>
                <span class="fi-fin-badge fi-fin-badge-sky">Base</span>
            </div>
            <div class="fi-fin-kpi-value" style="font-family: monospace;">{{ $report['total_base']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">Total recebido em caixa</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-amber">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Total de Comissões</span>
                <span class="fi-fin-badge fi-fin-badge-amber">Repasse Total</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #d97706; font-family: monospace;">{{ $report['total_commission']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">Devido aos profissionais</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-emerald">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Comissões Pagas</span>
                <span class="fi-fin-badge fi-fin-badge-emerald">Quitadas</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #059669; font-family: monospace;">{{ $report['total_paid']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">Lotes de repasse liquidados</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-rose">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Comissões Pendentes</span>
                <span class="fi-fin-badge fi-fin-badge-rose">A Pagar</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #e11d48; font-family: monospace;">{{ $report['total_pending']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">Aguardando fechamento/pagamento</div>
        </div>
    </div>

    {{-- Tabela por Profissional --}}
    <div class="fi-fin-table-wrapper">
        <div class="fi-fin-table-header">
            <h3 class="fi-fin-section-title" style="margin-bottom: 0;">Extrato Consolidado por Profissional</h3>
            <span class="fi-fin-badge fi-fin-badge-gray">{{ count($report['by_professional']) }} profissional(is)</span>
        </div>

        <table class="fi-fin-table">
            <thead>
                <tr>
                    <th>Profissional</th>
                    <th>Especialidade</th>
                    <th class="fi-fin-text-center">Qtd. Procedimentos</th>
                    <th class="fi-fin-text-right">Base Faturada</th>
                    <th class="fi-fin-text-right">Comissão Total</th>
                    <th class="fi-fin-text-right">Paga</th>
                    <th class="fi-fin-text-right">Pendente</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['by_professional'] as $item)
                    <tr>
                        <td>
                            <strong>{{ $item['name'] }}</strong>
                            <span style="display: block; font-size: 0.75rem; color: #6b7280;">CRM: {{ $item['crm'] }}</span>
                        </td>
                        <td>
                            <span class="fi-fin-badge fi-fin-badge-sky">{{ $item['specialty'] }}</span>
                        </td>
                        <td class="fi-fin-text-center font-bold">{{ $item['count'] }}</td>
                        <td class="fi-fin-text-right font-medium" style="font-family: monospace;">{{ $item['base']->format() }}</td>
                        <td class="fi-fin-text-right font-black" style="color: #d97706; font-family: monospace;">{{ $item['commission']->format() }}</td>
                        <td class="fi-fin-text-right font-bold" style="color: #059669; font-family: monospace;">{{ $item['paid']->format() }}</td>
                        <td class="fi-fin-text-right font-bold" style="color: #e11d48; font-family: monospace;">{{ $item['pending']->format() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="fi-fin-text-center" style="padding: 2.5rem; color: #9ca3af;">
                            Nenhuma comissão gerada para o período e profissional selecionados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
