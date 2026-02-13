<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription confirmée - {{ $event->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta http-equiv="refresh" content="5;url={{ route('home') }}">
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-50 min-h-screen">
    
    <section class="min-h-screen flex items-center justify-center px-6">
        <div class="max-w-2xl w-full bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-lg overflow-hidden">
            
            <div class="bg-indigo-600 p-8 text-white text-center">
                <h1 class="text-3xl font-bold mb-2">Inscription confirmée !</h1>
                <p class="text-slate-200">{{ $event->title }}</p>
            </div>

            <div class="p-8 text-center space-y-6">
                <p class="text-lg text-slate-600 dark:text-slate-300">
                    Merci pour votre inscription. Vous recevrez un email de confirmation.
                </p>

                <div class="bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl p-4">
                    <p class="text-sm text-slate-600 dark:text-slate-300">
                        ⏳ Vous serez redirigé vers l'accueil dans <strong>5 secondes</strong>.
                    </p>
                </div>

                <a href="{{ route('home') }}" class="inline-block px-8 py-4 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition-colors duration-300">
                    Retour à l'accueil maintenant
                </a>
            </div>
        </div>
    </section>

</body>
</html>
