<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #3b82f6">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-layer-group" style="color: #3b82f6"></i>
            <span style="color: var(--text)">Jenis Produk</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div>
                <p class="text-sm" style="color:var(--subtext)">Kelola kategori produk Jimbo Mart</p>
            </div>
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
            <div class="flash-message glass-card rounded-xl p-4 border-l-4 mb-4 animate-fadeIn" style="border-color: #ef4444">
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-exclamation-circle" style="color: #ef4444"></i>
                        <h4 class="text-lg font-semibold" style="color: var(--text)">Error</h4>
                    </div>
                    <button type="button" class="close-flash text-gray-400 hover:text-gray-600" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="space-y-2 mt-2" style="color: var(--text)">
                    <?= session()->getFlashdata('error') ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Form Tambah Jenis Produk -->
    <div class="glass-card p-6 rounded-2xl border-l-4" style="border-color: #8b5cf6">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-plus-circle" style="color: #8b5cf6"></i>
            <span style="color: var(--text)">Tambah Jenis Produk Baru</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-3 rounded-xl bg-blue-500/10">
                    <i class="fas fa-layer-group text-blue-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm mt-1" style="color:var(--subtext)">Tambahkan kategori produk baru</p>
                </div>
            </div>
            <form action="<?= base_url('admin/jenis-produk/store') ?>" method="post" class="flex flex-col sm:flex-row gap-3" id="form-tambah-jenis">
                <input type="text" 
                       name="nama_jenis" 
                       class="input-field flex-1 p-3 rounded-lg focus:outline-none" 
                       placeholder="Masukkan nama jenis produk" 
                       required>
                <button type="submit" class="btn-primary px-4 py-3 rounded-lg font-medium">
                    <i class="fas fa-plus mr-2"></i>Tambah Jenis
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Jenis Produk -->
    <div class="glass-card p-6 rounded-2xl border-l-4" style="border-color: #10b981">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-table" style="color: #10b981"></i>
            <span style="color: var(--text)">Daftar Jenis Produk</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <?php if (!empty($jenis_produk)): ?>
                <div class="overflow-x-auto">
                    <table class="table-glass w-full rounded-xl overflow-hidden">
                        <thead>
                            <tr>
                                <th class="p-4 text-left text-sm font-medium">No</th>
                                <th class="p-4 text-left text-sm font-medium">Nama Jenis</th>
                                <th class="p-4 text-left text-sm font-medium">Jumlah Produk</th>
                                <th class="p-4 text-left text-sm font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach($jenis_produk as $jp): ?>
                            <?php $produkCount = $produk_counts[$jp['kode_jenis']] ?? 0; ?>
                            <tr>
                                <td class="p-4 text-sm"><?= $no++ ?></td>
                                <td class="p-4 text-sm font-medium"><?= $jp['nama_jenis'] ?></td>
                                <td class="p-4">
                                    <span class="badge px-3 py-1 rounded-full text-xs <?= $produkCount > 0 ? 'badge-success' : 'badge-danger' ?>">
                                        <i class="fas fa-box mr-1"></i><?= $produkCount ?> produk
                                    </span>
                                </td>
                                <td class="p-4">
                                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                                        <!-- Form Edit -->
                                        <form action="<?= base_url('admin/jenis-produk/update/' . $jp['kode_jenis']) ?>" 
                                              method="post" 
                                              class="flex flex-col sm:flex-row gap-2 flex-1 w-full form-edit-jenis">
                                            <input type="text" 
                                                   name="nama_jenis" 
                                                   value="<?= $jp['nama_jenis'] ?>" 
                                                   class="input-field flex-1 p-2 rounded focus:outline-none" 
                                                   required>
                                            <button type="submit" 
                                                    class="px-4 py-2 rounded font-medium whitespace-nowrap transition"
                                                    style="background:linear-gradient(135deg, #f59e0b, #d97706); color:white;">
                                                <i class="fas fa-edit mr-2"></i>Update
                                            </button>
                                        </form>
                                        
                                        <!-- Tombol Hapus -->
                                        <?php if($produkCount == 0): ?>
                                            <button onclick="confirmDelete('Apakah Anda yakin ingin menghapus jenis produk <?= esc($jp['nama_jenis']) ?>?', function() { window.location.href = '<?= base_url('admin/jenis-produk/delete/' . $jp['kode_jenis']) ?>' })" 
                                                    class="btn-danger px-4 py-2 rounded font-medium whitespace-nowrap mt-2 sm:mt-0">
                                                <i class="fas fa-trash mr-2"></i>Hapus
                                            </button>
                                        <?php else: ?>
                                            <button class="px-4 py-2 rounded font-medium whitespace-nowrap mt-2 sm:mt-0 cursor-not-allowed opacity-60"
                                                    style="background:rgba(239, 68, 68, 0.3); color:var(--text); border:1px solid var(--border);"
                                                    title="Tidak dapat dihapus karena ada <?= $produkCount ?> produk yang menggunakan jenis ini">
                                                <i class="fas fa-trash mr-2"></i>Hapus
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <div class="p-6 rounded-2xl mb-4" style="background:var(--card); border:1px solid var(--border);">
                        <i class="fas fa-box-open text-4xl mb-4" style="color:var(--subtext)"></i>
                        <p class="text-lg font-medium mb-2">Belum ada data jenis produk</p>
                        <p class="text-sm mb-4" style="color:var(--subtext)">Mulai dengan menambahkan jenis produk baru di atas</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* Responsive styles untuk form edit */
    @media (max-width: 640px) {
        [type="text"] {
            min-width: 100% !important;
        }
    }
    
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

        // Setup form submission untuk menghapus flash messages lama
        const forms = document.querySelectorAll('#form-tambah-jenis, .form-edit-jenis');
        forms.forEach(form => {
            form.addEventListener('submit', function() {
                // Hapus semua flash messages sebelum submit form baru
                const existingFlash = document.querySelectorAll('.flash-message');
                existingFlash.forEach(flash => {
                    removeFlashMessage(flash);
                });
            });
        });

        // Jika halaman diakses via browser back button, hapus flash messages
        if (performance.navigation.type === 2) {
            // Hapus semua flash messages
            const existingFlash = document.querySelectorAll('.flash-message');
            existingFlash.forEach(flash => {
                removeFlashMessage(flash);
            });
        }
    });
</script>

<?= $this->endSection() ?>