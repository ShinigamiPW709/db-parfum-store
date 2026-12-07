<?php require VIEW_PATH . '/admin/partials/header.php'; ?>
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Moderasi Testimoni</h1>
            <p class="text-gray-600 mt-1">Kelola ulasan dari pelanggan</p>
        </div>
    </div>

    <?php if (\App\Core\Session::hasFlash('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars(\App\Core\Session::getFlash('success')) ?>
        </div>
    <?php endif; ?>
    <?php if (\App\Core\Session::hasFlash('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars(\App\Core\Session::getFlash('error')) ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-700 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 font-semibold w-16">No</th>
                        <th class="px-6 py-4 font-semibold">Pelanggan</th>
                        <th class="px-6 py-4 font-semibold">Produk</th>
                        <th class="px-6 py-4 font-semibold">Rating</th>
                        <th class="px-6 py-4 font-semibold">Isi Testimoni</th>
                        <th class="px-6 py-4 font-semibold">Tanggal</th>
                        <th class="px-6 py-4 font-semibold text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($testimoni)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                Belum ada testimoni.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($testimoni as $index => $t): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4"><?= $index + 1 ?></td>
                                <td class="px-6 py-4 font-medium text-gray-900"><?= htmlspecialchars($t->pelanggan_nama) ?></td>
                                <td class="px-6 py-4 text-gray-700">
                                    <div class="font-medium"><?= htmlspecialchars($t->nama_parfum) ?></div>
                                    <div class="text-xs text-gray-500"><?= htmlspecialchars($t->brand) ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex text-yellow-400">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <svg class="w-4 h-4 <?= $i <= $t->rating ? 'fill-current' : 'text-gray-300 fill-current' ?>" viewBox="0 0 24 24">
                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                            </svg>
                                        <?php endfor; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 max-w-xs truncate" title="<?= htmlspecialchars($t->isi_testimoni) ?>">
                                    <?= htmlspecialchars($t->isi_testimoni) ?>
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    <?= date('d M Y H:i', strtotime($t->created_at)) ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <form action="<?= APP_URL ?>/admin/testimoni/hapus/<?= htmlspecialchars($t->testimoni_id) ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus testimoni ini?');" class="inline-block">
                                        <button type="submit" class="text-red-600 hover:text-red-800 p-2 rounded hover:bg-red-50 transition-colors" title="Hapus Testimoni">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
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
