<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold" style="color:var(--text)">ACC Penerimaan Barang</h1>
            <p class="text-sm mt-1" style="color:var(--subtext)">
                <i class="fas fa-check-circle mr-2"></i>Konfirmasi penerimaan barang dari supplier dan update stok
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?= base_url('admin/supplier') ?>" 
               class="px-4 py-2 rounded-lg text-sm"
               style="border:1px solid var(--border); color:var(--text)">
                <i class="fas fa-truck mr-2"></i>Data Supplier
            </a>
        </div>
    </div>

    <!-- Statistik Pesanan - UPDATE dengan AJAX -->
    <div id="orderStatsContainer" class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Statistik akan diisi oleh JavaScript -->
        <div class="glass-card rounded-xl p-5 border-l-4" style="border-color: #f59e0b">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-clock" style="color: #f59e0b"></i>
                <span style="color: var(--text)">Menunggu ACC</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-yellow-500" id="pendingCount">0</p>
                        <p class="text-xs mt-1" style="color:var(--subtext)">Pesanan perlu ACC</p>
                    </div>
                    <div class="p-3 rounded-full" style="background:rgba(245, 158, 11, 0.1)">
                        <i class="fas fa-clock text-xl text-yellow-500"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card rounded-xl p-5 border-l-4" style="border-color: #10b981">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-check-circle" style="color: #10b981"></i>
                <span style="color: var(--text)">Telah Diterima</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-green-500" id="completedCount">0</p>
                        <p class="text-xs mt-1" style="color:var(--subtext)">Pesanan selesai</p>
                    </div>
                    <div class="p-3 rounded-full" style="background:rgba(16, 185, 129, 0.1)">
                        <i class="fas fa-check-circle text-xl text-green-500"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card rounded-xl p-5 border-l-4" style="border-color: #8b5cf6">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-exclamation-triangle" style="color: #8b5cf6"></i>
                <span style="color: var(--text)">Sebagian Datang</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-purple-500" id="partialCount">0</p>
                        <p class="text-xs mt-1" style="color:var(--subtext)">Pesanan parsial</p>
                    </div>
                    <div class="p-3 rounded-full" style="background:rgba(139, 92, 246, 0.1)">
                        <i class="fas fa-exclamation-triangle text-xl text-purple-500"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card rounded-xl p-5 border-l-4" style="border-color: #3b82f6">
            <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <i class="fas fa-boxes" style="color: #3b82f6"></i>
                <span style="color: var(--text)">Total Pesanan</span>
            </h4>
            <div class="space-y-3" style="color: var(--text)">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-blue-500" id="totalCount">0</p>
                        <p class="text-xs mt-1" style="color:var(--subtext)">Semua pesanan</p>
                    </div>
                    <div class="p-3 rounded-full" style="background:rgba(59, 130, 246, 0.1)">
                        <i class="fas fa-boxes text-xl text-blue-500"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Pesanan Perlu ACC -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #8b5cf6">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-clipboard-list" style="color: #8b5cf6"></i>
            <span style="color: var(--text)">Pesanan yang Perlu Di-ACC</span>
        </h4>
        
        <!-- Filter -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div class="relative w-full sm:w-auto">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search" style="color:var(--subtext)"></i>
                </div>
                <input type="text" id="searchAcc" 
                       class="pl-10 pr-4 py-2 w-full sm:w-64 rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                       style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                       placeholder="Cari pesanan...">
            </div>
            <div class="flex items-center gap-3">
                <select id="statusFilter" class="px-4 py-2 rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                        style="background:var(--input-bg); border-color:var(--border); color:var(--text)">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="ordered">Dipesan</option>
                    <option value="partial">Sebagian</option>
                </select>
                <button onclick="refreshData()" class="px-4 py-2 rounded-lg text-sm btn-primary">
                    <i class="fas fa-sync-alt mr-2"></i>Refresh
                </button>
            </div>
        </div>

        <!-- Tabel Pesanan -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y rounded-lg overflow-hidden" style="border-color:var(--border)">
                <thead>
                    <tr style="background:var(--input-bg)">
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">No. Pesanan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Supplier</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Tanggal Pesan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Estimasi Tiba</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="border-color:var(--border)">
                    <?php if(empty($pesanan)): ?>
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center" style="color:var(--subtext)">
                                <i class="fas fa-box-open text-3xl mb-2 opacity-50"></i>
                                <p>Tidak ada pesanan yang perlu di-ACC</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php
                        // Fungsi untuk badge status
                        function getStatusBadge($status) {
                            $badges = [
                                'pending' => 'bg-gray-100 text-gray-800',
                                'ordered' => 'bg-yellow-100 text-yellow-800',
                                'partial' => 'bg-purple-100 text-purple-800',
                                'completed' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800'
                            ];
                            
                            $icons = [
                                'pending' => 'fas fa-clock',
                                'ordered' => 'fas fa-shopping-cart',
                                'partial' => 'fas fa-exclamation-circle',
                                'completed' => 'fas fa-check-circle',
                                'cancelled' => 'fas fa-times-circle'
                            ];
                            
                            $text = [
                                'pending' => 'Pending',
                                'ordered' => 'Dipesan',
                                'partial' => 'Sebagian',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan'
                            ];
                            
                            $status = $status ?? 'pending';
                            $badgeClass = $badges[$status] ?? $badges['pending'];
                            $icon = $icons[$status] ?? $icons['pending'];
                            $statusText = $text[$status] ?? $text['pending'];
                            
                            return '<span class="badge px-3 py-1 rounded-full text-xs font-semibold ' . $badgeClass . '">
                                        <i class="' . $icon . ' mr-1"></i>' . $statusText . '
                                    </span>';
                        }
                        ?>
                        <?php foreach($pesanan as $item): ?>
                            <tr class="hover:bg-opacity-50" style="background:var(--input-bg)">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="font-medium" style="color:var(--text)">
                                            <?= esc($item['kode_pesanan']) ?>
                                        </span>
                                        <span class="text-xs" style="color:var(--subtext)">
                                            <?php 
                                            // Hitung jumlah item untuk pesanan ini
                                            $itemCount = 0;
                                            if(isset($item['items'])) {
                                                $itemCount = count($item['items']);
                                            } elseif(isset($item['id_order'])) {
                                                // Fallback jika tidak ada data items langsung
                                                $itemCount = "?";
                                            }
                                            ?>
                                            <?= $itemCount ?> item produk
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap" style="color:var(--text)">
                                    <div class="flex items-center">
                                        <div class="p-2 rounded-lg mr-3" style="background:rgba(59, 130, 246, 0.1)">
                                            <i class="fas fa-truck" style="color:#3b82f6"></i>
                                        </div>
                                        <?= esc($item['nama_supplier'] ?? 'Supplier Tidak Diketahui') ?>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap" style="color:var(--text)">
                                    <?= date('d/m/Y', strtotime($item['tanggal_pesan'])) ?>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap" style="color:var(--text)">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar-alt mr-2" style="color:var(--accent)"></i>
                                        <?= $item['estimasi_tiba'] ? date('d/m/Y', strtotime($item['estimasi_tiba'])) : '-' ?>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <?= getStatusBadge($item['status_pesanan']) ?>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <button onclick="detailPesanan(<?= $item['id_order'] ?>)" 
                                            class="px-4 py-2 rounded-lg text-sm font-medium text-white"
                                            style="background:linear-gradient(135deg, #10b981 0%, #059669 100%)">
                                        <i class="fas fa-eye mr-2"></i>Detail
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6 pt-4 border-t flex justify-between items-center" style="border-color:var(--border)">
            <div class="text-sm" style="color:var(--subtext)">
                <i class="fas fa-info-circle mr-1"></i>
                Menampilkan <?= count($pesanan ?? []) ?> pesanan
            </div>
        </div>
    </div>
</div>

<!-- Modal ACC Barang -->
<div id="accModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden modal-backdrop">
    <div class="modal-content rounded-xl p-6 max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto"
         style="background:#ffffff; border:1px solid #e5e7eb">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">
                <i class="fas fa-check-circle mr-2 text-green-500"></i>
                ACC Penerimaan Barang
            </h3>
            <button onclick="closeAccModal()" class="text-xl text-gray-600 hover:text-gray-800">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <!-- Info Pesanan -->
        <div class="mb-6 p-4 rounded-lg bg-gray-50 border border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm text-gray-600">No. Pesanan</p>
                    <p class="font-bold text-gray-800" id="modalNoPesanan">-</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Supplier</p>
                    <p class="font-bold text-gray-800" id="modalSupplier">-</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Tanggal Pesan</p>
                    <p class="font-bold text-gray-800" id="modalTglPesan">-</p>
                </div>
            </div>
        </div>
        
        <!-- Form ACC -->
        <form id="accForm" class="space-y-4" onsubmit="submitAccForm(event)">
            <div class="space-y-2">
                <h5 class="font-medium text-gray-800">
                    <i class="fas fa-boxes mr-2"></i>Detail Barang yang Diterima
                </h5>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border border-gray-200 rounded-lg">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700">Produk</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700">Dipesan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700">Sudah Diterima</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700">Diterima Sekarang *</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700">Kondisi</th>
                            </tr>
                        </thead>
                        <tbody id="modalProdukBody" class="divide-y divide-gray-200">
                            <!-- Data akan diisi via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-700">
                        Tanggal Penerimaan *
                    </label>
                    <input type="datetime-local" id="tglTerima" 
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-800"
                           value="<?= date('Y-m-d\TH:i') ?>" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-700">
                        Penerima
                    </label>
                    <input type="text" id="penerima" 
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-800"
                           placeholder="Nama penerima barang" required>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">
                    Catatan Penerimaan
                </label>
                <textarea id="catatanAcc" rows="3" 
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-800"
                          placeholder="Catatan kondisi barang, dll..."></textarea>
            </div>
            
            <!-- Warning -->
            <div class="p-4 rounded-lg bg-yellow-50 border border-yellow-200">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-triangle text-yellow-500 mt-1 mr-3"></i>
                    <div>
                        <p class="font-medium text-gray-800">
                            <i class="fas fa-info-circle mr-1"></i> Perhatian
                        </p>
                        <p class="text-sm mt-1 text-gray-700">
                            Setelah di-ACC, stok produk akan otomatis bertambah sesuai jumlah barang yang diterima.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Tombol Aksi -->
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="closeAccModal()" 
                        class="px-6 py-3 rounded-lg font-medium border border-gray-300 text-gray-700 bg-white hover:bg-gray-50">
                    <i class="fas fa-times mr-2"></i>Batal
                </button>
                <button type="submit" 
                        class="px-6 py-3 rounded-lg font-medium text-white bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700">
                    <i class="fas fa-check mr-2"></i>Konfirmasi & Update Stok
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Success - CENTANG KETENGAH -->
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden modal-backdrop">
    <div class="modal-content rounded-xl p-8 max-w-md w-full mx-4 text-center"
         style="background:#ffffff; border:1px solid #e5e7eb">
        <!-- Centang besar di tengah -->
        <div class="mb-6">
            <div class="w-20 h-20 rounded-full bg-green-100 mx-auto flex items-center justify-center mb-4">
                <i class="fas fa-check text-green-600 text-4xl"></i>
            </div>
        </div>
        
        <h3 class="text-2xl font-bold text-gray-800 mb-3">Berhasil Di-ACC!</h3>
        <p class="text-gray-600 mb-6" id="successMessage">
            Barang berhasil dikonfirmasi dan stok telah diperbarui.
        </p>
        
        <button onclick="closeSuccessModal()" 
                class="px-6 py-3 rounded-lg font-medium text-white bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 transition-all w-full">
            Oke, Mengerti
        </button>
    </div>
</div>

<script>
// ========== GLOBAL FUNCTIONS ==========

function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID');
}

function validateQuantity(input) {
    const max = parseInt(input.getAttribute('max'));
    const value = parseInt(input.value) || 0;
    
    if (value < 0) {
        input.value = 0;
    } else if (value > max) {
        input.value = max;
        Swal.fire({
            icon: 'warning',
            title: 'Maksimal!',
            text: `Jumlah tidak boleh melebihi ${max}`,
            toast: true,
            position: 'top-end',
            timer: 2000,
            showConfirmButton: false
        });
    }
}

// ========== STATISTIK PESANAN ==========

function loadOrderStats() {
    fetch('<?= base_url("admin/supplier/order-stats") ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const stats = data.data;
                
                // Update statistik cards
                document.getElementById('pendingCount').textContent = stats.pending || 0;
                document.getElementById('completedCount').textContent = stats.completed || 0;
                document.getElementById('partialCount').textContent = stats.partial || 0;
                document.getElementById('totalCount').textContent = 
                    (stats.pending || 0) + (stats.completed || 0) + (stats.partial || 0);
            } else {
                console.error('Failed to load order stats');
            }
        })
        .catch(error => {
            console.error('Error loading order stats:', error);
        });
}

// ========== MODAL ACC FUNCTIONS ==========

function detailPesanan(orderId) {
    Swal.fire({
        title: 'Memuat detail...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch(`<?= base_url("admin/supplier/detail-pesanan/") ?>${orderId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            Swal.close();
            if (data.success) {
                showAccModal(data.data);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: data.message || 'Gagal memuat detail pesanan'
                });
            }
        })
        .catch(error => {
            Swal.close();
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Terjadi kesalahan saat memuat data. Pastikan route controller sudah benar.'
            });
        });
}

function showAccModal(data) {
    // Set data modal
    document.getElementById('modalNoPesanan').textContent = data.kode_pesanan || '-';
    document.getElementById('modalSupplier').textContent = data.nama_supplier || '-';
    document.getElementById('modalTglPesan').textContent = formatDate(data.tanggal_pesan) || '-';
    
    // Isi tabel produk
    const tbody = document.getElementById('modalProdukBody');
    tbody.innerHTML = '';
    
    // Pastikan items ada
    const items = data.items || [];
    
    if (items.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                    <i class="fas fa-box-open text-2xl mb-2 opacity-50"></i>
                    <p>Tidak ada item dalam pesanan ini</p>
                </td>
            </tr>
        `;
    } else {
        items.forEach((item, index) => {
            const sisa = item.quantity - (item.quantity_diterima || 0);
            const productId = item.kode_produk;
            
            tbody.innerHTML += `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-800">
                        <div class="flex items-center">
                            <div class="p-2 rounded-lg mr-3 bg-blue-50">
                                <i class="fas fa-box text-blue-600"></i>
                            </div>
                            ${item.nama_produk || 'Produk Tidak Diketahui'}
                        </div>
                    </td>
                    <td class="px-4 py-3 text-gray-800">
                        <span class="font-medium">${item.quantity || 0}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-800">
                        <span class="font-medium text-blue-600">${item.quantity_diterima || 0}</span>
                    </td>
                    <td class="px-4 py-3">
                        <input type="number" 
                               name="diterima[${productId}]"
                               min="0" 
                               max="${sisa}" 
                               value="${sisa > 0 ? sisa : 0}"
                               class="w-full px-3 py-1.5 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-800"
                               onchange="validateQuantity(this)"
                               required>
                        <small class="text-xs block mt-1 text-gray-500">
                            Sisa: ${sisa}
                        </small>
                    </td>
                    <td class="px-4 py-3">
                        <select name="kondisi[${productId}]"
                                class="w-full px-3 py-1.5 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-800">
                            <option value="baik">Baik</option>
                            <option value="rusak_ringan">Rusak Ringan</option>
                            <option value="rusak_berat">Rusak Berat</option>
                            <option value="expired">Kadaluarsa</option>
                        </select>
                    </td>
                </tr>
            `;
        });
    }
    
    // Simpan orderId untuk form submission
    document.getElementById('accForm').dataset.orderId = data.id_order || '';
    
    // Tampilkan modal
    document.getElementById('accModal').classList.remove('hidden');
}

function closeAccModal() {
    document.getElementById('accModal').classList.add('hidden');
    document.getElementById('accForm').reset();
    document.getElementById('accForm').dataset.orderId = '';
}

// ========== SUCCESS MODAL FUNCTIONS ==========

function showSuccessModal(message, details = {}) {
    const successMessage = document.getElementById('successMessage');
    let html = `<p class="text-gray-600 mb-2">${message}</p>`;
    
    if (details.total_diterima) {
        html += `<p class="text-sm text-gray-500">Total diterima: <span class="font-semibold">${details.total_diterima} barang</span></p>`;
    }
    if (details.status_baru) {
        html += `<p class="text-sm text-gray-500">Status pesanan: <span class="font-semibold">${details.status_baru}</span></p>`;
    }
    
    successMessage.innerHTML = html;
    document.getElementById('successModal').classList.remove('hidden');
}

function closeSuccessModal() {
    document.getElementById('successModal').classList.add('hidden');
    location.reload();
}

// ========== FORM SUBMISSION ==========

function submitAccForm(event) {
    event.preventDefault();
    
    const orderId = document.getElementById('accForm').dataset.orderId;
    if (!orderId) {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'ID pesanan tidak ditemukan'
        });
        return;
    }
    
    // Validasi minimal satu barang diterima
    const inputDiterima = event.target.querySelectorAll('input[name^="diterima"]');
    let totalDiterima = 0;
    
    inputDiterima.forEach(input => {
        const value = parseInt(input.value) || 0;
        const max = parseInt(input.max);
        if (value > max) {
            input.value = max;
        }
        totalDiterima += parseInt(input.value) || 0;
    });
    
    if (totalDiterima === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian!',
            text: 'Harap isi jumlah barang yang diterima!'
        });
        return;
    }
    
    Swal.fire({
        title: 'Konfirmasi ACC?',
        html: `<div class="text-left">
                  <p>Jumlah barang yang akan di-ACC: <strong>${totalDiterima} item</strong></p>
                  <p class="text-sm mt-2">Stok produk akan otomatis bertambah setelah di-ACC.</p>
               </div>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, ACC Barang!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Kirim data ke server
            submitAccToServer(orderId, event.target);
        }
    });
}

function submitAccToServer(orderId, formElement) {
    // 1. Kumpulkan data dari form
    const tglTerima = document.getElementById('tglTerima').value;
    const penerima = document.getElementById('penerima').value;
    const catatan = document.getElementById('catatanAcc').value;

    // 2. Kumpulkan data barang yang diterima dengan format yang benar
    const diterima = {};
    const kondisi = {};

    // Ambil semua input dengan nama yang mengandung "diterima"
    const diterimaInputs = formElement.querySelectorAll('input[name^="diterima"]');
    const kondisiSelects = formElement.querySelectorAll('select[name^="kondisi"]');

    // Proses input diterima
    diterimaInputs.forEach(input => {
        const name = input.name; // Format: "diterima[19]"
        const match = name.match(/\[(\d+)\]/); // Ambil angka dari dalam []
        if (match && match[1]) {
            const productId = match[1];
            const jumlah = parseInt(input.value) || 0;
            if (jumlah > 0) {
                diterima[productId] = jumlah;
            }
        }
    });

    // Proses select kondisi
    kondisiSelects.forEach(select => {
        const name = select.name; // Format: "kondisi[19]"
        const match = name.match(/\[(\d+)\]/); // Ambil angka dari dalam []
        if (match && match[1]) {
            const productId = match[1];
            kondisi[productId] = select.value;
        }
    });

    // 3. Siapkan data untuk dikirim sebagai JSON
    const requestData = {
        tgl_terima: tglTerima,
        penerima: penerima,
        catatan: catatan,
        diterima: JSON.stringify(diterima),
        kondisi: JSON.stringify(kondisi),
        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
    };

    // 4. Tampilkan loading
    Swal.fire({
        title: 'Mengirim Data...',
        text: 'Sedang memproses ACC barang',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // 5. Kirim ke server menggunakan route yang benar
    fetch(`<?= base_url("admin/supplier/penerimaan-barang/acc") ?>/${orderId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: new URLSearchParams(requestData)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        Swal.close();

        console.log('Response dari server:', data);

        if (data.success) {
            closeAccModal();
            showSuccessModal(data.message || 'Barang berhasil di-ACC!', {
                total_diterima: data.total_diterima || 0,
                status_baru: data.status_baru || 'updated'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: data.message || 'Terjadi kesalahan saat memproses ACC'
            });
        }
    })
    .catch(error => {
        Swal.close();
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error Koneksi!',
            html: `<div class="text-left">
                      <p>Terjadi kesalahan saat mengirim data:</p>
                      <p class="text-sm mt-2">${error.message}</p>
                      <p class="text-sm">Pastikan route controller sudah benar.</p>
                   </div>`
        });
    });
}

// ========== UTILITY FUNCTIONS ==========

function refreshData() {
    Swal.fire({
        title: 'Memperbarui data...',
        text: 'Silakan tunggu sebentar',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Reload halaman setelah 1.5 detik
    setTimeout(() => {
        location.reload();
    }, 1500);
}

// Search functionality
document.getElementById('searchAcc').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        // Skip row kosong
        if (row.cells.length === 1) return;
        
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

// Filter status
document.getElementById('statusFilter').addEventListener('change', function() {
    const status = this.value;
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        // Skip row kosong
        if (row.cells.length === 1) return;
        
        if (!status) {
            row.style.display = '';
            return;
        }
        
        const statusText = row.querySelector('td:nth-child(5)').textContent.toLowerCase();
        if (statusText.includes(status)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Close modal dengan ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAccModal();
        closeSuccessModal();
    }
});

// Load statistik saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    loadOrderStats();
});
</script>

<?= $this->endSection() ?> 