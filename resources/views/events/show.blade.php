<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->title }} - MyEvents</title>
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
                <a href="/admin" class="inline-block px-5 py-2 bg-slate-900 text-white hover:bg-slate-800 rounded-lg text-sm font-medium transition-colors duration-300">
                    Admin
                </a>
            </div>
        </nav>
    </header>

    <!-- Back Button -->
    <div class="max-w-5xl mx-auto px-6 py-6">
        <a href="{{ route('events.index') }}" class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-slate-50 transition-colors duration-300">
            Retour aux événements
        </a>
    </div>

    <!-- Event Hero Image -->
    <section class="max-w-5xl mx-auto px-6 pb-8">
        <div class="relative h-96 rounded-3xl overflow-hidden shadow-2xl">
            <img 
                src="https://picsum.photos/seed/{{ $event->slug }}/1200/600" 
                alt="{{ $event->title }}"
                class="w-full h-full object-cover"
                onerror="this.src='https://placehold.co/1200x600/a855f7/white?text={{ urlencode($event->title) }}'"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
            
            <!-- Event Title Overlay -->
            <div class="absolute bottom-0 left-0 right-0 p-8">
                <div class="inline-block mb-3 px-4 py-2 bg-indigo-600 text-white rounded-full text-sm font-medium">
                    {{ $event->is_public ? 'Événement public' : 'Événement privé' }}
                </div>
                <h1 class="text-5xl font-bold text-white drop-shadow-lg mb-4">{{ $event->title }}</h1>
            </div>
        </div>
    </section>

    <!-- Event Details -->
    <section class="max-w-5xl mx-auto px-6 pb-20">
        
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-slate-800 dark:text-slate-200">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-100 dark:bg-red-900/50 border border-red-200 dark:border-red-700 rounded-xl text-red-800 dark:text-red-200">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid lg:grid-cols-3 gap-8">
            
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <article class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-lg p-8">
                    <h2 class="text-2xl font-bold mb-4 text-slate-900 dark:text-slate-50">
                        À propos de cet événement
                    </h2>
                    <div class="prose dark:prose-invert max-w-none">
                        <p class="text-lg text-slate-700 dark:text-slate-300 leading-relaxed">
                            {{ $event->description }}
                        </p>
                    </div>
                </article>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                
                <!-- Event Info Card -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-4 text-slate-900 dark:text-slate-50">Informations</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-slate-900 rounded-lg flex items-center justify-center flex-shrink-0 text-white">📅</div>
                            <div>
                                <div class="text-sm text-slate-600 dark:text-slate-400">Date de début</div>
                                <div class="font-semibold text-slate-900 dark:text-slate-50">
                                    {{ \Carbon\Carbon::parse($event->date_start)->format('d/m/Y à H:i') }}
                                </div>
                            </div>
                        </div>

                        @if($event->date_end)
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-slate-900 rounded-lg flex items-center justify-center flex-shrink-0 text-white">📅</div>
                            <div>
                                <div class="text-sm text-slate-600 dark:text-slate-400">Date de fin</div>
                                <div class="font-semibold text-slate-900 dark:text-slate-50">
                                    {{ \Carbon\Carbon::parse($event->date_end)->format('d/m/Y à H:i') }}
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-slate-900 rounded-lg flex items-center justify-center flex-shrink-0 text-white">👥</div>
                            <div>
                                <div class="text-sm text-slate-600 dark:text-slate-400">Capacité</div>
                                <div class="font-semibold text-slate-900 dark:text-slate-50">
                                    {{ $event->max_participants ?? 'Illimitée' }} personnes
                                </div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-slate-900 rounded-lg flex items-center justify-center flex-shrink-0 text-white">
                                {{ $event->is_public ? 'Public' : 'Privé' }}
                            </div>
                            <div>
                                <div class="text-sm text-slate-600 dark:text-slate-400">Visibilité</div>
                                <div class="font-semibold text-slate-900 dark:text-slate-50">
                                    {{ $event->is_public ? 'Public' : 'Privé' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CTA Card -->
                <div class="bg-slate-900 rounded-2xl shadow-lg p-6 text-white">
                    <h3 class="text-xl font-bold mb-3">Intéressé ?</h3>
                    <p class="mb-4 text-slate-200">Inscrivez-vous dès maintenant pour ne pas manquer cet événement.</p>
                    
                    @if($event->isFull())
                        <div class="w-full px-6 py-3 bg-red-500 text-white rounded-xl font-medium text-center">
                            Complet
                        </div>
                    @else
                        <div class="mb-4 text-slate-200 text-sm">
                            {{ $event->availableSpots() }} place(s) restante(s)
                        </div>
                        
                        @if(!$event->is_public)
                            @if(isset($invitation))
                                <a href="{{ route('events.register', $event->slug) }}?token={{ $invitation->token }}" class="block w-full px-6 py-3 bg-white text-indigo-700 hover:bg-indigo-50 rounded-xl font-medium transition-colors duration-300 text-center">
                                    S'inscrire maintenant
                                </a>
                            @else
                                <div class="w-full px-6 py-3 bg-slate-700 text-white rounded-xl font-medium text-center">
                                    Événement sur invitation uniquement
                                </div>
                            @endif
                        @else
                            <a href="{{ route('events.register', $event->slug) }}" class="block w-full px-6 py-3 bg-white text-indigo-700 hover:bg-indigo-50 rounded-xl font-medium transition-colors duration-300 text-center">
                                S'inscrire maintenant
                            </a>
                        @endif
                    @endif
                </div>

            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-slate-200 dark:border-slate-800 py-8 bg-white dark:bg-slate-900 mt-auto">
        <div class="max-w-7xl mx-auto px-6 text-center text-sm text-slate-600 dark:text-slate-400">
            <p class="mb-2">&copy; 2026 MyEvents - EventPro Solutions. Tous droits réservés.</p>
            <p class="text-xs">Une solution simple pour vos événements</p>
        </div>
    </footer>

</body>
</html>
