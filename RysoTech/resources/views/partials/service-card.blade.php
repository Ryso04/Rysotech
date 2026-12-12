@php
    $artwork = [
        'site-vitrine' => 'images/site-vitrine.webp',
        'application-web' => 'images/application-web.webp',
        'application-web-sur-mesure' => 'images/application-web.webp',
        'boutique-en-ligne' => 'images/boutique-en-ligne.webp',
    ][$service->slug] ?? null;
@endphp
<article class="group card relative overflow-hidden p-7 transition duration-300 hover:-translate-y-1.5 hover:shadow-soft" data-reveal>
    <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-royal-50 transition group-hover:bg-royal-100" aria-hidden="true"></div>
    <div class="relative">
        @if ($artwork)
            <img src="{{ asset($artwork) }}" alt="" width="256" height="256" loading="lazy" class="h-28 w-28 object-contain drop-shadow-xl transition duration-300 group-hover:scale-105">
        @elseif (!empty($service->icon))
            <span class="grid h-16 w-16 place-items-center rounded-3xl bg-royal-600 font-display text-xl font-extrabold text-white shadow-lg shadow-royal-600/25">{{ $service->icon }}</span>
        @else
            <span class="grid h-16 w-16 place-items-center rounded-3xl bg-royal-600 font-display text-xl font-extrabold text-white shadow-lg shadow-royal-600/25">{{ mb_strtoupper(mb_substr($service->title, 0, 1)) }}</span>
        @endif
        <h3 class="mt-5 font-display text-xl font-bold text-ink">{{ $service->title }}</h3>
        <p class="mt-2.5 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($service->description, $limit ?? 180) }}</p>
        <a href="{{ route('quote', ['service' => $service->title]) }}" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-royal-600 hover:text-royal-800">Demander ce service <span aria-hidden="true" class="transition group-hover:translate-x-1">→</span></a>
    </div>
</article>
