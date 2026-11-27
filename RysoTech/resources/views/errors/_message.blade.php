<section class="mx-auto max-w-xl px-4 py-24 text-center">
    <p class="text-sm font-semibold text-blue-600">Erreur {{ $code }}</p>
    <h1 class="mt-2 text-3xl font-bold text-slate-900">{{ $title }}</h1>
    <p class="mt-4 text-slate-600">{{ $text }}</p>
    <a href="{{ route('home') }}" class="mt-8 inline-block rounded-md bg-blue-600 px-6 py-3 font-medium text-white hover:bg-blue-700">Retour à l'accueil</a>
</section>