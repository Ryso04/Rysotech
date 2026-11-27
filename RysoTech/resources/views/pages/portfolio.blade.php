@extends('layouts.app')

@section('title', 'Portfolio')
@section('description', 'Les réalisations web de RysoTech : sites vitrines et applications.')

@section('content')
<section class="mx-auto max-w-6xl px-4 py-12">
    <h1 class="text-3xl font-bold text-slate-900">Portfolio</h1>

    <div class="mt-6 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('portfolio') }}"
           class="rounded-full border px-4 py-1 {{ $current ? 'border-slate-300' : 'border-blue-600 bg-blue-600 text-white' }}">Tous</a>
        @foreach ($categories as $category)
            <a href="{{ route('portfolio', ['category' => $category->slug]) }}"
               class="rounded-full border px-4 py-1 {{ $current === $category->slug ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-300' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @forelse ($projects as $project)
            @include('partials.project-card', ['project' => $project])
        @empty
            <p class="text-slate-500">Aucun projet dans cette catégorie.</p>
        @endforelse
    </div>
</section>
@endsection