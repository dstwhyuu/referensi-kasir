<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php $title = $title ?? ''; ?>
  <title><?= $title ?> - JIMBO MART</title>
  <!-- TAILWIND -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- ICONS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <!-- STYLE GLASSMORPHISM DENGAN PERBAIKAN -->
  <style>
    :root {
      --radius: 20px;

      /* LIGHT THEME - DIPERBAIKI */
      --bg-light: linear-gradient(135deg, #eef1f8 0%, #f0f4f8 25%, #e6f0ff 50%, #f0f4f8 75%, #eef1f8 100%);
      --card-light: rgba(255, 255, 255, 0.9); /* Sedikit lebih solid */
      --border-light: rgba(148, 163, 184, 0.2); /* Border lebih jelas */
      --text-light: #0f172a; /* Warna teks gelap untuk kontras */
      --subtext-light: #475569;
      --button-light: linear-gradient(135deg, #4f46e5, #6366f1);
      --button-hover-light: linear-gradient(135deg, #6366f1, #4f46e5);
      --accent-light: #4f46e5;
      --theme-btn-light: rgba(255, 255, 255, 0.9);

      /* DARK THEME */
      --bg-dark: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
      --card-dark: rgba(30, 41, 59, 0.9);
      --border-dark: rgba(148, 163, 184, 0.25);
      --text-dark: #f1f5f9;
      --subtext-dark: #cbd5e1;
      --button-dark: linear-gradient(135deg, #6366f1, #4f46e5);
      --button-hover-dark: linear-gradient(135deg, #4f46e5, #6366f1);
      --accent-dark: #a5b4fc;
      --theme-btn-dark: rgba(30, 41, 59, 0.9);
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
    }

    body {
      background: var(--bg);
      transition: 0.4s ease;
      font-family: 'Inter', sans-serif;
      color: var(--text);
      min-height: 100vh;
    }

    /* Glassmorphism Components */
    .glass-card {
      background: var(--card);
      border: 1px solid var(--border);
      backdrop-filter: blur(18px);
      transition: 0.3s;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    .stat-card {
      background: var(--card);
      border: 1px solid var(--border);
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .table-glass {
      background: var(--card);
      border: 1px solid var(--border);
      backdrop-filter: blur(10px);
    }

    .table-glass th {
      background: rgba(99, 102, 241, 0.1);
      color: var(--text);
      border-bottom: 1px solid var(--border);
    }

    .table-glass td {
      border-bottom: 1px solid var(--border);
      color: var(--text);
    }

    .table-glass tr:hover {
      background: rgba(99, 102, 241, 0.05);
    }

    /* Sidebar Glassmorphism */
    .sidebar {
      background: var(--card);
      border-right: 1px solid var(--border);
      backdrop-filter: blur(15px);
    }

    .nav-link {
      color: var(--text);
      transition: all 0.3s ease;
    }

    .nav-link:hover {
      background: rgba(99, 102, 241, 0.1);
      color: var(--accent);
    }

    .nav-link.active {
      background: var(--button);
      color: white;
    }

    /* Buttons */
    .btn-primary {
      background: var(--button);
      color: white;
      transition: 0.3s;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .btn-primary:hover {
      background: var(--button-hover);
      transform: translateY(-2px) scale(1.02);
      box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
    }

    .btn-danger {
      background: linear-gradient(135deg, #ef4444, #dc2626);
      color: white;
      transition: 0.3s;
      box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
    }

    .btn-danger:hover {
      background: linear-gradient(135deg, #dc2626, #ef4444);
      transform: translateY(-2px) scale(1.02);
      box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
    }

    .btn-success {
      background: linear-gradient(135deg, #10b981, #059669);
      color: white;
      transition: 0.3s;
      box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }

    .btn-success:hover {
      background: linear-gradient(135deg, #059669, #10b981);
      transform: translateY(-2px) scale(1.02);
      box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
    }

    .btn-warning {
      background: linear-gradient(135deg, #f59e0b, #d97706);
      color: white;
      transition: 0.3s;
      box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    }

    .btn-warning:hover {
      background: linear-gradient(135deg, #d97706, #f59e0b);
      transform: translateY(-2px) scale(1.02);
      box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
    }

    .theme-toggle {
      background: var(--theme-btn);
      border: 1px solid var(--border);
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      color: var(--text);
    }

    .theme-toggle:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    }

    /* Badges */
    .badge {
      background: rgba(99, 102, 241, 0.1);
      color: var(--accent);
      border: 1px solid var(--border);
      backdrop-filter: blur(5px);
    }

    .badge-success {
      background: rgba(16, 185, 129, 0.1);
      color: #10b981;
      border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .badge-danger {
      background: rgba(239, 68, 68, 0.1);
      color: #ef4444;
      border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .badge-warning {
      background: rgba(245, 158, 11, 0.1);
      color: #f59e0b;
      border: 1px solid rgba(245, 158, 11, 0.3);
    }

    /* Header Glassmorphism - DIPERBAIKI */
    .sticky-header {
      backdrop-filter: blur(8px);
      background: var(--card);
      border-bottom: 1px solid var(--border);
    }

    /* Floating Shapes Background */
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

    /* Background Patterns */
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

    /* Scrollbar */
    .sidebar-scrollbar::-webkit-scrollbar {
      width: 4px;
    }
    .sidebar-scrollbar::-webkit-scrollbar-track {
      background: rgba(255, 255, 255, 0.1);
    }
    .sidebar-scrollbar::-webkit-scrollbar-thumb {
      background: rgba(255, 255, 255, 0.3);
      border-radius: 2px;
    }
    
    .content-scrollbar::-webkit-scrollbar {
      width: 6px;
    }
    .content-scrollbar::-webkit-scrollbar-track {
      background: rgba(0, 0, 0, 0.1);
      border-radius: 3px;
    }
    .content-scrollbar::-webkit-scrollbar-thumb {
      background: rgba(99, 102, 241, 0.3);
      border-radius: 3px;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    
    @keyframes slideIn {
      from { 
        opacity: 0;
        transform: translateY(-20px) scale(0.95);
      }
      to { 
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }
    
    html {
      scroll-behavior: smooth;
    }

    /* Modal Glassmorphism */
    .modal-backdrop {
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(5px);
    }

    .modal-content {
      background: var(--card);
      border: 1px solid var(--border);
      backdrop-filter: blur(15px);
    }

    /* Input Fields */
    .input-field {
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.15);
      color: var(--text);
      border: 1px solid var(--border);
    }

    .input-field:focus {
      box-shadow: 0 0 0 2px var(--accent);
      transform: translateY(-2px);
      outline: none;
    }

    /* Animations */
    .animate-fadeIn {
      animation: fadeIn 0.8s ease-out;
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

    /* Clock Widget Glassmorphism - DIPERBAIKI */
    .clock-widget {
      background: var(--card);
      border: 1px solid var(--border);
      backdrop-filter: blur(10px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      color: var(--text); /* Teks akan menyesuaikan tema */
    }

    /* Shift Badge Glassmorphism - DIPERBAIKI */
    .shift-badge {
      background: var(--card);
      border: 1px solid var(--border);
      backdrop-filter: blur(5px);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      color: var(--text); /* Teks akan menyesuaikan tema */
    }

    /* Khusus untuk shift badge agar tetap kuning */
    .shift-badge.shift-yellow {
      background: rgba(245, 158, 11, 0.1);
      color: #f59e0b;
      border: 1px solid rgba(245, 158, 11, 0.3);
    }

    /* Perbaikan teks putih di mode terang */
    .text-adaptive {
      color: var(--text) !important;
    }
    
    .text-subtle {
      color: var(--subtext) !important;
    }

    /* Pulse animation */
    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.5; }
    }
    
    .animate-pulse {
      animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
  </style>
</head>

<body class="relative overflow-hidden min-h-screen">
  <!-- BACKGROUND SHAPES -->
  <div class="floating-shape shape-1"></div>
  <div class="floating-shape shape-2"></div>
  <div class="floating-shape shape-3"></div>

  <!-- BACKGROUND PATTERN -->
  <div class="absolute inset-0 opacity-30 pointer-events-none light-pattern" id="bg-pattern"></div>
  <div class="absolute inset-0 opacity-[0.03] pointer-events-none bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>

  <!-- Wrapper -->
  <div class="flex h-screen relative z-10">
    <!-- Sidebar -->
    <aside class="sidebar w-64 text-white flex flex-col fixed left-0 top-0 bottom-0 z-30">
      <!-- Sidebar Header -->
      <div class="p-5 border-b" style="border-color:var(--border)">
        <div class="flex items-center gap-3">
          <div class="logo w-10 h-10 rounded-lg flex items-center justify-center">
            <i class="fas fa-store text-white"></i>
          </div>
          <div>
            <h1 class="font-bold text-lg text-adaptive">JIMBO MART</h1>
            <p class="text-xs text-subtle">Kasir Panel</p>
          </div>
        </div>
      </div>
      
      <!-- Sidebar Menu -->
      <div class="flex-1 overflow-y-auto sidebar-scrollbar p-4">
        <nav class="space-y-1">
          <!-- Dashboard -->
          <a href="<?= base_url('kasir/dashboard') ?>" 
             class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 <?= current_url() == base_url('kasir/dashboard') ? 'active' : 'hover:pl-5' ?>">
            <i class="fas fa-tachometer-alt w-5 text-center"></i>
            <span>Dashboard</span>
          </a>
          
          <!-- Transaksi -->
          <a href="<?= base_url('kasir/transaksi') ?>" 
             class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 <?= strpos(current_url(), 'transaksi') !== false && strpos(current_url(), 'riwayat-transaksi') === false ? 'active' : 'hover:pl-5' ?>">
            <i class="fas fa-shopping-cart w-5 text-center"></i>
            <span>Transaksi</span>
          </a>
          
          <!-- Riwayat Transaksi -->
          <a href="<?= base_url('kasir/riwayat-transaksi') ?>" 
             class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 <?= strpos(current_url(), 'riwayat-transaksi') !== false ? 'active' : 'hover:pl-5' ?>">
            <i class="fas fa-history w-5 text-center"></i>
            <span>Riwayat Transaksi</span>
          </a>
          
          <!-- Logout -->
          <div class="pt-6 mt-4 border-t" style="border-color:var(--border)">
            <a href="<?= base_url('logout') ?>" 
               class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:pl-5 transition-all duration-200 text-red-500 hover:bg-red-600/30">
              <i class="fas fa-sign-out-alt w-5 text-center"></i>
              <span>Logout</span>
            </a>
          </div>
        </nav>
      </div>
      
      <!-- Sidebar Footer -->
      <div class="p-4 border-t text-xs" style="border-color:var(--border);">
        <p class="text-subtle">Kasir Panel</p>
        <!-- Theme Toggle -->
        <button onclick="toggleTheme()" class="theme-toggle w-full mt-2 p-2 rounded-lg flex items-center justify-center gap-2">
          <i class="fas fa-moon text-indigo-500" id="theme-icon"></i>
          <span id="theme-text">Mode Gelap</span>
        </button>
      </div>
    </aside>
    
    <!-- Main Content Area -->
    <div class="flex-1 ml-64 flex flex-col">
      <!-- STICKY HEADER - DIPERBAIKI SEPERTI DI ADMIN -->
      <header class="sticky top-0 z-20 sticky-header border-b">
        <div class="px-6 py-4">
          <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
            <!-- Title - Sama seperti admin -->
            <div>
              <h1 class="text-xl font-bold text-adaptive"><?= $title ?></h1>
              <p class="text-sm mt-1 flex items-center text-subtle">
                <i class="fas fa-user-circle text-blue-500 mr-2"></i>
                <span>Halo, <span class="font-semibold text-adaptive"><?= session()->get('nama_lengkap') ?></span>
                (<span style="color:var(--accent)">Kasir - Shift <?= session()->get('shift') ?> (<?= session()->get('shift') == '1' ? '07:00-15:00' : '15:00-23:00' ?>)</span>)
              </p>
            </div>
            
            <div class="flex items-center gap-4">
              <!-- JAM REAL-TIME DESKTOP -->
              <div class="text-sm hidden sm:block" style="color:var(--subtext)">
                <i class="fas fa-clock mr-2"></i>
                <span id="real-time-desktop"><?= date('d F Y, H:i:s') ?></span>
              </div>

              <!-- JAM REAL-TIME MOBILE -->
              <div class="text-sm sm:hidden" style="color:var(--subtext)">
                <i class="fas fa-clock"></i>
                <span id="real-time-mobile"><?= date('d/m/Y H:i') ?></span>
              </div>

              <!-- Mobile Menu Toggle -->
              <button id="mobileMenuToggle" class="sm:hidden" style="color:var(--text)">
                <i class="fas fa-ellipsis-v"></i>
              </button>
            </div>
          </div>
        </div>
      </header>
      
      <!-- Content Area dengan scroll sendiri -->
      <main class="flex-1 overflow-y-auto content-scrollbar">
        <div class="p-6 animate-fadeIn">
          <?= $this->renderSection('content') ?>
        </div>
      </main>
    </div>
  </div>

  <!-- Confirm Modal (Sama dengan Admin) -->
  <div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 modal-backdrop" style="display:none">
    <div class="flex items-center justify-center min-h-screen px-4">
      <div class="modal-content rounded-lg shadow-xl max-w-md w-full mx-auto overflow-hidden animate-slideIn">
      <!-- Modal Header -->
      <div class="p-4" style="background:var(--button); color:white">
        <div class="flex items-center gap-3">
          <i class="fas fa-exclamation-triangle text-xl"></i>
          <h3 class="text-lg font-bold">Konfirmasi Hapus</h3>
        </div>
      </div>
      
      <!-- Modal Body -->
      <div class="p-5">
        <p id="confirmMessage" class="text-adaptive"></p>
      </div>
      
      <!-- Modal Footer -->
      <div class="border-t p-4 flex justify-end gap-3" style="border-color:var(--border)">
        <button onclick="hideConfirm()" 
                class="px-4 py-2 border rounded-md transition"
                style="border-color:var(--border);" 
                class="text-adaptive">
          Batal
        </button>
        <button onclick="confirmAction()" 
                class="px-4 py-2 btn-danger text-white rounded-md">
          Ya, Hapus
        </button>
      </div>
    </div>
  </div>

  <!-- Back to Top Button -->
  <button id="backToTop" 
          class="fixed bottom-6 right-6 p-3 rounded-full shadow-lg transition-all duration-300 opacity-0 invisible z-40 btn-primary">
    <i class="fas fa-arrow-up"></i>
  </button>

  <!-- Server Time untuk Clock Accuracy -->
  <script>
    // Get server time for accurate clock
    const serverTime = new Date('<?= date('Y-m-d H:i:s') ?>');
    const clientTime = new Date();
    const timeOffset = serverTime.getTime() - clientTime.getTime();
  </script>

  <!-- JavaScript untuk Theme Toggle & Fitur Kasir -->
  <script>
    // Fungsi tema global
    function initializeTheme() {
      let theme = localStorage.getItem("theme") || "light";
      document.documentElement.setAttribute("data-theme", theme);
      updateThemeText();
      updateBackgroundPattern();
      updateClockColors();
    }

    function toggleTheme() {
      let current = document.documentElement.getAttribute("data-theme");
      let next = current === "light" ? "dark" : "light";
      document.documentElement.setAttribute("data-theme", next);
      localStorage.setItem("theme", next);
      updateThemeText();
      updateBackgroundPattern();
      updateClockColors();
    }

    function updateThemeText() {
      let current = document.documentElement.getAttribute("data-theme");
      let themeText = document.getElementById("theme-text");
      let themeIcon = document.getElementById("theme-icon");
      
      if (themeText && themeIcon) {
        if (current === "light") {
          themeText.textContent = "Mode Gelap";
          themeIcon.className = "fas fa-moon text-indigo-500";
        } else {
          themeText.textContent = "Mode Terang";
          themeIcon.className = "fas fa-sun text-yellow-400";
        }
      }
    }

    function updateBackgroundPattern() {
      let current = document.documentElement.getAttribute("data-theme");
      let bgPattern = document.getElementById("bg-pattern");
      
      if (bgPattern) {
        if (current === "light") {
          bgPattern.className = "absolute inset-0 opacity-30 pointer-events-none light-pattern";
        } else {
          bgPattern.className = "absolute inset-0 opacity-30 pointer-events-none dark-pattern";
        }
      }
    }

    function updateClockColors() {
      // Fungsi ini memastikan clock widget selalu terlihat
      const clockWidget = document.querySelector('.clock-widget');
      if (clockWidget) {
        const isDark = document.documentElement.getAttribute("data-theme") === "dark";
        
        // Di mode terang, buat border lebih jelas
        if (!isDark) {
          clockWidget.style.borderColor = 'rgba(148, 163, 184, 0.3)';
          clockWidget.style.boxShadow = '0 10px 25px rgba(0, 0, 0, 0.08)';
        } else {
          clockWidget.style.borderColor = '';
          clockWidget.style.boxShadow = '';
        }
      }
    }

    // ========== FUNGSI JAM REAL-TIME ==========
    function updateRealTime() {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false // Format 24 jam
        };

        // Format untuk tampilan desktop
        const desktopTime = now.toLocaleDateString('id-ID', options);
        const desktopElement = document.getElementById('real-time-desktop');
        if (desktopElement) {
            desktopElement.textContent = desktopTime;
        }

        // Format untuk tampilan mobile (lebih singkat)
        const mobileDate = now.toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' });
        const mobileTime = now.toLocaleTimeString('id-ID', { hour12: false, hour: '2-digit', minute: '2-digit' });
        const mobileElement = document.getElementById('real-time-mobile');
        if (mobileElement) {
            mobileElement.textContent = `${mobileDate} ${mobileTime}`;
        }
    }

    // Jalankan fungsi saat halaman dimuat dan perbarui setiap detik
    function startRealTimeClock() {
        updateRealTime(); // Tampilkan segera
        setInterval(updateRealTime, 1000); // Perbarui setiap detik
    }

    // Initialize tema saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
      initializeTheme();
      startRealTimeClock(); // Mulai jam real-time
    });

    // Live Clock Function untuk Header Kasir - DIPERBAIKI UNTUK AKURASI
    function updateLiveClock() {
      // Use server time with offset for accuracy
      const now = new Date(Date.now() + timeOffset);

      // Set timezone to Bali (UTC+8) - Asia/Makassar
      const options = {
        timeZone: 'Asia/Makassar',
        hour12: false,
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
      };

      const timeString = now.toLocaleTimeString('id-ID', options);

      // Update live clock in header
      const clockElement = document.getElementById('live-clock');
      if (clockElement) {
        clockElement.textContent = timeString;
      }
    }

    // Update clock immediately and every second
    updateLiveClock();
    setInterval(updateLiveClock, 1000);

    // Auto logout jika shift berakhir (fitur kasir)
    function checkShiftStatus() {
      const currentHour = new Date().getHours();
      const userShift = <?= session()->get('shift') ?? 0 ?>;
      
      let inShift = false;
      if (userShift == 1) {
        inShift = (currentHour >= 7 && currentHour < 15);
      } else if (userShift == 2) {
        inShift = (currentHour >= 15 && currentHour < 23);
      }
      
      if (!inShift && userShift !== 0) {
        Swal.fire({
          title: 'Shift Berakhir!',
          text: 'Shift Anda telah berakhir. Anda akan di-logout secara otomatis.',
          icon: 'warning',
          showCancelButton: false,
          confirmButtonText: 'OK',
          allowOutsideClick: false,
          allowEscapeKey: false,
          background: 'var(--card)',
          color: 'var(--text)'
        }).then(() => {
          window.location.href = '<?= base_url('logout') ?>';
        });
      }
    }

    // Cek status shift setiap 5 menit
    setInterval(checkShiftStatus, 300000); // 5 menit

    // Confirm Delete Functions
    let currentConfirmCallback = null;

    function confirmDelete(message, callback) {
      const modal = document.getElementById('confirmModal');
      const messageEl = document.getElementById('confirmMessage');
      
      messageEl.textContent = message || 'Apakah Anda yakin ingin menghapus data ini?';
      currentConfirmCallback = callback;
      modal.style.display = 'flex';
      document.body.style.overflow = 'hidden';
    }

    function hideConfirm() {
      const modal = document.getElementById('confirmModal');
      modal.style.display = 'none';
      currentConfirmCallback = null;
      document.body.style.overflow = '';
    }

    function confirmAction() {
      if (currentConfirmCallback) currentConfirmCallback();
      hideConfirm();
    }

    // Close modal on outside click
    document.getElementById('confirmModal').addEventListener('click', function(e) {
      if (e.target === this) hideConfirm();
    });

    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') hideConfirm();
    });

    // SweetAlert2 Confirm untuk Kasir
    function kasirConfirmDelete(message, callback) {
      Swal.fire({
        title: 'Konfirmasi Hapus',
        text: message || 'Apakah Anda yakin ingin menghapus data ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        background: 'var(--card)',
        color: 'var(--text)'
      }).then((result) => {
        if (result.isConfirmed && typeof callback === 'function') {
          callback();
        }
      });
    }

    // Back to Top Button
    const backToTopButton = document.getElementById('backToTop');
    
    window.addEventListener('scroll', function() {
      if (window.scrollY > 300) {
        backToTopButton.classList.remove('opacity-0', 'invisible');
        backToTopButton.classList.add('opacity-100', 'visible');
      } else {
        backToTopButton.classList.remove('opacity-100', 'visible');
        backToTopButton.classList.add('opacity-0', 'invisible');
      }
      
      // Add shadow to sticky header on scroll
      const header = document.querySelector('header');
      if (window.scrollY > 10) {
        header.classList.add('shadow-md');
      } else {
        header.classList.remove('shadow-md');
      }
    });
    
    backToTopButton.addEventListener('click', function() {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });

    // Mobile menu toggle
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    if (mobileMenuToggle) {
      mobileMenuToggle.addEventListener('click', function() {
        const sidebar = document.querySelector('.sidebar');
        sidebar.classList.toggle('hidden');
      });
    }

    // Auto-hide scrollbars for better UX
    document.addEventListener('DOMContentLoaded', function() {
      const header = document.querySelector('header');
      if (window.scrollY > 10) {
        header.classList.add('shadow-md');
      }
      
      // Improve touch scrolling on mobile
      const style = document.createElement('style');
      style.textContent = `
        @media (max-width: 640px) {
          .content-scrollbar {
            -webkit-overflow-scrolling: touch;
          }
          .ml-64 {
            margin-left: 0 !important;
          }
          .sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
          }
          .sidebar.show {
            transform: translateX(0);
          }
        }
      `;
      document.head.appendChild(style);
      
      // Initial shift check
      checkShiftStatus();
      
      // Apply clock color updates
      updateClockColors();
    });
  </script>
  <?= $this->renderSection('script') ?>
</body>
</html>