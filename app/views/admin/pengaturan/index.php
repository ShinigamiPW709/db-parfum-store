<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div class="max-w-5xl mx-auto pb-12">
    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-serif font-bold text-slate-800">Pengaturan Toko & Website</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola identitas brand, logo, favicon, dan informasi kontak resmi toko.</p>
    </div>

    <?php if (\App\Core\Session::hasFlash('success')): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg mb-6 flex items-center gap-2 text-sm shadow-xs">
            <span class="material-symbols-outlined text-[20px] text-emerald-600">check_circle</span>
            <span><?= \App\Core\Session::getFlash('success') ?></span>
        </div>
    <?php endif; ?>

    <?php if (\App\Core\Session::hasFlash('error')): ?>
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6 flex items-center gap-2 text-sm shadow-xs">
            <span class="material-symbols-outlined text-[20px] text-red-600">error</span>
            <span><?= \App\Core\Session::getFlash('error') ?></span>
        </div>
    <?php endif; ?>

    <form action="<?= APP_URL ?>/admin/pengaturan/simpan" method="POST" enctype="multipart/form-data" class="space-y-8">
        
        <!-- SECTION 1: IDENTITAS & BRANDING -->
        <div class="bg-white rounded-xl shadow-xs border border-slate-200/80 p-6 md:p-8" 
             x-data="{
                logoPreview: '<?= !empty($settings['logo_url']) ? htmlspecialchars(\App\Core\Setting::url('logo_url')) : '' ?>',
                faviconPreview: '<?= !empty($settings['favicon_url']) ? htmlspecialchars(\App\Core\Setting::url('favicon_url')) : '' ?>',
                deleteLogo: false,
                deleteFavicon: false,
                showManualUrl: false,
                handleLogoChange(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.deleteLogo = false;
                        const reader = new FileReader();
                        reader.onload = (e) => { this.logoPreview = e.target.result; };
                        reader.readAsDataURL(file);
                    }
                },
                handleFaviconChange(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.deleteFavicon = false;
                        const reader = new FileReader();
                        reader.onload = (e) => { this.faviconPreview = e.target.result; };
                        reader.readAsDataURL(file);
                    }
                }
             }">
            
            <div class="flex items-center gap-2 mb-6 pb-4 border-b border-slate-100">
                <span class="material-symbols-outlined text-slate-700 text-[22px]">badge</span>
                <h2 class="text-lg font-semibold text-slate-800">Identitas & Logo Brand</h2>
            </div>

            <!-- Nama Toko -->
            <div class="mb-6">
                <label for="site_name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Toko / Website</label>
                <input type="text" id="site_name" name="site_name" 
                       value="<?= htmlspecialchars($settings['site_name'] ?? 'DB Parfum Store') ?>" 
                       required
                       class="w-full max-w-lg px-3.5 py-2.5 bg-slate-50/50 border border-slate-300 rounded-lg text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800 transition">
                <p class="text-xs text-slate-400 mt-1">Nama ini akan tampil di navbar, footer, dan judul tab browser.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-2">
                <!-- Upload Logo -->
                <div class="p-5 rounded-xl border border-slate-200 bg-slate-50/30 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <label class="block text-sm font-semibold text-slate-800">Logo Toko (Navbar)</label>
                            <span class="text-[11px] font-medium text-slate-400">Rekomendasi: PNG / WEBP / SVG Transparan</span>
                        </div>

                        <!-- Live Logo Preview Box -->
                        <div class="w-full h-28 rounded-lg border-2 border-dashed border-slate-300 flex items-center justify-center p-4 bg-white mb-4 relative overflow-hidden group">
                            <template x-if="logoPreview && !deleteLogo">
                                <img :src="logoPreview" alt="Logo Preview" class="max-h-20 max-w-full object-contain">
                            </template>
                            <template x-if="!logoPreview || deleteLogo">
                                <div class="text-center text-slate-400">
                                    <span class="material-symbols-outlined text-[32px] text-slate-300">image</span>
                                    <p class="text-xs mt-1">Belum ada file logo (Teks nama toko akan digunakan)</p>
                                </div>
                            </template>
                        </div>

                        <!-- Upload Input Button -->
                        <div class="space-y-3">
                            <label class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-medium rounded-lg cursor-pointer transition shadow-xs">
                                <span class="material-symbols-outlined text-[16px]">upload</span>
                                <span>Pilih File Logo</span>
                                <input type="file" name="logo" accept="image/png,image/jpeg,image/webp,image/svg+xml" class="hidden" @change="handleLogoChange($event)">
                            </label>

                            <!-- Checkbox Hapus Logo -->
                            <?php if (!empty($settings['logo_url'])): ?>
                                <label class="flex items-center gap-2 text-xs text-red-600 hover:text-red-700 cursor-pointer pt-1">
                                    <input type="checkbox" name="hapus_logo" value="1" x-model="deleteLogo" class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                                    <span>Hapus logo saat ini dan gunakan teks biasa</span>
                                </label>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Upload Favicon -->
                <div class="p-5 rounded-xl border border-slate-200 bg-slate-50/30 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <label class="block text-sm font-semibold text-slate-800">Favicon (Ikon Tab Browser)</label>
                            <span class="text-[11px] font-medium text-slate-400">Rekomendasi: ICO / PNG 32x32</span>
                        </div>

                        <!-- Browser Mockup Preview -->
                        <div class="w-full h-28 rounded-lg border border-slate-200 bg-slate-100 p-2.5 flex flex-col justify-center mb-4">
                            <p class="text-[10px] text-slate-400 font-medium mb-1.5 uppercase tracking-wider">Simulasi Tab Browser:</p>
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-white rounded-md shadow-xs border border-slate-200/80 max-w-xs">
                                <template x-if="faviconPreview && !deleteFavicon">
                                    <img :src="faviconPreview" alt="Favicon" class="w-4 h-4 object-contain shrink-0">
                                </template>
                                <template x-if="!faviconPreview || deleteFavicon">
                                    <div class="w-4 h-4 rounded bg-slate-200 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[12px] text-slate-400">public</span>
                                    </div>
                                </template>
                                <span class="text-xs text-slate-700 font-medium truncate" x-text="document.getElementById('site_name') ? document.getElementById('site_name').value : 'DB Parfum Store'"></span>
                            </div>
                        </div>

                        <!-- Upload Input Button -->
                        <div class="space-y-3">
                            <label class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-medium rounded-lg cursor-pointer transition shadow-xs">
                                <span class="material-symbols-outlined text-[16px]">upload</span>
                                <span>Pilih File Favicon</span>
                                <input type="file" name="favicon" accept="image/x-icon,image/png,image/svg+xml,image/jpeg,image/webp" class="hidden" @change="handleFaviconChange($event)">
                            </label>

                            <!-- Checkbox Hapus Favicon -->
                            <?php if (!empty($settings['favicon_url'])): ?>
                                <label class="flex items-center gap-2 text-xs text-red-600 hover:text-red-700 cursor-pointer pt-1">
                                    <input type="checkbox" name="hapus_favicon" value="1" x-model="deleteFavicon" class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                                    <span>Hapus favicon saat ini</span>
                                </label>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Opsi Manual Link/URL CDN -->
            <div class="mt-6 pt-4 border-t border-slate-100">
                <button type="button" @click="showManualUrl = !showManualUrl" class="text-xs text-slate-500 hover:text-slate-800 flex items-center gap-1 font-medium transition cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]" x-text="showManualUrl ? 'expand_less' : 'expand_more'">expand_more</span>
                    <span>Opsi Lanjutan: Gunakan URL Eksternal / Link CDN langsung</span>
                </button>

                <div x-show="showManualUrl" x-cloak class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4 bg-slate-50 p-4 rounded-lg border border-slate-200/60">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">URL Logo Eksternal</label>
                        <input type="text" name="logo_url_manual" value="<?= htmlspecialchars($settings['logo_url'] ?? '') ?>" placeholder="https://example.com/logo.png" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs focus:outline-none focus:border-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">URL Favicon Eksternal</label>
                        <input type="text" name="favicon_url_manual" value="<?= htmlspecialchars($settings['favicon_url'] ?? '') ?>" placeholder="https://example.com/favicon.ico" class="w-full px-3 py-1.5 bg-white border border-slate-300 rounded text-xs focus:outline-none focus:border-slate-800">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 2: INFORMASI KONTAK RESMI -->
        <div class="bg-white rounded-xl shadow-xs border border-slate-200/80 p-6 md:p-8">
            <div class="flex items-center gap-2 mb-6 pb-4 border-b border-slate-100">
                <span class="material-symbols-outlined text-slate-700 text-[22px]">contact_support</span>
                <h2 class="text-lg font-semibold text-slate-800">Informasi Kontak & Lokasi Toko</h2>
            </div>

            <div class="space-y-6">
                <!-- Alamat -->
                <div>
                    <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Lengkap Toko</label>
                    <textarea id="alamat" name="alamat" rows="3" 
                              class="w-full px-3.5 py-2.5 bg-slate-50/50 border border-slate-300 rounded-lg text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800 transition"><?= htmlspecialchars($settings['alamat'] ?? '') ?></textarea>
                    <p class="text-xs text-slate-400 mt-1">Alamat ini akan ditampilkan di footer dan halaman kontak.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- WhatsApp -->
                    <div>
                        <label for="whatsapp" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor WhatsApp</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-slate-400 text-[18px]">chat</span>
                            <input type="text" id="whatsapp" name="whatsapp" 
                                   value="<?= htmlspecialchars($settings['whatsapp'] ?? '') ?>" 
                                   placeholder="+62 812-xxxx-xxxx"
                                   class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50/50 border border-slate-300 rounded-lg text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800 transition">
                        </div>
                    </div>

                    <!-- Telepon -->
                    <div>
                        <label for="telepon" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor Telepon Kantor / Toko</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-slate-400 text-[18px]">call</span>
                            <input type="text" id="telepon" name="telepon" 
                                   value="<?= htmlspecialchars($settings['telepon'] ?? '') ?>" 
                                   placeholder="+62 21-xxxx-xxxx"
                                   class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50/50 border border-slate-300 rounded-lg text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800 transition">
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email Resmi</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-slate-400 text-[18px]">mail</span>
                            <input type="email" id="email" name="email" 
                                   value="<?= htmlspecialchars($settings['email'] ?? '') ?>" 
                                   placeholder="info@tokoparfum.com"
                                   class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50/50 border border-slate-300 rounded-lg text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800 transition">
                        </div>
                    </div>

                    <!-- Instagram -->
                    <div>
                        <label for="instagram" class="block text-sm font-medium text-slate-700 mb-1.5">Instagram (Username / Link)</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-slate-400 text-[18px]">photo_camera</span>
                            <input type="text" id="instagram" name="instagram" 
                                   value="<?= htmlspecialchars($settings['instagram'] ?? '') ?>" 
                                   placeholder="@dbparfumstore"
                                   class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50/50 border border-slate-300 rounded-lg text-slate-800 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-slate-800 transition">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOMBOL SIMPAN -->
        <div class="flex items-center justify-end gap-4 pt-2">
            <button type="submit" class="px-8 py-3 bg-slate-900 hover:bg-slate-800 text-white rounded-lg font-medium text-sm transition shadow-sm cursor-pointer flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">save</span>
                <span>Simpan Seluruh Pengaturan</span>
            </button>
        </div>

    </form>
</div>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
