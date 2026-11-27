@extends('layouts.app')

@section('title', 'Session expirée')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    @include('errors._message', [
        'code'  => 419,
        'title' => 'Session expirée',
        'text'  => 'Votre page est restée ouverte trop longtemps. Retournez à la page précédente, rechargez-la et recommencez.',
    ])
@endsection