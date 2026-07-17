<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header (TIDAK DITAMBAH BORDER) -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold" style="color:var(--text)">Detail Supplier</h1>
            <p class="text-sm mt-1" style="color:var(--subtext)">
                <i class="fas fa-info-circle mr-2"></i>Informasi lengkap supplier <?= $supplier['nama_supplier'] ?>
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?= base_url('admin/supplier') ?>" 
               class="px-4 py-2 rounded-lg text-sm"
               style="border:1px solid var(--border); color:var(--text)">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
            <a href="<?= base_url('admin/supplier/edit/'.$supplier['id_supplier']) ?>" 
               class="btn-primary px-4 py-2 rounded-lg text-sm">
                <i class="fas fa-edit mr-2"></i>Edit Supplier
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Informasi Utama -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Informasi Dasar (DITAMBAH BORDER) -->
            <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #3b82f6">
                <div class="flex justify-between items-start mb-6">
                    <h4 class="text-lg font-semibold flex items-center gap-2" style="color:var(--text)">
                        <i class="fas fa-user-tie" style="color: #3b82f6"></i>
                        Informasi Supplier
                    </h4>
                    <div>
                        <?php if($supplier['status_supplier'] == 'aktif'): ?>
                            <span class="badge px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>Aktif
                            </span>
                        <?php elseif($supplier['status_supplier'] == 'nonaktif'): ?>
                            <span class="badge px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-1"></i>Nonaktif
                            </span>
                        <?php else: ?>
                            <span class="badge px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                <i class="fas fa-pause-circle mr-1"></i>Ditangguhkan
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kiri -->
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm" style="color:var(--subtext)">Kode Supplier</label>
                            <div class="flex items-center mt-1">
                                <div class="p-2 rounded-lg mr-3" style="background:rgba(59, 130, 246, 0.1)">
                                    <i class="fas fa-hashtag" style="color:#3b82f6"></i>
                                </div>
                                <span class="font-medium" style="color:var(--text)">
                                    <?= $supplier['kode_supplier'] ?>
                                </span>
                            </div>
                        </div>
                        
                        <div>
                            <label class="text-sm" style="color:var(--subtext)">Nama Supplier</label>
                            <div class="flex items-center mt-1">
                                <i class="fas fa-user-circle mr-3" style="color:var(--accent)"></i>
                                <span class="font-medium" style="color:var(--text)"><?= $supplier['nama_supplier'] ?></span>
                            </div>
                        </div>
                        
                        <div>
                            <label class="text-sm" style="color:var(--subtext)">Perusahaan</label>
                            <div class="flex items-center mt-1">
                                <i class="fas fa-building mr-3" style="color:var(--accent)"></i>
                                <span style="color:var(--text)"><?= $supplier['nama_perusahaan'] ?? '-' ?></span>
                            </div>
                        </div>
                        
                        <div>
                            <label class="text-sm" style="color:var(--subtext)">Kategori</label>
                            <div class="flex items-center mt-1">
                                <i class="fas fa-tag mr-3" style="color:var(--accent)"></i>
                                <span style="color:var(--text)">
                                    <?= ucfirst(str_replace('_', ' ', $supplier['kategori_supplier'])) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Kanan -->
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm" style="color:var(--subtext)">Tanggal Bergabung</label>
                            <div class="flex items-center mt-1">
                                <i class="fas fa-calendar-alt mr-3" style="color:var(--accent)"></i>
                                <span style="color:var(--text)">
                                    <?= date('d M Y', strtotime($supplier['tanggal_bergabung'])) ?>
                                </span>
                            </div>
                        </div>
                        
                        <div>
                            <label class="text-sm" style="color:var(--subtext)">Syarat Pembayaran</label>
                            <div class="flex items-center mt-1">
                                <i class="fas fa-file-invoice mr-3" style="color:var(--accent)"></i>
                                <span style="color:var(--text)">
                                    <?= str_replace('_', ' ', ucfirst($supplier['terms_pembayaran'])) ?>
                                </span>
                            </div>
                        </div>
                        
                        <div>
                            <label class="text-sm" style="color:var(--subtext)">Limit Kredit</label>
                            <div class="flex items-center mt-1">
                                <i class="fas fa-credit-card mr-3" style="color:var(--accent)"></i>
                                <span class="font-medium text-green-500">
                                    Rp <?= number_format($supplier['limit_kredit'], 0, ',', '.') ?>
                                </span>
                            </div>
                        </div>
                        
                        <?php if($supplier['website']): ?>
                        <div>
                            <label class="text-sm" style="color:var(--subtext)">Website</label>
                            <div class="flex items-center mt-1">
                                <i class="fas fa-globe mr-3" style="color:var(--accent)"></i>
                                <a href="<?= $supplier['website'] ?>" target="_blank" 
                                   class="text-blue-500 hover:underline">
                                    <?= $supplier['website'] ?>
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Rating -->
                <div class="mt-6 pt-4 border-t" style="border-color:var(--border)">
                    <label class="text-sm" style="color:var(--subtext)">Rating Supplier</label>
                    <div class="flex items-center mt-2">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <?php if($i <= $supplier['rating_supplier']): ?>
                                <i class="fas fa-star text-yellow-500 text-xl mr-1"></i>
                            <?php else: ?>
                                <i class="far fa-star text-gray-300 text-xl mr-1"></i>
                            <?php endif; ?>
                        <?php endfor; ?>
                        <span class="ml-3 font-medium text-lg" style="color:var(--text)">
                            <?= number_format($supplier['rating_supplier'], 1) ?> / 5.0
                        </span>
                    </div>
                </div>
            </div>

            <!-- Kontak & Alamat (DITAMBAH BORDER) -->
            <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #10b981">
                <h4 class="text-lg font-semibold mb-6 flex items-center gap-2" style="color:var(--text)">
                    <i class="fas fa-address-card" style="color: #10b981"></i>
                    Kontak & Alamat
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kontak -->
                    <div class="space-y-4">
                        <h5 class="font-medium mb-3" style="color:var(--text)">Informasi Kontak</h5>
                        
                        <?php if($supplier['email']): ?>
                        <div>
                            <label class="text-sm" style="color:var(--subtext)">Email</label>
                            <div class="flex items-center mt-1">
                                <i class="fas fa-envelope mr-3" style="color:var(--accent)"></i>
                                <span style="color:var(--text)"><?= $supplier['email'] ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($supplier['telepon']): ?>
                        <div>
                            <label class="text-sm" style="color:var(--subtext)">Telepon</label>
                            <div class="flex items-center mt-1">
                                <i class="fas fa-phone mr-3" style="color:var(--accent)"></i>
                                <span style="color:var(--text)"><?= $supplier['telepon'] ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($supplier['nama_kontak']): ?>
                        <div>
                            <label class="text-sm" style="color:var(--subtext)">Kontak Person</label>
                            <div class="flex items-center mt-1">
                                <i class="fas fa-user-friends mr-3" style="color:var(--accent)"></i>
                                <span style="color:var(--text)"><?= $supplier['nama_kontak'] ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($supplier['telepon_kontak']): ?>
                        <div>
                            <label class="text-sm" style="color:var(--subtext)">Telp Kontak</label>
                            <div class="flex items-center mt-1">
                                <i class="fas fa-mobile-alt mr-3" style="color:var(--accent)"></i>
                                <span style="color:var(--text)"><?= $supplier['telepon_kontak'] ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Alamat -->
                    <div class="space-y-4">
                        <h5 class="font-medium mb-3" style="color:var(--text)">Alamat Lengkap</h5>
                        
                        <?php if($supplier['alamat']): ?>
                        <div>
                            <label class="text-sm" style="color:var(--subtext)">Alamat</label>
                            <div class="flex items-start mt-1">
                                <i class="fas fa-map-marker-alt mr-3 mt-1" style="color:var(--accent)"></i>
                                <span style="color:var(--text)"><?= $supplier['alamat'] ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($supplier['kota'] || $supplier['provinsi']): ?>
                        <div class="grid grid-cols-2 gap-4">
                            <?php if($supplier['kota']): ?>
                            <div>
                                <label class="text-sm" style="color:var(--subtext)">Kota</label>
                                <div class="flex items-center mt-1">
                                    <i class="fas fa-city mr-2" style="color:var(--accent)"></i>
                                    <span style="color:var(--text)"><?= $supplier['kota'] ?></span>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($supplier['provinsi']): ?>
                            <div>
                                <label class="text-sm" style="color:var(--subtext)">Provinsi</label>
                                <div class="flex items-center mt-1">
                                    <i class="fas fa-map mr-2" style="color:var(--accent)"></i>
                                    <span style="color:var(--text)"><?= $supplier['provinsi'] ?></span>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($supplier['kode_pos']): ?>
                        <div>
                            <label class="text-sm" style="color:var(--subtext)">Kode Pos</label>
                            <div class="flex items-center mt-1">
                                <i class="fas fa-mail-bulk mr-3" style="color:var(--accent)"></i>
                                <span style="color:var(--text)"><?= $supplier['kode_pos'] ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Catatan (jika ada) -->
            <?php if($supplier['catatan']): ?>
            <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #f59e0b">
                <h4 class="text-lg font-semibold mb-4 flex items-center gap-2" style="color:var(--text)">
                    <i class="fas fa-sticky-note" style="color: #f59e0b"></i>
                    Catatan
                </h4>
                <div class="p-4 rounded-lg" style="background:rgba(245, 158, 11, 0.05); border:1px solid rgba(245, 158, 11, 0.2)">
                    <p class="whitespace-pre-line" style="color:var(--text)"><?= nl2br($supplier['catatan']) ?></p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Kolom Kanan: Statistik & Aksi -->
        <div class="space-y-6">
            <!-- Statistik Ringkas (DITAMBAH BORDER) -->
            <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #8b5cf6">
                <h4 class="text-lg font-semibold mb-6 flex items-center gap-2" style="color:var(--text)">
                    <i class="fas fa-chart-bar" style="color: #8b5cf6"></i>
                    Statistik Supplier
                </h4>
                
                <div class="space-y-4">
                    <div class="p-4 rounded-lg" style="background:rgba(59, 130, 246, 0.05); border:1px solid rgba(59, 130, 246, 0.2)">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm" style="color:var(--subtext)">Total Transaksi</p>
                                <p class="text-2xl font-bold mt-1" style="color:var(--text)"><?= $totalTransaction ?></p>
                            </div>
                            <div class="p-3 rounded-full" style="background:rgba(59, 130, 246, 0.1)">
                                <i class="fas fa-receipt text-lg" style="color:#3b82f6"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Aksi Cepat -->
                <div class="mt-6 pt-4 border-t" style="border-color:var(--border)">
                    <h5 class="font-medium mb-3" style="color:var(--text)">Aksi Cepat</h5>
                    <div class="space-y-3">
                        <a href="<?= base_url('admin/supplier/pesanan-baru') ?>?supplier=<?= $supplier['id_supplier'] ?>"
                           class="flex items-center justify-between p-3 rounded-lg hover:bg-opacity-10 transition-colors"
                           style="background:rgba(59, 130, 246, 0.1); color:#3b82f6; border:1px solid rgba(59, 130, 246, 0.3)">
                            <div class="flex items-center">
                                <i class="fas fa-plus mr-3"></i>
                                <span>Buat Pesanan</span>
                            </div>
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Status Indikator (DITAMBAH BORDER) -->
            <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #f59e0b">
                <h4 class="text-lg font-semibold mb-4 flex items-center gap-2" style="color:var(--text)">
                    <i class="fas fa-info-circle" style="color: #f59e0b"></i>
                    Status Supplier
                </h4>
                
                <div class="text-center py-4">
                    <?php if($supplier['status_supplier'] == 'aktif'): ?>
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 mb-3">
                            <i class="fas fa-check-circle text-3xl text-green-600"></i>
                        </div>
                        <h4 class="text-green-600 font-semibold mb-2">Supplier Aktif</h4>
                        <p class="text-sm" style="color:var(--subtext)">Supplier dapat melakukan transaksi</p>
                    <?php elseif($supplier['status_supplier'] == 'nonaktif'): ?>
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 mb-3">
                            <i class="fas fa-times-circle text-3xl text-red-600"></i>
                        </div>
                        <h4 class="text-red-600 font-semibold mb-2">Supplier Nonaktif</h4>
                        <p class="text-sm" style="color:var(--subtext)">Supplier tidak dapat melakukan transaksi</p>
                    <?php else: ?>
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-yellow-100 mb-3">
                            <i class="fas fa-pause-circle text-3xl text-yellow-600"></i>
                        </div>
                        <h4 class="text-yellow-600 font-semibold mb-2">Ditangguhkan</h4>
                        <p class="text-sm" style="color:var(--subtext)">Transaksi ditangguhkan sementara</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>


</div>

<script>
// Animate cards on load
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.glass-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('animate-fadeIn');
    });
});
</script>
<?= $this->endSection() ?>