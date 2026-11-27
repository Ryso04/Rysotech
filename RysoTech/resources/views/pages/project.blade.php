@extends('layouts.app')

@section('title', $project->title)
@section('description', $project->summary ?? $project->title)
@if ($project->image)
    @section('og_image', asset('storage/'.$project->image))
@endif

@section('content')
<article class="mx-auto max-w-3xl px-4 py-12">
    <a href="{{ route('portfolio') }}" class="text-sm text-blue-600 hover:underline">&larr; Retour au portfolio</a>
    @if ($project->category)
        <p class="mt-4 text-sm font-medium text-blue-600">{{ $project->category->name }}</p>
    @endif
    <h1 class="mt-1 text-3xl font-bold text-slate-900">{{ $project->title }}</h1>
    @if ($project->image)
    <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}" class="mt-6 w-full rounded-lg">
    @endif
    <div class="mt-6 whitespace-pre-line text-slate-700">{{ $project->description }}</div>
    @if ($project->project_url)
        <a href="{{ $project->project_url }}" target="_blank" rel="noopener"
           class="mt-6 inline-block rounded-md bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">Voir le projet</a>
    @endif
</article>
@endsection