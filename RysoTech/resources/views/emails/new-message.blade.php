<x-mail::message>
# Nouveau message reçu

**De :** {{ $contactMessage->name }} ({{ $contactMessage->email }})
**Téléphone :** {{ $contactMessage->phone ?? 'Non renseigné' }}
**Sujet :** {{ $contactMessage->subject }}

<x-mail::panel>
{{ $contactMessage->message }}
</x-mail::panel>

<x-mail::button :url="route('admin.messages.show', $contactMessage)">
Ouvrir dans l'administration
</x-mail::button>
</x-mail::message>