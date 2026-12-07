<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div class="px-6 py-8">
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800"><?= $title ?></h1>
        <a href="<?= APP_URL ?>/admin/blog" class="text-gray-600 hover:text-gray-900">&larr; Kembali</a>
    </div>

    <?php if (\App\Core\Session::hasFlash('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <?= \App\Core\Session::getFlash('error') ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow overflow-hidden p-6">
        <?php $action = $artikel ? APP_URL . '/admin/blog/update/' . $artikel->artikel_id : APP_URL . '/admin/blog/simpan'; ?>
        <form action="<?= $action ?>" method="POST" x-data="{ imageUrl: '<?= $artikel ? htmlspecialchars($artikel->gambar) : '' ?>' }">
            
            <div class="mb-4">
                <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Artikel</label>
                <input type="text" id="judul" name="judul" value="<?= $artikel ? htmlspecialchars($artikel->judul) : '' ?>" required
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#4f1122] focus:border-[#4f1122]">
            </div>

            <div class="mb-4">
                <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">URL Gambar (Opsional)</label>
                <input type="text" id="gambar" name="gambar" x-model="imageUrl" 
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#4f1122] focus:border-[#4f1122]">
                
                <template x-if="imageUrl">
                    <div class="mt-2">
                        <p class="text-xs text-gray-500 mb-1">Preview Gambar:</p>
                        <img :src="imageUrl" alt="Preview" class="h-32 object-cover rounded-md border" @error="imageUrl = ''">
                    </div>
                </template>
            </div>

            <div class="mb-4">
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="status" name="status" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#4f1122] focus:border-[#4f1122]">
                    <option value="draft" <?= ($artikel && $artikel->status === 'draft') ? 'selected' : '' ?>>Draft</option>
                    <option value="publikasi" <?= ($artikel && $artikel->status === 'publikasi') ? 'selected' : '' ?>>Publikasi</option>
                </select>
            </div>

            <div class="mb-6">
                <label for="isi" class="block text-sm font-medium text-gray-700 mb-1">Isi Artikel</label>
                <textarea id="isi" name="isi" required
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#4f1122] focus:border-[#4f1122] min-h-[400px] p-2"
                ><?= $artikel ? htmlspecialchars($artikel->isi) : '' ?></textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="<?= APP_URL ?>/admin/blog" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#4f1122]">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#4f1122] hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#4f1122]">
                    Simpan Artikel
                </button>
            </div>
        </form>
    </div>
</div>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
