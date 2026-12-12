@extends('layouts.app')
@section('title', 'Demande de devis')
@section('description', 'Décrivez votre projet et recevez un devis personnalisé de RysoTech.')

@section('content')
@include('partials.page-hero', ['eyebrow' => 'Devis gratuit', 'title' => 'Demander un devis', 'text' => 'Décrivez votre besoin en quelques minutes. Nous vous recontactons avec une proposition adaptée, sans engagement.'])
<section class="container-site grid gap-7 pb-20 lg:grid-cols-3">
    <aside class="space-y-4">
        @foreach ([['1','Décrivez votre projet','Type de site, objectifs, fonctionnalités souhaitées et délai.'],['2','Nous étudions votre besoin','Nous vous recontactons si une précision est nécessaire.'],['3','Recevez votre proposition','Un devis clair, adapté à votre budget et à vos priorités.']] as [$n,$t,$s])
            <div class="card flex gap-4 p-6" data-reveal><span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-royal-600 font-display font-extrabold text-white">{{ $n }}</span><div><h2 class="font-display font-bold text-ink">{{ $t }}</h2><p class="mt-1 text-sm leading-6 text-slate-600">{{ $s }}</p></div></div>
        @endforeach
        @if (!empty($site['contact_email']))<p class="px-2 text-sm text-slate-500">Vous préférez écrire directement ? <a href="mailto:{{ $site['contact_email'] }}" class="font-bold text-royal-600">{{ $site['contact_email'] }}</a></p>@endif
    </aside>
    <div class="card p-6 sm:p-9 lg:col-span-2" data-reveal>
        @include('partials.alerts')
        <form method="POST" action="{{ route('quote.store') }}" class="space-y-5">
            @csrf
            <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label for="name" class="label">Nom complet <span class="text-red-600">*</span></label><input id="name" name="name" type="text" value="{{ old('name') }}" required class="input" placeholder="Votre nom" autocomplete="name">@error('name')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="company" class="label">Entreprise / organisation</label><input id="company" name="company" type="text" value="{{ old('company') }}" class="input" placeholder="Nom de votre structure" autocomplete="organization"></div>
                <div><label for="email" class="label">Email <span class="text-red-600">*</span></label><input id="email" name="email" type="email" value="{{ old('email') }}" required class="input" placeholder="vous@exemple.com" autocomplete="email">@error('email')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="phone" class="label">Téléphone <span class="text-red-600">*</span></label><input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required class="input" placeholder="+226 ..." autocomplete="tel">@error('phone')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            </div>
            <div><label for="service" class="label">Type de besoin</label>
                <select id="service" name="service" class="input">
                    <option value="">Choisir un service...</option>
                    @foreach ($services as $service)<option value="{{ $service->title }}" @selected(old('service', request('service')) === $service->title)>{{ $service->title }}</option>@endforeach
                    <option value="Autre" @selected(old('service', request('service')) === 'Autre')>Autre</option>
                </select>
            </div>
            <div><label for="description" class="label">Description du projet <span class="text-red-600">*</span></label><textarea id="description" name="description" rows="6" required class="input" placeholder="Parlez-nous de votre activité, de vos objectifs et des fonctionnalités souhaitées...">{{ old('description') }}</textarea>@error('description')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label for="budget" class="label">Budget indicatif (FCFA)</label><input id="budget" name="budget" type="number" min="0" step="1" value="{{ old('budget') }}" class="input" placeholder="Ex. : 250000"></div>
                <div><label for="deadline" class="label">Délai souhaité</label><input id="deadline" name="deadline" type="text" value="{{ old('deadline') }}" class="input" placeholder="Ex. : 1 mois"></div>
            </div>
            <button type="submit" class="btn-primary w-full sm:w-auto">Envoyer ma demande <span aria-hidden="true">→</span></button>
            <p class="text-xs leading-5 text-slate-500">En envoyant ce formulaire, vous acceptez d’être recontacté au sujet de votre projet.</p>
        </form>
    </div>
</section>
@endsection
