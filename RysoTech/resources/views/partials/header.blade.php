<header class="border-b border-slate-200 bg-white">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
        <a href="{{ route('home') }}" class="text-xl font-bold text-slate-900">Ryso<span class="text-blue-600">Tech</span></a>

        {{-- Bouton hamburger (mobile uniquement) --}}
        <button id="menu-btn" type="button" class="md:hidden rounded-md border border-slate-300 px-3 py-2 text-sm" aria-label="Ouvrir le menu">Menu</button>

        <ul id="menu" class="hidden w-full flex-col gap-4 pt-4 text-sm font-medium md:flex md:w-auto md:flex-row md:items-center md:gap-6 md:pt-0">
            <li><a href="{{ route('home') }}" class="hover:text-blue-600">Accueil</a></li>
            <li><a href="{{ route('about') }}" class="hover:text-blue-600">À propos</a></li>
            <li><a href="{{ route('services') }}" class="hover:text-blue-600">Services</a></li>
            <li><a href="{{ route('portfolio') }}" class="hover:text-blue-600">Portfolio</a></li>
            <li><a href="{{ route('contact') }}" class="hover:text-blue-600">Contact</a></li>
            <li><a href="{{ route('quote') }}" class="inline-block rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Demander un devis</a></li>
        </ul>
    </nav>
</header>

<script>
    document.getElementById('menu-btn').addEventListener('click', function () {
        document.getElementById('menu').classList.toggle('hidden');
    });
</script>