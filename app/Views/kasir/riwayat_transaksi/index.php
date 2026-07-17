<?= $this->extend('layout/kasir') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="glass-card rounded-2xl p-6 border-l-4" style="border-color: var(--accent)">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold flex items-center gap-3" style="color: var(--text)">
                    <i class="fas fa-history" style="color: var(--accent)"></i> 
                    Riwayat Transaksi Saya
                </h1>
                <p class="text-sm mt-1" style="color: var(--subtext)">
                    <i class="fas fa-user-circle text-blue-400 mr-1"></i>
                    Semua transaksi yang Anda proses akan ditampilkan di sini
                </p>
            </div>
            <div class="text-sm px-4 py-2 rounded-lg" style="background: var(--bg); color: var(--subtext); border: 1px solid var(--border)">
                <i class="fas fa-calendar-alt mr-2"></i>
                <?= date('d F Y') ?>
            </div>
        </div>
    </div>

    <!-- Stats Cards - DISEDERHANAKAN -->
    <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
        <!-- Hanya Total Transaksi -->
        <div class="glass-card rounded-2xl p-4 border-l-4" style="border-color: #3b82f6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm" style="color: var(--subtext)">Total Transaksi Anda</p>
                    <h3 class="text-2xl font-bold mt-1" style="color: var(--text)"><?= count($transaksi) ?></h3>
                </div>
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background: rgba(59, 130, 246, 0.1)">
                    <i class="fas fa-receipt text-blue-500 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Card -->
    <div class="glass-card rounded-2xl p-6 border-l-4" style="border-color: var(--accent)">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium mb-2" style="color: var(--subtext)">
                    <i class="fas fa-search mr-2"></i> Cari Transaksi
                </label>
                <input type="text"
                       id="search-transaction"
                       class="w-full px-4 py-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Cari berdasarkan kode transaksi..."
                       style="background: var(--bg); color: var(--text); border: 1px solid var(--border)"
                       onkeydown="if(event.key === 'Enter') performSearch()">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2" style="color: var(--subtext)">
                    <i class="fas fa-filter mr-2"></i> Filter Tanggal
                </label>
                <input type="date" 
                       id="filter-date" 
                       class="px-4 py-2 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       style="background: var(--bg); color: var(--text); border: 1px solid var(--border)">
            </div>
            <div class="flex items-end gap-2">
                <button onclick="performSearch()"
                        class="h-10 px-4 rounded-lg font-medium flex items-center gap-2"
                        style="background: var(--button); color: white">
                    <i class="fas fa-search"></i> Cari
                </button>
                <button onclick="resetFilters()"
                        class="h-10 px-4 rounded-lg font-medium flex items-center gap-2"
                        style="background: var(--bg); color: var(--text); border: 1px solid var(--border)">
                    <i class="fas fa-redo"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="glass-card rounded-2xl p-6 border-l-4" style="border-color: var(--accent)">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y table-glass">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--subtext)">
                            <i class="fas fa-hashtag mr-2"></i> Kode Transaksi
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--subtext)">
                            <i class="fas fa-money-bill mr-2"></i> Total
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--subtext)">
                            <i class="fas fa-credit-card mr-2"></i> Bayar
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--subtext)">
                            <i class="fas fa-coins mr-2"></i> Kembalian
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--subtext)">
                            <i class="fas fa-clock mr-2"></i> Shift
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--subtext)">
                            <i class="fas fa-calendar mr-2"></i> Waktu
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: var(--subtext)">
                            <i class="fas fa-cog mr-2"></i> Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="border-color:var(--border)">
                    <?php if (!empty($transaksi)): ?>
                        <?php foreach($transaksi as $t): ?>
                        <tr class="hover:bg-opacity-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium" style="color: var(--text)">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: rgba(59, 130, 246, 0.1)">
                                            <i class="fas fa-receipt text-blue-500 text-sm"></i>
                                        </div>
                                        <span class="font-mono text-sm"><?= $t['kode_transaksi'] ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-bold" style="color: var(--text)">
                                    Rp <?= number_format($t['total'], 0, ',', '.') ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div style="color: var(--text)">
                                    Rp <?= number_format($t['bayar'], 0, ',', '.') ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-semibold text-green-500">
                                    <i class="fas fa-coins mr-1"></i>
                                    Rp <?= number_format($t['kembalian'], 0, ',', '.') ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full" 
                                      style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.3)">
                                    <i class="fas fa-clock mr-1"></i>
                                    Shift <?= $t['shift'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm" style="color: var(--text)">
                                    <div><?= date('d M Y', strtotime($t['created_at'])) ?></div>
                                    <div class="text-xs" style="color: var(--subtext)"><?= date('H:i', strtotime($t['created_at'])) ?> WITA</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex gap-2">
                                    <a href="<?= base_url('kasir/riwayat-transaksi/detail/' . $t['kode_transaksi']) ?>" 
                                       class="px-3 py-1.5 rounded-lg font-medium text-xs flex items-center gap-2 transition-all duration-200 hover:scale-105"
                                       style="background: var(--button); color: white">
                                        <i class="fas fa-eye text-xs"></i> Detail
                                    </a>
                                    <a href="<?= base_url('kasir/riwayat-transaksi/print/' . $t['kode_transaksi']) ?>" 
                                       target="_blank" 
                                       class="px-3 py-1.5 rounded-lg font-medium text-xs flex items-center gap-2 transition-all duration-200 hover:scale-105"
                                       style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white">
                                        <i class="fas fa-print text-xs"></i> Print
                                    </a>
                                    <?php if (strtotime($t['created_at']) > strtotime('-1 hour')): ?>
                
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 rounded-full flex items-center justify-center mb-4" style="background: var(--bg); border: 1px solid var(--border)">
                                        <i class="fas fa-receipt text-3xl" style="color: var(--subtext)"></i>
                                    </div>
                                    <p class="text-lg font-medium" style="color: var(--text)">Belum ada riwayat transaksi</p>
                                    <p class="mt-1" style="color: var(--subtext)">Transaksi yang Anda lakukan akan muncul di sini</p>
                                    <p class="text-xs mt-4" style="color: var(--subtext)">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Mulai dengan melakukan transaksi pertama Anda!
                                    </p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination Card -->
        <?php if (!empty($transaksi) && isset($pager)): ?>
        <div class="flex items-center justify-between border-t pt-4 mt-6" style="border-color:var(--border)">
            <div class="text-sm" style="color: var(--subtext)">
                Menampilkan <span class="font-semibold" style="color: var(--text)"><?= count($transaksi) ?></span> transaksi
            </div>
            <div class="flex gap-2">
                <?php if ($pager->hasPrevious()): ?>
                <a href="<?= $pager->getPrevious() ?>" 
                   class="px-3 py-1.5 rounded-lg text-sm font-medium flex items-center gap-2 hover:opacity-80 transition-all"
                   style="background: var(--bg); color: var(--text); border: 1px solid var(--border)">
                    <i class="fas fa-chevron-left"></i> Sebelumnya
                </a>
                <?php endif; ?>
                
                <?php if ($pager->hasNext()): ?>
                <a href="<?= $pager->getNext() ?>" 
                   class="px-3 py-1.5 rounded-lg text-sm font-medium flex items-center gap-2 hover:opacity-80 transition-all"
                   style="background: var(--bg); color: var(--text); border: 1px solid var(--border)">
                    Selanjutnya <i class="fas fa-chevron-right"></i>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Quick Actions Cards - DISEDERHANAKAN (Hanya Transaksi Baru) -->
    <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
        <!-- Transaksi Baru Card -->
        <div class="glass-card rounded-2xl p-6 border-l-4" style="border-color: #8b5cf6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background: rgba(139, 92, 246, 0.1)">
                    <i class="fas fa-shopping-cart text-purple-500 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold" style="color: var(--text)">Transaksi Baru</h3>
                    <p class="text-xs" style="color: var(--subtext)">Buat transaksi baru untuk melanjutkan pekerjaan</p>
                </div>
            </div>
            <a href="<?= base_url('kasir/transaksi') ?>" 
               class="w-full py-3 rounded-lg font-medium flex items-center justify-center gap-2 hover:scale-105 transition-all"
               style="background: var(--button); color: white">
                <i class="fas fa-plus"></i> Buat Transaksi Baru
            </a>
        </div>
    </div>
</div>

<script>
// **FUNGSI UNTUK FILTER DAN PENCARIAN**
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-transaction');
    const filterDate = document.getElementById('filter-date');

    // Set nilai filter dari URL jika ada
    const urlParams = new URLSearchParams(window.location.search);
    const searchParam = urlParams.get('search');
    const dateParam = urlParams.get('date');

    if (searchParam && searchInput) {
        searchInput.value = searchParam;
    }

    if (dateParam && filterDate) {
        filterDate.value = dateParam;
    }
});

function resetFilters() {
    window.location.href = '<?= base_url('kasir/riwayat-transaksi') ?>';
}

function performSearch() {
    const searchInput = document.getElementById('search-transaction');
    const filterDate = document.getElementById('filter-date');

    const searchValue = searchInput ? searchInput.value.trim() : '';
    const dateValue = filterDate ? filterDate.value : '';

    let url = '<?= base_url('kasir/riwayat-transaksi') ?>';
    const params = [];

    if (searchValue) {
        params.push('search=' + encodeURIComponent(searchValue));
    }

    if (dateValue) {
        params.push('date=' + encodeURIComponent(dateValue));
    }

    if (params.length > 0) {
        url += '?' + params.join('&');
    }

    window.location.href = url;
}

// **FUNGSI UNTUK DETAIL TRANSAKSI DENGAN MODAL**
function showTransactionDetail(kodeTransaksi) {
    if (typeof Swal !== 'undefined') {
        // Tampilkan loading
        Swal.fire({
            title: 'Memuat Detail...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        // Fetch data detail transaksi
        fetch(`<?= base_url('kasir/riwayat-transaksi/detail-ajax/') ?>${kodeTransaksi}`)
            .then(response => response.json())
            .then(data => {
                Swal.close();
                
                if (data.success) {
                    const transaksi = data.data;
                    const items = data.items || [];
                    
                    Swal.fire({
                        title: `Detail Transaksi: ${transaksi.kode_transaksi}`,
                        html: `
                            <div class="text-left text-sm">
                                <div class="p-4 rounded-lg mb-4" style="background: var(--bg); border: 1px solid var(--border)">
                                    <div class="grid grid-cols-2 gap-4 mb-3">
                                        <div>
                                            <div class="text-xs" style="color: var(--subtext)">Kode Transaksi</div>
                                            <div class="font-bold" style="color: var(--text)">${transaksi.kode_transaksi}</div>
                                        </div>
                                        <div>
                                            <div class="text-xs" style="color: var(--subtext)">Tanggal</div>
                                            <div class="font-bold" style="color: var(--text)">${new Date(transaksi.created_at).toLocaleDateString('id-ID', { 
                                                weekday: 'long', 
                                                year: 'numeric', 
                                                month: 'long', 
                                                day: 'numeric',
                                                hour: '2-digit',
                                                minute: '2-digit'
                                            })}</div>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-3 gap-4">
                                        <div>
                                            <div class="text-xs" style="color: var(--subtext)">Total</div>
                                            <div class="font-bold" style="color: #3b82f6">Rp ${formatNumber(transaksi.total)}</div>
                                        </div>
                                        <div>
                                            <div class="text-xs" style="color: var(--subtext)">Bayar</div>
                                            <div class="font-bold" style="color: #10b981">Rp ${formatNumber(transaksi.bayar)}</div>
                                        </div>
                                        <div>
                                            <div class="text-xs" style="color: var(--subtext)">Kembalian</div>
                                            <div class="font-bold" style="color: #ef4444">Rp ${formatNumber(transaksi.kembalian)}</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="font-semibold mb-2" style="color: var(--text)">Daftar Produk:</div>
                                    <div class="max-h-48 overflow-y-auto rounded-lg p-3" style="background: var(--bg); border: 1px solid var(--border)">
                                        ${items.length > 0 ? items.map(item => `
                                            <div class="flex justify-between items-center py-2 border-b" style="border-color:var(--border)">
                                                <div class="flex-1">
                                                    <div class="font-medium text-sm" style="color: var(--text)">${item.nama_produk}</div>
                                                    <div class="text-xs" style="color: var(--subtext)">${item.qty} x Rp ${formatNumber(item.harga)}</div>
                                                </div>
                                                <div class="font-semibold" style="color: var(--text)">
                                                    Rp ${formatNumber(item.subtotal)}
                                                </div>
                                            </div>
                                        `).join('') : '<div class="text-center py-4" style="color: var(--subtext)">Tidak ada data produk</div>'}
                                    </div>
                                </div>
                                
                                <div class="flex justify-between items-center border-t pt-3" style="border-color:var(--border)">
                                    <div class="text-xs" style="color: var(--subtext)">
                                        <i class="fas fa-user mr-1"></i> Kasir: ${transaksi.nama_kasir || '<?= session()->get("nama_lengkap") ?>'}
                                    </div>
                                    <div class="text-xs" style="color: var(--subtext)">
                                        Shift: ${transaksi.shift}
                                    </div>
                                </div>
                            </div>
                        `,
                        icon: 'info',
                        showCancelButton: true,
                        confirmButtonColor: '#3b82f6',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: '<i class="fas fa-print mr-2"></i> Print Nota',
                        cancelButtonText: '<i class="fas fa-times mr-2"></i> Tutup',
                        width: '520px',
                        showCloseButton: true,
                        customClass: {
                            popup: 'glass-card',
                            confirmButton: 'animated-button',
                            cancelButton: 'animated-button'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Buka halaman print
                            window.open(`<?= base_url('kasir/riwayat-transaksi/print/') ?>${kodeTransaksi}`, '_blank');
                        }
                    });
                } else {
                    showAlert('Error', data.message || 'Gagal memuat detail transaksi', 'error');
                }
            })
            .catch(error => {
                Swal.close();
                showAlert('Error', 'Terjadi kesalahan saat memuat detail transaksi', 'error');
            });
    }
}

// **FUNGSI BANTUAN**
function formatNumber(number) {
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function showAlert(title, text, icon) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: title,
            text: text,
            icon: icon,
            confirmButtonText: 'OK',
            confirmButtonColor: '#3b82f6',
            allowOutsideClick: false,
            focusConfirm: true
        });
    } else {
        alert(title + ': ' + text);
    }
}

// **ANIMASI UNTUK TABEL**
document.addEventListener('DOMContentLoaded', function() {
    // Animasi untuk baris tabel
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.05}s`;
        row.classList.add('animate-fadeIn');
    });
    
    // Highlight baris transaksi baru (dibuat hari ini)
    const today = new Date().toLocaleDateString('id-ID');
    tableRows.forEach(row => {
        const dateCell = row.querySelector('td:nth-child(6)');
        if (dateCell) {
            const rowDate = new Date(dateCell.textContent.split(' ')[0]).toLocaleDateString('id-ID');
            if (rowDate === today) {
                row.style.background = 'rgba(16, 185, 129, 0.05)';
                row.style.borderLeft = '4px solid #10b981';
            }
        }
    });
});
</script>

<style>
/* **ANIMASI UNTUK TABEL** */
@keyframes fadeInRow {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

tbody tr {
    animation: fadeInRow 0.3s ease-out forwards;
}

/* **STYLING UNTUK TABEL KASIR** */
.table-kasir {
    border-radius: 12px;
    overflow: hidden;
}

.table-kasir th {
    background: rgba(99, 102, 241, 0.1);
    backdrop-filter: blur(10px);
}

.table-kasir tr:hover {
    background: rgba(99, 102, 241, 0.05) !important;
    transform: translateX(4px);
    transition: all 0.2s ease;
}

/* **RESPONSIVE DESIGN** */
@media (max-width: 768px) {
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .table-kasir {
        min-width: 800px;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 4px;
    }
    
    .action-buttons a {
        width: 100%;
        justify-content: center;
    }
}

/* **SCROLLBAR CUSTOM** */
.table-responsive::-webkit-scrollbar {
    height: 6px;
}

.table-responsive::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.05);
    border-radius: 3px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: rgba(99, 102, 241, 0.3);
    border-radius: 3px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: rgba(99, 102, 241, 0.5);
}
</style>

<?= $this->endSection() ?>