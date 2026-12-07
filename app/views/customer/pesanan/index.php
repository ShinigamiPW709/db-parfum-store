<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 min-h-screen">
    <!-- Breadcrumb -->
    <nav class="flex text-sm text-on-surface-variant mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="<?= APP_URL ?>" class="hover:text-primary transition-colors">Beranda</a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <a href="<?= APP_URL ?>/akun" class="hover:text-primary transition-colors">Akun</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-4 h-4 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <span class="text-on-surface">Riwayat Pesanan</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Editorial header -->
    <div class="mb-8">
        <h1 class="font-serif text-4xl text-primary mb-4">Riwayat Pesanan</h1>
        <div class="flex flex-wrap gap-4 text-sm">
            <div class="px-4 py-2 bg-surface-container-highest rounded-full text-on-surface">
                Total Pesanan: <span class="font-medium"><?= $totalAll ?></span>
            </div>
            <div class="px-4 py-2 bg-secondary-container rounded-full text-on-secondary-container">
                Sedang Dikirim: <span class="font-medium"><?= $statusCounts['dikirim'] ?? 0 ?></span>
            </div>
            <div class="px-4 py-2 bg-emerald-100 rounded-full text-emerald-800">
                Selesai: <span class="font-medium"><?= $statusCounts['selesai'] ?? 0 ?></span>
            </div>
        </div>
    </div>

    <!-- Status Tabs -->
    <div class="flex overflow-x-auto pb-4 mb-6 hide-scrollbar">
        <div class="flex space-x-2 bg-surface-container-lowest p-1 rounded-full shadow-sm border border-outline-variant">
            <?php
            $tabs = [
                '' => 'Semua',
                'menunggu_pembayaran' => 'Menunggu Pembayaran',
                'diproses' => 'Diproses',
                'dikirim' => 'Dikirim',
                'selesai' => 'Selesai',
                'dibatalkan' => 'Dibatalkan'
            ];
            foreach ($tabs as $key => $label):
                $isActive = $currentStatus === $key;
                $activeClasses = $isActive ? 'bg-primary-container text-on-primary-container font-medium' : 'hover:bg-surface-container-highest text-on-surface-variant';
                $count = $key === '' ? $totalAll : ($statusCounts[$key] ?? 0);
            ?>
                <a href="<?= APP_URL ?>/pesanan<?= $key ? '?status='.$key : '' ?>" class="whitespace-nowrap px-4 py-2 rounded-full text-sm transition-colors <?= $activeClasses ?>">
                    <?= $label ?>
                    <?php if ($count > 0 && $key !== ''): ?>
                        <span class="ml-1 px-1.5 py-0.5 rounded-full text-xs <?= $isActive ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface' ?>"><?= $count ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Orders List -->
    <div class="space-y-6">
        <?php if (empty($pesanan)): ?>
            <div class="text-center py-16 bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant">
                <svg class="mx-auto h-12 w-12 text-outline mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                <h3 class="text-lg font-serif text-on-surface mb-2">Belum Ada Pesanan</h3>
                <p class="text-on-surface-variant mb-6">Anda belum memiliki pesanan dengan status ini.</p>
                <a href="<?= APP_URL ?>/produk" class="inline-flex items-center justify-center px-6 py-3 bg-primary text-on-primary rounded-full hover:bg-primary-hover transition-colors font-medium">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <?php foreach ($pesanan as $p): 
                $statusColors = [
                    'menunggu_pembayaran' => 'bg-amber-100 text-amber-800',
                    'diproses' => 'bg-blue-100 text-blue-800',
                    'dikirim' => 'bg-secondary-container text-on-secondary-container',
                    'selesai' => 'bg-emerald-100 text-emerald-800',
                    'dibatalkan' => 'bg-error-container text-on-error-container'
                ];
                $statusLabels = [
                    'menunggu_pembayaran' => 'Menunggu Pembayaran',
                    'diproses' => 'Diproses',
                    'dikirim' => 'Dikirim',
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan'
                ];
                $badgeColor = $statusColors[$p->status_pesanan] ?? 'bg-surface-container text-on-surface';
                $badgeLabel = $statusLabels[$p->status_pesanan] ?? $p->status_pesanan;
            ?>
                <article class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant overflow-hidden">
                    <!-- Top Bar -->
                    <div class="flex flex-wrap items-center justify-between p-4 sm:px-6 bg-surface-container-lowest border-b border-outline-variant gap-4">
                        <div class="flex items-center gap-4">
                            <div>
                                <p class="text-xs text-on-surface-variant">Nomor Pesanan</p>
                                <p class="font-medium text-on-surface">#<?= $p->pesanan_id ?></p>
                            </div>
                            <div class="hidden sm:block w-px h-8 bg-outline-variant"></div>
                            <div>
                                <p class="text-xs text-on-surface-variant">Tanggal Pesan</p>
                                <p class="font-medium text-on-surface"><?= date('d M Y, H:i', strtotime($p->tanggal_pesan)) ?></p>
                            </div>
                        </div>
                        <div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium <?= $badgeColor ?>">
                                <?= $badgeLabel ?>
                            </span>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-4 sm:p-6 flex flex-col sm:flex-row gap-6 items-start sm:items-center">
                        <?php if ($p->first_item): ?>
                            <div class="w-20 h-24 shrink-0 rounded-lg overflow-hidden bg-surface-container">
                                <?php if ($p->first_item->gambar): ?>
                                    <img src="<?= htmlspecialchars($p->first_item->gambar) ?>" alt="<?= htmlspecialchars($p->first_item->nama_parfum) ?>" class="w-full h-full object-cover">
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow">
                                <p class="text-sm font-medium text-primary mb-1"><?= htmlspecialchars($p->first_item->brand) ?></p>
                                <h3 class="text-base font-serif text-on-surface mb-1"><?= htmlspecialchars($p->first_item->nama_parfum) ?></h3>
                                <p class="text-sm text-on-surface-variant mb-2">Ukuran: <?= $p->first_item->ukuran_ml ?> ml</p>
                                <p class="text-sm text-on-surface-variant"><?= $p->first_item->jumlah ?> x Rp <?= number_format($p->first_item->harga_satuan, 0, ',', '.') ?></p>
                                
                                <?php if ($p->total_items > 1): ?>
                                    <p class="text-sm text-secondary font-medium mt-2">+<?= $p->total_items - 1 ?> produk lainnya</p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Footer -->
                    <div class="px-4 py-4 sm:px-6 bg-surface-container-lowest border-t border-outline-variant flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-sm text-on-surface-variant">Total Belanja</p>
                            <p class="text-lg font-medium text-primary">Rp <?= number_format($p->total_harga, 0, ',', '.') ?></p>
                        </div>
                        <div class="flex items-center gap-2">
                            <?php if ($p->status_pesanan === 'selesai' && !empty($p->first_item)): ?>
                                <a href="<?= APP_URL ?>/testimoni/form/<?= $p->first_item->produk_id ?>" class="inline-flex items-center gap-1.5 px-4 py-2 bg-secondary-container text-on-secondary-container rounded-full hover:opacity-90 transition-opacity text-sm font-medium">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                    Beri Testimoni
                                </a>
                            <?php endif; ?>
                            <?php if ($p->status_pesanan === 'menunggu_pembayaran'): ?>
                                <a href="<?= APP_URL ?>/pembayaran/konfirmasi/<?= $p->pesanan_id ?>" class="inline-flex items-center px-4 py-2 bg-primary text-white rounded-full hover:bg-primary/90 transition-colors text-xs font-semibold shadow-xs">
                                    Bayar Sekarang
                                </a>
                                <form action="<?= APP_URL ?>/pesanan/batalkan/<?= $p->pesanan_id ?>" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan #<?= $p->pesanan_id ?> ini?');" class="inline">
                                    <button type="submit" class="px-3 py-2 text-red-600 hover:bg-red-50 rounded-full text-xs font-medium transition-colors">
                                        Batalkan
                                    </button>
                                </form>
                            <?php endif; ?>
                            <a href="<?= APP_URL ?>/pesanan/detail/<?= $p->pesanan_id ?>" class="inline-flex items-center px-4 py-2 border border-slate-300 text-slate-700 hover:text-slate-900 rounded-full hover:bg-slate-50 transition-colors text-xs font-medium">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<style>
.hide-scrollbar::-webkit-scrollbar {
    display: none;
}
.hide-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
