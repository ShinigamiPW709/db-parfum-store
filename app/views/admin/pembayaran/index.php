<?php require VIEW_PATH . '/admin/partials/header.php'; ?>
        <h1 class="text-2xl font-bold text-gray-800 mb-6"><?= htmlspecialchars($title ?? 'Kelola Pembayaran') ?></h1>

        <!-- Filter Tabs -->
        <div class="mb-6 border-b border-gray-200">
            <nav class="-mb-px flex space-x-8">
                <?php
                $tabs = [
                    '' => 'Semua',
                    'pending' => 'Pending',
                    'berhasil' => 'Berhasil',
                    'gagal' => 'Gagal',
                    'kedaluwarsa' => 'Kedaluwarsa'
                ];
                $activeTab = $currentStatus ?? '';
                foreach ($tabs as $val => $label):
                    $isActive = $activeTab === $val;
                    $activeClass = $isActive ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300';
                ?>
                <a href="<?= APP_URL ?>/admin/pembayaran<?= $val ? '?status='.$val : '' ?>" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm <?= $activeClass ?>">
                    <?= $label ?>
                </a>
                <?php endforeach; ?>
            </nav>
        </div>

        <?php if (\App\Core\Session::hasFlash('success')): ?>
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-md">
                <?= \App\Core\Session::getFlash('success') ?>
            </div>
        <?php endif; ?>

        <!-- Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pesanan ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Metode</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Bayar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Bayar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (empty($pembayaran)): ?>
                            <tr><td colspan="8" class="px-6 py-4 text-center text-gray-500">Tidak ada data pembayaran</td></tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($pembayaran as $p): 
                                // Status bayar color
                                $sb = $p->status_bayar;
                                $sbc = 'bg-gray-100 text-gray-800';
                                if($sb == 'berhasil') $sbc = 'bg-green-100 text-green-800';
                                elseif($sb == 'pending') $sbc = 'bg-yellow-100 text-yellow-800';
                                elseif($sb == 'gagal') $sbc = 'bg-red-100 text-red-800';
                                elseif($sb == 'kedaluwarsa') $sbc = 'bg-gray-200 text-gray-600';

                                // Metode color
                                $metode = $p->metode ?? '';
                                $mc = 'bg-gray-100 text-gray-800';
                                if($metode == 'qris') $mc = 'bg-purple-100 text-purple-800';
                                elseif($metode == 'transfer') $mc = 'bg-blue-100 text-blue-800';
                                elseif($metode == 'e_wallet') $mc = 'bg-indigo-100 text-indigo-800';
                                elseif($metode == 'cod') $mc = 'bg-orange-100 text-orange-800';
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $no++ ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-primary">
                                    <a href="<?= APP_URL ?>/admin/pesanan/detail/<?= $p->pesanan_id ?>">#<?= htmlspecialchars($p->pesanan_id) ?></a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($p->pelanggan_nama ?? 'Unknown') ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded <?= $mc ?> uppercase">
                                        <?= htmlspecialchars($metode) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    Rp <?= number_format($p->total_harga, 0, ',', '.') ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $sbc ?>">
                                        <?= ucfirst($sb) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?= !empty($p->tanggal_bayar) ? date('d/m/Y H:i', strtotime($p->tanggal_bayar)) : '-' ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <?php if ($sb === 'pending' && $metode !== 'qris'): ?>
                                        <form action="<?= APP_URL ?>/admin/pembayaran/verifikasi/<?= $p->pembayaran_id ?>" method="POST" onsubmit="return confirm('Yakin ingin verifikasi pembayaran ini?');">
                                            <button type="submit" class="text-white bg-green-600 hover:bg-green-700 px-3 py-1 rounded text-xs font-semibold">Konfirmasi Bayar</button>
                                        </form>
                                    <?php elseif ($sb === 'pending' && $metode === 'qris'): ?>
                                        <span class="text-gray-400 text-xs italic">Menunggu QRIS</span>
                                    <?php elseif ($sb === 'berhasil'): ?>
                                        <span class="text-green-600 text-lg font-bold">&check;</span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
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
