@props([
    'eyebrow',
    'title',
    'linkHref' => null,
    'linkLabel' => null,
    'bg' => 'bg-surface',
    'id',
])

{{-- Seção com carrossel (Alpine.js + CSS scroll-snap) --}}
<section id="{{ $id }}" class="py-16 {{ $bg }}" aria-labelledby="{{ $id }}-title">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
         x-data="{
            el: null,
            canPrev: false,
            canNext: true,
            init() {
                this.el = this.$refs.track;
                this.update();
            },
            update() {
                this.canPrev = this.el.scrollLeft > 4;
                this.canNext = this.el.scrollLeft + this.el.clientWidth < this.el.scrollWidth - 4;
            },
            scrollByCard(dir) {
                const card = this.el.querySelector('[data-card]');
                const step = card ? card.getBoundingClientRect().width + 24 : this.el.clientWidth * 0.8;
                this.el.scrollBy({ left: dir * step, behavior: 'smooth' });
            }
         }"
         x-init="window.addEventListener('resize', () => update())">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold text-brand uppercase tracking-widest">{{ $eyebrow }}</span>
                <h2 id="{{ $id }}-title" class="text-3xl font-extrabold text-ink mt-1">{{ $title }}</h2>
            </div>
            <div class="flex items-center gap-4">
                @if($linkHref)
                    <a href="{{ $linkHref }}" class="text-sm font-semibold text-brand hover:text-brand-strong flex items-center gap-1 group">
                        {{ $linkLabel }}
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @endif
                <div class="hidden sm:flex items-center gap-2">
                    <button type="button" @click="scrollByCard(-1)" :disabled="!canPrev"
                            class="w-10 h-10 rounded-full border border-line bg-surface text-ink flex items-center justify-center shadow-xs hover:bg-sky-600 hover:text-white hover:border-sky-600 disabled:opacity-40 disabled:pointer-events-none transition-colors"
                            aria-label="Anterior">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" @click="scrollByCard(1)" :disabled="!canNext"
                            class="w-10 h-10 rounded-full border border-line bg-surface text-ink flex items-center justify-center shadow-xs hover:bg-sky-600 hover:text-white hover:border-sky-600 disabled:opacity-40 disabled:pointer-events-none transition-colors"
                            aria-label="Próximo">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <div x-ref="track" @scroll.passive="update()"
             class="flex gap-6 items-start overflow-x-auto snap-x snap-mandatory scroll-smooth pb-4 -mx-4 px-4 sm:mx-0 sm:px-0 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            {{ $slot }}
        </div>
    </div>
</section>
