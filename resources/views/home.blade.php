<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyEvents - Gestion d'événements simplifiée</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-50">

    <!-- Header -->
    <header class="bg-white/90 dark:bg-slate-900/90 border-b border-slate-200 dark:border-slate-800 sticky top-0 z-50">
        <nav class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2 group cursor-pointer">
                <div class="w-8 h-8 bg-slate-900 rounded-lg flex items-center justify-center text-white font-bold">
                    M
                </div>
                <span class="text-xl font-bold text-slate-900 dark:text-slate-50">MyEvents</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('events.index') }}"
                    class="text-sm text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-slate-50 transition-colors duration-300">
                    Événements
                </a>
                <a href="/admin"
                    class="inline-block px-5 py-2 bg-slate-900 text-white hover:bg-slate-800 rounded-lg text-sm font-medium transition-colors duration-300">
                    Espace admin
                </a>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="max-w-6xl mx-auto px-6 py-16">
        <div class="text-center mb-12">
            <h1 class="text-5xl lg:text-6xl font-bold mb-4 text-slate-900 dark:text-slate-50">
                Explorez les événements de demain
            </h1>
            <p class="text-lg text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">
                Découvrez et rejoignez les événements qui vous intéressent. Simple, rapide et transparent.
            </p>
        </div>
    </section>

    <!-- Events Section -->
    <section class="max-w-6xl mx-auto px-6 pb-12">
        @php
            $events = \App\Models\Event::where('is_public', true)
                ->orderBy('date_start', 'asc')
                ->limit(6)
                ->get();
        @endphp

        @if($events->count() > 0)
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-slate-50">Événements à venir</h2>
                <a href="{{ route('events.index') }}"
                    class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 font-medium text-sm">
                    Voir tous les événements →
                </a>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($events as $event)
                    <a href="{{ route('events.show', $event->slug) }}"
                        class="group bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden hover:border-indigo-200 dark:hover:border-indigo-600 hover:shadow-lg transition-all duration-300">

                        <!-- Image -->
                        <div class="h-40 bg-slate-200 dark:bg-slate-700 flex items-center justify-center overflow-hidden">
                            @if($event->cover_image)
                                <img src="{{ asset('storage/' . $event->cover_image) }}" alt="{{ $event->title }}"
                                    class="w-full h-full object-cover" onerror="this.style.display='none'">
                            @endif
                            @if(!$event->cover_image || !file_exists(public_path('storage/' . $event->cover_image)))
                                <img src="https://picsum.photos/seed/{{ $event->slug }}/400/300" alt="{{ $event->title }}"
                                    class="w-full h-full object-cover"
                                    onerror="this.onerror=null; this.src='https://placehold.co/400x300/a855f7/white?text={{ urlencode($event->title) }}';">
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <h3
                                class="font-bold text-lg text-slate-900 dark:text-slate-50 mb-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                {{ $event->title }}
                            </h3>

                            <div class="space-y-2 mb-4">
                                <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    {{ \Carbon\Carbon::parse($event->date_start)->format('d M Y') }}
                                </div>
                                @if($event->location)
                                    <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                            </path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        {{ $event->location }}
                                    </div>
                                @endif
                            </div>

                            <!-- Registrations count -->
                            <div class="pt-4 border-t border-slate-200 dark:border-slate-700">
                                @php
                                    $registrationCount = $event->registrations()->count();
                                    $capacity = $event->max_participants ?? 0;
                                @endphp
                                <div class="text-xs text-slate-600 dark:text-slate-400">
                                    @if($capacity > 0)
                                        {{ $registrationCount }} / {{ $capacity }} inscrits
                                    @else
                                        {{ $registrationCount }} inscrits
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-20">
                <p class="text-slate-600 dark:text-slate-400 text-lg mb-6">Aucun événement pour le moment</p>
                <a href="/admin"
                    class="inline-block px-6 py-2 bg-indigo-600 text-white hover:bg-indigo-700 rounded-lg text-sm font-medium transition-colors duration-300">
                    Créer un événement
                </a>
            </div>
        @endif
    </section>


    <!-- Footer -->
    <footer class="border-t border-slate-200 dark:border-slate-800 py-8 bg-slate-50 dark:bg-slate-900">
        <div class="max-w-6xl mx-auto px-6 text-center text-sm text-slate-600 dark:text-slate-400">
            <p class="mb-2">&copy; 2026 MyEvents - EventPro Solutions. Tous droits réservés.</p>
            <p class="text-xs">Une solution simple pour vos événements</p>
        </div>
    </footer>

</body>

</html>