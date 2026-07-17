<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6 animate-fadeIn">
    <!-- Header (TIDAK DITAMBAH BORDER) -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold">Data Produk</h1>
            <p class="text-sm mt-1" style="color:var(--subtext)">Kelola produk Jimbo Mart</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <a href="<?= base_url('admin/produk/create') ?>" 
               class="btn-primary px-4 py-2 rounded-lg font-medium flex items-center justify-center gap-2">
                <i class="fas fa-plus"></i> <span class="hidden sm:inline">Tambah Produk</span>
                <span class="sm:hidden">Tambah</span>
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
<div id="flash-messages-container">
    <?php if(session()->getFlashdata('success')): ?>
        <div class="flash-message glass-card rounded-xl p-4 border-l-4 mb-4 animate-fadeIn" style="border-color: #10b981">
            <div class="flex justify-between items-start">
                <div class="flex items-center gap-2">
                    <i class="fas fa-check-circle" style="color: #10b981"></i>
                    <h4 class="text-lg font-semibold" style="color: var(--text)">Success</h4>
                </div>
                <button type="button" class="close-flash text-gray-400 hover:text-gray-600" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="space-y-2 mt-2" style="color: var(--text)">
                <?= session()->getFlashdata('success') ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert-error p-4 rounded-lg mb-4 animate-fadeIn" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2);">
            <div class="flex justify-between items-start">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-3 text-red-500"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
                <button type="button" class="close-flash text-gray-400 hover:text-gray-600 transition-colors duration-200" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    <?php endif; ?>
</div>

    <!-- Search Form (DITAMBAH BORDER) -->
    <div class="glass-card p-4 sm:p-6 rounded-2xl border-l-4" style="border-color: #3b82f6">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-search" style="color: #3b82f6"></i>
            <span style="color: var(--text)">Cari Produk</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <form action="<?= base_url('admin/produk') ?>" method="get" class="space-y-4 sm:space-y-0 sm:flex sm:items-end sm:gap-4">
                <div class="flex-1">
                    <label class="block text-sm font-medium mb-1" style="color:var(--text)">Nama Produk</label>
                    <input type="text" 
                           name="keyword" 
                           class="input-field w-full p-2 sm:p-3 rounded-lg focus:outline-none text-sm sm:text-base" 
                           placeholder="Cari nama produk..."
                           value="<?= esc($keyword ?? '') ?>">
                </div>
                <div class="flex gap-2">
                    <button type="submit" 
                            class="btn-primary px-4 py-2 rounded-lg font-medium flex items-center justify-center gap-2 flex-1 sm:flex-none">
                        <i class="fas fa-search"></i> <span class="hidden sm:inline">Cari</span>
                    </button>
                    <?php if (!empty($keyword)): ?>
                        <a href="<?= base_url('admin/produk') ?>" 
                           class="btn-ghost px-4 py-2 rounded-lg font-medium flex items-center justify-center gap-2 flex-1 sm:flex-none">
                            <i class="fas fa-times"></i> <span class="hidden sm:inline">Reset</span>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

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

    <!-- Mobile Cards View (TIDAK DITAMBAH BORDER) -->
    <div class="block sm:hidden">
        <?php if (!empty($produk)): ?>
            <div class="space-y-4">
                <?php $no = 1; ?>
                <?php foreach($produk as $p): ?>
                <?php
                $stok = $p['stok'];
                $stokClass = '';
                
                if ($stok == 0) {
                    $stokClass = 'bg-red-500/10 text-red-700';
                } elseif ($stok <= 5) {
                    $stokClass = 'bg-yellow-500/10 text-yellow-700';
                } else {
                    $stokClass = 'bg-green-500/10 text-green-700';
                }
                
                // Check expiration
                $expBadge = '';
                if (!empty($p['tanggal_exp'])) {
                    $today = date('Y-m-d');
                    $expDate = $p['tanggal_exp'];
                    $diff = (strtotime($expDate) - strtotime($today)) / (60 * 60 * 24);
                    
                    if ($diff <= 7 && $diff >= 0) {
                        $expBadge = '<span class="ml-2 px-2 py-0.5 text-xs font-semibold rounded-full bg-yellow-500/20 text-yellow-700">Expiring</span>';
                    } elseif ($diff < 0) {
                        $expBadge = '<span class="ml-2 px-2 py-0.5 text-xs font-semibold rounded-full bg-red-500/20 text-red-700">Expired</span>';
                    }
                }
                ?>
                <div class="glass-card p-4 rounded-2xl">
                    <!-- Header -->
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <span class="text-sm" style="color:var(--subtext)">#<?= $no++ ?></span>
                            <h3 class="font-medium"><?= $p['nama_produk'] ?></h3>
                            <p class="text-sm" style="color:var(--subtext)"><?= $p['nama_jenis'] ?></p>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $stokClass ?>">
                                Stok: <?= $stok ?>
                            </span>
                        </div>
                    </div>
                    
                    <!-- Foto dan Info Harga -->
                    <div class="flex items-center gap-4 mb-3">
                        <div class="relative">
                            <img src="<?= base_url('uploads/produk/' . $p['foto_produk']) ?>" 
                                 alt="<?= $p['nama_produk'] ?>" 
                                 class="w-16 h-16 object-cover rounded-lg border"
                                 style="border-color:var(--border)">
                            <div class="absolute -bottom-1 -right-1 p-1 rounded-full bg-white border"
                                 style="border-color:var(--border)">
                                <i class="fas fa-box text-xs" style="color:var(--accent)"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between">
                                <div>
                                    <p class="text-xs" style="color:var(--subtext)">Harga Beli</p>
                                    <p class="text-sm">Rp <?= number_format($p['harga_beli'], 0, ',', '.') ?></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs" style="color:var(--subtext)">Harga Jual</p>
                                    <p class="text-sm font-semibold">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Barcode dan Exp Date -->
                    <div class="grid grid-cols-2 gap-3 mb-3">
                        <div>
                            <p class="text-xs" style="color:var(--subtext)">Exp Date</p>
                            <div class="flex items-center">
                                <p class="text-sm">
                                    <?= !empty($p['tanggal_exp']) ? date('d/m/Y', strtotime($p['tanggal_exp'])) : '-' ?>
                                </p>
                                <?= $expBadge ?>
                            </div>
                        </div>
                        <div>
                            <p class="text-xs" style="color:var(--subtext)">Barcode</p>
                            <?php if (!empty($p['barcode'])): ?>
                                <div class="flex items-center gap-2">
                                    <div class="p-1 bg-white rounded border" style="border-color:var(--border)">
                                        <img src="<?= base_url('admin/barcode/generate/' . $p['barcode']) ?>" 
                                             alt="Barcode <?= $p['barcode'] ?>" 
                                             class="h-5 object-contain">
                                    </div>
                                    <span class="text-xs font-mono truncate" style="color:black"><?= substr($p['barcode'], 0, 12) ?>...</span>
                                </div>
                            <?php else: ?>
                                <span class="text-xs px-2 py-1 rounded-full bg-red-500/10 text-red-700">Belum ada</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Action Buttons - DITAMBAH TOMBOL RIWAYAT -->
                    <div class="flex gap-2 pt-3 border-t" style="border-color:var(--border)">
                        <a href="<?= base_url('admin/produk/edit/' . $p['kode_produk']) ?>" 
                           class="flex-1 px-3 py-2 rounded-lg font-medium text-sm flex items-center justify-center gap-1 transition"
                           style="background:linear-gradient(135deg, #f59e0b, #d97706); color:white;">
                            <i class="fas fa-edit text-xs"></i> Edit
                        </a>
                        <a href="<?= base_url('admin/produk/riwayat-stok/' . $p['kode_produk']) ?>" 
                           class="flex-1 px-3 py-2 rounded-lg font-medium text-sm flex items-center justify-center gap-1 transition"
                           style="background:linear-gradient(135deg, #3b82f6, #2563eb); color:white;">
                            <i class="fas fa-history text-xs"></i> Riwayat
                        </a>
                        <button onclick="confirmDelete('Apakah Anda yakin ingin menghapus produk <?= esc($p['nama_produk']) ?>?', function() { window.location.href = '<?= base_url('admin/produk/delete/' . $p['kode_produk']) ?>' })" 
                           class="btn-danger flex-1 px-3 py-2 rounded-lg font-medium text-sm flex items-center justify-center gap-1">
                            <i class="fas fa-trash text-xs"></i> Hapus
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="glass-card p-8 rounded-2xl text-center">
                <div class="flex flex-col items-center">
                    <div class="p-4 rounded-2xl mb-4" style="background:var(--card); border:1px solid var(--border);">
                        <i class="fas fa-box-open text-4xl" style="color:var(--subtext)"></i>
                    </div>
                    <?php if (!empty($keyword)): ?>
                        <p class="mb-2">Tidak ada produk yang ditemukan</p>
                        <p class="text-sm mb-4" style="color:var(--subtext)">Untuk pencarian: "<?= esc($keyword) ?>"</p>
                        <a href="<?= base_url('admin/produk') ?>" 
                           class="btn-ghost px-4 py-2 rounded-lg font-medium inline-flex items-center gap-2">
                            <i class="fas fa-times"></i> Reset Pencarian
                        </a>
                    <?php else: ?>
                        <p class="mb-4">Belum ada data produk</p>
                        <a href="<?= base_url('admin/produk/create') ?>" 
                           class="btn-primary px-4 py-2 rounded-lg font-medium inline-flex items-center gap-2">
                            <i class="fas fa-plus"></i> Tambah Produk Pertama
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Desktop Table View (DITAMBAH BORDER) -->
    <div class="hidden sm:block">
        <div class="glass-card p-6 rounded-2xl border-l-4" style="border-color: #10b981">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-table" style="color: #10b981"></i>
                <span style="color: var(--text)">Daftar Produk</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="overflow-x-auto">
                    <table class="table-glass w-full rounded-xl overflow-hidden">
                        <thead>
                            <tr>
                                <th class="p-3 text-left text-sm font-medium">No</th>
                                <th class="p-3 text-left text-sm font-medium">Foto</th>
                                <th class="p-3 text-left text-sm font-medium min-w-[150px]">Nama Produk</th>
                                <th class="p-3 text-left text-sm font-medium min-w-[100px]">Jenis</th>
                                <th class="p-3 text-left text-sm font-medium">Harga Beli</th>
                                <th class="p-3 text-left text-sm font-medium">Harga Jual</th>
                                <th class="p-3 text-left text-sm font-medium w-20">Stok</th>
                                <th class="p-3 text-left text-sm font-medium min-w-[120px]">Tanggal Exp</th>
                                <th class="p-3 text-left text-sm font-medium min-w-[120px]">Barcode</th>
                                <th class="p-3 text-left text-sm font-medium min-w-[120px]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($produk)): ?>
                                <?php $no = 1; ?>
                                <?php foreach($produk as $p): ?>
                                <tr>
                                    <td class="p-3 text-sm"><?= $no++ ?></td>
                                    <td class="p-3">
                                        <div class="relative">
                                            <img src="<?= base_url('uploads/produk/' . $p['foto_produk']) ?>" 
                                                 alt="<?= $p['nama_produk'] ?>" 
                                                 class="w-12 h-12 object-cover rounded-lg border"
                                                 style="border-color:var(--border)">
                                            <div class="absolute -bottom-1 -right-1 p-1 rounded-full bg-white border"
                                                 style="border-color:var(--border)">
                                                <i class="fas fa-box text-xs" style="color:var(--accent)"></i>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-3 text-sm">
                                        <div class="font-medium"><?= $p['nama_produk'] ?></div>
                                    </td>
                                    <td class="p-3 text-sm"><?= $p['nama_jenis'] ?></td>
                                    <td class="p-3 text-sm">Rp <?= number_format($p['harga_beli'], 0, ',', '.') ?></td>
                                    <td class="p-3 text-sm font-semibold">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                                    <td class="p-3">
                                        <?php
                                        $stok = $p['stok'];
                                        $stokClass = '';
                                        
                                        if ($stok == 0) {
                                            $stokClass = 'bg-red-500/10 text-red-700';
                                        } elseif ($stok <= 5) {
                                            $stokClass = 'bg-yellow-500/10 text-yellow-700';
                                        } else {
                                            $stokClass = 'bg-green-500/10 text-green-700';
                                        }
                                        ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $stokClass ?>">
                                            <?= $stok ?>
                                        </span>
                                    </td>
                                    <td class="p-3 text-sm">
                                        <div class="flex flex-col">
                                            <?php if (!empty($p['tanggal_exp'])): ?>
                                                <span><?= date('d/m/Y', strtotime($p['tanggal_exp'])) ?></span>
                                                <?php 
                                                $today = date('Y-m-d');
                                                $expDate = $p['tanggal_exp'];
                                                $diff = (strtotime($expDate) - strtotime($today)) / (60 * 60 * 24);
                                                
                                                if ($diff <= 7 && $diff >= 0): ?>
                                                    <span class="mt-1 px-2 py-0.5 text-xs font-semibold rounded-full bg-yellow-500/20 text-yellow-700">
                                                        Expiring Soon
                                                    </span>
                                                <?php elseif ($diff < 0): ?>
                                                    <span class="mt-1 px-2 py-0.5 text-xs font-semibold rounded-full bg-red-500/20 text-red-700">
                                                        Expired
                                                    </span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-sm" style="color:var(--subtext)">-</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="p-3">
                                        <?php if (!empty($p['barcode'])): ?>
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
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-500/10 text-red-700">Belum ada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-3">
                                        <div class="flex flex-col gap-2">
                                            <a href="<?= base_url('admin/produk/edit/' . $p['kode_produk']) ?>" 
                                               class="px-3 py-1 rounded font-medium text-sm flex items-center justify-center gap-1 transition"
                                               style="background:linear-gradient(135deg, #f59e0b, #d97706); color:white;">
                                                <i class="fas fa-edit text-xs"></i> Edit
                                            </a>
                                            <!-- TAMBAHKAN TOMBOL RIWAYAT -->
                                            <a href="<?= base_url('admin/produk/riwayat-stok/' . $p['kode_produk']) ?>" 
                                               class="px-3 py-1 rounded font-medium text-sm flex items-center justify-center gap-1 transition"
                                               style="background:linear-gradient(135deg, #3b82f6, #2563eb); color:white;">
                                                <i class="fas fa-history text-xs"></i> Riwayat
                                            </a>
                                            <button onclick="confirmDelete('Apakah Anda yakin ingin menghapus produk <?= esc($p['nama_produk']) ?>?', function() { window.location.href = '<?= base_url('admin/produk/delete/' . $p['kode_produk']) ?>' })" 
                                                    class="btn-danger px-3 py-1 rounded font-medium text-sm flex items-center justify-center gap-1">
                                                <i class="fas fa-trash text-xs"></i> Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" class="p-8 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="p-4 rounded-2xl mb-4" style="background:var(--card); border:1px solid var(--border);">
                                                <i class="fas fa-box-open text-4xl" style="color:var(--subtext)"></i>
                                            </div>
                                            <?php if (!empty($keyword)): ?>
                                                <p class="mb-2">Tidak ada produk yang ditemukan</p>
                                                <p class="text-sm mb-4" style="color:var(--subtext)">Untuk pencarian: "<?= esc($keyword) ?>"</p>
                                                <a href="<?= base_url('admin/produk') ?>" 
                                                   class="btn-ghost px-4 py-2 rounded-lg font-medium">
                                                    <i class="fas fa-times"></i> Reset Pencarian
                                                </a>
                                            <?php else: ?>
                                                <p class="mb-4">Belum ada data produk</p>
                                                <a href="<?= base_url('admin/produk/create') ?>" 
                                                   class="btn-primary px-4 py-2 rounded-lg font-medium flex items-center gap-2">
                                                    <i class="fas fa-plus"></i> Tambah Produk Pertama
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if(isset($pager)): ?>
                <div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div class="text-sm" style="color:var(--subtext)">
                        Menampilkan <?= $pager->getCurrentPageFirstItem() ?> - <?= $pager->getCurrentPageLastItem() ?> dari <?= $pager->getTotal() ?> data
                    </div>
                    <div class="flex gap-1">
                        <?php if($pager->hasPreviousPage()): ?>
                            <a href="<?= $pager->getPreviousPage() ?>" 
                               class="px-3 py-1 rounded border text-sm transition"
                               style="border-color:var(--border); color:var(--text);">
                                &laquo;
                            </a>
                        <?php endif; ?>
                        
                        <?php for($i = 1; $i <= $pager->getPageCount(); $i++): ?>
                            <a href="<?= $pager->getPageURI($i) ?>" 
                               class="px-3 py-1 rounded border text-sm transition <?= $i == $pager->getCurrentPage() ? 'bg-blue-600 text-white' : '' ?>"
                               style="border-color:var(--border); <?= $i == $pager->getCurrentPage() ? '' : 'color:var(--text);' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                        
                        <?php if($pager->hasNextPage()): ?>
                            <a href="<?= $pager->getNextPage() ?>" 
                               class="px-3 py-1 rounded border text-sm transition"
                               style="border-color:var(--border); color:var(--text);">
                                &raquo;
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk menghapus flash message
    function removeFlashMessage(element) {
        element.classList.add('fade-out');
        setTimeout(() => {
            element.remove();
        }, 500);
    }

    // Setup auto-hide untuk flash messages (5 detik)
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(flash => {
        // Auto-hide setelah 5 detik
        setTimeout(() => {
            removeFlashMessage(flash);
        }, 2000);
    });

    // Setup close button untuk flash messages
    const closeButtons = document.querySelectorAll('.close-flash');
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const flashMessage = this.closest('.flash-message');
            removeFlashMessage(flashMessage);
        });
    });

    // Setup untuk menghapus flash messages ketika halaman diakses via browser back button
    if (performance.navigation.type === 2) {
        // Hapus semua flash messages
        const existingFlash = document.querySelectorAll('.flash-message');
        existingFlash.forEach(flash => {
            removeFlashMessage(flash);
        });
    }
});

// SweetAlert untuk konfirmasi hapus
function confirmDelete(message, callback) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: 'var(--card)',
            color: 'var(--text)',
            backdrop: 'rgba(0, 0, 0, 0.5)'
        }).then((result) => {
            if (result.isConfirmed) {
                callback();
            }
        });
    } else {
        if (confirm(message)) {
            callback();
        }
    }
}
</script>

<style>
/* Animasi untuk fade out flash messages */
.fade-out {
    animation: fadeOut 0.5s ease-out forwards;
}

@keyframes fadeOut {
    from {
        opacity: 1;
        transform: translateX(0);
        height: auto;
        margin-bottom: 1rem;
    }
    to {
        opacity: 0;
        transform: translateX(-100%);
        height: 0;
        margin: 0;
        padding: 0;
        overflow: hidden;
    }
}

/* Close button styling */
.close-flash {
    cursor: pointer;
    background: none;
    border: none;
    font-size: 1rem;
    padding: 0.25rem;
    border-radius: 0.25rem;
    transition: all 0.2s ease;
}

.close-flash:hover {
    background: rgba(0, 0, 0, 0.1);
}

/* Alert styles */
.alert-success {
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.2);
}

.alert-error {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.alert-info {
    background: rgba(59, 130, 246, 0.1);
    border: 1px solid rgba(59, 130, 246, 0.2);
}

/* Animasi untuk glass cards */
.glass-card {
    animation: fadeIn 0.5s ease-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Hover effect untuk tabel rows */
.table-glass tbody tr {
    transition: all 0.2s ease;
}

.table-glass tbody tr:hover {
    background: rgba(59, 130, 246, 0.05) !important;
    transform: translateX(4px);
}

/* Responsive design */
@media (max-width: 768px) {
    .glass-card {
        padding: 1rem !important;
    }
    
    h4 {
        font-size: 1rem !important;
    }
    
    .table-glass th,
    .table-glass td {
        padding: 0.75rem 0.5rem !important;
        font-size: 0.875rem !important;
    }
}
</style>

<?= $this->endSection() ?>