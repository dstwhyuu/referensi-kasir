<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto">
    <div class="glass-card p-6 rounded-2xl border-l-4 animate-fadeIn" style="border-color: #f59e0b">
        <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fas fa-user-edit" style="color: #f59e0b"></i>
            <span style="color: var(--text)">Edit Data Kasir</span>
        </h4>
        <div class="space-y-3" style="color: var(--text)">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-3 rounded-xl bg-yellow-500/10">
                    <i class="fas fa-user-edit text-yellow-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm mt-1" style="color:var(--subtext)">Update informasi kasir</p>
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

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert-error p-4 rounded-lg mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-3 text-red-500"></i>
                        <?= session()->getFlashdata('error') ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert-success p-4 rounded-lg mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3 text-green-500"></i>
                        <?= session()->getFlashdata('success') ?>
                    </div>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/kasir/update/' . $kasir['kode_login']) ?>" method="post" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                        <i class="fas fa-user mr-2"></i>Username
                    </label>
                    <input type="text" name="username" value="<?= old('username', $kasir['username']) ?>" 
                           class="input-field w-full p-3 rounded-lg focus:outline-none"
                           placeholder="Masukkan username" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                        <i class="fas fa-lock mr-2"></i>Password
                    </label>
                    <input type="password" name="password" 
                           class="input-field w-full p-3 rounded-lg focus:outline-none"
                           placeholder="Masukkan password baru">
                    <p class="text-xs mt-2" style="color:var(--subtext)">
                        <i class="fas fa-info-circle mr-1"></i>Biarkan kosong jika tidak ingin mengubah password. Minimal 6 karakter jika diisi.
                    </p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                        <i class="fas fa-id-card mr-2"></i>Nama Lengkap
                    </label>
                    <input type="text" name="nama_lengkap" value="<?= old('nama_lengkap', $kasir['nama_lengkap']) ?>" 
                           class="input-field w-full p-3 rounded-lg focus:outline-none"
                           placeholder="Masukkan nama lengkap" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2" style="color:var(--text)">
                        <i class="fas fa-clock mr-2"></i>Shift
                    </label>
                    <select name="shift"
                            class="input-field w-full p-3 rounded-lg focus:outline-none"
                            style="color: black"
                            required>
                        <option value="1" <?= old('shift', $kasir['shift']) == '1' ? 'selected' : '' ?>>Shift 1 (07.00 - 15.00)</option>
                        <option value="2" <?= old('shift', $kasir['shift']) == '2' ? 'selected' : '' ?>>Shift 2 (15.00 - 23.00)</option>
                    </select>
                </div>
                
                <div class="flex gap-3 pt-4">
                    <button type="submit" class="btn-primary flex-1 p-3 rounded-lg font-medium">
                        <i class="fas fa-sync-alt mr-2"></i>Update
                    </button>
                    <a href="<?= base_url('admin/kasir') ?>" 
                       class="btn-ghost flex-1 p-3 rounded-lg font-medium text-center">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>