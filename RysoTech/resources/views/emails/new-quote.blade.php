<x-mail::message>
# Nouvelle demande de devis

**Demandeur :** {{ $quote->name }} ({{ $quote->email }})
**Téléphone :** {{ $quote->phone }}
**Entreprise :** {{ $quote->company ?? 'Non renseignée' }}
**Besoin :** {{ $quote->service ?? 'Non précisé' }}
**Budget indicatif :** {{ $quote->budget ? number_format($quote->budget, 0, ',', ' ') . ' FCFA' : 'Non précisé' }}
**Délai souhaité :** {{ $quote->deadline ?? 'Non précisé' }}

<x-mail::panel>
{{ $quote->description }}
</x-mail::panel>

<x-mail::button :url="route('admin.quote-requests.show', $quote)">
Consulter la demande
</x-mail::button>
</x-mail::message>