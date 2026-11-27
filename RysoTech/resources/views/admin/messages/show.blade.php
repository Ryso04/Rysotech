@extends('admin.layout')

@section('title', 'Message')

@section('content')
<a href="{{ route('admin.messages.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Retour aux messages</a>

<article class="mt-4 max-w-3xl rounded-lg bg-white p-6 shadow-sm">
    <h1 class="text-xl font-bold text-slate-900">{{ $message->subject }}</h1>
    <dl class="mt-4 grid gap-2 text-sm sm:grid-cols-2">
        <div><dt class="text-slate-500">Nom</dt><dd>{{ $message->name }}</dd></div>
        <div><dt class="text-slate-500">Email</dt><dd><a href="mailto:{{ $message->email }}" class="text-blue-600 hover:underline">{{ $message->email }}</a></dd></div>
        <div><dt class="text-slate-500">Téléphone</dt><dd>{{ $message->phone ?? 'Non renseigné' }}</dd></div>
        <div><dt class="text-slate-500">Reçu le</dt><dd>{{ $message->created_at->format('d/m/Y à H:i') }}</dd></div>
    </dl>

    <div class="mt-6 whitespace-pre-line rounded-md bg-slate-50 p-4 text-slate-700">{{ $message->message }}</div>

    <div class="mt-6 flex flex-wrap gap-3">
        <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Répondre par email</a>
        <form method="POST" action="{{ route('admin.messages.read', $message) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="rounded-md border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50">Marquer comme non lu</button>
        </form>
        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}"
              onsubmit="return confirm('Supprimer ce message ?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-md border border-red-300 px-4 py-2 text-sm text-red-600 hover:bg-red-50">Supprimer</button>
        </form>
    </div>
</article>
@endsection