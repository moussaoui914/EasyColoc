<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ColoSpace – Mes Colocations</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { display: ['Syne', 'sans-serif'], body: ['Inter', 'sans-serif'] },
          colors: { primary: '#E8622A', 'primary-dark': '#D14F18', 'primary-light': '#FFF0EB' },
          keyframes: {
            'fade-up': { '0%': { opacity: '0', transform: 'translateY(12px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
          },
          animation: {
            'fade-up':    'fade-up 0.4s ease forwards',
            'fade-up-d1': 'fade-up 0.4s 0.08s ease forwards',
            'fade-up-d2': 'fade-up 0.4s 0.16s ease forwards',
            'fade-up-d3': 'fade-up 0.4s 0.24s ease forwards',
          }
        }
      }
    }
  </script>
</head>
<body class="min-h-screen font-body bg-gray-50 antialiased">

  <!-- Navbar -->
  <nav class="bg-white border-b border-gray-100 sticky top-0 z-40">
    <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
      <a href="index.html" class="flex items-center gap-2.5">
        <div class="w-8 h-8 bg-primary rounded-xl flex items-center justify-center shadow-sm">
          <span class="text-white text-sm">🏠</span>
        </div>
        <span class="font-display font-bold text-lg tracking-tight text-gray-900">ColoSpace</span>
      </a>
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-full bg-primary-light border border-primary/20 flex items-center justify-center text-sm font-semibold text-primary">J</div>
        <span class="hidden sm:block text-sm font-medium text-gray-700">Jean Dupont</span>
      </div>
    </div>
  </nav>

  <main class="max-w-6xl mx-auto px-6 py-10">

    <!-- Page header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 opacity-0 animate-fade-up">
      <div>
        <h1 class="font-display font-bold text-3xl text-gray-900 tracking-tight">Mes colocations</h1>
        <p class="text-sm text-gray-400 mt-1">Gérez vos espaces de vie partagés</p>
      </div>
      <a href="create-colocation.html"
        class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold font-display rounded-xl transition-all shadow-sm hover:shadow-md active:scale-[0.98]">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Créer une colocation
      </a>
    </div>

    <!-- Info banner: one active colocation restriction -->
    <div class="opacity-0 animate-fade-up-d1 mb-6 flex items-start gap-3 bg-amber-50 border border-amber-200 rounded-xl px-4 py-3">
      <svg class="w-4 h-4 text-amber-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
      </svg>
      <p class="text-xs text-amber-700">Vous ne pouvez avoir qu'<strong>une seule colocation active</strong> à la fois. Pour en rejoindre ou créer une nouvelle, quittez d'abord votre colocation actuelle.</p>
    </div>

    <!-- ACTIVE COLOCATION -->
    <div class="opacity-0 animate-fade-up-d1 mb-8">
      <div class="flex items-center gap-2 mb-4">
        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
        <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Colocation active</h2>
      </div>

      <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <!-- Colored top bar -->
        <div class="h-1.5 bg-gradient-to-r from-primary to-primary-dark"></div>

        <div class="p-6">
          <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div class="flex items-start gap-4">
              <!-- Avatar -->
              <div class="w-14 h-14 bg-primary-light border-2 border-primary/20 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0">🏠</div>
              <div>
                <div class="flex items-center gap-2 mb-1">
                  <h3 class="font-display font-bold text-xl text-gray-900">Appart Montmartre</h3>
                  <span class="text-xs font-semibold text-green-700 bg-green-50 border border-green-200 px-2 py-0.5 rounded-full">Active</span>
                  <span class="text-xs font-semibold text-primary bg-primary-light px-2 py-0.5 rounded-full">Owner</span>
                </div>
                <p class="text-sm text-gray-500 leading-relaxed max-w-md">Colocation 3 chambres au cœur de Montmartre. Ambiance conviviale, espaces communs propres, charges comprises dans le loyer.</p>

                <!-- Meta -->
                <div class="flex flex-wrap items-center gap-4 mt-3">
                  <div class="flex items-center gap-1.5 text-xs text-gray-400">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    4 membres
                  </div>
                  <div class="flex items-center gap-1.5 text-xs text-gray-400">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Créée le 12 jan. 2025
                  </div>
                  <div class="flex items-center gap-1.5 text-xs text-gray-400">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    12 dépenses ce mois
                  </div>
                </div>
              </div>
            </div>

            <!-- Members avatars -->
            <div class="flex flex-col items-end gap-3">
              <div class="flex -space-x-2">
                <div class="w-8 h-8 rounded-full bg-blue-100 border-2 border-white flex items-center justify-center text-xs font-semibold text-blue-600">J</div>
                <div class="w-8 h-8 rounded-full bg-green-100 border-2 border-white flex items-center justify-center text-xs font-semibold text-green-600">M</div>
                <div class="w-8 h-8 rounded-full bg-purple-100 border-2 border-white flex items-center justify-center text-xs font-semibold text-purple-600">L</div>
                <div class="w-8 h-8 rounded-full bg-pink-100 border-2 border-white flex items-center justify-center text-xs font-semibold text-pink-600">S</div>
              </div>
            </div>
          </div>

          <!-- Solde rapide -->
          <div class="mt-5 grid grid-cols-3 gap-3 p-4 bg-gray-50 rounded-xl border border-gray-100">
            <div class="text-center">
              <p class="text-xs text-gray-400 mb-1">Votre solde</p>
              <p class="font-display font-bold text-lg text-green-600">+48,50 €</p>
            </div>
            <div class="text-center border-x border-gray-200">
              <p class="text-xs text-gray-400 mb-1">Total dépensé</p>
              <p class="font-display font-bold text-lg text-gray-900">1 240 €</p>
            </div>
            <div class="text-center">
              <p class="text-xs text-gray-400 mb-1">Réputation</p>
              <p class="font-display font-bold text-lg text-primary">⭐ 4.8</p>
            </div>
          </div>

          <!-- Actions -->
          <div class="mt-4 flex flex-wrap gap-3">
            <a href="membres.html"
              class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold font-display rounded-xl transition-all shadow-sm hover:shadow-md">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
              Voir les membres
            </a>
            <button class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-200 hover:border-gray-300 text-gray-600 hover:text-gray-900 text-sm font-medium rounded-xl transition-all hover:bg-gray-50">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              Dépenses
            </button>
            <button class="inline-flex items-center gap-2 px-4 py-2.5 border border-red-100 hover:border-red-200 text-red-400 hover:text-red-600 text-sm font-medium rounded-xl transition-all hover:bg-red-50 ml-auto">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
              </svg>
              Quitter
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- PAST COLOCATIONS -->
    <div class="opacity-0 animate-fade-up-d2">
      <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-4">Anciennes colocations</h2>

      <div class="grid sm:grid-cols-2 gap-4">

        <!-- Past colo 1 -->
        <div class="bg-white rounded-2xl border border-gray-100 p-5 opacity-70">
          <div class="flex items-start gap-3 mb-3">
            <div class="w-11 h-11 bg-gray-100 rounded-xl flex items-center justify-center text-xl flex-shrink-0">🏢</div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2 mb-0.5">
                <h3 class="font-display font-bold text-base text-gray-700 truncate">Studio République</h3>
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full flex-shrink-0">Terminée</span>
              </div>
              <p class="text-xs text-gray-400 line-clamp-2">Petit studio partagé à 2 proche métro République, loyer modéré.</p>
            </div>
          </div>
          <div class="flex items-center justify-between text-xs text-gray-400 border-t border-gray-100 pt-3">
            <span>3 membres · Jan – Juin 2024</span>
            <span class="text-green-600 font-medium">⭐ +1 rép.</span>
          </div>
        </div>

        <!-- Past colo 2 -->
        <div class="bg-white rounded-2xl border border-gray-100 p-5 opacity-70">
          <div class="flex items-start gap-3 mb-3">
            <div class="w-11 h-11 bg-gray-100 rounded-xl flex items-center justify-center text-xl flex-shrink-0">🏘️</div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2 mb-0.5">
                <h3 class="font-display font-bold text-base text-gray-700 truncate">Maison Belleville</h3>
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full flex-shrink-0">Annulée</span>
              </div>
              <p class="text-xs text-gray-400 line-clamp-2">Grande maison avec jardin, 5 colocataires, ambiance étudiante.</p>
            </div>
          </div>
          <div class="flex items-center justify-between text-xs text-gray-400 border-t border-gray-100 pt-3">
            <span>5 membres · Août – Déc 2023</span>
            <span class="text-red-500 font-medium">⭐ -1 rép.</span>
          </div>
        </div>

      </div>
    </div>

  </main>
</body>
</html>