<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<?php
$laporan_harian = $laporan_harian ?? [];
$tanggal = $tanggal ?? date('Y-m-d');
$total_penjualan = $total_penjualan ?? 0;
?>
<div class="space-y-6">
    <h1 class="text-2xl font-bold" style="color:var(--text)">Laporan Keuangan</h1>

    <!-- Filter Form -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #3b82f6">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-filter" style="color: #3b82f6"></i>
            <span style="color: var(--text)">Filter Tanggal</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <form action="<?= base_url('admin/laporan') ?>" method="get" class="flex flex-col sm:flex-row gap-4 items-end">
                <div class="flex-1">
                    <label class="block text-sm font-medium mb-1" style="color:var(--subtext)">Pilih Tanggal:</label>
                    <input type="date" name="tanggal" value="<?= $tanggal ?>" 
                           class="input-field w-full sm:w-auto px-3 py-2 rounded-lg">
                </div>
                <button type="submit" class="btn-primary px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
                <?php if(!empty($laporan_harian)): ?>
                <button type="button" onclick="openPrintModal()" class="btn-primary px-4 py-2 rounded-lg font-medium bg-purple-600">
                    <i class="fas fa-print mr-2"></i>Cetak Laporan
                </button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Total Card -->
    <div class="glass-card rounded-xl p-6 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-indigo-600/20"></div>
        
        <div class="relative z-10">
            <div class="text-3xl font-bold" style="color:var(--text)">
                Rp <?= number_format($total_penjualan, 0, ',', '.') ?>
            </div>
            <div class="mt-2 flex items-center" style="color:var(--subtext)">
                <i class="fas fa-calendar-alt mr-2"></i>
                <span>Total Penjualan <?= date('d F Y', strtotime($tanggal)) ?></span>
            </div>
        </div>
        
        <div class="absolute right-6 top-1/2 transform -translate-y-1/2">
            <i class="fas fa-chart-bar text-5xl opacity-20" style="color:var(--accent)"></i>
        </div>
    </div>

    <!-- Table -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #10b981">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-table" style="color: #10b981"></i>
            <span style="color: var(--text)">Detail Laporan Shift</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div class="overflow-x-auto">
                <table class="table-glass min-w-full divide-y rounded-lg overflow-hidden">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Shift</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Jam Operasi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Total Transaksi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Total Penjualan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="border-color:var(--border)">
                        <?php if(empty($laporan_harian)): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center" style="color:var(--subtext)">
                                <i class="fas fa-inbox text-4xl mb-2 opacity-50"></i>
                                <p>Tidak ada data laporan untuk tanggal ini</p>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach($laporan_harian as $laporan): ?>
                            <tr class="transition-colors duration-200 hover:bg-opacity-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="badge px-3 py-1 rounded-full text-sm font-semibold">
                                        Shift <?= $laporan['shift'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center" style="color:var(--text)">
                                        <i class="fas fa-clock mr-2" style="color:var(--accent)"></i>
                                        <?= $laporan['shift'] == '1' ? '07:00 - 15:00' : '15:00 - 23:00' ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm" style="color:var(--text)">
                                    <div class="flex items-center">
                                        <i class="fas fa-receipt mr-2" style="color:var(--accent)"></i>
                                        <?= $laporan['total_transaksi'] ?> transaksi
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold">
                                    <div class="flex items-center text-green-500">
                                        <i class="fas fa-money-bill-wave mr-2"></i>
                                        Rp <?= number_format($laporan['total_penjualan'], 0, ',', '.') ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Summary Footer -->
            <?php if(!empty($laporan_harian)): ?>
            <div class="mt-6 pt-4 border-t" style="border-color:var(--border)">
                <div class="flex flex-col sm:flex-row justify-between items-center">
                    <div class="text-sm" style="color:var(--subtext)">
                        <i class="fas fa-info-circle mr-1"></i>
                        Total <?= count($laporan_harian) ?> shift ditampilkan
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Average Transaction Card -->
        <div class="glass-card rounded-xl p-5 border-l-4" style="border-color: #8b5cf6">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-calculator" style="color: #8b5cf6"></i>
                <span style="color: var(--text)">Rata-rata Transaksi</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-sm font-medium" style="color:var(--subtext)">Nilai per transaksi</p>
                        <p class="text-2xl font-bold mt-1" style="color:var(--text)">
                            Rp <?= !empty($laporan_harian) ? number_format($total_penjualan / array_sum(array_column($laporan_harian, 'total_transaksi')), 0, ',', '.') : '0' ?>
                        </p>
                    </div>
                    <div class="p-3 rounded-full" style="background:rgba(99, 102, 241, 0.1)">
                        <i class="fas fa-calculator text-xl" style="color:var(--accent)"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Transactions Card -->
        <div class="glass-card rounded-xl p-5 border-l-4" style="border-color: #f59e0b">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-shopping-cart" style="color: #f59e0b"></i>
                <span style="color: var(--text)">Total Transaksi</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-sm font-medium" style="color:var(--subtext)">Jumlah transaksi</p>
                        <p class="text-2xl font-bold mt-1" style="color:var(--text)">
                            <?= !empty($laporan_harian) ? array_sum(array_column($laporan_harian, 'total_transaksi')) : '0' ?>
                        </p>
                    </div>
                    <div class="p-3 rounded-full" style="background:rgba(16, 185, 129, 0.1)">
                        <i class="fas fa-shopping-cart text-xl text-green-500"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Preview Cetak -->
<div id="printModal" class="fixed inset-0 bg-black bg-opacity-50 z-50" style="display:none">
    <div class="grid place-items-center min-h-screen px-4">
        <div class="bg-white rounded-xl p-6 max-w-4xl w-full mx-auto max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">
                <i class="fas fa-print mr-2 text-blue-500"></i>
                Preview Cetak Laporan
            </h3>
            <div class="flex gap-2">
                <button onclick="printReport()" class="px-4 py-2 bg-green-600 text-white rounded-lg font-medium">
                    <i class="fas fa-print mr-2"></i>Cetak
                </button>
                <button onclick="closePrintModal()" class="px-4 py-2 bg-gray-600 text-white rounded-lg font-medium">
                    <i class="fas fa-times mr-2"></i>Tutup
                </button>
            </div>
        </div>
        
        <!-- AREA PREVIEW CETAK -->
        <div id="printContent" class="bg-white p-8 border border-gray-300">
            <!-- Kop Surat -->
            <div class="text-center mb-8 border-b-2 border-gray-800 pb-4">
                <div class="flex justify-center items-center mb-4">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-shopping-basket text-white text-2xl"></i>
                    </div>
                    <div class="text-left">
                        <h1 class="text-3xl font-bold text-gray-800">JIMBO MART</h1>
                        <p class="text-gray-600">Laporan Keuangan Harian</p>
                    </div>
                </div>
                <div class="text-sm text-gray-600">
                    Jl. Raya Contoh No. 123, Denpasar, Bali | Telp: (0361) 123456
                </div>
            </div>
            
            <!-- Informasi Laporan -->
            <div class="mb-6">
                <table class="w-full mb-4">
                    <tr>
                        <td class="py-2 text-gray-700 font-medium">Tanggal Laporan</td>
                        <td class="py-2 text-gray-700">: <?= date('d F Y', strtotime($tanggal)) ?></td>
                        <td class="py-2 text-gray-700 font-medium">Dicetak Pada</td>
                        <td class="py-2 text-gray-700">: <?= date('d/m/Y H:i:s') ?></td>
                    </tr>
                </table>
            </div>
            
            <!-- Ringkasan -->
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="border border-gray-300 p-4 rounded-lg">
                    <h4 class="font-bold text-gray-700 mb-2">Total Penjualan</h4>
                    <div class="text-2xl font-bold text-blue-600">
                        Rp <?= number_format($total_penjualan, 0, ',', '.') ?>
                    </div>
                </div>
                <div class="border border-gray-300 p-4 rounded-lg">
                    <h4 class="font-bold text-gray-700 mb-2">Total Transaksi</h4>
                    <div class="text-2xl font-bold text-green-600">
                        <?= !empty($laporan_harian) ? array_sum(array_column($laporan_harian, 'total_transaksi')) : '0' ?> transaksi
                    </div>
                </div>
            </div>
            
            <!-- Detail Shift -->
            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Detail Per Shift</h3>
                <table class="w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-gray-300 px-4 py-2 text-left">Shift</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Jam Operasi</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Jumlah Transaksi</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Total Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($laporan_harian)): ?>
                            <?php foreach($laporan_harian as $laporan): ?>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">Shift <?= $laporan['shift'] ?></td>
                                <td class="border border-gray-300 px-4 py-2"><?= $laporan['shift'] == '1' ? '07:00 - 15:00' : '15:00 - 23:00' ?></td>
                                <td class="border border-gray-300 px-4 py-2"><?= $laporan['total_transaksi'] ?></td>
                                <td class="border border-gray-300 px-4 py-2 font-semibold">
                                    Rp <?= number_format($laporan['total_penjualan'], 0, ',', '.') ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="border border-gray-300 px-4 py-2 text-center text-gray-500">
                                    Tidak ada data
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Statistik -->
            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Statistik</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="border border-gray-300 p-3 rounded">
                        <h4 class="font-semibold text-gray-700 mb-1">Rata-rata per Transaksi</h4>
                        <div class="text-xl font-bold text-purple-600">
                            Rp <?= !empty($laporan_harian) ? number_format($total_penjualan / array_sum(array_column($laporan_harian, 'total_transaksi')), 0, ',', '.') : '0' ?>
                        </div>
                    </div>
                    <div class="border border-gray-300 p-3 rounded">
                        <h4 class="font-semibold text-gray-700 mb-1">Shift dengan Penjualan Tertinggi</h4>
                        <div class="text-xl font-bold text-orange-600">
                            <?php 
                            if(!empty($laporan_harian)) {
                                $max_sale = max(array_column($laporan_harian, 'total_penjualan'));
                                foreach($laporan_harian as $laporan) {
                                    if($laporan['total_penjualan'] == $max_sale) {
                                        echo "Shift " . $laporan['shift'] . " (Rp " . number_format($max_sale, 0, ',', '.') . ")";
                                        break;
                                    }
                                }
                            } else {
                                echo "-";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="mt-8 pt-4 border-t border-gray-300">
                <div class="flex justify-between items-center">
                    <div class="text-sm text-gray-600">
                        <div class="font-semibold">Catatan:</div>
                        <div>Laporan ini dibuat secara otomatis oleh sistem</div>
                    </div>
                    <div class="text-right">
                        <div class="mb-2">
                            <div class="h-16 border-t border-gray-300 mt-4 pt-2"></div>
                            <div class="text-sm text-gray-600">Manajer Toko</div>
                        </div>
                        <div class="text-sm text-gray-500">
                            Halaman 1 dari 1
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- STYLE KHUSUS UNTUK CETAK -->
<style>
    @media print {
        /* Sembunyikan semua yang tidak perlu */
        body * {
            visibility: hidden;
        }
        
        #printContent, #printContent * {
            visibility: visible;
        }
        
        /* Atur ukuran kertas A4 */
        @page {
            size: A4 portrait;
            margin: 20mm;
        }
        
        /* Style untuk halaman cetak */
        #printContent {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 20mm;
            font-family: 'Arial', sans-serif;
            background: white;
            color: black;
        }
        
        /* Reset untuk elemen dalam print */
        #printContent .glass-card,
        #printContent .btn-primary,
        #printContent .theme-toggle,
        #printContent .badge {
            background: none !important;
            border: 1px solid #ddd !important;
            box-shadow: none !important;
            color: black !important;
        }
        
        /* Table styling untuk print */
        #printContent table {
            border-collapse: collapse;
            width: 100%;
            page-break-inside: avoid;
        }
        
        #printContent th {
            background-color: #f5f5f5 !important;
            font-weight: bold;
        }
        
        #printContent td, #printContent th {
            border: 1px solid #ddd;
            padding: 8px;
        }
        
        /* Tidak ada warna gradient di print */
        #printContent .text-blue-600 {
            color: #0000ff !important;
        }

        #printContent .text-green-600 {
            color: #008000 !important;
        }

        #printContent .text-purple-600 {
            color: #800080 !important;
        }

        #printContent .text-orange-600 {
            color: #ff6600 !important;
        }

        /* Pastikan semua teks tabel berwarna hitam saat cetak */
        #printContent table td {
            color: #000000 !important;
        }

        #printContent table th {
            color: #000000 !important;
        }
        
        /* Pastikan tidak ada page break di tengah konten penting */
        #printContent h1, #printContent h2, #printContent h3,
        #printContent table, #printContent .grid {
            page-break-inside: avoid;
        }
        
        /* Footer tetap di bawah */
        #printContent > div:last-child {
            position: relative;
            bottom: 0;
            width: 100%;
        }
    }
    
    /* Style untuk modal preview */
    .modal-content {
        max-height: calc(90vh - 100px);
        overflow-y: auto;
    }

    /* Force table text to black in dark mode */
    html[data-theme="dark"] #printContent table td,
    html[data-theme="dark"] #printContent table th {
        color: #000000 !important;
    }

    html[data-theme="dark"] #printContent .text-gray-700,
    html[data-theme="dark"] #printContent .text-gray-800,
    html[data-theme="dark"] #printContent .text-gray-600,
    html[data-theme="dark"] #printContent .text-gray-500 {
        color: #000000 !important;
    }
</style>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animate cards on load
    const cards = document.querySelectorAll('.stat-card, .glass-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('animate-fadeIn');
    });
});

// Fungsi untuk modal cetak
function openPrintModal() {
    const modal = document.getElementById('printModal');
    modal.style.display = 'flex';
}

function closePrintModal() {
    const modal = document.getElementById('printModal');
    modal.style.display = 'none';
}

function printReport() {
    // Buat window baru untuk cetak
    const printWindow = window.open('', '_blank');
    const printContent = document.getElementById('printContent').innerHTML;
    
    // Buat HTML untuk cetak
    const printHtml = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Laporan Keuangan - <?= date('d F Y', strtotime($tanggal)) ?></title>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <style>
                @page {
                    size: A4 portrait;
                    margin: 20mm;
                }
                
                body {
                    font-family: 'Arial', sans-serif;
                    color: #000;
                    line-height: 1.4;
                    margin: 0;
                    padding: 20mm;
                }
                
                .print-container {
                    max-width: 100%;
                    margin: 0 auto;
                }
                
                .header {
                    text-align: center;
                    margin-bottom: 30px;
                    border-bottom: 2px solid #000;
                    padding-bottom: 20px;
                }
                
                .logo-container {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    margin-bottom: 15px;
                }
                
                .logo {
                    width: 60px;
                    height: 60px;
                    background: #3b82f6;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin-right: 15px;
                    color: white;
                    font-size: 24px;
                }
                
                .company-info {
                    text-align: left;
                }
                
                .company-name {
                    font-size: 24px;
                    font-weight: bold;
                    margin: 0;
                }
                
                .report-title {
                    font-size: 16px;
                    color: #666;
                    margin: 5px 0 0 0;
                }
                
                .company-address {
                    font-size: 12px;
                    color: #666;
                    margin-top: 5px;
                }
                
                .report-info {
                    margin-bottom: 20px;
                    font-size: 14px;
                }
                
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                    font-size: 12px;
                }
                
                th {
                    background-color: #f5f5f5;
                    font-weight: bold;
                    text-align: left;
                    padding: 8px;
                    border: 1px solid #ddd;
                }
                
                td {
                    padding: 8px;
                    border: 1px solid #ddd;
                }
                
                .summary-box {
                    border: 1px solid #ddd;
                    padding: 15px;
                    margin-bottom: 15px;
                    border-radius: 5px;
                }
                
                .summary-title {
                    font-weight: bold;
                    margin-bottom: 5px;
                    font-size: 14px;
                }
                
                .summary-value {
                    font-size: 18px;
                    font-weight: bold;
                }
                
                .grid-2 {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 15px;
                    margin-bottom: 20px;
                }
                
                .section-title {
                    font-size: 16px;
                    font-weight: bold;
                    margin: 20px 0 10px 0;
                    padding-bottom: 5px;
                    border-bottom: 1px solid #ddd;
                }
                
                .footer {
                    margin-top: 30px;
                    padding-top: 20px;
                    border-top: 1px solid #ddd;
                    font-size: 12px;
                }
                
                .signature-area {
                    height: 60px;
                    margin-top: 40px;
                }
                
                .page-number {
                    text-align: center;
                    font-size: 11px;
                    color: #666;
                    margin-top: 10px;
                }
                
                /* Warna untuk nilai penting */
                .value-blue { color: #1e40af; }
                .value-green { color: #065f46; }
                .value-purple { color: #5b21b6; }
                .value-orange { color: #9a3412; }
                
                /* Print optimization */
                .no-break {
                    page-break-inside: avoid;
                }
            </style>
        </head>
        <body>
            <div class="print-container">
                ${printContent}
            </div>
        </body>
        </html>
    `;
    
    printWindow.document.write(printHtml);
    printWindow.document.close();
    
    // Tunggu sebentar lalu print
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 500);
}

// Fungsi untuk langsung print (tanpa preview)
function directPrint() {
    window.print();
}
</script>

<?= $this->endSection() ?>