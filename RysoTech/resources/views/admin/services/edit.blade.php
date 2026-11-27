@extends('admin.layout')

@section('title', 'Modifier le service')

@section('content')
<h1 class="text-2xl font-bold text-slate-900">Modifier : {{ $service->title }}</h1>

<form method="POST" action="{{ route('admin.services.update', $service) }}" class="mt-6 max-w-2xl rounded-lg bg-white p-6 shadow-sm">
    @csrf
    @method('PUT')
    @include('admin.services._form')
    <div class="mt-6 flex gap-3">
        <button type="submit" class="rounded-md bg-blue-600 px-5 py-2 font-medium text-white hover:bg-blue-700">Mettre à jour</button>
        <a href="{{ route('admin.services.index') }}" class="rounded-md border border-slate-300 px-5 py-2 hover:bg-slate-50">Annuler</a>
    </div>
</form>
@endsection