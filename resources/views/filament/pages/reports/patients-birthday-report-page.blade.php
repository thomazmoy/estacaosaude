<x-filament-panels::page>
    @php
        $viewData = $this->getViewData();
        $report = $viewData['report'];
        $units = $viewData['units'];
        $months = $viewData['months'];
        $isSuperAdmin = auth()->user()?->isSuperAdmin();
    @endphp

    {{-- Filtros --}}
    <div class="fi-fin-card">
        <div class="fi-fin-filter-grid">
            <div class="fi-fin-filter-item">
                <label class="fi-fin-label">Mês de Referência</label>
                <select wire:model.live="selectedMonth" class="fi-fin-select">
                    @foreach($months as $num => $name)
                        <option value="{{ $num }}">{{ $name }}</option>
                    @endforeach
                </select>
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
                <span class="fi-fin-kpi-title">Mês Selecionado</span>
                <span class="fi-fin-badge fi-fin-badge-sky">Calendário</span>
            </div>
            <div class="fi-fin-kpi-value">{{ $report['month_name'] }}</div>
            <div class="fi-fin-kpi-subtitle">Mês de comemoração</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-emerald">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Total de Aniversariantes</span>
                <span class="fi-fin-badge fi-fin-badge-emerald">Comemorações</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #059669;">{{ $report['total_birthdays'] }}</div>
            <div class="fi-fin-kpi-subtitle">Pacientes com data registrada</div>
        </div>
    </div>

    {{-- Tabela de Aniversariantes --}}
    <div class="fi-fin-table-wrapper">
        <div class="fi-fin-table-header">
            <h3 class="fi-fin-section-title" style="margin-bottom: 0;">Lista de Pacientes Aniversariantes em {{ $report['month_name'] }}</h3>
            <span class="fi-fin-badge fi-fin-badge-gray">{{ count($report['clients']) }} paciente(s)</span>
        </div>

        <table class="fi-fin-table">
            <thead>
                <tr>
                    <th style="width: 80px;" class="fi-fin-text-center">Dia</th>
                    <th>Paciente</th>
                    <th class="fi-fin-text-center" style="width: 140px;">Idade a Completar</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Bairro / Cidade</th>
                    <th class="fi-fin-text-center" style="width: 160px;">WhatsApp</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['clients'] as $c)
                    <tr>
                        <td class="fi-fin-text-center font-black" style="font-size: 1.1rem; color: #059669;">
                            {{ str_pad((string) $c['day'], 2, '0', STR_PAD_LEFT) }}
                        </td>
                        <td>
                            <strong style="font-size: 0.95rem;">{{ $c['name'] }}</strong>
                        </td>
                        <td class="fi-fin-text-center font-bold">{{ $c['age_turning'] }} anos</td>
                        <td>{{ $c['phone'] }}</td>
                        <td style="color: #6b7280; font-size: 0.85rem;">{{ $c['email'] }}</td>
                        <td style="color: #6b7280; font-size: 0.85rem;">{{ $c['neighborhood'] }} - {{ $c['city'] }}</td>
                        <td class="fi-fin-text-center">
                            @if(!empty($c['whatsapp_url']))
                                <a href="{{ $c['whatsapp_url'] }}" target="_blank" class="fi-fin-btn fi-fin-btn-emerald" style="padding: 0.35rem 0.65rem; font-size: 0.75rem;">
                                    <span>🎂 Parabéns</span>
                                </a>
                            @else
                                <span class="fi-fin-badge fi-fin-badge-gray">S/ WhatsApp</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="fi-fin-text-center" style="padding: 2.5rem; color: #9ca3af;">
                            Nenhum paciente cadastrado faz aniversário no mês de {{ $report['month_name'] }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
