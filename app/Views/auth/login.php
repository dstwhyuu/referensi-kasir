<!doctype html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login - Jimbo Mart</title>

  <!-- TAILWIND -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- ICONS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    :root {
      --radius: 20px;

      /* LIGHT THEME */
      --bg-light: linear-gradient(135deg, #eef1f8 0%, #f0f4f8 25%, #e6f0ff 50%, #f0f4f8 75%, #eef1f8 100%);
      --card-light: rgba(255, 255, 255, 0.85);
      --border-light: rgba(255, 255, 255, 0.5);
      --text-light: #0f172a;
      --subtext-light: #475569;
      --button-light: linear-gradient(135deg, #4f46e5, #6366f1);
      --button-hover-light: linear-gradient(135deg, #6366f1, #4f46e5);
      --accent-light: #818cf8;
      --theme-btn-light: rgba(255, 255, 255, 0.9);
      --input-text-light: #000000;

      /* DARK THEME */
      --bg-dark: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
      --card-dark: rgba(30, 41, 59, 0.85);
      --border-dark: rgba(148, 163, 184, 0.25);
      --text-dark: #f1f5f9;
      --subtext-dark: #cbd5e1;
      --button-dark: linear-gradient(135deg, #6366f1, #4f46e5);
      --button-hover-dark: linear-gradient(135deg, #4f46e5, #6366f1);
      --accent-dark: #a5b4fc;
      --theme-btn-dark: rgba(30, 41, 59, 0.9);
      --input-text-dark: #ffffff;
    }

    html[data-theme="light"] {
      --bg: var(--bg-light);
      --card: var(--card-light);
      --border: var(--border-light);
      --text: var(--text-light);
      --subtext: var(--subtext-light);
      --button: var(--button-light);
      --button-hover: var(--button-hover-light);
      --accent: var(--accent-light);
      --theme-btn: var(--theme-btn-light);
      --input-text: var(--input-text-light);
    }

    html[data-theme="dark"] {
      --bg: var(--bg-dark);
      --card: var(--card-dark);
      --border: var(--border-dark);
      --text: var(--text-dark);
      --subtext: var(--subtext-dark);
      --button: var(--button-dark);
      --button-hover: var(--button-hover-dark);
      --accent: var(--accent-dark);
      --theme-btn: var(--theme-btn-dark);
      --input-text: var(--input-text-dark);
    }

    body {
      background: var(--bg);
      transition: 0.4s ease;
      font-family: 'Inter', sans-serif;
    }

    .glass-card {
      background: var(--card);
      border: 1px solid var(--border);
      backdrop-filter: blur(18px);
      transition: 0.3s;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    .logo {
      background: var(--button);
      box-shadow: 0 10px 30px rgba(99,102,241,0.4),
                  0 0 20px rgba(99,102,241,0.5) inset;
      transition: 0.3s;
    }

    .logo:hover {
      transform: scale(1.05);
    }

    .btn-primary {
      background: var(--button);
      transition: 0.3s;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .btn-primary:hover {
      background: var(--button-hover);
      transform: translateY(-2px) scale(1.02);
      box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
    }

    .theme-toggle {
      background: var(--theme-btn);
      border: 1px solid var(--border);
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .theme-toggle:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    }

    .animate-fadeIn {
      animation: fadeIn 0.8s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .input-field {
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.15);
    }

    .input-field:focus {
      box-shadow: 0 0 0 2px var(--accent);
      transform: translateY(-2px);
    }

    .floating-shape {
      position: absolute;
      border-radius: 50%;
      opacity: 0.1;
      filter: blur(40px);
      z-index: -1;
    }

    .shape-1 {
      width: 300px;
      height: 300px;
      background: linear-gradient(135deg, #4f46e5, #10b981);
      top: 10%;
      left: 10%;
    }

    .shape-2 {
      width: 200px;
      height: 200px;
      background: linear-gradient(135deg, #f59e0b, #ef4444);
      bottom: 10%;
      right: 10%;
    }

    .shape-3 {
      width: 150px;
      height: 150px;
      background: linear-gradient(135deg, #8b5cf6, #06b6d4);
      top: 50%;
      right: 20%;
    }

    .logo-container {
      position: relative;
      display: inline-block;
    }

    .logo-glow {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      border-radius: 20px;
      background: var(--button);
      filter: blur(15px);
      opacity: 0.7;
      z-index: -1;
    }

    .logo-icon {
      font-size: 1.5rem;
    }

    .pulse {
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }

    .light-pattern {
      background-image: 
        radial-gradient(circle at 25% 25%, rgba(120, 119, 198, 0.1) 0%, transparent 55%),
        radial-gradient(circle at 75% 75%, rgba(255, 255, 255, 0.15) 0%, transparent 55%);
    }

    .dark-pattern {
      background-image: 
        radial-gradient(circle at 25% 25%, rgba(99, 102, 241, 0.1) 0%, transparent 55%),
        radial-gradient(circle at 75% 75%, rgba(30, 41, 59, 0.2) 0%, transparent 55%);
    }

    /* TAMBAHAN STYLE UNTUK TOMBOL MATA */
    .password-container {
      position: relative;
    }

    .toggle-password {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      color: var(--subtext);
      transition: color 0.3s ease;
      padding: 5px;
      z-index: 10;
    }

    .toggle-password:hover {
      color: var(--accent);
    }

    .password-container input {
      padding-right: 45px; /* Memberi ruang untuk tombol mata */
    }
  </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4 
  bg-cover bg-center bg-fixed 
  relative overflow-hidden">

  <!-- BACKGROUND SHAPES -->
  <div class="floating-shape shape-1"></div>
  <div class="floating-shape shape-2"></div>
  <div class="floating-shape shape-3"></div>

  <!-- BACKGROUND PATTERN -->
  <div class="absolute inset-0 opacity-30 pointer-events-none light-pattern" id="bg-pattern"></div>
  <div class="absolute inset-0 opacity-[0.03] pointer-events-none bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>

  <!-- TOGGLE THEME -->
  <button class="theme-toggle absolute top-5 right-5 px-4 py-3 rounded-xl
    text-sm font-medium z-10 flex items-center gap-2"
  onclick="toggleTheme()">
    <i class="fas fa-moon text-indigo-500"></i>
    <span id="theme-text" style="color:var(--text)">Mode Gelap</span>
  </button>

  <main class="glass-card p-10 rounded-3xl shadow-2xl w-full max-w-md animate-fadeIn relative z-10">

    <!-- BRAND -->
    <div class="flex flex-col items-center mb-8">
      <div class="logo-container mb-4">
        <div class="logo-glow"></div>
        <div class="logo w-20 h-20 rounded-2xl flex justify-center items-center
          text-white text-2xl font-bold shadow-xl pulse">
          <i class="fas fa-shopping-basket logo-icon"></i>
        </div>
      </div>

      <div class="text-center">
        <h1 class="text-2xl font-bold" style="color:var(--text)">JIMBO MART</h1>
        <p class="text-sm mt-2" style="color:var(--subtext)">Masuk untuk mengelola transaksi toko Anda</p>
      </div>
    </div>

    <!-- ALERT -->
    <?php if(session()->getFlashdata('error')): ?>
      <div class="p-4 rounded-xl mb-4 bg-red-50 border border-red-200 text-red-800 text-sm">
        <div class="flex items-start">
          <i class="fas fa-exclamation-triangle mr-3 mt-0.5 text-red-600 text-lg"></i>
          <div class="flex-1">
            <?= session()->getFlashdata('error') ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('success')): ?>
      <div class="p-4 rounded-xl mb-4 bg-green-50 border border-green-200 text-green-800 text-sm">
        <div class="flex items-start">
          <i class="fas fa-check-circle mr-3 mt-0.5 text-green-600"></i>
          <div class="flex-1">
            <?= session()->getFlashdata('success') ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- FORM -->
    <form action="<?= base_url('auth/loginProcess') ?>" method="post" class="space-y-5">

      <div>
        <label class="text-sm font-medium mb-2 block" style="color:var(--text)">
          <i class="fas fa-user mr-2"></i>Username
        </label>
        <input name="username" type="text"
          class="input-field mt-1 w-full p-4 rounded-xl border glass-card text-sm focus:outline-none"
          placeholder="Masukkan username" required style="color:var(--input-text)" />
      </div>

      <div>
        <label class="text-sm font-medium mb-2 block" style="color:var(--text)">
          <i class="fas fa-lock mr-2"></i>Password
        </label>
        <div class="password-container relative">
          <input name="password" type="password" id="passwordInput"
            class="input-field mt-1 w-full p-4 rounded-xl border glass-card text-sm focus:outline-none pr-12"
            placeholder="Masukkan password" required style="color:var(--input-text)" />
          <button type="button" class="toggle-password" id="togglePassword">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      <button class="btn-primary w-full p-4 rounded-xl text-white font-semibold shadow-lg mt-4">
        <i class="fas fa-sign-in-alt mr-2"></i>Login
      </button>

      <p class="text-center text-sm mt-6" style="color:var(--subtext)">
        Belum punya akun?
        <a href="<?= base_url('register') ?>" class="font-semibold" style="color:var(--accent)">Daftar di sini</a>
      </p>

    </form>
  </main>

  <script>
    let theme = localStorage.getItem("theme") || "light";
    document.documentElement.setAttribute("data-theme", theme);
    updateThemeText();

    function toggleTheme() {
      let current = document.documentElement.getAttribute("data-theme");
      let next = current === "light" ? "dark" : "light";
      document.documentElement.setAttribute("data-theme", next);
      localStorage.setItem("theme", next);
      updateThemeText();
      updateBackgroundPattern();
    }

    function updateThemeText() {
      let current = document.documentElement.getAttribute("data-theme");
      let themeText = document.getElementById("theme-text");
      let themeIcon = document.querySelector('.theme-toggle i');
      
      if (current === "light") {
        themeText.textContent = "Mode Gelap";
        themeIcon.className = "fas fa-moon text-indigo-500";
      } else {
        themeText.textContent = "Mode Terang";
        themeIcon.className = "fas fa-sun text-yellow-400";
      }
    }

    function updateBackgroundPattern() {
      let current = document.documentElement.getAttribute("data-theme");
      let bgPattern = document.getElementById("bg-pattern");
      
      if (current === "light") {
        bgPattern.className = "absolute inset-0 opacity-30 pointer-events-none light-pattern";
      } else {
        bgPattern.className = "absolute inset-0 opacity-30 pointer-events-none dark-pattern";
      }
    }

    // Initialize background pattern
    updateBackgroundPattern();

    // Add focus effect to input fields
    document.querySelectorAll('.input-field').forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.classList.add('opacity-100');
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.classList.remove('opacity-100');
      });
    });

    // TAMBAHAN: Fungsi untuk show/hide password
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('passwordInput');
    
    togglePassword.addEventListener('click', function() {
      // Toggle type attribute
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      
      // Toggle icon
      const icon = this.querySelector('i');
      if (type === 'password') {
        icon.className = 'fas fa-eye';
        icon.setAttribute('title', 'Tampilkan password');
      } else {
        icon.className = 'fas fa-eye-slash';
        icon.setAttribute('title', 'Sembunyikan password');
      }
    });

    // Tambahkan tooltip untuk tombol mata
    togglePassword.setAttribute('title', 'Tampilkan password');
    
    // Hapus tooltip saat tombol diklik (agar tidak mengganggu)
    togglePassword.addEventListener('click', function() {
      this.blur();
    });
  </script>

</body>
</html>