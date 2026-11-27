@extends('layouts.app')

@section('title', 'Demande de devis')
@section('description', 'Décrivez votre projet et recevez un devis personnalisé de RysoTech.')

@section('content')
<section class="mx-auto max-w-3xl px-4 py-12">
    <h1 class="text-3xl font-bold text-slate-900">Demander un devis</h1>
    <p class="mt-4 text-slate-600">Décrivez votre besoin. Nous vous recontactons avec une proposition.</p>

    <div class="mt-8">
        @include('partials.alerts')

        <form method="POST" action="{{ route('quote.store') }}" class="space-y-4">
            @csrf
            <div class="hidden" aria-hidden="true">
                <input type="text" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium">Nom complet *</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required
                           class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label for="company" class="block text-sm font-medium">Entreprise / organisation</label>
                    <input id="company" name="company" type="text" value="{{ old('company') }}"
                           class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium">Email *</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                           class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium">Téléphone *</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required
                           class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
                </div>
            </div>

            <div>
                <label for="service" class="block text-sm font-medium">Type de besoin</label>
                <select id="service" name="service" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
                    <option value="">Choisir...</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->title }}" @selected(old('service') === $service->title)>{{ $service->title }}</option>
                    @endforeach
                    <option value="Autre" @selected(old('service') === 'Autre')>Autre</option>
                </select>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium">Description du projet *</label>
                <textarea id="description" name="description" rows="6" required
                          class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">{{ old('description') }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="budget" class="block text-sm font-medium">Budget indicatif (FCFA)</label>
                    <input id="budget" name="budget" type="number" min="0" step="1" value="{{ old('budget') }}"
                           class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label for="deadline" class="block text-sm font-medium">Délai souhaité</label>
                    <input id="deadline" name="deadline" type="text" value="{{ old('deadline') }}" placeholder="Ex. : 1 mois"
                           class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
                </div>
            </div>

            <button type="submit" class="rounded-md bg-blue-600 px-6 py-3 font-medium text-white hover:bg-blue-700">Envoyer ma demande</button>
        </form>
    </div>
</section>
@endsection