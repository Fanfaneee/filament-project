   <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Événements - MyEvents</title>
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
                <a href="{{ route('home') }}" class="text-sm text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-slate-50 transition-colors duration-300">
                    Accueil
                </a>
                <a href="/admin" class="inline-block px-5 py-2 bg-slate-900 text-white hover:bg-slate-800 rounded-lg text-sm font-medium transition-colors duration-300">
                    Admin
                </a>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="py-16 px-6">
        <div class="max-w-7xl mx-auto text-center">
            <div class="inline-block mb-4 px-4 py-2 bg-indigo-50 dark:bg-slate-800 rounded-full text-indigo-700 dark:text-indigo-300 text-sm font-medium">
                Événements publics à venir
            </div>
            <h1 class="text-5xl lg:text-6xl font-bold mb-4 text-slate-900 dark:text-slate-50">
                Découvrez nos événements
            </h1>
            <p class="text-xl text-slate-600 dark:text-slate-300 max-w-3xl mx-auto">
                Participez à nos prochains événements et vivez des expériences inoubliables
            </p>
        </div>
    </section>

    <!-- Events Grid -->
    <section class="max-w-7xl mx-auto px-6 pb-20">
        @if($events->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @foreach ($events as $index => $evt)
                    <article class="group relative bg-white dark:bg-slate-800 rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700 transition-shadow duration-300 hover:shadow-lg">
                        <!-- Card Header with image -->
                        <div class="h-48 relative overflow-hidden">
                            <img 
                                src="https://picsum.photos/seed/{{ $evt->slug }}/800/400" 
                                alt="{{ $evt->title }}"
                                class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                                loading="lazy"
                                onerror="this.src='https://placehold.co/800x400/a855f7/white?text={{ urlencode($evt->title) }}'"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            
                            <!-- Event title overlay -->
                            <div class="absolute bottom-4 left-4 right-4">
                                <h2 class="text-2xl font-bold text-white drop-shadow-lg line-clamp-2">
                                    {{ $evt->title }}
                                </h2>
                            </div>
                            
                            <!-- Date badge -->
                            <div class="absolute top-4 right-4 bg-white/95 dark:bg-slate-900/95 px-3 py-2 rounded-lg text-sm font-semibold shadow-md">
                                <div class="text-slate-900 dark:text-slate-50 text-lg">{{ \Carbon\Carbon::parse($evt->date_start)->format('d') }}</div>
                                <div class="text-xs text-slate-600 dark:text-slate-400 uppercase">{{ \Carbon\Carbon::parse($evt->date_start)->format('M') }}</div>
                            </div>
                        </div>

                        <!-- Card Content -->
                        <div class="p-6">
                            <p class="text-slate-600 dark:text-slate-300 mb-4 line-clamp-3">
                                {{ $evt->description }}
                            </p>
                            
                            <!-- Event Info -->
                            <div class="space-y-2 mb-4 text-sm">
                                <div class="text-slate-600 dark:text-slate-400">
                                    {{ \Carbon\Carbon::parse($evt->date_start)->format('d/m/Y à H:i') }}
                                </div>
                                <div class="text-slate-600 dark:text-slate-400">
                                    Capacité: {{ $evt->max_participants ?? 'Illimitée' }} personnes
                                </div>
                            </div>

                            <!-- CTA Button -->
                            <a href="{{ route('events.show', $evt->slug) }}" class="block w-full text-center px-6 py-3 bg-indigo-600 text-white hover:bg-indigo-700 rounded-xl font-medium transition-colors duration-300">
                                Voir les détails
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center">
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-4 shadow-md">
                    {{ $events->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-20">
                <h3 class="text-2xl font-bold mb-2 text-slate-900 dark:text-slate-50">Aucun événement disponible</h3>
                <p class="text-slate-600 dark:text-slate-400 mb-6">Revenez bientôt pour découvrir nos prochains événements !</p>
                <a href="{{ route('home') }}" class="inline-block px-8 py-3 bg-indigo-600 text-white hover:bg-indigo-700 rounded-xl font-medium transition-colors duration-300">
                    Retour à l'accueil
                </a>
            </div>
        @endif
    </section>

    <!-- Footer -->
    <footer class="border-t border-slate-200 dark:border-slate-800 py-8 bg-white dark:bg-slate-900 mt-auto">
        <div class="max-w-7xl mx-auto px-6 text-center text-sm text-slate-600 dark:text-slate-400">
            <p class="mb-2">&copy; 2026 MyEvents - EventPro Solutions. Tous droits réservés.</p>
            <p class="text-xs">Une solution simple pour vos événements</p>
        </div>
    </footer>

    <style>
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

</body>
</html>