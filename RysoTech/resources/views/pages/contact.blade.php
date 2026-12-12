@extends('layouts.app')
@section('title', 'Contact')
@section('description', 'Contactez RysoTech pour votre projet web.')

@section('content')
@include('partials.page-hero', ['eyebrow' => 'Contact', 'title' => 'Parlons de votre projet', 'text' => 'Une question, une idée ou un besoin précis ? Écrivez-nous, nous vous répondrons rapidement.'])
<section class="container-site grid gap-7 pb-20 lg:grid-cols-3">
    <aside class="space-y-4">
        @if (!empty($settings['contact_email']))
            <a href="mailto:{{ $settings['contact_email'] }}" class="card block p-6 transition hover:-translate-y-1 hover:shadow-soft" data-reveal><p class="text-xs font-bold uppercase tracking-widest text-royal-600">Email</p><p class="mt-2 break-all font-display font-bold text-ink">{{ $settings['contact_email'] }}</p></a>
        @endif
        @if (!empty($settings['contact_phone']))
            <div class="card p-6" data-reveal><p class="text-xs font-bold uppercase tracking-widest text-royal-600">Téléphone</p><p class="mt-2 font-display font-bold text-ink">{{ $settings['contact_phone'] }}</p></div>
        @endif
        @if (!empty($settings['address']))
            <div class="card p-6" data-reveal><p class="text-xs font-bold uppercase tracking-widest text-royal-600">Adresse</p><p class="mt-2 font-display font-bold text-ink">{{ $settings['address'] }}</p></div>
        @endif
        <div class="rounded-[1.75rem] bg-royal-700 p-6 text-white" data-reveal>
            <p class="font-display font-bold">Vous préférez un devis structuré ?</p>
            <p class="mt-2 text-sm leading-6 text-royal-100">Décrivez votre besoin en quelques minutes.</p>
            <a href="{{ route('quote') }}" class="btn-white mt-4 !px-5 !py-2.5">Demander un devis</a>
        </div>
    </aside>
    <div class="card p-6 sm:p-9 lg:col-span-2" data-reveal>
        @include('partials.alerts')
        <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
            @csrf
            <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
            <div><label for="name" class="label">Nom complet <span class="text-red-600">*</span></label><input id="name" name="name" type="text" value="{{ old('name') }}" required class="input" placeholder="Votre nom" autocomplete="name">@error('name')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label for="email" class="label">Email <span class="text-red-600">*</span></label><input id="email" name="email" type="email" value="{{ old('email') }}" required class="input" placeholder="vous@exemple.com" autocomplete="email">@error('email')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="phone" class="label">Téléphone</label><input id="phone" name="phone" type="tel" value="{{ old('phone') }}" class="input" placeholder="+226 ..." autocomplete="tel"></div>
            </div>
            <div><label for="subject" class="label">Sujet <span class="text-red-600">*</span></label><input id="subject" name="subject" type="text" value="{{ old('subject') }}" required class="input" placeholder="Objet de votre message">@error('subject')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label for="message" class="label">Message <span class="text-red-600">*</span></label><textarea id="message" name="message" rows="6" required class="input" placeholder="Bonjour, je souhaite...">{{ old('message') }}</textarea>@error('message')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <button type="submit" class="btn-primary w-full sm:w-auto">Envoyer le message <span aria-hidden="true">→</span></button>
        </form>
    </div>
</section>
@endsection
