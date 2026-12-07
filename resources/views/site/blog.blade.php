@extends('layouts.site')

@section('meta_title', 'Blog da Saúde | ' . ($settings->clinic_name ?? 'Clínica Base'))
@section('meta_description', 'Artigos médicos, dicas de prevenção e novidades sobre saúde preparados pela equipe multidisciplinar da Clínica Base.')

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-surface py-12 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Artigos & Orientações Médicas</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-ink tracking-tight">
                Blog da Saúde
                @if($currentCategory)
                    <span class="text-brand font-semibold text-2xl block sm:inline sm:ml-2">• {{ $currentCategory }}</span>
                @endif
            </h1>
            <p class="text-base text-ink-muted mt-2 max-w-2xl">
                Conteúdos confiáveis sobre prevenção, hábitos saudáveis e orientações médicas preparados por nossa equipe para o seu bem-estar diário.
            </p>

            {{-- Barra de Busca do Blog --}}
            <form action="{{ route('blog') }}" method="GET" class="mt-6 max-w-md flex items-center gap-2">
                @if(request('categoria'))
                    <input type="hidden" name="categoria" value="{{ request('categoria') }}">
                @endif
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por tema ou palavra-chave..."
                       class="w-full bg-surface border border-line rounded-xl px-4 py-2.5 text-sm text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500">
                <button type="submit" class="inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-sm px-5 py-2.5 rounded-xl shadow-xs hover:shadow-md transition-all duration-200 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Buscar</span>
                </button>
            </form>

            {{-- Filtros Rápidos por Categoria --}}
            @if(isset($categories) && $categories->isNotEmpty())
                <div class="mt-6 flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
                    <a href="{{ route('blog') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all {{ empty($currentCategory) ? 'bg-sky-600 text-white shadow-xs' : 'bg-surface text-ink-muted hover:bg-surface-muted border border-line' }}">
                        Todos os Artigos
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('blog', ['categoria' => $cat->slug]) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-all {{ ($currentCategory === $cat->name || request('categoria') === $cat->slug) ? 'bg-sky-600 text-white shadow-xs' : 'bg-surface text-ink-muted hover:bg-surface-muted border border-line' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="py-16 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($posts as $post)
                    <article class="bg-surface border border-line/80 hover:border-sky-300 rounded-3xl overflow-hidden shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col group">
                        {{-- Capa do Artigo --}}
                        <div class="relative aspect-[16/10] overflow-hidden bg-surface-muted">
                            <a href="{{ url($post->slug) }}" class="block w-full h-full">
                                @if($post->image_path)
                                    <img src="{{ asset('storage/' . ltrim($post->image_path, '/')) }}" alt="{{ $post->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-sky-100 via-surface-muted to-sky-50 flex items-center justify-center text-brand">
                                        <svg class="w-12 h-12 text-sky-400/80 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                    </div>
                                @endif
                            </a>
                            @if($post->category)
                                <a href="{{ route('blog', ['categoria' => \Illuminate\Support\Str::slug($post->category)]) }}" class="absolute top-3 left-3 bg-surface/95 hover:bg-surface text-brand-strong hover:text-sky-900 text-[11px] font-bold px-3 py-1 rounded-full shadow-2xs transition-colors">
                                    {{ $post->category }}
                                </a>
                            @endif
                        </div>

                        {{-- Conteúdo do Artigo --}}
                        <div class="p-6 flex flex-col flex-1 justify-between">
                            <div>
                                <div class="flex items-center text-xs text-slate-400 mb-3 font-medium">
                                    <time datetime="{{ ($post->published_at ?? $post->created_at)->toDateString() }}">
                                        {{ ucwords(($post->published_at ?? $post->created_at)->locale('pt_BR')->translatedFormat('d M Y')) }}
                                    </time>
                                </div>

                                <h2 class="text-xl font-bold text-ink group-hover:text-brand transition-colors leading-snug mb-3">
                                    <a href="{{ url($post->slug) }}">
                                        {{ $post->title }}
                                    </a>
                                </h2>

                                @if($post->summary)
                                    <p class="text-xs sm:text-sm text-ink-muted leading-relaxed line-clamp-3 mb-6">
                                        {{ $post->summary }}
                                    </p>
                                @endif
                            </div>

                            <div class="pt-4 border-t border-line flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-sky-100 text-brand-strong font-bold text-xs flex items-center justify-center">
                                        {{ substr($post->author_name ?? 'CB', 0, 1) }}
                                    </div>
                                    <span class="text-xs text-ink-muted font-medium truncate max-w-[140px]">
                                        {{ $post->author_name ?? 'Equipe Clínica Base' }}
                                    </span>
                                </div>

                                <a href="{{ url($post->slug) }}" class="inline-flex items-center gap-1 text-xs font-bold text-brand group-hover:text-brand-strong transition-colors">
                                    <span>Ler artigo</span>
                                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 text-center py-16 bg-page border border-line/80 rounded-3xl">
                        <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        <h3 class="text-base font-bold text-ink mb-1">Nenhum artigo encontrado</h3>
                        <p class="text-xs text-ink-muted">Tente buscar por outras palavras-chave ou volte mais tarde para novidades.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $posts->links('pagination.site') }}
            </div>
        </div>
    </section>
@endsection
