@extends('layouts.site')

@section('meta_title', $model->meta_title ?? ($model->title . ' | ' . $settings->clinic_name))
@section('meta_description', $model->meta_description ?? $settings->clinic_slogan)

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-surface py-12 border-b border-line">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-ink tracking-tight">{{ $model->title }}</h1>
        </div>
    </section>

    <section class="py-16 bg-surface">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="prose prose-slate max-w-none text-sm sm:text-base leading-relaxed">
                {!! nl2br(e($model->content)) !!}
            </div>
        </div>
    </section>
@endsection
