<x-filament-panels::page>
    @php
        $viewData = $this->getViewData();
        $summary = $viewData['summary'];
        $units = $viewData['units'];
        $professionals = $viewData['professionals'];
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

            <div class="fi-fin-filter-item">
                <label class="fi-fin-label">Convênio / Tipo</label>
                <select wire:model.live="selectedConvenioId" class="fi-fin-select">
                    <option value="">Todos (Particular e Convênios)</option>
                    @foreach($convenios as $id => $name)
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
            <div class="fi-fin-kpi-value">{{ $summary['total'] }}</div>
            <div class="fi-fin-kpi-subtitle">Agendamentos no período</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-emerald">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Atendimentos Realizados</span>
                <span class="fi-fin-badge fi-fin-badge-emerald">{{ $summary['completed_rate'] }}%</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #059669;">{{ $summary['completed_count'] }}</div>
            <div class="fi-fin-kpi-subtitle">Taxa de conclusão</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-rose">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Faltas (No-Show)</span>
                <span class="fi-fin-badge fi-fin-badge-rose">{{ $summary['no_show_rate'] }}%</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #e11d48;">{{ $summary['no_show_count'] }}</div>
            <div class="fi-fin-kpi-subtitle">Pacientes ausentes</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-amber">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Cancelamentos</span>
                <span class="fi-fin-badge fi-fin-badge-amber">{{ $summary['cancelled_rate'] }}%</span>
            </div>
            <div class="fi-fin-kpi-value" style="color: #d97706;">{{ $summary['cancelled_count'] }}</div>
            <div class="fi-fin-kpi-subtitle">Horários desmarcados</div>
        </div>

        <div class="fi-fin-kpi-card fi-fin-kpi-emerald">
            <div class="fi-fin-kpi-header">
                <span class="fi-fin-kpi-title">Faturamento Total</span>
                <span class="fi-fin-badge fi-fin-badge-emerald">Receita</span>
            </div>
            <div class="fi-fin-kpi-value" style="font-family: monospace;">{{ $summary['total_billed']->format() }}</div>
            <div class="fi-fin-kpi-subtitle">Ticket Médio: {{ $summary['average_ticket']->format() }}</div>
        </div>
    </div>

    {{-- Tabela 1: Produtividade por Profissional --}}
    <div class="fi-fin-table-wrapper">
        <div class="fi-fin-table-header">
            <h3 class="fi-fin-section-title" style="margin-bottom: 0;">Produtividade por Profissional de Saúde</h3>
            <span class="fi-fin-badge fi-fin-badge-gray">{{ count($summary['by_professional']) }} profissionais ativos</span>
        </div>

        <table class="fi-fin-table">
            <thead>
                <tr>
                    <th>Profissional</th>
                    <th>Especialidade</th>
                    <th class="fi-fin-text-center">Total</th>
                    <th class="fi-fin-text-center">Realizados</th>
                    <th class="fi-fin-text-center">Faltas (No-Show)</th>
                    <th class="fi-fin-text-center">Cancelados</th>
                    <th class="fi-fin-text-right">Faturamento Gerado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($summary['by_professional'] as $prof)
                    <tr>
                        <td>
                            <strong>{{ $prof['name'] }}</strong>
                            @if(!empty($prof['crm']))
                                <span style="display: block; font-size: 0.75rem; color: #6b7280;">CRM: {{ $prof['crm'] }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="fi-fin-badge fi-fin-badge-sky">{{ $prof['specialty'] }}</span>
                        </td>
                        <td class="fi-fin-text-center font-bold">{{ $prof['total'] }}</td>
                        <td class="fi-fin-text-center font-bold" style="color: #059669;">{{ $prof['completed'] }}</td>
                        <td class="fi-fin-text-center font-bold" style="color: #e11d48;">{{ $prof['no_show'] }}</td>
                        <td class="fi-fin-text-center text-gray-500">{{ $prof['cancelled'] }}</td>
                        <td class="fi-fin-text-right font-black" style="font-family: monospace; font-size: 0.95rem;">
                            {{ $prof['billed']->format() }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="fi-fin-text-center" style="padding: 2.5rem; color: #9ca3af;">
                            Nenhum atendimento registrado no período selecionado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Distribuição por Categoria e Modalidade --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; margin-top: 1rem;">
        {{-- Card Categorias --}}
        <div class="fi-fin-table-wrapper">
            <div class="fi-fin-table-header">
                <h3 class="fi-fin-section-title" style="margin-bottom: 0;">Distribuição por Categoria de Serviço</h3>
            </div>
            <table class="fi-fin-table">
                <thead>
                    <tr>
                        <th>Categoria</th>
                        <th class="fi-fin-text-center">Quantidade</th>
                        <th class="fi-fin-text-right">Total Faturado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($summary['by_bookable_type'] as $type)
                        <tr>
                            <td><strong>{{ $type['label'] }}</strong></td>
                            <td class="fi-fin-text-center">{{ $type['count'] }} <span style="font-size: 0.75rem; color: #6b7280;">({{ $type['percentage'] }}%)</span></td>
                            <td class="fi-fin-text-right font-black" style="font-family: monospace;">{{ $type['billed']->format() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Card Particular vs Convênios --}}
        <div class="fi-fin-table-wrapper">
            <div class="fi-fin-table-header">
                <h3 class="fi-fin-section-title" style="margin-bottom: 0;">Atendimento Particular vs. Convênios</h3>
            </div>
            <table class="fi-fin-table">
                <thead>
                    <tr>
                        <th>Tipo</th>
                        <th class="fi-fin-text-center">Atendimentos</th>
                        <th class="fi-fin-text-right">Total Faturado</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <span class="fi-fin-badge fi-fin-badge-purple">Particular</span>
                        </td>
                        <td class="fi-fin-text-center font-bold">{{ $summary['by_modality']['particular_count'] }}</td>
                        <td class="fi-fin-text-right font-black" style="font-family: monospace;">{{ $summary['by_modality']['particular_billed']->format() }}</td>
                    </tr>
                    <tr>
                        <td>
                            <span class="fi-fin-badge fi-fin-badge-sky">Convênios Credenciados</span>
                        </td>
                        <td class="fi-fin-text-center font-bold">{{ $summary['by_modality']['convenio_count'] }}</td>
                        <td class="fi-fin-text-right font-black" style="font-family: monospace;">{{ $summary['by_modality']['convenio_billed']->format() }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>
