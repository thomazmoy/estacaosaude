<x-filament-panels::page>
    @php
        $viewData = $this->getViewData();
        $activeSession = $viewData['activeSession'];
        $appointments = $viewData['appointments'];
        $units = $viewData['units'];
        $isSuperAdmin = auth()->user()?->isSuperAdmin();
    @endphp

    {{-- Filtros Rápidos do Balcão --}}
    <div class="fi-fin-card">
        <div class="fi-fin-filter-grid">
            @if($isSuperAdmin && count($units) > 0)
                <div class="fi-fin-filter-item">
                    <label class="fi-fin-label">Unidade da Clínica</label>
                    <select wire:model.live="selectedUnitId" class="fi-fin-select">
                        @foreach($units as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="fi-fin-filter-item">
                <label class="fi-fin-label">Data dos Atendimentos</label>
                <input type="date" wire:model.live="selectedDate" class="fi-fin-input">
            </div>

            <div class="fi-fin-filter-item" style="justify-content: center;">
                <span class="fi-fin-label" style="margin-bottom: 0.15rem;">Data Selecionada</span>
                <span style="font-size: 0.95rem; font-weight: 800;">
                    📅 {{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}
                </span>
            </div>
        </div>
    </div>

    {{-- Status do Caixa Físico da Recepção --}}
    @if($activeSession)
        <div class="fi-fin-alert-open">
            <div class="fi-fin-cashier-bar">
                <div style="display: flex; align-items: center; gap: 0.875rem;">
                    <span class="fi-fin-badge fi-fin-badge-emerald" style="font-size: 0.8rem; padding: 0.35rem 0.75rem;">
                        ● CAIXA ABERTO
                    </span>
                    <div>
                        <div style="font-weight: 800; font-size: 0.95rem;">Gaveta: {{ $activeSession->cashAccount->name }}</div>
                        <div style="font-size: 0.75rem; color: #6b7280;">
                            Operador: <strong style="color: inherit;">{{ $activeSession->user->name }}</strong> &nbsp;|&nbsp; Abertura: {{ $activeSession->opened_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </div>

                <div class="fi-fin-cashier-stats">
                    <div class="fi-fin-cashier-stat">
                        <span class="fi-fin-cashier-stat-label">Troco Inicial</span>
                        <span class="fi-fin-cashier-stat-val">{{ $activeSession->opening_balance_cents->format() }}</span>
                    </div>
                    <div class="fi-fin-cashier-stat">
                        <span class="fi-fin-cashier-stat-label" style="color: #059669;">Entradas</span>
                        <span class="fi-fin-cashier-stat-val" style="color: #059669;">+{{ $activeSession->total_in_cents->format() }}</span>
                    </div>
                    <div class="fi-fin-cashier-stat">
                        <span class="fi-fin-cashier-stat-label" style="color: #e11d48;">Saídas</span>
                        <span class="fi-fin-cashier-stat-val" style="color: #e11d48;">-{{ $activeSession->total_out_cents->format() }}</span>
                    </div>
                    <div class="fi-fin-cashier-stat" style="border-left: 1px solid rgba(16, 185, 129, 0.3); padding-left: 1.25rem;">
                        <span class="fi-fin-cashier-stat-label" style="font-weight: 800; text-transform: uppercase;">Saldo em Gaveta</span>
                        <span class="fi-fin-cashier-stat-val" style="font-size: 1.25rem; font-weight: 900;">{{ $activeSession->expected_balance_cents->format() }}</span>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="fi-fin-alert-closed">
            <div style="display: flex; align-items: center; gap: 0.875rem;">
                <span class="fi-fin-badge fi-fin-badge-amber" style="font-size: 0.8rem; padding: 0.35rem 0.75rem;">
                    ⚠ CAIXA FECHADO
                </span>
                <p style="margin: 0; font-size: 0.85rem; color: inherit;">
                    Não há sessão de caixa aberta para esta unidade no momento. Para receber pagamentos em dinheiro no balcão, utilize a ação <strong>Abrir Caixa Balcão</strong> no topo da página.
                </p>
            </div>
        </div>
    @endif

    {{-- Cards Resumo do Dia --}}
    <div class="fi-fin-kpi-grid">
        <div class="fi-fin-kpi-card fi-fin-kpi-sky">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Total de Atendimentos</span>
                <span class="fi-fin-badge fi-fin-badge-sky">Agenda</span>
            </div>
            <div class="fi-fin-kpi-value">{{ $viewData['totalCount'] }}</div>
            <div class="fi-fin-kpi-subtitle">Agendamentos no dia</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-emerald">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Totalmente Pagos</span>
                <span class="fi-fin-badge fi-fin-badge-emerald">Quitados</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #059669;">{{ $viewData['paidCount'] }}</div>
            <div class="fi-fin-kpi-subtitle">Com baixa concluída</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-amber">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Pagamentos Parciais</span>
                <span class="fi-fin-badge fi-fin-badge-amber">Parcial</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #d97706;">{{ $viewData['partialCount'] }}</div>
            <div class="fi-fin-kpi-subtitle">Com saldo restante</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-rose">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Pagamentos Pendentes</span>
                <span class="fi-fin-badge fi-fin-badge-rose">A Receber</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #e11d48;">{{ $viewData['pendingCount'] }}</div>
            <div class="fi-fin-kpi-subtitle">Aguardando cobrança</div>
        </div>
    </div>

    {{-- Tabela de Atendimentos do Dia --}}
    <div class="fi-fin-table-wrapper">
        <div class="fi-fin-table-header">
            <h3 class="fi-fin-section-title" style="margin-bottom: 0;">Atendimentos Agendados para o Dia</h3>
            <span class="fi-fin-badge fi-fin-badge-gray">{{ count($appointments) }} registro(s)</span>
        </div>

        <table class="fi-fin-table">
            <thead>
                <tr>
                    <th style="width: 90px;">Horário</th>
                    <th>Paciente</th>
                    <th>Procedimento / Especialista</th>
                    <th style="width: 130px;">Tipo</th>
                    <th style="width: 140px;">Atendimento</th>
                    <th style="width: 130px;">Pagamento</th>
                    <th class="fi-fin-text-right" style="width: 140px;">Valor Final</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $apt)
                    <tr>
                        <td style="font-weight: 800; font-family: monospace; font-size: 0.95rem;">
                            {{ $apt->starts_at ? $apt->starts_at->format('H:i') : '--:--' }}
                        </td>
                        <td>
                            <span style="font-weight: 700; display: block;">{{ $apt->patient_name }}</span>
                            <span style="font-size: 0.75rem; color: #6b7280;">{{ $apt->patient_phone ?: 'Sem telefone' }}</span>
                        </td>
                        <td>
                            <span style="font-weight: 600; display: block;">{{ $apt->bookable_title }}</span>
                            <span style="font-size: 0.75rem; color: #6b7280;">{{ $apt->professional?->name ?? 'Não atribuído' }}</span>
                        </td>
                        <td>
                            @if($apt->convenio)
                                <span class="fi-fin-badge fi-fin-badge-sky">
                                    {{ $apt->convenio->name }}
                                </span>
                            @else
                                <span class="fi-fin-badge fi-fin-badge-purple">
                                    Particular
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="fi-fin-badge fi-fin-badge-gray">
                                {{ $apt->status->label() }}
                            </span>
                        </td>
                        <td>
                            @if($apt->payment_status === \App\Enums\PaymentStatus::Paid)
                                <span class="fi-fin-badge fi-fin-badge-emerald">
                                    PAGO
                                </span>
                            @elseif($apt->payment_status === \App\Enums\PaymentStatus::Partial)
                                <span class="fi-fin-badge fi-fin-badge-amber">
                                    PARCIAL
                                </span>
                            @else
                                <span class="fi-fin-badge fi-fin-badge-rose">
                                    PENDENTE
                                </span>
                            @endif
                        </td>
                        <td class="fi-fin-text-right" style="font-weight: 800; font-family: monospace; font-size: 0.95rem;">
                            {{ $apt->final_price_cents->format() }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="fi-fin-text-center" style="padding: 2.5rem; color: #9ca3af;">
                            Nenhum agendamento encontrado para esta data e unidade.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
