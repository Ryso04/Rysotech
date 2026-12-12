<section class="relative overflow-hidden">
    <div class="hero-grid absolute inset-0" aria-hidden="true"></div>
    <div class="absolute -top-24 right-0 h-72 w-72 rounded-full bg-royal-200/50 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative py-14 sm:py-20">
        <span class="eyebrow">{{ $eyebrow }}</span>
        <h1 class="mt-5 max-w-3xl font-display text-4xl font-extrabold tracking-tight text-ink sm:text-5xl">{{ $title }}</h1>
        @isset($text)<p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">{{ $text }}</p>@endisset
        @isset($slot){{ $slot }}@endisset
    </div>
</section>
