<!DOCTYPE html>
<html lang="fr" class="h-full scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ColoSpace – Gérez votre colocation simplement</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { display: ['Syne', 'sans-serif'], body: ['Inter', 'sans-serif'] },
          colors: { primary: '#E8622A', 'primary-dark': '#D14F18', 'primary-light': '#FFF0EB' },
          keyframes: {
            'fade-up':   { '0%': { opacity: '0', transform: 'translateY(20px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
            'fade-in':   { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
            'float':     { '0%,100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-6px)' } },
            'slide-in':  { '0%': { opacity: '0', transform: 'translateX(-16px)' }, '100%': { opacity: '1', transform: 'translateX(0)' } },
          },
          animation: {
            'fade-up':        'fade-up 0.6s ease forwards',
            'fade-up-d1':     'fade-up 0.6s 0.1s ease forwards',
            'fade-up-d2':     'fade-up 0.6s 0.2s ease forwards',
            'fade-up-d3':     'fade-up 0.6s 0.3s ease forwards',
            'fade-up-d4':     'fade-up 0.6s 0.4s ease forwards',
            'fade-in':        'fade-in 0.8s ease forwards',
            'float':          'float 3.5s ease-in-out infinite',
            'slide-in-d1':    'slide-in 0.5s 0.15s ease forwards',
            'slide-in-d2':    'slide-in 0.5s 0.3s ease forwards',
            'slide-in-d3':    'slide-in 0.5s 0.45s ease forwards',
          }
        }
      }
    }
  </script>
</head>
<body class="font-body bg-white text-gray-900 antialiased">

  <!-- ═══════════ NAVBAR ═══════════ -->
  <nav class="fixed top-0 inset-x-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
    <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
      <!-- Logo -->
      <a href="#" class="flex items-center gap-2.5">
        <div class="w-8 h-8 bg-primary rounded-xl flex items-center justify-center shadow-sm">
          <span class="text-white text-sm">🏠</span>
        </div>
        <span class="font-display font-bold text-lg tracking-tight text-gray-900">ColoSpace</span>
      </a>

      <!-- Nav links -->
      <div class="hidden md:flex items-center gap-7">
        <a href="{{ route('colocations.index') }}" class="text-sm text-gray-500 hover:text-gray-900 transition-colors">Colocations</a>
        <a href="#how" class="text-sm text-gray-500 hover:text-gray-900 transition-colors">Comment ça marche</a>
        <a href="#reputation" class="text-sm text-gray-500 hover:text-gray-900 transition-colors">Réputation</a>
      </div>

      <!-- CTA -->
      <div class="flex items-center gap-3">
        <a href="{{route('login.show')}}" class="hidden sm:block text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">Se connecter</a>
        <a href="{{ route('signup') }}"
          class="text-sm font-semibold font-display text-white bg-primary hover:bg-primary-dark px-4 py-2 rounded-xl transition-all shadow-sm hover:shadow-md active:scale-[0.98]">
          Commencer
        </a>
      </div>
    </div>
  </nav>

  <!-- ═══════════ HERO ═══════════ -->
  <section class="pt-32 pb-20 px-6 relative overflow-hidden">
    <!-- Subtle background blob -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[700px] h-[500px] bg-primary/5 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="max-w-4xl mx-auto text-center">

      <!-- Badge -->
      <div class="opacity-0 animate-fade-up inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-primary/20 bg-primary-light text-primary text-xs font-semibold mb-6">
        <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse inline-block"></span>
        Plateforme de gestion de colocation
      </div>

      <!-- Headline -->
      <h1 class="opacity-0 animate-fade-up-d1 font-display font-bold text-5xl md:text-6xl lg:text-7xl leading-[1.08] tracking-tight text-gray-900 mb-6">
        Vivez ensemble,<br/>
        <span class="text-primary">sans conflits</span><br/>
        d'argent.
      </h1>

      <!-- Subline -->
      <p class="opacity-0 animate-fade-up-d2 text-lg text-gray-500 leading-relaxed max-w-2xl mx-auto mb-10 font-light">
        ColoSpace simplifie la gestion des dépenses partagées, calcule automatiquement qui doit quoi, et récompense les bons comportements financiers.
      </p>

      <!-- CTAs -->
      <div class="opacity-0 animate-fade-up-d3 flex flex-col sm:flex-row items-center justify-center gap-3 mb-16">
        <a href="register.html"
          class="w-full sm:w-auto px-7 py-3.5 bg-primary hover:bg-primary-dark text-white font-display font-semibold text-sm rounded-xl transition-all shadow-md hover:shadow-lg active:scale-[0.99] flex items-center justify-center gap-2">
          Créer mon compte gratuit
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
          </svg>
        </a>
        <a href="{{ route('login.show') }}"
          class="w-full sm:w-auto px-7 py-3.5 border border-gray-200 hover:border-gray-300 text-gray-600 hover:text-gray-900 font-medium text-sm rounded-xl transition-all hover:bg-gray-50 flex items-center justify-center gap-2">
          J'ai déjà un compte
        </a>
      </div>

      <!-- Social proof -->
      <div class="opacity-0 animate-fade-up-d4 flex items-center justify-center gap-6 text-sm text-gray-400">
        <div class="flex items-center gap-1.5">
          <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
          Gratuit
        </div>
        <div class="w-px h-4 bg-gray-200"></div>
        <div class="flex items-center gap-1.5">
          <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
          Sans carte bancaire
        </div>
        <div class="w-px h-4 bg-gray-200"></div>
        <div class="flex items-center gap-1.5">
          <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
          Prêt en 2 minutes
        </div>
      </div>
    </div>

    <!-- Hero UI mockup -->
    <div class="mt-16 max-w-3xl mx-auto opacity-0 animate-fade-in">
      <div class="bg-white border border-gray-200 rounded-2xl shadow-xl overflow-hidden">
        <!-- Mock header -->
        <div class="bg-gray-50 border-b border-gray-100 px-5 py-3 flex items-center gap-2">
          <div class="w-3 h-3 rounded-full bg-red-400"></div>
          <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
          <div class="w-3 h-3 rounded-full bg-green-400"></div>
          <div class="flex-1 mx-4 bg-white border border-gray-200 rounded-lg px-3 py-1 text-xs text-gray-400 text-center">colospace.app/dashboard</div>
        </div>
        <!-- Mock dashboard content -->
        <div class="p-6 grid grid-cols-3 gap-4">
          <!-- Balance card -->
          <div class="col-span-2 bg-primary/5 border border-primary/10 rounded-xl p-4">
            <p class="text-xs text-gray-400 mb-1 font-medium">Votre solde</p>
            <p class="font-display font-bold text-2xl text-gray-900">+ 48,50 €</p>
            <p class="text-xs text-green-600 mt-1 font-medium flex items-center gap-1">
              <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
              Vous êtes créditeur
            </p>
          </div>
          <!-- Reputation -->
          <div class="bg-yellow-50 border border-yellow-100 rounded-xl p-4 flex flex-col items-center justify-center">
            <p class="text-xs text-gray-400 mb-1">Réputation</p>
            <p class="font-display font-bold text-2xl text-gray-900">⭐ 4.8</p>
            <p class="text-xs text-yellow-600 mt-1 font-medium">Excellent</p>
          </div>
          <!-- Recent expenses -->
          <div class="col-span-3 space-y-2">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Dernières dépenses</p>
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
              <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-sm">🛒</div>
              <div class="flex-1">
                <p class="text-sm font-medium text-gray-900">Courses Carrefour</p>
                <p class="text-xs text-gray-400">Payé par Marie · Courses</p>
              </div>
              <p class="text-sm font-semibold text-gray-900">87,20 €</p>
            </div>
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
              <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center text-sm">⚡</div>
              <div class="flex-1">
                <p class="text-sm font-medium text-gray-900">Électricité EDF</p>
                <p class="text-xs text-gray-400">Payé par vous · Factures</p>
              </div>
              <p class="text-sm font-semibold text-gray-900">124,00 €</p>
            </div>
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
              <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center text-sm">🍕</div>
              <div class="flex-1">
                <p class="text-sm font-medium text-gray-900">Pizza soirée</p>
                <p class="text-xs text-gray-400">Payé par Lucas · Nourriture</p>
              </div>
              <p class="text-sm font-semibold text-gray-900">34,50 €</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════ STATS ═══════════ -->
  <section class="py-14 bg-gray-50 border-y border-gray-100">
    <div class="max-w-5xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
      <div>
        <p class="font-display font-bold text-3xl text-gray-900">2 400+</p>
        <p class="text-sm text-gray-400 mt-1">Colocations actives</p>
      </div>
      <div>
        <p class="font-display font-bold text-3xl text-gray-900">98%</p>
        <p class="text-sm text-gray-400 mt-1">Remboursements réussis</p>
      </div>
      <div>
        <p class="font-display font-bold text-3xl text-gray-900">12k+</p>
        <p class="text-sm text-gray-400 mt-1">Utilisateurs satisfaits</p>
      </div>
      <div>
        <p class="font-display font-bold text-3xl text-gray-900">4.9 ★</p>
        <p class="text-sm text-gray-400 mt-1">Note moyenne</p>
      </div>
    </div>
  </section>

  <!-- ═══════════ FEATURES ═══════════ -->
  <section id="features" class="py-24 px-6">
    <div class="max-w-6xl mx-auto">

      <div class="text-center mb-16">
        <p class="text-xs font-semibold text-primary uppercase tracking-widest mb-3">Colocations</p>
        <h2 class="font-display font-bold text-4xl md:text-5xl text-gray-900 tracking-tight">Tout ce dont vous avez besoin</h2>
        <p class="text-gray-400 mt-4 text-lg font-light max-w-xl mx-auto">Une plateforme complète pour gérer la vie en colocation, sans prise de tête.</p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- Feature 1 -->
        <div class="group p-6 rounded-2xl border border-gray-100 hover:border-primary/20 hover:bg-primary-light/30 transition-all duration-300 cursor-default">
          <div class="w-11 h-11 bg-primary-light rounded-xl flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform duration-300">💸</div>
          <h3 class="font-display font-bold text-lg text-gray-900 mb-2">Dépenses partagées</h3>
          <p class="text-sm text-gray-500 leading-relaxed">Ajoutez une dépense en quelques secondes avec titre, montant, catégorie et payeur. L'historique est automatiquement mis à jour.</p>
        </div>

        <!-- Feature 2 -->
        <div class="group p-6 rounded-2xl border border-gray-100 hover:border-primary/20 hover:bg-primary-light/30 transition-all duration-300 cursor-default">
          <div class="w-11 h-11 bg-primary-light rounded-xl flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform duration-300">⚖️</div>
          <h3 class="font-display font-bold text-lg text-gray-900 mb-2">Balances automatiques</h3>
          <p class="text-sm text-gray-500 leading-relaxed">Le calcul des soldes se fait automatiquement. Visualisez en un coup d'œil qui doit quoi à qui, simplement.</p>
        </div>

        <!-- Feature 3 -->
        <div class="group p-6 rounded-2xl border border-gray-100 hover:border-primary/20 hover:bg-primary-light/30 transition-all duration-300 cursor-default">
          <div class="w-11 h-11 bg-primary-light rounded-xl flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform duration-300">📊</div>
          <h3 class="font-display font-bold text-lg text-gray-900 mb-2">Statistiques détaillées</h3>
          <p class="text-sm text-gray-500 leading-relaxed">Filtrez vos dépenses par mois ou par catégorie. Comprenez où part votre argent chaque mois.</p>
        </div>

        <!-- Feature 4 -->
        <div class="group p-6 rounded-2xl border border-gray-100 hover:border-primary/20 hover:bg-primary-light/30 transition-all duration-300 cursor-default">
          <div class="w-11 h-11 bg-primary-light rounded-xl flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform duration-300">✉️</div>
          <h3 class="font-display font-bold text-lg text-gray-900 mb-2">Invitations par email</h3>
          <p class="text-sm text-gray-500 leading-relaxed">Invitez vos colocataires par lien ou email. Ils peuvent accepter ou refuser l'invitation facilement.</p>
        </div>

        <!-- Feature 5 -->
        <div class="group p-6 rounded-2xl border border-gray-100 hover:border-primary/20 hover:bg-primary-light/30 transition-all duration-300 cursor-default">
          <div class="w-11 h-11 bg-primary-light rounded-xl flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform duration-300">✅</div>
          <h3 class="font-display font-bold text-lg text-gray-900 mb-2">Marquer payé</h3>
          <p class="text-sm text-gray-500 leading-relaxed">Un clic pour enregistrer un remboursement. Les dettes sont mises à jour en temps réel pour tout le monde.</p>
        </div>

        <!-- Feature 6 -->
        <div class="group p-6 rounded-2xl border border-gray-100 hover:border-primary/20 hover:bg-primary-light/30 transition-all duration-300 cursor-default">
          <div class="w-11 h-11 bg-primary-light rounded-xl flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform duration-300">⭐</div>
          <h3 class="font-display font-bold text-lg text-gray-900 mb-2">Score de réputation</h3>
          <p class="text-sm text-gray-500 leading-relaxed">Chaque comportement financier est noté. Un bon score vous récompense, un mauvais vous encourage à faire mieux.</p>
        </div>

      </div>
    </div>
  </section>

  <!-- ═══════════ HOW IT WORKS ═══════════ -->
  <section id="how" class="py-24 px-6 bg-gray-50">
    <div class="max-w-5xl mx-auto">

      <div class="text-center mb-16">
        <p class="text-xs font-semibold text-primary uppercase tracking-widest mb-3">Simple et rapide</p>
        <h2 class="font-display font-bold text-4xl md:text-5xl text-gray-900 tracking-tight">Comment ça marche ?</h2>
      </div>

      <div class="grid md:grid-cols-3 gap-8 relative">
        <!-- Line connector desktop -->
        <div class="hidden md:block absolute top-8 left-[calc(16.66%+16px)] right-[calc(16.66%+16px)] h-px bg-gray-200 z-0"></div>

        <div class="relative z-10 flex flex-col items-center text-center">
          <div class="w-16 h-16 bg-white border-2 border-primary rounded-2xl flex items-center justify-center text-2xl mb-5 shadow-sm">
            🏠
          </div>
          <div class="w-6 h-6 bg-primary text-white text-xs font-bold font-display rounded-full flex items-center justify-center mb-4">1</div>
          <h3 class="font-display font-bold text-lg text-gray-900 mb-2">Créez votre colocation</h3>
          <p class="text-sm text-gray-500 leading-relaxed">Inscrivez-vous, créez une colocation et devenez Owner automatiquement.</p>
        </div>

        <div class="relative z-10 flex flex-col items-center text-center">
          <div class="w-16 h-16 bg-white border-2 border-primary rounded-2xl flex items-center justify-center text-2xl mb-5 shadow-sm">
            👥
          </div>
          <div class="w-6 h-6 bg-primary text-white text-xs font-bold font-display rounded-full flex items-center justify-center mb-4">2</div>
          <h3 class="font-display font-bold text-lg text-gray-900 mb-2">Invitez vos colocataires</h3>
          <p class="text-sm text-gray-500 leading-relaxed">Envoyez un lien d'invitation par email. Vos colos rejoignent en un clic.</p>
        </div>

        <div class="relative z-10 flex flex-col items-center text-center">
          <div class="w-16 h-16 bg-white border-2 border-primary rounded-2xl flex items-center justify-center text-2xl mb-5 shadow-sm">
            💰
          </div>
          <div class="w-6 h-6 bg-primary text-white text-xs font-bold font-display rounded-full flex items-center justify-center mb-4">3</div>
          <h3 class="font-display font-bold text-lg text-gray-900 mb-2">Gérez les dépenses</h3>
          <p class="text-sm text-gray-500 leading-relaxed">Ajoutez les dépenses, les soldes se calculent, et tout le monde sait qui doit quoi.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════ REPUTATION ═══════════ -->
  <section id="reputation" class="py-24 px-6">
    <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-16 items-center">

      <!-- Text -->
      <div>
        <p class="text-xs font-semibold text-primary uppercase tracking-widest mb-3">Système unique</p>
        <h2 class="font-display font-bold text-4xl text-gray-900 tracking-tight mb-5">
          Votre réputation financière, mise en valeur.
        </h2>
        <p class="text-gray-500 leading-relaxed mb-8 font-light">
          ColoSpace note chaque comportement financier. Partir d'une colocation avec des dettes non réglées impacte votre score. Être régulier et honnête vous récompense.
        </p>

        <div class="space-y-4">
          <div class="flex items-start gap-3">
            <div class="w-8 h-8 bg-green-50 border border-green-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
              <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-gray-900">+1 point</p>
              <p class="text-sm text-gray-500">Quitter ou annuler une colocation sans dettes</p>
            </div>
          </div>
          <div class="flex items-start gap-3">
            <div class="w-8 h-8 bg-red-50 border border-red-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
              <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-gray-900">-1 point</p>
              <p class="text-sm text-gray-500">Partir avec une dette non remboursée</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Reputation card visual -->
      <div class="animate-float">
        <div class="bg-white border border-gray-200 rounded-2xl shadow-lg p-6 space-y-5">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-400 font-medium">Score de réputation</p>
              <p class="font-display font-bold text-3xl text-gray-900 mt-0.5">4.8 / 5</p>
            </div>
            <div class="w-14 h-14 bg-primary-light border-2 border-primary rounded-2xl flex items-center justify-center text-2xl">⭐</div>
          </div>

          <!-- Stars -->
          <div class="flex gap-1.5">
            <div class="flex-1 h-2.5 rounded-full bg-primary"></div>
            <div class="flex-1 h-2.5 rounded-full bg-primary"></div>
            <div class="flex-1 h-2.5 rounded-full bg-primary"></div>
            <div class="flex-1 h-2.5 rounded-full bg-primary"></div>
            <div class="flex-1 h-2.5 rounded-full bg-primary opacity-30"></div>
          </div>

          <div class="border-t border-gray-100 pt-4 space-y-3">
            <div class="flex items-center justify-between text-sm">
              <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-green-100 flex items-center justify-center text-xs">M</div>
                <span class="text-gray-600">Marie</span>
              </div>
              <span class="font-semibold text-green-600 text-xs bg-green-50 px-2 py-1 rounded-lg">⭐ 5.0</span>
            </div>
            <div class="flex items-center justify-between text-sm">
              <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-blue-100 flex items-center justify-center text-xs">L</div>
                <span class="text-gray-600">Lucas</span>
              </div>
              <span class="font-semibold text-primary text-xs bg-primary-light px-2 py-1 rounded-lg">⭐ 4.8</span>
            </div>
            <div class="flex items-center justify-between text-sm">
              <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-purple-100 flex items-center justify-center text-xs">S</div>
                <span class="text-gray-600">Sophie</span>
              </div>
              <span class="font-semibold text-yellow-600 text-xs bg-yellow-50 px-2 py-1 rounded-lg">⭐ 3.5</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════ ROLES ═══════════ -->
  <section class="py-20 px-6 bg-gray-50 border-y border-gray-100">
    <div class="max-w-5xl mx-auto">
      <div class="text-center mb-12">
        <p class="text-xs font-semibold text-primary uppercase tracking-widest mb-3">Rôles</p>
        <h2 class="font-display font-bold text-4xl text-gray-900 tracking-tight">Pour chaque profil</h2>
      </div>
      <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
          <div class="text-2xl mb-3">👤</div>
          <h3 class="font-display font-bold text-lg text-gray-900 mb-2">Membre</h3>
          <ul class="space-y-2">
            <li class="text-sm text-gray-500 flex items-center gap-2"><span class="text-green-500">✓</span> Ajouter des dépenses</li>
            <li class="text-sm text-gray-500 flex items-center gap-2"><span class="text-green-500">✓</span> Voir son solde</li>
            <li class="text-sm text-gray-500 flex items-center gap-2"><span class="text-green-500">✓</span> Marquer un paiement</li>
            <li class="text-sm text-gray-500 flex items-center gap-2"><span class="text-green-500">✓</span> Quitter la colocation</li>
          </ul>
        </div>
        <div class="bg-white rounded-2xl border-2 border-primary p-6 shadow-md relative">
          <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-primary text-white text-xs font-bold px-3 py-1 rounded-full">Populaire</div>
          <div class="text-2xl mb-3">👑</div>
          <h3 class="font-display font-bold text-lg text-gray-900 mb-2">Owner</h3>
          <ul class="space-y-2">
            <li class="text-sm text-gray-500 flex items-center gap-2"><span class="text-green-500">✓</span> Tout ce que fait un membre</li>
            <li class="text-sm text-gray-500 flex items-center gap-2"><span class="text-green-500">✓</span> Inviter des membres</li>
            <li class="text-sm text-gray-500 flex items-center gap-2"><span class="text-green-500">✓</span> Retirer un membre</li>
            <li class="text-sm text-gray-500 flex items-center gap-2"><span class="text-green-500">✓</span> Gérer les catégories</li>
            <li class="text-sm text-gray-500 flex items-center gap-2"><span class="text-green-500">✓</span> Annuler la colocation</li>
          </ul>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
          <div class="text-2xl mb-3">🛡️</div>
          <h3 class="font-display font-bold text-lg text-gray-900 mb-2">Admin Global</h3>
          <ul class="space-y-2">
            <li class="text-sm text-gray-500 flex items-center gap-2"><span class="text-green-500">✓</span> Statistiques globales</li>
            <li class="text-sm text-gray-500 flex items-center gap-2"><span class="text-green-500">✓</span> Bannir des utilisateurs</li>
            <li class="text-sm text-gray-500 flex items-center gap-2"><span class="text-green-500">✓</span> Modération plateforme</li>
            <li class="text-sm text-gray-500 flex items-center gap-2"><span class="text-green-500">✓</span> Premier inscrit promu auto</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════ CTA FINAL ═══════════ -->
  <section class="py-24 px-6">
    <div class="max-w-2xl mx-auto text-center">
      <div class="w-14 h-14 bg-primary rounded-2xl flex items-center justify-center text-2xl mx-auto mb-6 shadow-md">🏠</div>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-gray-900 tracking-tight mb-4">
        Prêt à simplifier<br/>votre colocation ?
      </h2>
      <p class="text-gray-400 text-lg font-light mb-8">Rejoignez des milliers de colocataires qui gèrent leurs finances sereinement.</p>
      <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
        <a href="register.html"
          class="w-full sm:w-auto px-8 py-4 bg-primary hover:bg-primary-dark text-white font-display font-semibold text-sm rounded-xl transition-all shadow-lg hover:shadow-xl active:scale-[0.99] flex items-center justify-center gap-2">
          Créer mon compte gratuit
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
          </svg>
        </a>
        <a href="{{route('login.show')}}"
          class="w-full sm:w-auto px-8 py-4 border border-gray-200 text-gray-600 hover:text-gray-900 font-medium text-sm rounded-xl transition-all hover:bg-gray-50 hover:border-gray-300 flex items-center justify-center">
          Se connecter
        </a>
      </div>
    </div>
  </section>

  <!-- ═══════════ FOOTER ═══════════ -->
  <footer class="border-t border-gray-100 py-8 px-6">
    <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-2">
        <div class="w-7 h-7 bg-primary rounded-lg flex items-center justify-center">
          <span class="text-white text-xs">🏠</span>
        </div>
        <span class="font-display font-bold text-sm text-gray-900">ColoSpace</span>
      </div>
      <p class="text-xs text-gray-400">© 2025 ColoSpace — Tous droits réservés</p>
      <div class="flex gap-5">
        <a href="#" class="text-xs text-gray-400 hover:text-gray-600 transition-colors">Conditions</a>
        <a href="#" class="text-xs text-gray-400 hover:text-gray-600 transition-colors">Confidentialité</a>
        <a href="#" class="text-xs text-gray-400 hover:text-gray-600 transition-colors">Contact</a>
      </div>
    </div>
  </footer>

</body>
</html>