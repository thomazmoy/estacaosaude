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
                    $wire.updateLeadStatus(parseInt(this.draggingId), columnStatus);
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

                .cb-kanban-topbar {
                    display: flex;
                    flex-direction: row;
                    align-items: center;
                    justify-content: space-between;
                    flex-wrap: wrap;
                    gap: 12px;
                    padding: 14px 18px;
                    background: #0f172a;
                    border: 1px solid #1e293b;
                    border-radius: 14px;
                    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
                    box-sizing: border-box;
                }

                .cb-kanban-title-group {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                }

                .cb-kanban-icon-box {
                    width: 38px;
                    height: 38px;
                    border-radius: 10px;
                    background: rgba(14, 165, 233, 0.12);
                    color: #38bdf8;
                    border: 1px solid rgba(14, 165, 233, 0.25);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    flex-shrink: 0;
                }

                .cb-kanban-icon-box svg {
                    width: 20px;
                    height: 20px;
                    stroke: currentColor;
                }

                .cb-kanban-heading {
                    margin: 0;
                    font-size: 14px;
                    font-weight: 600;
                    color: #f1f5f9;
                }

                .cb-kanban-subheading {
                    margin: 2px 0 0 0;
                    font-size: 12px;
                    color: #94a3b8;
                }

                .cb-kanban-search-box {
                    position: relative;
                    width: 100%;
                    max-width: 280px;
                }

                .cb-kanban-search-input {
                    width: 100%;
                    font-size: 12px;
                    color: #f1f5f9;
                    background: #1e293b;
                    border: 1px solid #334155;
                    border-radius: 10px;
                    padding: 7px 12px 7px 32px;
                    outline: none;
                    box-sizing: border-box;
                    transition: border-color 0.15s, box-shadow 0.15s;
                }

                .cb-kanban-search-input:focus {
                    border-color: #38bdf8;
                    box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.2);
                }

                .cb-kanban-search-icon {
                    position: absolute;
                    left: 10px;
                    top: 50%;
                    transform: translateY(-50%);
                    width: 14px;
                    height: 14px;
                    color: #64748b;
                    pointer-events: none;
                }

                .cb-kanban-search-clear {
                    position: absolute;
                    right: 8px;
                    top: 50%;
                    transform: translateY(-50%);
                    background: none;
                    border: none;
                    color: #94a3b8;
                    cursor: pointer;
                    font-size: 16px;
                    padding: 0 4px;
                    line-height: 1;
                }

                .cb-kanban-search-clear:hover {
                    color: #f1f5f9;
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

                .cb-kanban-grid-4 {
                    display: grid;
                    grid-template-columns: repeat(4, minmax(280px, 1fr));
                    gap: 14px;
                    align-items: start;
                    min-width: 1140px;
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

                .cb-col-new {
                    border-color: rgba(245, 158, 11, 0.3);
                    background: rgba(245, 158, 11, 0.03);
                }

                .cb-col-contacted {
                    border-color: rgba(14, 165, 233, 0.3);
                    background: rgba(14, 165, 233, 0.03);
                }

                .cb-col-converted {
                    border-color: rgba(16, 185, 129, 0.3);
                    background: rgba(16, 185, 129, 0.03);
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

                .cb-dot-new { background: #fbbf24; }
                .cb-dot-contacted { background: #38bdf8; }
                .cb-dot-converted { background: #34d399; }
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

                .cb-badge-new {
                    color: #fbbf24;
                    background: rgba(245, 158, 11, 0.12);
                    border-color: rgba(245, 158, 11, 0.25);
                }

                .cb-badge-contacted {
                    color: #38bdf8;
                    background: rgba(14, 165, 233, 0.12);
                    border-color: rgba(14, 165, 233, 0.25);
                }

                .cb-badge-converted {
                    color: #34d399;
                    background: rgba(16, 185, 129, 0.12);
                    border-color: rgba(16, 185, 129, 0.25);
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
                    border-left: 3px solid #38bdf8;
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

                /* Topo do Card */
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

                .cb-tag-lead-plan {
                    color: #38bdf8;
                    background: rgba(14, 165, 233, 0.12);
                    border-color: rgba(14, 165, 233, 0.3);
                    max-width: 150px;
                    overflow: hidden;
                    text-overflow: ellipsis;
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

                /* Bloco do Lead */
                .cb-card-lead-block {
                    display: flex;
                    flex-direction: column;
                    gap: 2px;
                    width: 100%;
                    box-sizing: border-box;
                }

                .cb-card-lead-name {
                    font-size: 13px;
                    font-weight: 700;
                    color: #f8fafc;
                    margin: 0;
                    line-height: 1.3;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }

                .cb-card-contact-row {
                    display: inline-flex;
                    align-items: center;
                    gap: 4px;
                    font-size: 11px;
                    font-weight: 500;
                    color: #94a3b8;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    line-height: 1.3;
                }

                .cb-card-contact-row svg {
                    width: 11px;
                    height: 11px;
                    flex-shrink: 0;
                    color: #64748b;
                }

                /* Mensagem do Lead */
                .cb-card-lead-message {
                    background: rgba(15, 23, 42, 0.5);
                    border: 1px solid rgba(51, 65, 85, 0.5);
                    border-radius: 6px;
                    padding: 5px 7px;
                    font-size: 11px;
                    color: #cbd5e1;
                    line-height: 1.35;
                    display: -webkit-box;
                    -webkit-line-clamp: 2;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                    box-sizing: border-box;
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
            </style>

            <!-- Barra Superior do Modo Kanban -->
            <div class="cb-kanban-topbar">
                <div class="cb-kanban-title-group">
                    <div class="cb-kanban-icon-box">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="cb-kanban-heading">Quadro Kanban de Leads do Cartão de Benefícios</h3>
                        <p class="cb-kanban-subheading">Arraste os leads entre as colunas ou use o seletor para atualizar o status</p>
                    </div>
                </div>

                <div class="cb-kanban-search-box">
                    <svg class="cb-kanban-search-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="kanbanSearch"
                        placeholder="Buscar por nome, plano ou telefone..."
                        class="cb-kanban-search-input"
                    >
                    @if ($this->kanbanSearch)
                        <button type="button" wire:click="$set('kanbanSearch', '')" class="cb-kanban-search-clear">
                            &times;
                        </button>
                    @endif
                </div>
            </div>

            <!-- Colunas Kanban com Rolagem Horizontal Suave -->
            @php
                $columns = $this->getKanbanData();
            @endphp

            <div class="cb-kanban-scroll">
                <div class="cb-kanban-grid-4">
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
                                        class="cb-kanban-card"
                                    >
                                        <!-- Topo do Card: Plano e Data/Horário -->
                                        <div class="cb-card-top-bar">
                                            <span class="cb-card-tag cb-tag-lead-plan" title="{{ $item->plan?->title ?? 'Sem Plano Especificado' }}">
                                                {{ $item->plan?->title ?? 'Sem Plano' }}
                                            </span>

                                            <span class="cb-card-time-pill" title="Data do Lead: {{ $item->created_at?->format('d/m/Y H:i') ?? '—' }}">
                                                <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <span>{{ $item->created_at?->format('d/m • H:i') ?? '—' }}</span>
                                            </span>
                                        </div>

                                        <!-- Bloco do Lead -->
                                        <div class="cb-card-lead-block">
                                            <h4 class="cb-card-lead-name" title="{{ $item->name }}">
                                                {{ $item->name }}
                                            </h4>
                                            @if ($item->phone)
                                                <div class="cb-card-contact-row" title="Telefone: {{ $item->phone }}">
                                                    <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                                    </svg>
                                                    <span>{{ $item->phone }}</span>
                                                </div>
                                            @endif
                                            @if ($item->email)
                                                <div class="cb-card-contact-row" title="E-mail: {{ $item->email }}">
                                                    <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                                    </svg>
                                                    <span>{{ $item->email }}</span>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Mensagem/Observação se houver -->
                                        @if (! empty($item->message))
                                            <div class="cb-card-lead-message" title="{{ $item->message }}">
                                                "{{ $item->message }}"
                                            </div>
                                        @endif

                                        <!-- Rodapé do Card: Mudança de Status e Ações Rápidas Integradas -->
                                        <div class="cb-card-footer">
                                            <select
                                                wire:change="updateLeadStatus({{ $item->id }}, $event.target.value)"
                                                class="cb-card-status-select"
                                                title="Mover status do lead"
                                            >
                                                <option value="new" @selected($item->status->value === 'new')>Novo</option>
                                                <option value="contacted" @selected($item->status->value === 'contacted')>Em Contato</option>
                                                <option value="converted" @selected($item->status->value === 'converted')>Adesão Concluída</option>
                                                <option value="cancelled" @selected($item->status->value === 'cancelled')>Cancelado / Sem Interesse</option>
                                            </select>

                                            <div class="cb-card-actions-bar">
                                                @if ($item->phone)
                                                    @php
                                                        $cleanPhone = preg_replace('/\D/', '', (string) $item->phone);
                                                        $waText = rawurlencode("Olá {$item->name}, recebemos seu interesse no Cartão de Benefícios da Clínica Base. Como podemos ajudar?");
                                                    @endphp
                                                    <a
                                                        href="https://wa.me/55{{ $cleanPhone }}?text={{ $waText }}"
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
                                                    href="/admin/benefit-card-leads/{{ $item->id }}/edit"
                                                    title="Editar Lead"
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
                                        Nenhum lead neste status
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        {{ $this->table }}
    @endif
</x-filament-panels::page>
