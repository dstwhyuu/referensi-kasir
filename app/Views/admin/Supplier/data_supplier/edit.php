<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header (TIDAK DITAMBAH BORDER) -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold" style="color:var(--text)">Edit Supplier</h1>
            <p class="text-sm mt-1" style="color:var(--subtext)">
                <i class="fas fa-edit mr-2"></i>Update informasi supplier <?= $supplier['nama_supplier'] ?>
            </p>
        </div>
        <a href="<?= base_url('admin/supplier') ?>" 
           class="px-4 py-2 rounded-lg text-sm"
           style="border:1px solid var(--border); color:var(--text)">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <!-- Form Card (DITAMBAH BORDER) -->
    <div class="glass-card rounded-xl p-6 border-l-4" style="border-color: #3b82f6">
        <div class="flex justify-between items-center mb-6">
            <h4 class="text-lg font-semibold flex items-center gap-2" style="color:var(--text)">
                <i class="fas fa-user-edit" style="color: #3b82f6"></i>
                Form Edit Supplier
            </h4>
            <span class="badge px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                <i class="fas fa-hashtag mr-1"></i><?= $supplier['kode_supplier'] ?>
            </span>
        </div>

        <form action="<?= base_url('admin/supplier/update/'.$supplier['id_supplier']) ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Kolom Kiri: Informasi Dasar -->
                <div class="space-y-4">
                    <h5 class="font-medium text-sm mb-4 flex items-center gap-2" style="color:var(--text)">
                        <i class="fas fa-id-card" style="color:var(--accent)"></i>
                        Informasi Dasar
                    </h5>
                    
                    <!-- Kode Supplier (Readonly) -->
                    <div>
                        <label for="kode_supplier" class="block text-sm mb-2" style="color:var(--text)">
                            Kode Supplier
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-hashtag" style="color:var(--subtext)"></i>
                            </div>
                            <input type="text" id="kode_supplier" 
                                   class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                   value="<?= $supplier['kode_supplier'] ?>" readonly>
                        </div>
                    </div>

                    <!-- Nama Supplier -->
                    <div>
                        <label for="nama_supplier" class="block text-sm mb-2" style="color:var(--text)">
                            <span class="text-red-500">*</span> Nama Supplier
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user" style="color:var(--subtext)"></i>
                            </div>
                            <input type="text" id="nama_supplier" name="nama_supplier"
                                   class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500 <?= isset($errors['nama_supplier']) ? 'border-red-500' : '' ?>"
                                   style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                   value="<?= old('nama_supplier', $supplier['nama_supplier']) ?>" 
                                   required>
                        </div>
                        <?php if(isset($errors['nama_supplier'])): ?>
                            <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i><?= $errors['nama_supplier'] ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Nama Perusahaan -->
                    <div>
                        <label for="nama_perusahaan" class="block text-sm mb-2" style="color:var(--text)">
                            Nama Perusahaan
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-building" style="color:var(--subtext)"></i>
                            </div>
                            <input type="text" id="nama_perusahaan" name="nama_perusahaan"
                                   class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                   value="<?= old('nama_perusahaan', $supplier['nama_perusahaan']) ?>">
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm mb-2" style="color:var(--text)">
                            Email
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope" style="color:var(--subtext)"></i>
                            </div>
                            <input type="email" id="email" name="email"
                                   class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500 <?= isset($errors['email']) ? 'border-red-500' : '' ?>"
                                   style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                   value="<?= old('email', $supplier['email']) ?>">
                        </div>
                        <?php if(isset($errors['email'])): ?>
                            <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i><?= $errors['email'] ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Telepon -->
                    <div>
                        <label for="telepon" class="block text-sm mb-2" style="color:var(--text)">
                            <span class="text-red-500">*</span> Telepon
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-phone" style="color:var(--subtext)"></i>
                            </div>
                            <input type="text" id="telepon" name="telepon"
                                   class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500 <?= isset($errors['telepon']) ? 'border-red-500' : '' ?>"
                                   style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                   value="<?= old('telepon', $supplier['telepon']) ?>" 
                                   required>
                        </div>
                        <?php if(isset($errors['telepon'])): ?>
                            <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i><?= $errors['telepon'] ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Website -->
                    <div>
                        <label for="website" class="block text-sm mb-2" style="color:var(--text)">
                            Website
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-globe" style="color:var(--subtext)"></i>
                            </div>
                            <input type="text" id="website" name="website"
                                   class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                   value="<?= old('website', $supplier['website']) ?>">
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Kategori & Status -->
                <div class="space-y-4">
                    <h5 class="font-medium text-sm mb-4 flex items-center gap-2" style="color:var(--text)">
                        <i class="fas fa-cog" style="color:var(--accent)"></i>
                        Pengaturan & Status
                    </h5>
                    
                    <!-- Kategori & Status -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Kategori Supplier -->
                        <div>
                            <label for="kategori_supplier" class="block text-sm mb-2" style="color:var(--text)">
                                Kategori Supplier
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-tag" style="color:var(--subtext)"></i>
                                </div>
                                <select id="kategori_supplier" name="kategori_supplier"
                                        class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none"
                                        style="background:var(--input-bg); border-color:var(--border); color:var(--text)">
                                    <option value="produk" <?= old('kategori_supplier', $supplier['kategori_supplier']) == 'produk' ? 'selected' : '' ?>>Produk</option>
                                    <option value="bahan_baku" <?= old('kategori_supplier', $supplier['kategori_supplier']) == 'bahan_baku' ? 'selected' : '' ?>>Bahan Baku</option>
                                    <option value="peralatan" <?= old('kategori_supplier', $supplier['kategori_supplier']) == 'peralatan' ? 'selected' : '' ?>>Peralatan</option>
                                    <option value="jasa" <?= old('kategori_supplier', $supplier['kategori_supplier']) == 'jasa' ? 'selected' : '' ?>>Jasa</option>
                                    <option value="lainnya" <?= old('kategori_supplier', $supplier['kategori_supplier']) == 'lainnya' ? 'selected' : '' ?>>Lainnya</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down" style="color:var(--subtext)"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Status Supplier -->
                        <div>
                            <label for="status_supplier" class="block text-sm mb-2" style="color:var(--text)">
                                Status Supplier
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-power-off" style="color:var(--subtext)"></i>
                                </div>
                                <select id="status_supplier" name="status_supplier"
                                        class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none"
                                        style="background:var(--input-bg); border-color:var(--border); color:var(--text)">
                                    <option value="aktif" <?= old('status_supplier', $supplier['status_supplier']) == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="nonaktif" <?= old('status_supplier', $supplier['status_supplier']) == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                    <option value="ditangguhkan" <?= old('status_supplier', $supplier['status_supplier']) == 'ditangguhkan' ? 'selected' : '' ?>>Ditangguhkan</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down" style="color:var(--subtext)"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Syarat Pembayaran -->
                    <div>
                        <label for="terms_pembayaran" class="block text-sm mb-2" style="color:var(--text)">
                            Syarat Pembayaran
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-file-invoice" style="color:var(--subtext)"></i>
                            </div>
                            <select id="terms_pembayaran" name="terms_pembayaran"
                                    class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none"
                                    style="background:var(--input-bg); border-color:var(--border); color:var(--text)">
                                <option value="cash" <?= old('terms_pembayaran', $supplier['terms_pembayaran']) == 'cash' ? 'selected' : '' ?>>Cash</option>
                                <option value="7_hari" <?= old('terms_pembayaran', $supplier['terms_pembayaran']) == '7_hari' ? 'selected' : '' ?>>7 Hari</option>
                                <option value="14_hari" <?= old('terms_pembayaran', $supplier['terms_pembayaran']) == '14_hari' ? 'selected' : '' ?>>14 Hari</option>
                                <option value="30_hari" <?= old('terms_pembayaran', $supplier['terms_pembayaran']) == '30_hari' ? 'selected' : '' ?>>30 Hari</option>
                                <option value="60_hari" <?= old('terms_pembayaran', $supplier['terms_pembayaran']) == '60_hari' ? 'selected' : '' ?>>60 Hari</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down" style="color:var(--subtext)"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Limit Kredit & Rating -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Limit Kredit -->
                        <div>
                            <label for="limit_kredit" class="block text-sm mb-2" style="color:var(--text)">
                                Limit Kredit
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-credit-card" style="color:var(--subtext)"></i>
                                </div>
                                <input type="number" id="limit_kredit" name="limit_kredit"
                                       class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                       value="<?= old('limit_kredit', $supplier['limit_kredit']) ?>" 
                                       min="0" step="1000">
                            </div>
                        </div>

                        <!-- Rating Supplier -->
                        <div>
                            <label for="rating_supplier" class="block text-sm mb-2" style="color:var(--text)">
                                Rating Supplier
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-star" style="color:var(--subtext)"></i>
                                </div>
                                <select id="rating_supplier" name="rating_supplier"
                                        class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none"
                                        style="background:var(--input-bg); border-color:var(--border); color:var(--text)">
                                    <option value="5" <?= old('rating_supplier', $supplier['rating_supplier']) == '5' ? 'selected' : '' ?>>
                                        5 ★★★★★
                                    </option>
                                    <option value="4" <?= old('rating_supplier', $supplier['rating_supplier']) == '4' ? 'selected' : '' ?>>
                                        4 ★★★★☆
                                    </option>
                                    <option value="3" <?= old('rating_supplier', $supplier['rating_supplier']) == '3' ? 'selected' : '' ?>>
                                        3 ★★★☆☆
                                    </option>
                                    <option value="2" <?= old('rating_supplier', $supplier['rating_supplier']) == '2' ? 'selected' : '' ?>>
                                        2 ★★☆☆☆
                                    </option>
                                    <option value="1" <?= old('rating_supplier', $supplier['rating_supplier']) == '1' ? 'selected' : '' ?>>
                                        1 ★☆☆☆☆
                                    </option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down" style="color:var(--subtext)"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tanggal Bergabung -->
                    <div>
                        <label for="tanggal_bergabung" class="block text-sm mb-2" style="color:var(--text)">
                            Tanggal Bergabung
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar-alt" style="color:var(--subtext)"></i>
                            </div>
                            <input type="date" id="tanggal_bergabung" name="tanggal_bergabung"
                                   class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                   value="<?= old('tanggal_bergabung', $supplier['tanggal_bergabung']) ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Kontak -->
            <div class="mt-6 pt-4 border-t" style="border-color:var(--border)">
                <h5 class="font-medium text-sm mb-4 flex items-center gap-2" style="color:var(--text)">
                    <i class="fas fa-address-book" style="color:var(--accent)"></i>
                    Kontak Person
                </h5>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Nama Kontak -->
                    <div>
                        <label for="nama_kontak" class="block text-sm mb-2" style="color:var(--text)">
                            Nama Kontak Person
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user-friends" style="color:var(--subtext)"></i>
                            </div>
                            <input type="text" id="nama_kontak" name="nama_kontak"
                                   class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                   value="<?= old('nama_kontak', $supplier['nama_kontak']) ?>">
                        </div>
                    </div>

                    <!-- Telepon Kontak -->
                    <div>
                        <label for="telepon_kontak" class="block text-sm mb-2" style="color:var(--text)">
                            Telepon Kontak
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-mobile-alt" style="color:var(--subtext)"></i>
                            </div>
                            <input type="text" id="telepon_kontak" name="telepon_kontak"
                                   class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                   value="<?= old('telepon_kontak', $supplier['telepon_kontak']) ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alamat -->
            <div class="mt-6 pt-4 border-t" style="border-color:var(--border)">
                <h5 class="font-medium text-sm mb-4 flex items-center gap-2" style="color:var(--text)">
                    <i class="fas fa-map-marker-alt" style="color:var(--accent)"></i>
                    Alamat Lengkap
                </h5>
                <div class="space-y-4">
                    <!-- Alamat -->
                    <div>
                        <label for="alamat" class="block text-sm mb-2" style="color:var(--text)">
                            <span class="text-red-500">*</span> Alamat
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 pt-3 pointer-events-none">
                                <i class="fas fa-map-pin" style="color:var(--subtext)"></i>
                            </div>
                            <textarea id="alamat" name="alamat" rows="3"
                                      class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500 <?= isset($errors['alamat']) ? 'border-red-500' : '' ?>"
                                      style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                      required><?= old('alamat', $supplier['alamat']) ?></textarea>
                        </div>
                        <?php if(isset($errors['alamat'])): ?>
                            <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i><?= $errors['alamat'] ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Kota, Provinsi, Kode Pos -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <!-- Kota -->
                        <div>
                            <label for="kota" class="block text-sm mb-2" style="color:var(--text)">
                                Kota
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-city" style="color:var(--subtext)"></i>
                                </div>
                                <input type="text" id="kota" name="kota"
                                       class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                       value="<?= old('kota', $supplier['kota']) ?>">
                            </div>
                        </div>

                        <!-- Provinsi -->
                        <div>
                            <label for="provinsi" class="block text-sm mb-2" style="color:var(--text)">
                                Provinsi
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-map" style="color:var(--subtext)"></i>
                                </div>
                                <input type="text" id="provinsi" name="provinsi"
                                       class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                       value="<?= old('provinsi', $supplier['provinsi']) ?>">
                            </div>
                        </div>

                        <!-- Kode Pos -->
                        <div>
                            <label for="kode_pos" class="block text-sm mb-2" style="color:var(--text)">
                                Kode Pos
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-mail-bulk" style="color:var(--subtext)"></i>
                                </div>
                                <input type="text" id="kode_pos" name="kode_pos"
                                       class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       style="background:var(--input-bg); border-color:var(--border); color:var(--text)"
                                       value="<?= old('kode_pos', $supplier['kode_pos']) ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Catatan -->
            <div class="mt-6 pt-4 border-t" style="border-color:var(--border)">
                <h5 class="font-medium text-sm mb-4 flex items-center gap-2" style="color:var(--text)">
                    <i class="fas fa-sticky-note" style="color:var(--accent)"></i>
                    Catatan Tambahan
                </h5>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 pt-3 pointer-events-none">
                        <i class="fas fa-comment" style="color:var(--subtext)"></i>
                    </div>
                    <textarea id="catatan" name="catatan" rows="3"
                              class="pl-10 pr-4 py-2.5 w-full rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-500"
                              style="background:var(--input-bg); border-color:var(--border); color:var(--text)"><?= old('catatan', $supplier['catatan']) ?></textarea>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="mt-8 pt-4 border-t flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4" style="border-color:var(--border)">
                <div>
                    <p class="text-xs flex items-center gap-1" style="color:var(--subtext)">
                        <i class="fas fa-info-circle"></i>
                        <span class="text-red-500">*</span> Wajib diisi
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="<?= base_url('admin/supplier') ?>" 
                       class="px-4 py-2.5 rounded-lg text-sm"
                       style="border:1px solid var(--border); color:var(--text)">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                    <button type="submit" 
                            class="btn-primary px-4 py-2.5 rounded-lg text-sm">
                        <i class="fas fa-save mr-2"></i>Update Supplier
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

// Auto-format phone number for telepon_kontak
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

// Flash message for validation errors
<?php if(isset($errors) && !empty($errors)): ?>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'error',
        title: 'Validasi Error',
        html: `Terdapat <strong>${Object.keys(<?= json_encode($errors) ?>).length}</strong> kesalahan dalam pengisian form. Silakan periksa kembali.`,
        timer: 4000,
        showConfirmButton: true,
        background: 'var(--card-bg)',
        color: 'var(--text)',
        iconColor: '#ef4444'
    });
});
<?php endif; ?>

// Animate form card on load
document.addEventListener('DOMContentLoaded', function() {
    const formCard = document.querySelector('.glass-card');
    if (formCard) {
        formCard.classList.add('animate-fadeIn');
    }
    
    // Focus on first input field
    const firstInput = document.querySelector('input:not([readonly]), textarea, select');
    if (firstInput) {
        firstInput.focus();
    }
});
</script>
<?= $this->endSection() ?>