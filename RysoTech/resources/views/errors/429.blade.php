@extends('layouts.app')

@section('title', 'Trop de requêtes')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    @include('errors._message', [
        'code'  => 429,
        'title' => 'Trop de tentatives',
        'text'  => 'Vous avez envoyé trop de demandes en peu de temps. Patientez une minute puis réessayez.',
    ])
@endsection