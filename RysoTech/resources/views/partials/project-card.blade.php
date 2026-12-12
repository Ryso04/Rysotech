<a href="{{ route('project', $project->slug) }}" class="group card block overflow-hidden transition duration-300 hover:-translate-y-1.5 hover:shadow-soft" data-reveal>
    <div class="relative aspect-[16/10] overflow-hidden bg-gradient-to-br from-royal-600 via-royal-500 to-cyan-400">
        @if ($project->image)
            <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="hero-grid absolute inset-0 opacity-70" aria-hidden="true"></div>
            <div class="absolute inset-0 grid place-items-center p-6 text-center" aria-hidden="true">
                <div>
                    <span class="mx-auto grid h-16 w-16 place-items-center rounded-3xl bg-white/20 font-display text-2xl font-extrabold text-white ring-1 ring-white/40 backdrop-blur">{{ mb_strtoupper(mb_substr($project->title, 0, 1)) }}</span>
                    <span class="mt-4 block font-display text-lg font-bold text-white/95">{{ $project->category->name ?? 'Projet web' }}</span>
                </div>
            </div>
        @endif
        @if ($project->category)
            <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-bold text-royal-700 shadow">{{ $project->category->name }}</span>
        @endif
    </div>
    <div class="p-6">
        <h3 class="font-display text-lg font-bold text-ink transition group-hover:text-royal-700">{{ $project->title }}</h3>
        <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-600">{{ $project->summary }}</p>
        <span class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-royal-600">Découvrir le projet <span aria-hidden="true" class="transition group-hover:translate-x-1">→</span></span>
    </div>
</a>
