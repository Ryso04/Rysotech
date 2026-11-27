<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Administration') | RysoTech Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen md:flex">
        <aside class="bg-slate-900 p-4 text-sm text-slate-200 md:w-60">
            <a href="{{ route('admin.dashboard') }}" class="block text-lg font-bold text-white">Ryso<span class="text-blue-400">Tech</span> Admin</a>
            <nav class="mt-6 flex flex-wrap gap-2 md:flex-col">
                <a href="{{ route('admin.dashboard') }}" class="rounded px-3 py-2 hover:bg-slate-800">Tableau de bord</a>
                <a href="{{ route('admin.services.index') }}" class="rounded px-3 py-2 hover:bg-slate-800">Services</a>
                <a href="{{ route('admin.categories.index') }}" class="rounded px-3 py-2 hover:bg-slate-800">Catégories</a>
                <a href="{{ route('admin.projects.index') }}" class="rounded px-3 py-2 hover:bg-slate-800">Projets</a>
                @php
    $unread = \App\Models\Message::whereNull('read_at')->count();
    $pending = \App\Models\QuoteRequest::where('status', 'pending')->count();
@endphp
<a href="{{ route('admin.messages.index') }}" class="flex items-center justify-between rounded px-3 py-2 hover:bg-slate-800">
    Messages
    @if ($unread > 0)<span class="rounded-full bg-blue-600 px-2 text-xs text-white">{{ $unread }}</span>@endif
</a>
<a href="{{ route('admin.quote-requests.index') }}" class="flex items-center justify-between rounded px-3 py-2 hover:bg-slate-800">
    Devis
    @if ($pending > 0)<span class="rounded-full bg-amber-500 px-2 text-xs text-white">{{ $pending }}</span>@endif
</a>
                <a href="{{ route('admin.settings.edit') }}" class="rounded px-3 py-2 hover:bg-slate-800">Paramètres</a>
                <a href="{{ route('home') }}" target="_blank" class="rounded px-3 py-2 hover:bg-slate-800">Voir le site</a>
            </nav>
            <form method="POST" action="{{ route('admin.logout') }}" class="mt-6">
                @csrf
                <p class="mb-2 text-xs text-slate-400">{{ auth()->user()->email }}</p>
                <button type="submit" class="w-full rounded bg-slate-700 px-3 py-2 hover:bg-slate-600">Se déconnecter</button>
            </form>
        </aside>

        <main class="flex-1 p-6">
            @include('partials.alerts')
            @yield('content')
        </main>
    </div>
</body>
</html>