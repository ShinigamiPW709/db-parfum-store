<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div class="mb-6">
    <h2 class="text-lg font-bold text-slate-900">Varian & Stok</h2>
    <p class="text-sm text-slate-500">Kelola jumlah stok tiap varian. Varian dibuat melalui form Produk.</p>
</div>

<?php if (!empty($stokRendah)): ?>
<div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6">
    <div class="flex items-center gap-2 mb-2">
        <span class="material-symbols-outlined text-amber-600 text-[20px]">warning</span>
        <h3 class="text-sm font-semibold text-amber-800">Stok Rendah (<?= count($stokRendah) ?> varian)</h3>
    </div>
    <div class="flex flex-wrap gap-2">
        <?php foreach ($stokRendah as $sr): ?>
            <span class="px-3 py-1 bg-white border border-amber-200 rounded-lg text-xs text-amber-800">
                <?= htmlspecialchars($sr->nama_parfum) ?> <?= $sr->ukuran_ml ?>ml - <strong>sisa <?= $sr->jumlah ?></strong>
            </span>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Produk</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Brand</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">Ukuran</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Harga</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">Stok</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">Batas Min</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (empty($stokList)): ?>
                    <tr><td colspan="7" class="px-5 py-8 text-center text-sm text-slate-400">Belum ada data varian/stok.</td></tr>
                <?php else: ?>
                    <?php foreach ($stokList as $s): ?>
                    <tr class="hover:bg-slate-50 <?= $s->jumlah <= $s->batas_minimum ? 'bg-amber-50/50' : '' ?>">
                        <td class="px-5 py-3 text-sm text-slate-900 font-medium"><?= htmlspecialchars($s->nama_parfum) ?></td>
                        <td class="px-5 py-3 text-sm text-slate-600"><?= htmlspecialchars($s->brand) ?></td>
                        <td class="px-5 py-3 text-center text-sm text-slate-700"><?= $s->ukuran_ml ?>ml</td>
                        <td class="px-5 py-3 text-right text-sm text-slate-700">Rp <?= number_format($s->harga, 0, ',', '.') ?></td>
                        <td class="px-5 py-3 text-center">
                            <form action="<?= APP_URL ?>/admin/varian-stok/update/<?= $s->varian_id ?>" method="POST" class="flex items-center justify-center gap-1">
                                <input type="number" name="jumlah" value="<?= $s->jumlah ?>" min="0" class="w-16 px-2 py-1 text-center text-sm border border-slate-300 rounded <?= $s->jumlah <= $s->batas_minimum ? 'border-amber-400 bg-amber-50' : '' ?>">
                                <input type="hidden" name="batas_minimum" value="<?= $s->batas_minimum ?>">
                                <button type="submit" class="text-xs bg-slate-900 text-white px-2 py-1 rounded hover:bg-slate-800">Update</button>
                            </form>
                        </td>
                        <td class="px-5 py-3 text-center text-sm text-slate-500"><?= $s->batas_minimum ?></td>
                        <td class="px-5 py-3 text-right">
                            <a href="<?= APP_URL ?>/admin/produk/edit/<?= $s->produk_id ?>" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Edit Produk</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
