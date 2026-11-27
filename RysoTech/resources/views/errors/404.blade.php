@extends('layouts.app')

@section('title', 'Page introuvable')

@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    @include('errors._message', [
        'code'  => 404,
        'title' => 'Page introuvable',
        'text'  => 'La page que vous cherchez n\'existe pas ou a été déplacée.',
    ])
@endsection