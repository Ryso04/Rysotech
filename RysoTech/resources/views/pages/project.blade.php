@extends('layouts.app')
@section('title', $project->title)
@section('description', $project->summary ?? $project->title)
@if ($project->image)@section('og_image', asset('storage/'.$project->image))@endif

@section('content')
<article>
    <section class="relative overflow-hidden">
        <div class="hero-grid absolute inset-0" aria-hidden="true"></div>
        <div class="container-site relative py-12 sm:py-16">
            <a href="{{ route('portfolio') }}" class="inline-flex items-center gap-2 font-bold text-royal-600 hover:text-royal-800"><span aria-hidden="true">←</span> Retour au portfolio</a>
            @if ($project->category)<p class="mt-8"><span class="eyebrow">{{ $project->category->name }}</span></p>@endif
            <h1 class="mt-5 max-w-3xl font-display text-4xl font-extrabold tracking-tight text-ink sm:text-5xl">{{ $project->title }}</h1>
            @if ($project->summary)<p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">{{ $project->summary }}</p>@endif
        </div>
    </section>
    <div class="container-site pb-16">
        <div class="overflow-hidden rounded-[2rem] shadow-soft" data-reveal>
            @if ($project->image)
                <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}" class="aspect-[16/8] w-full object-cover">
            @else
                <div class="relative grid aspect-[16/8] place-items-center bg-gradient-to-br from-royal-700 via-royal-500 to-cyan-400 p-8 text-center">
                    <div class="hero-grid absolute inset-0" aria-hidden="true"></div>
                    <div class="relative"><span class="mx-auto grid h-20 w-20 place-items-center rounded-[1.75rem] bg-white/20 font-display text-3xl font-extrabold text-white ring-1 ring-white/40 backdrop-blur">{{ mb_strtoupper(mb_substr($project->title, 0, 1)) }}</span><p class="mt-5 font-display text-2xl font-bold text-white">{{ $project->title }}</p></div>
                </div>
            @endif
        </div>
        <div class="card mx-auto -mt-8 relative max-w-4xl p-7 sm:p-10" data-reveal>
            <h2 class="font-display text-2xl font-extrabold text-ink">À propos du projet</h2>
            <div class="mt-4 whitespace-pre-line leading-8 text-slate-600">{{ $project->description }}</div>
            <div class="mt-8 flex flex-wrap gap-3">
                @if ($project->project_url)<a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="btn-primary">Voir le projet en ligne <span aria-hidden="true">↗</span></a>@endif
                <a href="{{ route('quote') }}" class="btn-secondary">Un projet similaire ?</a>
            </div>
        </div>
    </div>
</article>
@include('partials.cta')
@endsection
