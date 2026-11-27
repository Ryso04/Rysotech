@extends('admin.layout')

@section('title', 'Messages')

@section('content')
<h1 class="text-2xl font-bold text-slate-900">Messages</h1>

<div class="mt-4 flex gap-2 text-sm">
    <a href="{{ route('admin.messages.index') }}"
       class="rounded-full border px-4 py-1 {{ $filter ? 'border-slate-300 bg-white' : 'border-blue-600 bg-blue-600 text-white' }}">Tous</a>
    <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}"
       class="rounded-full border px-4 py-1 {{ $filter === 'unread' ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-300 bg-white' }}">Non lus</a>
</div>

<div class="mt-6 overflow-x-auto rounded-lg bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="border-b bg-slate-50 text-slate-500">
            <tr>
                <th class="px-4 py-3">Expéditeur</th>
                <th class="px-4 py-3">Sujet</th>
                <th class="px-4 py-3">Reçu le</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($messages as $message)
                <tr class="{{ $message->read_at ? '' : 'bg-blue-50 font-semibold' }}">
                    <td class="px-4 py-3">{{ $message->name }}<span class="block text-xs font-normal text-slate-500">{{ $message->email }}</span></td>
                    <td class="px-4 py-3">{{ \Illuminate\Support\Str::limit($message->subject, 60) }}</td>
                    <td class="px-4 py-3 font-normal text-slate-500">{{ $message->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-3 font-normal">
                            <a href="{{ route('admin.messages.show', $message) }}" class="text-blue-600 hover:underline">Lire</a>
                            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}"
                                  onsubmit="return confirm('Supprimer ce message ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Aucun message.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $messages->links() }}</div>
@endsection