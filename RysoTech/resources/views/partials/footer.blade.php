<footer class="relative overflow-hidden bg-royal-950 text-royal-100">
    <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-royal-500/25 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-cyan-400/10 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr]">
        <div>
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-white font-display text-xl font-extrabold text-royal-700">R</span>
                <span class="font-display text-xl font-extrabold text-white">{{ $site['site_name'] ?? 'RysoTech' }}</span>
            </a>
            <p class="mt-4 max-w-sm text-sm leading-6 text-royal-200">{{ $site['site_tagline'] ?? 'Transformons vos idées en solutions digitales.' }}</p>
            <a href="{{ route('quote') }}" class="btn-white mt-6 !px-5 !py-2.5">Démarrer un projet</a>
        </div>
        <nav aria-label="Navigation du pied de page">
            <p class="font-display font-bold text-white">Explorer</p>
            <ul class="mt-4 space-y-2.5 text-sm">
                @foreach ([['about','À propos'],['services','Services'],['portfolio','Portfolio'],['contact','Contact'],['quote','Demander un devis']] as [$r,$l])
                    <li><a href="{{ route($r) }}" class="transition hover:text-white">{{ $l }}</a></li>
                @endforeach
            </ul>
        </nav>
        <div>
            <p class="font-display font-bold text-white">Contact</p>
            <ul class="mt-4 space-y-2.5 text-sm">
                @if (!empty($site['contact_email']))<li><a class="hover:text-white" href="mailto:{{ $site['contact_email'] }}">{{ $site['contact_email'] }}</a></li>@endif
                @if (!empty($site['contact_phone']))<li>{{ $site['contact_phone'] }}</li>@endif
                @if (!empty($site['address']))<li>{{ $site['address'] }}</li>@endif
            </ul>
        </div>
        <div>
            <p class="font-display font-bold text-white">Suivez-nous</p>
            <ul class="mt-4 space-y-2.5 text-sm">
                @if (!empty($site['whatsapp']))<li><a href="https://wa.me/{{ preg_replace('/\D/', '', $site['whatsapp']) }}" target="_blank" rel="noopener" class="hover:text-white">WhatsApp</a></li>@endif
                @if (!empty($site['facebook_url']))<li><a href="{{ $site['facebook_url'] }}" target="_blank" rel="noopener" class="hover:text-white">Facebook</a></li>@endif
                @if (!empty($site['linkedin_url']))<li><a href="{{ $site['linkedin_url'] }}" target="_blank" rel="noopener" class="hover:text-white">LinkedIn</a></li>@endif
                @if (empty($site['whatsapp']) && empty($site['facebook_url']) && empty($site['linkedin_url']))<li class="text-royal-300">Retrouvez-nous bientôt sur les réseaux.</li>@endif
            </ul>
        </div>
    </div>
    <p class="relative border-t border-white/10 py-5 text-center text-xs text-royal-300">&copy; {{ date('Y') }} {{ $site['site_name'] ?? 'RysoTech' }}. Tous droits réservés.</p>
</footer>
