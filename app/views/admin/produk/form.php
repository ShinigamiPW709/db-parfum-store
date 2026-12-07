<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div class="mb-6">
    <a href="<?= APP_URL ?>/admin/produk" class="text-sm text-slate-500 hover:text-slate-700 flex items-center gap-1 mb-2">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Kembali ke Daftar Produk
    </a>
    <h2 class="text-lg font-bold text-slate-900"><?= $produk ? 'Edit Produk' : 'Tambah Produk Baru' ?></h2>
</div>

<?php
$brandList = $kategoriByJenis['brand'] ?? [];
$genderList = $kategoriByJenis['gender'] ?? [];
$kemasanList = $kategoriByJenis['kemasan'] ?? [];
$selectedBrand = (int)($selectedKategori['brand'] ?? 0);
$selectedGender = (int)($selectedKategori['gender'] ?? 0);
$selectedKemasan = array_values(array_map('strval', $selectedKategori['kemasan'] ?? []));
?>

<form action="<?= $formAction ?>" method="POST" x-data="productFormManager()" @submit="validateForm($event)">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Product Info -->
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-800">Informasi Produk</h3>
                    <a href="<?= APP_URL ?>/admin/kategori" class="text-xs text-blue-600 hover:text-blue-800 font-medium flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">category</span> Kelola Kategori
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Nama Parfum *</label>
                        <input type="text" name="nama_parfum" value="<?= htmlspecialchars($produk->nama_parfum ?? '') ?>" required class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-900" placeholder="Contoh: Mykonos Myego">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Kategori Brand *</label>
                        <?php if (!empty($brandList)): ?>
                            <select name="kategori_brand" required class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                                <option value="">-- Pilih Brand --</option>
                                <?php foreach ($brandList as $kat): ?>
                                    <option value="<?= $kat->kategori_id ?>" <?= $selectedBrand === (int)$kat->kategori_id ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($kat->nama_kategori) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="text-[11px] text-slate-400 mt-1">Nama brand produk otomatis mengikuti kategori Brand yang dipilih.</p>
                        <?php else: ?>
                            <div class="px-3 py-2 bg-amber-50 border border-amber-200 rounded-lg text-xs text-amber-800">
                                Belum ada kategori Brand. <a href="<?= APP_URL ?>/admin/kategori" class="underline font-semibold">Tambah di Kelola Kategori</a>.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Kategori Gender & Kemasan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Kategori Gender <?= !empty($genderList) ? '*' : '' ?></label>
                        <?php if (!empty($genderList)): ?>
                            <select name="kategori_gender" required class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                                <option value="">-- Pilih Gender --</option>
                                <?php foreach ($genderList as $kat): ?>
                                    <option value="<?= $kat->kategori_id ?>" <?= $selectedGender === (int)$kat->kategori_id ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($kat->nama_kategori) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="text-[11px] text-slate-400 mt-1">Pilih 1 kategori gender untuk produk ini.</p>
                        <?php else: ?>
                            <div class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-500">
                                Belum ada kategori Gender. <a href="<?= APP_URL ?>/admin/kategori" class="text-blue-600 underline">Tambah kategori</a>.
                            </div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider">Kategori Kemasan <?= !empty($kemasanList) ? '*' : '' ?></label>
                            <span class="text-[11px] text-slate-400">Bisa pilih lebih dari 1</span>
                        </div>
                        <?php if (!empty($kemasanList)): ?>
                            <div class="flex flex-wrap gap-2">
                                <?php foreach ($kemasanList as $kat): ?>
                                    <?php $kidStr = (string)$kat->kategori_id; ?>
                                    <label class="cursor-pointer select-none">
                                        <input type="checkbox"
                                               name="kategori_kemasan[]"
                                               value="<?= $kidStr ?>"
                                               x-model="selectedKemasan"
                                               @change="if (selectedKemasan.length > 0) kemasanError = ''"
                                               class="sr-only">
                                        <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border text-sm font-medium transition-all"
                                              :class="selectedKemasan.includes('<?= $kidStr ?>')
                                                  ? 'bg-slate-900 border-slate-900 text-white shadow-sm'
                                                  : 'bg-slate-50 border-slate-300 text-slate-700 hover:bg-slate-100'">
                                            <span class="material-symbols-outlined text-[16px]"
                                                  x-text="selectedKemasan.includes('<?= $kidStr ?>') ? 'check_box' : 'check_box_outline_blank'"></span>
                                            <span><?= htmlspecialchars($kat->nama_kategori) ?></span>
                                        </span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <p x-show="kemasanError" x-text="kemasanError" class="text-xs text-red-600 mt-1.5 font-medium" style="display: none;"></p>
                            <p x-show="!kemasanError" class="text-[11px] text-slate-400 mt-1">Pilih satu atau beberapa kemasan (misal Original &amp; Decant).</p>
                        <?php else: ?>
                            <div class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-500">
                                Belum ada kategori Kemasan. <a href="<?= APP_URL ?>/admin/kategori" class="text-blue-600 underline">Tambah kategori</a>.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Deskripsi Aroma</label>
                    <textarea name="deskripsi_aroma" rows="4" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-900" placeholder="Deskripsikan karakter aroma parfum..."><?= htmlspecialchars($produk->deskripsi_aroma ?? '') ?></textarea>
                </div>
            </div>

            <!-- Variant Section with Alpine.js -->
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-slate-800">Varian Ukuran & Harga</h3>
                    <button type="button" @click="addVariant()" class="text-sm text-blue-600 hover:text-blue-800 font-medium flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">add</span> Tambah Varian
                    </button>
                </div>

                <template x-if="variants.length === 0">
                    <p class="text-sm text-slate-400 text-center py-4">Belum ada varian. Klik "Tambah Varian" untuk menambahkan.</p>
                </template>

                <div class="space-y-3">
                    <template x-for="(v, index) in variants" :key="index">
                        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg">
                            <input type="hidden" :name="'varian_id[]'" :value="v.id">
                            <div class="flex-1">
                                <label class="block text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-0.5">Ukuran (ml)</label>
                                <input type="number" :name="'varian_ukuran[]'" x-model="v.ukuran" min="1" required class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-900" placeholder="5">
                            </div>
                            <div class="flex-1">
                                <label class="block text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-0.5">Harga (Rp)</label>
                                <input type="number" :name="'varian_harga[]'" x-model="v.harga" min="1000" step="1000" required class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-900" placeholder="150000">
                            </div>
                            <div class="pt-4">
                                <button type="button" @click="removeVariant(index)" class="w-9 h-9 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors" title="Hapus varian">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="space-y-5">
            <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
                <h3 class="text-sm font-semibold text-slate-800">Status & Gambar</h3>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-sm">
                        <option value="aktif" <?= ($produk->status ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="nonaktif" <?= ($produk->status ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
                <div x-data="{ imgUrl: '<?= htmlspecialchars($produk->gambar ?? '') ?>', imgError: false }">
                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">URL Gambar Produk</label>
                    <div class="mb-2 w-full h-40 rounded-lg border border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center">
                        <template x-if="imgUrl && !imgError">
                            <img :src="imgUrl" @error="imgError = true" class="w-full h-full object-cover" alt="Preview">
                        </template>
                        <template x-if="!imgUrl || imgError">
                            <div class="flex flex-col items-center gap-1 text-slate-300">
                                <span class="material-symbols-outlined text-[36px]">image</span>
                                <span class="text-xs" x-text="imgError ? 'Gambar gagal dimuat' : 'Belum ada gambar'"></span>
                            </div>
                        </template>
                    </div>
                    <input type="url" name="gambar" x-model="imgUrl" @input="imgError = false" placeholder="https://contoh.com/gambar-parfum.jpg" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    <p class="text-xs text-slate-400 mt-1">Paste URL gambar, preview langsung muncul di atas</p>
                </div>
            </div>

            <button type="submit" class="w-full py-3 bg-slate-900 text-white text-sm font-semibold rounded-lg hover:bg-slate-800 transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[18px]"><?= $produk ? 'save' : 'add_circle' ?></span>
                <?= $produk ? 'Simpan Perubahan' : 'Tambah Produk' ?>
            </button>
        </div>
    </div>
</form>
 
<script>
function productFormManager() {
    return {
        variants: <?= json_encode(array_map(function($v) {
            return ['id' => $v->varian_id, 'ukuran' => $v->ukuran_ml, 'harga' => (float)$v->harga];
        }, $varian ?? [])) ?>,
        selectedKemasan: <?= json_encode($selectedKemasan) ?>,
        hasKemasanOptions: <?= !empty($kemasanList) ? 'true' : 'false' ?>,
        kemasanError: '',
        addVariant() {
            this.variants.push({ id: 0, ukuran: '', harga: '' });
        },
        removeVariant(index) {
            this.variants.splice(index, 1);
        },
        validateForm(event) {
            if (this.hasKemasanOptions && this.selectedKemasan.length === 0) {
                event.preventDefault();
                this.kemasanError = 'Pilih minimal 1 kategori Kemasan.';
            } else {
                this.kemasanError = '';
            }
        }
    };
}
</script>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
