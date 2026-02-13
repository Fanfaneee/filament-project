<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emails Capturés</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        h1 {
            color: #0f172a;
            margin-bottom: 40px;
            text-align: center;
            font-size: 2.5em;
        }
        .email-grid {
            display: grid;
            gap: 20px;
        }
        .email-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 6px 18px rgba(15,23,42,0.08);
            border: 1px solid #e2e8f0;
            transition: box-shadow 0.3s;
            cursor: pointer;
        }
        .email-card:hover {
            box-shadow: 0 10px 24px rgba(15,23,42,0.12);
        }
        .email-card h3 {
            color: #0f172a;
            margin-bottom: 10px;
        }
        .email-card p {
            color: #666;
            margin-bottom: 10px;
            font-size: 0.95em;
        }
        .email-to {
            display: inline-block;
            background: #f0f0f0;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85em;
            color: #333;
        }
        .email-link {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: opacity 0.3s;
        }
        .email-link:hover {
            opacity: 0.9;
        }
        .empty {
            text-align: center;
            color: #0f172a;
            padding: 60px 20px;
        }
        .empty h2 {
            font-size: 1.5em;
            margin-bottom: 20px;
        }
        .empty p {
            font-size: 1.1em;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Emails capturés</h1>
        
        @if(count($emails) > 0)
            <div class="email-grid">
                @foreach($emails as $email)
                    <div class="email-card">
                        <h3>{{ $email['title'] }}</h3>
                        <p><span class="email-to">{{ $email['to'] }}</span></p>
                        <a href="{{ route('emails.show', $email['id']) }}" class="email-link">
                            Voir l'email complet →
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty">
                <h2>Aucun email trouvé</h2>
                <p>Crée une invitation dans Filament pour générer un email</p>
            </div>
        @endif
    </div>
</body>
</html>
