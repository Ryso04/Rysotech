@extends('admin.layout')

@section('title', 'Tableau de bord')

@section('content')
<h1 class="text-2xl font-bold text-slate-900">Tableau de bord</h1>

<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @foreach ([
        ['Services', $servicesCount],
        ['Projets', $projectsCount],
        ['Messages non lus', $unreadMessages],
        ['Devis en attente', $pendingQuotes],
    ] as [$label, $value])
        <div class="rounded-lg bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">{{ $label }}</p>
            <p class="mt-1 text-3xl font-bold text-slate-900">{{ $value }}</p>
        </div>
    @endforeach
</div>

<div class="mt-8 grid gap-6 lg:grid-cols-2">
    <section class="rounded-lg bg-white p-5 shadow-sm">
        <h2 class="font-semibold">Derniers messages</h2>
        <ul class="mt-3 divide-y text-sm">
            @forelse ($latestMessages as $m)
                <li class="py-2">
                    <span class="font-medium">{{ $m->name }}</span> : {{ $m->subject }}
                    <span class="block text-xs text-slate-400">{{ $m->created_at->format('d/m/Y H:i') }}{{ $m->read_at ? '' : ' • non lu' }}</span>
                </li>
            @empty
                <li class="py-2 text-slate-500">Aucun message.</li>
            @endforelse
        </ul>
    </section>

    <section class="rounded-lg bg-white p-5 shadow-sm">
        <h2 class="font-semibold">Dernières demandes de devis</h2>
        <ul class="mt-3 divide-y text-sm">
            @forelse ($latestQuotes as $q)
                <li class="py-2">
                    <span class="font-medium">{{ $q->name }}</span> : {{ $q->service ?? 'Non précisé' }}
                    <span class="block text-xs text-slate-400">{{ $q->created_at->format('d/m/Y H:i') }} • {{ $q->status }}</span>
                </li>
            @empty
                <li class="py-2 text-slate-500">Aucune demande.</li>
            @endforelse
        </ul>
    </section>
</div>
@endsection