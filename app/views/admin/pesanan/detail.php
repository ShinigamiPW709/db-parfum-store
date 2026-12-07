<?php require VIEW_PATH . '/admin/partials/header.php'; ?>
        <div class="mb-4">
            <a href="<?= APP_URL ?>/admin/pesanan" class="text-sm text-primary hover:underline">&larr; Kembali ke Daftar Pesanan</a>
        </div>

        <?php
        $statusColors = [
            'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-800',
            'diproses' => 'bg-blue-100 text-blue-800',
            'dikirim' => 'bg-indigo-100 text-indigo-800',
            'selesai' => 'bg-green-100 text-green-800',
            'dibatalkan' => 'bg-red-100 text-red-800'
        ];
        $status = $pesanan->status_pesanan ?? '';
        $badgeColor = $statusColors[$status] ?? 'bg-gray-100 text-gray-800';
        $statusLabel = str_replace('_', ' ', ucwords($status, '_'));
        ?>

        <div class="mb-6 flex items-center gap-4">
            <h1 class="text-2xl font-bold text-gray-800">Detail Pesanan #<?= htmlspecialchars($pesanan->pesanan_id ?? '') ?></h1>
            <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full <?= $badgeColor ?>">
                <?= $statusLabel ?>
            </span>
        </div>

        <?php if (\App\Core\Session::hasFlash('success')): ?>
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-md">
                <?= \App\Core\Session::getFlash('success') ?>
            </div>
        <?php endif; ?>
        <?php if (\App\Core\Session::hasFlash('error')): ?>
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-md">
                <?= \App\Core\Session::getFlash('error') ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Left Column -->
            <div class="space-y-6">
                <!-- Info Pesanan -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold mb-4 border-b pb-2">Informasi Pesanan</h2>
                    <div class="space-y-2 text-sm">
                        <p><span class="font-medium text-gray-600 inline-block w-32">ID Pesanan:</span> #<?= htmlspecialchars($pesanan->pesanan_id ?? '') ?></p>
                        <p><span class="font-medium text-gray-600 inline-block w-32">Tanggal:</span> <?= isset($pesanan->tanggal_pesan) ? date('d/m/Y H:i', strtotime($pesanan->tanggal_pesan)) : '-' ?></p>
                        <p><span class="font-medium text-gray-600 inline-block w-32">Status:</span> <?= $statusLabel ?></p>
                        
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <h3 class="font-medium mb-2">Data Pelanggan:</h3>
                            <p><?= htmlspecialchars($pesanan->pelanggan_nama ?? '-') ?></p>
                            <p class="text-gray-500"><?= htmlspecialchars($pesanan->email ?? '-') ?></p>
                            <p class="text-gray-500"><?= htmlspecialchars($pesanan->no_telepon ?? '-') ?></p>
                        </div>
                    </div>
                </div>

                <!-- Ubah Status -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold mb-4 border-b pb-2">Update Status Pesanan</h2>
                    <form action="<?= APP_URL ?>/admin/pesanan/status/<?= $pesanan->pesanan_id ?? '' ?>" method="POST" class="flex gap-4 items-end">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Baru</label>
                            <select name="status_pesanan" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary text-sm">
                                <option value="menunggu_pembayaran" <?= $status === 'menunggu_pembayaran' ? 'selected' : '' ?>>Menunggu Pembayaran</option>
                                <option value="diproses" <?= $status === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                                <option value="dikirim" <?= $status === 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                                <option value="selesai" <?= $status === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                <option value="dibatalkan" <?= $status === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                            </select>
                        </div>
                        <button type="submit" class="bg-primary text-white px-4 py-2 rounded-md text-sm hover:bg-opacity-90">Simpan</button>
                    </form>
                </div>

                <!-- Item Pesanan -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold mb-4 border-b pb-2">Item Pesanan</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500">No</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500">Produk</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-500">Ukuran</th>
                                    <th class="px-4 py-2 text-center font-medium text-gray-500">Qty</th>
                                    <th class="px-4 py-2 text-right font-medium text-gray-500">Harga</th>
                                    <th class="px-4 py-2 text-right font-medium text-gray-500">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php $no = 1; $totalItem = 0; if(!empty($detailItems)): foreach ($detailItems as $item): 
                                    $sub = $item->jumlah * $item->harga_satuan;
                                    $totalItem += $sub;
                                ?>
                                <tr>
                                    <td class="px-4 py-2 text-gray-500"><?= $no++ ?></td>
                                    <td class="px-4 py-2 font-medium"><?= htmlspecialchars($item->nama_parfum ?? 'Produk') ?></td>
                                    <td class="px-4 py-2"><?= htmlspecialchars($item->ukuran_ml ?? '') ?>ml</td>
                                    <td class="px-4 py-2 text-center"><?= $item->jumlah ?></td>
                                    <td class="px-4 py-2 text-right text-gray-500">Rp <?= number_format($item->harga_satuan, 0, ',', '.') ?></td>
                                    <td class="px-4 py-2 text-right font-medium">Rp <?= number_format($sub, 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr><td colspan="6" class="px-4 py-2 text-center">Tidak ada detail</td></tr>
                                <?php endif; ?>
                            </tbody>
                            <tfoot class="bg-gray-50">
                                <tr>
                                    <td colspan="5" class="px-4 py-2 text-right font-bold text-gray-700">Total Belanja:</td>
                                    <td class="px-4 py-2 text-right font-bold text-gray-900">Rp <?= number_format($totalItem, 0, ',', '.') ?></td>
                                </tr>
                                <?php if (!empty($pengiriman->ongkir)): ?>
                                <tr>
                                    <td colspan="5" class="px-4 py-2 text-right font-medium text-gray-600">Ongkos Kirim:</td>
                                    <td class="px-4 py-2 text-right font-medium text-gray-900">Rp <?= number_format($pengiriman->ongkir, 0, ',', '.') ?></td>
                                </tr>
                                <?php endif; ?>
                                <tr>
                                    <td colspan="5" class="px-4 py-2 text-right font-bold text-primary text-lg">Total Keseluruhan:</td>
                                    <td class="px-4 py-2 text-right font-bold text-primary text-lg">Rp <?= number_format($pesanan->total_harga ?? 0, 0, ',', '.') ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <!-- Pembayaran -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold mb-4 border-b pb-2">Informasi Pembayaran</h2>
                    <?php if (!empty($pembayaran)): ?>
                        <div class="space-y-3 text-sm">
                            <p>
                                <span class="font-medium text-gray-600 inline-block w-32">Metode:</span> 
                                <span class="px-2 py-1 rounded bg-gray-100 text-gray-700 font-semibold text-xs uppercase"><?= htmlspecialchars($pembayaran->metode ?? '-') ?></span>
                            </p>
                            <p>
                                <span class="font-medium text-gray-600 inline-block w-32">Status Bayar:</span> 
                                <?php
                                $sb = $pembayaran->status_bayar ?? '';
                                $sbc = 'bg-gray-100 text-gray-800';
                                if($sb == 'berhasil') $sbc = 'bg-green-100 text-green-800';
                                elseif($sb == 'pending') $sbc = 'bg-yellow-100 text-yellow-800';
                                elseif($sb == 'gagal') $sbc = 'bg-red-100 text-red-800';
                                elseif($sb == 'kedaluwarsa') $sbc = 'bg-gray-200 text-gray-600';
                                ?>
                                <span class="px-2 py-1 rounded-full text-xs font-semibold <?= $sbc ?>"><?= ucfirst($sb) ?></span>
                            </p>
                            <?php if (!empty($pembayaran->midtrans_order_id)): ?>
                                <p><span class="font-medium text-gray-600 inline-block w-32">Midtrans ID:</span> <?= htmlspecialchars($pembayaran->midtrans_order_id) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($pembayaran->tanggal_bayar)): ?>
                                <p><span class="font-medium text-gray-600 inline-block w-32">Tanggal Bayar:</span> <?= date('d/m/Y H:i', strtotime($pembayaran->tanggal_bayar)) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($pembayaran->qr_string)): ?>
                                <div class="mt-4 p-3 bg-gray-50 border rounded-md text-xs break-all">
                                    <strong>Link QR:</strong> <a href="<?= htmlspecialchars($pembayaran->qr_string) ?>" class="text-blue-600 underline" target="_blank">Buka Link</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500 text-sm">Belum ada data pembayaran.</p>
                    <?php endif; ?>
                </div>

                <!-- Pengiriman -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold mb-4 border-b pb-2">Informasi Pengiriman</h2>
                    <?php if (!empty($pengiriman)): ?>
                        <div class="space-y-3 text-sm">
                            <p><span class="font-medium text-gray-600 inline-block w-32">Kurir:</span> <span class="uppercase font-semibold"><?= htmlspecialchars($pengiriman->kurir ?? '-') ?></span></p>
                            <p><span class="font-medium text-gray-600 inline-block w-32">Ongkos Kirim:</span> Rp <?= number_format($pengiriman->ongkir ?? 0, 0, ',', '.') ?></p>
                            
                            <p class="mt-2">
                                <span class="font-medium text-gray-600 inline-block w-32">Status Kirim:</span> 
                                <?php
                                $sk = $pengiriman->status_kirim ?? '';
                                $skc = 'bg-gray-100 text-gray-800';
                                if($sk == 'menunggu') $skc = 'bg-yellow-100 text-yellow-800';
                                elseif($sk == 'dikemas') $skc = 'bg-blue-100 text-blue-800';
                                elseif($sk == 'dikirim') $skc = 'bg-indigo-100 text-indigo-800';
                                elseif($sk == 'diterima') $skc = 'bg-green-100 text-green-800';
                                ?>
                                <span class="px-2 py-1 rounded-full text-xs font-semibold <?= $skc ?>"><?= ucfirst($sk) ?></span>
                            </p>
                            <p><span class="font-medium text-gray-600 inline-block w-32">No Resi:</span> <span class="font-mono text-base"><?= !empty($pengiriman->no_resi) ? htmlspecialchars($pengiriman->no_resi) : '<i class="text-gray-400">Belum diinput</i>' ?></span></p>
                            
                            <div class="mt-4 pt-3 border-t">
                                <span class="font-medium text-gray-600 block mb-1">Alamat Tujuan:</span>
                                <div class="p-3 bg-gray-50 rounded border text-gray-700 whitespace-pre-wrap"><?= htmlspecialchars($pengiriman->alamat_tujuan ?? '-') ?></div>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500 text-sm">Belum ada data pengiriman.</p>
                    <?php endif; ?>
                </div>

                <!-- Promo -->
                <?php if (!empty($pesanan->kode_promo)): ?>
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold mb-4 border-b pb-2">Promo Digunakan</h2>
                    <p class="text-sm">
                        <span class="font-medium text-gray-600">Kode Promo:</span>
                        <span class="px-2 py-1 bg-primary text-white font-mono rounded text-xs ml-2"><?= htmlspecialchars($pesanan->kode_promo) ?></span>
                    </p>
                </div>
                <?php endif; ?>

            </div>

        </div>
</div>
<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
