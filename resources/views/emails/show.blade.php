<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aperçu Email</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f8fafc;
        }
        .toolbar {
            background: white;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .toolbar a {
            display: inline-block;
            padding: 10px 20px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: background 0.3s;
        }
        .toolbar a:hover {
            background: #4338ca;
        }
        .email-frame {
            margin: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        iframe {
            width: 100%;
            border: none;
            display: block;
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('emails.index') }}">← Retour aux emails</a>
    </div>

    <div class="email-frame">
        {!! $html !!}
    </div>
</body>
</html>
