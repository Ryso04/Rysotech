@extends('layouts.app')
@section('title', 'Développement web professionnel')
@section('description', 'RysoTech conçoit des sites vitrines, applications web et boutiques en ligne pour les entreprises, écoles et associations.')

@section('content')
<section class="relative overflow-hidden">
    <div class="hero-grid absolute inset-0" aria-hidden="true"></div>
    <div class="absolute -left-24 top-24 h-80 w-80 rounded-full bg-royal-200/60 blur-3xl" aria-hidden="true"></div>
    <div class="absolute -right-20 bottom-0 h-96 w-96 rounded-full bg-cyan-200/50 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative grid items-center gap-12 py-14 sm:py-20 lg:grid-cols-2 lg:py-24">
        <div data-reveal>
            <span class="eyebrow">Studio de développement web</span>
            <h1 class="mt-6 font-display text-[2.65rem] font-extrabold leading-[1.04] tracking-tight text-ink sm:text-6xl">
                Transformons vos idées en <span class="text-gradient">solutions digitales</span>
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">{{ $site['site_tagline'] ?? 'RysoTech conçoit des sites web professionnels pour les entreprises, écoles, associations et particuliers.' }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('quote') }}" class="btn-primary">Demander un devis gratuit <span aria-hidden="true">→</span></a>
                <a href="{{ route('portfolio') }}" class="btn-secondary">Voir nos réalisations</a>
            </div>
            <ul class="mt-9 grid max-w-lg grid-cols-3 gap-3 text-center sm:text-left">
                @foreach ([['Sur mesure','adapté à vos besoins'],['Responsive','mobile & desktop'],['Accompagnement','de A à Z']] as [$t,$s])
                    <li class="rounded-2xl border border-white bg-white/70 p-3 shadow-sm backdrop-blur">
                        <p class="font-display text-[11px] font-extrabold leading-tight text-ink min-[420px]:text-xs sm:text-sm">{{ $t }}</p><p class="mt-1 text-[11px] leading-4 text-slate-500 sm:text-xs">{{ $s }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="relative mx-auto w-full max-w-xl" data-reveal style="--reveal-delay:120ms">
            <div class="absolute inset-8 rounded-full bg-royal-300/30 blur-3xl" aria-hidden="true"></div>
            <img src="{{ asset('images/web-studio.webp') }}" alt="Illustration d'une plateforme web moderne en couches" width="1152" height="1024" fetchpriority="high" class="animate-floaty relative w-full drop-shadow-2xl">
            <div class="glass absolute -left-2 bottom-10 rounded-2xl border border-white px-4 py-3 shadow-card sm:left-2">
                <p class="font-display text-sm font-extrabold text-ink">Sites • Applications</p><p class="text-xs text-slate-500">Design moderne & performant</p>
            </div>
            <div class="glass absolute -right-2 top-8 rounded-2xl border border-white px-4 py-3 shadow-card sm:right-2">
                <p class="font-display text-sm font-extrabold text-royal-700">100% sur mesure</p><p class="text-xs text-slate-500">Pensé pour vos utilisateurs</p>
            </div>
        </div>
    </div>
</section>

<section class="container-site py-14 sm:py-20">
    <div class="flex flex-wrap items-end justify-between gap-5" data-reveal>
        <div><span class="eyebrow">Nos services</span><h2 class="mt-4 font-display text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Ce que nous créons pour vous</h2></div>
        <a href="{{ route('services') }}" class="font-bold text-royal-600 hover:text-royal-800">Tous nos services →</a>
    </div>
    <div class="mt-9 grid gap-6 md:grid-cols-3">
        @forelse ($services as $service)
            @include('partials.service-card', ['service' => $service, 'limit' => 120])
        @empty
            <p class="card p-6 text-slate-500 md:col-span-3">Les services seront bientôt disponibles.</p>
        @endforelse
    </div>
</section>

<section class="border-y border-royal-100 bg-white/60 py-14 sm:py-20">
    <div class="container-site">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <span class="eyebrow">Notre méthode</span>
            <h2 class="mt-4 font-display text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Un projet clair, du premier échange à la mise en ligne</h2>
        </div>
        <ol class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['01','Écoute','Nous comprenons votre activité, vos objectifs et vos utilisateurs.'],['02','Conception','Nous dessinons une expérience simple, moderne et efficace.'],['03','Développement','Nous construisons une solution rapide, sûre et facile à gérer.'],['04','Lancement','Nous testons, mettons en ligne et restons à vos côtés.']] as [$n,$t,$s])
                <li class="card p-6" data-reveal>
                    <span class="font-display text-sm font-extrabold text-royal-500">{{ $n }}</span>
                    <h3 class="mt-3 font-display text-lg font-bold text-ink">{{ $t }}</h3><p class="mt-2 text-sm leading-6 text-slate-600">{{ $s }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<section class="container-site py-14 sm:py-20">
    <div class="flex flex-wrap items-end justify-between gap-5" data-reveal>
        <div><span class="eyebrow">Portfolio</span><h2 class="mt-4 font-display text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Projets sélectionnés</h2></div>
        <a href="{{ route('portfolio') }}" class="font-bold text-royal-600 hover:text-royal-800">Tout le portfolio →</a>
    </div>
    <div class="mt-9 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($projects as $project)
            @include('partials.project-card', ['project' => $project])
        @empty
            <p class="card p-6 text-slate-500 md:col-span-3">Les réalisations seront bientôt publiées.</p>
        @endforelse
    </div>
</section>

@include('partials.cta')
@endsection
