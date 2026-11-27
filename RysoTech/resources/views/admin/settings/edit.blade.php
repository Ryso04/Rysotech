@extends('admin.layout')

@section('title', 'Paramètres')

@php
    $groups = [
        'Informations générales' => [
            ['site_name', 'Nom du site *', 'text'],
            ['site_tagline', 'Slogan', 'text'],
        ],
        'Coordonnées' => [
            ['contact_email', 'Email de contact', 'email'],
            ['contact_phone', 'Téléphone', 'text'],
            ['whatsapp', 'WhatsApp (numéro avec indicatif)', 'text'],
            ['address', 'Adresse', 'text'],
        ],
        'Réseaux sociaux' => [
            ['facebook_url', 'Lien Facebook', 'url'],
            ['linkedin_url', 'Lien LinkedIn', 'url'],
        ],
        'Page À propos' => [
            ['about_presentation', 'Présentation', 'textarea'],
            ['about_approach', 'Démarche', 'textarea'],
            ['about_values', 'Valeurs (une par ligne)', 'textarea'],
            ['about_skills', 'Compétences (une par ligne)', 'textarea'],
        ],
    ];
@endphp

@section('content')
<h1 class="text-2xl font-bold text-slate-900">Paramètres du site</h1>

<form method="POST" action="{{ route('admin.settings.update') }}" class="mt-6 max-w-3xl space-y-8">
    @csrf
    @method('PUT')

    @foreach ($groups as $title => $fields)
        <section class="rounded-lg bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-slate-900">{{ $title }}</h2>
            <div class="mt-4 space-y-4">
                @foreach ($fields as [$key, $label, $type])
                    <div>
                        <label for="{{ $key }}" class="block text-sm font-medium">{{ $label }}</label>
                        @if ($type === 'textarea')
                            <textarea id="{{ $key }}" name="{{ $key }}" rows="4"
                                      class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">{{ old($key, $values[$key] ?? '') }}</textarea>
                        @else
                            <input id="{{ $key }}" name="{{ $key }}" type="{{ $type }}"
                                   value="{{ old($key, $values[$key] ?? '') }}"
                                   class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach

    <button type="submit" class="rounded-md bg-blue-600 px-6 py-3 font-medium text-white hover:bg-blue-700">Enregistrer les paramètres</button>
</form>
@endsection