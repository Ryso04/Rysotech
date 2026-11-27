<!DOCTYPE html>
<html lang="fr">
<head>
   @php($siteName = $site['site_name'] ?? 'RysoTech')
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', $siteName) | {{ $siteName }}</title>
<meta name="description" content="@yield('description', 'RysoTech : développement web professionnel. Transformons vos idées en solutions digitales.')">
<link rel="canonical" href="{{ url()->current() }}">

{{-- Aperçu lors d'un partage (WhatsApp, Facebook, LinkedIn...) --}}
<meta property="og:type" content="website">
<meta property="og:locale" content="fr_FR">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="@yield('title', $siteName)">
<meta property="og:description" content="@yield('description', 'RysoTech : développement web professionnel.')">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="@yield('og_image', asset('images/og-default.png'))">
<meta name="twitter:card" content="summary_large_image">

@stack('head')
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 antialiased">
    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>