<x-filament-panels::page>
    @php
        $dre = $this->getDreData();
        $isProfit = $dre['operating_result']->cents >= 0;
    @endphp

    {{-- Barra de Filtros do DRE --}}
    <div class="fi-fin-card">
        <div class="fi-fin-filter-grid">
            <div class="fi-fin-filter-item">
                <label class="fi-fin-label">Data Inicial</label>
                <input
                    type="date"
                    wire:model.live="startDate"
                    class="fi-fin-input"
                />
            </div>
            <div class="fi-fin-filter-item">
                <label class="fi-fin-label">Data Final</label>
                <input
                    type="date"
                    wire:model.live="endDate"
                    class="fi-fin-input"
                />
            </div>
            <div class="fi-fin-filter-item">
                <label class="fi-fin-label">Unidade da Clínica</label>
                <select
                    wire:model.live="selectedUnitId"
                    class="fi-fin-select"
                    @disabled(! (auth()->user()?->isSuperAdmin() ?? false))
                >
                    @foreach ($this->units as $u)
                        <option value="{{ $u['id'] ?? '' }}">{{ $u['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="fi-fin-filter-item" style="justify-content: flex-end;">
                <button
                    type="button"
                    wire:click="$refresh"
                    class="fi-fin-btn fi-fin-btn-primary"
                    style="width: 100%;"
                >
                    <svg style="width: 1rem; height: 1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Atualizar Relatório
                </button>
            </div>
        </div>
    </div>

    {{-- Cards Resumo Superior --}}
    <div class="fi-fin-kpi-grid">
        {{-- Receita Bruta --}}
        <div class="fi-fin-kpi-card fi-fin-kpi-emerald">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Receita Bruta</span>
                <span class="fi-fin-badge fi-fin-badge-emerald">FATURADO</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #059669;">
                {{ $dre['total_gross_revenue']->format() }}
            </div>
            <div class="fi-fin-kpi-subtitle">Total faturado e recebido no período</div>
        </div>

        {{-- Deduções e Taxas --}}
        <div class="fi-fin-kpi-card fi-fin-kpi-rose">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Deduções da Receita</span>
                <span class="fi-fin-badge fi-fin-badge-rose">TAXAS & GLOSAS</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #dc2626;">
                {{ $dre['total_deductions']->format() }}
            </div>
            <div class="fi-fin-kpi-subtitle">Descontos comerciais, operadoras e glosas</div>
        </div>

        {{-- Receita Líquida --}}
        <div class="fi-fin-kpi-card fi-fin-kpi-sky">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Receita Operacional Líquida</span>
                <span class="fi-fin-badge fi-fin-badge-sky">LÍQUIDO</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #0284c7;">
                {{ $dre['net_revenue']->format() }}
            </div>
            <div class="fi-fin-kpi-subtitle">Receita disponível após deduções</div>
        </div>

        {{-- Resultado Líquido --}}
        <div class="fi-fin-kpi-card {{ $isProfit ? 'fi-fin-kpi-emerald' : 'fi-fin-kpi-rose' }}">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Resultado do Exercício</span>
                <span class="fi-fin-badge {{ $isProfit ? 'fi-fin-badge-emerald' : 'fi-fin-badge-rose' }}">
                    {{ $isProfit ? 'LUCRO OPERACIONAL' : 'PREJUÍZO OPERACIONAL' }}
                </span>
            </div>
            <div class="fi-fin-kpi-value" style="color: {{ $isProfit ? '#059669' : '#dc2626' }};">
                {{ $dre['operating_result']->format() }}
            </div>
            <div class="fi-fin-kpi-subtitle">
                Margem Operacional: <strong style="color: {{ $isProfit ? '#059669' : '#dc2626' }};">{{ number_format($dre['operating_margin'], 1, ',', '.') }}%</strong>
            </div>
        </div>
    </div>

    {{-- Tabela Estruturada do DRE --}}
    <div class="fi-fin-section-title">
        <span>Estrutura Contábil do Demonstrativo de Resultados</span>
    </div>

    <div class="fi-fin-table-wrapper">
        <table class="fi-fin-table">
            <thead>
                <tr>
                    <th>Estrutura Contábil / Conta Gerencial</th>
                    <th class="fi-fin-text-right" style="width: 180px;">Valor (R$)</th>
                    <th class="fi-fin-text-right" style="width: 160px;">% Margem / Repr.</th>
                </tr>
            </thead>
            <tbody>
                {{-- 1. Receita Bruta --}}
                <tr class="fi-fin-dre-group">
                    <td colspan="3">1. RECEITA OPERACIONAL BRUTA</td>
                </tr>
                @foreach ($dre['gross_revenues'] as $category => $amount)
                    <tr class="fi-fin-dre-subitem">
                        <td>(+) {{ $category }}</td>
                        <td class="fi-fin-text-right" style="font-weight: 600;">{{ $amount->format() }}</td>
                        <td class="fi-fin-text-right" style="color: #6b7280; font-family: monospace;">
                            @if ($dre['total_gross_revenue']->isPositive())
                                {{ number_format(($amount->cents / $dre['total_gross_revenue']->cents) * 100, 1, ',', '.') }}%
                            @else
                                0,0%
                            @endif
                        </td>
                    </tr>
                @endforeach
                <tr class="fi-fin-dre-total">
                    <td>(=) TOTAL DA RECEITA OPERACIONAL BRUTA</td>
                    <td class="fi-fin-text-right" style="color: #059669; font-weight: 800;">{{ $dre['total_gross_revenue']->format() }}</td>
                    <td class="fi-fin-text-right" style="font-weight: 700;">100,0%</td>
                </tr>

                {{-- 2. Deduções --}}
                <tr class="fi-fin-dre-group">
                    <td colspan="3">2. DEDUÇÕES DA RECEITA BRUTA</td>
                </tr>
                @foreach ($dre['deductions'] as $label => $amount)
                    <tr class="fi-fin-dre-subitem">
                        <td>(-) {{ $label }}</td>
                        <td class="fi-fin-text-right" style="color: #dc2626; font-weight: 600;">{{ $amount->format() }}</td>
                        <td class="fi-fin-text-right" style="color: #6b7280; font-family: monospace;">
                            @if ($dre['total_gross_revenue']->isPositive())
                                {{ number_format(($amount->cents / $dre['total_gross_revenue']->cents) * 100, 1, ',', '.') }}%
                            @else
                                0,0%
                            @endif
                        </td>
                    </tr>
                @endforeach
                <tr class="fi-fin-dre-total">
                    <td>(=) TOTAL DE DEDUÇÕES</td>
                    <td class="fi-fin-text-right" style="color: #dc2626; font-weight: 800;">- {{ $dre['total_deductions']->format() }}</td>
                    <td class="fi-fin-text-right" style="color: #6b7280; font-family: monospace;">
                        @if ($dre['total_gross_revenue']->isPositive())
                            {{ number_format(($dre['total_deductions']->cents / $dre['total_gross_revenue']->cents) * 100, 1, ',', '.') }}%
                        @else
                            0,0%
                        @endif
                    </td>
                </tr>

                {{-- 3. Receita Líquida --}}
                <tr class="fi-fin-dre-highlight">
                    <td style="font-size: 0.95rem;">3. (=) RECEITA OPERACIONAL LÍQUIDA</td>
                    <td class="fi-fin-text-right" style="font-size: 1rem;">{{ $dre['net_revenue']->format() }}</td>
                    <td class="fi-fin-text-right" style="font-family: monospace; font-size: 0.95rem;">
                        @if ($dre['total_gross_revenue']->isPositive())
                            {{ number_format(($dre['net_revenue']->cents / $dre['total_gross_revenue']->cents) * 100, 1, ',', '.') }}%
                        @else
                            0,0%
                        @endif
                    </td>
                </tr>

                {{-- 4. Despesas Operacionais --}}
                <tr class="fi-fin-dre-group">
                    <td colspan="3">4. CUSTOS E DESPESAS OPERACIONAIS</td>
                </tr>
                @foreach ($dre['operating_expenses'] as $category => $amount)
                    <tr class="fi-fin-dre-subitem">
                        <td>(-) {{ $category }}</td>
                        <td class="fi-fin-text-right" style="color: #dc2626; font-weight: 600;">{{ $amount->format() }}</td>
                        <td class="fi-fin-text-right" style="color: #6b7280; font-family: monospace;">
                            @if ($dre['net_revenue']->isPositive())
                                {{ number_format(($amount->cents / $dre['net_revenue']->cents) * 100, 1, ',', '.') }}%
                            @else
                                0,0%
                            @endif
                        </td>
                    </tr>
                @endforeach
                <tr class="fi-fin-dre-total">
                    <td>(=) TOTAL DE DESPESAS OPERACIONAIS</td>
                    <td class="fi-fin-text-right" style="color: #dc2626; font-weight: 800;">- {{ $dre['total_expenses']->format() }}</td>
                    <td class="fi-fin-text-right" style="color: #6b7280; font-family: monospace;">
                        @if ($dre['net_revenue']->isPositive())
                            {{ number_format(($dre['total_expenses']->cents / $dre['net_revenue']->cents) * 100, 1, ',', '.') }}%
                        @else
                            0,0%
                        @endif
                    </td>
                </tr>

                {{-- 5. Resultado Líquido Final --}}
                <tr class="{{ $isProfit ? 'fi-fin-dre-result-profit' : 'fi-fin-dre-result-loss' }}">
                    <td>5. (=) RESULTADO OPERACIONAL LÍQUIDO ({{ $isProfit ? 'LUCRO DO EXERCÍCIO' : 'PREJUÍZO DO EXERCÍCIO' }})</td>
                    <td class="fi-fin-text-right">{{ $dre['operating_result']->format() }}</td>
                    <td class="fi-fin-text-right" style="font-family: monospace;">{{ number_format($dre['operating_margin'], 1, ',', '.') }}%</td>
                </tr>
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
