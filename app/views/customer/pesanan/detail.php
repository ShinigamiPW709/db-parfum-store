<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<?php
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
$badgeColor = $statusColors[$pesanan->status_pesanan] ?? 'bg-surface-container text-on-surface';
$badgeLabel = $statusLabels[$pesanan->status_pesanan] ?? $pesanan->status_pesanan;
?>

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
                    <a href="<?= APP_URL ?>/pesanan" class="hover:text-primary transition-colors">Pesanan</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-4 h-4 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <span class="text-on-surface">Detail #<?= $pesanan->pesanan_id ?></span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Status Banner -->
    <div class="mb-8 p-6 rounded-2xl flex flex-wrap justify-between items-center gap-4 <?= $badgeColor ?>">
        <div>
            <h1 class="text-2xl font-serif mb-1">Pesanan <?= $badgeLabel ?></h1>
            <p class="text-sm opacity-90">Tanggal Pesan: <?= date('d M Y, H:i', strtotime($pesanan->tanggal_pesan)) ?></p>
        </div>
        <div class="text-right">
            <p class="text-sm opacity-90">Total Belanja</p>
            <p class="text-xl font-medium">Rp <?= number_format($pesanan->total_harga, 0, ',', '.') ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left Column -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- Shipping Stepper -->
            <?php if ($pesanan->status_pesanan !== 'dibatalkan'): ?>
            <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant">
                <h2 class="text-lg font-serif text-primary mb-6">Status Pengiriman</h2>
                
                <?php
                $steps = ['menunggu' => 'Menunggu', 'dikemas' => 'Dikemas', 'dikirim' => 'Dikirim', 'diterima' => 'Diterima'];
                $currentStep = $pengiriman ? $pengiriman->status_kirim : 'menunggu';
                $stepKeys = array_keys($steps);
                $currentIndex = array_search($currentStep, $stepKeys);
                if ($currentIndex === false) $currentIndex = 0;
                ?>
                
                <div class="relative">
                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                        <div class="h-0.5 w-full bg-surface-container-highest"></div>
                    </div>
                    <ul class="relative flex justify-between">
                        <?php foreach ($steps as $key => $label): 
                            $index = array_search($key, $stepKeys);
                            $isCompleted = $index < $currentIndex;
                            $isCurrent = $index === $currentIndex;
                            
                            $circleClass = 'bg-surface-container-highest text-on-surface-variant';
                            if ($isCompleted) {
                                $circleClass = 'bg-primary text-on-primary';
                            } elseif ($isCurrent) {
                                $circleClass = 'bg-secondary-container text-on-secondary-container ring-4 ring-surface-container-lowest';
                            }
                        ?>
                        <li class="flex flex-col items-center group w-1/4">
                            <span class="relative flex h-8 w-8 items-center justify-center rounded-full <?= $circleClass ?> z-10 transition-colors">
                                <?php if ($isCompleted): ?>
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <?php elseif ($isCurrent): ?>
                                    <span class="h-2.5 w-2.5 rounded-full bg-secondary"></span>
                                <?php endif; ?>
                            </span>
                            <span class="mt-3 text-xs font-medium <?= $isCurrent || $isCompleted ? 'text-on-surface' : 'text-on-surface-variant' ?> text-center">
                                <?= $label ?>
                            </span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <?php if ($pengiriman && $pengiriman->no_resi): ?>
                <div class="mt-8 p-4 bg-surface-container rounded-xl flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-on-surface-variant mb-1">Nomor Resi (<?= htmlspecialchars($pengiriman->kurir) ?>)</p>
                        <p class="font-medium text-on-surface font-mono text-base"><?= htmlspecialchars($pengiriman->no_resi) ?></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <?php if (!empty($pengiriman->tracking_link)): ?>
                            <a href="<?= htmlspecialchars($pengiriman->tracking_link) ?>" target="_blank" class="px-4 py-2 bg-secondary-container text-on-secondary-container rounded-full text-xs font-semibold hover:opacity-90 transition-opacity flex items-center gap-1.5">
                                <span>Lacak Pengiriman Live</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        <?php endif; ?>
                        <button onclick="navigator.clipboard.writeText('<?= htmlspecialchars($pengiriman->no_resi) ?>'); alert('Nomor resi berhasil disalin!');" class="p-2 text-primary hover:text-primary-hover transition-colors" title="Salin Resi">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </button>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Product Items -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant overflow-hidden">
                <div class="p-6 border-b border-outline-variant">
                    <h2 class="text-lg font-serif text-primary">Detail Produk</h2>
                </div>
                <div class="divide-y divide-outline-variant">
                    <?php foreach ($detailItems as $item): ?>
                    <div class="p-6 flex flex-col sm:flex-row gap-6">
                        <div class="w-20 h-24 shrink-0 rounded-lg overflow-hidden bg-surface-container">
                            <?php if ($item->gambar): ?>
                                <img src="<?= htmlspecialchars($item->gambar) ?>" alt="<?= htmlspecialchars($item->nama_parfum) ?>" class="w-full h-full object-cover">
                            <?php endif; ?>
                        </div>
                        <div class="flex-grow flex flex-col justify-between">
                            <div>
                                <p class="text-sm font-medium text-primary mb-1"><?= htmlspecialchars($item->brand) ?></p>
                                <h3 class="text-base font-serif text-on-surface mb-1"><?= htmlspecialchars($item->nama_parfum) ?></h3>
                                <p class="text-sm text-on-surface-variant">Ukuran: <?= $item->ukuran_ml ?> ml</p>
                            </div>
                            <div class="flex justify-between items-end mt-4">
                                <p class="text-sm text-on-surface-variant"><?= $item->jumlah ?> x Rp <?= number_format($item->harga_satuan, 0, ',', '.') ?></p>
                                <p class="font-medium text-on-surface">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Beri Testimoni (hanya untuk pesanan selesai) -->
            <?php if ($pesanan->status_pesanan === 'selesai'): ?>
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant overflow-hidden">
                <div class="p-6 border-b border-outline-variant">
                    <h2 class="text-lg font-serif text-primary">Beri Testimoni</h2>
                    <p class="text-sm text-on-surface-variant mt-1">Bagikan pengalamanmu dengan produk yang telah dibeli</p>
                </div>
                <div class="divide-y divide-outline-variant">
                    <?php foreach ($detailItems as $item): ?>
                    <div class="p-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-12 shrink-0 rounded-lg overflow-hidden bg-surface-container">
                                <?php if ($item->gambar): ?>
                                    <img src="<?= htmlspecialchars($item->gambar) ?>" alt="<?= htmlspecialchars($item->nama_parfum) ?>" class="w-full h-full object-cover">
                                <?php endif; ?>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-on-surface"><?= htmlspecialchars($item->nama_parfum) ?></p>
                                <p class="text-xs text-on-surface-variant"><?= $item->ukuran_ml ?> ml</p>
                            </div>
                        </div>
                        <a href="<?= APP_URL ?>/testimoni/form/<?= $item->produk_id ?>" 
                           class="inline-flex items-center gap-1.5 px-4 py-2 bg-secondary-container text-on-secondary-container rounded-full text-xs font-medium hover:opacity-90 transition-opacity shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                            Tulis Review
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Payment Info -->
            <?php if ($pembayaran): ?>
            <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant">
                <h2 class="text-lg font-serif text-primary mb-6">Informasi Pembayaran</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-on-surface-variant mb-1">Metode Pembayaran</p>
                        <p class="font-medium text-on-surface uppercase"><?= str_replace('_', ' ', $pembayaran->metode) ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-on-surface-variant mb-1">Status Pembayaran</p>
                        <?php 
                        $payColors = [
                            'pending' => 'text-amber-600',
                            'berhasil' => 'text-emerald-600',
                            'gagal' => 'text-error',
                            'kedaluwarsa' => 'text-error'
                        ];
                        $pColor = $payColors[$pembayaran->status_bayar] ?? 'text-on-surface';
                        ?>
                        <p class="font-medium capitalize <?= $pColor ?>"><?= $pembayaran->status_bayar ?></p>
                    </div>
                    <?php if ($pembayaran->metode === 'qris' && $pembayaran->midtrans_order_id): ?>
                    <div>
                        <p class="text-sm text-on-surface-variant mb-1">Order ID Midtrans</p>
                        <p class="font-medium text-on-surface"><?= htmlspecialchars($pembayaran->midtrans_order_id) ?></p>
                    </div>
                    <?php endif; ?>
                    <?php if ($pembayaran->tanggal_bayar): ?>
                    <div>
                        <p class="text-sm text-on-surface-variant mb-1">Tanggal Bayar</p>
                        <p class="font-medium text-on-surface"><?= date('d M Y, H:i', strtotime($pembayaran->tanggal_bayar)) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php if ($pesanan->status_pesanan === 'menunggu_pembayaran'): ?>
                <div class="mt-6 pt-4 border-t border-outline-variant flex flex-wrap items-center gap-3">
                    <a href="<?= APP_URL ?>/pembayaran/konfirmasi/<?= $pesanan->pesanan_id ?>" class="inline-flex justify-center items-center px-6 py-2.5 bg-primary text-on-primary rounded-full hover:bg-primary/90 transition-colors font-medium text-sm shadow-xs">
                        Selesaikan Pembayaran
                    </a>
                    <form action="<?= APP_URL ?>/pesanan/batalkan/<?= $pesanan->pesanan_id ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan #<?= $pesanan->pesanan_id ?> ini?');" class="inline">
                        <input type="hidden" name="redirect_to" value="detail">
                        <button type="submit" class="px-5 py-2.5 bg-red-50 text-red-700 hover:bg-red-100 border border-red-200 rounded-full transition-colors text-sm font-medium">
                            Batalkan Pesanan
                        </button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($pengembalian)): ?>
            <!-- Status Pengembalian Aktif -->
            <div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 border border-outline-variant">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-headline-sm text-lg font-serif text-primary">Status Pengembalian Barang</h3>
                    <?php 
                        $statusBadge = [
                            'diajukan'  => 'bg-amber-100 text-amber-800 border-amber-300',
                            'diproses'  => 'bg-blue-100 text-blue-800 border-blue-300',
                            'disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                            'ditolak'   => 'bg-rose-100 text-rose-800 border-rose-300',
                            'selesai'   => 'bg-slate-100 text-slate-800 border-slate-300',
                        ][$pengembalian->status] ?? 'bg-slate-100 text-slate-800 border-slate-300';
                    ?>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider border <?= $statusBadge ?>">
                        <?= htmlspecialchars(ucfirst($pengembalian->status)) ?>
                    </span>
                </div>
                <p class="text-sm text-on-surface-variant mb-4">
                    Pengajuan retur #<?= $pengembalian->pengembalian_id ?> diajukan pada <?= date('d M Y, H:i', strtotime($pengembalian->created_at)) ?>.
                </p>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="<?= APP_URL ?>/pengembalian/detail/<?= $pengembalian->pengembalian_id ?>" 
                       class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-container transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                        Lihat Status & Detail Retur
                    </a>
                    <?php if (in_array($pengembalian->status, ['diproses', 'disetujui'])): ?>
                    <a href="<?= APP_URL ?>/pengembalian/cetak/<?= $pengembalian->pengembalian_id ?>" target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-surface-container text-on-surface rounded-lg text-sm font-medium hover:bg-surface-container-high transition-colors border border-outline-variant/60 shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">print</span>
                        Cetak Struk Retur
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php elseif ($pesanan->status_pesanan === 'selesai'): ?>
            <!-- Ajukan Pengembalian Baru -->
            <div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 border border-outline-variant" x-data="{ photoPreview: null }">
                <div class="flex items-center gap-2 mb-2">
                    <span class="material-symbols-outlined text-primary text-[22px]">assignment_return</span>
                    <h3 class="font-headline-sm text-lg font-serif text-primary">Ajukan Pengembalian / Penukaran</h3>
                </div>
                <p class="text-xs text-on-surface-variant mb-4">
                    Jika produk mengalami kerusakan, salah kirim, atau cacat produksi, silakan ajukan pengembalian dengan melampirkan foto bukti.
                </p>
                <form method="POST" action="<?= APP_URL ?>/pengembalian/ajukan" enctype="multipart/form-data">
                    <input type="hidden" name="pesanan_id" value="<?= $pesanan->pesanan_id ?>">
                    
                    <div class="mb-4">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-on-surface-variant mb-1.5">
                            Alasan Pengembalian <span class="text-error">*</span>
                        </label>
                        <textarea name="alasan" rows="3" required placeholder="Jelaskan kendala produk secara rinci (misal botol pecah, aroma tidak sesuai, spray macet)..."
                            class="w-full p-3 border border-outline-variant rounded-lg text-sm bg-surface text-on-surface focus:outline-none focus:border-primary"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-on-surface-variant mb-1.5">
                            Foto Bukti Barang (Wajib)
                        </label>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                            <label class="cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-dashed border-outline-variant bg-surface hover:bg-surface-container text-xs font-medium text-primary transition-colors">
                                <span class="material-symbols-outlined text-[18px]">add_photo_alternate</span>
                                Pilih Foto Bukti (JPG, PNG, WEBP max 5MB)
                                <input type="file" name="foto_bukti" accept="image/jpeg,image/png,image/webp" class="hidden" required
                                       @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; }; reader.readAsDataURL(file); }">
                            </label>
                            <span class="text-xs text-on-surface-variant" x-show="!photoPreview">Belum ada foto dipilih</span>
                        </div>
                        <!-- Preview Thumbnail -->
                        <div class="mt-3 relative inline-block" x-show="photoPreview" style="display: none;">
                            <img :src="photoPreview" class="w-32 h-32 object-cover rounded-lg border border-outline-variant shadow-sm" alt="Preview bukti">
                            <button type="button" @click="photoPreview = null; $el.closest('form').querySelector('input[type=file]').value = ''" 
                                    class="absolute -top-2 -right-2 bg-error text-white rounded-full w-5 h-5 flex items-center justify-center text-xs shadow hover:scale-110">×</button>
                        </div>
                    </div>

                    <button type="submit" class="px-5 py-2.5 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-container transition-colors shadow-sm flex items-center gap-2"
                        onclick="return confirm('Kirim pengajuan pengembalian barang ini?')">
                        <span class="material-symbols-outlined text-[18px]">send</span>
                        Kirim Pengajuan Pengembalian
                    </button>
                </form>
            </div>
            <?php endif; ?>

        </div>

        <!-- Right Column (Sticky Sidebar) -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Ringkasan Pesanan -->
            <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant sticky top-6">
                <h2 class="text-lg font-serif text-primary mb-6">Ringkasan Pesanan</h2>
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between text-sm">
                        <span class="text-on-surface-variant">Subtotal Produk</span>
                        <span class="text-on-surface font-medium">Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-on-surface-variant">Ongkos Kirim</span>
                        <span class="text-on-surface font-medium">Rp <?= number_format($ongkir, 0, ',', '.') ?></span>
                    </div>
                    <?php if ($pesanan->kode_promo): ?>
                    <div class="flex justify-between text-sm text-emerald-600">
                        <span>Promo (<?= htmlspecialchars($pesanan->kode_promo) ?>)</span>
                        <span>- Rp <?= number_format($subtotal + $ongkir - $pesanan->total_harga, 0, ',', '.') ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="pt-4 border-t border-outline-variant flex justify-between items-center mb-6">
                    <span class="text-base font-serif text-on-surface">Total Belanja</span>
                    <span class="text-xl font-medium text-primary">Rp <?= number_format($pesanan->total_harga, 0, ',', '.') ?></span>
                </div>
                
                <a href="<?= APP_URL ?>/pesanan" class="flex justify-center w-full px-4 py-2 text-sm font-medium text-primary bg-surface-container-lowest border border-outline rounded-full hover:bg-surface-container transition-colors">
                    Kembali ke Riwayat Pesanan
                </a>
            </div>

            <!-- Alamat Pengiriman -->
            <?php if ($pengiriman): ?>
            <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant">
                <h2 class="text-lg font-serif text-primary mb-4">Alamat Pengiriman</h2>
                <div class="mb-4">
                    <p class="text-sm font-medium text-on-surface mb-1">Kurir Pengiriman</p>
                    <p class="text-sm text-on-surface-variant uppercase"><?= htmlspecialchars($pengiriman->kurir) ?></p>
                </div>
                <div>
                    <p class="text-sm font-medium text-on-surface mb-1">Alamat Tujuan</p>
                    <p class="text-sm text-on-surface-variant leading-relaxed">
                        <?= nl2br(htmlspecialchars($pengiriman->alamat_tujuan)) ?>
                    </p>
                </div>
            </div>
            <?php endif; ?>
            
        </div>
    </div>
</main>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
