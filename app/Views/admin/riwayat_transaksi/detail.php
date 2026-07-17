<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="max-w-5xl mx-auto">
    <!-- Header dengan tombol kembali (TIDAK DITAMBAH BORDER) -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold" style="color:var(--text)">Detail Transaksi</h1>
            <p class="text-sm mt-1" style="color:var(--subtext)">
                <i class="fas fa-receipt mr-2"></i>Informasi lengkap transaksi
            </p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.open('<?= base_url('admin/riwayat-transaksi/print/' . $transaksi['kode_transaksi']) ?>', '_blank')" class="btn-primary px-4 py-2 rounded-lg">
                <i class="fas fa-print mr-2"></i>Cetak Struk
            </button>
            <a href="<?= base_url('admin/riwayat-transaksi') ?>" 
               class="px-4 py-2 rounded-lg font-medium"
               style="background:rgba(245, 158, 11, 0.1); color:#f59e0b; border:1px solid rgba(245, 158, 11, 0.3)">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Main Card (DITAMBAH BORDER - SATU-SATUNYA YANG DITAMBAH) -->
    <div class="glass-card rounded-xl p-6 mb-6 border-l-4" style="border-color: #3b82f6">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-receipt" style="color: #3b82f6"></i>
            <span style="color: var(--text)">Detail Transaksi</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <!-- Header Transaksi -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 pb-4 border-b" style="border-color:var(--border)">
                <div>
                    <h2 class="text-xl font-bold flex items-center" style="color:var(--text)">
                        <i class="fas fa-hashtag mr-3" style="color:var(--accent)"></i>
                        <?= $transaksi['kode_transaksi'] ?>
                    </h2>
                    <p class="text-sm mt-1 flex items-center" style="color:var(--subtext)">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        <?= date('d F Y H:i', strtotime($transaksi['created_at'])) ?>
                    </p>
                </div>
                <div class="mt-3 sm:mt-0">
                    <span class="badge px-4 py-2 rounded-full text-lg font-bold">
                        Rp <?= number_format($transaksi['total'], 0, ',', '.') ?>
                    </span>
                </div>
            </div>

            <!-- Info Transaksi -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="p-4 rounded-lg" style="background:rgba(99, 102, 241, 0.05); border:1px solid var(--border)">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="p-2 rounded-full" style="background:rgba(99, 102, 241, 0.1)">
                            <i class="fas fa-user" style="color:var(--accent)"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium" style="color:var(--subtext)">Kasir</p>
                            <p class="font-bold text-lg" style="color:var(--text)"><?= $transaksi['nama_lengkap'] ?></p>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-lg" style="background:rgba(16, 185, 129, 0.05); border:1px solid rgba(16, 185, 129, 0.2)">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="p-2 rounded-full" style="background:rgba(16, 185, 129, 0.1)">
                            <i class="fas fa-clock text-green-500"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium" style="color:var(--subtext)">Shift</p>
                            <p class="font-bold text-lg" style="color:var(--text)">
                                <?= $transaksi['shift'] == '1' ? 'Shift 1 (07.00-15.00)' : 'Shift 2 (15.00-23.00)' ?>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-lg" style="background:rgba(245, 158, 11, 0.05); border:1px solid rgba(245, 158, 11, 0.2)">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="p-2 rounded-full" style="background:rgba(245, 158, 11, 0.1)">
                            <i class="fas fa-check-circle text-yellow-500"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium" style="color:var(--subtext)">Status</p>
                            <p class="font-bold text-lg text-green-500">Selesai</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Produk -->
            <div class="mb-8">
                <h3 class="text-lg font-bold mb-4 flex items-center" style="color:var(--text)">
                    <i class="fas fa-shopping-cart mr-3" style="color:var(--accent)"></i>
                    Detail Produk
                </h3>
                
                <div class="overflow-x-auto">
                    <table class="table-glass min-w-full divide-y rounded-lg">
                        <thead>
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-medium uppercase tracking-wider">Produk</th>
                                <th class="px-6 py-4 text-left text-sm font-medium uppercase tracking-wider">Harga</th>
                                <th class="px-6 py-4 text-left text-sm font-medium uppercase tracking-wider">Qty</th>
                                <th class="px-6 py-4 text-left text-sm font-medium uppercase tracking-wider">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y" style="border-color:var(--border)">
                            <?php foreach($detail_transaksi as $dt): ?>
                            <tr class="transition-colors duration-200 hover:bg-opacity-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="ml-4">
                                            <div class="text-sm font-medium" style="color:var(--text)">
                                                <?= $dt['nama_produk'] ?>
                                            </div>
                                            <div class="text-xs" style="color:var(--subtext)">
                                                SKU: <?= $dt['kode_produk'] ?? 'N/A' ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm" style="color:var(--text)">
                                    Rp <?= number_format($dt['harga'], 0, ',', '.') ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="badge px-3 py-1">
                                        <?= $dt['qty'] ?> pcs
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-500">
                                    <div class="flex items-center">
                                        <i class="fas fa-money-bill-wave mr-2"></i>
                                        Rp <?= number_format($dt['subtotal'], 0, ',', '.') ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right text-sm font-medium" style="color:var(--text)">
                                    Total:
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-lg font-bold text-green-500">
                                    Rp <?= number_format($transaksi['total'], 0, ',', '.') ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right text-sm font-medium" style="color:var(--text)">
                                    Bayar:
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-lg font-bold" style="color:var(--text)">
                                    Rp <?= number_format($transaksi['bayar'], 0, ',', '.') ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right text-sm font-medium" style="color:var(--text)">
                                    Kembalian:
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-lg font-bold text-blue-500">
                                    <div class="flex items-center">
                                        <i class="fas fa-exchange-alt mr-2"></i>
                                        Rp <?= number_format($transaksi['kembalian'], 0, ',', '.') ?>
                                    </div>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-5 rounded-xl" style="background:linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(99, 102, 241, 0.05) 100%); border:1px solid var(--border)">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium" style="color:var(--subtext)">Jumlah Item</p>
                            <p class="text-2xl font-bold mt-1" style="color:var(--text)">
                                <?= count($detail_transaksi) ?>
                            </p>
                        </div>
                        <div class="p-3 rounded-full" style="background:rgba(99, 102, 241, 0.2)">
                            <i class="fas fa-boxes text-xl" style="color:var(--accent)"></i>
                        </div>
                    </div>
                </div>

                <div class="p-5 rounded-xl" style="background:linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%); border:1px solid rgba(16, 185, 129, 0.2)">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium" style="color:var(--subtext)">Total Qty</p>
                            <p class="text-2xl font-bold mt-1 text-green-500">
                                <?= array_sum(array_column($detail_transaksi, 'qty')) ?>
                            </p>
                        </div>
                        <div class="p-3 rounded-full" style="background:rgba(16, 185, 129, 0.2)">
                            <i class="fas fa-sort-amount-up text-xl text-green-500"></i>
                        </div>
                    </div>
                </div>

                <div class="p-5 rounded-xl" style="background:linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(139, 92, 246, 0.05) 100%); border:1px solid rgba(139, 92, 246, 0.2)">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium" style="color:var(--subtext)">Rata-rata Harga</p>
                            <p class="text-2xl font-bold mt-1 text-purple-500">
                                Rp <?= number_format($transaksi['total'] / count($detail_transaksi), 0, ',', '.') ?>
                            </p>
                        </div>
                        <div class="p-3 rounded-full" style="background:rgba(139, 92, 246, 0.2)">
                            <i class="fas fa-chart-line text-xl text-purple-500"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
<div class="mt-8 pt-6 border-t" style="border-color:var(--border)">
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
        <div class="text-sm" style="color:var(--subtext)">
            <i class="fas fa-info-circle mr-2"></i>
            Transaksi ini dibuat pada <?= date('d F Y H:i:s', strtotime($transaksi['created_at'])) ?>
        </div>
        
        <a href="<?= base_url('admin/riwayat-transaksi') ?>" 
           class="btn-primary px-4 py-2 rounded-lg text-sm">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
        </a>
    </div>
</div>
<script>
function shareTransaction() {
    // Implementasi share transaksi
    const shareData = {
        title: 'Detail Transaksi <?= $transaksi['kode_transaksi'] ?>',
        text: 'Lihat detail transaksi dari JIMBO MART',
        url: window.location.href
    };
    
    if (navigator.share) {
        navigator.share(shareData)
            .then(() => console.log('Berhasil dibagikan'))
            .catch((error) => console.log('Error sharing:', error));
    } else {
        alert('Link berhasil disalin: ' + window.location.href);
        navigator.clipboard.writeText(window.location.href);
    }
}

// Print styling
window.addEventListener('beforeprint', function() {
    const style = document.createElement('style');
    style.innerHTML = `
        @media print {
            .sidebar, header, button, #backToTop {
                display: none !important;
            }
            .ml-64 {
                margin-left: 0 !important;
            }
            body {
                background: white !important;
                color: black !important;
            }
            .glass-card {
                background: white !important;
                border: 1px solid #ddd !important;
                box-shadow: none !important;
            }
        }
    `;
    document.head.appendChild(style);
});
</script>

<style>
/* Animation for detail page */
.glass-card {
    animation: slideInUp 0.6s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Badge styles */
.badge {
    background: var(--button);
    color: white;
    font-weight: 600;
    padding: 0.5rem 1rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .table-glass th,
    .table-glass td {
        padding-left: 1rem;
        padding-right: 1rem;
        font-size: 0.875rem;
    }
}
</style>
<?= $this->endSection() ?>