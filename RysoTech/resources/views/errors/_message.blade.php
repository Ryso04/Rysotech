<section class="container-site py-20 text-center sm:py-28">
    <div class="card mx-auto max-w-xl px-6 py-12" data-reveal>
        <p class="eyebrow">Erreur {{ $code }}</p>
        <h1 class="mt-5 font-display text-3xl font-extrabold text-ink sm:text-4xl">{{ $title }}</h1>
        <p class="mx-auto mt-4 max-w-md leading-7 text-slate-600">{{ $text }}</p>
        <a href="{{ route('home') }}" class="btn-primary mt-8">Retour à l'accueil</a>
    </div>
</section>
