<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitation - {{ $event->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-50 min-h-screen">
    
    <!-- Header -->
    <header class="bg-white/90 dark:bg-slate-900/90 border-b border-slate-200 dark:border-slate-800 sticky top-0 z-50">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 group cursor-pointer">
                <div class="w-8 h-8 bg-slate-900 rounded-lg flex items-center justify-center text-white font-bold">
                    M
                </div>
                <span class="text-xl font-bold text-slate-900 dark:text-slate-50">MyEvents</span>
            </a>
            <div class="flex items-center gap-4">
                <a href="{{ route('events.index') }}" class="text-sm text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-slate-50 transition-colors duration-300">
                    Événements
                </a>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <section class="max-w-4xl mx-auto px-6 py-20">
        
        @if(session('success'))
            <div class="mb-8 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl p-4">
                <p class="text-slate-800 dark:text-slate-200">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-8 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 rounded-xl p-4">
                <p class="text-red-800 dark:text-red-200">{{ session('error') }}</p>
            </div>
        @endif

        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-lg overflow-hidden">
            
            @if($invitation->isPending())
                <!-- En attente de réponse -->
                <div class="bg-indigo-600 p-8 text-white">
                    <div class="text-center">
                        <h1 class="text-3xl font-bold mb-2">Vous êtes invité !</h1>
                        <p class="text-slate-200">Événement privé</p>
                    </div>
                </div>

                <div class="p-8 space-y-6">
                    <!-- Event Details -->
                    <div class="space-y-4">
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-50">{{ $event->title }}</h2>
                        
                        <div class="prose dark:prose-invert max-w-none">
                            <p class="text-slate-600 dark:text-slate-300">{{ $event->description }}</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4">
                            <div class="flex items-center gap-3 p-4 bg-slate-100 dark:bg-slate-800 rounded-xl">
                                <div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Date de début</p>
                                    <p class="font-semibold text-slate-900 dark:text-slate-50">
                                        {{ \Carbon\Carbon::parse($event->date_start)->format('d/m/Y à H:i') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 p-4 bg-slate-100 dark:bg-slate-800 rounded-xl">
                                <div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Lieu</p>
                                    <p class="font-semibold text-slate-900 dark:text-slate-50">{{ $event->location }}</p>
                                </div>
                            </div>

                            @if($event->date_end)
                            <div class="flex items-center gap-3 p-4 bg-slate-100 dark:bg-slate-800 rounded-xl">
                                <div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Date de fin</p>
                                    <p class="font-semibold text-slate-900 dark:text-slate-50">
                                        {{ \Carbon\Carbon::parse($event->date_end)->format('d/m/Y à H:i') }}
                                    </p>
                                </div>
                            </div>
                            @endif

                            @if($event->max_participants)
                            <div class="flex items-center gap-3 p-4 bg-slate-100 dark:bg-slate-800 rounded-xl">
                                <div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Places disponibles</p>
                                    <p class="font-semibold text-slate-900 dark:text-slate-50">{{ $event->availableSpots() }} / {{ $event->max_participants }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Info Box -->
                    <div class="bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl p-4">
                        <div class="flex gap-3">
                            <div class="flex-1">
                                <h4 class="font-semibold text-slate-900 dark:text-slate-50 mb-1">Événement privé</h4>
                                <p class="text-sm text-slate-600 dark:text-slate-300">
                                    Cet événement est privé et nécessite une invitation. Vous avez reçu cette invitation à l'adresse <strong>{{ $invitation->email }}</strong>.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-6">
                        <form action="{{ route('invitations.accept', $invitation->token) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full px-8 py-4 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition-colors duration-300">
                                Accepter l'invitation
                            </button>
                        </form>

                        <form action="{{ route('invitations.refuse', $invitation->token) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full px-8 py-4 bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-50 font-semibold rounded-xl border border-slate-300 dark:border-slate-600 hover:bg-slate-100 dark:hover:bg-slate-600 transition-colors duration-300">
                                Refuser l'invitation
                            </button>
                        </form>
                    </div>
                </div>

            @elseif($invitation->isAccepted())
                <!-- Invitation acceptée -->
                <div class="bg-emerald-600 p-8 text-white">
                    <div class="text-center">
                        <h1 class="text-3xl font-bold mb-2">Invitation acceptée</h1>
                        <p class="text-slate-200">{{ \Carbon\Carbon::parse($invitation->responded_at)->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>

                <div class="p-8 text-center space-y-6">
                    <p class="text-lg text-slate-600 dark:text-slate-300">
                        Vous avez accepté l'invitation à l'événement <strong>{{ $event->title }}</strong>.
                    </p>
                    
                    <a href="{{ route('events.register', $event->slug) }}?token={{ $invitation->token }}" class="inline-block px-8 py-4 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition-colors duration-300">
                        Continuer vers le formulaire d'inscription
                    </a>
                </div>

            @elseif($invitation->isRefused())
                <!-- Invitation refusée -->
                <div class="bg-slate-900 p-8 text-white">
                    <div class="text-center">
                        <h1 class="text-3xl font-bold mb-2">Invitation refusée</h1>
                        <p class="text-slate-300">{{ \Carbon\Carbon::parse($invitation->responded_at)->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>

                <div class="p-8 text-center space-y-6">
                    <p class="text-lg text-slate-600 dark:text-slate-300">
                        Vous avez refusé l'invitation à l'événement <strong>{{ $event->title }}</strong>.
                    </p>
                    
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Le formulaire d'inscription n'est plus accessible.
                    </p>

                    <a href="{{ route('home') }}" class="inline-block px-8 py-4 bg-slate-900 text-white font-semibold rounded-xl hover:bg-slate-800 transition-colors duration-300">
                        Retour à l'accueil
                    </a>
                </div>
            @endif

        </div>
    </section>

</body>
</html>
