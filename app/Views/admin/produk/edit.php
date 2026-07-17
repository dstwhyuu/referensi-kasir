<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto">
    <div class="glass-card p-6 rounded-2xl border-l-4 animate-fadeIn" style="border-color: #f59e0b">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-edit" style="color: #f59e0b"></i>
            <span style="color: var(--text)">Edit Produk</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-3 rounded-xl bg-yellow-500/10">
                    <i class="fas fa-edit text-yellow-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm mt-1" style="color:var(--subtext)">Update informasi produk</p>
                </div>
            </div>

            <?php if(session()->getFlashdata('errors')): ?>
                <div class="alert-error p-4 rounded-lg mb-6">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-circle mr-3 mt-0.5 text-red-500"></i>
                        <div class="flex-1">
                            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                                <p class="mb-1"><?= $error ?></p>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/produk/update/' . $produk['kode_produk']) ?>" method="post" enctype="multipart/form-data" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                        <i class="fas fa-tag mr-2"></i>Nama Produk
                    </label>
                    <input type="text" name="nama_produk" value="<?= old('nama_produk', $produk['nama_produk']) ?>" 
                           class="input-field w-full p-3 rounded-lg focus:outline-none" 
                           placeholder="Masukkan nama produk" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                        <i class="fas fa-layer-group mr-2"></i>Jenis Produk
                    </label>
                    <select name="kode_jenis" 
                            class="input-field w-full p-3 rounded-lg focus:outline-none" required>
                        <?php foreach($jenis_produk as $jp): ?>
                        <option value="<?= $jp['kode_jenis'] ?>" <?= $jp['kode_jenis'] == $produk['kode_jenis'] ? 'selected' : '' ?>>
                            <?= $jp['nama_jenis'] ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                            <i class="fas fa-arrow-down mr-2"></i>Harga Beli
                        </label>
                        <input type="number" name="harga_beli" value="<?= old('harga_beli', $produk['harga_beli']) ?>" 
                               class="input-field w-full p-3 rounded-lg focus:outline-none" 
                               placeholder="Masukkan harga beli" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                            <i class="fas fa-arrow-up mr-2"></i>Harga Jual
                        </label>
                        <input type="number" name="harga" value="<?= old('harga', $produk['harga']) ?>" 
                               class="input-field w-full p-3 rounded-lg focus:outline-none" 
                               placeholder="Masukkan harga jual" required>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                            <i class="fas fa-boxes mr-2"></i>Stok
                        </label>
                        <input type="number" name="stok" value="<?= old('stok', $produk['stok']) ?>" 
                               class="input-field w-full p-3 rounded-lg focus:outline-none" 
                               placeholder="Masukkan jumlah stok" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                            <i class="fas fa-calendar-times mr-2"></i>Tanggal Expired
                        </label>
                        <input type="date" name="tanggal_exp" value="<?= old('tanggal_exp', $produk['tanggal_exp']) ?>" 
                               class="input-field w-full p-3 rounded-lg focus:outline-none">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                        <i class="fas fa-image mr-2"></i>Foto Produk
                    </label>
                    <input type="file" name="foto_produk" 
                           class="input-field w-full p-3 rounded-lg focus:outline-none" 
                           accept="image/*">
                    <p class="text-xs mt-2" style="color:var(--subtext)">
                        <i class="fas fa-info-circle mr-1"></i>Kosongkan jika tidak ingin mengubah foto. Ukuran maksimal 2MB.
                    </p>
                    <?php if($produk['foto_produk']): ?>
                    <div class="mt-3 flex items-center gap-3">
                        <img src="<?= base_url('uploads/produk/' . $produk['foto_produk']) ?>" 
                             alt="<?= $produk['nama_produk'] ?>" 
                             class="w-20 h-20 object-cover rounded-lg border"
                             style="border-color:var(--border)">
                        <div>
                            <p class="text-sm font-medium">Foto saat ini</p>
                            <p class="text-xs" style="color:var(--subtext)"><?= $produk['foto_produk'] ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                        <i class="fas fa-barcode mr-2"></i>Barcode
                    </label>
                    <?php if (!empty($produk['barcode'])): ?>
                        <div class="glass-card p-4 rounded-lg">
                            <div class="flex flex-col items-center">
                                <img src="<?= base_url('admin/barcode/generate/' . $produk['barcode']) ?>" 
                                     alt="Barcode <?= $produk['barcode'] ?>" 
                                     class="w-48 h-16 object-contain mx-auto mb-3">
                                <div class="font-mono text-sm font-medium mb-2">
                                    <?= $produk['barcode'] ?>
                                </div>
                                <div class="alert-success p-3 rounded-lg text-center">
                                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                    Barcode sudah tersedia dan bisa discan oleh alat scanner
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert-warning p-4 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle text-yellow-500 mr-3"></i>
                                <div>
                                    <p class="font-medium">Produk ini belum memiliki barcode</p>
                                    <p class="text-sm mt-1" style="color:var(--text)">Barcode akan digenerate otomatis saat Anda menyimpan perubahan.</p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="flex gap-3 pt-4">
                    <button type="submit" class="btn-primary flex-1 p-3 rounded-lg font-medium">
                        <i class="fas fa-sync-alt mr-2"></i>Update Produk
                    </button>
                    <a href="<?= base_url('admin/produk') ?>" 
                       class="btn-ghost flex-1 p-3 rounded-lg font-medium text-center">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>