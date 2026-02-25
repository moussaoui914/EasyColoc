<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ColoSpace – Dépenses</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { display: ['Syne', 'sans-serif'], body: ['Inter', 'sans-serif'] },
          colors: { primary: '#E8622A', 'primary-dark': '#D14F18', 'primary-light': '#FFF0EB' },
          keyframes: {
            'fade-up':   { '0%': { opacity: '0', transform: 'translateY(10px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
            'slide-in':  { '0%': { opacity: '0', transform: 'translateX(8px)' },  '100%': { opacity: '1', transform: 'translateX(0)' } },
            'pop':       { '0%': { opacity: '0', transform: 'scale(0.9)' },        '100%': { opacity: '1', transform: 'scale(1)' } },
          },
          animation: {
            'fade-up':    'fade-up 0.4s ease forwards',
            'fade-up-d1': 'fade-up 0.4s 0.07s ease forwards',
            'fade-up-d2': 'fade-up 0.4s 0.14s ease forwards',
            'fade-up-d3': 'fade-up 0.4s 0.21s ease forwards',
            'slide-in':   'slide-in 0.25s ease forwards',
            'pop':        'pop 0.2s ease forwards',
          }
        }
      }
    }
  </script>
</head>
<body class="min-h-screen font-body bg-gray-50 antialiased">

  <!-- ═══ NAVBAR ═══ -->
  <nav class="bg-white border-b border-gray-100 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
      <a href="index.html" class="flex items-center gap-2.5">
        <div class="w-8 h-8 bg-primary rounded-xl flex items-center justify-center shadow-sm">
          <span class="text-white text-sm">🏠</span>
        </div>
        <span class="font-display font-bold text-lg tracking-tight text-gray-900">ColoSpace</span>
      </a>
      <div class="hidden sm:flex items-center gap-1 text-sm text-gray-400">
        <a href="colocations.html" class="hover:text-gray-700 px-2 py-1 rounded-lg hover:bg-gray-50 transition-colors">Colocations</a>
        <span>/</span>
        <a href="membres.html" class="hover:text-gray-700 px-2 py-1 rounded-lg hover:bg-gray-50 transition-colors">Appart Montmartre</a>
        <span>/</span>
        <span class="text-gray-700 font-medium px-2 py-1">Dépenses</span>
      </div>
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-full bg-primary-light border border-primary/20 flex items-center justify-center text-sm font-semibold text-primary">J</div>
        <span class="hidden sm:block text-sm font-medium text-gray-700">Jean Dupont</span>
      </div>
    </div>
  </nav>

  <main class="max-w-7xl mx-auto px-6 py-10">

    <!-- Page header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 opacity-0 animate-fade-up">
      <div>
        <h1 class="font-display font-bold text-3xl text-gray-900 tracking-tight">Dépenses</h1>
        <p class="text-sm text-gray-400 mt-1">Appart Montmartre · Février 2025</p>
      </div>
      <!-- Month filter -->
      <div class="flex items-center gap-2">
        <button class="w-8 h-8 rounded-xl border border-gray-200 hover:bg-gray-50 flex items-center justify-center text-gray-400 hover:text-gray-700 transition-colors">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
          </svg>
        </button>
        <select class="px-4 py-2 rounded-xl border border-gray-200 bg-white text-sm text-gray-700 font-medium focus:outline-none focus:border-primary focus:ring-2 focus:ring-orange-100 transition-all">
          <option>Tous les mois</option>
          <option selected>Février 2025</option>
          <option>Janvier 2025</option>
          <option>Décembre 2024</option>
        </select>
        <button class="w-8 h-8 rounded-xl border border-gray-200 hover:bg-gray-50 flex items-center justify-center text-gray-400 hover:text-gray-700 transition-colors">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Two-column layout -->
    <div class="grid lg:grid-cols-3 gap-6">

      <!-- ═══ LEFT: Expense form + list ═══ -->
      <div class="lg:col-span-2 space-y-6">

        <!-- ADD EXPENSE CARD -->
        <div class="opacity-0 animate-fade-up-d1 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
          <div class="px-6 py-4 border-b border-gray-50 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
              <div class="w-8 h-8 bg-primary-light rounded-xl flex items-center justify-center text-base">➕</div>
              <h2 class="font-display font-bold text-base text-gray-900">Ajouter une dépense</h2>
            </div>
          </div>

          <form onsubmit="handleAddExpense(event)" class="p-6">
            <div class="grid sm:grid-cols-2 gap-4 mb-4">

              <!-- Catégorie -->
              <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                  Catégorie <span class="text-primary">*</span>
                </label>
                <div class="relative">
                  <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                  </span>
                  <select id="expense-category" required
                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 focus:bg-white focus:border-primary focus:ring-2 focus:ring-orange-100 outline-none transition-all appearance-none cursor-pointer">
                    <option value="" disabled selected>Choisir une catégorie</option>
                    <option value="courses">🛒 Courses</option>
                    <option value="factures">⚡ Factures</option>
                    <option value="loyer">🏠 Loyer</option>
                    <option value="nourriture">🍕 Nourriture</option>
                    <option value="transport">🚌 Transport</option>
                    <option value="hygiene">🧴 Hygiène</option>
                    <option value="loisirs">🎮 Loisirs</option>
                    <option value="autre">📦 Autre</option>
                  </select>
                  <div class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                  </div>
                </div>
              </div>

              <!-- Titre -->
              <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                  Titre <span class="text-primary">*</span>
                </label>
                <div class="relative">
                  <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                  </span>
                  <input type="text" id="expense-title" required placeholder="Ex : Courses Carrefour"
                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-300 focus:bg-white focus:border-primary focus:ring-2 focus:ring-orange-100 outline-none transition-all" />
                </div>
              </div>

              <!-- Montant -->
              <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                  Montant <span class="text-primary">*</span>
                </label>
                <div class="relative">
                  <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 font-semibold text-sm pointer-events-none">€</span>
                  <input type="number" id="expense-amount" required min="0.01" step="0.01" placeholder="0,00"
                    class="w-full pl-9 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-300 focus:bg-white focus:border-primary focus:ring-2 focus:ring-orange-100 outline-none transition-all" />
                </div>
              </div>

              <!-- Date -->
              <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                  Date <span class="text-primary">*</span>
                </label>
                <div class="relative">
                  <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                  </span>
                  <input type="date" id="expense-date" required
                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 focus:bg-white focus:border-primary focus:ring-2 focus:ring-orange-100 outline-none transition-all" />
                </div>
              </div>

            </div>

            <!-- Payeur info note -->
            <div class="flex items-center gap-2.5 mb-5 px-3.5 py-2.5 bg-primary-light border border-primary/15 rounded-xl">
              <div class="w-7 h-7 rounded-full bg-primary/10 border border-primary/20 flex items-center justify-center text-xs font-bold text-primary flex-shrink-0">J</div>
              <p class="text-xs text-gray-600">Payée par <strong>vous (Jean Dupont)</strong> — vous serez enregistré comme payeur de cette dépense.</p>
            </div>

            <button type="submit" id="btn-add-expense"
              class="w-full py-3 bg-primary hover:bg-primary-dark text-white text-sm font-semibold font-display rounded-xl transition-all shadow-sm hover:shadow-md active:scale-[0.99] flex items-center justify-center gap-2">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
              </svg>
              <span>Ajouter la dépense</span>
            </button>
          </form>
        </div>

        <!-- EXPENSE LIST -->
        <div class="opacity-0 animate-fade-up-d2">
          <div class="flex items-center justify-between mb-3">
            <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Dépenses du mois</h2>
            <span class="text-xs text-gray-400 bg-gray-100 px-2.5 py-1 rounded-full" id="expense-count">3 dépenses</span>
          </div>

          <div class="space-y-2.5" id="expense-list">

            <!-- Expense item 1 -->
            <div class="expense-item bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4 group">
              <div class="w-11 h-11 bg-blue-50 border border-blue-100 rounded-xl flex items-center justify-center text-lg flex-shrink-0">🛒</div>
              <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-2">
                  <div>
                    <p class="font-semibold text-sm text-gray-900">Courses Carrefour</p>
                    <div class="flex items-center gap-2 mt-0.5">
                      <span class="text-xs text-gray-400">Courses · 18 fév. 2025</span>
                      <span class="text-xs font-medium text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded-md">Payé par Marie</span>
                    </div>
                  </div>
                  <div class="text-right flex-shrink-0">
                    <p class="font-display font-bold text-base text-gray-900">87,20 €</p>
                    <p class="text-xs text-gray-400">21,80 € / pers.</p>
                  </div>
                </div>
              </div>
              <button onclick="removeExpense(this)" class="w-7 h-7 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-300 hover:text-red-400 transition-colors opacity-0 group-hover:opacity-100">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
              </button>
            </div>

            <!-- Expense item 2 -->
            <div class="expense-item bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4 group">
              <div class="w-11 h-11 bg-orange-50 border border-orange-100 rounded-xl flex items-center justify-center text-lg flex-shrink-0">⚡</div>
              <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-2">
                  <div>
                    <p class="font-semibold text-sm text-gray-900">Électricité EDF</p>
                    <div class="flex items-center gap-2 mt-0.5">
                      <span class="text-xs text-gray-400">Factures · 15 fév. 2025</span>
                      <span class="text-xs font-medium text-primary bg-primary-light px-1.5 py-0.5 rounded-md">Payé par vous</span>
                    </div>
                  </div>
                  <div class="text-right flex-shrink-0">
                    <p class="font-display font-bold text-base text-gray-900">124,00 €</p>
                    <p class="text-xs text-gray-400">31,00 € / pers.</p>
                  </div>
                </div>
              </div>
              <button onclick="removeExpense(this)" class="w-7 h-7 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-300 hover:text-red-400 transition-colors opacity-0 group-hover:opacity-100">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
              </button>
            </div>

            <!-- Expense item 3 -->
            <div class="expense-item bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4 group">
              <div class="w-11 h-11 bg-green-50 border border-green-100 rounded-xl flex items-center justify-center text-lg flex-shrink-0">🍕</div>
              <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-2">
                  <div>
                    <p class="font-semibold text-sm text-gray-900">Pizza soirée vendredi</p>
                    <div class="flex items-center gap-2 mt-0.5">
                      <span class="text-xs text-gray-400">Nourriture · 10 fév. 2025</span>
                      <span class="text-xs font-medium text-purple-600 bg-purple-50 px-1.5 py-0.5 rounded-md">Payé par Lucas</span>
                    </div>
                  </div>
                  <div class="text-right flex-shrink-0">
                    <p class="font-display font-bold text-base text-gray-900">34,50 €</p>
                    <p class="text-xs text-gray-400">8,63 € / pers.</p>
                  </div>
                </div>
              </div>
              <button onclick="removeExpense(this)" class="w-7 h-7 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-300 hover:text-red-400 transition-colors opacity-0 group-hover:opacity-100">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
              </button>
            </div>

          </div>

          <!-- Summary row -->
          <div class="mt-4 flex items-center justify-between px-4 py-3 bg-gray-100 rounded-xl">
            <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total du mois</span>
            <span class="font-display font-bold text-lg text-gray-900" id="total-amount">245,70 €</span>
          </div>
        </div>

      </div>

      <!-- ═══ RIGHT: Categories panel ═══ -->
      <div class="space-y-5">

        <!-- ADD CATEGORY CARD -->
        <div class="opacity-0 animate-fade-up-d1 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
          <div class="px-5 py-4 border-b border-gray-50 flex items-center gap-2.5">
            <div class="w-8 h-8 bg-gray-100 rounded-xl flex items-center justify-center text-base">🏷️</div>
            <h2 class="font-display font-bold text-base text-gray-900">Catégories</h2>
          </div>

          <div class="p-5">
            <p class="text-xs text-gray-400 mb-3 leading-relaxed">Ajoutez des catégories personnalisées pour mieux organiser vos dépenses.</p>

            <!-- Add category input -->
            <div class="flex gap-2 mb-4">
              <div class="relative flex-1">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-base pointer-events-none" id="emoji-preview">🏷️</span>
                <input type="text" id="cat-input" placeholder="Nom de la catégorie"
                  maxlength="30"
                  oninput="updateEmojiPreview(this.value)"
                  onkeydown="if(event.key==='Enter'){event.preventDefault();addCategory();}"
                  class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-300 focus:bg-white focus:border-primary focus:ring-2 focus:ring-orange-100 outline-none transition-all" />
              </div>
              <button type="button" onclick="addCategory()"
                class="w-10 h-10 bg-primary hover:bg-primary-dark text-white rounded-xl transition-all shadow-sm hover:shadow-md flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
              </button>
            </div>

            <p id="cat-error" class="hidden text-xs text-red-500 mb-3">Nom déjà existant ou invalide.</p>

            <!-- Category list -->
            <div class="space-y-1.5" id="category-list">
              <!-- Default categories (non-deletable) -->
              <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-gray-50 border border-gray-100 group">
                <div class="flex items-center gap-2">
                  <span class="text-sm">🛒</span>
                  <span class="text-sm text-gray-700 font-medium">Courses</span>
                </div>
                <span class="text-xs text-gray-300 font-medium">défaut</span>
              </div>
              <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-gray-50 border border-gray-100 group">
                <div class="flex items-center gap-2">
                  <span class="text-sm">⚡</span>
                  <span class="text-sm text-gray-700 font-medium">Factures</span>
                </div>
                <span class="text-xs text-gray-300 font-medium">défaut</span>
              </div>
              <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-gray-50 border border-gray-100 group">
                <div class="flex items-center gap-2">
                  <span class="text-sm">🏠</span>
                  <span class="text-sm text-gray-700 font-medium">Loyer</span>
                </div>
                <span class="text-xs text-gray-300 font-medium">défaut</span>
              </div>
              <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-gray-50 border border-gray-100 group">
                <div class="flex items-center gap-2">
                  <span class="text-sm">🍕</span>
                  <span class="text-sm text-gray-700 font-medium">Nourriture</span>
                </div>
                <span class="text-xs text-gray-300 font-medium">défaut</span>
              </div>
              <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-gray-50 border border-gray-100 group">
                <div class="flex items-center gap-2">
                  <span class="text-sm">🚌</span>
                  <span class="text-sm text-gray-700 font-medium">Transport</span>
                </div>
                <span class="text-xs text-gray-300 font-medium">défaut</span>
              </div>
              <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-gray-50 border border-gray-100 group">
                <div class="flex items-center gap-2">
                  <span class="text-sm">🧴</span>
                  <span class="text-sm text-gray-700 font-medium">Hygiène</span>
                </div>
                <span class="text-xs text-gray-300 font-medium">défaut</span>
              </div>
              <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-gray-50 border border-gray-100 group">
                <div class="flex items-center gap-2">
                  <span class="text-sm">🎮</span>
                  <span class="text-sm text-gray-700 font-medium">Loisirs</span>
                </div>
                <span class="text-xs text-gray-300 font-medium">défaut</span>
              </div>
              <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-gray-50 border border-gray-100 group">
                <div class="flex items-center gap-2">
                  <span class="text-sm">📦</span>
                  <span class="text-sm text-gray-700 font-medium">Autre</span>
                </div>
                <span class="text-xs text-gray-300 font-medium">défaut</span>
              </div>
            </div>

            <p class="text-xs text-gray-400 mt-3 text-center" id="cat-count">8 catégories</p>
          </div>
        </div>

        <!-- Mini stats -->
        <div class="opacity-0 animate-fade-up-d2 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
          <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">Répartition ce mois</h3>
          <div class="space-y-3" id="stats-list">
            <div class="flex items-center gap-3">
              <span class="text-sm w-5">⚡</span>
              <div class="flex-1">
                <div class="flex justify-between mb-1">
                  <span class="text-xs font-medium text-gray-700">Factures</span>
                  <span class="text-xs text-gray-500">124,00 €</span>
                </div>
                <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                  <div class="h-full bg-orange-400 rounded-full" style="width: 50%"></div>
                </div>
              </div>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-sm w-5">🛒</span>
              <div class="flex-1">
                <div class="flex justify-between mb-1">
                  <span class="text-xs font-medium text-gray-700">Courses</span>
                  <span class="text-xs text-gray-500">87,20 €</span>
                </div>
                <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                  <div class="h-full bg-blue-400 rounded-full" style="width: 35%"></div>
                </div>
              </div>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-sm w-5">🍕</span>
              <div class="flex-1">
                <div class="flex justify-between mb-1">
                  <span class="text-xs font-medium text-gray-700">Nourriture</span>
                  <span class="text-xs text-gray-500">34,50 €</span>
                </div>
                <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                  <div class="h-full bg-green-400 rounded-full" style="width: 14%"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>
  </main>

  <script>
    // Set today's date as default
    document.getElementById('expense-date').valueAsDate = new Date();

    // Custom categories
    let customCategories = [];
    const defaultCategories = ['courses','factures','loyer','nourriture','transport','hygiene','loisirs','autre'];

    const categoryEmojis = {
      courses: '🛒', factures: '⚡', loyer: '🏠', nourriture: '🍕',
      transport: '🚌', hygiene: '🧴', loisirs: '🎮', autre: '📦'
    };

    const emojiKeywords = {
      'sport': '🏋️', 'gym': '🏋️', 'fitness': '💪',
      'internet': '📡', 'wifi': '📡', 'net': '📡',
      'eau': '💧', 'water': '💧',
      'gaz': '🔥', 'chauffage': '🔥',
      'médecin': '💊', 'santé': '💊', 'pharmacie': '💊',
      'pet': '🐾', 'animal': '🐾', 'chien': '🐾', 'chat': '🐾',
      'jardin': '🌱', 'plante': '🌱',
      'musique': '🎵', 'streaming': '📺', 'netflix': '📺',
      'restaurant': '🍽️', 'café': '☕',
      'shopping': '🛍️', 'vêtement': '👕',
    };

    function updateEmojiPreview(val) {
      const lower = val.toLowerCase();
      let emoji = '🏷️';
      for (const [key, em] of Object.entries(emojiKeywords)) {
        if (lower.includes(key)) { emoji = em; break; }
      }
      document.getElementById('emoji-preview').textContent = emoji;
    }

    function getEmojiForCat(val) {
      const lower = val.toLowerCase();
      for (const [key, em] of Object.entries(emojiKeywords)) {
        if (lower.includes(key)) return em;
      }
      return '🏷️';
    }

    function addCategory() {
      const input = document.getElementById('cat-input');
      const errEl = document.getElementById('cat-error');
      const val = input.value.trim();

      const allNames = [...defaultCategories, ...customCategories.map(c => c.toLowerCase())];
      if (!val || val.length < 2 || allNames.includes(val.toLowerCase())) {
        errEl.classList.remove('hidden');
        input.classList.add('border-red-300');
        setTimeout(() => { errEl.classList.add('hidden'); input.classList.remove('border-red-300'); }, 2500);
        return;
      }

      errEl.classList.add('hidden');
      const emoji = getEmojiForCat(val);
      customCategories.push(val);

      // Add to category list UI
      const list = document.getElementById('category-list');
      const el = document.createElement('div');
      el.className = 'flex items-center justify-between px-3 py-2 rounded-xl bg-primary-light border border-primary/15 group animate-pop';
      el.setAttribute('data-name', val.toLowerCase());
      el.innerHTML = `
        <div class="flex items-center gap-2">
          <span class="text-sm">${emoji}</span>
          <span class="text-sm text-gray-700 font-medium">${val}</span>
        </div>
        <button type="button" onclick="deleteCategory(this, '${val.toLowerCase()}')"
          class="w-5 h-5 rounded-md hover:bg-red-100 flex items-center justify-center text-gray-400 hover:text-red-500 transition-colors opacity-0 group-hover:opacity-100">
          <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      `;
      list.appendChild(el);

      // Add to expense select
      const select = document.getElementById('expense-category');
      const option = document.createElement('option');
      option.value = val.toLowerCase();
      option.textContent = `${emoji} ${val}`;
      option.setAttribute('data-custom', 'true');
      select.appendChild(option);

      updateCatCount();
      input.value = '';
      document.getElementById('emoji-preview').textContent = '🏷️';
      input.focus();
    }

    function deleteCategory(btn, name) {
      const item = btn.closest('[data-name]');
      item.style.transform = 'scale(0.9)';
      item.style.opacity = '0';
      item.style.transition = 'all 0.2s ease';
      setTimeout(() => {
        item.remove();
        customCategories = customCategories.filter(c => c.toLowerCase() !== name);
        // Remove from select
        const opts = document.getElementById('expense-category').querySelectorAll('[data-custom]');
        opts.forEach(o => { if (o.value === name) o.remove(); });
        updateCatCount();
      }, 200);
    }

    function updateCatCount() {
      const count = document.querySelectorAll('#category-list > div').length;
      document.getElementById('cat-count').textContent = count + ' catégorie' + (count > 1 ? 's' : '');
    }

    // ─── ADD EXPENSE ───
    let expenses = [
      { emoji: '🛒', title: 'Courses Carrefour', category: 'Courses', date: '18 fév. 2025', amount: 87.20, payer: 'Marie', payerColor: 'blue' },
      { emoji: '⚡', title: 'Électricité EDF', category: 'Factures', date: '15 fév. 2025', amount: 124.00, payer: 'vous', payerColor: 'primary' },
      { emoji: '🍕', title: 'Pizza soirée vendredi', category: 'Nourriture', date: '10 fév. 2025', amount: 34.50, payer: 'Lucas', payerColor: 'purple' },
    ];

    const payerColors = { 'vous': 'text-primary bg-primary-light', 'Marie': 'text-blue-600 bg-blue-50', 'Lucas': 'text-purple-600 bg-purple-50', 'Sophie': 'text-pink-600 bg-pink-50' };

    function handleAddExpense(e) {
      e.preventDefault();

      const cat = document.getElementById('expense-category');
      const catText = cat.options[cat.selectedIndex].text;
      const catEmoji = catText.split(' ')[0];
      const catName = catText.split(' ').slice(1).join(' ');
      const title = document.getElementById('expense-title').value.trim();
      const amount = parseFloat(document.getElementById('expense-amount').value);
      const dateVal = document.getElementById('expense-date').value;
      const dateFormatted = new Date(dateVal).toLocaleDateString('fr-FR', { day: 'numeric', month: 'short', year: 'numeric' });

      const list = document.getElementById('expense-list');
      const el = document.createElement('div');
      el.className = 'expense-item bg-white rounded-2xl border border-primary/20 shadow-sm p-4 flex items-center gap-4 group animate-pop';

      const bgColors = { '🛒': 'bg-blue-50 border-blue-100', '⚡': 'bg-orange-50 border-orange-100', '🍕': 'bg-green-50 border-green-100', '🏠': 'bg-red-50 border-red-100', '🚌': 'bg-indigo-50 border-indigo-100', '🧴': 'bg-teal-50 border-teal-100', '🎮': 'bg-violet-50 border-violet-100', '📦': 'bg-gray-50 border-gray-100' };
      const iconBg = bgColors[catEmoji] || 'bg-primary-light border-primary/15';

      el.innerHTML = `
        <div class="w-11 h-11 ${iconBg} rounded-xl flex items-center justify-center text-lg flex-shrink-0">${catEmoji}</div>
        <div class="flex-1 min-w-0">
          <div class="flex items-start justify-between gap-2">
            <div>
              <p class="font-semibold text-sm text-gray-900">${title}</p>
              <div class="flex items-center gap-2 mt-0.5">
                <span class="text-xs text-gray-400">${catName} · ${dateFormatted}</span>
                <span class="text-xs font-medium text-primary bg-primary-light px-1.5 py-0.5 rounded-md">Payé par vous</span>
              </div>
            </div>
            <div class="text-right flex-shrink-0">
              <p class="font-display font-bold text-base text-gray-900">${amount.toFixed(2).replace('.', ',')} €</p>
              <p class="text-xs text-gray-400">${(amount / 4).toFixed(2).replace('.', ',')} € / pers.</p>
            </div>
          </div>
        </div>
        <button onclick="removeExpense(this)" class="w-7 h-7 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-300 hover:text-red-400 transition-colors opacity-0 group-hover:opacity-100">
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
          </svg>
        </button>
      `;

      list.prepend(el);
      expenses.unshift({ title, amount });
      updateExpenseTotal();
      updateExpenseCount();

      // Reset form
      e.target.reset();
      document.getElementById('expense-date').valueAsDate = new Date();

      // Button feedback
      const btn = document.getElementById('btn-add-expense');
      btn.disabled = true;
      btn.classList.remove('bg-primary','hover:bg-primary-dark');
      btn.classList.add('bg-green-500');
      btn.innerHTML = `<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg><span>Dépense ajoutée !</span>`;
      setTimeout(() => {
        btn.disabled = false;
        btn.classList.add('bg-primary','hover:bg-primary-dark');
        btn.classList.remove('bg-green-500');
        btn.innerHTML = `<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg><span>Ajouter la dépense</span>`;
      }, 2000);
    }

    function removeExpense(btn) {
      const item = btn.closest('.expense-item');
      item.style.transform = 'scale(0.97)';
      item.style.opacity = '0';
      item.style.transition = 'all 0.2s ease';
      setTimeout(() => { item.remove(); updateExpenseTotal(); updateExpenseCount(); }, 200);
    }

    function updateExpenseTotal() {
      let total = 0;
      document.querySelectorAll('.expense-item').forEach(item => {
        const amtEl = item.querySelector('.font-display.font-bold.text-base');
        if (amtEl) total += parseFloat(amtEl.textContent.replace(',', '.').replace(' €', '')) || 0;
      });
      document.getElementById('total-amount').textContent = total.toFixed(2).replace('.', ',') + ' €';
    }

    function updateExpenseCount() {
      const count = document.querySelectorAll('.expense-item').length;
      document.getElementById('expense-count').textContent = count + ' dépense' + (count > 1 ? 's' : '');
    }
  </script>
</body>
</html>