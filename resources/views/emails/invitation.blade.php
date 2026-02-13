<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header {
            background: linear-gradient(135deg, #10b981 0%, #14b8a6 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .header h1 {
            margin: 0 0 10px 0;
            font-size: 28px;
        }

        .header .emoji {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .content {
            padding: 40px 30px;
        }

        .content h2 {
            color: #10b981;
            margin-top: 0;
        }

        .event-details {
            background: #f0fdf4;
            border-left: 4px solid #10b981;
            padding: 20px;
            margin: 20px 0;
            border-radius: 6px;
        }

        .event-details p {
            margin: 10px 0;
        }

        .event-details strong {
            color: #064e3b;
        }

        .button {
            display: inline-block;
            padding: 15px 30px;
            background: linear-gradient(135deg, #10b981 0%, #14b8a6 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin: 10px 5px;
            text-align: center;
        }

        .button:hover {
            opacity: 0.9;
        }

        .button-container {
            text-align: center;
            margin: 30px 0;
        }

        .footer {
            background: #f9fafb;
            padding: 20px 30px;
            text-align: center;
            font-size: 14px;
            color: #6b7280;
        }

        .link {
            color: #10b981;
            word-break: break-all;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="emoji">✉️</div>
            <h1>Vous êtes invité !</h1>
            <p>Événement privé</p>
        </div>

        <div class="content">
            <h2>Bonjour,</h2>

            <p>Vous avez été invité à participer à l'événement suivant :</p>

            <div class="event-details">
                <h3 style="margin-top: 0; color: #064e3b;">{{ $invitation->event->title }}</h3>
                <p><strong>📅 Date :</strong>
                    {{ \Carbon\Carbon::parse($invitation->event->date_start)->format('d/m/Y à H:i') }}</p>
                <p><strong>📍 Lieu :</strong> {{ $invitation->event->location }}</p>
                @if($invitation->event->max_participants)
                    <p><strong>👥 Places disponibles :</strong> {{ $invitation->event->availableSpots() }} /
                        {{ $invitation->event->max_participants }}</p>
                @endif
            </div>

            <p><strong>Description :</strong></p>
            <p>{{ $invitation->event->description }}</p>

            <div class="button-container">
                <a href="{{ route('invitations.show', $invitation->token) }}" class="button">
                    Voir l'invitation
                </a>
            </div>

            <p
                style="margin-top: 30px; padding: 15px; background: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 6px;">
                <strong>ℹ️ Important :</strong> Cet événement est privé et nécessite une réponse de votre part. Cliquez
                sur le bouton ci-dessus pour accepter ou refuser cette invitation.
            </p>

            <p style="font-size: 14px; color: #6b7280; margin-top: 20px;">
                Si le bouton ne fonctionne pas, copiez et collez ce lien dans votre navigateur :<br>
                <a href="{{ route('invitations.show', $invitation->token) }}"
                    class="link">{{ route('invitations.show', $invitation->token) }}</a>
            </p>
        </div>

        <div class="footer">
            <p>&copy; 2026 MyEvents - EventPro Solutions</p>
            <p style="font-size: 12px;">Cet email a été envoyé à {{ $invitation->email }}</p>
        </div>
    </div>
</body>

</html>