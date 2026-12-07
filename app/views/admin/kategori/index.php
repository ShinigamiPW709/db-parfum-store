<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-lg font-bold text-slate-900">Kelola Kategori</h2>
        <p class="text-sm text-slate-500">Kategori mencakup brand, gender, dan jenis kemasan.</p>
    </div>
</div>

<!-- Add Form -->
<div class="bg-white rounded-xl border border-slate-200 p-5 mb-6">
    <h3 class="text-sm font-semibold text-slate-700 mb-3">Tambah Kategori Baru</h3>
    <form action="<?= APP_URL ?>/admin/kategori/simpan" method="POST" class="flex flex-wrap items-end gap-3">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Nama Kategori</label>
            <input type="text" name="nama_kategori" required class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-900" placeholder="Contoh: Mykonos">
        </div>
        <div class="w-48">
            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Jenis</label>
            <select name="jenis" required class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                <option value="brand">Brand</option>
                <option value="gender">Gender</option>
                <option value="kemasan">Kemasan</option>
            </select>
        </div>
        <button type="submit" class="px-5 py-2 bg-slate-900 text-white text-sm font-semibold rounded-lg hover:bg-slate-800 transition-colors flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">add</span> Tambah
        </button>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">ID</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Nama Kategori</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Jenis</th>
                <th class="px-5 py-3 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">Produk</th>
                <th class="px-5 py-3 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php if (empty($kategoriList)): ?>
                <tr><td colspan="5" class="px-5 py-8 text-center text-sm text-slate-400">Belum ada kategori.</td></tr>
            <?php else: ?>
                <?php foreach ($kategoriList as $kat): ?>
                <tr class="hover:bg-slate-50" x-data="{ editing: false }">
                    <td class="px-5 py-3 text-sm text-slate-500"><?= $kat->kategori_id ?></td>
                    <td class="px-5 py-3 text-sm text-slate-900 font-medium">
                        <span x-show="!editing"><?= htmlspecialchars($kat->nama_kategori) ?></span>
                        <form x-show="editing" action="<?= APP_URL ?>/admin/kategori/update/<?= $kat->kategori_id ?>" method="POST" class="flex items-center gap-2" x-cloak>
                            <input type="text" name="nama_kategori" value="<?= htmlspecialchars($kat->nama_kategori) ?>" class="px-2 py-1 border border-slate-300 rounded text-sm w-40">
                            <select name="jenis" class="px-2 py-1 border border-slate-300 rounded text-sm">
                                <option value="brand" <?= $kat->jenis === 'brand' ? 'selected' : '' ?>>Brand</option>
                                <option value="gender" <?= $kat->jenis === 'gender' ? 'selected' : '' ?>>Gender</option>
                                <option value="kemasan" <?= $kat->jenis === 'kemasan' ? 'selected' : '' ?>>Kemasan</option>
                            </select>
                            <button type="submit" class="text-xs bg-slate-900 text-white px-3 py-1 rounded">Simpan</button>
                            <button type="button" @click="editing = false" class="text-xs text-slate-500 hover:text-slate-700">Batal</button>
                        </form>
                    </td>
                    <td class="px-5 py-3">
                        <span x-show="!editing" class="inline-block px-2.5 py-0.5 text-xs font-medium rounded <?= $kat->jenis === 'brand' ? 'bg-blue-50 text-blue-700' : ($kat->jenis === 'gender' ? 'bg-purple-50 text-purple-700' : 'bg-amber-50 text-amber-700') ?>">
                            <?= $kat->jenis ?>
                        </span>
                    </td>
                    <td class="px-5 py-3 text-center text-sm text-slate-600">
                        <span class="inline-block px-2 py-0.5 text-xs font-medium rounded bg-slate-100 text-slate-700">
                            <?= (int)($kat->total_produk ?? 0) ?> produk
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right">
                        <button x-show="!editing" @click="editing = true" class="text-sm text-blue-600 hover:text-blue-800 font-medium mr-3">Edit</button>
                        <form x-show="!editing" action="<?= APP_URL ?>/admin/kategori/hapus/<?= $kat->kategori_id ?>" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                            <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
