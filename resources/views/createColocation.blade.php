<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ColoSpace – Créer une colocation</title>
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
            'slide-in': { '0%': { opacity: '0', transform: 'translateX(-8px)' }, '100%': { opacity: '1', transform: 'translateX(0)' } },
          },
          animation: {
            'fade-up': 'fade-up 0.4s ease forwards',
            'fade-up-d1': 'fade-up 0.4s 0.08s ease forwards',
            'fade-up-d2': 'fade-up 0.4s 0.16s ease forwards',
            'slide-in': 'slide-in 0.25s ease forwards',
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

  <main class="max-w-2xl mx-auto px-6 py-10">

    <!-- Back -->
    <a href="colocations.html" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-700 transition-colors mb-6 opacity-0 animate-fade-up">
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
      </svg>
      Retour aux colocations
    </a>

    <!-- Header -->
    <div class="mb-8 opacity-0 animate-fade-up-d1">
      <h1 class="font-display font-bold text-3xl text-gray-900 tracking-tight">Créer une colocation</h1>
      <p class="text-sm text-gray-400 mt-1.5">Remplissez les informations ci-dessous pour créer votre espace partagé</p>
    </div>

    <!-- Form card -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-7 opacity-0 animate-fade-up-d2">
      <form onsubmit="handleSubmit(event)" class="space-y-6">

        <!-- Step indicator -->
        <div class="flex items-center gap-3 pb-5 border-b border-gray-100">
          <div class="flex items-center gap-2">
            <div class="w-6 h-6 rounded-full bg-primary text-white text-xs font-bold flex items-center justify-center">1</div>
            <span class="text-xs font-semibold text-gray-700">Infos générales</span>
          </div>
          <div class="flex-1 h-px bg-gray-200"></div>
          <div class="flex items-center gap-2">
            <div class="w-6 h-6 rounded-full bg-primary text-white text-xs font-bold flex items-center justify-center">2</div>
            <span class="text-xs font-semibold text-gray-700">Invitations</span>
          </div>
        </div>

        <!-- Colocation name -->
        <div>
          <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
            Nom de la colocation <span class="text-primary">*</span>
          </label>
          <input type="text" required placeholder="Ex : Appart Montmartre, Maison Belleville…"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-300 focus:bg-white focus:border-primary focus:ring-2 focus:ring-orange-100 outline-none transition-all" />
          <p class="text-xs text-gray-400 mt-1.5">Donnez un nom mémorable à votre colocation.</p>
        </div>

        <!-- Bio -->
        <div>
          <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
            Description <span class="text-gray-300">(optionnel)</span>
          </label>
          <textarea rows="3" placeholder="Décrivez votre colocation : emplacement, ambiance, nombre de chambres, règles de vie…"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-300 focus:bg-white focus:border-primary focus:ring-2 focus:ring-orange-100 outline-none transition-all resize-none leading-relaxed"></textarea>
          <div class="flex justify-between mt-1">
            <p class="text-xs text-gray-400">Une bonne description aide vos colocataires à mieux se projeter.</p>
            <p class="text-xs text-gray-400" id="bio-count">0 / 300</p>
          </div>
        </div>

        <!-- Divider with label -->
        <div class="flex items-center gap-3">
          <div class="flex-1 h-px bg-gray-100"></div>
          <span class="text-xs text-gray-400 font-medium">Invitations par email</span>
          <div class="flex-1 h-px bg-gray-100"></div>
        </div>

        <!-- Email invitations -->
        <div>
          <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
            Inviter des colocataires
          </label>
          <p class="text-xs text-gray-400 mb-3">Entrez les adresses email des personnes à inviter. Ils recevront un lien pour rejoindre votre colocation.</p>

          <!-- Email list -->
          <div id="email-list" class="space-y-2 mb-3"></div>

          <!-- Add email input row -->
          <div class="flex gap-2" id="add-email-row">
            <input type="email" id="email-input" placeholder="colocataire@exemple.com"
              class="flex-1 px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-300 focus:bg-white focus:border-primary focus:ring-2 focus:ring-orange-100 outline-none transition-all"
              onkeydown="handleEmailKeydown(event)" />
            <button type="button" onclick="addEmail()"
              class="px-4 py-2.5 bg-gray-100 hover:bg-primary-light border border-gray-200 hover:border-primary/20 text-gray-600 hover:text-primary text-sm font-medium rounded-xl transition-all flex items-center gap-1.5">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
              </svg>
              Ajouter
            </button>
          </div>

          <p id="email-error" class="hidden text-xs text-red-500 mt-1.5">Email invalide ou déjà ajouté.</p>

          <!-- Emails count badge -->
          <div id="emails-badge" class="hidden mt-3 inline-flex items-center gap-1.5 text-xs text-primary font-medium bg-primary-light border border-primary/15 px-3 py-1.5 rounded-lg">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
              <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
              <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
            </svg>
            <span id="emails-count-text">0 invitation(s) en attente</span>
          </div>
        </div>

        <!-- Info notice -->
        <div class="flex items-start gap-3 bg-blue-50 border border-blue-100 rounded-xl px-4 py-3">
          <svg class="w-4 h-4 text-blue-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
          </svg>
          <p class="text-xs text-blue-600 leading-relaxed">
            Vous serez automatiquement <strong>Owner</strong> de cette colocation. Vous pourrez inviter d'autres membres plus tard depuis la page de gestion.
          </p>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-3 pt-2">
          <a href="colocations.html"
            class="flex-1 py-3 border border-gray-200 hover:border-gray-300 text-gray-600 text-sm font-medium rounded-xl transition-all hover:bg-gray-50 text-center">
            Annuler
          </a>
          <button type="submit" id="btn-submit"
            class="flex-1 py-3 bg-primary hover:bg-primary-dark text-white text-sm font-semibold font-display rounded-xl transition-all shadow-sm hover:shadow-md active:scale-[0.99] flex items-center justify-center gap-2">
            <span>Créer la colocation</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
          </button>
        </div>

      </form>
    </div>

  </main>

  <script>
    let emails = [];

    // Bio character count
    document.querySelector('textarea').addEventListener('input', function() {
      const count = this.value.length;
      document.getElementById('bio-count').textContent = count + ' / 300';
      if (count > 300) this.value = this.value.slice(0, 300);
    });

    function handleEmailKeydown(e) {
      if (e.key === 'Enter') { e.preventDefault(); addEmail(); }
    }

    function isValidEmail(email) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function addEmail() {
      const input = document.getElementById('email-input');
      const val = input.value.trim().toLowerCase();
      const errEl = document.getElementById('email-error');

      if (!isValidEmail(val) || emails.includes(val)) {
        errEl.classList.remove('hidden');
        input.classList.add('border-red-300');
        setTimeout(() => { errEl.classList.add('hidden'); input.classList.remove('border-red-300'); }, 2500);
        return;
      }

      errEl.classList.add('hidden');
      emails.push(val);
      renderEmails();
      input.value = '';
      input.focus();
    }

    function removeEmail(email) {
      emails = emails.filter(e => e !== email);
      renderEmails();
    }

    function renderEmails() {
      const list = document.getElementById('email-list');
      const badge = document.getElementById('emails-badge');
      const countText = document.getElementById('emails-count-text');

      list.innerHTML = '';
      emails.forEach(email => {
        const el = document.createElement('div');
        el.className = 'flex items-center justify-between px-4 py-2.5 bg-primary-light border border-primary/15 rounded-xl animate-slide-in';
        el.innerHTML = `
          <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-full bg-primary/10 border border-primary/20 flex items-center justify-center text-xs font-semibold text-primary">
              ${email[0].toUpperCase()}
            </div>
            <span class="text-sm text-gray-700">${email}</span>
          </div>
          <button type="button" onclick="removeEmail('${email}')"
            class="w-6 h-6 rounded-lg hover:bg-red-100 flex items-center justify-center text-gray-400 hover:text-red-500 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        `;
        list.appendChild(el);
      });

      if (emails.length > 0) {
        badge.classList.remove('hidden');
        countText.textContent = `${emails.length} invitation${emails.length > 1 ? 's' : ''} en attente`;
      } else {
        badge.classList.add('hidden');
      }
    }

    function handleSubmit(e) {
      e.preventDefault();
      const btn = document.getElementById('btn-submit');
      btn.disabled = true;
      btn.innerHTML = `<svg class="animate-spin w-4 h-4" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg><span>Création…</span>`;
      setTimeout(() => {
        btn.classList.remove('bg-primary', 'hover:bg-primary-dark');
        btn.classList.add('bg-green-500');
        btn.innerHTML = `<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg><span>Colocation créée !</span>`;
        setTimeout(() => { window.location.href = 'colocations.html'; }, 1600);
      }, 1400);
    }
  </script>
</body>
</html>