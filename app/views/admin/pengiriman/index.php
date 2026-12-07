<?php require VIEW_PATH . '/admin/partials/header.php'; ?>
        <h1 class="text-2xl font-bold text-gray-800 mb-6"><?= htmlspecialchars($title ?? 'Kelola Pengiriman') ?></h1>

        <!-- Filter Tabs -->
        <div class="mb-6 border-b border-gray-200">
            <nav class="-mb-px flex space-x-8 overflow-x-auto">
                <?php
                $tabs = [
                    '' => 'Semua',
                    'menunggu' => 'Menunggu',
                    'dikemas' => 'Dikemas',
                    'dikirim' => 'Dikirim',
                    'diterima' => 'Diterima'
                ];
                $activeTab = $currentStatus ?? '';
                foreach ($tabs as $val => $label):
                    $isActive = $activeTab === $val;
                    $activeClass = $isActive ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300';
                ?>
                <a href="<?= APP_URL ?>/admin/pengiriman<?= $val ? '?status='.$val : '' ?>" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm <?= $activeClass ?>">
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
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pesanan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelanggan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kurir</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ongkir</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Update Pengiriman</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($pengiriman)): ?>
                        <tr><td colspan="6" class="px-4 py-4 text-center text-gray-500">Tidak ada data pengiriman</td></tr>
                    <?php else: ?>
                        <?php foreach ($pengiriman as $p): 
                            $sk = $p->status_kirim ?? 'menunggu';
                            $skc = 'bg-gray-100 text-gray-800';
                            if($sk == 'menunggu') $skc = 'bg-yellow-100 text-yellow-800';
                            elseif($sk == 'dikemas') $skc = 'bg-blue-100 text-blue-800';
                            elseif($sk == 'dikirim') $skc = 'bg-indigo-100 text-indigo-800';
                            elseif($sk == 'diterima') $skc = 'bg-green-100 text-green-800';
                        ?>
                        <tr>
                            <td class="px-4 py-3 text-sm">
                                <a href="<?= APP_URL ?>/admin/pesanan/detail/<?= $p->pesanan_id ?>" class="text-primary font-medium hover:underline">#<?= $p->pesanan_id ?></a>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900"><?= htmlspecialchars($p->pelanggan_nama ?? '-') ?></td>
                            <td class="px-4 py-3 text-sm font-semibold uppercase"><?= htmlspecialchars($p->kurir ?? '-') ?></td>
                            <td class="px-4 py-3 text-sm text-gray-500">Rp <?= number_format($p->ongkir ?? 0, 0, ',', '.') ?></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1.5 mb-1">
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full <?= $skc ?>"><?= ucfirst($sk) ?></span>
                                    <?php if (!empty($p->biteship_order_id)): ?>
                                        <span class="px-1.5 py-0.2 bg-blue-100 text-blue-800 text-[10px] font-bold rounded">Biteship</span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($p->no_resi)): ?>
                                    <div class="text-xs text-gray-700 font-mono font-medium"><?= htmlspecialchars($p->no_resi) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($p->no_resi) || !empty($p->biteship_order_id)): ?>
                                    <div class="flex items-center gap-2 mt-1.5 text-xs">
                                        <a href="<?= APP_URL ?>/admin/pengiriman/label/<?= $p->pengiriman_id ?>" target="_blank" class="text-blue-600 hover:underline flex items-center gap-0.5">
                                            <span>🖨️ Cetak Label</span>
                                        </a>
                                        <a href="<?= APP_URL ?>/admin/pengiriman/track/<?= $p->pengiriman_id ?>" class="text-indigo-600 hover:underline flex items-center gap-0.5">
                                            <span>📍 Lacak</span>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <?php if (($p->status_bayar ?? '') === 'berhasil'): ?>
                                    <?php if (empty($p->biteship_order_id)): ?>
                                        <form action="<?= APP_URL ?>/admin/pengiriman/pickup/<?= $p->pengiriman_id ?>" method="POST" class="mb-2" onsubmit="return confirm('Request pickup kurir via Biteship untuk pesanan ini?')">
                                            <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-medium py-1 px-3 rounded text-xs shadow-sm flex items-center justify-center gap-1.5">
                                                <span>🚀 Request Pickup (Biteship)</span>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <form action="<?= APP_URL ?>/admin/pengiriman/update/<?= $p->pengiriman_id ?>" method="POST">
                                        <div class="flex items-center gap-2 mb-1">
                                            <select name="status_kirim" class="text-xs border-gray-300 rounded focus:ring-primary focus:border-primary py-1 px-2 flex-1">
                                                <option value="menunggu" <?= $sk === 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                                <option value="dikemas" <?= $sk === 'dikemas' ? 'selected' : '' ?>>Dikemas</option>
                                                <option value="dikirim" <?= $sk === 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                                                <option value="diterima" <?= $sk === 'diterima' ? 'selected' : '' ?>>Diterima</option>
                                            </select>
                                            <button type="submit" class="bg-gray-700 text-white px-2.5 py-1 rounded text-xs font-semibold hover:bg-gray-800">Ubah</button>
                                        </div>
                                        <input type="text" name="no_resi" placeholder="No Resi..." value="<?= htmlspecialchars($p->no_resi ?? '') ?>" class="text-xs border-gray-300 rounded focus:ring-primary focus:border-primary py-1 px-2 w-full">
                                    </form>
                                <?php else: ?>
                                    <span class="text-red-500 text-xs italic">Menunggu pembayaran</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
