<?php require VIEW_PATH . '/admin/partials/header.php'; ?>
        <div class="mb-6 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($title ?? 'Kelola Pesanan') ?> <span class="text-sm font-normal text-gray-500">(Total: <?= count($pesanan ?? []) ?>)</span></h1>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white p-4 rounded-lg shadow-sm mb-6">
            <form action="<?= APP_URL ?>/admin/pesanan" method="GET" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary">
                        <option value="">Semua Status</option>
                        <option value="menunggu_pembayaran" <?= ($currentStatus ?? '') === 'menunggu_pembayaran' ? 'selected' : '' ?>>Menunggu Pembayaran</option>
                        <option value="diproses" <?= ($currentStatus ?? '') === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                        <option value="dikirim" <?= ($currentStatus ?? '') === 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                        <option value="selesai" <?= ($currentStatus ?? '') === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        <option value="dibatalkan" <?= ($currentStatus ?? '') === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                    </select>
                </div>
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                    <input type="date" name="tanggal_dari" value="<?= htmlspecialchars($tanggalDari ?? '') ?>" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary">
                </div>
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                    <input type="date" name="tanggal_sampai" value="<?= htmlspecialchars($tanggalSampai ?? '') ?>" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <button type="submit" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-opacity-90">Filter</button>
                    <a href="<?= APP_URL ?>/admin/pesanan" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 ml-2">Reset</a>
                </div>
            </form>
        </div>

        <!-- Badges -->
        <div class="flex flex-wrap gap-2 mb-6">
            <?php
            $badges = [
                'semua' => ['label' => 'Semua', 'color' => 'bg-gray-100 text-gray-800'],
                'menunggu_pembayaran' => ['label' => 'Menunggu Pembayaran', 'color' => 'bg-yellow-100 text-yellow-800'],
                'diproses' => ['label' => 'Diproses', 'color' => 'bg-blue-100 text-blue-800'],
                'dikirim' => ['label' => 'Dikirim', 'color' => 'bg-indigo-100 text-indigo-800'],
                'selesai' => ['label' => 'Selesai', 'color' => 'bg-green-100 text-green-800'],
                'dibatalkan' => ['label' => 'Dibatalkan', 'color' => 'bg-red-100 text-red-800']
            ];
            foreach ($badges as $key => $badge) {
                $count = $statusCounts[$key] ?? 0;
                echo '<span class="px-3 py-1 rounded-full text-xs font-semibold ' . $badge['color'] . '">' . $badge['label'] . ' (' . $count . ')</span>';
            }
            ?>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Pesanan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Bayar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kurir</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (empty($pesanan)): ?>
                            <tr><td colspan="9" class="px-6 py-4 text-center text-gray-500">Tidak ada data pesanan</td></tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($pesanan as $p): 
                                $statusColors = [
                                    'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-800',
                                    'diproses' => 'bg-blue-100 text-blue-800',
                                    'dikirim' => 'bg-indigo-100 text-indigo-800',
                                    'selesai' => 'bg-green-100 text-green-800',
                                    'dibatalkan' => 'bg-red-100 text-red-800'
                                ];
                                $color = $statusColors[$p->status_pesanan] ?? 'bg-gray-100 text-gray-800';
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $no++ ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#<?= htmlspecialchars($p->pesanan_id) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($p->pelanggan_nama ?? 'Pelanggan') ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= date('d/m/Y H:i', strtotime($p->tanggal_pesan)) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp <?= number_format($p->total_harga, 0, ',', '.') ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $color ?>">
                                        <?= str_replace('_', ' ', ucwords($p->status_pesanan, '_')) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= htmlspecialchars($p->status_bayar ?? '-') ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= htmlspecialchars($p->kurir ?? '-') ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="<?= APP_URL ?>/admin/pesanan/detail/<?= $p->pesanan_id ?>" class="text-primary hover:text-opacity-80">Lihat Detail</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
</div>
<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
