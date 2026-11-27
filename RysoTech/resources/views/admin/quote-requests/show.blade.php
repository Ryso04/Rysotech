@extends('admin.layout')

@section('title', 'Demande de devis')

@section('content')
<a href="{{ route('admin.quote-requests.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Retour aux demandes</a>

<article class="mt-4 max-w-3xl rounded-lg bg-white p-6 shadow-sm">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Demande de {{ $quote->name }}</h1>
        @include('admin.quote-requests._badge', ['quote' => $quote])
    </div>

    <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
        <div><dt class="text-slate-500">Email</dt><dd><a href="mailto:{{ $quote->email }}" class="text-blue-600 hover:underline">{{ $quote->email }}</a></dd></div>
        <div><dt class="text-slate-500">Téléphone</dt><dd><a href="tel:{{ $quote->phone }}" class="text-blue-600 hover:underline">{{ $quote->phone }}</a></dd></div>
        <div><dt class="text-slate-500">Entreprise</dt><dd>{{ $quote->company ?? 'Non renseignée' }}</dd></div>
        <div><dt class="text-slate-500">Type de besoin</dt><dd>{{ $quote->service ?? 'Non précisé' }}</dd></div>
        <div><dt class="text-slate-500">Budget indicatif</dt><dd>{{ $quote->budget ? number_format($quote->budget, 0, ',', ' ') . ' FCFA' : 'Non précisé' }}</dd></div>
        <div><dt class="text-slate-500">Délai souhaité</dt><dd>{{ $quote->deadline ?? 'Non précisé' }}</dd></div>
        <div><dt class="text-slate-500">Reçue le</dt><dd>{{ $quote->created_at->format('d/m/Y à H:i') }}</dd></div>
    </dl>

    <h2 class="mt-6 text-sm font-semibold text-slate-700">Description du projet</h2>
    <div class="mt-2 whitespace-pre-line rounded-md bg-slate-50 p-4 text-slate-700">{{ $quote->description }}</div>

    <form method="POST" action="{{ route('admin.quote-requests.status', $quote) }}" class="mt-6 flex flex-wrap items-end gap-3">
        @csrf
        @method('PATCH')
        <div>
            <label for="status" class="block text-sm font-medium">Changer le statut</label>
            <select id="status" name="status" class="mt-1 rounded-md border border-slate-300 px-3 py-2">
                @foreach (\App\Models\QuoteRequest::STATUS_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected($quote->status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="rounded-md bg-blue-600 px-5 py-2 font-medium text-white hover:bg-blue-700">Mettre à jour</button>
    </form>

    <p class="mt-6 text-xs text-slate-500">Le prospect est recontacté par email ou téléphone ; il n'existe pas de suivi de projet côté client dans cette version.</p>
</article>
@endsection