@extends('admin.layout')

@section('title', 'Services')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Services</h1>
    <a href="{{ route('admin.services.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Nouveau service</a>
</div>

<div class="mt-6 overflow-x-auto rounded-lg bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="border-b bg-slate-50 text-slate-500">
            <tr>
                <th class="px-4 py-3">Titre</th>
                <th class="px-4 py-3">Slug</th>
                <th class="px-4 py-3">Statut</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($services as $service)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $service->title }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $service->slug }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2 py-1 text-xs {{ $service->is_published ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ $service->is_published ? 'Publié' : 'Brouillon' }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-3">
                            <form method="POST" action="{{ route('admin.services.toggle', $service) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-blue-600 hover:underline">{{ $service->is_published ? 'Dépublier' : 'Publier' }}</button>
                            </form>
                            <a href="{{ route('admin.services.edit', $service) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}"
                                  onsubmit="return confirm('Supprimer définitivement ce service ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Aucun service pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $services->links() }}</div>
@endsection