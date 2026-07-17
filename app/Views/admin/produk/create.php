<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto">
    <div class="glass-card p-6 rounded-2xl border-l-4 animate-fadeIn" style="border-color: #3b82f6">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-box-circle-plus" style="color: #3b82f6"></i>
            <span style="color: var(--text)">Tambah Produk Baru</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-3 rounded-xl bg-blue-500/10">
                    <i class="fas fa-box-circle-plus text-blue-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm mt-1" style="color:var(--subtext)">Isi form untuk menambah produk baru</p>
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

            <form action="<?= base_url('admin/produk/store') ?>" method="post" enctype="multipart/form-data" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                        <i class="fas fa-tag mr-2"></i>Nama Produk
                    </label>
                    <input type="text" name="nama_produk" 
                           class="input-field w-full p-3 rounded-lg focus:outline-none" 
                           placeholder="Masukkan nama produk" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                        <i class="fas fa-layer-group mr-2"></i>Jenis Produk
                    </label>
                    <select name="kode_jenis"
                            class="input-field w-full p-3 rounded-lg focus:outline-none" style="color:black" required>
                        <option value="" style="color:black">-- Pilih Jenis --</option>
                        <?php foreach($jenis_produk as $jp): ?>
                        <option value="<?= $jp['kode_jenis'] ?>" style="color:black"><?= $jp['nama_jenis'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                            <i class="fas fa-arrow-down mr-2"></i>Harga Beli
                        </label>
                        <input type="number" name="harga_beli" 
                               class="input-field w-full p-3 rounded-lg focus:outline-none" 
                               placeholder="Masukkan harga beli" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                            <i class="fas fa-arrow-up mr-2"></i>Harga Jual
                        </label>
                        <input type="number" name="harga" 
                               class="input-field w-full p-3 rounded-lg focus:outline-none" 
                               placeholder="Masukkan harga jual" required>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                            <i class="fas fa-boxes mr-2"></i>Stok
                        </label>
                        <input type="number" name="stok" 
                               class="input-field w-full p-3 rounded-lg focus:outline-none" 
                               placeholder="Masukkan jumlah stok" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                            <i class="fas fa-calendar-times mr-2"></i>Tanggal Expired
                        </label>
                        <input type="date" name="tanggal_exp" 
                               class="input-field w-full p-3 rounded-lg focus:outline-none" required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                        <i class="fas fa-image mr-2"></i>Foto Produk
                    </label>
                    <input type="file" name="foto_produk" 
                           class="input-field w-full p-3 rounded-lg focus:outline-none" 
                           accept="image/*" required>
                    <p class="text-xs mt-2" style="color:var(--subtext)">
                        <i class="fas fa-info-circle mr-1"></i>Ukuran maksimal 2MB. Format: JPG, PNG, GIF
                    </p>
                </div>
                
                <div>
                    <div class="alert-success p-4 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-3 text-green-500"></i>
                            <div>
                                <p class="font-medium">Barcode akan digenerate otomatis</p>
                                <p class="text-sm mt-1" style="color:var(--text)">Saat produk disimpan, barcode akan dibuat secara otomatis dan dapat discan dengan alat scanner.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex gap-3 pt-4">
                    <button type="submit" class="btn-primary flex-1 p-3 rounded-lg font-medium">
                        <i class="fas fa-save mr-2"></i>Simpan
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