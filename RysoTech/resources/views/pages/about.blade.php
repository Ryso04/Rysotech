@extends('layouts.app')
@section('title', 'À propos')
@section('description', 'Découvrez RysoTech : notre démarche, nos valeurs et nos compétences en développement web.')
@php
    $values = array_filter(preg_split('/\R/', $site['about_values'] ?? ''));
    $skills = array_filter(preg_split('/\R/', $site['about_skills'] ?? ''));
@endphp

@section('content')
@include('partials.page-hero', ['eyebrow' => 'À propos', 'title' => 'Une équipe web à l’écoute de vos ambitions', 'text' => $site['site_tagline'] ?? 'Nous aidons les entreprises, écoles et associations à transformer leurs idées en outils digitaux utiles.'])
<section class="container-site grid gap-6 pb-16 lg:grid-cols-5">
    <div class="card relative overflow-hidden p-7 sm:p-9 lg:col-span-3" data-reveal>
        <img src="{{ asset('images/web-studio.webp') }}" alt="" width="1152" height="1024" loading="lazy" class="float-right ml-5 hidden w-48 sm:block">
        @if (!empty($site['about_presentation']))
            <h2 class="font-display text-2xl font-extrabold text-ink">Qui sommes-nous ?</h2>
            <p class="mt-4 whitespace-pre-line leading-8 text-slate-600">{{ $site['about_presentation'] }}</p>
        @endif
        @if (!empty($site['about_approach']))
            <h2 class="mt-9 font-display text-2xl font-extrabold text-ink">Notre démarche</h2>
            <p class="mt-4 whitespace-pre-line leading-8 text-slate-600">{{ $site['about_approach'] }}</p>
        @endif
        @if (empty($site['about_presentation']) && empty($site['about_approach']))
            <h2 class="font-display text-2xl font-extrabold text-ink">Qui sommes-nous ?</h2>
            <p class="mt-4 leading-8 text-slate-600">RysoTech conçoit des sites et applications web modernes, rapides et faciles à administrer, adaptés aux réalités des organisations d’ici.</p>
        @endif
    </div>
    <div class="space-y-6 lg:col-span-2">
        @if (count($values))
            <div class="card p-7" data-reveal>
                <h2 class="font-display text-xl font-extrabold text-ink">Nos valeurs</h2>
                <ul class="mt-4 space-y-3">@foreach ($values as $value)<li class="flex gap-3 text-sm leading-6 text-slate-600"><span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-royal-100 text-xs font-bold text-royal-700">✓</span>{{ $value }}</li>@endforeach</ul>
            </div>
        @endif
        @if (count($skills))
            <div class="card p-7" data-reveal>
                <h2 class="font-display text-xl font-extrabold text-ink">Nos compétences</h2>
                <ul class="mt-4 flex flex-wrap gap-2">@foreach ($skills as $skill)<li class="rounded-full bg-royal-50 px-3.5 py-1.5 text-sm font-semibold text-royal-800 ring-1 ring-royal-100">{{ $skill }}</li>@endforeach</ul>
            </div>
        @endif
        <div class="rounded-[1.75rem] bg-royal-700 p-7 text-white shadow-soft" data-reveal>
            <h2 class="font-display text-xl font-extrabold">Travaillons ensemble</h2>
            <p class="mt-2 text-sm leading-6 text-royal-100">Racontez-nous votre projet, nous vous proposerons la solution la plus adaptée.</p>
            <a href="{{ route('quote') }}" class="btn-white mt-5 !px-5 !py-2.5">Demander un devis</a>
        </div>
    </div>
</section>
@include('partials.cta')
@endsection
