<x-filament-panels::page>
    @php
        $statement = $this->getStatementData();
        $user = auth()->user();
        $accounts = \App\Models\CashAccount::query()
            ->when($user && ! $user->isSuperAdmin(), fn ($q) => $q->where('clinic_unit_id', $user->clinic_unit_id))
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $totalInCents = 0;
        $totalOutCents = 0;
        if (! empty($statement['transactions'])) {
            foreach ($statement['transactions'] as $tx) {
                if ($tx['type'] === \App\Enums\TransactionType::Income) {
                    $totalInCents += $tx['amount']->cents;
                } else {
                    $totalOutCents += $tx['amount']->cents;
                }
            }
        }
        $totalInMoney = \App\Support\Money::fromCents($totalInCents);
        $totalOutMoney = \App\Support\Money::fromCents($totalOutCents);
    @endphp

    {{-- Filtros: Seleção da Conta e Período --}}
    <div class="fi-fin-card">
        <div class="fi-fin-filter-grid">
            <div class="fi-fin-filter-item">
                <label class="fi-fin-label">Conta Caixa / Bancária</label>
                <select wire:model.live="selectedAccountId" class="fi-fin-select">
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}">{{ $acc->name }} ({{ $acc->clinicUnit->name }})</option>
                    @endforeach
                </select>
            </div>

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

    @if($statement['account'])
        {{-- Resumo dos Saldos e Movimentações --}}
        <div class="fi-fin-kpi-grid">
            <div class="fi-fin-kpi-card fi-fin-kpi-sky">
                <div class="fi-fin-kpi-header">
                    <span class="fi-fin-kpi-title">Saldo Anterior</span>
                    <span class="fi-fin-badge fi-fin-badge-gray">ABERTURA</span>
                </div>
                <div class="fi-fin-kpi-value" style="font-size: 1.35rem;">
                    {{ $statement['initial_balance']->format() }}
                </div>
                <div class="fi-fin-kpi-subtitle">Posição antes de {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</div>
            </div>

            <div class="fi-fin-kpi-card fi-fin-kpi-emerald">
                <div class="fi-fin-kpi-header">
                    <span class="fi-fin-kpi-title">Entradas no Período</span>
                    <span class="fi-fin-badge fi-fin-badge-emerald">+ CRÉDITOS</span>
                </div>
                <div class="fi-fin-kpi-value" style="color: #059669; font-size: 1.35rem;">
                    {{ $totalInMoney->format() }}
                </div>
                <div class="fi-fin-kpi-subtitle">Recebimentos, suprimentos e transferências</div>
            </div>

            <div class="fi-fin-kpi-card fi-fin-kpi-rose">
                <div class="fi-fin-kpi-header">
                    <span class="fi-fin-kpi-title">Saídas no Período</span>
                    <span class="fi-fin-badge fi-fin-badge-rose">- DÉBITOS</span>
                </div>
                <div class="fi-fin-kpi-value" style="color: #dc2626; font-size: 1.35rem;">
                    {{ $totalOutMoney->format() }}
                </div>
                <div class="fi-fin-kpi-subtitle">Pagamentos, sangrias e taxas</div>
            </div>

            <div class="fi-fin-kpi-card fi-fin-kpi-purple">
                <div class="fi-fin-kpi-header">
                    <span class="fi-fin-kpi-title">Saldo Final no Período</span>
                    <span class="fi-fin-badge fi-fin-badge-sky">DISPONÍVEL</span>
                </div>
                <div class="fi-fin-kpi-value" style="color: #0284c7; font-size: 1.35rem;">
                    {{ $statement['final_balance']->format() }}
                </div>
                <div class="fi-fin-kpi-subtitle">Saldo consolidado da conta na data final</div>
            </div>
        </div>

        {{-- Tabela de Extrato com Saldo Corrido --}}
        <div class="fi-fin-section-title">
            <span>Movimentações Detalhadas com Saldo Corrido</span>
            <span class="fi-fin-badge fi-fin-badge-gray">{{ count($statement['transactions']) }} lançamento(s)</span>
        </div>

        <div class="fi-fin-table-wrapper">
            <table class="fi-fin-table">
                <thead>
                    <tr>
                        <th style="width: 130px;">Data / Hora</th>
                        <th>Descrição da Movimentação</th>
                        <th>Categoria / Centro de Custo</th>
                        <th class="fi-fin-text-center" style="width: 100px;">Tipo</th>
                        <th class="fi-fin-text-right" style="width: 140px;">Valor</th>
                        <th class="fi-fin-text-right" style="width: 160px;">Saldo Acumulado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($statement['transactions'] as $row)
                        @php
                            $isIncome = $row['type'] === \App\Enums\TransactionType::Income;
                        @endphp
                        <tr>
                            <td style="font-family: monospace; font-size: 0.8rem; color: #6b7280; white-space: nowrap;">
                                {{ $row['date'] }}
                            </td>
                            <td style="font-weight: 600;">
                                {{ $row['description'] }}
                            </td>
                            <td style="font-size: 0.8rem; color: #6b7280;">
                                {{ $row['category'] }}
                            </td>
                            <td class="fi-fin-text-center">
                                <span class="fi-fin-badge {{ $isIncome ? 'fi-fin-badge-emerald' : 'fi-fin-badge-rose' }}">
                                    {{ $isIncome ? 'Entrada' : 'Saída' }}
                                </span>
                            </td>
                            <td class="fi-fin-text-right" style="font-weight: 700; color: {{ $isIncome ? '#059669' : '#dc2626' }};">
                                {{ $isIncome ? '+' : '-' }} {{ $row['amount']->format() }}
                            </td>
                            <td class="fi-fin-text-right" style="font-family: monospace; font-weight: 900; font-size: 0.95rem;">
                                {{ $row['running_balance']->format() }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 3rem 1rem; text-align: center; color: #9ca3af;">
                                <div style="font-size: 1.125rem; font-weight: 700; margin-bottom: 0.25rem;">Nenhuma movimentação encontrada</div>
                                <div style="font-size: 0.825rem;">Não há registros de entradas ou saídas nesta conta bancária/caixa para o intervalo selecionado.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
        <div class="fi-fin-card" style="text-align: center; padding: 3rem 1rem; color: #6b7280;">
            <p style="font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem;">Nenhuma conta de caixa ou bancária encontrada</p>
            <p style="font-size: 0.825rem;">Cadastre uma conta em <strong>Cadastros Financeiros > Contas de Caixa e Bancos</strong> para visualizar o extrato.</p>
        </div>
    @endif
</x-filament-panels::page>
