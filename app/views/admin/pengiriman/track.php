<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <a href="<?= APP_URL ?>/admin/pengiriman" class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke Daftar Pengiriman</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Lacak Pengiriman #<?= $pengiriman->pesanan_id ?></h1>
    </div>
    <?php if (!empty($pengiriman->tracking_link)): ?>
        <a href="<?= htmlspecialchars($pengiriman->tracking_link) ?>" target="_blank" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 shadow flex items-center gap-2">
            Buka Pelacakan Resmi Biteship &rarr;
        </a>
    <?php endif; ?>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Info Card -->
    <div class="bg-white rounded-lg shadow p-6 border border-gray-200">
        <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Informasi Paket</h2>
        <div class="space-y-3 text-sm">
            <div>
                <span class="text-gray-500 block text-xs">Penerima</span>
                <span class="font-medium text-gray-900"><?= htmlspecialchars($pengiriman->pelanggan_nama) ?></span>
            </div>
            <div>
                <span class="text-gray-500 block text-xs">Kurir & Layanan</span>
                <span class="font-semibold text-primary uppercase"><?= htmlspecialchars($pengiriman->kurir) ?> (<?= htmlspecialchars($pengiriman->courier_service ?? 'REG') ?>)</span>
            </div>
            <div>
                <span class="text-gray-500 block text-xs">Nomor Resi / Waybill</span>
                <span class="font-mono font-bold text-gray-900"><?= htmlspecialchars($pengiriman->no_resi ?: 'Belum terbit') ?></span>
            </div>
            <div>
                <span class="text-gray-500 block text-xs">Status Saat Ini</span>
                <span class="px-2 py-0.5 rounded text-xs font-bold uppercase bg-yellow-100 text-yellow-800">
                    <?= htmlspecialchars($pengiriman->status_kirim) ?>
                </span>
            </div>
            <?php if (!empty($pengiriman->biteship_order_id)): ?>
            <div>
                <span class="text-gray-500 block text-xs">Biteship Order ID</span>
                <span class="font-mono text-xs text-gray-600"><?= htmlspecialchars($pengiriman->biteship_order_id) ?></span>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Timeline / Checkpoints Card -->
    <div class="md:col-span-2 bg-white rounded-lg shadow p-6 border border-gray-200">
        <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Riwayat Pelacakan Paket</h2>
        
        <?php if (!empty($tracking['history']) && is_array($tracking['history'])): ?>
            <div class="relative border-l-2 border-primary/30 ml-4 space-y-6 py-2">
                <?php foreach ($tracking['history'] as $h): ?>
                    <div class="relative pl-6">
                        <div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-primary ring-4 ring-white"></div>
                        <p class="text-xs text-gray-500"><?= htmlspecialchars($h['updated_at'] ?? '') ?></p>
                        <p class="font-medium text-gray-900"><?= htmlspecialchars($h['note'] ?? ($h['status'] ?? 'Update Pengiriman')) ?></p>
                        <?php if (!empty($h['service_type'])): ?>
                            <span class="text-xs text-gray-400"><?= htmlspecialchars($h['service_type']) ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-8 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="text-sm">Paket telah terkonfirmasi dengan sistem kurir Biteship.</p>
                <?php if (!empty($pengiriman->tracking_link)): ?>
                    <a href="<?= htmlspecialchars($pengiriman->tracking_link) ?>" target="_blank" class="mt-3 inline-block text-primary hover:underline text-sm font-semibold">
                        Lihat status real-time di pelacak resmi Biteship &rarr;
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
