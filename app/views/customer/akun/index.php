<?php require VIEW_PATH . '/customer/partials/header.php'; ?>
<?php $activeTab = $_GET['tab'] ?? 'profil'; ?>

<main class="min-h-screen bg-surface-container-lowest pb-24 pt-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex text-label-md text-on-surface-variant mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2">
                <li><a href="<?= APP_URL ?>/" class="hover:text-primary transition-colors">Beranda</a></li>
                <li><span class="mx-2">-</span></li>
                <li><span class="text-on-surface">Pengaturan Akun</span></li>
            </ol>
        </nav>

        <!-- Page Header -->
        <div class="mb-10">
            <h1 class="font-display-lg text-display-lg text-on-surface font-serif mb-2">Pengaturan Akun</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant">Kelola profil, keamanan, dan preferensi akun Anda.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8" x-data="{ activeTab: '<?= htmlspecialchars($activeTab) ?>' }">
            <!-- Sidebar -->
            <div class="lg:col-span-3">
                <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant p-6 mb-6">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="w-16 h-16 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-display-sm text-display-sm uppercase overflow-hidden border border-outline-variant/50 shadow-sm shrink-0">
                            <?php if (!empty($pelanggan->foto)): ?>
                                <img src="<?= htmlspecialchars(str_starts_with($pelanggan->foto, 'http') ? $pelanggan->foto : APP_URL . '/' . $pelanggan->foto) ?>" alt="<?= htmlspecialchars($pelanggan->nama) ?>" referrerpolicy="no-referrer" class="w-full h-full object-cover">
                            <?php else: ?>
                                <?= htmlspecialchars(substr($pelanggan->nama, 0, 2)) ?>
                            <?php endif; ?>
                        </div>
                        <div class="min-w-0">
                            <h2 class="font-title-md text-title-md text-on-surface truncate"><?= htmlspecialchars($pelanggan->nama) ?></h2>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Anggota</p>
                        </div>
                    </div>
                    
                    <nav class="space-y-2 font-label-lg text-label-lg">
                        <button @click="activeTab = 'profil'"
                                :class="{'bg-primary-container text-on-primary-container': activeTab === 'profil', 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface': activeTab !== 'profil'}"
                                class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors text-left cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>Profil & Informasi</span>
                        </button>
                        
                        <button @click="activeTab = 'keamanan'"
                                :class="{'bg-primary-container text-on-primary-container': activeTab === 'keamanan', 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface': activeTab !== 'keamanan'}"
                                class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors text-left cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <span>Keamanan & Sandi</span>
                        </button>
                        
                        <button @click="activeTab = 'alamat'"
                                :class="{'bg-primary-container text-on-primary-container': activeTab === 'alamat', 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface': activeTab !== 'alamat'}"
                                class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors text-left cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>Alamat Pengiriman</span>
                        </button>

                        <div class="pt-3 border-t border-outline-variant/40 space-y-1">
                            <a href="<?= APP_URL ?>/pesanan" class="w-full flex items-center space-x-3 px-4 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors text-sm font-medium">
                                <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                                <span>Pesanan Saya</span>
                            </a>
                            <a href="<?= APP_URL ?>/pengembalian" class="w-full flex items-center space-x-3 px-4 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors text-sm font-medium">
                                <span class="material-symbols-outlined text-[18px]">assignment_return</span>
                                <span>Pengembalian Barang</span>
                            </a>
                        </div>
                    </nav>

                    <div class="mt-6 pt-6 border-t border-outline-variant">
                        <a href="<?= APP_URL ?>/logout" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-error hover:bg-error-container transition-colors font-label-lg text-label-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="lg:col-span-9">
                <!-- Flash Messages -->
                <?php if (\App\Core\Session::hasFlash('success')): ?>
                    <div class="mb-6 p-4 rounded-lg bg-[#4f1122] bg-opacity-10 text-[#4f1122] font-body-md text-body-md flex items-center space-x-3 border border-[#4f1122] border-opacity-20">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span><?= htmlspecialchars(\App\Core\Session::getFlash('success')) ?></span>
                    </div>
                <?php endif; ?>

                <?php if (\App\Core\Session::hasFlash('error')): ?>
                    <div class="mb-6 p-4 rounded-lg bg-error-container text-on-error-container font-body-md text-body-md flex items-center space-x-3">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span><?= htmlspecialchars(\App\Core\Session::getFlash('error')) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Tab: Profil -->
                <div x-show="activeTab === 'profil'" class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant p-8" <?= $activeTab !== 'profil' ? 'style="display: none;"' : '' ?> x-data="profilePhotoUploader('<?= !empty($pelanggan->foto) ? (str_starts_with($pelanggan->foto, 'http') ? $pelanggan->foto : APP_URL . '/' . $pelanggan->foto) : '' ?>')">
                    <h2 class="font-title-lg text-title-lg text-on-surface mb-6 pb-4 border-b border-outline-variant">Profil & Informasi</h2>
                    
                    <form action="<?= APP_URL ?>/akun/update" method="POST" enctype="multipart/form-data" class="space-y-6">
                        <!-- Foto Profil Upload Widget -->
                        <div class="p-5 bg-surface-container-low rounded-xl border border-outline-variant/60 flex flex-col sm:flex-row items-center sm:items-start gap-5">
                            <!-- Avatar Preview -->
                            <div class="relative group shrink-0">
                                <div class="w-24 h-24 rounded-full overflow-hidden border-2 border-primary-container/40 bg-surface-container flex items-center justify-center shadow-inner">
                                    <template x-if="photoPreview">
                                        <img :src="photoPreview" alt="Preview Foto Profil" referrerpolicy="no-referrer" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!photoPreview">
                                        <div class="w-full h-full bg-primary-container text-on-primary-container flex items-center justify-center font-display-md text-display-md uppercase">
                                            <?= htmlspecialchars(substr($pelanggan->nama, 0, 2)) ?>
                                        </div>
                                    </template>
                                </div>
                                <button type="button" @click="$refs.fileInput.click()" class="absolute inset-0 bg-black/45 text-white rounded-full flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                    <span class="material-symbols-outlined text-[24px]">photo_camera</span>
                                    <span class="text-[10px] font-medium mt-0.5">Ubah</span>
                                </button>
                            </div>

                            <!-- Upload Controls & Info -->
                            <div class="flex-1 text-center sm:text-left space-y-2">
                                <div>
                                    <h3 class="font-title-md text-title-md text-on-surface font-serif">Foto Profil</h3>
                                    <p class="text-body-sm text-on-surface-variant mt-0.5">
                                        Pilih foto personal atau avatar akun Anda. Format didukung: JPG, PNG, WEBP (Maks. 2MB).
                                    </p>
                                </div>

                                <input 
                                    type="file" 
                                    name="foto" 
                                    x-ref="fileInput" 
                                    @change="handleFileChange($event)" 
                                    accept="image/png, image/jpeg, image/webp" 
                                    class="hidden"
                                >
                                <input type="hidden" name="hapus_foto" :value="deletePhoto ? '1' : '0'">

                                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 pt-1">
                                    <button 
                                        type="button" 
                                        @click="$refs.fileInput.click()" 
                                        class="px-4 py-2 bg-surface-container-highest hover:bg-surface-variant text-on-surface border border-outline-variant/80 rounded-full font-label-md text-label-md flex items-center gap-1.5 transition-colors cursor-pointer shadow-xs"
                                    >
                                        <span class="material-symbols-outlined text-[18px]">upload</span>
                                        <span>Pilih Foto Baru</span>
                                    </button>

                                    <template x-if="photoPreview">
                                        <button 
                                            type="button" 
                                            @click="removePhoto()" 
                                            class="px-4 py-2 bg-error-container/40 hover:bg-error-container text-error border border-error/30 rounded-full font-label-md text-label-md flex items-center gap-1.5 transition-colors cursor-pointer"
                                        >
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                            <span>Hapus Foto</span>
                                        </button>
                                    </template>
                                </div>
                                <template x-if="fileName">
                                    <p class="text-[11px] text-secondary font-medium" x-text="'File terpilih: ' + fileName"></p>
                                </template>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="nama" class="block font-label-md text-label-md text-on-surface mb-1.5">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($pelanggan->nama) ?>" required
                                    class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                            </div>
                            
                            <div>
                                <label for="email" class="block font-label-md text-label-md text-on-surface mb-1.5">Email</label>
                                <input type="email" id="email" name="email" value="<?= htmlspecialchars($pelanggan->email) ?>" required
                                    class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                            </div>
                            
                            <div class="md:col-span-2">
                                <label for="no_telepon" class="block font-label-md text-label-md text-on-surface mb-1.5">No. Telepon</label>
                                <input type="tel" id="no_telepon" name="no_telepon" value="<?= htmlspecialchars($pelanggan->no_telepon ?? '') ?>"
                                    class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                            </div>
                        </div>
                        
                        <div class="pt-4 flex justify-end">
                            <button type="submit" class="px-6 py-3 bg-primary-container hover:bg-primary text-on-primary-container hover:text-on-primary rounded-full font-label-lg text-label-lg transition-colors shadow-sm cursor-pointer">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Tab: Keamanan -->
                <?php $hasPassword = !empty($pelanggan->password); ?>
                <div x-show="activeTab === 'keamanan'" class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant p-8" <?= $activeTab !== 'keamanan' ? 'style="display: none;"' : '' ?>>
                    <h2 class="font-title-lg text-title-lg text-on-surface mb-6 pb-4 border-b border-outline-variant">
                        <?= $hasPassword ? 'Keamanan & Sandi' : 'Buat Kata Sandi Akun' ?>
                    </h2>

                    <?php if (!$hasPassword): ?>
                        <div class="mb-6 p-4 rounded-xl bg-secondary/10 border border-secondary/20 flex items-start gap-3">
                            <span class="material-symbols-outlined text-secondary text-[22px] mt-0.5">lock_reset</span>
                            <div>
                                <h4 class="font-title-sm text-title-sm text-on-surface font-semibold">Akun Belum Memiliki Kata Sandi</h4>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5 leading-relaxed">
                                    Akun Anda terhubung dengan Google dan saat ini belum memiliki kata sandi. Anda dapat membuat kata sandi baru di bawah ini agar bisa login menggunakan email dan password secara mandiri.
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <form action="<?= APP_URL ?>/akun/password" method="POST" class="space-y-6 max-w-xl">
                        <?php if ($hasPassword): ?>
                            <div>
                                <label for="current_password" class="block font-label-md text-label-md text-on-surface mb-1.5">Password Saat Ini</label>
                                <input type="password" id="current_password" name="current_password" required
                                    class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                            </div>
                        <?php endif; ?>
                        
                        <div>
                            <label for="new_password" class="block font-label-md text-label-md text-on-surface mb-1.5">
                                <?= $hasPassword ? 'Password Baru' : 'Kata Sandi Baru' ?>
                            </label>
                            <input type="password" id="new_password" name="new_password" required minlength="6"
                                class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                placeholder="Minimal 6 karakter">
                        </div>
                        
                        <div>
                            <label for="confirm_password" class="block font-label-md text-label-md text-on-surface mb-1.5">
                                <?= $hasPassword ? 'Konfirmasi Password Baru' : 'Konfirmasi Kata Sandi Baru' ?>
                            </label>
                            <input type="password" id="confirm_password" name="confirm_password" required minlength="6"
                                class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                placeholder="Ulangi kata sandi baru">
                        </div>
                        
                        <div class="pt-4 flex justify-end">
                            <button type="submit" class="px-6 py-3 bg-primary-container hover:bg-primary text-on-primary-container hover:text-on-primary rounded-full font-label-lg text-label-lg transition-colors shadow-sm cursor-pointer">
                                <?= $hasPassword ? 'Perbarui Password' : 'Buat Kata Sandi' ?>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Tab: Alamat -->
                <div x-show="activeTab === 'alamat'" class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant p-8" <?= $activeTab !== 'alamat' ? 'style="display: none;"' : '' ?>>
                    <h2 class="font-title-lg text-title-lg text-on-surface mb-6 pb-4 border-b border-outline-variant">Alamat Pengiriman</h2>
                    
                    <form action="<?= APP_URL ?>/akun/update" method="POST" class="space-y-6">
                        <input type="hidden" name="tab" value="alamat">
                        <!-- Hidden fields to preserve other data -->
                        <input type="hidden" name="nama" value="<?= htmlspecialchars($pelanggan->nama) ?>">
                        <input type="hidden" name="email" value="<?= htmlspecialchars($pelanggan->email) ?>">
                        
                        <div>
                            <label for="alamat_telepon" class="block font-label-md text-label-md text-on-surface mb-1.5">No. Telepon / WhatsApp</label>
                            <input type="tel" id="alamat_telepon" name="no_telepon" value="<?= htmlspecialchars($pelanggan->no_telepon ?? '') ?>"
                                class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" placeholder="08xxxxxxxxxx">
                        </div>

                        <div>
                            <label for="alamat" class="block font-label-md text-label-md text-on-surface mb-1.5">Alamat Lengkap (Jalan, No. Rumah, RT/RW)</label>
                            <textarea id="alamat" name="alamat" rows="3"
                                class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" placeholder="Jl. Mawar No. 123, RT 01 / RW 02"><?= htmlspecialchars($pelanggan->alamat ?? '') ?></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="kota" class="block font-label-md text-label-md text-on-surface mb-1.5">Kota / Kabupaten</label>
                                <input type="text" id="kota" name="kota" value="<?= htmlspecialchars($pelanggan->kota ?? '') ?>"
                                    class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" placeholder="Contoh: Jakarta Timur">
                            </div>

                            <div>
                                <label for="kode_pos" class="block font-label-md text-label-md text-on-surface mb-1.5">Kode Pos</label>
                                <input type="text" id="kode_pos" name="kode_pos" value="<?= htmlspecialchars($pelanggan->kode_pos ?? '') ?>"
                                    class="w-full px-4 py-3 bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors" placeholder="Contoh: 13930">
                            </div>
                        </div>

                        <!-- Preserved Biteship Area info if available -->
                        <input type="hidden" name="biteship_area_id" value="<?= htmlspecialchars($pelanggan->biteship_area_id ?? '') ?>">
                        <input type="hidden" name="biteship_area_name" value="<?= htmlspecialchars($pelanggan->biteship_area_name ?? '') ?>">
                        <?php if (!empty($pelanggan->biteship_area_name)): ?>
                            <div class="p-3.5 bg-surface-container-low rounded-xl border border-outline-variant/60 text-body-sm text-on-surface-variant flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-[20px] text-primary">pin_drop</span>
                                <div>
                                    <span class="font-medium text-on-surface">Wilayah Terpilih Biteship:</span>
                                    <span class="font-semibold text-primary"><?= htmlspecialchars($pelanggan->biteship_area_name) ?></span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <p class="text-body-sm text-on-surface-variant">Alamat ini akan otomatis tersimpan dan terisi setiap kali Anda melakukan checkout pesanan baru.</p>
                        
                        <div class="pt-4 flex justify-end">
                            <button type="submit" class="px-6 py-3 bg-primary-container hover:bg-primary text-on-primary-container hover:text-on-primary rounded-full font-label-lg text-label-lg transition-colors shadow-sm cursor-pointer">
                                Simpan Alamat
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</main>

<script>
    function profilePhotoUploader(initialPhoto = '') {
        return {
            photoPreview: initialPhoto,
            fileName: '',
            deletePhoto: false,
            handleFileChange(event) {
                const file = event.target.files[0];
                if (!file) return;

                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file maksimal 2MB.');
                    event.target.value = '';
                    return;
                }

                this.fileName = file.name;
                this.deletePhoto = false;

                const reader = new FileReader();
                reader.onload = (e) => {
                    this.photoPreview = e.target.result;
                };
                reader.readAsDataURL(file);
            },
            removePhoto() {
                this.photoPreview = '';
                this.fileName = '';
                this.deletePhoto = true;
                if (this.$refs.fileInput) {
                    this.$refs.fileInput.value = '';
                }
            }
        };
    }
</script>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
