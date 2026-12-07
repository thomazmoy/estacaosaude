@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginação" class="flex flex-col items-center gap-4">
        <p class="text-xs text-ink-muted">
            Mostrando <span class="font-semibold text-ink">{{ $paginator->firstItem() }}</span>
            a <span class="font-semibold text-ink">{{ $paginator->lastItem() }}</span>
            de <span class="font-semibold text-ink">{{ $paginator->total() }}</span> resultados
        </p>

        <ul class="flex flex-wrap items-center justify-center gap-1.5">
            {{-- Anterior --}}
            <li>
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" class="inline-flex items-center gap-1 h-10 px-3.5 rounded-xl text-sm font-semibold text-slate-300 bg-page cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <span class="hidden sm:inline">Anterior</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Página anterior" class="inline-flex items-center gap-1 h-10 px-3.5 rounded-xl text-sm font-semibold text-ink bg-surface border border-line hover:border-sky-300 hover:text-brand-strong hover:bg-sky-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <span class="hidden sm:inline">Anterior</span>
                    </a>
                @endif
            </li>

            {{-- Números --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="inline-flex items-center justify-center w-6 h-10 text-sm text-slate-400">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex items-center justify-center min-w-10 h-10 px-3 rounded-xl text-sm font-bold text-white bg-sky-600 shadow-xs">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" aria-label="Ir para a página {{ $page }}" class="inline-flex items-center justify-center min-w-10 h-10 px-3 rounded-xl text-sm font-semibold text-ink bg-surface border border-line hover:border-sky-300 hover:text-brand-strong hover:bg-sky-50 transition-colors">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            {{-- Próxima --}}
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Próxima página" class="inline-flex items-center gap-1 h-10 px-3.5 rounded-xl text-sm font-semibold text-ink bg-surface border border-line hover:border-sky-300 hover:text-brand-strong hover:bg-sky-50 transition-colors">
                        <span class="hidden sm:inline">Próxima</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <span aria-disabled="true" class="inline-flex items-center gap-1 h-10 px-3.5 rounded-xl text-sm font-semibold text-slate-300 bg-page cursor-not-allowed">
                        <span class="hidden sm:inline">Próxima</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif

