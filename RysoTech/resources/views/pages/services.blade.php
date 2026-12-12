@extends('layouts.app')
@section('title', 'Services')
@section('description', 'Découvrez les services de développement web proposés par RysoTech : sites vitrines, applications web et boutiques en ligne.')

@section('content')
@include('partials.page-hero', ['eyebrow' => 'Services', 'title' => 'Des solutions web pensées pour grandir avec vous', 'text' => 'Site vitrine, application métier ou boutique en ligne : chaque projet est conçu sur mesure, avec un design soigné et une gestion simple au quotidien.'])
<section class="container-site pb-16">
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($services as $service)
            @include('partials.service-card', ['service' => $service, 'limit' => 260])
        @empty
            <p class="card p-6 text-slate-500 md:col-span-2 lg:col-span-3">Aucun service publié pour le moment.</p>
        @endforelse
    </div>
    <div class="card mt-10 grid gap-6 p-7 sm:p-9 lg:grid-cols-3" data-reveal>
        @foreach ([['Design responsive','Une expérience impeccable sur téléphone, tablette et ordinateur.'],['Performance & SEO','Des pages rapides et une structure pensée pour être trouvée.'],['Suivi humain','Un interlocuteur qui vous accompagne avant, pendant et après le lancement.']] as [$t,$s])
            <div><h2 class="font-display font-bold text-ink">{{ $t }}</h2><p class="mt-2 text-sm leading-6 text-slate-600">{{ $s }}</p></div>
        @endforeach
    </div>
</section>
@include('partials.cta')
@endsection
