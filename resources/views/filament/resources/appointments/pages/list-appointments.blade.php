<x-filament-panels::page>
    @if ($this->viewMode === 'kanban')
        <div class="cb-kanban-root" x-data="{
            draggingId: null,
            dragOverColumn: null,
            startDrag(e, id) {
                this.draggingId = id;
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', id);
            },
            onDrop(columnStatus) {
                if (this.draggingId) {
                    $wire.updateAppointmentStatus(parseInt(this.draggingId), columnStatus);
                    this.draggingId = null;
                    this.dragOverColumn = null;
                }
            }
        }">
            <!-- Estilos Escopados do Modo Kanban -->
            <style>
                .cb-kanban-root {
                    display: flex;
                    flex-direction: column;
                    gap: 16px;
                    width: 100%;
                    font-family: inherit;
                    box-sizing: border-box;
                }

                /* Scroll Horizontal e Grade */
                .cb-kanban-scroll {
                    width: 100%;
                    overflow-x: auto;
                    padding-bottom: 12px;
                    box-sizing: border-box;
                }

                .cb-kanban-scroll::-webkit-scrollbar {
                    height: 8px;
                }

                .cb-kanban-scroll::-webkit-scrollbar-track {
                    background: #0f172a;
                    border-radius: 4px;
                }

                .cb-kanban-scroll::-webkit-scrollbar-thumb {
                    background: #334155;
                    border-radius: 4px;
                }

                .cb-kanban-scroll::-webkit-scrollbar-thumb:hover {
                    background: #475569;
                }

                .cb-kanban-grid {
                    display: grid;
                    grid-template-columns: repeat(5, minmax(260px, 1fr));
                    gap: 14px;
                    align-items: start;
                    min-width: 1340px;
                    width: 100%;
                    box-sizing: border-box;
                }

                /* Coluna */
                .cb-kanban-column {
                    display: flex;
                    flex-direction: column;
                    border-radius: 14px;
                    padding: 12px;
                    min-height: 600px;
                    border: 1px solid #1e293b;
                    background: #0b1120;
                    box-sizing: border-box;
                    transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
                }

                .cb-col-pending {
                    border-color: rgba(245, 158, 11, 0.3);
                    background: rgba(245, 158, 11, 0.03);
                }

                .cb-col-confirmed {
                    border-color: rgba(14, 165, 233, 0.3);
                    background: rgba(14, 165, 233, 0.03);
                }

                .cb-col-completed {
                    border-color: rgba(16, 185, 129, 0.3);
                    background: rgba(16, 185, 129, 0.03);
                }

                .cb-col-no_show {
                    border-color: rgba(100, 116, 139, 0.3);
                    background: rgba(100, 116, 139, 0.03);
                }

                .cb-col-cancelled {
                    border-color: rgba(239, 68, 68, 0.3);
                    background: rgba(239, 68, 68, 0.03);
                }

                .cb-kanban-column.is-drag-over {
                    border-color: #38bdf8 !important;
                    background: rgba(56, 189, 248, 0.08) !important;
                    box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.3);
                }

                /* Cabeçalho da Coluna */
                .cb-kanban-col-header {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    padding-bottom: 10px;
                    margin-bottom: 10px;
                    border-bottom: 1px solid rgba(148, 163, 184, 0.12);
                }

                .cb-kanban-col-title-wrap {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                }

                .cb-kanban-dot {
                    width: 9px;
                    height: 9px;
                    border-radius: 50%;
                    flex-shrink: 0;
                }

                .cb-dot-pending { background: #fbbf24; }
                .cb-dot-confirmed { background: #38bdf8; }
                .cb-dot-completed { background: #34d399; }
                .cb-dot-no_show { background: #94a3b8; }
                .cb-dot-cancelled { background: #f87171; }

                .cb-kanban-col-title {
                    font-size: 13px;
                    font-weight: 600;
                    color: #f1f5f9;
                    white-space: nowrap;
                }

                .cb-kanban-col-badge {
                    font-size: 11px;
                    font-weight: 600;
                    padding: 2px 7px;
                    border-radius: 9999px;
                    border: 1px solid transparent;
                }

                .cb-badge-pending {
                    color: #fbbf24;
                    background: rgba(245, 158, 11, 0.12);
                    border-color: rgba(245, 158, 11, 0.25);
                }

                .cb-badge-confirmed {
                    color: #38bdf8;
                    background: rgba(14, 165, 233, 0.12);
                    border-color: rgba(14, 165, 233, 0.25);
                }

                .cb-badge-completed {
                    color: #34d399;
                    background: rgba(16, 185, 129, 0.12);
                    border-color: rgba(16, 185, 129, 0.25);
                }

                .cb-badge-no_show {
                    color: #94a3b8;
                    background: rgba(100, 116, 139, 0.12);
                    border-color: rgba(100, 116, 139, 0.25);
                }

                .cb-badge-cancelled {
                    color: #f87171;
                    background: rgba(239, 68, 68, 0.12);
                    border-color: rgba(239, 68, 68, 0.25);
                }

                /* Lista de Cards */
                .cb-kanban-cards {
                    display: flex;
                    flex-direction: column;
                    gap: 10px;
                    flex: 1;
                    width: 100%;
                    box-sizing: border-box;
                }

                .cb-kanban-card {
                    background: #1e293b;
                    border: 1px solid #334155;
                    border-radius: 10px;
                    padding: 9px 11px;
                    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
                    cursor: grab;
                    transition: transform 0.12s ease, box-shadow 0.12s ease, border-color 0.12s ease;
                    box-sizing: border-box;
                    width: 100%;
                    overflow: hidden;
                    display: flex;
                    flex-direction: column;
                    gap: 6px;
                    position: relative;
                }

                .cb-kanban-card:active {
                    cursor: grabbing;
                }

                .cb-kanban-card:hover {
                    border-color: #475569;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
                    transform: translateY(-1px);
                }

                /* Acento lateral sutil por tipo de atendimento */
                .cb-card-consultation { border-left: 3px solid #38bdf8; }
                .cb-card-exam { border-left: 3px solid #c084fc; }
                .cb-card-combo { border-left: 3px solid #fbbf24; }
                .cb-card-therapy { border-left: 3px solid #34d399; }
                .cb-card-dentistry { border-left: 3px solid #f472b6; }
                .cb-card-default { border-left: 3px solid #64748b; }

                /* Topo do Card: Badge do Atendimento e Horário/Data */
                .cb-card-top-bar {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 6px;
                    width: 100%;
                    box-sizing: border-box;
                }

                .cb-card-tag {
                    font-size: 9.5px;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.4px;
                    padding: 1.5px 6px;
                    border-radius: 4px;
                    border: 1px solid transparent;
                    white-space: nowrap;
                    flex-shrink: 0;
                    line-height: 1.3;
                }

                .cb-tag-consultation {
                    color: #38bdf8;
                    background: rgba(14, 165, 233, 0.12);
                    border-color: rgba(14, 165, 233, 0.3);
                }

                .cb-tag-exam {
                    color: #c084fc;
                    background: rgba(168, 85, 247, 0.12);
                    border-color: rgba(168, 85, 247, 0.3);
                }

                .cb-tag-combo {
                    color: #fbbf24;
                    background: rgba(245, 158, 11, 0.12);
                    border-color: rgba(245, 158, 11, 0.3);
                }

                .cb-tag-therapy {
                    color: #34d399;
                    background: rgba(16, 185, 129, 0.12);
                    border-color: rgba(16, 185, 129, 0.3);
                }

                .cb-tag-dentistry {
                    color: #f472b6;
                    background: rgba(244, 114, 182, 0.12);
                    border-color: rgba(244, 114, 182, 0.3);
                }

                .cb-tag-default {
                    color: #94a3b8;
                    background: rgba(100, 116, 139, 0.12);
                    border-color: rgba(100, 116, 139, 0.3);
                }

                .cb-card-time-pill {
                    display: inline-flex;
                    align-items: center;
                    gap: 4px;
                    font-size: 11px;
                    font-weight: 600;
                    color: #cbd5e1;
                    background: rgba(15, 23, 42, 0.6);
                    border: 1px solid rgba(51, 65, 85, 0.6);
                    padding: 1.5px 6px;
                    border-radius: 5px;
                    white-space: nowrap;
                    flex-shrink: 0;
                    line-height: 1.3;
                }

                .cb-card-time-pill svg {
                    width: 11px;
                    height: 11px;
                    color: #fbbf24;
                    flex-shrink: 0;
                }

                /* Bloco do Paciente */
                .cb-card-patient-block {
                    display: flex;
                    flex-direction: column;
                    gap: 2px;
                    width: 100%;
                    box-sizing: border-box;
                }

                .cb-card-patient-name {
                    font-size: 13px;
                    font-weight: 700;
                    color: #f8fafc;
                    margin: 0;
                    line-height: 1.3;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }

                .cb-card-phone-row {
                    display: inline-flex;
                    align-items: center;
                    gap: 4px;
                    font-size: 11px;
                    font-weight: 500;
                    color: #94a3b8;
                    white-space: nowrap;
                }

                .cb-card-phone-row svg {
                    width: 11px;
                    height: 11px;
                    flex-shrink: 0;
                    color: #64748b;
                }

                .cb-card-code-row {
                    display: flex;
                    align-items: center;
                    width: 100%;
                    box-sizing: border-box;
                }

                .cb-card-code-badge {
                    display: inline-flex;
                    align-items: center;
                    gap: 4px;
                    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
                    font-size: 10px;
                    font-weight: 700;
                    letter-spacing: 0.04em;
                    padding: 1.5px 6px;
                    border-radius: 4px;
                    background: rgba(56, 189, 248, 0.1);
                    border: 1px solid rgba(56, 189, 248, 0.25);
                    color: #38bdf8;
                    line-height: 1.3;
                }

                .cb-card-code-badge svg {
                    width: 10px;
                    height: 10px;
                    flex-shrink: 0;
                    opacity: 0.75;
                }

                /* Informações do Atendimento (Compacto e leve) */
                .cb-card-body {
                    background: rgba(15, 23, 42, 0.5);
                    border: 1px solid rgba(51, 65, 85, 0.5);
                    border-radius: 6px;
                    padding: 6px 8px;
                    display: flex;
                    flex-direction: column;
                    gap: 3px;
                    width: 100%;
                    box-sizing: border-box;
                }

                .cb-card-service-title {
                    font-size: 11.5px;
                    font-weight: 600;
                    color: #e2e8f0;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    line-height: 1.3;
                }

                .cb-card-meta-row {
                    display: flex;
                    align-items: center;
                    gap: 4px;
                    font-size: 11px;
                    color: #94a3b8;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    line-height: 1.3;
                }

                .cb-card-meta-row svg {
                    width: 12px;
                    height: 12px;
                    flex-shrink: 0;
                }

                /* Rodapé e Ações do Card em Linha Única Integrada */
                .cb-card-footer {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 6px;
                    padding-top: 6px;
                    border-top: 1px solid rgba(51, 65, 85, 0.5);
                    width: 100%;
                    box-sizing: border-box;
                }

                .cb-card-status-select {
                    flex: 1;
                    min-width: 0;
                    height: 26px;
                    font-size: 11px;
                    color: #cbd5e1;
                    background: #0f172a;
                    border: 1px solid #334155;
                    border-radius: 5px;
                    padding: 0 6px;
                    outline: none;
                    cursor: pointer;
                    box-sizing: border-box;
                    transition: border-color 0.15s;
                    text-overflow: ellipsis;
                }

                .cb-card-status-select:focus {
                    border-color: #38bdf8;
                }

                .cb-card-actions-bar {
                    display: flex;
                    align-items: center;
                    gap: 4px;
                    flex-shrink: 0;
                }

                .cb-card-action-btn {
                    width: 26px;
                    height: 26px;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    border-radius: 5px;
                    text-decoration: none;
                    box-sizing: border-box;
                    transition: background-color 0.15s, border-color 0.15s, color 0.15s;
                    flex-shrink: 0;
                }

                .cb-btn-whatsapp {
                    background: rgba(16, 185, 129, 0.12);
                    border: 1px solid rgba(16, 185, 129, 0.3);
                    color: #34d399;
                }

                .cb-btn-whatsapp:hover {
                    background: rgba(16, 185, 129, 0.22);
                    border-color: rgba(16, 185, 129, 0.5);
                    color: #10b981;
                }

                .cb-btn-whatsapp svg {
                    width: 14px;
                    height: 14px;
                    fill: currentColor;
                    flex-shrink: 0;
                }

                .cb-btn-view {
                    background: rgba(14, 165, 233, 0.15);
                    border: 1px solid rgba(56, 189, 248, 0.35);
                    color: #38bdf8;
                }

                .cb-btn-view:hover {
                    background: rgba(14, 165, 233, 0.28);
                    border-color: rgba(56, 189, 248, 0.55);
                    color: #ffffff;
                }

                .cb-btn-view svg {
                    width: 12px;
                    height: 12px;
                    stroke: currentColor;
                    flex-shrink: 0;
                }

                .cb-btn-edit {
                    background: rgba(100, 116, 139, 0.18);
                    border: 1px solid rgba(100, 116, 139, 0.35);
                    color: #cbd5e1;
                }

                .cb-btn-edit:hover {
                    background: rgba(100, 116, 139, 0.3);
                    border-color: rgba(148, 163, 184, 0.5);
                    color: #ffffff;
                }

                .cb-btn-edit svg {
                    width: 12px;
                    height: 12px;
                    stroke: currentColor;
                    flex-shrink: 0;
                }

                .cb-kanban-empty {
                    border: 1px dashed #334155;
                    border-radius: 10px;
                    padding: 24px 12px;
                    text-align: center;
                    color: #64748b;
                    font-size: 12px;
                    background: rgba(15, 23, 42, 0.4);
                }

                /* Toolbar do Modo Kanban Arejada */
                .cb-kanban-toolbar-card {
                    padding: 16px 24px !important;
                    min-height: 64px !important;
                    border-radius: 12px;
                    margin-bottom: 24px !important;
                    box-sizing: border-box;
                    display: flex;
                    align-items: center;
                }

                .cb-kanban-toolbar-inner {
                    display: flex;
                    align-items: center;
                    justify-content: flex-end;
                    gap: 16px;
                    width: 100%;
                }

                .cb-kanban-search-wrap {
                    width: 320px;
                    max-width: 100%;
                }
            </style>

            @php
                $kanbanActiveFiltersCount = ($this->kanbanDatePreset !== 'todos' ? 1 : 0);
                if (! empty($this->kanbanBookableType)) {
                    $kanbanActiveFiltersCount++;
                }
            @endphp

            <!-- Toolbar Superior do Modo Kanban no Padrão do Listar (Filament) -->
            <div class="cb-kanban-toolbar-card fi-ta-ctn fi-card bg-white shadow-xs ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                <div class="cb-kanban-toolbar-inner">
                    <!-- Pesquisar -->
                    <div class="cb-kanban-search-wrap">
                        <x-filament::input.wrapper
                            inline-prefix
                            :prefix-icon="\Filament\Support\Icons\Heroicon::MagnifyingGlass"
                        >
                            <x-filament::input
                                type="search"
                                wire:model.live.debounce.300ms="kanbanSearch"
                                placeholder="Pesquisar..."
                                autocomplete="off"
                            />
                        </x-filament::input.wrapper>
                    </div>

                    <!-- Filtro Dropdown no Padrão do Listar -->
                    <x-filament::dropdown
                        :menu="false"
                        :teleport="true"
                        placement="bottom-end"
                        shift
                        :flip="false"
                        width="2xl"
                        class="fi-ta-filters-dropdown"
                    >
                        <x-slot name="trigger">
                            {{ $this->getTable()->getFiltersTriggerAction()->badge($kanbanActiveFiltersCount > 0 ? $kanbanActiveFiltersCount : null) }}
                        </x-slot>

                        <div style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1.25rem;">
                            <!-- Cabeçalho do Dropdown -->
                            <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding-bottom: 0.75rem;">
                                <h3 style="font-size: 1rem; font-weight: 600; color: #fff; margin: 0;">
                                    Filtros
                                </h3>
                                @if ($this->kanbanDatePreset !== '7_dias' || ! empty($this->kanbanSearch) || ! empty($this->kanbanBookableType) || $this->kanbanDateStart !== \Carbon\Carbon::today()->format('Y-m-d') || $this->kanbanDateEnd !== \Carbon\Carbon::today()->addDays(7)->format('Y-m-d'))
                                    <button
                                        type="button"
                                        wire:click="clearKanbanDateFilter"
                                        style="font-size: 0.875rem; font-weight: 600; color: #f87171; background: none; border: none; cursor: pointer; padding: 0;"
                                    >
                                        Limpar filtros
                                    </button>
                                @endif
                            </div>

                            <!-- Grade de 3 Colunas dos Filtros de Período -->
                            <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; align-items: start;">
                                <div>
                                    <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #fff; margin-bottom: 0.5rem;">
                                        Período
                                    </label>
                                    <x-filament::input.wrapper>
                                        <x-filament::input.select
                                            wire:model.live="kanbanDatePreset"
                                        >
                                            <option value="7_dias">7 dias</option>
                                            <option value="14_dias">14 dias</option>
                                            <option value="1_mes">1 mês</option>
                                            <option value="3_meses">3 meses</option>
                                            @if ($this->kanbanDatePreset === 'personalizado')
                                                <option value="personalizado">Personalizado</option>
                                            @endif
                                        </x-filament::input.select>
                                    </x-filament::input.wrapper>
                                </div>

                                <div>
                                    <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #fff; margin-bottom: 0.5rem;">
                                        Data de Início
                                    </label>
                                    <x-filament::input.wrapper>
                                        <x-filament::input
                                            type="date"
                                            wire:model.live="kanbanDateStart"
                                        />
                                    </x-filament::input.wrapper>
                                </div>

                                <div>
                                    <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #fff; margin-bottom: 0.5rem;">
                                        Data de Fim
                                    </label>
                                    <x-filament::input.wrapper>
                                        <x-filament::input
                                            type="date"
                                            wire:model.live="kanbanDateEnd"
                                        />
                                    </x-filament::input.wrapper>
                                </div>
                            </div>

                            <!-- Filtros Adicionais: Tipo de Atendimento -->
                            <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; align-items: start;">
                                <div>
                                    <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #fff; margin-bottom: 0.5rem;">
                                        Tipo de Atendimento
                                    </label>
                                    <x-filament::input.wrapper>
                                        <x-filament::input.select
                                            wire:model.live="kanbanBookableType"
                                        >
                                            <option value="">Todos</option>
                                            <option value="consultation">Consulta</option>
                                            <option value="exam">Exame</option>
                                            <option value="combo">Combo</option>
                                            <option value="therapy">Terapia</option>
                                            <option value="dentistry">Odontologia</option>
                                        </x-filament::input.select>
                                    </x-filament::input.wrapper>
                                </div>
                            </div>
                        </div>
                    </x-filament::dropdown>
                </div>
            </div>

            <!-- Colunas Kanban com Rolagem Horizontal Suave -->
            @php
                $columns = $this->getKanbanData();
            @endphp

            <div class="cb-kanban-scroll">
                <div class="cb-kanban-grid">
                    @foreach ($columns as $statusKey => $col)
                        <div
                            @dragover.prevent="dragOverColumn = '{{ $statusKey }}'"
                            @dragleave.prevent="if (dragOverColumn === '{{ $statusKey }}') dragOverColumn = null"
                            @drop.prevent="onDrop('{{ $statusKey }}')"
                            class="cb-kanban-column cb-col-{{ $statusKey }}"
                            :class="dragOverColumn === '{{ $statusKey }}' ? 'is-drag-over' : ''"
                        >
                            <!-- Cabeçalho da Coluna -->
                            <div class="cb-kanban-col-header">
                                <div class="cb-kanban-col-title-wrap">
                                    <span class="cb-kanban-dot cb-dot-{{ $statusKey }}"></span>
                                    <span class="cb-kanban-col-title">{{ $col['title'] }}</span>
                                </div>
                                <span class="cb-kanban-col-badge cb-badge-{{ $statusKey }}">
                                    {{ count($col['items']) }}
                                </span>
                            </div>

                            <!-- Lista de Cards -->
                            <div class="cb-kanban-cards">
                                @forelse ($col['items'] as $item)
                                    <div
                                        draggable="true"
                                        @dragstart="startDrag($event, {{ $item->id }})"
                                        @dragend="draggingId = null; dragOverColumn = null"
                                        class="cb-kanban-card cb-card-{{ $item->bookable_type ?? 'default' }}"
                                    >
                                        <!-- Topo do Card: Badge do Atendimento e Horário com Data -->
                                        @php
                                            $tagClass = match($item->bookable_type) {
                                                'consultation' => 'cb-tag-consultation',
                                                'exam' => 'cb-tag-exam',
                                                'combo' => 'cb-tag-combo',
                                                'therapy' => 'cb-tag-therapy',
                                                'dentistry' => 'cb-tag-dentistry',
                                                default => 'cb-tag-default',
                                            };
                                            $tagLabel = match($item->bookable_type) {
                                                'consultation' => 'Consulta',
                                                'exam' => 'Exame',
                                                'combo' => 'Combo',
                                                'therapy' => 'Terapia',
                                                'dentistry' => 'Odonto',
                                                default => ucfirst((string) $item->bookable_type),
                                            };
                                        @endphp

                                        <div class="cb-card-top-bar">
                                            <span class="cb-card-tag {{ $tagClass }}">
                                                {{ $tagLabel }}
                                            </span>

                                            <span class="cb-card-time-pill" title="Data e Horário: {{ $item->starts_at?->format('d/m/Y H:i') ?? '—' }}">
                                                <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <span>{{ $item->starts_at?->format('d/m • H:i') ?? '—' }}</span>
                                            </span>
                                        </div>

                                        @if ($item->verification_code)
                                            <div class="cb-card-code-row" title="Código de Registro: {{ $item->verification_code }}">
                                                <span class="cb-card-code-badge">
                                                    <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                                                    </svg>
                                                    {{ $item->verification_code }}
                                                </span>
                                            </div>
                                        @endif

                                        <!-- Bloco do Paciente (Nome e Telefone) -->
                                        <div class="cb-card-patient-block">
                                            <h4 class="cb-card-patient-name" title="{{ $item->patient_name }}">
                                                {{ $item->patient_name }}
                                            </h4>
                                            @if ($item->patient_phone)
                                                <div class="cb-card-phone-row" title="Telefone do Paciente">
                                                    <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                                    </svg>
                                                    <span>{{ $item->patient_phone }}</span>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Detalhe do Atendimento e Profissional -->
                                        <div class="cb-card-body">
                                            <div class="cb-card-service-title" title="{{ $item->bookable_title }}">
                                                {{ $item->bookable_title }}
                                            </div>
                                            @php
                                                $profDisplayName = $item->professional?->teamMember?->name ?? $item->professional_name;
                                            @endphp
                                            @if ($profDisplayName)
                                                <div class="cb-card-meta-row" title="Profissional: {{ $profDisplayName }}">
                                                    <svg style="color: #38bdf8;" width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                    </svg>
                                                    <span>{{ $profDisplayName }}</span>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Rodapé do Card: Mudança de Status e Ações Rápidas Integradas -->
                                        <div class="cb-card-footer">
                                            <select
                                                wire:change="updateAppointmentStatus({{ $item->id }}, $event.target.value)"
                                                class="cb-card-status-select"
                                                title="Mover status do agendamento"
                                            >
                                                <option value="pending" @selected($item->status->value === 'pending')>Pendente</option>
                                                <option value="confirmed" @selected($item->status->value === 'confirmed')>Confirmado</option>
                                                <option value="completed" @selected($item->status->value === 'completed')>Realizado</option>
                                                <option value="no_show" @selected($item->status->value === 'no_show')>Não Compareceu</option>
                                                <option value="cancelled" @selected($item->status->value === 'cancelled')>Cancelado</option>
                                            </select>

                                            <div class="cb-card-actions-bar">
                                                @if ($item->patient_phone)
                                                    @php
                                                        $cleanPhone = preg_replace('/\D/', '', (string) $item->patient_phone);
                                                    @endphp
                                                    <a
                                                        href="https://wa.me/55{{ $cleanPhone }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        title="Conversar no WhatsApp"
                                                        class="cb-card-action-btn cb-btn-whatsapp"
                                                    >
                                                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm10.639-5.748c-.287-.144-1.696-.837-1.959-.933-.263-.096-.454-.144-.645.144-.191.287-.743.933-.911 1.124-.167.191-.335.215-.622.072-.287-.144-1.21-.446-2.305-1.423-.852-.76-1.427-1.7-1.594-1.987-.167-.287-.018-.442.126-.585.13-.129.287-.335.43-.502.144-.167.191-.287.287-.478.096-.191.048-.359-.024-.502-.072-.144-.645-1.554-.885-2.129-.233-.561-.47-.485-.645-.494l-.55-.01c-.191 0-.502.072-.765.359-.263.287-1.004.981-1.004 2.392s1.028 2.774 1.171 2.965c.144.191 2.022 3.088 4.899 4.331.685.296 1.219.472 1.637.605.688.219 1.314.188 1.808.114.551-.082 1.696-.693 1.935-1.363.239-.67.239-1.244.167-1.363-.072-.119-.263-.191-.55-.335z"/>
                                                        </svg>
                                                    </a>
                                                @endif

                                                <a
                                                    href="{{ route('agendamento.confirmado', ['code' => $item->verification_code ?: $item->id]) }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    title="Visualizar Página de Confirmação"
                                                    class="cb-card-action-btn cb-btn-view"
                                                >
                                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                </a>

                                                <a
                                                    href="/admin/appointments/{{ $item->id }}/edit"
                                                    title="Editar Agendamento"
                                                    class="cb-card-action-btn cb-btn-edit"
                                                >
                                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                                    </svg>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="cb-kanban-empty">
                                        Nenhum agendamento neste status
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        <div class="cb-appointments-table-wrapper">
            {{ $this->table }}
        </div>
    @endif
</x-filament-panels::page>
