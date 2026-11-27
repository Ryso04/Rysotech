<footer class="mt-16 border-t border-slate-200 bg-slate-50">
    <div class="mx-auto grid max-w-6xl gap-6 px-4 py-8 text-sm text-slate-600 md:grid-cols-3">
        <div>
            <p class="font-semibold text-slate-900">{{ $site['site_name'] ?? 'RysoTech' }}</p>
            <p class="mt-1">{{ $site['site_tagline'] ?? '' }}</p>
        </div>

        <div>
            <p class="font-semibold text-slate-900">Contact</p>
            <ul class="mt-1 space-y-1">
                @if (!empty($site['contact_email']))<li>{{ $site['contact_email'] }}</li>@endif
                @if (!empty($site['contact_phone']))<li>{{ $site['contact_phone'] }}</li>@endif
                @if (!empty($site['address']))<li>{{ $site['address'] }}</li>@endif
            </ul>
        </div>

        <div>
            <p class="font-semibold text-slate-900">Suivez-nous</p>
            <ul class="mt-1 space-y-1">
                @if (!empty($site['whatsapp']))
                    <li><a href="https://wa.me/{{ preg_replace('/\D/', '', $site['whatsapp']) }}" target="_blank" rel="noopener" class="hover:text-blue-600">WhatsApp</a></li>
                @endif
                @if (!empty($site['facebook_url']))
                    <li><a href="{{ $site['facebook_url'] }}" target="_blank" rel="noopener" class="hover:text-blue-600">Facebook</a></li>
                @endif
                @if (!empty($site['linkedin_url']))
                    <li><a href="{{ $site['linkedin_url'] }}" target="_blank" rel="noopener" class="hover:text-blue-600">LinkedIn</a></li>
                @endif
            </ul>
        </div>
    </div>
    <p class="border-t border-slate-200 py-4 text-center text-xs text-slate-500">&copy; {{ date('Y') }} {{ $site['site_name'] ?? 'RysoTech' }}. Tous droits réservés.</p>
</footer>