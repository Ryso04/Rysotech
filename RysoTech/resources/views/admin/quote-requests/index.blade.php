@extends('admin.layout')

@section('title', 'Demandes de devis')

@section('content')
<h1 class="text-2xl font-bold text-slate-900">Demandes de devis</h1>

<div class="mt-4 flex flex-wrap gap-2 text-sm">
    <a href="{{ route('admin.quote-requests.index') }}"
       class="rounded-full border px-4 py-1 {{ $status ? 'border-slate-300 bg-white' : 'border-blue-600 bg-blue-600 text-white' }}">Toutes</a>
    @foreach (\App\Models\QuoteRequest::STATUS_LABELS as $value => $label)
        <a href="{{ route('admin.quote-requests.index', ['status' => $value]) }}"
           class="rounded-full border px-4 py-1 {{ $status === $value ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-300 bg-white' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="mt-6 overflow-x-auto rounded-lg bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="border-b bg-slate-50 text-slate-500">
            <tr>
                <th class="px-4 py-3">Demandeur</th>
                <th class="px-4 py-3">Besoin</th>
                <th class="px-4 py-3">Statut</th>
                <th class="px-4 py-3">Reçue le</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($quotes as $quote)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $quote->name }}<span class="block text-xs font-normal text-slate-500">{{ $quote->company }}</span></td>
                    <td class="px-4 py-3">{{ $quote->service ?? 'Non précisé' }}</td>
                    <td class="px-4 py-3">@include('admin.quote-requests._badge', ['quote' => $quote])</td>
                    <td class="px-4 py-3 text-slate-500">{{ $quote->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.quote-requests.show', $quote) }}" class="text-blue-600 hover:underline">Consulter</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Aucune demande.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $quotes->links() }}</div>
@endsection