@extends('layouts.site')

@section('meta_title', $model->meta_title ?: ($model->title . ' | ' . $settings->clinic_name))
@section('meta_description', $model->meta_description ?: ($settings->clinic_slogan ?? 'Cuidado médico de excelência, respeito e transparência.'))

@section('content')
    {{-- Cabeçalho Padrão e Discreto --}}
    <section class="bg-gradient-to-b from-sky-50 to-surface py-12 border-b border-line">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-ink tracking-tight leading-tight">
                {{ $model->title }}
            </h1>
            <p class="text-xs text-ink-muted mt-2 flex items-center gap-2">
                <span>{{ $settings->clinic_name }}</span>
                <span>•</span>
                <time datetime="{{ $model->updated_at?->toISOString() ?? date('c') }}">
                    Última atualização: {{ $model->updated_at?->format('d/m/Y') ?? date('d/m/Y') }}
                </time>
            </p>
        </div>
    </section>

    {{-- Conteúdo Formatado pelo Editor --}}
    <section class="py-12 sm:py-16 bg-surface">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <article class="prose prose-slate max-w-none text-ink leading-relaxed text-base sm:text-lg">
                {!! str_contains($model->content ?? '', '<') ? $model->content : nl2br(e($model->content ?? '')) !!}
            </article>
        </div>
    </section>
@endsection
