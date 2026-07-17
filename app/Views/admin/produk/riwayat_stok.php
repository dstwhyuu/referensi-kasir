<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">Riwayat Stok Produk</h1>
            <p class="text-sm mt-1" style="color:var(--subtext)">
                <?= $produk['nama_produk'] ?> (<?= $produk['kode_produk'] ?>)
            </p>
        </div>
        <a href="<?= base_url('admin/produk') ?>" 
           class="btn-ghost px-4 py-2 rounded-lg font-medium">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <!-- Informasi Produk -->
    <div class="glass-card p-6 rounded-2xl mb-6 border-l-4" style="border-color: #3b82f6">
        <div class="flex items-center gap-4">
            <?php if($produk['foto_produk'] && file_exists('uploads/produk/' . $produk['foto_produk'])): ?>
            <img src="<?= base_url('uploads/produk/' . $produk['foto_produk']) ?>" 
                 alt="<?= $produk['nama_produk'] ?>" 
                 class="w-16 h-16 object-cover rounded-lg border"
                 style="border-color:var(--border)">
            <?php else: ?>
            <div class="w-16 h-16 bg-gray-100 rounded-lg border flex items-center justify-center"
                 style="border-color:var(--border)">
                <i class="fas fa-box text-gray-400"></i>
            </div>
            <?php endif; ?>
            <div>
                <h3 class="font-bold text-lg"><?= $produk['nama_produk'] ?></h3>
                <div class="flex flex-wrap gap-4 mt-2">
                    <div class="text-sm">
                        <span style="color:var(--subtext)">Harga Beli:</span>
                        <span class="font-semibold">Rp <?= number_format($produk['harga_beli'], 0, ',', '.') ?></span>
                    </div>
                    <div class="text-sm">
                        <span style="color:var(--subtext)">Harga Jual:</span>
                        <span class="font-semibold">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></span>
                    </div>
                    <div class="text-sm">
                        <span style="color:var(--subtext)">Tanggal Exp:</span>
                        <span class="font-semibold">
                            <?= !empty($produk['tanggal_exp']) ? date('d/m/Y', strtotime($produk['tanggal_exp'])) : '-' ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Stok -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Stok Awal -->
        <div class="glass-card p-6 rounded-2xl border-l-4" style="border-color: #10b981">
            <div class="text-center">
                <div class="p-3 rounded-xl bg-green-500/10 inline-flex mb-3">
                    <i class="fas fa-boxes text-green-500 text-2xl"></i>
                </div>
                <h3 class="text-3xl font-bold mb-2"><?= $riwayat['stok_awal'] ?></h3>
                <p class="text-sm font-medium" style="color:var(--text)">Stok Awal</p>
                <p class="text-xs mt-1" style="color:var(--subtext)">Stok saat pertama kali ditambahkan</p>
            </div>
        </div>

        <!-- Stok Terjual -->
        <div class="glass-card p-6 rounded-2xl border-l-4" style="border-color: #ef4444">
            <div class="text-center">
                <div class="p-3 rounded-xl bg-red-500/10 inline-flex mb-3">
                    <i class="fas fa-shopping-cart text-red-500 text-2xl"></i>
                </div>
                <h3 class="text-3xl font-bold mb-2"><?= $riwayat['stok_terjual'] ?></h3>
                <p class="text-sm font-medium" style="color:var(--text)">Stok Terjual</p>
                <p class="text-xs mt-1" style="color:var(--subtext)">Total unit yang terjual</p>
            </div>
        </div>

        <!-- Stok Saat Ini -->
        <div class="glass-card p-6 rounded-2xl border-l-4" style="border-color: #3b82f6">
            <div class="text-center">
                <div class="p-3 rounded-xl bg-blue-500/10 inline-flex mb-3">
                    <i class="fas fa-chart-line text-blue-500 text-2xl"></i>
                </div>
                <h3 class="text-3xl font-bold mb-2"><?= $riwayat['stok_saat_ini'] ?></h3>
                <p class="text-sm font-medium" style="color:var(--text)">Stok Saat Ini</p>
                <p class="text-xs mt-1" style="color:var(--subtext)">Stok yang tersedia saat ini</p>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Stok -->
    <div class="glass-card p-6 rounded-2xl">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2" style="color:var(--text)">
            <i class="fas fa-list-alt mr-2"></i>Detail Riwayat Stok
        </h4>
        
        <div class="overflow-x-auto">
            <table class="w-full rounded-lg overflow-hidden" style="background:var(--card); border:1px solid var(--border);">
                <thead>
                    <tr style="background:rgba(99, 102, 241, 0.1);">
                        <th class="p-3 text-left text-sm font-medium" style="color:var(--text); border-bottom:1px solid var(--border);">Keterangan</th>
                        <th class="p-3 text-left text-sm font-medium" style="color:var(--text); border-bottom:1px solid var(--border);">Jumlah</th>
                        <th class="p-3 text-left text-sm font-medium" style="color:var(--text); border-bottom:1px solid var(--border);">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom:1px solid var(--border);">
                        <td class="p-3 text-sm" style="color:var(--text);">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-boxes text-green-500"></i>
                                <span>Stok Awal Produk</span>
                            </div>
                        </td>
                        <td class="p-3 text-sm font-semibold" style="color:var(--text);">
                            <?= $riwayat['stok_awal'] ?> unit
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-500/20 text-green-700">
                                Awal
                            </span>
                        </td>
                    </tr>
                    <tr style="border-bottom:1px solid var(--border);">
                        <td class="p-3 text-sm" style="color:var(--text);">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-shopping-cart text-red-500"></i>
                                <span>Total Terjual</span>
                            </div>
                        </td>
                        <td class="p-3 text-sm font-semibold" style="color:var(--text);">
                            <?= $riwayat['stok_terjual'] ?> unit
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-500/20 text-red-700">
                                Terjual
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-3 text-sm" style="color:var(--text);">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-chart-line text-blue-500"></i>
                                <span>Stok Tersisa</span>
                            </div>
                        </td>
                        <td class="p-3 text-sm font-semibold" style="color:var(--text);">
                            <?= $riwayat['stok_saat_ini'] ?> unit
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-500/20 text-blue-700">
                                Saat Ini
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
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
</style>

<?= $this->endSection() ?>