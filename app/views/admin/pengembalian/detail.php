<?php require VIEW_PATH . '/admin/partials/header.php'; ?>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <a href="<?= APP_URL ?>/admin/pengembalian" class="text-sm text-gray-500 hover:text-gray-700 mb-2 inline-block">
                &larr; Kembali ke Daftar Pengembalian
            </a>
            <h1 class="text-3xl font-serif text-primary-900"><?= htmlspecialchars($title) ?></h1>
        </div>
    </div>

    <?php if (\App\Core\Session::hasFlash('success')): ?>
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
            <?= htmlspecialchars(\App\Core\Session::getFlash('success')) ?>
        </div>
    <?php endif; ?>
    <?php if (\App\Core\Session::hasFlash('error')): ?>
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
            <?= htmlspecialchars(\App\Core\Session::getFlash('error')) ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Informasi Pengajuan -->
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex justify-between items-start mb-4">
                    <h2 class="text-xl font-medium text-gray-900">Detail Pengajuan</h2>
                    <?php 
                        $badgeClasses = [
                            'diajukan' => 'bg-yellow-100 text-yellow-800',
                            'diproses' => 'bg-blue-100 text-blue-800',
                            'disetujui' => 'bg-green-100 text-green-800',
                            'ditolak' => 'bg-red-100 text-red-800',
                            'selesai' => 'bg-gray-100 text-gray-800',
                        ];
                        $badgeClass = $badgeClasses[$pengajuan->status] ?? 'bg-gray-100 text-gray-800';
                    ?>
                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full <?= $badgeClass ?>">
                        <?= ucfirst($pengajuan->status) ?>
                    </span>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-sm text-gray-500">ID Pengembalian</p>
                        <p class="font-medium">#<?= htmlspecialchars($pengajuan->pengembalian_id) ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Tanggal Pengajuan</p>
                        <p class="font-medium"><?= date('d M Y H:i', strtotime($pengajuan->created_at)) ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Pelanggan</p>
                        <p class="font-medium"><?= htmlspecialchars($pengajuan->pelanggan_nama) ?></p>
                        <p class="text-sm text-gray-600"><?= htmlspecialchars($pengajuan->email) ?></p>
                        <p class="text-sm text-gray-600"><?= htmlspecialchars($pengajuan->no_telepon ?? '-') ?></p>
                    </div>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Alasan Pengembalian / Penukaran</p>
                    <div class="bg-gray-50 p-4 rounded-lg text-gray-800 text-sm">
                        <?= nl2br(htmlspecialchars($pengajuan->alasan)) ?>
                    </div>
                </div>

                <div class="mt-4">
                    <p class="text-sm text-gray-500 mb-1">Foto Bukti Barang</p>
                    <?php if (!empty($pengajuan->foto_bukti)): ?>
                        <div class="mt-2">
                            <a href="<?= APP_URL . htmlspecialchars($pengajuan->foto_bukti) ?>" target="_blank" class="inline-block group relative rounded-lg overflow-hidden border border-gray-200 shadow-sm max-w-sm">
                                <img src="<?= APP_URL . htmlspecialchars($pengajuan->foto_bukti) ?>" alt="Bukti Pengembalian" class="max-h-64 w-auto object-cover group-hover:scale-105 transition-transform duration-200">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-medium gap-1">
                                    <span class="material-symbols-outlined text-[16px]">visibility</span>
                                    Lihat Foto Ukuran Penuh
                                </div>
                            </a>
                        </div>
                    <?php else: ?>
                        <p class="text-sm text-gray-400 italic">Tidak ada foto bukti yang dilampirkan.</p>
                    <?php endif; ?>
                </div>

                <?php if (!empty($pengajuan->catatan_admin)): ?>
                <div class="mt-4">
                    <p class="text-sm text-gray-500 mb-1">Catatan Admin Saat Ini</p>
                    <div class="bg-amber-50 border border-amber-200 p-3 rounded-lg text-amber-900 text-sm">
                        <?= nl2br(htmlspecialchars($pengajuan->catatan_admin)) ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Pesanan Items -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-medium text-gray-900 mb-4">Item Pesanan (#<?= htmlspecialchars($pengajuan->pesanan_id) ?>)</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ukuran</th>
                                <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-900"><?= htmlspecialchars($item->nama_parfum) ?></td>
                                    <td class="px-4 py-3 text-sm text-gray-500"><?= htmlspecialchars($item->ukuran_ml) ?> ml</td>
                                    <td class="px-4 py-3 text-sm text-gray-500 text-center"><?= $item->jumlah ?></td>
                                    <td class="px-4 py-3 text-sm text-gray-500 text-right">Rp <?= number_format($item->harga_satuan, 0, ',', '.') ?></td>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900 text-right">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="px-4 py-3 text-right text-sm font-bold text-gray-900">Total Pesanan</td>
                                <td class="px-4 py-3 text-right text-sm font-bold text-gray-900">Rp <?= number_format($pengajuan->total_harga, 0, ',', '.') ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Action Card -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-medium text-gray-900 mb-4">Ubah Status</h2>
                <form action="<?= APP_URL ?>/admin/pengembalian/proses/<?= $pengajuan->pengembalian_id ?>" method="POST">
                    <div class="mb-4">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status Pengajuan</label>
                        <select id="status" name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-slate-500 focus:ring-slate-500 text-sm p-2.5 border">
                            <option value="diajukan" <?= $pengajuan->status === 'diajukan' ? 'selected' : '' ?>>Diajukan</option>
                            <option value="diproses" <?= $pengajuan->status === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option value="disetujui" <?= $pengajuan->status === 'disetujui' ? 'selected' : '' ?>>Disetujui</option>
                            <option value="ditolak" <?= $pengajuan->status === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                            <option value="selesai" <?= $pengajuan->status === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="catatan_admin" class="block text-sm font-medium text-gray-700 mb-2">Catatan / Instruksi untuk Pelanggan</label>
                        <textarea id="catatan_admin" name="catatan_admin" rows="3" class="w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-slate-500 focus:ring-slate-500 border p-2.5" placeholder="Berikan instruksi pengembalian atau alasan penolakan..."><?= htmlspecialchars($pengajuan->catatan_admin ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="w-full bg-slate-900 text-white py-2.5 px-4 rounded-lg hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition-colors font-medium text-sm shadow-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
