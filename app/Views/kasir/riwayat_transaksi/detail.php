<?= $this->extend('layout/kasir') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-adaptive flex items-center gap-2">
                <i class="fas fa-receipt text-blue-500"></i> Detail Transaksi
            </h1>
            <p class="text-subtle mt-1">
                <i class="fas fa-hashtag text-blue-400 mr-2"></i>
                Kode: <span class="font-mono font-bold text-adaptive"><?= $transaksi['kode_transaksi'] ?></span>
            </p>
        </div>
        <div class="flex gap-3">
            <a href="<?= base_url('kasir/riwayat-transaksi') ?>" 
               class="btn-warning px-4 py-2 rounded-lg font-medium flex items-center gap-2 transition-all duration-200 hover:scale-105">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="<?= base_url('kasir/riwayat-transaksi/print/' . $transaksi['kode_transaksi']) ?>" 
               target="_blank" 
               class="btn-primary px-4 py-2 rounded-lg font-medium flex items-center gap-2 transition-all duration-200 hover:scale-105">
                <i class="fas fa-print"></i> Print Nota
            </a>
        </div>
    </div>

    <!-- Transaction Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Kasir Info -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #3b82f6">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-user-tie" style="color: #3b82f6"></i>
                <span style="color: var(--text)">Kasir</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-user-tie text-blue-500 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-xs text-subtle">Nama Kasir</p>
                        <p class="font-semibold text-adaptive"><?= session()->get('nama_lengkap') ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Time Info -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #10b981">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-clock" style="color: #10b981"></i>
                <span style="color: var(--text)">Waktu Transaksi</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-green-500/10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock text-green-500 text-lg"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-adaptive"><?= date('d M Y', strtotime($transaksi['created_at'])) ?></p>
                        <p class="text-sm text-subtle"><?= date('H:i', strtotime($transaksi['created_at'])) ?> WITA</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Shift Info -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #f59e0b">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-business-time" style="color: #f59e0b"></i>
                <span style="color: var(--text)">Shift Kerja</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-yellow-500/10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-business-time text-yellow-500 text-lg"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-adaptive">Shift <?= $transaksi['shift'] ?></p>
                        <p class="text-sm text-subtle">
                            <?= $transaksi['shift'] == '1' ? '06:00 - 18:00' : '18:00 - 06:00' ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Status Info -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #8b5cf6">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-check-circle" style="color: #8b5cf6"></i>
                <span style="color: var(--text)">Status Transaksi</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-purple-500/10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-check-circle text-purple-500 text-lg"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-adaptive">Selesai</p>
                        <p class="text-sm text-green-500 font-medium">
                            <i class="fas fa-check mr-1"></i> Transaksi Berhasil
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Products -->
        <div class="lg:col-span-2">
            <div class="glass-card rounded-xl p-6 border-l-4 shadow-lg" style="border-color: #3b82f6">
                <h4 class="text-lg font-semibold mb-6 flex items-center gap-2">
                    <i class="fas fa-boxes" style="color: #3b82f6"></i>
                    <span style="color: var(--text)">Detail Produk</span>
                    <span class="text-sm text-subtle ml-auto">
                        <i class="fas fa-box mr-1"></i> <?= count($detail_transaksi) ?> Produk
                    </span>
                </h4>
                <div class="space-y-3" style="color: var(--text)">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y table-glass">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-subtle uppercase tracking-wider">
                                        <i class="fas fa-cube mr-2"></i> Produk
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-subtle uppercase tracking-wider">
                                        <i class="fas fa-tag mr-2"></i> Harga
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-subtle uppercase tracking-wider">
                                        <i class="fas fa-layer-group mr-2"></i> Qty
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-subtle uppercase tracking-wider">
                                        <i class="fas fa-calculator mr-2"></i> Subtotal
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y" style="border-color:var(--border)">
                                <?php foreach($detail_transaksi as $dt): ?>
                                <tr class="hover:bg-opacity-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-adaptive text-sm">
                                            <?= $dt['nama_produk'] ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-adaptive">
                                            Rp <?= number_format($dt['harga'], 0, ',', '.') ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-adaptive font-medium">
                                            <span class="px-2 py-1 bg-blue-500/10 rounded-lg">
                                                <?= $dt['qty'] ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-semibold text-adaptive">
                                            Rp <?= number_format($dt['subtotal'], 0, ',', '.') ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Payment Summary -->
        <div class="lg:col-span-1">
            <div class="glass-card rounded-xl p-6 border-l-4 sticky top-24" style="border-color: #10b981">
                <h4 class="text-lg font-semibold mb-6 flex items-center gap-2">
                    <i class="fas fa-money-bill-wave" style="color: #10b981"></i>
                    <span style="color: var(--text)">Ringkasan Pembayaran</span>
                </h4>
                <div class="space-y-3" style="color: var(--text)">
                    <!-- Subtotal -->
                    <div class="flex justify-between items-center py-2">
                        <div class="text-adaptive flex items-center">
                            <i class="fas fa-receipt text-blue-400 mr-2"></i>
                            Subtotal
                        </div>
                        <div class="font-semibold text-adaptive">
                            Rp <?= number_format($transaksi['total'], 0, ',', '.') ?>
                        </div>
                    </div>
                    
                    <!-- Bayar -->
                    <div class="flex justify-between items-center py-2">
                        <div class="text-adaptive flex items-center">
                            <i class="fas fa-credit-card text-green-400 mr-2"></i>
                            Bayar
                        </div>
                        <div class="font-semibold text-green-500">
                            Rp <?= number_format($transaksi['bayar'], 0, ',', '.') ?>
                        </div>
                    </div>
                    
                    <!-- Kembalian -->
                    <div class="flex justify-between items-center py-2 border-t" style="border-color:var(--border)">
                        <div class="text-adaptive font-medium flex items-center">
                            <i class="fas fa-coins text-yellow-400 mr-2"></i>
                            Kembalian
                        </div>
                        <div class="text-xl font-bold text-yellow-500">
                            Rp <?= number_format($transaksi['kembalian'], 0, ',', '.') ?>
                        </div>
                    </div>
                    
                    <!-- Summary Card -->
                    <div class="glass-card rounded-lg p-4 mt-4" style="background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.2);">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-adaptive mb-1">
                                Rp <?= number_format($transaksi['total'], 0, ',', '.') ?>
                            </div>
                            <div class="text-xs text-subtle">Total Transaksi</div>
                            <div class="flex items-center justify-center gap-2 mt-2">
                                <div class="text-xs px-2 py-1 bg-green-500/10 text-green-500 rounded-full">
                                    <i class="fas fa-check mr-1"></i> Lunas
                                </div>
                                <div class="text-xs px-2 py-1 bg-blue-500/10 text-blue-500 rounded-full">
                                    <?= count($detail_transaksi) ?> Items
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                

                        
                        <a href="<?= base_url('kasir/transaksi') ?>" 
                           class="w-full btn-success py-3 rounded-lg font-medium flex items-center justify-center gap-2 transition-all duration-200 hover:scale-105">
                            <i class="fas fa-plus"></i> Transaksi Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Information -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Transaction Notes -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #3b82f6">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-sticky-note" style="color: #3b82f6"></i>
                <span style="color: var(--text)">Catatan Transaksi</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-blue-500/10 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-500"></i>
                    </div>
                    <div>
                        <p class="font-medium text-adaptive text-sm">Informasi Transaksi</p>
                        <p class="text-xs text-subtle mt-1">
                            Transaksi ini telah selesai diproses dan tercatat dalam sistem.
                            Nota telah dicetak dan dapat dicetak ulang kapan saja.
                        </p>
                    </div>
                </div>
                
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-green-500/10 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-history text-green-500"></i>
                    </div>
                    <div>
                        <p class="font-medium text-adaptive text-sm">Waktu Transaksi</p>
                        <p class="text-xs text-subtle mt-1">
                            Transaksi dibuat pada <?= date('d F Y', strtotime($transaksi['created_at'])) ?> 
                            pukul <?= date('H:i', strtotime($transaksi['created_at'])) ?> WITA
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Transaction Summary -->
        <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #8b5cf6">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-chart-pie" style="color: #8b5cf6"></i>
                <span style="color: var(--text)">Ringkasan Statistik</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex justify-between items-center py-2">
                    <div class="text-adaptive flex items-center">
                        <i class="fas fa-box text-blue-400 mr-2"></i>
                        Jumlah Produk
                    </div>
                    <div class="font-bold text-adaptive"><?= count($detail_transaksi) ?></div>
                </div>
                <div class="flex justify-between items-center py-2">
                    <div class="text-adaptive flex items-center">
                        <i class="fas fa-cubes text-green-400 mr-2"></i>
                        Total Item
                    </div>
                    <div class="font-bold text-adaptive">
                        <?= array_sum(array_column($detail_transaksi, 'qty')) ?>
                    </div>
                </div>
                <div class="flex justify-between items-center py-2">
                    <div class="text-adaptive flex items-center">
                        <i class="fas fa-calculator text-yellow-400 mr-2"></i>
                        Rata-rata Harga/Item
                    </div>
                    <div class="font-bold text-adaptive">
                        Rp <?= count($detail_transaksi) > 0 ? number_format($transaksi['total'] / array_sum(array_column($detail_transaksi, 'qty')), 0, ',', '.') : '0' ?>
                    </div>
                </div>
                <div class="flex justify-between items-center py-2 border-t" style="border-color:var(--border)">
                    <div class="font-medium text-adaptive flex items-center">
                        <i class="fas fa-check-circle text-green-400 mr-2"></i>
                        Status Transaksi
                    </div>
                    <div class="px-3 py-1 bg-green-500/10 text-green-500 rounded-full text-sm font-medium">
                        <i class="fas fa-check-circle mr-1"></i> Selesai
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// **FUNGSI UNTUK DETAIL TRANSAKSI**
document.addEventListener('DOMContentLoaded', function() {
    // Animasi untuk glass cards
    const glassCards = document.querySelectorAll('.glass-card');
    glassCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('animate-fadeIn');
    });
    
    // Animasi untuk tabel rows
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.05}s`;
        row.classList.add('animate-fadeIn');
    });
    
    // Initialize tooltips
    initializeTooltips();
});

function initializeTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltipText = this.getAttribute('data-tooltip');
            showTooltip(this, tooltipText);
        });
        element.addEventListener('mouseleave', function() {
            hideTooltip();
        });
    });
}

function showTooltip(element, text) {
    // Create tooltip
    const tooltip = document.createElement('div');
    tooltip.className = 'fixed z-50 px-3 py-2 text-xs font-medium text-white bg-gray-900 rounded-lg shadow-lg';
    tooltip.textContent = text;
    tooltip.id = 'custom-tooltip';
    document.body.appendChild(tooltip);
    
    // Position tooltip
    const rect = element.getBoundingClientRect();
    tooltip.style.top = `${rect.top - tooltip.offsetHeight - 8}px`;
    tooltip.style.left = `${rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2)}px`;
}

function hideTooltip() {
    const tooltip = document.getElementById('custom-tooltip');
    if (tooltip) {
        tooltip.remove();
    }
}

function printReceipt(kodeTransaksi) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Cetak Nota',
            html: `
                <div class="text-left text-sm">
                    <p class="text-adaptive mb-3">Anda akan mencetak nota untuk transaksi:</p>
                    <div class="glass-card p-3 rounded-lg mb-3">
                        <div class="font-mono font-bold text-center text-adaptive">${kodeTransaksi}</div>
                    </div>
                    <p class="text-xs text-subtle">
                        <i class="fas fa-info-circle mr-1"></i>
                        Nota akan dibuka di tab baru untuk dicetak
                    </p>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#6b7280',
            confirmButtonText: '<i class="fas fa-print mr-2"></i> Cetak Sekarang',
            cancelButtonText: '<i class="fas fa-times mr-2"></i> Batal',
            width: '400px',
            customClass: {
                popup: 'glass-card',
                confirmButton: 'animated-button',
                cancelButton: 'animated-button glass-card'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.open(`<?= base_url('kasir/riwayat-transaksi/print/') ?>${kodeTransaksi}`, '_blank');
                
                // Show success message
                Swal.fire({
                    icon: 'success',
                    title: 'Nota Dibuka',
                    text: 'Nota telah dibuka di tab baru. Silakan cetak dari browser Anda.',
                    timer: 2000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            }
        });
    } else {
        const confirmPrint = confirm(`Cetak nota untuk transaksi ${kodeTransaksi}?`);
        if (confirmPrint) {
            window.open(`<?= base_url('kasir/riwayat-transaksi/print/') ?>${kodeTransaksi}`, '_blank');
        }
    }
}

function shareTransaction(kodeTransaksi) {
    if (navigator.share) {
        navigator.share({
            title: `Transaksi ${kodeTransaksi} - JIMBO MART`,
            text: `Lihat detail transaksi ${kodeTransaksi} di JIMBO MART`,
            url: window.location.href
        })
        .then(() => console.log('Transaksi berhasil dibagikan'))
        .catch((error) => {
            console.log('Error sharing:', error);
            copyToClipboard(window.location.href);
        });
    } else {
        copyToClipboard(window.location.href);
    }
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Tautan Disalin',
                text: 'Tautan detail transaksi telah disalin ke clipboard',
                timer: 2000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        } else {
            alert('Tautan telah disalin ke clipboard');
        }
    }).catch(err => {
        console.error('Failed to copy:', err);
    });
}

function exportTransactionDetail(kodeTransaksi) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Export Detail Transaksi',
            html: `
                <div class="text-left text-sm">
                    <p class="text-adaptive mb-3">Export detail transaksi ke format:</p>
                    <div class="grid grid-cols-2 gap-3 mb-4">
                        <button onclick="exportAsPDF('${kodeTransaksi}')" 
                                class="glass-card p-3 rounded-lg flex flex-col items-center justify-center gap-2 hover:bg-opacity-50 transition-all">
                            <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                            <span class="text-xs font-medium">PDF</span>
                        </button>
                        <button onclick="exportAsExcel('${kodeTransaksi}')" 
                                class="glass-card p-3 rounded-lg flex flex-col items-center justify-center gap-2 hover:bg-opacity-50 transition-all">
                            <i class="fas fa-file-excel text-green-500 text-xl"></i>
                            <span class="text-xs font-medium">Excel</span>
                        </button>
                    </div>
                </div>
            `,
            showCancelButton: true,
            cancelButtonColor: '#6b7280',
            cancelButtonText: '<i class="fas fa-times mr-2"></i> Batal',
            showConfirmButton: false,
            width: '400px',
            customClass: {
                popup: 'glass-card'
            }
        });
    }
}

function exportAsPDF(kodeTransaksi) {
    Swal.close();
    Swal.fire({
        title: 'Mengexport ke PDF...',
        html: 'Sedang memproses export ke PDF...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    setTimeout(() => {
        Swal.close();
        Swal.fire({
            icon: 'info',
            title: 'Fitur Dalam Pengembangan',
            text: 'Export ke PDF akan tersedia dalam update berikutnya.',
            confirmButtonText: 'OK'
        });
    }, 1000);
}

function exportAsExcel(kodeTransaksi) {
    Swal.close();
    Swal.fire({
        title: 'Mengexport ke Excel...',
        html: 'Sedang memproses export ke Excel...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    setTimeout(() => {
        Swal.close();
        Swal.fire({
            icon: 'info',
            title: 'Fitur Dalam Pengembangan',
            text: 'Export ke Excel akan tersedia dalam update berikutnya.',
            confirmButtonText: 'OK'
        });
    }, 1000);
}

// **KEYBOARD SHORTCUTS**
document.addEventListener('keydown', function(e) {
    // Ctrl+P untuk print
    if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
        e.preventDefault();
        printReceipt('<?= $transaksi['kode_transaksi'] ?>');
    }
    
    // Escape untuk kembali
    if (e.key === 'Escape') {
        window.location.href = '<?= base_url('kasir/riwayat-transaksi') ?>';
    }
});
</script>

<style>
/* **ANIMASI KHUSUS UNTUK DETAIL TRANSAKSI** */
@keyframes slideInFromRight {
    from {
        opacity: 0;
        transform: translateX(20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInFromLeft {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes pulseGlow {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.4);
    }
    50% {
        box-shadow: 0 0 0 10px rgba(99, 102, 241, 0);
    }
}

/* **ANIMASI UNTUK GLASS CARDS** */
.glass-card:nth-child(1) { animation: slideInFromLeft 0.4s ease-out; }
.glass-card:nth-child(2) { animation: slideInFromLeft 0.5s ease-out; }
.glass-card:nth-child(3) { animation: slideInFromLeft 0.6s ease-out; }
.glass-card:nth-child(4) { animation: slideInFromLeft 0.7s ease-out; }

/* **STYLING UNTUK TABEL DETAIL** */
.table-glass tbody tr:hover {
    background: rgba(99, 102, 241, 0.05) !important;
    transform: translateX(4px);
    transition: all 0.2s ease;
}

/* **STYLING UNTUK SUMMARY CARD** */
.summary-card {
    position: relative;
    overflow: hidden;
}

.summary-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
    transform: rotate(45deg);
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    0% { transform: translateX(-100%) rotate(45deg); }
    100% { transform: translateX(100%) rotate(45deg); }
}

/* **STYLING UNTUK PRODUCT ITEMS** */
.product-item {
    position: relative;
    transition: all 0.3s ease;
}

.product-item:hover {
    background: rgba(99, 102, 241, 0.03) !important;
}

/* **RESPONSIVE DESIGN** */
@media (max-width: 768px) {
    .transaction-grid {
        grid-template-columns: 1fr !important;
    }
    
    .summary-card {
        position: static !important;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .action-buttons button, 
    .action-buttons a {
        width: 100%;
        justify-content: center;
    }
}

/* **GLOW EFFECT FOR IMPORTANT ELEMENTS** */
.glow-effect {
    position: relative;
    z-index: 1;
}

.glow-effect::before {
    content: '';
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(45deg, #4f46e5, #10b981, #3b82f6, #ef4444);
    background-size: 400% 400%;
    border-radius: inherit;
    z-index: -1;
    opacity: 0;
    transition: opacity 0.3s ease;
    animation: gradientShift 4s ease infinite;
}

.glow-effect:hover::before {
    opacity: 0.3;
}

@keyframes gradientShift {
    0%, 100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}

/* **SCROLLBAR STYLING** */
.detail-scrollbar::-webkit-scrollbar {
    width: 8px;
}

.detail-scrollbar::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.05);
    border-radius: 4px;
}

.detail-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(99, 102, 241, 0.3);
    border-radius: 4px;
}

.detail-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(99, 102, 241, 0.5);
}

/* **TRANSACTION STATUS BADGE** */
.status-badge {
    position: relative;
    overflow: hidden;
}

.status-badge::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    animation: shine 2s infinite;
}

@keyframes shine {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* **PRINT BUTTON SPECIAL EFFECT** */
.print-btn {
    position: relative;
    overflow: hidden;
}

.print-btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.print-btn:hover::before {
    width: 300px;
    height: 300px;
}
</style>

<?= $this->endSection() ?>