<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6 animate-fadeIn">
    <!-- Header dan Tombol Tambah -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #3b82f6">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-users" style="color: #3b82f6"></i>
            <span style="color: var(--text)">Data Kasir</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <p class="text-sm" style="color:var(--subtext)">Kelola data kasir Jimbo Mart</p>
                </div>
                <a href="<?= base_url('admin/kasir/create') ?>" 
                   class="btn-primary px-4 py-2 rounded-lg font-medium flex items-center gap-2 transition-all duration-200 hover:scale-105">
                    <i class="fas fa-plus"></i> Tambah Kasir
                </a>
            </div>
        </div>
    </div>

    <!-- Flash Message -->
    <div id="flash-messages-container">
        <?php if(session()->getFlashdata('success')): ?>
        <div class="flash-message glass-card rounded-xl p-4 border-l-4 mb-4 animate-fadeIn" style="border-color: #10b981">
            <div class="flex justify-between items-start">
                <div class="flex items-center gap-2">
                    <i class="fas fa-check-circle" style="color: #10b981"></i>
                    <h4 class="text-lg font-semibold" style="color: var(--text)">Notifikasi</h4>
                </div>
                <button type="button" class="close-flash text-gray-400 hover:text-gray-600 transition-colors duration-200" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="space-y-2 mt-2" style="color: var(--text)">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-3 text-green-500"></i>
                    <?= session()->getFlashdata('success') ?>
                </div>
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
                <button type="button" class="close-flash text-gray-400 hover:text-gray-600 transition-colors duration-200" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="space-y-2 mt-2" style="color: var(--text)">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-3 text-red-500"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Table -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #8b5cf6">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-table" style="color: #8b5cf6"></i>
            <span style="color: var(--text)">Daftar Kasir</span>
            <span class="text-sm ml-auto" style="color: var(--subtext)">
                Total: <?= count($kasir) ?> Kasir
            </span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div class="overflow-x-auto">
                <table class="table-glass w-full rounded-xl overflow-hidden">
                    <thead>
                        <tr>
                            <th class="p-4 text-left text-sm font-medium" style="color: var(--text)">No</th>
                            <th class="p-4 text-left text-sm font-medium" style="color: var(--text)">Username</th>
                            <th class="p-4 text-left text-sm font-medium" style="color: var(--text)">Nama Lengkap</th>
                            <th class="p-4 text-left text-sm font-medium" style="color: var(--text)">Shift</th>
                            <th class="p-4 text-left text-sm font-medium" style="color: var(--text)">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach($kasir as $k): ?>
                        <tr>
                            <td class="p-4 text-sm"><?= $no++ ?></td>
                            <td class="p-4 text-sm font-medium">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-user text-blue-400"></i>
                                    <?= $k['username'] ?>
                                </div>
                            </td>
                            <td class="p-4 text-sm">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-id-card text-green-400"></i>
                                    <?= $k['nama_lengkap'] ?>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="badge-success px-3 py-1 rounded-full text-xs flex items-center gap-1">
                                    <i class="fas fa-clock"></i>
                                    Shift <?= $k['shift'] ?> (<?= $k['shift'] == '1' ? '07.00-15.00' : '15.00-23.00' ?>)
                                </span>
                            </td>
                            <td class="p-4 text-sm font-medium">
                                <div class="flex items-center gap-4">
                                    <a href="<?= base_url('admin/kasir/edit/' . $k['kode_login']) ?>" 
                                       class="flex items-center gap-1 text-yellow-600 hover:text-yellow-700 transition-all duration-200 hover:scale-105"
                                       style="color:var(--accent)">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="javascript:void(0)" 
                                       class="flex items-center gap-1 text-red-600 hover:text-red-700 transition-all duration-200 hover:scale-105"
                                       onclick="confirmDelete('Apakah Anda yakin ingin menghapus kasir <?= esc($k['nama_lengkap']) ?>?', function() { window.location.href = '<?= base_url('admin/kasir/delete/' . $k['kode_login']) ?>' })">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Information Card -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #f59e0b">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-info-circle" style="color: #f59e0b"></i>
            <span style="color: var(--text)">Informasi Kasir</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex items-center gap-3 p-3 glass-card rounded-lg">
                    <div class="p-2 rounded-lg bg-blue-500/10">
                        <i class="fas fa-user-clock text-blue-500"></i>
                    </div>
                    <div>
                        <p class="text-xs" style="color:var(--subtext)">Total Kasir</p>
                        <p class="font-semibold"><?= count($kasir) ?> Orang</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 p-3 glass-card rounded-lg">
                    <div class="p-2 rounded-lg bg-green-500/10">
                        <i class="fas fa-sun text-green-500"></i>
                    </div>
                    <div>
                        <p class="text-xs" style="color:var(--subtext)">Shift Pagi</p>
                        <p class="font-semibold"><?= count(array_filter($kasir, function($k) { return $k['shift'] == '1'; })) ?> Kasir</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 p-3 glass-card rounded-lg">
                    <div class="p-2 rounded-lg bg-purple-500/10">
                        <i class="fas fa-moon text-purple-500"></i>
                    </div>
                    <div>
                        <p class="text-xs" style="color:var(--subtext)">Shift Malam</p>
                        <p class="font-semibold"><?= count(array_filter($kasir, function($k) { return $k['shift'] == '2'; })) ?> Kasir</p>
                    </div>
                </div>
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

function confirmDelete(message, callback) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'glass-card'
            }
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

/* Badge styling */
.badge-success {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
    border: 1px solid rgba(16, 185, 129, 0.2);
}

/* Action buttons styling */
.table-glass a {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 8px;
    border-radius: 6px;
    transition: all 0.2s ease;
}

.table-glass a:hover {
    background: rgba(0, 0, 0, 0.05);
}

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
        border: none;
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
}

.close-flash:hover {
    background: rgba(0, 0, 0, 0.1);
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
    
    .table-glass .flex.items-center.gap-4 {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px !important;
    }
}
</style>

<?= $this->endSection() ?>