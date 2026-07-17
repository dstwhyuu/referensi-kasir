<?= $this->extend('layout/kasir') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Welcome Message Glassmorphism -->
    <div class="glass-card rounded-xl p-6 border-l-4 border-blue-500">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-user" style="color: var(--accent)"></i>
            <span style="color: var(--text)">Selamat Datang, <?= session()->get('nama_lengkap') ?>! 👋</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div class="flex items-center gap-4">
                <div class="logo w-12 h-12 rounded-full flex items-center justify-center text-white text-xl">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <p style="color:var(--subtext)">
                        Anda login sebagai kasir Shift <?= session()->get('shift') ?>
                        (<?= session()->get('shift') == '1' ? '07.00 - 15.00' : '15.00 - 23.00' ?>)
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Transaksi Card - PERTAHANKAN WARNA BIRU -->
        <div class="glass-card rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-r from-blue-600 to-indigo-600 flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-xl text-white"></i>
                </div>
                <h3 class="text-lg font-bold" style="color:var(--text)">💰 Transaksi</h3>
            </div>
            <p class="mb-4" style="color:var(--subtext)">Lakukan transaksi penjualan baru dengan cepat dan mudah</p>
            <a href="<?= base_url('kasir/transaksi') ?>" 
               class="btn-primary inline-flex items-center gap-2 text-white px-4 py-2 rounded-lg font-medium transition duration-200">
                <i class="fas fa-play"></i> Mulai Transaksi
            </a>
        </div>
        
        <!-- Riwayat Card - PERTAHANKAN WARNA ORANGE -->
        <div class="glass-card rounded-xl shadow-lg p-6 border-l-4 border-yellow-500">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-r from-yellow-500 to-orange-500 flex items-center justify-center">
                    <i class="fas fa-history text-xl text-white"></i>
                </div>
                <h3 class="text-lg font-bold" style="color:var(--text)">📋 Riwayat</h3>
            </div>
            <p class="mb-4" style="color:var(--subtext)">Lihat riwayat transaksi Anda hari ini</p>
            <a href="<?= base_url('kasir/riwayat-transaksi') ?>" 
               class="btn-warning inline-flex items-center gap-2 text-white px-4 py-2 rounded-lg font-medium transition duration-200">
                <i class="fas fa-eye"></i> Lihat Riwayat
            </a>
        </div>
    </div>

    <!-- Panduan Cepat -->
    <div class="glass-card rounded-xl p-6 border-l-4 border-blue-500">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2" style="color:var(--text)">
            <i class="fas fa-book" style="color:var(--accent)"></i> Panduan Cepat Transaksi
        </h4>
        <div class="space-y-3">
            <div class="flex items-start gap-3">
                <div class="w-6 h-6 rounded-full flex items-center justify-center text-sm font-bold" 
                     style="background: rgba(99, 102, 241, 0.1); color: var(--accent)">
                    1
                </div>
                <p style="color:var(--text)">Klik <strong>"Mulai Transaksi"</strong> untuk melakukan penjualan baru</p>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-6 h-6 rounded-full flex items-center justify-center text-sm font-bold" 
                     style="background: rgba(99, 102, 241, 0.1); color: var(--accent)">
                    2
                </div>
                <p style="color:var(--text)">Scan barcode atau pilih produk yang akan dibeli customer</p>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-6 h-6 rounded-full flex items-center justify-center text-sm font-bold" 
                     style="background: rgba(99, 102, 241, 0.1); color: var(--accent)">
                    3
                </div>
                <p style="color:var(--text)">Masukkan jumlah barang yang dibeli</p>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-6 h-6 rounded-full flex items-center justify-center text-sm font-bold" 
                     style="background: rgba(99, 102, 241, 0.1); color: var(--accent)">
                    4
                </div>
                <p style="color:var(--text)">Hitung total dan kembalian secara otomatis</p>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-6 h-6 rounded-full flex items-center justify-center text-sm font-bold" 
                     style="background: rgba(99, 102, 241, 0.1); color: var(--accent)">
                    5
                </div>
                <p style="color:var(--text)">Cetak nota setelah transaksi selesai</p>
            </div>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="glass-card rounded-xl p-6 border-l-4 border-blue-500">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-chart-bar" style="color: var(--accent)"></i>
            <span style="color: var(--text)">📊 Statistik Hari Ini</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="stat-card rounded-lg p-4 text-center">
                    <div class="text-2xl font-bold mb-1" style="color:var(--accent)"><?= $totalTransaksi ?></div>
                    <div style="color:var(--subtext)">Transaksi</div>
                </div>
                <div class="stat-card rounded-lg p-4 text-center">
                    <div class="text-2xl font-bold mb-1" style="color:var(--accent)">Rp <?= number_format($totalPenjualan, 0, ',', '.') ?></div>
                    <div style="color:var(--subtext)">Total Penjualan</div>
                </div>
                <div class="stat-card rounded-lg p-4 text-center">
                    <div class="text-2xl font-bold mb-1" style="color:var(--accent)"><?= $produkTerjual ?></div>
                    <div style="color:var(--subtext)">Produk Terjual</div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>