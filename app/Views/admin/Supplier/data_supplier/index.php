<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header dengan statistik -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold" style="color:var(--text)">Data Supplier</h1>
            <p class="text-sm mt-1" style="color:var(--subtext)">
                <i class="fas fa-truck mr-2"></i>Semua supplier yang terdaftar
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?= base_url('admin/supplier/create') ?>"
               class="btn-primary px-4 py-2 rounded-lg text-sm">
                <i class="fas fa-plus mr-2"></i>Tambah Supplier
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

    <!-- Statistik Ringkas -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass-card rounded-xl p-5 border-l-4" style="border-color: #3b82f6">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-truck" style="color: #3b82f6"></i>
                <span style="color: var(--text)">Total Supplier</span>
            </h4>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold"><?= $totalSupplier ?></p>
                        <p class="text-xs mt-1" style="color:var(--subtext)">Jumlah supplier</p>
                    </div>
                    <div class="p-3 rounded-full" style="background:rgba(99, 102, 241, 0.1)">
                        <i class="fas fa-truck text-xl" style="color:var(--accent)"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card rounded-xl p-5 border-l-4" style="border-color: #10b981">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-check-circle" style="color: #10b981"></i>
                <span style="color: var(--text)">Supplier Aktif</span>
            </h4>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-green-500"><?= $activeSupplier ?></p>
                        <p class="text-xs mt-1" style="color:var(--subtext)">Aktif bekerjasama</p>
                    </div>
                    <div class="p-3 rounded-full" style="background:rgba(16, 185, 129, 0.1)">
                        <i class="fas fa-check-circle text-xl text-green-500"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card rounded-xl p-5 border-l-4" style="border-color: #f59e0b">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-exclamation-circle" style="color: #f59e0b"></i>
                <span style="color: var(--text)">Supplier Nonaktif</span>
            </h4>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-yellow-500"><?= $totalSupplier - $activeSupplier ?></p>
                        <p class="text-xs mt-1" style="color:var(--subtext)">Tidak aktif/ditangguhkan</p>
                    </div>
                    <div class="p-3 rounded-full" style="background:rgba(245, 158, 11, 0.1)">
                        <i class="fas fa-exclamation-circle text-xl text-yellow-500"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Supplier -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #10b981">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-list" style="color: #10b981"></i>
            <span style="color: var(--text)">Daftar Semua Supplier</span>
        </h4>
        
        <!-- Search Bar Custom -->
        <div class="mb-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search" style="color:var(--subtext)"></i>
                    </div>
                    <input type="text" id="customSearch" 
                           class="pl-10 pr-4 py-2 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                           style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                           placeholder="Cari supplier...">
                </div>
                <div class="flex items-center gap-3">
                    <select id="statusFilter" class="px-4 py-2 rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                            style="background:var(--input-bg); border-color:var(--border); color:var(--text); min-width: 120px;">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full divide-y rounded-lg" style="border-color:var(--border)">
                <thead>
                    <tr style="background: rgba(99, 102, 241, 0.1)">
                        <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Nama Supplier</th>
                        <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Perusahaan</th>
                        <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Kontak</th>
                        <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Rating</th>
                        <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody id="supplierTableBody" class="divide-y" style="border-color:var(--border)">
                    <?php if(empty($suppliers)): ?>
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center" style="color:var(--subtext)">
                            <i class="fas fa-truck text-4xl mb-2 opacity-50"></i>
                            <p>Belum ada data supplier</p>
                            <a href="<?= base_url('admin/supplier/create') ?>" 
                               class="inline-block mt-3 px-4 py-2 rounded-lg text-sm btn-primary">
                                <i class="fas fa-plus mr-2"></i>Tambah Supplier Pertama
                            </a>
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach($suppliers as $supplier): ?>
                        <tr class="hover:bg-opacity-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="p-2 rounded-lg mr-3" style="background:rgba(59, 130, 246, 0.1)">
                                        <i class="fas fa-hashtag" style="color:#3b82f6"></i>
                                    </div>
                                    <span class="font-medium" style="color:var(--text)">
                                        <?= $supplier['kode_supplier'] ?>
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color:var(--text)">
                                <div class="flex flex-col">
                                    <span class="font-medium"><?= $supplier['nama_supplier'] ?></span>
                                    <span class="text-xs" style="color:var(--subtext)">
                                        ID: <?= $supplier['id_supplier'] ?>
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color:var(--text)">
                                <div class="flex items-center">
                                    <i class="fas fa-building mr-2" style="color:var(--accent)"></i>
                                    <?= $supplier['nama_perusahaan'] ?? '-' ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm" style="color:var(--text)">
                                <div class="space-y-1">
                                    <div class="flex items-center">
                                        <i class="fas fa-phone mr-2 w-4 text-center" style="color:var(--accent)"></i>
                                        <span><?= $supplier['telepon'] ?></span>
                                    </div>
                                    <?php if(!empty($supplier['email'])): ?>
                                    <div class="flex items-center">
                                        <i class="fas fa-envelope mr-2 w-4 text-center" style="color:var(--accent)"></i>
                                        <span class="text-xs"><?= $supplier['email'] ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if($supplier['status_supplier'] == 'aktif'): ?>
                                    <span class="badge px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>Aktif
                                    </span>
                                <?php elseif($supplier['status_supplier'] == 'nonaktif'): ?>
                                    <span class="badge px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-1"></i>Nonaktif
                                    </span>
                                <?php else: ?>
                                    <span class="badge px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>Ditangguhkan
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <?php if($i <= $supplier['rating_supplier']): ?>
                                            <i class="fas fa-star text-yellow-500 text-sm"></i>
                                        <?php else: ?>
                                            <i class="far fa-star text-gray-300 text-sm"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                    <span class="ml-2 text-xs font-medium" style="color:var(--text)">
                                        <?= number_format($supplier['rating_supplier'], 1) ?>
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center gap-2">
                                    <a href="<?= base_url('admin/supplier/detail/'.$supplier['id_supplier']) ?>" 
                                       class="btn-primary px-3 py-1.5 rounded-lg text-xs flex items-center gap-1">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    <a href="<?= base_url('admin/supplier/edit/'.$supplier['id_supplier']) ?>" 
                                       class="px-3 py-1.5 rounded-lg text-xs flex items-center gap-1"
                                       style="background:rgba(245, 158, 11, 0.1); color:#f59e0b; border:1px solid rgba(245, 158, 11, 0.3)">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <button type="button" 
                                            onclick="confirmDeleteSupplier(<?= $supplier['id_supplier'] ?>, '<?= addslashes($supplier['nama_supplier']) ?>')" 
                                            class="px-3 py-1.5 rounded-lg text-xs flex items-center gap-1"
                                            style="background:rgba(239, 68, 68, 0.1); color:#ef4444; border:1px solid rgba(239, 68, 68, 0.3)">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if(!empty($suppliers)): ?>
        <!-- INFO JUMLAH SUPPLIER TANPA PAGINATION -->
        <div class="mt-6 pt-4 border-t" style="border-color:var(--border)">
            <div class="text-sm" style="color:var(--subtext)">
                <i class="fas fa-info-circle mr-1"></i>
                Menampilkan <?= count($suppliers) ?> supplier
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Tambahkan style untuk animasi fade out -->
<style>
/* Animasi untuk fade out */
.fade-out {
    animation: fadeOut 0.5s ease-out forwards;
}

@keyframes fadeOut {
    from {
        opacity: 1;
        transform: translateX(0);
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
</style>

<?= $this->section('scripts') ?>
<script>
// Search functionality
document.getElementById('customSearch').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#supplierTableBody tr');
    let visibleCount = 0;
    
    rows.forEach(row => {
        if (row.querySelector('td[colspan]')) return;
        
        const text = row.textContent.toLowerCase();
        if (text.includes(filter)) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    const countDisplay = document.querySelector('.text-sm i.fa-info-circle')?.parentElement;
    if (countDisplay) {
        countDisplay.innerHTML = `<i class="fas fa-info-circle mr-1"></i>Menampilkan ${visibleCount} supplier`;
    }
});

// Filter by status
document.getElementById('statusFilter').addEventListener('change', function() {
    const filterValue = this.value;
    const rows = document.querySelectorAll('#supplierTableBody tr');
    let visibleCount = 0;
    
    rows.forEach(row => {
        if (row.querySelector('td[colspan]')) return;
        
        const statusCell = row.querySelector('td:nth-child(5)');
        if (!statusCell) return;
        
        const statusBadge = statusCell.querySelector('.badge');
        let statusText = '';
        
        if (statusBadge) {
            if (statusBadge.classList.contains('bg-green-100')) statusText = 'aktif';
            else if (statusBadge.classList.contains('bg-red-100')) statusText = 'nonaktif';
        }
        
        let shouldShow = false;
        
        if (filterValue === '') {
            shouldShow = true;
        } else if (filterValue === 'aktif' && statusText === 'aktif') {
            shouldShow = true;
        } else if (filterValue === 'nonaktif' && statusText === 'nonaktif') {
            shouldShow = true;
        }
        
        if (shouldShow) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    const countDisplay = document.querySelector('.text-sm i.fa-info-circle')?.parentElement;
    if (countDisplay) {
        countDisplay.innerHTML = `<i class="fas fa-info-circle mr-1"></i>Menampilkan ${visibleCount} supplier`;
    }
});

// Konfirmasi Hapus Supplier - Menggunakan modal universal dari layout
function confirmDeleteSupplier(id, name) {
    // Panggil fungsi confirmDelete dari layout admin
    window.confirmDelete(`Apakah Anda yakin ingin menghapus supplier "${name}"?`, function() {
        window.location.href = '<?= base_url("admin/supplier/delete/") ?>' + id;
    });
}

// ========== FLASH MESSAGE HANDLING ==========
document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk menghapus flash message
    function removeFlashMessage(element) {
        element.classList.add('fade-out');
        setTimeout(() => {
            element.remove();
        }, 500);
    }

    // Setup auto-hide untuk flash messages (2 detik seperti di jenis produk)
    const flashMessages = document.querySelectorAll('.flash-message, .alert-error');
    flashMessages.forEach(flash => {
        // Auto-hide setelah 2 detik
        setTimeout(() => {
            removeFlashMessage(flash);
        }, 2000);
    });

    // Setup close button untuk flash messages
    const closeButtons = document.querySelectorAll('.close-flash');
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const flashMessage = this.closest('.flash-message, .alert-error');
            removeFlashMessage(flashMessage);
        });
    });

    // Jika halaman diakses via browser back button, hapus flash messages
    if (performance.navigation.type === 2) {
        const existingFlash = document.querySelectorAll('.flash-message, .alert-error');
        existingFlash.forEach(flash => {
            removeFlashMessage(flash);
        });
    }
});
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>