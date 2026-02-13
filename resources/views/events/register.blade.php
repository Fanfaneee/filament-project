<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S'inscrire - {{ $event->title }}</title>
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

    <!-- Back Button -->
    <div class="max-w-3xl mx-auto px-6 py-6">
        <a href="{{ route('events.show', $event->slug) }}" class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-slate-50 transition-colors duration-300">
            Retour à l'événement
        </a>
    </div>

    <!-- Registration Form -->
    <section class="max-w-3xl mx-auto px-6 pb-20">
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-lg overflow-hidden">
            
            <!-- Header -->
            <div class="bg-slate-900 p-8 text-white">
                <h1 class="text-3xl font-bold mb-2">Inscription à l'événement</h1>
                <p class="text-slate-200">{{ $event->title }}</p>
                <div class="mt-4 flex items-center gap-4 text-sm">
                    <span>{{ \Carbon\Carbon::parse($event->date_start)->format('d/m/Y à H:i') }}</span>
                    <span>{{ $event->availableSpots() }} place(s) restante(s)</span>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('events.storeRegistration', $event->slug) }}" method="POST" class="p-8 space-y-6">
                @csrf

                <!-- Hidden invitation token if exists -->
                @if(isset($token) && $token)
                    <input type="hidden" name="token" value="{{ $token }}">
                    
                    <!-- Invitation notice -->
                    <div class="bg-indigo-50 dark:bg-slate-800 border border-indigo-200 dark:border-indigo-600 rounded-xl p-4">
                        <div class="flex gap-3">
                            <div class="flex-1">
                                <h4 class="font-semibold text-slate-900 dark:text-slate-50 mb-1">Événement privé - Invitation acceptée</h4>
                                <p class="text-sm text-slate-600 dark:text-slate-300">
                                    Vous êtes invité à cet événement avec l'adresse <strong>{{ $invitation->email ?? 'N/A' }}</strong>.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-900 dark:text-slate-50 mb-2">
                        Nom complet <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name') }}"
                        required
                        class="w-full px-4 py-3 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-xl text-slate-900 dark:text-slate-50 focus:ring-2 focus:ring-slate-900 dark:focus:ring-slate-200 focus:border-transparent transition-all"
                        placeholder="Jean Dupont"
                    >
                    @error('name')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-900 dark:text-slate-50 mb-2">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        required
                        class="w-full px-4 py-3 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-xl text-slate-900 dark:text-slate-50 focus:ring-2 focus:ring-slate-900 dark:focus:ring-slate-200 focus:border-transparent transition-all"
                        placeholder="jean.dupont@example.com"
                    >
                    @error('email')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Guests Count -->
                <div>
                    <label for="guests_count" class="block text-sm font-semibold text-slate-900 dark:text-slate-50 mb-2">
                        Nombre d'accompagnants (+1, +2...)
                    </label>
                    <select 
                        id="guests_count" 
                        name="guests_count"
                        onchange="updateGuestsFields(this.value)"
                        class="w-full px-4 py-3 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-xl text-slate-900 dark:text-slate-50 focus:ring-2 focus:ring-slate-900 dark:focus:ring-slate-200 focus:border-transparent transition-all"
                    >
                        <option value="0" {{ old('guests_count') == 0 ? 'selected' : '' }}>Juste moi</option>
                        <option value="1" {{ old('guests_count') == 1 ? 'selected' : '' }}>+1 accompagnant</option>
                        <option value="2" {{ old('guests_count') == 2 ? 'selected' : '' }}>+2 accompagnants</option>
                    </select>
                    @error('guests_count')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                        Maximum 2 accompagnants par inscription
                    </p>
                </div>

                <!-- Guests Details (Dynamic) -->
                <div id="guests_details_container"></div>

                <script>
                    function updateGuestsFields(count) {
                        const container = document.getElementById('guests_details_container');
                        container.innerHTML = '';
                        
                        if (count > 0) {
                            const title = document.createElement('div');
                            title.className = 'col-span-full';
                            title.innerHTML = '<h3 class="text-lg font-semibold text-slate-900 dark:text-slate-50 mb-4">Informations des accompagnants</h3>';
                            container.appendChild(title);
                            
                            for (let i = 0; i < count; i++) {
                                const guestDiv = document.createElement('div');
                                guestDiv.className = 'p-4 bg-slate-100 dark:bg-slate-800 rounded-xl space-y-4 border border-slate-200 dark:border-slate-700';
                                guestDiv.innerHTML = `
                                    <h4 class="font-semibold text-slate-900 dark:text-slate-50">Accompagnant ${i + 1}</h4>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-900 dark:text-slate-50 mb-2">
                                            Nom complet <span class="text-red-500">*</span>
                                        </label>
                                        <input 
                                            type="text" 
                                            name="guests[${i}][name]" 
                                            required
                                            class="w-full px-4 py-2 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg text-slate-900 dark:text-slate-50 focus:ring-2 focus:ring-slate-900 dark:focus:ring-slate-200 focus:border-transparent"
                                            placeholder="Nom de l'accompagnant"
                                        >
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-900 dark:text-slate-50 mb-2">
                                            Contraintes alimentaires
                                        </label>
                                        <input 
                                            type="text" 
                                            name="guests[${i}][dietary_restrictions]" 
                                            class="w-full px-4 py-2 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg text-slate-900 dark:text-slate-50 focus:ring-2 focus:ring-slate-900 dark:focus:ring-slate-200 focus:border-transparent"
                                            placeholder="Végétarien, allergies..."
                                        >
                                    </div>
                                `;
                                container.appendChild(guestDiv);
                            }
                        }
                    }
                    
                    // Initialize on page load
                    document.addEventListener('DOMContentLoaded', function() {
                        const guestsCount = document.getElementById('guests_count').value;
                        updateGuestsFields(guestsCount);
                    });
                </script>

                <!-- Dietary Restrictions -->
                <div>
                    <label for="dietary_restrictions" class="block text-sm font-semibold text-slate-900 dark:text-slate-50 mb-2">
                        Contraintes alimentaires
                    </label>
                    <textarea 
                        id="dietary_restrictions" 
                        name="dietary_restrictions" 
                        rows="3"
                        class="w-full px-4 py-3 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-xl text-slate-900 dark:text-slate-50 focus:ring-2 focus:ring-slate-900 dark:focus:ring-slate-200 focus:border-transparent transition-all resize-none"
                        placeholder="Végétarien, allergies, intolérances..."
                    >{{ old('dietary_restrictions') }}</textarea>
                    @error('dietary_restrictions')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                        🥗 Indiquez-nous vos préférences alimentaires (végétarien, allergies, etc.)
                    </p>
                </div>

                <!-- Info Box -->
                <div class="bg-emerald-50 dark:bg-slate-800 border border-emerald-200 dark:border-emerald-600 rounded-xl p-4">
                    <div class="flex gap-3">
                        <div class="flex-1">
                            <h4 class="font-semibold text-slate-900 dark:text-slate-50 mb-1">Confirmation par email</h4>
                            <p class="text-sm text-slate-600 dark:text-slate-300">
                                Vous recevrez un email de confirmation après votre inscription. Pensez à vérifier vos spams !
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex gap-4 pt-4">
                    <a 
                        href="{{ route('events.show', $event->slug) }}" 
                        class="flex-1 px-6 py-4 bg-slate-200 dark:bg-slate-700 text-slate-900 dark:text-slate-50 hover:bg-slate-300 dark:hover:bg-slate-600 rounded-xl font-medium transition-all duration-300 text-center"
                    >
                        Annuler
                    </a>
                    <button 
                        type="submit" 
                        class="flex-1 px-6 py-4 bg-gradient-to-r from-emerald-600 to-teal-600 text-white hover:from-emerald-700 hover:to-teal-700 rounded-xl font-medium transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl"
                    >
                        Confirmer mon inscription 🎉
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-emerald-200 dark:border-emerald-800 py-8 bg-white/50 dark:bg-slate-900/50 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-6 text-center text-sm text-slate-600 dark:text-slate-400">
            <p class="mb-2">&copy; 2026 MyEvents - EventPro Solutions. Tous droits réservés.</p>
            <p class="text-xs">Fait avec <span class="text-teal-500 animate-pulse">❤️</span> pour simplifier vos événements</p>
        </div>
    </footer>

</body>
</html>
