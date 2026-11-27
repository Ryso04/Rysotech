@extends('layouts.app')

@section('title', 'À propos')
@section('description', 'Découvrez RysoTech : notre démarche, nos valeurs et nos compétences en développement web.')

@php
    $values = array_filter(preg_split('/\R/', $site['about_values'] ?? ''));
    $skills = array_filter(preg_split('/\R/', $site['about_skills'] ?? ''));
@endphp

@section('content')
<section class="mx-auto max-w-4xl px-4 py-12">
    <h1 class="text-3xl font-bold text-slate-900">À propos de {{ $site['site_name'] ?? 'RysoTech' }}</h1>

    @if (!empty($site['about_presentation']))
        <p class="mt-6 whitespace-pre-line text-lg text-slate-700">{{ $site['about_presentation'] }}</p>
    @endif

    @if (!empty($site['about_approach']))
        <h2 class="mt-10 text-xl font-semibold text-slate-900">Notre démarche</h2>
        <p class="mt-3 whitespace-pre-line text-slate-700">{{ $site['about_approach'] }}</p>
    @endif

    <div class="mt-10 grid gap-8 md:grid-cols-2">
        @if (count($values))
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Nos valeurs</h2>
                <ul class="mt-3 list-disc space-y-1 pl-5 text-slate-700">
                    @foreach ($values as $value)<li>{{ $value }}</li>@endforeach
                </ul>
            </div>
        @endif
        @if (count($skills))
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Nos compétences</h2>
                <ul class="mt-3 list-disc space-y-1 pl-5 text-slate-700">
                    @foreach ($skills as $skill)<li>{{ $skill }}</li>@endforeach
                </ul>
            </div>
        @endif
    </div>

    <a href="{{ route('quote') }}" class="mt-10 inline-block rounded-md bg-blue-600 px-6 py-3 font-medium text-white hover:bg-blue-700">Demander un devis</a>
</section>
@endsection