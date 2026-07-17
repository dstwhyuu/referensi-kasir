<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold" style="color:var(--text)">Buat Pesanan ke Supplier</h1>
            <p class="text-sm mt-1" style="color:var(--subtext)">
                <i class="fas fa-shopping-cart mr-2"></i>Form untuk memesan produk baru dari supplier
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?= base_url('admin/supplier') ?>" 
               class="px-4 py-2 rounded-lg text-sm"
               style="border:1px solid var(--border); color:var(--text)">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Supplier
            </a>
        </div>
    </div>

    <!-- Form Pesanan -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #3b82f6">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-file-alt" style="color: #3b82f6"></i>
            <span style="color: var(--text)">Form Pesanan Baru</span>
        </h4>

        <form id="pesananForm" action="<?= base_url('admin/supplier/pesanan-baru/simpan') ?>" method="POST" class="space-y-6">
            <?= csrf_field() ?>
            
            <!-- Informasi Supplier -->
            <div class="space-y-4">
                <h5 class="font-medium" style="color:var(--text)">
                    <i class="fas fa-truck mr-2"></i>Informasi Supplier
                </h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                            Pilih Supplier *
                        </label>
                        <select name="id_supplier" id="supplierSelect" class="w-full px-4 py-3 rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                required>
                            <option value="">-- Pilih Supplier --</option>
                            <?php foreach($suppliers as $supplier): ?>
                                <?php if($supplier['status_supplier'] == 'aktif'): ?>
                                    <option value="<?= $supplier['id_supplier'] ?>">
                                        <?= esc($supplier['nama_perusahaan'] ?: $supplier['nama_supplier']) ?> 
                                        - <?= esc($supplier['nama_supplier']) ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                            Tanggal Pesan *
                        </label>
                        <input type="date" name="tanggal_pesan" id="tanggalPesan" 
                               class="w-full px-4 py-3 rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                               value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                            Estimasi Kedatangan
                        </label>
                        <input type="date" name="estimasi_tiba" id="estimasiTiba" 
                               class="w-full px-4 py-3 rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text)">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                            Kode Pesanan
                        </label>
                        <input type="text" name="kode_pesanan" id="kodePesanan"
                               class="w-full px-4 py-3 rounded-lg border"
                               style="border-color:var(--border); color:var(--text); background:var(--input-bg)"
                               value="<?= 'PO-' . date('Ymd') . '-' . strtoupper(substr(md5(time()), 0, 6)) ?>" readonly>
                    </div>
                </div>
            </div>

            <!-- Tambah Produk -->
            <div class="space-y-4">
                <h5 class="font-medium" style="color:var(--text)">
                    <i class="fas fa-boxes mr-2"></i>Tambah Produk yang Dipesan
                </h5>
                <div class="glass-card rounded-lg p-4" style="background:var(--input-bg)">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                        <div class="md:col-span-5">
                            <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                                Produk
                            </label>
                            <select id="productSelect" class="w-full px-4 py-2.5 rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    style="background:var(--card-bg); border-color:var(--border); color:var(--text)">
                                <option value="">-- Pilih Produk --</option>
                                <?php foreach($produk as $item): ?>
                                    <option value="<?= $item['kode_produk'] ?>" 
                                            data-harga-beli="<?= $item['harga_beli'] ?>"
                                            data-nama-produk="<?= esc($item['nama_produk']) ?>">
                                        <?= esc($item['nama_produk']) ?> 
                                        (Stok: <?= $item['stok'] ?>, Harga Beli: Rp <?= number_format($item['harga_beli'], 0, ',', '.') ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                                Qty
                            </label>
                            <input type="number" id="quantity" min="1" value="1" 
                                   class="w-full px-4 py-2.5 rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   style="background:var(--card-bg); border-color:var(--border); color:var(--text)">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                                Harga Satuan (Rp)
                            </label>
                            <input type="number" id="hargaSatuan" min="0" 
                                   class="w-full px-4 py-2.5 rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   style="background:var(--card-bg); border-color:var(--border); color:var(--text)"
                                   placeholder="0">
                        </div>
                        <div class="md:col-span-2">
                            <button type="button" onclick="tambahProduk()" 
                                    class="w-full px-4 py-2.5 rounded-lg text-white font-medium"
                                    style="background:linear-gradient(135deg, #667eea 0%, #764ba2 100%)">
                                <i class="fas fa-plus mr-2"></i>Tambah
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Daftar Produk yang Dipesan -->
                <div class="space-y-4">
                    <h6 class="font-medium text-sm" style="color:var(--text)">
                        <i class="fas fa-list mr-2"></i>Daftar Produk yang Dipesan
                    </h6>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y rounded-lg overflow-hidden" style="border-color:var(--border)">
                            <thead>
                                <tr style="background:var(--input-bg)">
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Produk</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Qty</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Harga Satuan</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Subtotal</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="produkTableBody" class="divide-y" style="border-color:var(--border)">
                                <!-- Data akan ditambahkan dinamis -->
                                <tr id="emptyRow">
                                    <td colspan="5" class="px-4 py-8 text-center" style="color:var(--subtext)">
                                        <i class="fas fa-box-open text-3xl mb-2 opacity-50"></i>
                                        <p>Belum ada produk yang ditambahkan</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Input Hidden untuk Data Produk -->
                    <div id="produkInputs">
                        <!-- Data produk akan ditambahkan secara dinamis -->
                    </div>

                    <!-- Total Pesanan -->
                    <div class="flex justify-end">
                        <div class="total-box p-4 w-full md:w-1/3">
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span style="color:var(--text)">Subtotal:</span>
                                    <span class="font-medium" style="color:var(--text)">Rp <span id="subtotal">0</span></span>
                                </div>
                                <div class="flex justify-between">
                                    <span style="color:var(--text)">PPN (2%):</span>
                                    <span class="font-medium" style="color:var(--text)">Rp <span id="ppn">0</span></span>
                                </div>
                                <div class="border-t pt-2" style="border-color:var(--border)">
                                    <div class="flex justify-between">
                                        <span class="font-bold" style="color:var(--text)">Total Pesanan:</span>
                                        <span class="text-xl font-bold" style="color:#3b82f6">Rp <span id="totalPesanan">0</span></span>
                                    </div>
                                </div>
                                <input type="hidden" name="total_pesanan" id="totalPesananInput" value="0">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Catatan dan Tombol -->
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                        Catatan Pesanan (Opsional)
                    </label>
                    <textarea name="catatan" id="catatan" rows="3" 
                              class="w-full px-4 py-3 rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                              style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                              placeholder="Catatan untuk supplier..."></textarea>
                </div>

                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t" style="border-color:var(--border)">
                    <button type="button" onclick="resetForm()" 
                            class="px-6 py-3 rounded-lg font-medium"
                            style="border:1px solid var(--border); color:var(--text)">
                        <i class="fas fa-redo mr-2"></i>Reset
                    </button>
                    <button type="submit" 
                            class="px-6 py-3 rounded-lg font-medium text-white"
                            style="background:linear-gradient(135deg, #10b981 0%, #059669 100%)">
                        <i class="fas fa-paper-plane mr-2"></i>Kirim Pesanan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// ========== GLOBAL VARIABLES ==========
let produkList = [];
let produkCounter = 0;

// ========== HELPER FUNCTIONS ==========
function formatRupiah(angka) {
    if (!angka) return '0';
    return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function showAlert(title, message, type = 'warning') {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: type,
            title: title,
            text: message,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    } else {
        alert(title + ': ' + message);
    }
}

function hitungTotal() {
    let subtotal = 0;

    produkList.forEach(produk => {
        subtotal += produk.subtotal;
    });

    const ppn = subtotal * 0.02;
    const total = subtotal + ppn;
    
    document.getElementById('subtotal').textContent = formatRupiah(subtotal);
    document.getElementById('ppn').textContent = formatRupiah(Math.round(ppn));
    document.getElementById('totalPesanan').textContent = formatRupiah(Math.round(total));
    document.getElementById('totalPesananInput').value = Math.round(total);
    
    return Math.round(total);
}

// ========== PRODUCT MANAGEMENT FUNCTIONS ==========
function tambahProduk() {
    const productSelect = document.getElementById('productSelect');
    const selectedOption = productSelect.options[productSelect.selectedIndex];
    const productId = productSelect.value;
    const productName = selectedOption.getAttribute('data-nama-produk');
    const quantity = parseInt(document.getElementById('quantity').value) || 0;
    const hargaSatuan = parseInt(document.getElementById('hargaSatuan').value) || 0;
    
    // Validasi
    if (!productId || !productName) {
        showAlert('Peringatan', 'Harap pilih produk terlebih dahulu!', 'warning');
        return;
    }
    
    if (quantity <= 0) {
        showAlert('Error', 'Quantity harus lebih dari 0!', 'error');
        return;
    }
    
    if (hargaSatuan <= 0) {
        showAlert('Error', 'Harga satuan harus lebih dari 0!', 'error');
        return;
    }
    
    // Cek apakah produk sudah ada di list
    const existingIndex = produkList.findIndex(p => p.product_id == productId);
    
    if (existingIndex !== -1) {
        // Update quantity jika produk sudah ada
        produkList[existingIndex].quantity += quantity;
        produkList[existingIndex].subtotal = produkList[existingIndex].quantity * produkList[existingIndex].harga_satuan;
        showAlert('Berhasil', 'Jumlah produk diperbarui!', 'success');
    } else {
        // Tambah produk baru
        const subtotal = quantity * hargaSatuan;
        const produk = {
            id: produkCounter++,
            product_id: productId,
            product_name: productName,
            quantity: quantity,
            harga_satuan: hargaSatuan,
            subtotal: subtotal
        };
        produkList.push(produk);
        showAlert('Berhasil', 'Produk ditambahkan!', 'success');
    }
    
    updateProdukTable();
    resetProdukForm();
}

function hapusProduk(id) {
    Swal.fire({
        title: 'Hapus Produk?',
        text: 'Produk akan dihapus dari daftar pesanan',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        background: 'var(--card-bg)',
        color: 'var(--text)'
    }).then((result) => {
        if (result.isConfirmed) {
            produkList = produkList.filter(produk => produk.id !== id);
            updateProdukTable();
            showAlert('Berhasil', 'Produk dihapus dari daftar!', 'success');
        }
    });
}

function updateProdukTable() {
    const tbody = document.getElementById('produkTableBody');
    const inputsContainer = document.getElementById('produkInputs');
    
    if (produkList.length === 0) {
        tbody.innerHTML = `
            <tr id="emptyRow">
                <td colspan="5" class="px-4 py-8 text-center" style="color:var(--subtext)">
                    <i class="fas fa-box-open text-3xl mb-2 opacity-50"></i>
                    <p>Belum ada produk yang ditambahkan</p>
                </td>
            </tr>
        `;
        inputsContainer.innerHTML = '';
    } else {
        tbody.innerHTML = '';
        inputsContainer.innerHTML = '';
        
        produkList.forEach((produk, index) => {
            // Tambah row di tabel
            tbody.innerHTML += `
                <tr class="hover:bg-opacity-50" style="background:var(--input-bg)">
                    <td class="px-4 py-3 whitespace-nowrap" style="color:var(--text)">
                        <div class="flex items-center">
                            <div class="p-2 rounded-lg mr-3" style="background:rgba(59, 130, 246, 0.1)">
                                <i class="fas fa-box" style="color:#3b82f6"></i>
                            </div>
                            <span>${produk.product_name}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap" style="color:var(--text)">
                        <span class="font-semibold">${produk.quantity}</span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap" style="color:var(--text)">
                        Rp ${formatRupiah(produk.harga_satuan)}
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap font-medium" style="color:var(--text)">
                        <span class="text-blue-600 font-bold">Rp ${formatRupiah(produk.subtotal)}</span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <button type="button" onclick="hapusProduk(${produk.id})" 
                                class="px-3 py-1.5 rounded-lg text-xs transition-all hover:scale-105"
                                style="background:rgba(239, 68, 68, 0.1); color:#ef4444; border:1px solid rgba(239, 68, 68, 0.3)">
                            <i class="fas fa-trash mr-1"></i>Hapus
                        </button>
                    </td>
                </tr>
            `;
            
            // Tambah input hidden untuk data produk
            inputsContainer.innerHTML += `
                <input type="hidden" name="produk[${index}][kode_produk]" value="${produk.product_id}">
                <input type="hidden" name="produk[${index}][quantity]" value="${produk.quantity}">
                <input type="hidden" name="produk[${index}][harga_satuan]" value="${produk.harga_satuan}">
                <input type="hidden" name="produk[${index}][subtotal]" value="${produk.subtotal}">
            `;
        });
    }
    
    hitungTotal();
}

function resetProdukForm() {
    document.getElementById('quantity').value = 1;
    document.getElementById('hargaSatuan').value = '';
    document.getElementById('productSelect').selectedIndex = 0;
}

function resetForm() {
    if (produkList.length > 0) {
        Swal.fire({
            title: 'Reset Form?',
            text: 'Semua data yang sudah diisi akan dihapus!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Reset!',
            cancelButtonText: 'Batal',
            background: 'var(--card-bg)',
            color: 'var(--text)'
        }).then((result) => {
            if (result.isConfirmed) {
                produkList = [];
                updateProdukTable();
                document.getElementById('pesananForm').reset();
                document.getElementById('kodePesanan').value = 'PO-<?= date('Ymd') ?>-<?= strtoupper(substr(md5(time()), 0, 6)) ?>';
                document.getElementById('tanggalPesan').value = '<?= date('Y-m-d') ?>';
                showAlert('Berhasil', 'Form telah direset!', 'success');
            }
        });
    } else {
        document.getElementById('pesananForm').reset();
        document.getElementById('kodePesanan').value = 'PO-<?= date('Ymd') ?>-<?= strtoupper(substr(md5(time()), 0, 6)) ?>';
        document.getElementById('tanggalPesan').value = '<?= date('Y-m-d') ?>';
    }
}

// ========== FORM SUBMISSION ==========
async function submitForm() {
    try {
        const form = document.getElementById('pesananForm');
        const formData = new FormData(form);
        
        // Tampilkan loading
        Swal.fire({
            title: 'Menyimpan...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            },
            background: 'var(--card-bg)',
            color: 'var(--text)'
        });
        
        const response = await fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const data = await response.json();
        
        Swal.close();
        
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message || 'Pesanan berhasil dibuat!',
                showConfirmButton: true,
                confirmButtonText: 'Lihat Pesanan',
                background: 'var(--card-bg)',
                color: 'var(--text)',
                iconColor: '#10b981'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= base_url('admin/supplier/penerimaan-barang') ?>';
                }
            });
            
            // Reset form setelah berhasil
            setTimeout(() => {
                produkList = [];
                updateProdukTable();
                form.reset();
                document.getElementById('kodePesanan').value = 'PO-<?= date('Ymd') ?>-<?= strtoupper(substr(md5(time()), 0, 6)) ?>';
                document.getElementById('tanggalPesan').value = '<?= date('Y-m-d') ?>';
            }, 1000);
        } else {
            showAlert('Gagal!', data.message || 'Terjadi kesalahan saat menyimpan pesanan', 'error');
        }
    } catch (error) {
        Swal.close();
        showAlert('Error!', 'Terjadi kesalahan koneksi: ' + error.message, 'error');
    }
}

// ========== EVENT LISTENERS ==========
document.addEventListener('DOMContentLoaded', function() {
    // Auto-fill harga satuan saat pilih produk
    document.getElementById('productSelect').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const hargaBeli = selectedOption.getAttribute('data-harga-beli');
        
        if (hargaBeli && hargaBeli > 0) {
            document.getElementById('hargaSatuan').value = hargaBeli;
        }
    });
    
    // Form submission handler
    document.getElementById('pesananForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validasi supplier
        if (!document.getElementById('supplierSelect').value) {
            showAlert('Error!', 'Harap pilih supplier terlebih dahulu!', 'error');
            return;
        }
        
        // Validasi produk
        if (produkList.length === 0) {
            showAlert('Peringatan!', 'Harap tambahkan minimal satu produk!', 'warning');
            return;
        }
        
        const total = hitungTotal();
        
        Swal.fire({
            title: 'Kirim Pesanan?',
            html: `
                <div style="text-align: left; padding: 10px;">
                    <p>Pesanan akan dikirim ke supplier dengan detail:</p>
                    <div style="margin-top: 15px; padding: 10px; background: rgba(59, 130, 246, 0.1); border-radius: 8px;">
                        <p><strong>Jumlah Produk:</strong> ${produkList.length} item</p>
                        <p><strong>Total Pesanan:</strong> Rp ${formatRupiah(total)}</p>
                        <p style="font-size: 12px; margin-top: 8px; color: #6b7280;">
                            <i class="fas fa-info-circle"></i> Stok akan bertambah setelah barang diterima
                        </p>
                    </div>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Kirim Pesanan!',
            cancelButtonText: 'Batal',
            background: 'var(--card-bg)',
            color: 'var(--text)',
            iconColor: '#3b82f6',
            width: '500px'
        }).then((result) => {
            if (result.isConfirmed) {
                submitForm();
            }
        });
    });
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl + Enter untuk submit form
        if (e.ctrlKey && e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('pesananForm').dispatchEvent(new Event('submit'));
        }
        
        // Escape untuk reset produk form
        if (e.key === 'Escape') {
            resetProdukForm();
        }
    });
});

// ========== UTILITY FUNCTIONS ==========
function printOrderSummary() {
    if (produkList.length === 0) {
        showAlert('Info', 'Tidak ada produk untuk dicetak', 'info');
        return;
    }
    
    const summary = produkList.map((p, i) => 
        `${i+1}. ${p.product_name} - ${p.quantity} x Rp ${formatRupiah(p.harga_satuan)} = Rp ${formatRupiah(p.subtotal)}`
    ).join('\n');
    
    const total = hitungTotal();
    
    Swal.fire({
        title: 'Ringkasan Pesanan',
        html: `
            <div style="text-align: left; max-height: 300px; overflow-y: auto;">
                <pre style="font-family: monospace; background: rgba(0,0,0,0.05); padding: 15px; border-radius: 8px;">
${summary}

================================
TOTAL: Rp ${formatRupiah(total)}
                </pre>
            </div>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Cetak',
        cancelButtonText: 'Tutup',
        background: 'var(--card-bg)',
        color: 'var(--text)'
    }).then((result) => {
        if (result.isConfirmed) {
            window.print();
        }
    });
}
</script>

<style>
/* Additional Styles */
#produkTableBody tr {
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.total-box {
    background: var(--input-bg);
    border: 1px solid var(--border);
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
}

/* Responsive table */
@media (max-width: 768px) {
    .glass-card {
        padding: 1rem !important;
    }
    
    #produkTableBody td {
        font-size: 0.875rem;
        padding: 0.75rem 0.5rem !important;
    }
}

/* Input focus styles */
input:focus, select:focus, textarea:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    border-color: #3b82f6 !important;
}

/* Select dropdown text color */
select option {
    color: #000000 !important;
    background-color: #ffffff !important;
}
</style>

<?= $this->endSection() ?>