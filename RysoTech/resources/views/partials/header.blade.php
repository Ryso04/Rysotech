@php
    $links = [
        ['home', 'Accueil'],
        ['about', 'À propos'],
        ['services', 'Services'],
        ['portfolio', 'Portfolio'],
        ['contact', 'Contact'],
    ];
@endphp
<header data-site-header class="glass sticky top-0 z-50 border-b border-white/70 transition-shadow">
    <nav class="container-site flex items-center justify-between gap-4 py-3.5" aria-label="Navigation principale">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="{{ $site['site_name'] ?? 'RysoTech' }} — Accueil">
            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-royal-500 to-royal-800 font-display text-xl font-extrabold text-white shadow-lg shadow-royal-600/30">R</span>
            <span class="leading-none">
                <span class="font-display text-xl font-extrabold tracking-tight text-ink">{{ $site['site_name'] ?? 'RysoTech' }}</span>
                <span class="mt-1 hidden text-[11px] font-semibold uppercase tracking-[0.16em] text-royal-600 sm:block">Studio web</span>
            </span>
        </a>

        <ul class="hidden items-center gap-1 lg:flex">
            @foreach ($links as [$routeName, $label])
                <li><a href="{{ route($routeName) }}" @class(['nav-link', 'nav-link-active' => request()->routeIs($routeName) || ($routeName === 'portfolio' && request()->routeIs('project'))]) @if(request()->routeIs($routeName)) aria-current="page" @endif>{{ $label }}</a></li>
            @endforeach
        </ul>

        <div class="flex items-center gap-2">
            <a href="{{ route('quote') }}" class="btn-primary !hidden !px-5 !py-2.5 sm:!inline-flex">Demander un devis
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <button data-menu-button type="button" class="grid h-11 w-11 place-items-center rounded-full border border-royal-100 bg-white text-royal-800 shadow-sm lg:hidden" aria-label="Ouvrir ou fermer le menu" aria-expanded="false" aria-controls="menu-mobile">
                <svg data-menu-icon="closed" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/></svg>
                <svg data-menu-icon="open" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke-linecap="round"/></svg>
            </button>
        </div>
    </nav>

    <div id="menu-mobile" data-mobile-menu class="hidden border-t border-royal-100/80 bg-white/95 px-5 pb-6 pt-3 lg:hidden">
        <ul class="space-y-1">
            @foreach ($links as [$routeName, $label])
                <li><a href="{{ route($routeName) }}" @class(['block rounded-2xl px-4 py-3 font-semibold text-slate-700 hover:bg-royal-50', 'bg-royal-600 text-white hover:bg-royal-600' => request()->routeIs($routeName)])>{{ $label }}</a></li>
            @endforeach
        </ul>
        <a href="{{ route('quote') }}" class="btn-primary mt-4 w-full">Demander un devis gratuit</a>
        @if (!empty($site['contact_email']))
            <a href="mailto:{{ $site['contact_email'] }}" class="mt-3 block text-center text-sm font-semibold text-royal-700">{{ $site['contact_email'] }}</a>
        @endif
    </div>
</header>
