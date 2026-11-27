@extends('layouts.app')

@section('title', 'Développement web professionnel')

@section('content')
<section class="mx-auto max-w-6xl px-4 py-20 text-center">
    <h1 class="text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">
        Transformons vos idées en <span class="text-blue-600">solutions digitales</span>
    </h1>
    <p class="mx-auto mt-6 max-w-2xl text-lg text-slate-600">
        RysoTech conçoit des sites web professionnels pour les entreprises, écoles, associations et particuliers.
    </p>
    <div class="mt-8 flex flex-wrap justify-center gap-4">
        <a href="#" class="rounded-md bg-blue-600 px-6 py-3 font-medium text-white hover:bg-blue-700">Demander un devis</a>
        <a href="{{ route('portfolio') }}" class="rounded-md border border-slate-300 px-6 py-3 font-medium hover:bg-slate-50">Voir nos réalisations</a>
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 py-12">
    <h2 class="text-2xl font-bold text-slate-900">Nos services</h2>
    <div class="mt-6 grid gap-6 md:grid-cols-3">
        @forelse ($services as $service)
            <article class="rounded-lg border border-slate-200 p-6">
                <h3 class="font-semibold text-slate-900">{{ $service->title }}</h3>
                <p class="mt-2 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($service->description, 110) }}</p>
            </article>
        @empty
            <p class="text-slate-500">Les services seront bientôt disponibles.</p>
        @endforelse
    </div>
    <a href="{{ route('services') }}" class="mt-6 inline-block text-sm font-medium text-blue-600 hover:underline">Tous nos services</a>
</section>

<section class="mx-auto max-w-6xl px-4 py-12">
    <h2 class="text-2xl font-bold text-slate-900">Projets sélectionnés</h2>
    <div class="mt-6 grid gap-6 md:grid-cols-3">
        @forelse ($projects as $project)
            @include('partials.project-card', ['project' => $project])
        @empty
            <p class="text-slate-500">Les réalisations seront bientôt publiées.</p>
        @endforelse
    </div>
    <a href="{{ route('portfolio') }}" class="mt-6 inline-block text-sm font-medium text-blue-600 hover:underline">Tout le portfolio</a>
</section>
@endsection