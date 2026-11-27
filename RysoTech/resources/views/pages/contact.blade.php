@extends('layouts.app')

@section('title', 'Contact')
@section('description', 'Contactez RysoTech pour votre projet web.')

@section('content')
<section class="mx-auto grid max-w-6xl gap-10 px-4 py-12 md:grid-cols-3">
    <div>
        <h1 class="text-3xl font-bold text-slate-900">Contact</h1>
        <p class="mt-4 text-slate-600">Une question ? Un projet ? Écrivez-nous.</p>
        <ul class="mt-6 space-y-2 text-sm text-slate-700">
            @if (!empty($settings['contact_email']))<li>Email : {{ $settings['contact_email'] }}</li>@endif
            @if (!empty($settings['contact_phone']))<li>Téléphone : {{ $settings['contact_phone'] }}</li>@endif
            @if (!empty($settings['address']))<li>Adresse : {{ $settings['address'] }}</li>@endif
        </ul>
    </div>

    <div class="md:col-span-2">
        @include('partials.alerts')

        <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
            @csrf
            <div class="hidden" aria-hidden="true">
                <input type="text" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div>
                <label for="name" class="block text-sm font-medium">Nom complet *</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                       class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="email" class="block text-sm font-medium">Email *</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                           class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium">Téléphone</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                           class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
                </div>
            </div>
            <div>
                <label for="subject" class="block text-sm font-medium">Sujet *</label>
                <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required
                       class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label for="message" class="block text-sm font-medium">Message *</label>
                <textarea id="message" name="message" rows="6" required
                          class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="rounded-md bg-blue-600 px-6 py-3 font-medium text-white hover:bg-blue-700">Envoyer le message</button>
        </form>
    </div>
</section>
@endsection