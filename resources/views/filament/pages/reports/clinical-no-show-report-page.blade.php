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
                    <label class="fi-fin-label">Unidade</label>
                    <select wire:model.live="selectedUnitId" class="fi-fin-select">
                        <option value="">Todas as Unidades (Consolidado)</option>
                        @foreach($units as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="fi-fin-filter-item">
                <label class="fi-fin-label">Profissional</label>
                <select wire:model.live="selectedProfessionalId" class="fi-fin-select">
                    <option value="">Todos os Profissionais</option>
                    @foreach($professionals as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Cards de Indicadores (KPIs) --}}
    <div class="fi-fin-kpi-grid">
        <div class="fi-fin-kpi-card fi-fin-kpi-sky">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Total Agendados</span>
                <span class="fi-fin-badge fi-fin-badge-sky">Agenda</span>
            </div>
            <div class="fi-fin-kpi-value">{{ $report['total_scheduled'] }}</div>
            <div class="fi-fin-kpi-subtitle">Período selecionado</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-emerald">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Compareceram</span>
                <span class="fi-fin-badge fi-fin-badge-emerald">Presença</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #059669;">{{ $report['completed_rate'] }}%</div>
            <div class="fi-fin-kpi-subtitle">{{ $report['completed_count'] }} atendimentos concluídos</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-rose">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Taxa de Faltas (No-Show)</span>
                <span class="fi-fin-badge fi-fin-badge-rose">Ausências</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #e11d48;">{{ $report['no_show_rate'] }}%</div>
            <div class="fi-fin-kpi-subtitle">{{ $report['no_show_count'] }} faltas registradas</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-amber">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Cancelamentos</span>
                <span class="fi-fin-badge fi-fin-badge-amber">Desmarcados</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #d97706;">{{ $report['cancelled_rate'] }}%</div>
            <div class="fi-fin-kpi-subtitle">{{ $report['cancelled_count'] }} cancelados</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-rose">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Perda Estimada em Faltas</span>
                <span class="fi-fin-badge fi-fin-badge-rose">Horários Vagos</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #e11d48; font-family: monospace;">{{ $report['lost_revenue']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">Impacto financeiro de ausências</div>
        </div>
    </div>

    {{-- Relação Nominal de Faltas --}}
    <div class="fi-fin-table-wrapper">
        <div class="fi-fin-table-header">
            <h3 class="fi-fin-section-title" style="margin-bottom: 0;">Relação de Agendamentos com Falta (No-Show)</h3>
            <span class="fi-fin-badge fi-fin-badge-rose">{{ count($report['no_shows']) }} falta(s)</span>
        </div>

        <table class="fi-fin-table">
            <thead>
                <tr>
                    <th style="width: 140px;">Data / Horário</th>
                    <th>Paciente</th>
                    <th>Profissional</th>
                    <th>Procedimento</th>
                    <th style="width: 130px;">Tipo</th>
                    <th class="fi-fin-text-right" style="width: 140px;">Valor Estimado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['no_shows'] as $apt)
                    <tr>
                        <td style="font-weight: 800; font-family: monospace;">
                            {{ $apt->starts_at ? $apt->starts_at->format('d/m/Y H:i') : '--:--' }}
                        </td>
                        <td>
                            <strong>{{ $apt->patient_name }}</strong>
                            <span style="display: block; font-size: 0.75rem; color: #6b7280;">{{ $apt->patient_phone ?: 'Sem telefone' }}</span>
                        </td>
                        <td>
                            <span style="font-weight: 600;">{{ $apt->professional_name ?? ($apt->professional?->teamMember?->name ?? '—') }}</span>
                            <span style="display: block; font-size: 0.75rem; color: #6b7280;">{{ $apt->clinicUnit?->name ?? '—' }}</span>
                        </td>
                        <td>
                            <span style="font-weight: 600;">{{ $apt->bookable_title ?? $apt->bookable_type }}</span>
                        </td>
                        <td>
                            @if($apt->convenio)
                                <span class="fi-fin-badge fi-fin-badge-sky">{{ $apt->convenio->name }}</span>
                            @else
                                <span class="fi-fin-badge fi-fin-badge-purple">Particular</span>
                            @endif
                        </td>
                        <td class="fi-fin-text-right font-black" style="color: #e11d48; font-family: monospace;">
                            {{ $apt->final_price_cents ? $apt->final_price_cents->format() : 'R$ 0,00' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="fi-fin-text-center" style="padding: 2.5rem; color: #9ca3af;">
                            Nenhuma falta (no-show) registrada para esta seleção.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
