@extends('layouts.app')

@section('title', 'Services')
@section('description', 'Découvrez les services de développement web proposés par RysoTech.')

@section('content')
<section class="mx-auto max-w-6xl px-4 py-12">
    <h1 class="text-3xl font-bold text-slate-900">Nos services</h1>
    <div class="mt-8 grid gap-6 md:grid-cols-2">
        @forelse ($services as $service)
            <article class="rounded-lg border border-slate-200 p-6">
                <h2 class="text-lg font-semibold text-slate-900">{{ $service->title }}</h2>
                <p class="mt-2 text-slate-600">{{ $service->description }}</p>
            </article>
        @empty
            <p class="text-slate-500">Aucun service publié pour le moment.</p>
        @endforelse
    </div>
</section>
@endsection