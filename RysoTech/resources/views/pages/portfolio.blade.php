@extends('layouts.app')
@section('title', 'Portfolio')
@section('description', 'Les réalisations web de RysoTech : sites vitrines et applications.')

@section('content')
@include('partials.page-hero', ['eyebrow' => 'Portfolio', 'title' => 'Nos réalisations', 'text' => 'Découvrez quelques projets conçus pour aider nos clients à présenter leur activité, vendre et mieux travailler au quotidien.'])
<section class="container-site pb-20">
    <div class="flex flex-wrap gap-2.5" role="list" aria-label="Filtrer par catégorie">
        <a href="{{ route('portfolio') }}" @class(['rounded-full border px-5 py-2.5 text-sm font-bold transition', 'border-royal-600 bg-royal-600 text-white shadow-lg shadow-royal-600/25' => !$current, 'border-royal-200 bg-white text-slate-600 hover:border-royal-400 hover:text-royal-700' => $current]) @if(!$current) aria-current="page" @endif>Tous les projets</a>
        @foreach ($categories as $category)
            <a href="{{ route('portfolio', ['category' => $category->slug]) }}" @class(['rounded-full border px-5 py-2.5 text-sm font-bold transition', 'border-royal-600 bg-royal-600 text-white shadow-lg shadow-royal-600/25' => $current === $category->slug, 'border-royal-200 bg-white text-slate-600 hover:border-royal-400 hover:text-royal-700' => $current !== $category->slug]) @if($current === $category->slug) aria-current="page" @endif>{{ $category->name }}</a>
        @endforeach
    </div>
    <div class="mt-9 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($projects as $project)
            @include('partials.project-card', ['project' => $project])
        @empty
            <div class="card p-8 text-center md:col-span-2 lg:col-span-3">
                <p class="font-display text-lg font-bold text-ink">Aucun projet dans cette catégorie pour le moment.</p>
                <p class="mt-2 text-sm text-slate-500">Explorez une autre catégorie ou lancez le vôtre avec nous.</p>
                <a href="{{ route('quote') }}" class="btn-primary mt-5">Démarrer mon projet</a>
            </div>
        @endforelse
    </div>
</section>
@include('partials.cta')
@endsection
