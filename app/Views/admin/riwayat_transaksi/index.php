<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header dengan statistik (TIDAK DITAMBAH BORDER) -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold" style="color:var(--text)">Riwayat Transaksi</h1>
            <p class="text-sm mt-1" style="color:var(--subtext)">
                <i class="fas fa-history mr-2"></i>Semua transaksi yang tercatat
            </p>
        </div>

    </div>

    <!-- Statistik Ringkas (DITAMBAH BORDER pada semua 4 cards) -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Total Transaksi -->
        <div class="glass-card rounded-xl p-5 border-l-4" style="border-color: #3b82f6">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-receipt" style="color: #3b82f6"></i>
                <span style="color: var(--text)">Total Transaksi</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold"><?= count($transaksi) ?></p>
                        <p class="text-xs mt-1" style="color:var(--subtext)">Jumlah transaksi</p>
                    </div>
                    <div class="p-3 rounded-full" style="background:rgba(99, 102, 241, 0.1)">
                        <i class="fas fa-receipt text-xl" style="color:var(--accent)"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="glass-card rounded-xl p-5 border-l-4" style="border-color: #10b981">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-money-bill-wave" style="color: #10b981"></i>
                <span style="color: var(--text)">Total Pendapatan</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-green-500">
                            Rp <?= number_format(array_sum(array_column($transaksi, 'total')), 0, ',', '.') ?>
                        </p>
                        <p class="text-xs mt-1" style="color:var(--subtext)">Total pendapatan</p>
                    </div>
                    <div class="p-3 rounded-full" style="background:rgba(16, 185, 129, 0.1)">
                        <i class="fas fa-money-bill-wave text-xl text-green-500"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shift Aktif -->
        <div class="glass-card rounded-xl p-5 border-l-4" style="border-color: #f59e0b">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-clock" style="color: #f59e0b"></i>
                <span style="color: var(--text)">Shift Aktif</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold">
                            <?= count(array_unique(array_column($transaksi, 'shift'))) ?>
                        </p>
                        <p class="text-xs mt-1" style="color:var(--subtext)">Jumlah shift</p>
                    </div>
                    <div class="p-3 rounded-full" style="background:rgba(245, 158, 11, 0.1)">
                        <i class="fas fa-clock text-xl text-yellow-500"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kasir Aktif -->
        <div class="glass-card rounded-xl p-5 border-l-4" style="border-color: #8b5cf6">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-users" style="color: #8b5cf6"></i>
                <span style="color: var(--text)">Kasir Aktif</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold">
                            <?= count(array_unique(array_column($transaksi, 'nama_lengkap'))) ?>
                        </p>
                        <p class="text-xs mt-1" style="color:var(--subtext)">Jumlah kasir</p>
                    </div>
                    <div class="p-3 rounded-full" style="background:rgba(139, 92, 246, 0.1)">
                        <i class="fas fa-users text-xl text-purple-500"></i>
                    </div>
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

    <!-- Table (DITAMBAH BORDER) -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #10b981">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-table" style="color: #10b981"></i>
            <span style="color: var(--text)">Daftar Transaksi</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div class="overflow-x-auto">
                <table class="table-glass min-w-full divide-y rounded-lg overflow-hidden">
                    <thead>
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Kode Transaksi</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Kasir</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Total</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Bayar</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Kembalian</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Shift</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Waktu</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="border-color:var(--border)">
                        <?php if(empty($transaksi)): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center" style="color:var(--subtext)">
                                <i class="fas fa-inbox text-4xl mb-2 opacity-50"></i>
                                <p>Belum ada transaksi yang tercatat</p>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach($transaksi as $t): ?>
                            <tr class="transition-colors duration-200 hover:bg-opacity-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center">
                                        <i class="fas fa-hashtag mr-2" style="color:var(--accent)"></i>
                                        <span style="color:var(--text)"><?= $t['kode_transaksi'] ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm" style="color:var(--text)">
                                    <div class="flex items-center">
                                        <i class="fas fa-user-circle mr-2" style="color:var(--accent)"></i>
                                        <?= $t['nama_lengkap'] ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-500">
                                    <div class="flex items-center">
                                        <i class="fas fa-money-bill-wave mr-2"></i>
                                        Rp <?= number_format($t['total'], 0, ',', '.') ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm" style="color:var(--text)">
                                    Rp <?= number_format($t['bayar'], 0, ',', '.') ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-blue-500">
                                    <div class="flex items-center">
                                        <i class="fas fa-exchange-alt mr-2"></i>
                                        Rp <?= number_format($t['kembalian'], 0, ',', '.') ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="badge px-3 py-1 rounded-full text-xs font-semibold">
                                        <i class="fas fa-clock mr-1"></i>Shift <?= $t['shift'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm" style="color:var(--text)">
                                    <div class="flex flex-col">
                                        <span><?= date('d M Y', strtotime($t['created_at'])) ?></span>
                                        <span class="text-xs" style="color:var(--subtext)"><?= date('H:i', strtotime($t['created_at'])) ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="<?= base_url('admin/riwayat-transaksi/detail/' . $t['kode_transaksi']) ?>" 
                                       class="btn-primary px-4 py-2 rounded-lg text-sm">
                                        <i class="fas fa-eye mr-1"></i>Detail
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if(!empty($transaksi)): ?>
            <div class="mt-6 pt-4 border-t flex justify-between items-center" style="border-color:var(--border)">
                <div class="text-sm" style="color:var(--subtext)">
                    <i class="fas fa-info-circle mr-1"></i>
                    Menampilkan <?= count($transaksi) ?> transaksi
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Animate cards on load
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.glass-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('animate-fadeIn');
    });

    // Set nilai filter dari URL jika ada
    const urlParams = new URLSearchParams(window.location.search);
    const searchParam = urlParams.get('search');
    const dateParam = urlParams.get('date');

    if (searchParam && document.getElementById('search-transaction')) {
        document.getElementById('search-transaction').value = searchParam;
    }

    if (dateParam && document.getElementById('filter-date')) {
        document.getElementById('filter-date').value = dateParam;
    }
});

function resetFilters() {
    window.location.href = '<?= base_url('admin/riwayat-transaksi') ?>';
}

function performSearch() {
    const searchInput = document.getElementById('search-transaction');
    const filterDate = document.getElementById('filter-date');

    const searchValue = searchInput ? searchInput.value.trim() : '';
    const dateValue = filterDate ? filterDate.value : '';

    let url = '<?= base_url('admin/riwayat-transaksi') ?>';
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
</script>
<?= $this->endSection() ?>