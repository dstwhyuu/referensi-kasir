<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Total Kasir -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #3b82f6">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-users" style="color: #3b82f6"></i>
                <span style="color: var(--text)">Total Kasir</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-3xl font-bold"><?= $total_kasir ?></h3>
                        <p class="text-sm mt-2" style="color:var(--subtext)">Jumlah kasir aktif</p>
                    </div>
                    <div class="p-3 rounded-xl bg-blue-500/10">
                        <i class="fas fa-users text-blue-500 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Total Produk -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #10b981">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-box" style="color: #10b981"></i>
                <span style="color: var(--text)">Total Produk</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-3xl font-bold"><?= $total_produk ?></h3>
                        <p class="text-sm mt-2" style="color:var(--subtext)">Produk tersedia</p>
                    </div>
                    <div class="p-3 rounded-xl bg-green-500/10">
                        <i class="fas fa-box text-green-500 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Penjualan Hari Ini -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #8b5cf6">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-wallet" style="color: #8b5cf6"></i>
                <span style="color: var(--text)">Penjualan Hari Ini</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-3xl font-bold">Rp <?= number_format($total_penjualan_hari_ini, 0, ',', '.') ?></h3>
                        <p class="text-sm mt-2" style="color:var(--subtext)">Total pendapatan hari ini</p>
                    </div>
                    <div class="p-3 rounded-xl bg-purple-500/10">
                        <i class="fas fa-wallet text-purple-500 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- CARD BARU: Stok Habis -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #ef4444">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-exclamation-triangle" style="color: #ef4444"></i>
                <span style="color: var(--text)">Stok Habis</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-3xl font-bold"><?= $stok_habis_count ?></h3>
                        <p class="text-sm mt-2" style="color:var(--subtext)">Produk kehabisan stok</p>
                    </div>
                    <div class="p-3 rounded-xl bg-red-500/10">
                        <i class="fas fa-exclamation-triangle text-red-500 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Statistik Tambahan -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Stok Menipis -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #f59e0b">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-hourglass-half" style="color: #f59e0b"></i>
                <span style="color: var(--text)">Stok Menipis</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-3xl font-bold"><?= $stok_menipis_count ?></h3>
                        <p class="text-sm mt-2" style="color:var(--subtext)">Produk stok ≤ 5</p>
                    </div>
                    <div class="p-3 rounded-xl bg-yellow-500/10">
                        <i class="fas fa-hourglass-half text-yellow-500 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Produk Expired -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #dc2626">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-calendar-times" style="color: #dc2626"></i>
                <span style="color: var(--text)">Produk Expired</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-3xl font-bold"><?= $produk_expired_count ?></h3>
                        <p class="text-sm mt-2" style="color:var(--subtext)">Produk sudah expired</p>
                    </div>
                    <div class="p-3 rounded-xl bg-red-500/10">
                        <i class="fas fa-calendar-times text-red-500 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail List: Produk Terlaris -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #10b981">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-chart-line" style="color: #10b981"></i>
            <span style="color: var(--text)">5 Produk Terlaris</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div class="overflow-x-auto">
                <table class="table-glass w-full rounded-xl overflow-hidden">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">No</th>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">Nama Produk</th>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">Jenis</th>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">Stok Saat Ini</th>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">Total Terjual</th>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">Total Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($produk_terlaris)): ?>
                            <?php $no = 1; ?>
                            <?php foreach($produk_terlaris as $terlaris): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="px-2 py-1 text-xs font-bold rounded-full bg-purple-500/20 text-purple-700">
                                        #<?= $no++ ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center gap-3">
                                        <?php if($terlaris['foto_produk'] && file_exists('uploads/produk/' . $terlaris['foto_produk'])): ?>
                                        <img src="<?= base_url('uploads/produk/' . $terlaris['foto_produk']) ?>" 
                                             alt="<?= $terlaris['nama_produk'] ?>" 
                                             class="w-10 h-10 object-cover rounded border"
                                             style="border-color:var(--border)">
                                        <?php else: ?>
                                        <div class="w-10 h-10 bg-gray-100 rounded border flex items-center justify-center"
                                             style="border-color:var(--border)">
                                            <i class="fas fa-box text-gray-400"></i>
                                        </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="font-medium"><?= $terlaris['nama_produk'] ?></div>
                                            <?php if(!empty($terlaris['barcode'])): ?>
                                            <div class="text-xs" style="color:var(--subtext)">
                                                <?= substr($terlaris['barcode'], 0, 12) ?>...
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <?= $terlaris['nama_jenis'] ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $terlaris['stok'] == 0 ? 'bg-red-500/10 text-red-700' : ($terlaris['stok'] <= 5 ? 'bg-yellow-500/10 text-yellow-700' : 'bg-green-500/10 text-green-700') ?>">
                                        <?= $terlaris['stok'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-shopping-cart text-green-500"></i>
                                        <?= $terlaris['total_terjual'] ?? 0 ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-coins text-yellow-500"></i>
                                        Rp <?= number_format($terlaris['total_penjualan'] ?? 0, 0, ',', '.') ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-chart-line text-4xl mb-3" style="color:var(--subtext)"></i>
                                        <p>Belum ada data produk terlaris</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Card untuk Detail Stok Habis, Stok Menipis, Produk Expired -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Detail Stok Habis -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #ef4444">
            <h4 class="text-lg font-semibold mb-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle" style="color: #ef4444"></i>
                    <span style="color: var(--text)">Detail Stok Habis</span>
                </div>
                <span class="text-sm px-3 py-1 rounded-full bg-red-500/20 text-red-700 font-semibold">
                    <?= $stok_habis_count ?>
                </span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <?php if($stok_habis_count > 0 && !empty($stok_habis_list)): ?>
                    <div class="space-y-2 max-h-64 overflow-y-auto pr-2">
                        <?php foreach($stok_habis_list as $produk): ?>
                        <div class="flex items-center justify-between p-3 rounded-lg hover:bg-red-50/10">
                            <div class="flex items-center gap-3">
                                <?php if($produk['foto_produk'] && file_exists('uploads/produk/' . $produk['foto_produk'])): ?>
                                <img src="<?= base_url('uploads/produk/' . $produk['foto_produk']) ?>" 
                                     alt="<?= $produk['nama_produk'] ?>" 
                                     class="w-10 h-10 object-cover rounded border"
                                     style="border-color:var(--border)">
                                <?php else: ?>
                                <div class="w-10 h-10 bg-gray-100 rounded border flex items-center justify-center"
                                     style="border-color:var(--border)">
                                    <i class="fas fa-box text-gray-400"></i>
                                </div>
                                <?php endif; ?>
                                <div>
                                    <div class="font-medium text-sm"><?= $produk['nama_produk'] ?></div>
                                    <div class="text-xs" style="color:var(--subtext)"><?= $produk['nama_jenis'] ?></div>
                                </div>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full bg-red-500/20 text-red-700 font-semibold">
                                0
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="pt-3 border-t" style="border-color:var(--border)">
                        <a href="<?= base_url('admin/produk') ?>" 
                           class="text-sm font-medium flex items-center justify-center gap-2 text-red-500 hover:text-red-600">
                            <i class="fas fa-arrow-right"></i> Lihat semua produk
                        </a>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <div class="p-3 rounded-xl bg-red-500/10 inline-flex mb-3">
                            <i class="fas fa-check text-red-500 text-xl"></i>
                        </div>
                        <p class="text-sm">Tidak ada produk stok habis</p>
                        <p class="text-xs mt-1" style="color:var(--subtext)">Semua produk memiliki stok</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Detail Stok Menipis -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #f59e0b">
            <h4 class="text-lg font-semibold mb-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fas fa-hourglass-half" style="color: #f59e0b"></i>
                    <span style="color: var(--text)">Detail Stok Menipis</span>
                </div>
                <span class="text-sm px-3 py-1 rounded-full bg-yellow-500/20 text-yellow-700 font-semibold">
                    <?= $stok_menipis_count ?>
                </span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <?php if($stok_menipis_count > 0 && !empty($stok_menipis_list)): ?>
                    <div class="space-y-2 max-h-64 overflow-y-auto pr-2">
                        <?php foreach($stok_menipis_list as $produk): ?>
                        <div class="flex items-center justify-between p-3 rounded-lg hover:bg-yellow-50/10">
                            <div class="flex items-center gap-3">
                                <?php if($produk['foto_produk'] && file_exists('uploads/produk/' . $produk['foto_produk'])): ?>
                                <img src="<?= base_url('uploads/produk/' . $produk['foto_produk']) ?>" 
                                     alt="<?= $produk['nama_produk'] ?>" 
                                     class="w-10 h-10 object-cover rounded border"
                                     style="border-color:var(--border)">
                                <?php else: ?>
                                <div class="w-10 h-10 bg-gray-100 rounded border flex items-center justify-center"
                                     style="border-color:var(--border)">
                                    <i class="fas fa-box text-gray-400"></i>
                                </div>
                                <?php endif; ?>
                                <div>
                                    <div class="font-medium text-sm"><?= $produk['nama_produk'] ?></div>
                                    <div class="text-xs" style="color:var(--subtext)"><?= $produk['nama_jenis'] ?></div>
                                </div>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full bg-yellow-500/20 text-yellow-700 font-semibold">
                                <?= $produk['stok'] ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="pt-3 border-t" style="border-color:var(--border)">
                        <a href="<?= base_url('admin/produk') ?>" 
                           class="text-sm font-medium flex items-center justify-center gap-2 text-yellow-600 hover:text-yellow-700">
                            <i class="fas fa-arrow-right"></i> Lihat semua produk
                        </a>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <div class="p-3 rounded-xl bg-yellow-500/10 inline-flex mb-3">
                            <i class="fas fa-check text-yellow-500 text-xl"></i>
                        </div>
                        <p class="text-sm">Tidak ada produk stok menipis</p>
                        <p class="text-xs mt-1" style="color:var(--subtext)">Semua stok aman</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Detail Produk Expired -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #dc2626">
            <h4 class="text-lg font-semibold mb-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fas fa-calendar-times" style="color: #dc2626"></i>
                    <span style="color: var(--text)">Detail Produk Expired</span>
                </div>
                <span class="text-sm px-3 py-1 rounded-full bg-red-500/20 text-red-700 font-semibold">
                    <?= $produk_expired_count ?>
                </span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <?php if($produk_expired_count > 0 && !empty($produk_expired_list)): ?>
                    <div class="space-y-2 max-h-64 overflow-y-auto pr-2">
                        <?php foreach($produk_expired_list as $produk): ?>
                        <div class="flex items-center justify-between p-3 rounded-lg hover:bg-red-50/10">
                            <div class="flex items-center gap-3">
                                <?php if($produk['foto_produk'] && file_exists('uploads/produk/' . $produk['foto_produk'])): ?>
                                <img src="<?= base_url('uploads/produk/' . $produk['foto_produk']) ?>" 
                                     alt="<?= $produk['nama_produk'] ?>" 
                                     class="w-10 h-10 object-cover rounded border"
                                     style="border-color:var(--border)">
                                <?php else: ?>
                                <div class="w-10 h-10 bg-gray-100 rounded border flex items-center justify-center"
                                     style="border-color:var(--border)">
                                    <i class="fas fa-box text-gray-400"></i>
                                </div>
                                <?php endif; ?>
                                <div>
                                    <div class="font-medium text-sm"><?= $produk['nama_produk'] ?></div>
                                    <div class="text-xs" style="color:var(--subtext)"><?= $produk['nama_jenis'] ?></div>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-xs px-2 py-1 rounded-full bg-red-500/20 text-red-700 font-semibold block">
                                    <?= date('d/m/y', strtotime($produk['tanggal_exp'])) ?>
                                </span>
                                <span class="text-xs mt-1" style="color:var(--subtext)">
                                    Stok: <?= $produk['stok'] ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="pt-3 border-t" style="border-color:var(--border)">
                        <a href="<?= base_url('admin/produk') ?>" 
                           class="text-sm font-medium flex items-center justify-center gap-2 text-red-500 hover:text-red-600">
                            <i class="fas fa-arrow-right"></i> Lihat semua produk
                        </a>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <div class="p-3 rounded-xl bg-red-500/10 inline-flex mb-3">
                            <i class="fas fa-check text-red-500 text-xl"></i>
                        </div>
                        <p class="text-sm">Tidak ada produk expired</p>
                        <p class="text-xs mt-1" style="color:var(--subtext)">Semua produk masih berlaku</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Laporan Harian -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #f59e0b">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-chart-line" style="color: #f59e0b"></i>
            <span style="color: var(--text)">Laporan Harian</span>
            <span class="text-sm ml-auto" style="color: var(--subtext)">
                <?= date('d F Y') ?>
            </span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div class="overflow-x-auto">
                <table class="table-glass w-full rounded-xl overflow-hidden">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">Shift</th>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">Jam Operasi</th>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">Total Transaksi</th>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">Total Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($laporan_harian as $laporan): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="badge px-3 py-1 rounded-full text-xs" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.2)">
                                    Shift <?= $laporan['shift'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <?= $laporan['shift'] == '1' ? '07.00 - 15.00' : '15.00 - 23.00' ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <?= $laporan['total_transaksi'] ?> transaksi
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold">
                                Rp <?= number_format($laporan['total_penjualan'], 0, ',', '.') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #3b82f6">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-history" style="color: #3b82f6"></i>
            <span style="color: var(--text)">Transaksi Terbaru</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div class="overflow-x-auto">
                <table class="table-glass w-full rounded-xl overflow-hidden">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">Kode Transaksi</th>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">Kasir</th>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">Total</th>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">Shift</th>
                            <th class="px-6 py-3 text-left text-sm font-medium" style="color: var(--text)">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($transaksi_terbaru as $transaksi): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <?= $transaksi['kode_transaksi'] ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <?= $transaksi['nama_lengkap'] ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold">
                                Rp <?= number_format($transaksi['total'], 0, ',', '.') ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="badge-success px-3 py-1 rounded-full text-xs">
                                    Shift <?= $transaksi['shift'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <?= date('d M Y H:i', strtotime($transaksi['created_at'])) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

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

/* Hover effect untuk stat cards */
.glass-card:hover {
    transform: translateY(-2px);
    transition: transform 0.2s ease;
}

/* Styling untuk tabel */
.table-glass tbody tr {
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.table-glass tbody tr:hover {
    background: rgba(59, 130, 246, 0.05);
}

/* Custom scrollbar untuk list produk */
.max-h-64::-webkit-scrollbar {
    width: 6px;
}

.max-h-64::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.1);
    border-radius: 3px;
}

.max-h-64::-webkit-scrollbar-thumb {
    background: rgba(99, 102, 241, 0.3);
    border-radius: 3px;
}

.max-h-64::-webkit-scrollbar-thumb:hover {
    background: rgba(99, 102, 241, 0.5);
}

/* Responsive design */
@media (max-width: 768px) {
    .glass-card {
        padding: 1rem !important;
    }
    
    h4 {
        font-size: 1rem !important;
    }
    
    .text-3xl {
        font-size: 1.5rem !important;
    }
    
    .table-glass th,
    .table-glass td {
        padding: 0.75rem 0.5rem !important;
        font-size: 0.875rem !important;
    }
}
</style>

<?= $this->endSection() ?>