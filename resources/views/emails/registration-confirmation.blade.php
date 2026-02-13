<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation d'inscription</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; line-height: 1.6; color: #0f172a; background: #f8fafc; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08); }
        .header { background: linear-gradient(135deg, #10b981 0%, #14b8a6 100%); color: #fff; padding: 32px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 28px; }
        .event-box { background: #ecfdf5; border-left: 4px solid #10b981; padding: 16px; border-radius: 8px; }
        .button { display: inline-block; margin: 16px 0 8px; padding: 12px 20px; background: #ef4444; color: #fff; text-decoration: none; border-radius: 8px; font-weight: 600; }
        .muted { color: #64748b; font-size: 14px; }
        .footer { background: #f1f5f9; padding: 16px 28px; text-align: center; color: #64748b; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ Inscription confirmée</h1>
            <p>{{ $registration->event->title }}</p>
        </div>
        <div class="content">
            <p>Bonjour {{ $registration->name }},</p>
            <p>Votre inscription à l'événement a bien été enregistrée.</p>
            <div class="event-box">
                <p><strong>📅 Date :</strong> {{ \Carbon\Carbon::parse($registration->event->date_start)->format('d/m/Y à H:i') }}</p>
                <p><strong>📍 Lieu :</strong> {{ $registration->event->location }}</p>
            </div>
            <p class="muted">Vous pouvez annuler votre inscription à tout moment :</p>
            <a class="button" href="{{ route('registrations.cancel', $registration->cancel_token) }}">Annuler mon inscription</a>
            <p class="muted">Si le bouton ne fonctionne pas, copiez ce lien :<br>
                {{ route('registrations.cancel', $registration->cancel_token) }}
            </p>
        </div>
        <div class="footer">
            <p>&copy; 2026 MyEvents - EventPro Solutions</p>
        </div>
    </div>
</body>
</html>
