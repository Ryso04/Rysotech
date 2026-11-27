@extends('admin.layout')

@section('title', 'Projets')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">Projets</h1>
    <a href="{{ route('admin.projects.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Nouveau projet</a>
</div>

<div class="mt-6 overflow-x-auto rounded-lg bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="border-b bg-slate-50 text-slate-500">
            <tr>
                <th class="px-4 py-3">Titre</th>
                <th class="px-4 py-3">Catégorie</th>
                <th class="px-4 py-3">Statut</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($projects as $project)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $project->title }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $project->category->name ?? 'Sans catégorie' }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2 py-1 text-xs {{ $project->is_published ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ $project->is_published ? 'Publié' : 'Brouillon' }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-3">
                            <form method="POST" action="{{ route('admin.projects.toggle', $project) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-blue-600 hover:underline">{{ $project->is_published ? 'Dépublier' : 'Publier' }}</button>
                            </form>
                            <a href="{{ route('admin.projects.edit', $project) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}"
                                  onsubmit="return confirm('Supprimer définitivement ce projet ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Aucun projet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $projects->links() }}</div>
@endsection