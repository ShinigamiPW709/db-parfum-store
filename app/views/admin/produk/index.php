<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-lg font-bold text-slate-900">Kelola Produk</h2>
        <p class="text-sm text-slate-500"><?= count($produkList) ?> produk terdaftar</p>
    </div>
    <a href="<?= APP_URL ?>/admin/produk/tambah" class="px-5 py-2.5 bg-slate-900 text-white text-sm font-semibold rounded-lg hover:bg-slate-800 transition-colors flex items-center gap-1.5">
        <span class="material-symbols-outlined text-[16px]">add</span> Tambah Produk
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Produk</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Brand</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Kategori</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">Varian</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Harga Mulai</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">Total Stok</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (empty($produkList)): ?>
                    <tr><td colspan="8" class="px-5 py-12 text-center text-sm text-slate-400">Belum ada produk. <a href="<?= APP_URL ?>/admin/produk/tambah" class="text-blue-600 hover:underline">Tambah produk pertama</a></td></tr>
                <?php else: ?>
                    <?php foreach ($produkList as $p): ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <?php if ($p->gambar): ?>
                                    <img src="<?= htmlspecialchars($p->gambar) ?>" class="w-10 h-10 rounded-lg object-cover border border-slate-200" alt="">
                                <?php else: ?>
                                    <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center"><span class="material-symbols-outlined text-slate-400 text-[18px]">image</span></div>
                                <?php endif; ?>
                                <span class="text-sm font-medium text-slate-900"><?= htmlspecialchars($p->nama_parfum) ?></span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-sm text-slate-600"><?= htmlspecialchars($p->brand) ?></td>
                        <td class="px-5 py-3 text-sm text-slate-600">
                            <?php if (!empty($p->kategori_list)): ?>
                                <div class="flex flex-wrap gap-1">
                                    <?php foreach ($p->kategori_list as $kat): ?>
                                        <?php
                                        $badgeClass = match ($kat->jenis) {
                                            'brand' => 'bg-blue-50 text-blue-700',
                                            'gender' => 'bg-purple-50 text-purple-700',
                                            'kemasan' => 'bg-amber-50 text-amber-700',
                                            default => 'bg-slate-100 text-slate-600',
                                        };
                                        ?>
                                        <span class="inline-block px-2 py-0.5 text-[11px] font-medium rounded <?= $badgeClass ?>" title="Jenis: <?= htmlspecialchars($kat->jenis) ?>">
                                            <?= htmlspecialchars($kat->nama_kategori) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <span class="text-slate-400">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3 text-center text-sm text-slate-600"><?= $p->total_varian ?? 0 ?></td>
                        <td class="px-5 py-3 text-right text-sm text-slate-900 font-medium"><?= $p->min_harga ? 'Rp ' . number_format($p->min_harga, 0, ',', '.') : '-' ?></td>
                        <td class="px-5 py-3 text-center">
                            <span class="text-sm <?= ($p->total_stok ?? 0) > 0 ? 'text-emerald-600' : 'text-red-600' ?> font-medium"><?= $p->total_stok ?? 0 ?></span>
                        </td>
                        <td class="px-5 py-3 text-center">
                            <span class="inline-block px-2.5 py-0.5 text-xs font-medium rounded <?= $p->status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                <?= $p->status ?>
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <a href="<?= APP_URL ?>/admin/produk/edit/<?= $p->produk_id ?>" class="text-sm text-blue-600 hover:text-blue-800 font-medium mr-3">Edit</a>
                            <form action="<?= APP_URL ?>/admin/produk/hapus/<?= $p->produk_id ?>" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini beserta semua variannya?')">
                                <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
