<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold" style="color:var(--text)">Tambah Supplier Baru</h1>
            <p class="text-sm mt-1" style="color:var(--subtext)">
                <i class="fas fa-plus-circle mr-2"></i>Isi form berikut untuk menambahkan supplier baru
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?= base_url('admin/supplier') ?>" 
               class="px-4 py-2 rounded-lg text-sm"
               style="border:1px solid var(--border); color:var(--text)">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Form Container -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #10b981">
        <h4 class="text-lg font-semibold mb-6 flex items-center gap-2">
            <i class="fas fa-file-alt" style="color: #10b981"></i>
            <span style="color: var(--text)">Form Tambah Supplier</span>
        </h4>
        
        <form action="<?= base_url('admin/supplier/store') ?>" method="POST" class="space-y-8">
            <?= csrf_field() ?>
            
            <!-- Section 1: Informasi Dasar -->
            <div class="space-y-6">
                <h5 class="text-md font-semibold flex items-center gap-2 mb-4" style="color:var(--text)">
                    <i class="fas fa-info-circle" style="color:#3b82f6"></i>
                    Informasi Dasar
                </h5>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kode Supplier -->
                    <div class="space-y-2">
                        <label for="kode_supplier" class="text-sm font-medium" style="color:var(--text)">
                            <i class="fas fa-hashtag mr-1 text-xs"></i>Kode Supplier *
                        </label>
                        <input type="text" id="kode_supplier" name="kode_supplier" 
                               value="<?= $kode_supplier ?>" readonly
                               class="w-full px-4 py-2.5 rounded-lg border"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text); cursor:not-allowed">
                    </div>
                    
                    <!-- Nama Supplier -->
                    <div class="space-y-2">
                        <label for="nama_supplier" class="text-sm font-medium" style="color:var(--text)">
                            <i class="fas fa-user-tag mr-1 text-xs"></i>Nama Supplier *
                        </label>
                        <input type="text" id="nama_supplier" name="nama_supplier" 
                               value="<?= old('nama_supplier') ?>" required
                               class="w-full px-4 py-2.5 rounded-lg border <?= isset($errors['nama_supplier']) ? 'border-red-500' : '' ?>"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                               placeholder="Masukkan nama supplier">
                        <?php if(isset($errors['nama_supplier'])): ?>
                            <p class="text-xs text-red-500 mt-1 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i><?= $errors['nama_supplier'] ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Nama Perusahaan -->
                    <div class="space-y-2">
                        <label for="nama_perusahaan" class="text-sm font-medium" style="color:var(--text)">
                            <i class="fas fa-building mr-1 text-xs"></i>Nama Perusahaan
                        </label>
                        <input type="text" id="nama_perusahaan" name="nama_perusahaan" 
                               value="<?= old('nama_perusahaan') ?>"
                               class="w-full px-4 py-2.5 rounded-lg border"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                               placeholder="Masukkan nama perusahaan">
                    </div>
                    
                    <!-- Email -->
                    <div class="space-y-2">
                        <label for="email" class="text-sm font-medium" style="color:var(--text)">
                            <i class="fas fa-envelope mr-1 text-xs"></i>Email
                        </label>
                        <input type="email" id="email" name="email" 
                               value="<?= old('email') ?>"
                               class="w-full px-4 py-2.5 rounded-lg border <?= isset($errors['email']) ? 'border-red-500' : '' ?>"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                               placeholder="email@perusahaan.com">
                        <?php if(isset($errors['email'])): ?>
                            <p class="text-xs text-red-500 mt-1 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i><?= $errors['email'] ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Telepon -->
                    <div class="space-y-2">
                        <label for="telepon" class="text-sm font-medium" style="color:var(--text)">
                            <i class="fas fa-phone mr-1 text-xs"></i>Telepon *
                        </label>
                        <input type="text" id="telepon" name="telepon" 
                               value="<?= old('telepon') ?>" required
                               class="w-full px-4 py-2.5 rounded-lg border <?= isset($errors['telepon']) ? 'border-red-500' : '' ?>"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                               placeholder="0812-3456-7890">
                        <?php if(isset($errors['telepon'])): ?>
                            <p class="text-xs text-red-500 mt-1 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i><?= $errors['telepon'] ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Alamat -->
                <div class="space-y-2">
                    <label for="alamat" class="text-sm font-medium" style="color:var(--text)">
                        <i class="fas fa-map-marker-alt mr-1 text-xs"></i>Alamat *
                    </label>
                    <textarea id="alamat" name="alamat" rows="3" required
                              class="w-full px-4 py-2.5 rounded-lg border <?= isset($errors['alamat']) ? 'border-red-500' : '' ?>"
                              style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                              placeholder="Masukkan alamat lengkap"><?= old('alamat') ?></textarea>
                    <?php if(isset($errors['alamat'])): ?>
                        <p class="text-xs text-red-500 mt-1 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i><?= $errors['alamat'] ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Section 2: Lokasi -->
            <div class="space-y-6">
                <h5 class="text-md font-semibold flex items-center gap-2 mb-4" style="color:var(--text)">
                    <i class="fas fa-map-marked-alt" style="color:#f59e0b"></i>
                    Informasi Lokasi
                </h5>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Kota -->
                    <div class="space-y-2">
                        <label for="kota" class="text-sm font-medium" style="color:var(--text)">
                            Kota
                        </label>
                        <input type="text" id="kota" name="kota" 
                               value="<?= old('kota') ?>"
                               class="w-full px-4 py-2.5 rounded-lg border"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                               placeholder="Nama kota">
                    </div>
                    
                    <!-- Provinsi -->
                    <div class="space-y-2">
                        <label for="provinsi" class="text-sm font-medium" style="color:var(--text)">
                            Provinsi
                        </label>
                        <input type="text" id="provinsi" name="provinsi" 
                               value="<?= old('provinsi') ?>"
                               class="w-full px-4 py-2.5 rounded-lg border"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                               placeholder="Nama provinsi">
                    </div>
                    
                    <!-- Kode Pos -->
                    <div class="space-y-2">
                        <label for="kode_pos" class="text-sm font-medium" style="color:var(--text)">
                            Kode Pos
                        </label>
                        <input type="text" id="kode_pos" name="kode_pos" 
                               value="<?= old('kode_pos') ?>"
                               class="w-full px-4 py-2.5 rounded-lg border"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                               placeholder="12345">
                    </div>
                </div>
            </div>
            
            <!-- Section 3: Kontak Person -->
            <div class="space-y-6">
                <h5 class="text-md font-semibold flex items-center gap-2 mb-4" style="color:var(--text)">
                    <i class="fas fa-user-friends" style="color:#8b5cf6"></i>
                    Kontak Person
                </h5>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Kontak -->
                    <div class="space-y-2">
                        <label for="nama_kontak" class="text-sm font-medium" style="color:var(--text)">
                            Nama Kontak Person
                        </label>
                        <input type="text" id="nama_kontak" name="nama_kontak" 
                               value="<?= old('nama_kontak') ?>"
                               class="w-full px-4 py-2.5 rounded-lg border"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                               placeholder="Nama lengkap kontak">
                    </div>
                    
                    <!-- Telepon Kontak -->
                    <div class="space-y-2">
                        <label for="telepon_kontak" class="text-sm font-medium" style="color:var(--text)">
                            Telepon Kontak
                        </label>
                        <input type="text" id="telepon_kontak" name="telepon_kontak" 
                               value="<?= old('telepon_kontak') ?>"
                               class="w-full px-4 py-2.5 rounded-lg border"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                               placeholder="0812-3456-7890">
                    </div>
                </div>
            </div>
            
            <!-- Section 4: Informasi Bisnis -->
            <div class="space-y-6">
                <h5 class="text-md font-semibold flex items-center gap-2 mb-4" style="color:var(--text)">
                    <i class="fas fa-chart-line" style="color:#3b82f6"></i>
                    Informasi Bisnis
                </h5>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <!-- Kategori -->
                    <div class="space-y-2">
                        <label for="kategori_supplier" class="text-sm font-medium" style="color:var(--text)">
                            Kategori Supplier
                        </label>
                        <select id="kategori_supplier" name="kategori_supplier"
                                class="w-full px-4 py-2.5 rounded-lg border"
                                style="background:var(--input-bg); border-color:var(--border); color:var(--text)">
                            <option value="produk" <?= old('kategori_supplier') == 'produk' ? 'selected' : '' ?>>Produk</option>
                            <option value="bahan_baku" <?= old('kategori_supplier') == 'bahan_baku' ? 'selected' : '' ?>>Bahan Baku</option>
                            <option value="peralatan" <?= old('kategori_supplier') == 'peralatan' ? 'selected' : '' ?>>Peralatan</option>
                            <option value="jasa" <?= old('kategori_supplier') == 'jasa' ? 'selected' : '' ?>>Jasa</option>
                            <option value="lainnya" <?= old('kategori_supplier') == 'lainnya' ? 'selected' : '' ?>>Lainnya</option>
                        </select>
                    </div>
                    
                    <!-- Status -->
                    <div class="space-y-2">
                        <label for="status_supplier" class="text-sm font-medium" style="color:var(--text)">
                            Status Supplier
                        </label>
                        <select id="status_supplier" name="status_supplier"
                                class="w-full px-4 py-2.5 rounded-lg border"
                                style="background:var(--input-bg); border-color:var(--border); color:var(--text)">
                            <option value="aktif" <?= old('status_supplier') == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= old('status_supplier') == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                            <option value="ditangguhkan" <?= old('status_supplier') == 'ditangguhkan' ? 'selected' : '' ?>>Ditangguhkan</option>
                        </select>
                    </div>
                    
                    <!-- Terms -->
                    <div class="space-y-2">
                        <label for="terms_pembayaran" class="text-sm font-medium" style="color:var(--text)">
                            Syarat Pembayaran
                        </label>
                        <select id="terms_pembayaran" name="terms_pembayaran"
                                class="w-full px-4 py-2.5 rounded-lg border"
                                style="background:var(--input-bg); border-color:var(--border); color:var(--text)">
                            <option value="cash" <?= old('terms_pembayaran') == 'cash' ? 'selected' : '' ?>>Cash</option>
                            <option value="7_hari" <?= old('terms_pembayaran') == '7_hari' ? 'selected' : '' ?>>7 Hari</option>
                            <option value="14_hari" <?= old('terms_pembayaran') == '14_hari' ? 'selected' : '' ?>>14 Hari</option>
                            <option value="30_hari" <?= old('terms_pembayaran') == '30_hari' ? 'selected' : '' ?>>30 Hari</option>
                            <option value="60_hari" <?= old('terms_pembayaran') == '60_hari' ? 'selected' : '' ?>>60 Hari</option>
                        </select>
                    </div>
                    
                    <!-- Rating -->
                    <div class="space-y-2">
                        <label for="rating_supplier" class="text-sm font-medium" style="color:var(--text)">
                            Rating Supplier
                        </label>
                        <select id="rating_supplier" name="rating_supplier"
                                class="w-full px-4 py-2.5 rounded-lg border"
                                style="background:var(--input-bg); border-color:var(--border); color:var(--text)">
                            <option value="5" <?= old('rating_supplier') == '5' ? 'selected' : '' ?>>
                                <span class="text-yellow-500">★★★★★</span> (Sangat Baik)
                            </option>
                            <option value="4" <?= old('rating_supplier') == '4' ? 'selected' : '' ?>>
                                <span class="text-yellow-500">★★★★☆</span> (Baik)
                            </option>
                            <option value="3" <?= old('rating_supplier') == '3' ? 'selected' : '' ?>>
                                <span class="text-yellow-500">★★★☆☆</span> (Cukup)
                            </option>
                            <option value="2" <?= old('rating_supplier') == '2' ? 'selected' : '' ?>>
                                <span class="text-yellow-500">★★☆☆☆</span> (Kurang)
                            </option>
                            <option value="1" <?= old('rating_supplier') == '1' ? 'selected' : '' ?>>
                                <span class="text-yellow-500">★☆☆☆☆</span> (Buruk)
                            </option>
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Website -->
                    <div class="space-y-2">
                        <label for="website" class="text-sm font-medium" style="color:var(--text)">
                            <i class="fas fa-globe mr-1 text-xs"></i>Website
                        </label>
                        <input type="text" id="website" name="website" 
                               value="<?= old('website') ?>"
                               class="w-full px-4 py-2.5 rounded-lg border"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                               placeholder="https://example.com">
                    </div>
                    
                    <!-- Limit Kredit -->
                    <div class="space-y-2">
                        <label for="limit_kredit" class="text-sm font-medium" style="color:var(--text)">
                            <i class="fas fa-credit-card mr-1 text-xs"></i>Limit Kredit
                        </label>
                        <input type="number" id="limit_kredit" name="limit_kredit" 
                               value="<?= old('limit_kredit') ?>" min="0" step="1000"
                               class="w-full px-4 py-2.5 rounded-lg border"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                               placeholder="0">
                    </div>
                    
                    <!-- Tanggal Bergabung -->
                    <div class="space-y-2">
                        <label for="tanggal_bergabung" class="text-sm font-medium" style="color:var(--text)">
                            <i class="fas fa-calendar-alt mr-1 text-xs"></i>Tanggal Bergabung
                        </label>
                        <input type="date" id="tanggal_bergabung" name="tanggal_bergabung" 
                               value="<?= old('tanggal_bergabung', date('Y-m-d')) ?>"
                               class="w-full px-4 py-2.5 rounded-lg border"
                               style="background:var(--input-bg); border-color:var(--border); color:var(--text)">
                    </div>
                </div>
            </div>
            
            <!-- Section 5: Catatan -->
            <div class="space-y-6">
                <h5 class="text-md font-semibold flex items-center gap-2 mb-4" style="color:var(--text)">
                    <i class="fas fa-sticky-note" style="color:#10b981"></i>
                    Catatan Tambahan
                </h5>
                
                <div class="space-y-2">
                    <textarea id="catatan" name="catatan" rows="3"
                              class="w-full px-4 py-2.5 rounded-lg border"
                              style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                              placeholder="Masukkan catatan tambahan atau informasi penting lainnya..."><?= old('catatan') ?></textarea>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-between items-center pt-6 border-t gap-4" style="border-color:var(--border)">
                <div class="text-sm" style="color:var(--subtext)">
                    <i class="fas fa-info-circle mr-1"></i>
                    <span>Kolom dengan tanda * wajib diisi</span>
                </div>
                
                <div class="flex items-center gap-3">
                    <a href="<?= base_url('admin/supplier') ?>" 
                       class="px-6 py-2.5 rounded-lg text-sm font-medium"
                       style="border:1px solid var(--border); color:var(--text)">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                    <button type="submit" 
                            class="btn-primary px-6 py-2.5 rounded-lg text-sm font-medium">
                        <i class="fas fa-save mr-2"></i>Simpan Supplier
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Auto-format phone number
document.getElementById('telepon').addEventListener('input', function(e) {
    var value = e.target.value.replace(/\D/g, '');
    if (value.length > 2 && value.length <= 6) {
        value = value.replace(/(\d{2})(\d+)/, '$1-$2');
    } else if (value.length > 6 && value.length <= 10) {
        value = value.replace(/(\d{2})(\d{4})(\d+)/, '$1-$2-$3');
    } else if (value.length > 10) {
        value = value.replace(/(\d{2})(\d{4})(\d{4})/, '$1-$2-$3');
    }
    e.target.value = value;
});

// Format phone number for kontak as well
document.getElementById('telepon_kontak').addEventListener('input', function(e) {
    var value = e.target.value.replace(/\D/g, '');
    if (value.length > 2 && value.length <= 6) {
        value = value.replace(/(\d{2})(\d+)/, '$1-$2');
    } else if (value.length > 6 && value.length <= 10) {
        value = value.replace(/(\d{2})(\d{4})(\d+)/, '$1-$2-$3');
    } else if (value.length > 10) {
        value = value.replace(/(\d{2})(\d{4})(\d{4})/, '$1-$2-$3');
    }
    e.target.value = value;
});

// Format limit kredit on blur
document.getElementById('limit_kredit').addEventListener('blur', function(e) {
    var value = e.target.value;
    if (value) {
        e.target.value = parseInt(value).toLocaleString('id-ID');
    }
});

// Format limit kredit on focus (remove formatting for editing)
document.getElementById('limit_kredit').addEventListener('focus', function(e) {
    var value = e.target.value.replace(/\./g, '');
    if (!isNaN(value)) {
        e.target.value = parseInt(value) || '';
    }
});

// Show validation errors in toast
<?php if(isset($errors) && !empty($errors)): ?>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Validasi Error',
            html: 'Terdapat kesalahan dalam pengisian form.<br><small>Silakan periksa kolom yang ditandai.</small>',
            timer: 4000,
            showConfirmButton: true,
            background: 'var(--card-bg)',
            color: 'var(--text)',
            iconColor: '#ef4444'
        });
        
        // Scroll to first error
        const firstError = document.querySelector('.border-red-500');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstError.focus();
        }
    });
<?php endif; ?>

// Animate form on load
document.addEventListener('DOMContentLoaded', function() {
    const formCard = document.querySelector('.glass-card');
    formCard.classList.add('animate-fadeIn');
    
    // Add focus styles to inputs
    const inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.style.boxShadow = '0 0 0 3px rgba(59, 130, 246, 0.1)';
            this.style.borderColor = 'var(--accent)';
        });
        
        input.addEventListener('blur', function() {
            this.style.boxShadow = '';
            this.style.borderColor = 'var(--border)';
        });
    });
});
</script>
<?= $this->endSection() ?>