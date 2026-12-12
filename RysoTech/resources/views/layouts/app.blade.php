<!DOCTYPE html>
<html lang="fr">
<head>
    @php($siteName = $site['site_name'] ?? 'RysoTech')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $siteName) | {{ $siteName }}</title>
    <meta name="description" content="@yield('description', 'RysoTech : développement web professionnel. Transformons vos idées en solutions digitales.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="theme-color" content="#0b4fe0">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="@yield('title', $siteName)">
    <meta property="og:description" content="@yield('description', 'RysoTech : développement web professionnel.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/web-studio.webp'))">
    <meta name="twitter:card" content="summary_large_image">
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7faff] font-sans text-slate-700 antialiased">
    <a href="#contenu" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-royal-600 focus:px-5 focus:py-2.5 focus:text-white">Aller au contenu</a>
    @include('partials.header')
    <main id="contenu">@yield('content')</main>
    @include('partials.footer')
</body>
</html>
