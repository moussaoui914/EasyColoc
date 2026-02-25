<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ColoSpace – Membres</title>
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
            'fade-up-d1': 'fade-up 0.4s 0.06s ease forwards',
            'fade-up-d2': 'fade-up 0.4s 0.12s ease forwards',
            'fade-up-d3': 'fade-up 0.4s 0.18s ease forwards',
            'fade-up-d4': 'fade-up 0.4s 0.24s ease forwards',
            'fade-up-d5': 'fade-up 0.4s 0.30s ease forwards',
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

  <main class="max-w-4xl mx-auto px-6 py-10">

    <!-- Back -->
    <a href="colocations.html" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-700 transition-colors mb-6 opacity-0 animate-fade-up">
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
      </svg>
      Retour aux colocations
    </a>

    <!-- Colocation header -->
    <div class="opacity-0 animate-fade-up-d1 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">
      <div class="h-1.5 bg-gradient-to-r from-primary to-primary-dark"></div>
      <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
          <div class="w-14 h-14 bg-primary-light border-2 border-primary/20 rounded-2xl flex items-center justify-center text-2xl">🏠</div>
          <div>
            <div class="flex items-center gap-2 mb-1">
              <h1 class="font-display font-bold text-2xl text-gray-900 tracking-tight">Appart Montmartre</h1>
              <span class="text-xs font-semibold text-green-700 bg-green-50 border border-green-200 px-2 py-0.5 rounded-full">Active</span>
            </div>
            <p class="text-sm text-gray-400">Colocation 3 chambres au cœur de Montmartre · Créée le 12 jan. 2025</p>
          </div>
        </div>
        <!-- Invite button (owner only) -->
        <button onclick="openInviteModal()"
          class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold font-display rounded-xl transition-all shadow-sm hover:shadow-md flex-shrink-0">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
          </svg>
          Inviter un membre
        </button>
      </div>
    </div>

    <!-- Stats strip -->
    <div class="opacity-0 animate-fade-up-d2 grid grid-cols-3 gap-4 mb-6">
      <div class="bg-white rounded-xl border border-gray-100 p-4 text-center shadow-sm">
        <p class="text-2xl font-display font-bold text-gray-900">4</p>
        <p class="text-xs text-gray-400 mt-0.5">Membres actifs</p>
      </div>
      <div class="bg-white rounded-xl border border-gray-100 p-4 text-center shadow-sm">
        <p class="text-2xl font-display font-bold text-primary">1 240 €</p>
        <p class="text-xs text-gray-400 mt-0.5">Total dépensé</p>
      </div>
      <div class="bg-white rounded-xl border border-gray-100 p-4 text-center shadow-sm">
        <p class="text-2xl font-display font-bold text-gray-900">⭐ 4.6</p>
        <p class="text-xs text-gray-400 mt-0.5">Score moyen</p>
      </div>
    </div>

    <!-- Section title -->
    <div class="opacity-0 animate-fade-up-d2 flex items-center justify-between mb-4">
      <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Membres de la colocation</h2>
      <span class="text-xs text-gray-400 bg-gray-100 px-2.5 py-1 rounded-full">4 membres</span>
    </div>

    <!-- Members list -->
    <div class="space-y-3">

      <!-- Member 1 — YOU (Owner) -->
      <div class="opacity-0 animate-fade-up-d2 bg-white rounded-2xl border-2 border-primary/15 shadow-sm p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
          <!-- Avatar + infos -->
          <div class="flex items-center gap-4 flex-1 min-w-0">
            <div class="relative flex-shrink-0">
              <div class="w-14 h-14 rounded-2xl bg-primary-light border-2 border-primary/20 flex items-center justify-center text-xl font-bold text-primary">J</div>
              <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-500 border-2 border-white rounded-full flex items-center justify-center">
                <div class="w-2 h-2 rounded-full bg-white"></div>
              </div>
            </div>
            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2 mb-1">
                <h3 class="font-display font-bold text-base text-gray-900">Jean Dupont</h3>
                <span class="text-xs font-bold text-primary bg-primary-light px-2 py-0.5 rounded-full border border-primary/15">👑 Owner</span>
                <span class="text-xs text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full border border-blue-100">Vous</span>
              </div>
              <p class="text-xs text-gray-400 mb-2">jean.dupont@gmail.com</p>
              <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-1 text-xs text-gray-500">
                  <svg class="w-3.5 h-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                  Solde : <span class="font-semibold text-green-600">+48,50 €</span>
                </div>
                <div class="flex items-center gap-1 text-xs text-gray-500">
                  <span>⭐</span>
                  <span class="font-semibold text-gray-700">4.8</span>
                  <span class="text-gray-400">réputation</span>
                </div>
                <div class="flex items-center gap-1 text-xs text-gray-400">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                  Depuis le 12 jan. 2025
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Member 2 -->
      <div class="opacity-0 animate-fade-up-d3 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
          <div class="flex items-center gap-4 flex-1 min-w-0">
            <div class="relative flex-shrink-0">
              <div class="w-14 h-14 rounded-2xl bg-green-100 border-2 border-green-200 flex items-center justify-center text-xl font-bold text-green-600">M</div>
              <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-500 border-2 border-white rounded-full flex items-center justify-center">
                <div class="w-2 h-2 rounded-full bg-white"></div>
              </div>
            </div>
            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2 mb-1">
                <h3 class="font-display font-bold text-base text-gray-900">Marie Martin</h3>
                <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">Membre</span>
              </div>
              <p class="text-xs text-gray-400 mb-2">marie.martin@gmail.com</p>
              <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-1 text-xs text-gray-500">
                  <svg class="w-3.5 h-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                  Solde : <span class="font-semibold text-red-500">-22,00 €</span>
                </div>
                <div class="flex items-center gap-1 text-xs text-gray-500">
                  <span>⭐</span>
                  <span class="font-semibold text-gray-700">5.0</span>
                  <span class="text-gray-400">réputation</span>
                </div>
                <div class="flex items-center gap-1 text-xs text-gray-400">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                  Depuis le 12 jan. 2025
                </div>
              </div>
            </div>
          </div>
          <!-- Owner actions -->
          <div class="flex items-center gap-2 flex-shrink-0">
            <button class="text-xs font-medium text-gray-500 hover:text-red-600 border border-gray-200 hover:border-red-200 hover:bg-red-50 px-3 py-1.5 rounded-lg transition-all flex items-center gap-1">
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"/>
              </svg>
              Retirer
            </button>
          </div>
        </div>
      </div>

      <!-- Member 3 -->
      <div class="opacity-0 animate-fade-up-d4 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
          <div class="flex items-center gap-4 flex-1 min-w-0">
            <div class="relative flex-shrink-0">
              <div class="w-14 h-14 rounded-2xl bg-purple-100 border-2 border-purple-200 flex items-center justify-center text-xl font-bold text-purple-600">L</div>
              <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-500 border-2 border-white rounded-full flex items-center justify-center">
                <div class="w-2 h-2 rounded-full bg-white"></div>
              </div>
            </div>
            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2 mb-1">
                <h3 class="font-display font-bold text-base text-gray-900">Lucas Bernard</h3>
                <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">Membre</span>
              </div>
              <p class="text-xs text-gray-400 mb-2">lucas.bernard@outlook.com</p>
              <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-1 text-xs text-gray-500">
                  <svg class="w-3.5 h-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                  Solde : <span class="font-semibold text-gray-900">0,00 €</span>
                </div>
                <div class="flex items-center gap-1 text-xs text-gray-500">
                  <span>⭐</span>
                  <span class="font-semibold text-gray-700">4.5</span>
                  <span class="text-gray-400">réputation</span>
                </div>
                <div class="flex items-center gap-1 text-xs text-gray-400">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                  Depuis le 15 jan. 2025
                </div>
              </div>
            </div>
          </div>
          <div class="flex items-center gap-2 flex-shrink-0">
            <button class="text-xs font-medium text-gray-500 hover:text-red-600 border border-gray-200 hover:border-red-200 hover:bg-red-50 px-3 py-1.5 rounded-lg transition-all flex items-center gap-1">
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"/>
              </svg>
              Retirer
            </button>
          </div>
        </div>
      </div>

      <!-- Member 4 -->
      <div class="opacity-0 animate-fade-up-d5 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
          <div class="flex items-center gap-4 flex-1 min-w-0">
            <div class="relative flex-shrink-0">
              <div class="w-14 h-14 rounded-2xl bg-pink-100 border-2 border-pink-200 flex items-center justify-center text-xl font-bold text-pink-600">S</div>
              <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-gray-300 border-2 border-white rounded-full flex items-center justify-center">
                <div class="w-2 h-2 rounded-full bg-white"></div>
              </div>
            </div>
            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2 mb-1">
                <h3 class="font-display font-bold text-base text-gray-900">Sophie Leroy</h3>
                <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">Membre</span>
              </div>
              <p class="text-xs text-gray-400 mb-2">sophie.leroy@gmail.com</p>
              <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-1 text-xs text-gray-500">
                  <svg class="w-3.5 h-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                  Solde : <span class="font-semibold text-red-500">-26,50 €</span>
                </div>
                <div class="flex items-center gap-1 text-xs text-gray-500">
                  <span>⭐</span>
                  <span class="font-semibold text-gray-700">3.5</span>
                  <span class="text-gray-400">réputation</span>
                </div>
                <div class="flex items-center gap-1 text-xs text-gray-400">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                  Depuis le 20 jan. 2025
                </div>
              </div>
            </div>
          </div>
          <div class="flex items-center gap-2 flex-shrink-0">
            <button class="text-xs font-medium text-gray-500 hover:text-red-600 border border-gray-200 hover:border-red-200 hover:bg-red-50 px-3 py-1.5 rounded-lg transition-all flex items-center gap-1">
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"/>
              </svg>
              Retirer
            </button>
          </div>
        </div>
      </div>

    </div>

    <!-- Pending invitations -->
    <div class="opacity-0 animate-fade-up-d5 mt-8">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Invitations en attente</h2>
        <span class="text-xs text-gray-400 bg-gray-100 px-2.5 py-1 rounded-full">2 en attente</span>
      </div>
      <div class="space-y-2">
        <div class="bg-white rounded-xl border border-dashed border-gray-200 p-4 flex items-center justify-between gap-4">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-gray-100 flex items-center justify-center text-sm font-semibold text-gray-400">A</div>
            <div>
              <p class="text-sm font-medium text-gray-700">alice.duval@gmail.com</p>
              <p class="text-xs text-gray-400">Invitée le 18 fév. 2025 · En attente de réponse</p>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-xs font-medium text-amber-600 bg-amber-50 border border-amber-100 px-2 py-1 rounded-lg">En attente</span>
            <button class="text-xs text-gray-400 hover:text-red-500 transition-colors p-1">
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
        </div>
        <div class="bg-white rounded-xl border border-dashed border-gray-200 p-4 flex items-center justify-between gap-4">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-gray-100 flex items-center justify-center text-sm font-semibold text-gray-400">T</div>
            <div>
              <p class="text-sm font-medium text-gray-700">thomas.klein@outlook.com</p>
              <p class="text-xs text-gray-400">Invité le 20 fév. 2025 · En attente de réponse</p>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-xs font-medium text-amber-600 bg-amber-50 border border-amber-100 px-2 py-1 rounded-lg">En attente</span>
            <button class="text-xs text-gray-400 hover:text-red-500 transition-colors p-1">
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>

  </main>

  <!-- Invite Modal -->
  <div id="invite-modal" class="fixed inset-0 bg-black/30 backdrop-blur-sm z-50 hidden items-center justify-center p-4" onclick="closeModalOutside(event)">
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 w-full max-w-md p-6">
      <div class="flex items-center justify-between mb-5">
        <h3 class="font-display font-bold text-lg text-gray-900">Inviter un membre</h3>
        <button onclick="closeInviteModal()" class="w-8 h-8 rounded-xl hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition-colors">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
      <p class="text-sm text-gray-400 mb-4">Entrez l'adresse email de la personne à inviter dans <strong class="text-gray-700">Appart Montmartre</strong>.</p>
      <div class="flex gap-2">
        <input type="email" id="modal-email" placeholder="email@exemple.com"
          class="flex-1 px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-300 focus:bg-white focus:border-primary focus:ring-2 focus:ring-orange-100 outline-none transition-all" />
      </div>
      <p id="modal-error" class="hidden text-xs text-red-500 mt-2">Email invalide.</p>
      <div class="flex gap-3 mt-5">
        <button onclick="closeInviteModal()" class="flex-1 py-2.5 border border-gray-200 text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition-all">Annuler</button>
        <button onclick="sendInvite()" id="modal-btn"
          class="flex-1 py-2.5 bg-primary hover:bg-primary-dark text-white text-sm font-semibold font-display rounded-xl transition-all shadow-sm hover:shadow-md flex items-center justify-center gap-2">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
          </svg>
          Envoyer l'invitation
        </button>
      </div>
    </div>
  </div>

  <script>
    function openInviteModal() {
      document.getElementById('invite-modal').classList.remove('hidden');
      document.getElementById('invite-modal').classList.add('flex');
      setTimeout(() => document.getElementById('modal-email').focus(), 100);
    }
    function closeInviteModal() {
      document.getElementById('invite-modal').classList.add('hidden');
      document.getElementById('invite-modal').classList.remove('flex');
      document.getElementById('modal-email').value = '';
      document.getElementById('modal-error').classList.add('hidden');
    }
    function closeModalOutside(e) {
      if (e.target === document.getElementById('invite-modal')) closeInviteModal();
    }
    function sendInvite() {
      const email = document.getElementById('modal-email').value.trim();
      const err = document.getElementById('modal-error');
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { err.classList.remove('hidden'); return; }
      err.classList.add('hidden');
      const btn = document.getElementById('modal-btn');
      btn.disabled = true;
      btn.innerHTML = `<svg class="animate-spin w-4 h-4" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg><span>Envoi…</span>`;
      setTimeout(() => {
        btn.classList.remove('bg-primary','hover:bg-primary-dark');
        btn.classList.add('bg-green-500');
        btn.innerHTML = `<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg><span>Envoyé !</span>`;
        setTimeout(() => {
          btn.classList.add('bg-primary','hover:bg-primary-dark');
          btn.classList.remove('bg-green-500');
          btn.disabled = false;
          btn.innerHTML = `<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>Envoyer l'invitation`;
          closeInviteModal();
        }, 1500);
      }, 1200);
    }
  </script>
</body>
</html>