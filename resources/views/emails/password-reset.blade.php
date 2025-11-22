<x-mail::message>
# Réinitialisation de votre mot de passe

Bonjour {{ $name }},

Vous avez demandé la réinitialisation de votre mot de passe.

**Votre code de vérification :** 
<x-mail::panel>
{{ $code }}
</x-mail::panel>

Ce code expirera le : {{ $expiresAt }}

Si vous n'êtes pas à l'origine de cette demande, veuillez ignorer cet email.

Cordialement,<br>
L'équipe Dr Cardio
</x-mail::message>