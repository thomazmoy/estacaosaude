<x-filament-panels::page>
    @php
        $cards = $this->getReportCards();
        $categories = collect($cards)->groupBy('category');
    @endphp

    <div style="margin-bottom: 1.5rem;">
        <p style="font-size: 0.95rem; color: #6b7280; margin: 0;">
            Selecione abaixo o relatório desejado para visualizar indicadores analíticos consolidados, aplicar filtros detalhados e exportar em formato <strong>PDF</strong> ou <strong>Excel</strong>.
        </p>
    </div>

    @foreach($categories as $categoryName => $reportList)
        @php
            $visibleReports = $reportList->filter(fn ($r) => $r['can_view']);
        @endphp

        @if($visibleReports->count() > 0)
            <div style="margin-bottom: 2rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; border-bottom: 1px solid #e5e7eb; padding-bottom: 0.5rem;">
                    <h2 class="fi-fin-section-title" style="margin: 0; font-size: 1.15rem; color: #0369a1;">
                        {{ $categoryName }}
                    </h2>
                    <span class="fi-fin-badge fi-fin-badge-gray">{{ $visibleReports->count() }} relatórios</span>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.25rem;">
                    @foreach($visibleReports as $report)
                        <div class="fi-fin-card" style="margin-bottom: 0; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.15s ease, box-shadow 0.15s ease; border-top: 3px solid #0284c7;">
                            <div>
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                                    <span class="fi-fin-badge {{ $report['badge_class'] }}">
                                        {{ $report['badge'] }}
                                    </span>
                                    <x-filament::icon
                                        :icon="$report['icon']"
                                        class="h-5 w-5 text-gray-400"
                                    />
                                </div>

                                <h3 style="font-size: 1rem; font-weight: 800; color: inherit; margin: 0 0 0.5rem 0; line-height: 1.3;">
                                    {{ $report['title'] }}
                                </h3>

                                <p style="font-size: 0.825rem; color: #6b7280; margin: 0 0 1.25rem 0; line-height: 1.5;">
                                    {{ $report['description'] }}
                                </p>
                            </div>

                            <div>
                                <a href="{{ $report['url'] }}" class="fi-fin-btn fi-fin-btn-primary" style="width: 100%; box-sizing: border-box;">
                                    <span>Acessar Relatório</span>
                                    <span>→</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
</x-filament-panels::page>
