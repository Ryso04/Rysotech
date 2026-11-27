<a href="{{ route('project', $project->slug) }}" class="block overflow-hidden rounded-lg border border-slate-200 hover:shadow-md">
    <div class="flex h-40 items-center justify-center bg-slate-100 text-sm text-slate-400">
        @if ($project->image)
            <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}" loading="lazy" class="h-full w-full object-cover">        @else
            Aperçu à venir
        @endif
    </div>
    <div class="p-4">
        @if ($project->category)
            <span class="text-xs font-medium text-blue-600">{{ $project->category->name }}</span>
        @endif
        <h3 class="font-semibold text-slate-900">{{ $project->title }}</h3>
        <p class="mt-1 text-sm text-slate-600">{{ $project->summary }}</p>
    </div>
</a>