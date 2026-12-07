<?php require VIEW_PATH . '/admin/partials/header.php'; ?>
        <div class="mb-6">
            <a href="<?= APP_URL ?>/admin/pelanggan" class="text-[#4f1122] hover:underline">&larr; Kembali ke Daftar Pelanggan</a>
        </div>

        <h3 class="text-gray-700 text-3xl font-medium mb-6">Detail Pelanggan</h3>

        <?php if (\App\Core\Session::hasFlash('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?= \App\Core\Session::getFlash('success') ?>
            </div>
        <?php endif; ?>
        <?php if (\App\Core\Session::hasFlash('error')): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?= \App\Core\Session::getFlash('error') ?>
            </div>
        <?php endif; ?>

        <div class="bg-white shadow-md rounded p-6 mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start">
                <div class="mb-4 md:mb-0">
                    <h4 class="text-xl font-bold mb-2"><?= htmlspecialchars($pelanggan->nama ?? '') ?></h4>
                    <p class="text-gray-600 mb-1"><strong>Email:</strong> <?= htmlspecialchars($pelanggan->email ?? '') ?></p>
                    <p class="text-gray-600 mb-1"><strong>Telepon:</strong> <?= htmlspecialchars($pelanggan->no_telepon ?? '') ?></p>
                    <p class="text-gray-600 mb-1"><strong>Alamat:</strong> <?= nl2br(htmlspecialchars($pelanggan->alamat ?? '')) ?></p>
                    <p class="text-gray-600 mb-1"><strong>Tanggal Daftar:</strong> <?= date('d F Y', strtotime($pelanggan->created_at ?? date('Y-m-d'))) ?></p>
                    <div class="mt-2">
                        <strong>Status:</strong> 
                        <?php if (($pelanggan->status ?? 'aktif') === 'aktif'): ?>
                            <span class="bg-green-200 text-green-600 py-1 px-3 rounded-full text-xs">Aktif</span>
                        <?php else: ?>
                            <span class="bg-red-200 text-red-600 py-1 px-3 rounded-full text-xs">Nonaktif</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div>
                    <form action="<?= APP_URL ?>/admin/pelanggan/toggle-status/<?= $pelanggan->pelanggan_id ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status pelanggan ini?');">
                        <?php if (($pelanggan->status ?? 'aktif') === 'aktif'): ?>
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">Nonaktifkan Pelanggan</button>
                        <?php else: ?>
                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">Aktifkan Pelanggan</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <h4 class="text-gray-700 text-xl font-medium mb-4">Riwayat Pesanan</h4>
        
        <div class="bg-white shadow-md rounded my-6 overflow-x-auto">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">ID Pesanan</th>
                        <th class="py-3 px-6 text-left">Tanggal</th>
                        <th class="py-3 px-6 text-left">Total</th>
                        <th class="py-3 px-6 text-center">Status Pesanan</th>
                        <th class="py-3 px-6 text-center">Status Bayar</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    <?php if (empty($pesanan)): ?>
                        <tr>
                            <td colspan="5" class="py-3 px-6 text-center">Belum ada riwayat pesanan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pesanan as $p): ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="py-3 px-6 text-left font-medium">#<?= $p->pesanan_id ?></td>
                            <td class="py-3 px-6 text-left"><?= date('d/m/Y H:i', strtotime($p->tanggal_pesan ?? date('Y-m-d H:i:s'))) ?></td>
                            <td class="py-3 px-6 text-left">Rp <?= number_format($p->total_harga ?? 0, 0, ',', '.') ?></td>
                            <td class="py-3 px-6 text-center">
                                <?php
                                $statusBadge = 'bg-gray-200 text-gray-600';
                                if ($p->status_pesanan === 'selesai') $statusBadge = 'bg-green-200 text-green-600';
                                elseif ($p->status_pesanan === 'diproses' || $p->status_pesanan === 'dikirim') $statusBadge = 'bg-blue-200 text-blue-600';
                                elseif ($p->status_pesanan === 'dibatalkan') $statusBadge = 'bg-red-200 text-red-600';
                                ?>
                                <span class="<?= $statusBadge ?> py-1 px-3 rounded-full text-xs capitalize"><?= htmlspecialchars($p->status_pesanan ?? '') ?></span>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <?php
                                $bayarBadge = 'bg-gray-200 text-gray-600';
                                if ($p->status_bayar === 'berhasil') $bayarBadge = 'bg-green-200 text-green-600';
                                elseif ($p->status_bayar === 'pending') $bayarBadge = 'bg-yellow-200 text-yellow-800';
                                elseif ($p->status_bayar === 'gagal') $bayarBadge = 'bg-red-200 text-red-600';
                                ?>
                                <span class="<?= $bayarBadge ?> py-1 px-3 rounded-full text-xs capitalize"><?= htmlspecialchars($p->status_bayar ?? 'Belum ada') ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
