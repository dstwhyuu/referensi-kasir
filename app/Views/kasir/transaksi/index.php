<?= $this->extend('layout/kasir') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold" style="color:var(--text)">Transaksi Penjualan</h1>
            <p class="text-sm mt-1" style="color:var(--subtext)">Scan barcode atau pilih produk untuk ditambahkan ke keranjang</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <button onclick="showHelp()" 
                    class="btn-warning px-4 py-2 rounded-lg font-medium flex items-center justify-center gap-2">
                <i class="fas fa-question-circle"></i> <span class="hidden sm:inline">Panduan</span>
                <span class="sm:hidden">Bantuan</span>
            </button>
        </div>
    </div>

    <!-- Flash Message -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert-success p-4 rounded-lg">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-3 text-green-500"></i>
                <?= session()->getFlashdata('success') ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Product Search & List -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Scan Barcode Card -->
            <div class="glass-card p-6 rounded-2xl border-l-4" style="border-color: #3b82f6">
                <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <i class="fas fa-barcode" style="color: #3b82f6"></i>
                    <span style="color: var(--text)">Scan Barcode</span>
                </h4>
                <div class="space-y-3" style="color: var(--text)">
                    <input type="text" 
                           id="barcode-input" 
                           class="input-field w-full p-3 rounded-lg focus:outline-none text-center font-mono font-semibold text-lg" 
                           placeholder="🔍 Tempatkan kursor di sini dan scan barcode..."
                           autofocus>
                    <p class="text-xs flex items-center gap-1 mt-2">
                        <i class="fas fa-bolt text-yellow-500"></i>
                        <span style="color:var(--subtext)">Tempatkan kursor di input barcode dan scan menggunakan alat scanner</span>
                    </p>
                </div>
            </div>

            <!-- Product Search Card -->
            <div class="glass-card p-6 rounded-2xl border-l-4" style="border-color: #10b981">
                <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <i class="fas fa-search" style="color: #10b981"></i>
                    <span style="color: var(--text)">Cari Produk</span>
                </h4>
                <div class="space-y-3" style="color: var(--text)">
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="text"
                               id="search-product"
                               class="input-field flex-1 p-3 rounded-lg focus:outline-none"
                               placeholder="Ketik kode, nama produk, atau barcode..."
                               value="<?= esc($keyword ?? '') ?>">
                        <button onclick="performSearch()"
                                class="btn-primary px-4 py-3 rounded-lg font-medium flex items-center justify-center gap-2">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <?php if (!empty($keyword)): ?>
                            <a href="<?= base_url('kasir/transaksi') ?>"
                               class="btn-ghost px-4 py-3 rounded-lg font-medium flex items-center justify-center gap-2">
                                <i class="fas fa-times"></i> Reset
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Search Results Info -->
            <?php if (!empty($keyword)): ?>
                <div class="alert-info p-4 rounded-lg">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-search"></i>
                        <div>
                            <span class="font-medium">Hasil pencarian:</span> "<?= esc($keyword) ?>"
                            <?php if (empty($produk)): ?>
                                - <span class="font-semibold">Tidak ada data yang ditemukan</span>
                            <?php else: ?>
                                - <span class="font-semibold"><?= count($produk) ?> data ditemukan</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Product List Card -->
            <div class="glass-card p-6 rounded-2xl border-l-4" style="border-color: #8b5cf6">
                <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <i class="fas fa-boxes" style="color: #8b5cf6"></i>
                    <span style="color: var(--text)">Daftar Produk</span>
                </h4>
                <div class="space-y-3" style="color: var(--text)">
                    <!-- Mobile Cards View -->
                    <div class="block sm:hidden" id="mobile-product-list">
                        <?php if (!empty($produk)): ?>
                            <div class="space-y-4">
                                <?php foreach($produk as $p): ?>
                                <?php 
                                $isExpired = false;
                                $expStatus = '';
                                if (!empty($p['tanggal_exp'])) {
                                    $today = date('Y-m-d');
                                    $isExpired = strtotime($p['tanggal_exp']) < strtotime($today);
                                    $expStatus = $isExpired ? 'Expired' : 'Aktif';
                                }
                                ?>
                                <div class="glass-card p-4 rounded-2xl product-item" style="border:1px solid var(--border)" data-kode="<?= $p['kode_produk'] ?>">
                                    <div class="flex justify-between items-start mb-3">
                                        <div class="flex items-center gap-3">
                                            <?php if($p['foto_produk'] && file_exists('uploads/produk/' . $p['foto_produk'])): ?>
                                            <img src="<?= base_url('uploads/produk/' . $p['foto_produk']) ?>" 
                                                 alt="<?= $p['nama_produk'] ?>" 
                                                 class="w-12 h-12 object-cover rounded-lg border"
                                                 style="border-color:var(--border)">
                                            <?php else: ?>
                                            <div class="w-12 h-12 bg-gray-100 rounded-lg border flex items-center justify-center"
                                                 style="border-color:var(--border)">
                                                <i class="fas fa-box text-gray-400"></i>
                                            </div>
                                            <?php endif; ?>
                                            <div>
                                                <h3 class="font-medium"><?= $p['nama_produk'] ?></h3>
                                                <p class="text-xs" style="color:var(--subtext)">Kode: <?= $p['kode_produk'] ?></p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full stok-badge <?= $p['stok'] == 0 ? 'bg-red-500/10 text-red-700' : 'bg-green-500/10 text-green-700' ?>"
                                                  data-stok="<?= $p['kode_produk'] ?>">
                                                Stok: <span class="stok-value"><?= $p['stok'] ?></span>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <!-- Info Harga dan Exp -->
                                    <div class="grid grid-cols-2 gap-3 mb-3">
                                        <div>
                                            <p class="text-xs" style="color:var(--subtext)">Harga Jual</p>
                                            <p class="text-sm font-semibold">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                                        </div>
                                        <div>
                                            <p class="text-xs" style="color:var(--subtext)">Exp Date</p>
                                            <div class="flex items-center">
                                                <p class="text-sm">
                                                    <?= !empty($p['tanggal_exp']) ? date('d/m/Y', strtotime($p['tanggal_exp'])) : '-' ?>
                                                </p>
                                                <?php if($isExpired): ?>
                                                    <span class="ml-2 px-2 py-0.5 text-xs font-semibold rounded-full bg-red-500/20 text-red-700">Expired</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Action Button -->
                                    <button onclick="addToCart(<?= $p['kode_produk'] ?>)" 
                                            class="w-full px-4 py-2 rounded-lg font-medium text-sm flex items-center justify-center gap-2 transition-all duration-200
                                                   <?= $p['stok'] == 0 || $isExpired ? 'bg-red-500 hover:bg-red-600 text-white cursor-not-allowed' : 'btn-primary' ?>"
                                            <?= $p['stok'] == 0 || $isExpired ? 'disabled' : '' ?>
                                            title="<?= $p['stok'] == 0 ? 'Stok habis' : ($isExpired ? 'Produk expired' : 'Tambah ke keranjang') ?>"
                                            id="btn-produk-<?= $p['kode_produk'] ?>">
                                        <i class="fas fa-cart-plus"></i>
                                        <?= $p['stok'] == 0 ? 'Stok Habis' : ($isExpired ? 'Expired' : 'Tambah ke Keranjang') ?>
                                    </button>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="glass-card p-8 rounded-2xl text-center">
                                <div class="flex flex-col items-center">
                                    <div class="p-4 rounded-2xl mb-4" style="background:var(--card); border:1px solid var(--border);">
                                        <i class="fas fa-box-open text-4xl" style="color:var(--subtext)"></i>
                                    </div>
                                    <p class="mb-4">Belum ada data produk</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Desktop Table View -->
                    <div class="hidden sm:block">
                        <div class="overflow-x-auto">
                            <table class="table-glass w-full rounded-xl overflow-hidden">
                                <thead>
                                    <tr>
                                        <th class="p-3 text-left text-sm font-medium">Foto</th>
                                        <th class="p-3 text-left text-sm font-medium">Produk</th>
                                        <th class="p-3 text-left text-sm font-medium">Harga</th>
                                        <th class="p-3 text-left text-sm font-medium w-20">Stok</th>
                                        <th class="p-3 text-left text-sm font-medium">Status</th>
                                        <th class="p-3 text-left text-sm font-medium">Barcode</th>
                                        <th class="p-3 text-left text-sm font-medium">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="product-table-body">
                                    <?php if (!empty($produk)): ?>
                                        <?php foreach($produk as $p): ?>
                                        <?php 
                                        $isExpired = false;
                                        $expStatus = '';
                                        if (!empty($p['tanggal_exp'])) {
                                            $today = date('Y-m-d');
                                            $isExpired = strtotime($p['tanggal_exp']) < strtotime($today);
                                            $expStatus = $isExpired ? 'Expired' : 'Aktif';
                                        }
                                        ?>
                                        <tr class="product-item" data-kode="<?= $p['kode_produk'] ?>">
                                            <td class="p-3">
                                                <div class="relative">
                                                    <?php if($p['foto_produk'] && file_exists('uploads/produk/' . $p['foto_produk'])): ?>
                                                    <img src="<?= base_url('uploads/produk/' . $p['foto_produk']) ?>" 
                                                         alt="<?= $p['nama_produk'] ?>" 
                                                         class="w-12 h-12 object-cover rounded-lg border"
                                                         style="border-color:var(--border)">
                                                    <?php else: ?>
                                                    <div class="w-12 h-12 bg-gray-100 rounded-lg border flex items-center justify-center"
                                                         style="border-color:var(--border)">
                                                        <i class="fas fa-box text-gray-400"></i>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="p-3 text-sm">
                                                <div class="font-medium"><?= $p['nama_produk'] ?></div>
                                                <div class="text-xs" style="color:var(--subtext)">Kode: <?= $p['kode_produk'] ?></div>
                                                <?php if(!empty($p['tanggal_exp'])): ?>
                                                <div class="text-xs mt-1 <?= $isExpired ? 'text-red-600 font-semibold' : 'text-green-600' ?>">
                                                    Exp: <?= date('d/m/Y', strtotime($p['tanggal_exp'])) ?>
                                                    <?= $isExpired ? ' ⚠️' : '' ?>
                                                </div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="p-3 text-sm font-semibold">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                                            <td class="p-3">
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full stok-badge <?= $p['stok'] == 0 ? 'bg-red-500/10 text-red-700' : 'bg-green-500/10 text-green-700' ?>"
                                                      data-stok="<?= $p['kode_produk'] ?>">
                                                    <span class="stok-value"><?= $p['stok'] ?></span>
                                                </span>
                                            </td>
                                            <td class="p-3">
                                                <?php if(!empty($p['tanggal_exp'])): ?>
                                                    <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $isExpired ? 'bg-red-500/20 text-red-700' : 'bg-green-500/20 text-green-700' ?>">
                                                        <?= $expStatus ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-500/20 text-green-700">
                                                        Aktif
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="p-3">
                                                <?php if(!empty($p['barcode'])): ?>
                                                    <div class="p-2 rounded border text-center bg-white"
                                                         style="border-color:var(--border)">
                                                        <img src="<?= base_url('admin/barcode/generate/' . $p['barcode']) ?>" 
                                                             alt="Barcode <?= $p['barcode'] ?>" 
                                                             class="w-20 h-8 object-contain mx-auto">
                                                        <div class="font-mono text-xs mt-1 truncate"
                                                             title="<?= $p['barcode'] ?>"
                                                             style="color:black">
                                                            <?= strlen($p['barcode']) > 15 ? substr($p['barcode'], 0, 15) . '...' : $p['barcode'] ?>
                                                        </div>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-xs" style="color:var(--subtext)">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="p-3">
                                                <button onclick="addToCart(<?= $p['kode_produk'] ?>)" 
                                                        class="px-3 py-1.5 rounded font-medium text-sm flex items-center justify-center gap-1 transition-all duration-200
                                                               <?= $p['stok'] == 0 || $isExpired ? 'bg-red-500 hover:bg-red-600 text-white cursor-not-allowed' : 'btn-primary' ?>"
                                                        <?= $p['stok'] == 0 || $isExpired ? 'disabled' : '' ?>
                                                        title="<?= $p['stok'] == 0 ? 'Stok habis' : ($isExpired ? 'Produk expired' : 'Tambah ke keranjang') ?>"
                                                        id="btn-produk-<?= $p['kode_produk'] ?>">
                                                    <i class="fas fa-cart-plus text-xs"></i> 
                                                    <?= $p['stok'] == 0 ? 'Habis' : ($isExpired ? 'Expired' : 'Tambah') ?>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="p-8 text-center">
                                                <div class="flex flex-col items-center">
                                                    <div class="p-4 rounded-2xl mb-4" style="background:var(--card); border:1px solid var(--border);">
                                                        <i class="fas fa-box-open text-4xl" style="color:var(--subtext)"></i>
                                                    </div>
                                                    <p class="mb-4">Belum ada data produk</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Cart & Checkout -->
        <div class="space-y-6">
            <!-- Cart Summary Card -->
            <div class="glass-card p-6 rounded-2xl border-l-4" style="border-color: #f59e0b">
                <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <i class="fas fa-shopping-basket" style="color: #f59e0b"></i>
                    <span style="color: var(--text)">Keranjang Belanja</span>
                </h4>
                <div id="cart-items" class="max-h-80 overflow-y-auto mb-4">
                    <div class="text-center py-8">
                        <div class="p-4 rounded-2xl mb-4 inline-flex" style="background:var(--card); border:1px solid var(--border);">
                            <i class="fas fa-shopping-basket text-3xl" style="color:var(--subtext)"></i>
                        </div>
                        <p style="color:var(--text)">Keranjang kosong</p>
                        <p class="text-sm mt-1" style="color:var(--subtext)">Scan atau pilih produk untuk ditambahkan</p>
                    </div>
                </div>
            </div>

            <!-- Checkout Card -->
            <div class="glass-card p-6 rounded-2xl border-l-4" style="border-color: #10b981">
                <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <i class="fas fa-credit-card" style="color: #10b981"></i>
                    <span style="color: var(--text)">Pembayaran</span>
                </h4>
                <div class="space-y-4">
                    <!-- Total Amount -->
                    <div class="flex justify-between items-center p-3 rounded-lg" style="background:var(--card); border:1px solid var(--border);">
                        <span class="font-semibold" style="color:var(--text)">Total:</span>
                        <span id="total-amount" class="text-2xl font-bold" style="color:var(--accent)">Rp 0</span>
                    </div>

                    <!-- Payment Input -->
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color:var(--text)">Jumlah Bayar</label>
                        <input type="number" 
                               id="bayar-input" 
                               class="input-field w-full p-3 rounded-lg focus:outline-none text-lg font-semibold" 
                               placeholder="Masukkan jumlah bayar" 
                               oninput="calculateChange()" 
                               min="0">
                    </div>

                    <!-- Change Amount -->
                    <div class="flex justify-between items-center p-3 rounded-lg" style="background:var(--card); border:1px solid var(--border);">
                        <span class="font-semibold" style="color:var(--text)">Kembalian:</span>
                        <span id="change-amount" class="text-xl font-bold text-green-600">Rp 0</span>
                    </div>

                    <!-- Process Button -->
                    <button onclick="showConfirmation()" 
                            id="process-btn" 
                            class="w-full btn-success py-3 rounded-xl font-bold text-lg flex items-center justify-center gap-3 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 shadow-lg" 
                            disabled>
                        <i class="fas fa-credit-card"></i> Proses Transaksi
                    </button>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="glass-card p-6 rounded-2xl border-l-4" style="border-color: #8b5cf6">
                <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <i class="fas fa-bolt" style="color: #8b5cf6"></i>
                    <span style="color: var(--text)">Aksi Cepat</span>
                </h4>
                <div class="grid grid-cols-2 gap-3">
                    <button onclick="clearCart()" 
                            class="btn-warning p-3 rounded-lg font-medium flex flex-col items-center justify-center gap-2">
                        <i class="fas fa-trash-alt"></i>
                        <span class="text-xs">Kosongkan</span>
                    </button>
                    <button onclick="focusBarcode()" 
                            class="btn-primary p-3 rounded-lg font-medium flex flex-col items-center justify-center gap-2">
                        <i class="fas fa-barcode"></i>
                        <span class="text-xs">Scan Lagi</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript dengan perbaikan FULL -->
<script>
// **VARIABEL GLOBAL**
let cart = [];
let total = 0;
let isScanning = false;

// **FUNGSI UTAMA: PROSES TRANSAKSI (SOLUSI SIMPLE)**
async function processTransaction(bayar, kembalian) {
    if (window.isProcessingTransaction) {
        console.warn('Transaction already in progress');
        return;
    }
    window.isProcessingTransaction = true;

    const transactionData = {
        cart: cart,
        total: total,
        bayar: bayar,
        kembalian: kembalian
    };

    const processBtn = document.getElementById('process-btn');
    if (processBtn) {
        processBtn.disabled = true;
        processBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
    }

    let loadingSwal = null;
    if (typeof Swal !== 'undefined') {
        loadingSwal = Swal.fire({
            title: 'Memproses Transaksi',
            text: 'Sedang memproses transaksi...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }

    try {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 30000);

        const response = await fetch('<?= base_url('kasir/transaksi/process') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(transactionData),
            signal: controller.signal
        });

        clearTimeout(timeoutId);
        const data = await response.json();

        if (data.success) {
            if (loadingSwal) {
                await loadingSwal.close();
            }

            // **SOLUSI PENTING: Simpan kode produk yang dibeli untuk update stok**
            const produkDibeli = cart.map(item => item.kode_produk);
            
            // Reset cart
            resetCart();

            // **SOLUSI: Print dibuka di NEW TAB FULL WINDOW**
            let printWindowOpened = false;
            try {
                await new Promise(resolve => setTimeout(resolve, 300)); // Tunggu sedikit
                
                // **PERUBAHAN PENTING: Buka di tab baru TANPA ukuran spesifik (biar full)**
                const printUrl = '<?= base_url('kasir/riwayat-transaksi/print/') ?>' + data.kode_transaksi;
                const printWindow = window.open(printUrl, '_blank');
                printWindowOpened = !!printWindow;

                if (printWindow) {
                    // Fokus ke window print setelah terbuka
                    setTimeout(() => {
                        try {
                            if (!printWindow.closed) {
                                printWindow.focus();
                            }
                        } catch (e) {
                            console.warn('Could not focus print window:', e);
                        }
                    }, 500);
                }
            } catch (error) {
                console.warn('Failed to open print window:', error);
                printWindowOpened = false;
            }

            // **SOLUSI: Update stok untuk setiap produk yang dibeli**
            if (produkDibeli.length > 0) {
                setTimeout(() => {
                    updateStokProdukDibeli(produkDibeli);
                }, 500);
            }

            // **PERUBAHAN: Modal konfirmasi selesai transaksi TIDAK otomatis hilang**
            const showSuccessDialog = () => {
                return new Promise((resolve) => {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: '🎉 Transaksi Berhasil!',
                            html: `
                                <div style="text-align: center;">
                                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #10b981, #34d399); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                                        <i class="fas fa-check" style="font-size: 40px; color: white;"></i>
                                    </div>
                                    <div style="margin-bottom: 15px;">
                                        <div style="font-weight: 600; font-size: 16px; color: #374151;">Kode Transaksi</div>
                                        <div style="font-size: 20px; font-weight: bold; color: #3b82f6; letter-spacing: 1px; margin: 5px 0 10px 0;">${data.kode_transaksi}</div>
                                    </div>
                                    <div style="background: #f9fafb; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                            <span style="color: #6b7280;">Total:</span>
                                            <span style="font-weight: 600; color: #1f2937;">Rp ${formatNumber(total)}</span>
                                        </div>
                                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                            <span style="color: #6b7280;">Bayar:</span>
                                            <span style="font-weight: 600; color: #059669;">Rp ${formatNumber(bayar)}</span>
                                        </div>
                                        <div style="display: flex; justify-content: space-between;">
                                            <span style="color: #6b7280;">Kembali:</span>
                                            <span style="font-weight: 600; color: #dc2626;">Rp ${formatNumber(kembalian)}</span>
                                        </div>
                                    </div>
                                    <div style="font-size: 13px; color: #6b7280; margin-top: 15px;">
                                        <div style="display: flex; align-items: center; justify-content: center; gap: 5px;">
                                            <i class="fas fa-${printWindowOpened ? 'check-circle text-green-500' : 'info-circle text-blue-500'}"></i>
                                            <span>${printWindowOpened ? 'Nota telah dibuka di tab baru' : 'Nota siap dicetak'}</span>
                                        </div>
                                    
                                    </div>
                                </div>
                            `,
                            icon: false, // Tidak pakai icon default
                            showCancelButton: false,
                            confirmButtonText: '<i class="fas fa-check mr-2"></i> Selesai',
                            confirmButtonColor: '#3b82f6',
                            width: '500px',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            focusConfirm: true,
                            showCloseButton: false,
                            customClass: {
                                confirmButton: 'px-5 py-2.5 rounded-lg font-semibold',
                                popup: 'rounded-2xl'
                            }
                        }).then((result) => {
                            resolve(result);
                            restoreUIAfterTransaction();
                        });
                    } else {
                        alert('Transaksi Berhasil!\n\nKode Transaksi: ' + data.kode_transaksi + '\n\nStok produk telah diperbarui');
                        resolve({ isConfirmed: true });
                        restoreUIAfterTransaction();
                    }
                });
            };

            await showSuccessDialog();

        } else {
            if (loadingSwal) {
                await loadingSwal.close();
            }

            if (data.message && data.message.includes('expired')) {
                showExpiredAlert(data.message);
            } else {
                showAlert('Gagal!', 'Transaksi gagal: ' + data.message, 'error');
            }
        }
    } catch (error) {
        console.error('Transaction error:', error);

        if (loadingSwal) {
            await loadingSwal.close();
        }

        if (error.name === 'AbortError') {
            showAlert('Timeout!', 'Transaksi timeout. Silakan coba lagi.', 'warning');
        } else {
            showAlert('Error!', 'Terjadi kesalahan saat memproses transaksi', 'error');
        }
    } finally {
        window.isProcessingTransaction = false;

        if (processBtn) {
            processBtn.disabled = false;
            processBtn.innerHTML = '<i class="fas fa-credit-card mr-2"></i> Proses Transaksi';
        }
        calculateChange();
    }
}

// **FUNGSI BARU: UPDATE STOK PRODUK YANG DIBELI**
function updateStokProdukDibeli(kodeProdukArray) {
    if (!kodeProdukArray || kodeProdukArray.length === 0) return;
    
    console.log('Updating stock for products:', kodeProdukArray);
    
    // Untuk setiap produk yang dibeli
    kodeProdukArray.forEach(kodeProduk => {
        // Ambil data produk terbaru dari server
        fetch(`<?= base_url('kasir/transaksi/get-produk/') ?>${kodeProduk}`)
            .then(response => response.json())
            .then(product => {
                if (product && !product.error) {
                    // Update stok di tampilan
                    updateStokDisplay(kodeProduk, product.stok);
                    console.log(`Stock updated for ${kodeProduk}: ${product.stok}`);
                }
            })
            .catch(error => {
                console.error(`Error updating stock for ${kodeProduk}:`, error);
            });
    });
}

// **FUNGSI BARU: UPDATE TAMPILAN STOK**
function updateStokDisplay(kodeProduk, stokBaru) {
    // Update untuk tampilan desktop (table)
    const stokElements = document.querySelectorAll(`[data-stok="${kodeProduk}"] .stok-value`);
    
    stokElements.forEach(element => {
        element.textContent = stokBaru;
        
        // Update badge warna berdasarkan stok
        const badge = element.closest('.stok-badge');
        if (badge) {
            badge.className = stokBaru == 0 
                ? 'px-2 py-1 text-xs font-semibold rounded-full bg-red-500/10 text-red-700' 
                : 'px-2 py-1 text-xs font-semibold rounded-full bg-green-500/10 text-green-700';
        }
        
        // Animasi perubahan
        element.classList.add('stock-updated');
        setTimeout(() => {
            element.classList.remove('stock-updated');
        }, 1000);
    });
    
    // Update tombol berdasarkan stok
    const buttons = document.querySelectorAll(`#btn-produk-${kodeProduk}, [onclick="addToCart(${kodeProduk})"]`);
    
    buttons.forEach(button => {
        // Cek apakah produk expired
        const productRow = button.closest('.product-item');
        let isExpired = false;
        if (productRow) {
            const expElement = productRow.querySelector('.text-xs.mt-1');
            if (expElement && expElement.classList.contains('text-red-600')) {
                isExpired = true;
            }
        }
        
        if (stokBaru == 0 || isExpired) {
            button.disabled = true;
            button.className = button.className.replace('btn-primary', 'bg-red-500 hover:bg-red-600 text-white cursor-not-allowed');
            
            if (button.querySelector('i.fa-cart-plus')) {
                if (stokBaru == 0) {
                    button.innerHTML = button.innerHTML.includes('text-xs') 
                        ? '<i class="fas fa-cart-plus text-xs"></i> Habis' 
                        : '<i class="fas fa-cart-plus"></i> Stok Habis';
                } else {
                    button.innerHTML = button.innerHTML.includes('text-xs') 
                        ? '<i class="fas fa-cart-plus text-xs"></i> Expired' 
                        : '<i class="fas fa-cart-plus"></i> Expired';
                }
            }
        } else {
            button.disabled = false;
            button.className = button.className.replace('bg-red-500 hover:bg-red-600 text-white cursor-not-allowed', 'btn-primary');
            
            if (button.querySelector('i.fa-cart-plus')) {
                button.innerHTML = button.innerHTML.includes('text-xs') 
                    ? '<i class="fas fa-cart-plus text-xs"></i> Tambah' 
                    : '<i class="fas fa-cart-plus"></i> Tambah ke Keranjang';
            }
        }
    });
}

// **FUNGSI UTAMA: KONFIRMASI TRANSAKSI (VERSI LEBIH KEREN)**
function showConfirmation() {
    const bayarInput = document.getElementById('bayar-input');
    const bayar = bayarInput ? parseFloat(bayarInput.value) || 0 : 0;
    const kembalian = bayar - total;
    
    document.activeElement.blur();
    
    // Validasi
    if (cart.length === 0) {
        showAlert('Keranjang Kosong', 'Keranjang belanja kosong! Silakan tambahkan produk.', 'warning');
        if (bayarInput) bayarInput.focus();
        return;
    }
    
    if (bayar <= 0) {
        showAlert('Input Bayar', 'Masukkan jumlah bayar yang valid!', 'warning');
        if (bayarInput) bayarInput.focus();
        return;
    }

    if (bayar < total) {
        showAlert('Uang Tidak Mencukupi!', 'Jumlah bayar minimal adalah Rp ' + formatNumber(total), 'error');
        if (bayarInput) bayarInput.focus();
        return;
    }
    
    setTimeout(() => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: '<div style="font-size: 24px; font-weight: bold; color: #1f2937;">Konfirmasi Transaksi</div>',
                html: `
                    <div style="text-align: left;">
                        <div style="margin-bottom: 15px; padding: 15px; background: #f9fafb; border-radius: 10px;">
                            <div style="font-weight: 600; color: #374151; margin-bottom: 10px; font-size: 15px;">
                                <i class="fas fa-shopping-cart mr-2"></i> Detail Produk (${cart.length} item)
                            </div>
                            <div style="max-height: 150px; overflow-y: auto; margin-bottom: 10px; padding-right: 5px;">
                                ${cart.map(item => `
                                    <div style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #e5e7eb;">
                                        <div style="flex: 1;">
                                            <div style="font-weight: 500; color: #1f2937; font-size: 13px;">${item.nama_produk}</div>
                                            <div style="font-size: 11px; color: #6b7280;">${item.qty} x Rp ${formatNumber(item.harga)}</div>
                                        </div>
                                        <div style="font-weight: 600; color: #3b82f6; font-size: 13px;">
                                            Rp ${formatNumber(item.subtotal)}
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                                <div style="padding: 12px; background: #eff6ff; border-radius: 8px; text-align: center;">
                                    <div style="font-size: 11px; color: #3b82f6; margin-bottom: 3px;">TOTAL</div>
                                    <div style="font-size: 16px; font-weight: bold; color: #1e40af;">Rp ${formatNumber(total)}</div>
                                </div>
                                <div style="padding: 12px; background: #f0fdf4; border-radius: 8px; text-align: center;">
                                    <div style="font-size: 11px; color: #10b981; margin-bottom: 3px;">BAYAR</div>
                                    <div style="font-size: 16px; font-weight: bold; color: #047857;">Rp ${formatNumber(bayar)}</div>
                                </div>
                                <div style="padding: 12px; background: ${kembalian >= 0 ? '#fef2f2' : '#fef3c7'}; border-radius: 8px; text-align: center;">
                                    <div style="font-size: 11px; color: ${kembalian >= 0 ? '#dc2626' : '#d97706'}; margin-bottom: 3px;">KEMBALI</div>
                                    <div style="font-size: 16px; font-weight: bold; color: ${kembalian >= 0 ? '#b91c1c' : '#92400e'};">Rp ${formatNumber(kembalian >= 0 ? kembalian : 0)}</div>
                                </div>
                            </div>
                        </div>
                        
                        ${kembalian < 0 ? `
                        <div style="margin-bottom: 15px; padding: 10px; background: #fef3c7; border-radius: 8px; border: 1px solid #fbbf24;">
                            <div style="display: flex; align-items: center; gap: 8px; color: #92400e;">
                                <i class="fas fa-exclamation-triangle"></i>
                                <div style="font-size: 13px; font-weight: 500;">Uang kurang: <span style="font-weight: bold;">Rp ${formatNumber(Math.abs(kembalian))}</span></div>
                            </div>
                        </div>
                        ` : ''}
                        
                        <div style="font-size: 12px; color: #6b7280; margin-top: 10px; padding: 10px; background: #f9fafb; border-radius: 8px;">
                            <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                                <i class="fas fa-info-circle text-blue-500"></i>
                                <span>Pastikan semua data sudah benar sebelum melanjutkan</span>
                            </div>
                        </div>
                    </div>
                `,
                icon: false,
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-check-circle mr-2"></i> Proses Transaksi',
                cancelButtonText: '<i class="fas fa-times mr-2"></i> Batal',
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                width: '550px',
                allowOutsideClick: false,
                allowEscapeKey: true,
                allowEnterKey: true,
                focusConfirm: true,
                customClass: {
                    confirmButton: 'px-5 py-2.5 rounded-lg font-semibold hover:shadow-lg transition-all',
                    cancelButton: 'px-5 py-2.5 rounded-lg font-semibold hover:shadow transition-all',
                    popup: 'rounded-2xl'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    processTransaction(bayar, kembalian);
                } else {
                    const barcodeInput = document.getElementById('barcode-input');
                    if (barcodeInput) barcodeInput.focus();
                }
            });
        } else {
            const confirmMsg = `Konfirmasi Transaksi:\n\n` +
                              `Total: Rp ${formatNumber(total)}\n` +
                              `Bayar: Rp ${formatNumber(bayar)}\n` +
                              `Kembali: Rp ${formatNumber(kembalian)}\n\n` +
                              `Proses transaksi?`;
            
            if (confirm(confirmMsg)) {
                processTransaction(bayar, kembalian);
            }
        }
    }, 50);
}

function showAlert(title, text, icon) {
    document.activeElement.blur();
    
    setTimeout(() => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                confirmButtonText: 'OK',
                confirmButtonColor: '#3b82f6',
                allowOutsideClick: false,
                focusConfirm: true,
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-lg'
                }
            }).then(() => {
                const barcodeInput = document.getElementById('barcode-input');
                if (barcodeInput) barcodeInput.focus();
            });
        } else {
            alert(title + ': ' + text);
        }
    }, 50);
}

function showHelp() {
    Swal.fire({
        title: '<div style="font-size: 22px; font-weight: bold; color: #1f2937;"><i class="fas fa-question-circle mr-2"></i> Panduan Transaksi</div>',
        html: `
            <div style="text-align: left; font-size: 14px;">
                <div style="margin-bottom: 15px;">
                    <div style="font-weight: 600; color: #374151; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                        <div style="width: 30px; height: 30px; background: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">1</div>
                        <span>Scan Produk</span>
                    </div>
                    <div style="padding-left: 38px; color: #6b7280;">
                        Tempatkan kursor di input barcode dan scan produk menggunakan scanner
                    </div>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <div style="font-weight: 600; color: #374151; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                        <div style="width: 30px; height: 30px; background: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">2</div>
                        <span>Tambah ke Keranjang</span>
                    </div>
                    <div style="padding-left: 38px; color: #6b7280;">
                        Atau klik tombol "Tambah" pada produk yang ingin dibeli
                    </div>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <div style="font-weight: 600; color: #374151; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                        <div style="width: 30px; height: 30px; background: #f59e0b; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">3</div>
                        <span>Atur Jumlah</span>
                    </div>
                    <div style="padding-left: 38px; color: #6b7280;">
                        Atur jumlah produk di keranjang jika diperlukan
                    </div>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <div style="font-weight: 600; color: #374151; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                        <div style="width: 30px; height: 30px; background: #8b5cf6; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">4</div>
                        <span>Pembayaran</span>
                    </div>
                    <div style="padding-left: 38px; color: #6b7280;">
                        Masukkan jumlah uang yang dibayarkan
                    </div>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <div style="font-weight: 600; color: #374151; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                        <div style="width: 30px; height: 30px; background: #ec4899; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">5</div>
                        <span>Selesaikan Transaksi</span>
                    </div>
                    <div style="padding-left: 38px; color: #6b7280;">
                        Klik "Proses Transaksi" untuk menyelesaikan pembelian
                    </div>
                </div>
                
                <div style="padding: 12px; background: #fef3c7; border-radius: 8px; border-left: 4px solid #f59e0b;">
                    <div style="font-weight: 600; color: #92400e; margin-bottom: 5px;">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Catatan Penting
                    </div>
                    <ul style="margin: 0; padding-left: 20px; color: #92400e; font-size: 13px;">
                        <li>Produk expired tidak dapat ditambahkan</li>
                        <li>Pastikan stok mencukupi sebelum transaksi</li>
                        <li>Nota akan otomatis dicetak setelah transaksi berhasil</li>
                    </ul>
                </div>
            </div>
        `,
        icon: false,
        confirmButtonText: '<i class="fas fa-thumbs-up mr-2"></i> Mengerti',
        confirmButtonColor: '#3b82f6',
        width: '520px',
        customClass: {
            confirmButton: 'rounded-lg font-semibold',
            popup: 'rounded-2xl'
        }
    });
}

function focusBarcode() {
    const barcodeInput = document.getElementById('barcode-input');
    if (barcodeInput) {
        barcodeInput.focus();
        barcodeInput.select();
    }
}

function performSearch() {
    const searchInput = document.getElementById('search-product');
    const keyword = searchInput ? searchInput.value.trim() : '';
    if (keyword.length > 0) {
        window.location.href = '<?= base_url('kasir/transaksi') ?>?keyword=' + encodeURIComponent(keyword);
    } else {
        window.location.href = '<?= base_url('kasir/transaksi') ?>';
    }
}

function clearCart() {
    if (cart.length === 0) {
        showAlert('Keranjang Kosong', 'Tidak ada produk dalam keranjang', 'info');
        return;
    }
    
    Swal.fire({
        title: '<div style="font-size: 20px; font-weight: bold; color: #dc2626;"><i class="fas fa-trash-alt mr-2"></i> Kosongkan Keranjang</div>',
        html: `
            <div style="text-align: center;">
                <div style="width: 80px; height: 80px; background: #fef2f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                    <i class="fas fa-trash" style="font-size: 40px; color: #dc2626;"></i>
                </div>
                <div style="font-size: 16px; color: #374151; margin-bottom: 5px;">Apakah Anda yakin ingin mengosongkan keranjang?</div>
                <div style="font-size: 14px; color: #6b7280;">${cart.length} produk akan dihapus</div>
                <div style="margin-top: 15px; padding: 10px; background: #f3f4f6; border-radius: 8px;">
                    <div style="font-size: 12px; color: #9ca3af;">
                        <i class="fas fa-info-circle mr-1"></i>
                        Total yang akan hilang: <span style="font-weight: bold; color: #dc2626;">Rp ${formatNumber(total)}</span>
                    </div>
                </div>
            </div>
        `,
        icon: false,
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-check mr-2"></i> Ya, Kosongkan!',
        cancelButtonText: '<i class="fas fa-times mr-2"></i> Batal',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        focusConfirm: true,
        customClass: {
            confirmButton: 'rounded-lg font-semibold',
            cancelButton: 'rounded-lg font-semibold',
            popup: 'rounded-2xl'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            cart = [];
            updateCartDisplay();
            calculateTotal();
            showAlert('Berhasil!', 'Keranjang telah dikosongkan', 'success');
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const barcodeInput = document.getElementById('barcode-input');
    if (barcodeInput) {
        barcodeInput.focus();
        
        barcodeInput.addEventListener('input', function(e) {
            if (e.target.value.length >= 3 && !isScanning) {
                clearTimeout(window.barcodeTimeout);
                window.barcodeTimeout = setTimeout(() => {
                    autoScanBarcode(e.target.value.trim());
                }, 200);
            }
        });
    }

    const searchInput = document.getElementById('search-product');
    if (searchInput) {
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                performSearch();
            }
        });
    }
    
    const bayarInput = document.getElementById('bayar-input');
    if (bayarInput) {
        bayarInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const processBtn = document.getElementById('process-btn');
                if (processBtn && !processBtn.disabled) {
                    showConfirmation();
                }
            }
        });
    }
});

function autoScanBarcode(barcode) {
    if (!barcode || barcode.length < 3) return;
    
    isScanning = true;
    const barcodeInput = document.getElementById('barcode-input');
    if (barcodeInput) barcodeInput.disabled = true;
    
    fetch(`<?= base_url('kasir/transaksi/scan-barcode') ?>?barcode=${encodeURIComponent(barcode)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                const product = data.data;
                const existingItem = cart.find(item => item.kode_produk == product.kode_produk);
                
                if (existingItem) {
                    if (existingItem.qty >= product.stok) {
                        showAlert('Stok Kurang', `Stok "${product.nama_produk}" tidak mencukupi! Stok tersedia: ${product.stok}`, 'warning');
                    } else {
                        existingItem.qty++;
                        existingItem.subtotal = existingItem.qty * existingItem.harga;
                        updateCartDisplay();
                        calculateTotal();
                        showScanSuccess(product.nama_produk);
                    }
                } else {
                    if (product.stok <= 0) {
                        showAlert('Stok Habis', `Stok "${product.nama_produk}" sudah habis!`, 'error');
                    } else {
                        cart.push({
                            kode_produk: product.kode_produk,
                            nama_produk: product.nama_produk,
                            harga: parseFloat(product.harga),
                            qty: 1,
                            subtotal: parseFloat(product.harga)
                        });
                        updateCartDisplay();
                        calculateTotal();
                        showScanSuccess(product.nama_produk);
                    }
                }
            } else {
                let errorMessage = data.message || 'Produk tidak ditemukan';
                if (errorMessage.includes('expired')) {
                    showExpiredAlert(errorMessage);
                } else if (errorMessage.includes('Stok')) {
                    showAlert('Stok Habis', errorMessage, 'error');
                } else {
                    showAlert('Barcode Tidak Ditemukan', errorMessage, 'error');
                }
            }
        })
        .finally(() => {
            if (barcodeInput) {
                barcodeInput.value = '';
                barcodeInput.disabled = false;
                barcodeInput.focus();
            }
            isScanning = false;
        });
}

function showScanSuccess(productName) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: '✓',
            text: `"${productName}" ditambahkan`,
            icon: 'success',
            timer: 1500,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    }
}

function addToCart(productId) {
    fetch(`<?= base_url('kasir/transaksi/get-produk/') ?>${productId}`)
        .then(response => response.json())
        .then(product => {
            if (product.error && product.error === 'Produk expired') {
                showExpiredAlert(product.message);
                return;
            }
            
            const existingItem = cart.find(item => item.kode_produk == product.kode_produk);
            
            if (existingItem) {
                if (existingItem.qty >= product.stok) {
                    showAlert('Stok Kurang', 'Stok tidak mencukupi! Stok tersedia: ' + product.stok, 'warning'); 
                    return;
                }
                existingItem.qty++;
                existingItem.subtotal = existingItem.qty * existingItem.harga;
            } else {
                if (product.stok <= 0) {
                    showAlert('Stok Habis', 'Stok produk ini sudah habis!', 'error'); 
                    return;
                }
                cart.push({
                    kode_produk: product.kode_produk,
                    nama_produk: product.nama_produk,
                    harga: parseFloat(product.harga),
                    qty: 1,
                    subtotal: parseFloat(product.harga)
                });
            }
            
            updateCartDisplay();
            calculateTotal();
            showScanSuccess(product.nama_produk);
        });
}

function updateCartDisplay() {
    const cartContainer = document.getElementById('cart-items');
    if (!cartContainer) return;
    
    if (cart.length === 0) {
        cartContainer.innerHTML = `
            <div class="text-center py-8">
                <div class="p-4 rounded-2xl mb-4 inline-flex" style="background:var(--card); border:1px solid var(--border);">
                    <i class="fas fa-shopping-basket text-3xl" style="color:var(--subtext)"></i>
                </div>
                <p style="color:var(--text)">Keranjang kosong</p>
                <p class="text-sm mt-1" style="color:var(--subtext)">Scan atau pilih produk untuk ditambahkan</p>
            </div>
        `;
        return;
    }
    
    let html = '<div class="space-y-3">';
    cart.forEach((item, index) => {
        html += `
            <div class="glass-card p-4 rounded-2xl" style="border:1px solid var(--border)">
                <div class="flex justify-between items-start mb-2">
                    <div class="flex-1">
                        <div class="font-semibold text-sm" style="color:var(--text)">${item.nama_produk}</div>
                        <div class="text-xs mt-1" style="color:var(--subtext)">
                            Rp ${formatNumber(item.harga)} x ${item.qty}
                        </div>
                    </div>
                    <div class="font-bold" style="color:var(--accent)">
                        Rp ${formatNumber(item.subtotal)}
                    </div>
                </div>
                <div class="flex items-center gap-1 pt-2 border-t" style="border-color:var(--border)">
                    <button onclick="decreaseQty(${index})"
                            class="w-8 h-8 btn-warning text-white rounded text-xs font-medium flex items-center justify-center transition-colors"
                            title="Kurangi">
                        <i class="fas fa-minus text-xs"></i>
                    </button>
                    <input type="number"
                           class="w-16 px-1 py-0 bg-white border border-gray-300 rounded font-bold text-center text-xs"
                           style="color:black"
                           value="${item.qty}"
                           min="1"
                           onchange="updateQty(${index}, this.value)"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    <button onclick="increaseQty(${index})"
                            class="w-8 h-8 btn-primary text-white rounded text-xs font-medium flex items-center justify-center transition-colors"
                            title="Tambah">
                        <i class="fas fa-plus text-xs"></i>
                    </button>
                    <button onclick="removeFromCart(${index})"
                            class="w-8 h-8 btn-danger text-white rounded text-xs font-medium flex items-center justify-center transition-colors"
                            title="Hapus">
                        <i class="fas fa-trash text-xs"></i>
                    </button>
                </div>
            </div>
        `;
    });
    html += '</div>';
    cartContainer.innerHTML = html;
}

function increaseQty(index) {
    if (index < 0 || index >= cart.length) return;
    const item = cart[index];
    
    fetch(`<?= base_url('kasir/transaksi/get-produk/') ?>${item.kode_produk}`)
        .then(response => response.json())
        .then(product => {
            if (item.qty >= product.stok) {
                showAlert('Stok Kurang', 'Stok tidak mencukupi! Stok tersedia: ' + product.stok, 'warning'); 
                return;
            }
            item.qty++;
            item.subtotal = item.qty * item.harga;
            updateCartDisplay();
            calculateTotal();
        });
}

function decreaseQty(index) {
    if (index < 0 || index >= cart.length) return;
    const item = cart[index];
    if (item.qty > 1) {
        item.qty--;
        item.subtotal = item.qty * item.harga;
        updateCartDisplay();
        calculateTotal();
    } else {
        removeFromCart(index);
    }
}

function updateQty(index, newQty) {
    if (index < 0 || index >= cart.length) return;

    const item = cart[index];
    const qty = parseInt(newQty) || 0;

    if (qty <= 0) {
        removeFromCart(index);
        return;
    }

    fetch(`<?= base_url('kasir/transaksi/get-produk/') ?>${item.kode_produk}`)
        .then(response => response.json())
        .then(product => {
            if (qty > product.stok) {
                showAlert('Stok Kurang', `Stok "${product.nama_produk}" tidak mencukupi! Stok tersedia: ${product.stok}`, 'warning');
                updateCartDisplay();
                return;
            }

            item.qty = qty;
            item.subtotal = item.qty * item.harga;
            updateCartDisplay();
            calculateTotal();
        })
        .catch(error => {
            console.error('Error checking stock:', error);
            updateCartDisplay();
        });
}

function removeFromCart(index) {
    if (index < 0 || index >= cart.length) return;
    
    document.activeElement.blur();
    
    setTimeout(() => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: '<div style="font-size: 18px; font-weight: bold; color: #dc2626;"><i class="fas fa-trash mr-2"></i> Hapus Produk</div>',
                html: `
                    <div style="text-align: center;">
                        <div style="width: 60px; height: 60px; background: #fef2f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                            <i class="fas fa-trash-alt" style="font-size: 30px; color: #dc2626;"></i>
                        </div>
                        <div style="font-size: 15px; color: #374151; margin-bottom: 5px;">Hapus produk dari keranjang?</div>
                        <div style="font-size: 13px; color: #6b7280;">"${cart[index].nama_produk}"</div>
                        <div style="margin-top: 10px; padding: 8px; background: #f3f4f6; border-radius: 6px;">
                            <div style="font-size: 12px; color: #9ca3af;">
                                Subtotal: <span style="font-weight: bold; color: #dc2626;">Rp ${formatNumber(cart[index].subtotal)}</span>
                            </div>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-check mr-2"></i> Ya, Hapus!',
                cancelButtonText: '<i class="fas fa-times mr-2"></i> Batal',
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                focusConfirm: true,
                customClass: {
                    confirmButton: 'rounded-lg',
                    cancelButton: 'rounded-lg',
                    popup: 'rounded-2xl'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    cart.splice(index, 1);
                    updateCartDisplay();
                    calculateTotal();
                }
                const barcodeInput = document.getElementById('barcode-input');
                if (barcodeInput) barcodeInput.focus();
            });
        } else {
            if (confirm('Hapus produk dari keranjang?')) {
                cart.splice(index, 1);
                updateCartDisplay();
                calculateTotal();
            }
        }
    }, 50);
}

function calculateTotal() {
    total = cart.reduce((sum, item) => sum + (item.subtotal || 0), 0);
    const totalAmountElement = document.getElementById('total-amount');
    if (totalAmountElement) {
        totalAmountElement.textContent = `Rp ${formatNumber(total)}`;
    }
    calculateChange();
    
    const processBtn = document.getElementById('process-btn');
    if (processBtn) {
        processBtn.disabled = !(cart.length > 0 && total > 0);
    }
}

function calculateChange() {
    const bayarInput = document.getElementById('bayar-input');
    const bayar = bayarInput ? parseFloat(bayarInput.value) || 0 : 0;
    const change = bayar - total;
    
    const changeElement = document.getElementById('change-amount');
    if (changeElement) {
        changeElement.textContent = `Rp ${formatNumber(change >= 0 ? change : 0)}`;
        changeElement.className = change < 0 ? 'text-xl font-bold text-red-600' : 'text-xl font-bold text-green-600';
    }
}

function formatNumber(number) {
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function showExpiredAlert(message) {
    document.activeElement.blur();
    
    setTimeout(() => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: '<div style="font-size: 20px; font-weight: bold; color: #dc2626;"><i class="fas fa-skull-crossbones mr-2"></i> Produk Expired!</div>',
                html: `
                    <div style="text-align: center;">
                        <div style="width: 80px; height: 80px; background: #fef2f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                            <i class="fas fa-ban" style="font-size: 40px; color: #dc2626;"></i>
                        </div>
                        <div style="font-size: 15px; color: #374151; margin-bottom: 10px;">${message}</div>
                        <div style="padding: 10px; background: #fef2f2; border-radius: 8px; border-left: 4px solid #dc2626;">
                            <div style="font-size: 12px; color: #92400e; text-align: left;">
                                <div style="font-weight: 600; margin-bottom: 3px;"><i class="fas fa-exclamation-triangle mr-1"></i> Produk expired tidak dapat:</div>
                                <ul style="margin: 5px 0 0 15px; padding: 0;">
                                    <li>Ditambahkan ke keranjang</li>
                                    <li>Dijual kepada pelanggan</li>
                                    <li>Menjadi bagian dari transaksi</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                `,
                confirmButtonText: '<i class="fas fa-check mr-2"></i> Mengerti',
                confirmButtonColor: '#dc2626',
                allowOutsideClick: false,
                focusConfirm: true,
                customClass: {
                    confirmButton: 'rounded-lg font-semibold',
                    popup: 'rounded-2xl'
                }
            }).then(() => {
                const barcodeInput = document.getElementById('barcode-input');
                if (barcodeInput) barcodeInput.focus();
            });
        } else {
            alert('Produk Expired!\n\n' + message);
        }
    }, 50);
}

function restoreUIAfterTransaction() {
    try {
        if (window.transactionTimeout) {
            clearTimeout(window.transactionTimeout);
            window.transactionTimeout = null;
        }

        if (typeof Swal !== 'undefined' && Swal.isVisible()) {
            Swal.close();
        }

        document.body.style.pointerEvents = '';
        document.body.style.cursor = '';

        const barcodeInput = document.getElementById('barcode-input');
        const focusBarcode = () => {
            if (barcodeInput && !barcodeInput.disabled) {
                barcodeInput.focus();
                barcodeInput.select();
            }
        };

        focusBarcode();
        setTimeout(focusBarcode, 50);
        setTimeout(focusBarcode, 150);
        setTimeout(focusBarcode, 300);

        console.log('UI fully restored after transaction');
    } catch (error) {
        console.error('Error during UI restoration:', error);
    }
}

function resetCart() {
    cart = [];
    total = 0;
    const bayarInput = document.getElementById('bayar-input');
    if (bayarInput) {
        bayarInput.value = '';
    }
    updateCartDisplay();
    calculateTotal();
    const barcodeInput = document.getElementById('barcode-input');
    if (barcodeInput) {
        barcodeInput.focus();
    }
}
</script>

<style>
/* Style untuk card alerts */
.alert-success {
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.3);
    color: #10b981;
}

.alert-info {
    background: rgba(59, 130, 246, 0.1);
    border: 1px solid rgba(59, 130, 246, 0.3);
    color: #3b82f6;
}

/* Button ghost style */
.btn-ghost {
    background: transparent;
    border: 1px solid var(--border);
    color: var(--text);
    transition: all 0.3s ease;
}

.btn-ghost:hover {
    background: rgba(99, 102, 241, 0.1);
    border-color: var(--accent);
}

/* Input field dengan tema */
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

/* Glassmorphism untuk input field dalam mode terang */
html[data-theme="light"] .input-field {
    background: rgba(255, 255, 255, 0.9);
    color: #0f172a;
}

/* Animasi untuk transaksi */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fadeIn {
    animation: slideIn 0.5s ease-out;
}

/* Scrollbar styling */
#cart-items {
    scrollbar-width: thin;
}

#cart-items::-webkit-scrollbar {
    width: 6px;
}

#cart-items::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.1);
    border-radius: 3px;
}

#cart-items::-webkit-scrollbar-thumb {
    background: rgba(99, 102, 241, 0.3);
    border-radius: 3px;
}

#cart-items::-webkit-scrollbar-thumb:hover {
    background: rgba(99, 102, 241, 0.5);
}

/* Responsive grid */
@media (max-width: 1024px) {
    .grid-cols-1 {
        grid-template-columns: 1fr;
    }
    .lg\:col-span-2 {
        grid-column: span 1;
    }
}

/* Animasi untuk update stok */
@keyframes stockUpdate {
    0% { 
        transform: scale(1);
        background-color: transparent; 
    }
    50% { 
        transform: scale(1.1);
        background-color: rgba(255, 193, 7, 0.3); 
    }
    100% { 
        transform: scale(1);
        background-color: transparent; 
    }
}

.stock-updated {
    animation: stockUpdate 0.8s ease-in-out;
    display: inline-block;
    padding: 2px 6px;
    border-radius: 4px;
}

/* Animasi untuk button */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.pulse-animation {
    animation: pulse 2s infinite;
}
</style>

<?= $this->endSection() ?>