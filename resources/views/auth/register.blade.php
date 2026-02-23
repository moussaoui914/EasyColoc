<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ColoSpace – Inscription</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { display: ['Syne', 'sans-serif'], body: ['Inter', 'sans-serif'] },
          colors: { primary: '#E8622A', 'primary-dark': '#D14F18' },
          keyframes: {
            'fade-up': { '0%': { opacity: '0', transform: 'translateY(12px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } }
          },
          animation: { 'fade-up': 'fade-up 0.45s ease forwards' }
        }
      }
    }
  </script>
</head>
<body class="min-h-screen font-body bg-gray-50 flex items-center justify-center p-4">

  <div class="w-full max-w-sm animate-fade-up">

    <!-- Logo -->
    <div class="flex flex-col items-center mb-8">
      <div class="w-11 h-11 bg-primary rounded-2xl flex items-center justify-center shadow-md mb-3">
        <span class="text-white text-lg">🏠</span>
      </div>
      <span class="font-display font-bold text-xl text-gray-900 tracking-tight">ColoSpace</span>
      <p class="text-sm text-gray-400 mt-1">Créez votre compte gratuitement</p>
    </div>

    <!-- Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-7 space-y-4">

      <!-- First / Last name -->
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Prénom</label>
          <input type="text" required placeholder="Jean"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-300 focus:bg-white focus:border-primary focus:ring-2 focus:ring-orange-100 outline-none transition-all" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Nom</label>
          <input type="text" required placeholder="Dupont"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-300 focus:bg-white focus:border-primary focus:ring-2 focus:ring-orange-100 outline-none transition-all" />
        </div>
      </div>

      <!-- Email -->
      <div>
        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Email</label>
        <input type="email" required placeholder="vous@exemple.com"
          class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-300 focus:bg-white focus:border-primary focus:ring-2 focus:ring-orange-100 outline-none transition-all" />
      </div>

      <!-- Password -->
      <div>
        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Mot de passe</label>
        <div class="relative">
          <input type="password" id="pass" required placeholder="Min. 8 caractères"
            oninput="checkStrength(this.value)"
            class="w-full px-4 py-3 pr-11 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-300 focus:bg-white focus:border-primary focus:ring-2 focus:ring-orange-100 outline-none transition-all" />
          <button type="button" onclick="togglePass('pass','eye-pass')"
            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
            <svg id="eye-pass" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
          </button>
        </div>
        <!-- Strength bar -->
        <div class="flex gap-1 mt-2">
          <div id="s1" class="h-1 flex-1 rounded-full bg-gray-200 transition-all duration-300"></div>
          <div id="s2" class="h-1 flex-1 rounded-full bg-gray-200 transition-all duration-300"></div>
          <div id="s3" class="h-1 flex-1 rounded-full bg-gray-200 transition-all duration-300"></div>
          <div id="s4" class="h-1 flex-1 rounded-full bg-gray-200 transition-all duration-300"></div>
        </div>
        <p id="strength-txt" class="text-xs text-gray-400 mt-1 h-4"></p>
      </div>

      <!-- Confirm -->
      <div>
        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Confirmer le mot de passe</label>
        <div class="relative">
          <input type="password" id="confirm" required placeholder="Répétez le mot de passe"
            class="w-full px-4 py-3 pr-11 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-900 placeholder-gray-300 focus:bg-white focus:border-primary focus:ring-2 focus:ring-orange-100 outline-none transition-all" />
          <button type="button" onclick="togglePass('confirm','eye-confirm')"
            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
            <svg id="eye-confirm" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
          </button>
        </div>
        <p id="err" class="hidden text-xs text-red-500 mt-1.5">Les mots de passe ne correspondent pas.</p>
      </div>

      <!-- Submit -->
      <button onclick="handleRegister()" id="btn"
        class="w-full py-3 bg-primary hover:bg-primary-dark text-white text-sm font-semibold font-display rounded-xl transition-all shadow-sm hover:shadow-md active:scale-[0.99] flex items-center justify-center gap-2">
        <span>Créer mon compte</span>
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
        </svg>
      </button>

      <p class="text-center text-xs text-gray-400 leading-relaxed">
        En vous inscrivant, vous acceptez nos
        <a href="#" class="text-primary hover:underline">Conditions</a> et notre
        <a href="#" class="text-primary hover:underline">Politique de confidentialité</a>
      </p>
    </div>

    <!-- Bottom -->
    <p class="text-center text-sm text-gray-400 mt-5">
      Déjà un compte ?
      <a href="login.html" class="text-primary font-medium hover:underline ml-1">Se connecter</a>
    </p>

  </div>

  <script>
    function togglePass(inputId, eyeId) {
      const input = document.getElementById(inputId);
      const eye = document.getElementById(eyeId);
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      eye.innerHTML = show
        ? `<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>`
        : `<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>`;
    }

    function checkStrength(val) {
      let score = 0;
      if (val.length >= 8) score++;
      if (/[A-Z]/.test(val)) score++;
      if (/[0-9]/.test(val)) score++;
      if (/[^A-Za-z0-9]/.test(val)) score++;
      const colors = ['bg-red-400','bg-orange-400','bg-yellow-400','bg-green-400'];
      const labels = ['Très faible','Faible','Moyen','Fort'];
      const textColors = ['text-red-400','text-orange-400','text-yellow-400','text-green-500'];
      for (let i = 1; i <= 4; i++) {
        document.getElementById('s'+i).className =
          'h-1 flex-1 rounded-full transition-all duration-300 ' + (i <= score ? colors[score-1] : 'bg-gray-200');
      }
      const txt = document.getElementById('strength-txt');
      txt.textContent = val.length > 0 && score > 0 ? labels[score-1] : '';
      txt.className = 'text-xs mt-1 h-4 ' + (val.length > 0 && score > 0 ? textColors[score-1] : 'text-gray-400');
    }

    function handleRegister() {
      const pass = document.getElementById('pass').value;
      const confirm = document.getElementById('confirm').value;
      const err = document.getElementById('err');
      if (pass !== confirm) { err.classList.remove('hidden'); return; }
      err.classList.add('hidden');

      const btn = document.getElementById('btn');
      btn.disabled = true;
      btn.innerHTML = `<svg class="animate-spin w-4 h-4" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg><span>Création…</span>`;
      setTimeout(() => {
        btn.classList.replace('bg-primary','bg-green-500');
        btn.classList.remove('hover:bg-primary-dark');
        btn.innerHTML = `<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg><span>Compte créé !</span>`;
        setTimeout(() => {
          window.location.href = 'login.html';
        }, 1800);
      }, 1400);
    }
  </script>
</body>
</html>