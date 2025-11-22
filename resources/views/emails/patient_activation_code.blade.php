<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Code d'activation DocteurCardio</title>
</head>
<body>
  <p>Bonjour {{ $name }},</p>
  <p>Votre inscription à DocteurCardio est presque terminée.</p>
  <p>Voici votre code d'activation (canal : {{ $canal }}), valable jusqu'au {{ $expiresAt }} :</p>
  <h2>{{ $code }}</h2>
  <p>Si vous ne reconnaissez pas cette demande, ignorez simplement cet email.</p>
  <p>Cordialement,<br>Équipe DocteurCardio</p>
</body>
</html>
