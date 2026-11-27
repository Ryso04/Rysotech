@extends('admin.layout')

@section('title', 'Nouvelle catégorie')

@section('content')
<h1 class="text-2xl font-bold text-slate-900">Nouvelle catégorie</h1>

<form method="POST" action="{{ route('admin.categories.store') }}" class="mt-6 max-w-2xl rounded-lg bg-white p-6 shadow-sm">
    @csrf
    @include('admin.categories._form')
    <div class="mt-6 flex gap-3">
        <button type="submit" class="rounded-md bg-blue-600 px-5 py-2 font-medium text-white hover:bg-blue-700">Enregistrer</button>
        <a href="{{ route('admin.categories.index') }}" class="rounded-md border border-slate-300 px-5 py-2 hover:bg-slate-50">Annuler</a>
    </div>
</form>
@endsection