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
  
  <!-- SWEETALERT2 (Tetap diinclude untuk halaman lain) -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
  
  <!-- DATATABLES -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  
  <!-- STYLE GLASSMORPHISM -->
  <style>
    :root {
      --radius: 20px;

      /* LIGHT THEME */
      --bg-light: linear-gradient(135deg, #eef1f8 0%, #f0f4f8 25%, #e6f0ff 50%, #f0f4f8 75%, #eef1f8 100%);
      --card-light: rgba(255, 255, 255, 0.85);
      --border-light: rgba(148, 163, 184, 0.2);
      --text-light: #0f172a;
      --subtext-light: #475569;
      --button-light: linear-gradient(135deg, #4f46e5, #6366f1);
      --button-hover-light: linear-gradient(135deg, #6366f1, #4f46e5);
      --accent-light: #818cf8;
      --theme-btn-light: rgba(255, 255, 255, 0.9);
      --sidebar-text-light: #1e293b;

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
      --sidebar-text-dark: #f1f5f9;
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
      --sidebar-text: var(--sidebar-text-light);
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
      --sidebar-text: var(--sidebar-text-dark);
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
      color: var(--sidebar-text);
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
      transition: 0.3s;
      box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }

    .btn-success:hover {
      background: linear-gradient(135deg, #059669, #10b981);
      transform: translateY(-2px) scale(1.02);
      box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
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

    /* Header Glassmorphism */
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

    /* ========== SUB-MENU STYLING ========== */
    #supplier-submenu {
      max-height: 0;
      opacity: 0;
      overflow: hidden;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    #supplier-submenu.open {
      max-height: 400px !important;
      opacity: 1 !important;
    }

    .submenu-link {
      position: relative;
      padding-left: 3rem;
      padding-right: 1rem;
      font-size: 0.875rem;
      transition: all 0.3s ease;
      color: var(--sidebar-text) !important;
      border-radius: 0.5rem;
      margin-bottom: 0.125rem;
    }

    .submenu-link:hover {
      background: rgba(99, 102, 241, 0.15);
      color: var(--accent) !important;
      padding-left: 3.5rem;
    }

    .submenu-link.active {
      background: rgba(99, 102, 241, 0.2);
      color: var(--accent) !important;
      font-weight: 500;
      border-left: 3px solid var(--accent);
    }

    .submenu-link::before {
      content: "";
      position: absolute;
      left: 1.5rem;
      top: 50%;
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: var(--accent);
      transform: translateY(-50%);
      opacity: 0.7;
      transition: all 0.3s ease;
    }

    .submenu-link:hover::before {
      opacity: 1;
      transform: translateY(-50%) scale(1.2);
    }

    .fa-chevron-down {
      transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .chevron-rotate {
      transform: rotate(180deg) !important;
    }

    @media (min-width: 768px) {
      #supplier-menu:hover #supplier-submenu {
        max-height: 400px !important;
        opacity: 1 !important;
      }
      
      #supplier-menu:hover .fa-chevron-down {
        transform: rotate(180deg);
      }
    }

    .supplier-active #supplier-submenu {
      max-height: 400px !important;
      opacity: 1 !important;
    }

    .supplier-active .fa-chevron-down {
      transform: rotate(180deg) !important;
    }

    /* ========== PERBAIKAN WARNA SIDEBAR ========== */
    .sidebar h1, .sidebar h2, .sidebar h3, .sidebar h4, .sidebar p, .sidebar span {
      color: var(--sidebar-text) !important;
    }

    .sidebar footer {
      color: var(--sidebar-text) !important;
    }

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
      animation: fadeIn 0.3s ease-out;
    }

    .modal-content {
      background: var(--card);
      border: 1px solid var(--border);
      backdrop-filter: blur(15px);
      animation: slideIn 0.3s ease-out;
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

    /* Perbaikan warna teks JIMBO MART */
    .sidebar .font-bold.text-lg {
      color: var(--sidebar-text) !important;
      font-weight: 700;
    }

    .sidebar .text-xs {
      color: var(--sidebar-text) !important;
      opacity: 0.8;
    }

    /* ========== SWEETALERT2 THEME CUSTOMIZATION ========== */
    .swal2-popup {
      background: var(--card) !important;
      border: 1px solid var(--border) !important;
      backdrop-filter: blur(10px) !important;
      color: var(--text) !important;
    }
    
    .swal2-title {
      color: var(--text) !important;
    }
    
    .swal2-content {
      color: var(--subtext) !important;
    }
    
    .swal2-confirm {
      background: linear-gradient(135deg, #10b981, #059669) !important;
      border: none !important;
    }
    
    .swal2-cancel {
      background: var(--input-bg) !important;
      color: var(--text) !important;
      border: 1px solid var(--border) !important;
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
    <aside class="sidebar w-64 flex flex-col fixed left-0 top-0 bottom-0 z-30">
      <!-- Sidebar Header -->
      <div class="p-5 border-b" style="border-color:var(--border)">
        <div class="flex items-center gap-3">
          <div class="logo w-10 h-10 rounded-lg flex items-center justify-center">
            <i class="fas fa-store text-white"></i>
          </div>
          <div>
            <h1 class="font-bold text-lg">JIMBO MART</h1>
            <p class="text-xs">Admin Panel</p>
          </div>
        </div>
      </div>
      
      <!-- Sidebar Menu -->
      <div class="flex-1 overflow-y-auto sidebar-scrollbar p-4">
        <nav class="space-y-1">
          <!-- Dashboard -->
          <a href="<?= base_url('admin/dashboard') ?>" 
             class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 <?= current_url() == base_url('admin/dashboard') ? 'active' : 'hover:pl-5' ?>">
            <i class="fas fa-tachometer-alt w-5 text-center"></i>
            <span>Dashboard</span>
          </a>
          
          <!-- Data Kasir -->
          <a href="<?= base_url('admin/kasir') ?>" 
             class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 <?= strpos(current_url(), '/kasir') !== false ? 'active' : 'hover:pl-5' ?>">
            <i class="fas fa-users w-5 text-center"></i>
            <span>Data Kasir</span>
          </a>
          
          <!-- Jenis Produk -->
          <a href="<?= base_url('admin/jenis-produk') ?>" 
             class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 <?= strpos(current_url(), '/jenis-produk') !== false ? 'active' : 'hover:pl-5' ?>">
            <i class="fas fa-boxes w-5 text-center"></i>
            <span>Jenis Produk</span>
          </a>
          
          <!-- Data Produk -->
          <a href="<?= base_url('admin/produk') ?>" 
             class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 <?= strpos(current_url(), '/produk') !== false && strpos(current_url(), 'jenis-produk') === false ? 'active' : 'hover:pl-5' ?>">
            <i class="fas fa-tags w-5 text-center"></i>
            <span>Data Produk</span>
          </a>
          
          <!-- ==================== MENU SUPPLIER DENGAN SUB-MENU ==================== -->
          <div class="relative" id="supplier-menu">
            <!-- Main Supplier Menu Item -->
            <a href="javascript:void(0)" 
               onclick="toggleSupplierMenu()"
               class="nav-link flex items-center justify-between px-4 py-3 rounded-lg transition-all duration-200 
                      <?= strpos(current_url(), '/supplier') !== false ? 'bg-indigo-500/20' : '' ?>"
               id="supplier-main-link">
              <div class="flex items-center gap-3">
                <i class="fas fa-truck w-5 text-center"></i>
                <span>Supplier</span>
              </div>
              <i class="fas fa-chevron-down text-xs" id="supplier-chevron"></i>
            </a>
            
            <!-- Dropdown Sub-menu - TAMBAHKAN 2 MENU BARU -->
            <div class="ml-6 mt-1 space-y-1" 
                 id="supplier-submenu">
              
              <!-- Data Supplier -->
              <a href="<?= base_url('admin/supplier') ?>" 
                 class="submenu-link flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-200
                        <?= current_url() == base_url('admin/supplier') ? 'active' : '' ?>">
                <i class="fas fa-list w-4 text-center"></i>
                <span>Data Supplier</span>
              </a>
              
              <!-- Buat Pesanan -->
              <a href="<?= base_url('admin/supplier/pesanan-baru') ?>" 
                 class="submenu-link flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-200
                        <?= strpos(current_url(), '/pesanan-baru') !== false ? 'active' : '' ?>">
                <i class="fas fa-shopping-cart w-4 text-center"></i>
                <span>Buat Pesanan</span>
              </a>
              
              <!-- Penerimaan Barang -->
              <a href="<?= base_url('admin/supplier/penerimaan-barang') ?>" 
                 class="submenu-link flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-200
                        <?= strpos(current_url(), '/penerimaan-barang') !== false ? 'active' : '' ?>">
                <i class="fas fa-truck-loading w-4 text-center"></i>
                <span>Penerimaan Barang</span>
              </a>
              
            </div>
          </div>
          <!-- ======================================================================== -->
          
          <!-- Laporan Keuangan -->
          <a href="<?= base_url('admin/laporan') ?>" 
             class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 <?= strpos(current_url(), '/laporan') !== false ? 'active' : 'hover:pl-5' ?>">
            <i class="fas fa-chart-line w-5 text-center"></i>
            <span>Laporan Keuangan</span>
          </a>
          
          <!-- Riwayat Transaksi -->
          <a href="<?= base_url('admin/riwayat-transaksi') ?>" 
             class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 <?= strpos(current_url(), '/riwayat-transaksi') !== false ? 'active' : 'hover:pl-5' ?>">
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
      <div class="p-4 border-t text-xs" style="border-color:var(--border)">
        <p class="mb-2">JIMBO MART</p>
        <!-- Theme Toggle -->
        <button onclick="toggleTheme()" class="theme-toggle w-full p-2 rounded-lg flex items-center justify-center gap-2">
          <i class="fas fa-moon text-indigo-500"></i>
          <span id="theme-text">Mode Gelap</span>
        </button>
      </div>
    </aside>
    
    <!-- Main Content Area -->
    <div class="flex-1 ml-64 flex flex-col">
      <!-- STICKY HEADER -->
      <header class="sticky top-0 z-20 sticky-header border-b">
        <div class="px-6 py-4">
          <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
            <div>
              <h1 class="text-xl font-bold"><?= $title ?></h1>
              <p class="text-sm mt-1 flex items-center" style="color:var(--subtext)">
                <i class="fas fa-user-circle text-blue-500 mr-2"></i>
                <span>Halo, <span class="font-semibold"><?= session()->get('nama_lengkap') ?></span> 
                (<span style="color:var(--accent)"><?= ucfirst(session()->get('level')) ?></span>)</span>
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
      
      <!-- Content Area -->
      <main class="flex-1 overflow-y-auto content-scrollbar">
        <div class="p-6 animate-fadeIn">
          <?= $this->renderSection('content') ?>
        </div>
      </main>
    </div>
  </div>

  <!-- MODAL CUSTOM UNTUK KONFIRMASI HAPUS (UNIVERSAL) -->
  <div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 modal-backdrop" style="display:none">
    <div class="flex items-center justify-center min-h-screen px-4">
      <div class="modal-content rounded-xl shadow-xl max-w-md w-full mx-auto overflow-hidden animate-slideIn">
      <!-- Modal Header -->
      <div class="p-6" style="background:linear-gradient(135deg, #ef4444, #dc2626); color:white; border-bottom: 1px solid rgba(255,255,255,0.1)">
        <div class="flex items-center gap-4">
          <div class="p-3 rounded-full bg-white/20">
            <i class="fas fa-exclamation-triangle text-xl"></i>
          </div>
          <div>
            <h3 class="text-xl font-bold">Konfirmasi Hapus</h3>
            <p class="text-sm opacity-90 mt-1">Tindakan ini tidak dapat dibatalkan</p>
          </div>
        </div>
      </div>
      
      <!-- Modal Body -->
      <div class="p-6" style="background:var(--card);">
        <div class="flex items-start gap-4 mb-4">
          <div class="p-3 rounded-lg" style="background:rgba(239, 68, 68, 0.1)">
            <i class="fas fa-trash text-lg" style="color:#ef4444"></i>
          </div>
          <div>
            <p id="confirmMessage" class="font-medium" style="color:var(--text)"></p>
            <p class="text-sm mt-2" style="color:var(--subtext)">
              Data yang dihapus akan hilang secara permanen dari sistem.
              Pastikan data tidak memiliki hubungan dengan transaksi lain sebelum menghapus.
            </p>
          </div>
        </div>
        
        <div class="mt-6 p-4 rounded-lg" style="background:rgba(239, 68, 68, 0.05); border:1px solid rgba(239, 68, 68, 0.2)">
          <div class="flex items-center gap-3">
            <i class="fas fa-exclamation-circle" style="color:#ef4444"></i>
            <p class="text-sm" style="color:var(--text)">
              <span class="font-semibold">Perhatian:</span> Data tidak dapat dikembalikan setelah dihapus
            </p>
          </div>
        </div>
      </div>
      
      <!-- Modal Footer -->
      <div class="border-t p-6 flex justify-end gap-3" style="background:var(--card); border-color:var(--border)">
        <button onclick="hideConfirm()" 
                class="px-5 py-2.5 rounded-lg font-medium transition border"
                style="border-color:var(--border); color:var(--text); background:var(--input-bg); min-width: 100px;">
          Batal
        </button>
        <button onclick="confirmAction()" 
                class="px-5 py-2.5 rounded-lg font-medium transition btn-danger min-width: 100px;">
          Ya, Hapus
        </button>
      </div>
    </div>
  </div>

  <!-- Back to Top Button -->
  <button id="backToTop" 
          class="fixed bottom-6 right-6 p-3 rounded-full shadow-lg transition-all duration-300 opacity-0 invisible z-40 btn-primary">
    <i class="fas fa-arrow-up text-white"></i>
  </button>

  <!-- JavaScript -->
  <script>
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

    // ========== FUNGSI TEMA GLOBAL ==========
    function initializeTheme() {
      let theme = localStorage.getItem("theme") || "light";
      document.documentElement.setAttribute("data-theme", theme);
      updateThemeText();
      updateBackgroundPattern();
    }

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

    // ========== SUPPLIER SUB-MENU FUNCTIONALITY ==========
    function toggleSupplierMenu() {
      const submenu = document.getElementById('supplier-submenu');
      const chevron = document.getElementById('supplier-chevron');
      const isOpen = submenu.classList.contains('open');
      
      if (isOpen) {
        // Close submenu
        submenu.classList.remove('open');
        chevron.classList.remove('chevron-rotate');
        // Untuk animasi CSS
        submenu.style.maxHeight = '0';
        submenu.style.opacity = '0';
      } else {
        // Open submenu
        submenu.classList.add('open');
        chevron.classList.add('chevron-rotate');
        // Untuk animasi CSS
        submenu.style.maxHeight = submenu.scrollHeight + 'px';
        submenu.style.opacity = '1';
      }
    }

    // Auto open supplier submenu jika di halaman supplier
    function autoOpenSupplierMenu() {
      const currentURL = window.location.href;
      const submenu = document.getElementById('supplier-submenu');
      const chevron = document.getElementById('supplier-chevron');
      const supplierMenu = document.getElementById('supplier-menu');
      
      if (currentURL.includes('/supplier')) {
        // Buka submenu
        submenu.classList.add('open');
        chevron.classList.add('chevron-rotate');
        supplierMenu.classList.add('supplier-active');
        
        // Untuk animasi CSS
        setTimeout(() => {
          submenu.style.maxHeight = submenu.scrollHeight + 'px';
          submenu.style.opacity = '1';
        }, 100);
      }
    }

    // Hover functionality untuk desktop
    function setupSupplierHover() {
      const supplierMenu = document.getElementById('supplier-menu');
      const submenu = document.getElementById('supplier-submenu');
      const chevron = document.getElementById('supplier-chevron');
      
      if (window.innerWidth >= 768) {
        // Hover in
        supplierMenu.addEventListener('mouseenter', function() {
          if (!submenu.classList.contains('open')) {
            submenu.style.maxHeight = submenu.scrollHeight + 'px';
            submenu.style.opacity = '1';
            chevron.classList.add('chevron-rotate');
          }
        });
        
        // Hover out
        supplierMenu.addEventListener('mouseleave', function() {
          // Jangan tutup jika submenu sedang aktif (open class)
          if (!submenu.classList.contains('open') && 
              !window.location.href.includes('/supplier')) {
            submenu.style.maxHeight = '0';
            submenu.style.opacity = '0';
            chevron.classList.remove('chevron-rotate');
          }
        });
      }
    }

    // ========== MODAL CONFIRM FUNCTIONS (UNIVERSAL) ==========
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

    // Initialize semua saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
      initializeTheme();
      autoOpenSupplierMenu();
      setupSupplierHover();
      startRealTimeClock(); // Mulai jam real-time
      
      // Update submenu height jika perlu
      const submenu = document.getElementById('supplier-submenu');
      if (submenu.classList.contains('open')) {
        setTimeout(() => {
          submenu.style.maxHeight = submenu.scrollHeight + 'px';
        }, 300);
      }
    });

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
        console.log('Mobile menu clicked');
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
        }
      `;
      document.head.appendChild(style);
    });

    // Responsive behavior untuk supplier menu
    window.addEventListener('resize', function() {
      setupSupplierHover();
    });
  </script>

  <!-- Page-specific scripts -->
  <?= $this->renderSection('scripts') ?>
</body>
</html>