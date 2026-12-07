<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<?php
$statusStep = match ($pengembalian->status) {
    'diajukan'  => 1,
    'diproses'  => 2,
    'disetujui' => 3,
    'selesai'   => 4,
    'ditolak'   => -1,
    default     => 1,
};

$storeAddress = \App\Core\Setting::get('alamat', 'Jl. Radio Dalam Raya No. 45, Kebayoran Baru, Jakarta Selatan 12140');
$storeWa = \App\Core\Setting::get('whatsapp', '+62 857-5847-0465');
$siteName = \App\Core\Setting::get('site_name', 'DBStoreParfum');
?>

<div class="flex flex-col w-full">
    <!-- Breadcrumb -->
    <section class="w-full bg-surface-container-low px-gutter-mobile lg:px-margin py-space-lg">
        <div class="max-w-[1360px] mx-auto">
            <nav class="flex items-center gap-2 mb-space-sm font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest">
                <a class="hover:text-primary transition-colors" href="<?= APP_URL ?>">Beranda</a>
                <span class="text-outline-variant">/</span>
                <a class="hover:text-primary transition-colors" href="<?= APP_URL ?>/pengembalian">Pengembalian</a>
                <span class="text-outline-variant">/</span>
                <span class="text-primary font-semibold">#RET-<?= $pengembalian->pengembalian_id ?></span>
            </nav>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-space-md">
                <div>
                    <span class="inline-block font-label-caps text-label-caps text-secondary uppercase tracking-[0.2em] mb-space-xs">Detail Pengembalian</span>
                    <h1 class="font-display-md text-display-md-mobile lg:text-display-md text-on-surface font-serif tracking-tight leading-tight">
                        Pengembalian #RET-<?= $pengembalian->pengembalian_id ?>
                    </h1>
                    <p class="mt-space-xs font-body-md text-body-md text-on-surface-variant">
                        Untuk Pesanan <a href="<?= APP_URL ?>/pesanan/detail/<?= $pengembalian->pesanan_id ?>" class="text-primary font-medium underline">#<?= $pengembalian->pesanan_id ?></a> • Diajukan pada <?= date('d M Y, H:i', strtotime($pengembalian->created_at)) ?>
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <?php if (in_array($pengembalian->status, ['diproses', 'disetujui'])): ?>
                    <a href="<?= APP_URL ?>/pengembalian/cetak/<?= $pengembalian->pengembalian_id ?>" target="_blank"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-primary hover:bg-primary-container text-white font-medium text-sm transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">print</span>
                        Cetak Struk Retur
                    </a>
                    <?php endif; ?>
                    <a href="<?= APP_URL ?>/pengembalian" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-medium text-sm border border-outline-variant/60 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="w-full px-gutter-mobile lg:px-margin py-space-lg lg:py-space-xl">
        <div class="max-w-[1360px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-space-lg lg:gap-space-xl items-start">
            
            <!-- LEFT COLUMN (Progress & Details) -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Status Progress Stepper -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant/60">
                    <h2 class="font-headline-sm text-lg font-serif text-on-surface mb-6">Status Progres Pengembalian</h2>

                    <?php if ($pengembalian->status === 'ditolak'): ?>
                        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-3 mb-2">
                            <span class="material-symbols-outlined text-rose-600 mt-0.5">cancel</span>
                            <div>
                                <h4 class="font-semibold text-sm">Pengajuan Ditolak</h4>
                                <p class="text-xs mt-1">
                                    Pengajuan pengembalian barang ini tidak disetujui oleh tim verifikasi. Silakan periksa catatan admin atau hubungi customer service kami jika membutuhkan bantuan lebih lanjut.
                                </p>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- 4 Step Timeline -->
                        <div class="grid grid-cols-4 gap-2 relative">
                            <!-- Step 1 -->
                            <div class="flex flex-col items-center text-center">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm mb-2 <?= $statusStep >= 1 ? 'bg-primary text-white shadow-sm' : 'bg-surface-container text-on-surface-variant' ?>">
                                    <span class="material-symbols-outlined text-[20px]">send</span>
                                </div>
                                <span class="text-xs font-semibold text-on-surface">1. Diajukan</span>
                                <span class="text-[10px] text-on-surface-variant mt-0.5">Menunggu respon</span>
                            </div>

                            <!-- Step 2 -->
                            <div class="flex flex-col items-center text-center">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm mb-2 <?= $statusStep >= 2 ? 'bg-primary text-white shadow-sm' : 'bg-surface-container text-on-surface-variant' ?>">
                                    <span class="material-symbols-outlined text-[20px]">sync</span>
                                </div>
                                <span class="text-xs font-semibold text-on-surface">2. Diproses</span>
                                <span class="text-[10px] text-on-surface-variant mt-0.5">Ditinjau oleh admin</span>
                            </div>

                            <!-- Step 3 -->
                            <div class="flex flex-col items-center text-center">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm mb-2 <?= $statusStep >= 3 ? 'bg-primary text-white shadow-sm' : 'bg-surface-container text-on-surface-variant' ?>">
                                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                                </div>
                                <span class="text-xs font-semibold text-on-surface">3. Disetujui</span>
                                <span class="text-[10px] text-on-surface-variant mt-0.5">Kirim produk balik</span>
                            </div>

                            <!-- Step 4 -->
                            <div class="flex flex-col items-center text-center">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm mb-2 <?= $statusStep >= 4 ? 'bg-emerald-600 text-white shadow-sm' : 'bg-surface-container text-on-surface-variant' ?>">
                                    <span class="material-symbols-outlined text-[20px]">task_alt</span>
                                </div>
                                <span class="text-xs font-semibold text-on-surface">4. Selesai</span>
                                <span class="text-[10px] text-on-surface-variant mt-0.5">Penukaran/dana tuntas</span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Admin Notes / Instructions Alert (If any) -->
                <?php if (!empty($pengembalian->catatan_admin)): ?>
                <div class="p-5 rounded-2xl bg-amber-50/80 border border-amber-200/80 shadow-sm">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-amber-700 mt-0.5 text-[22px]">campaign</span>
                        <div>
                            <h3 class="font-semibold text-sm text-amber-900 mb-1">Pesan & Instruksi dari Tim DBStoreParfum</h3>
                            <p class="text-sm text-amber-800 leading-relaxed">
                                <?= nl2br(htmlspecialchars($pengembalian->catatan_admin)) ?>
                            </p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Store Return Address Box (Show when approved / in process) -->
                <?php if (in_array($pengembalian->status, ['diproses', 'disetujui'])): ?>
                <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant/60">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="material-symbols-outlined text-primary text-[22px]">location_on</span>
                        <h3 class="font-headline-sm text-lg font-serif text-on-surface">Alamat Tujuan Pengiriman Barang</h3>
                    </div>
                    <p class="text-xs text-on-surface-variant mb-4">
                        Silakan kirimkan produk parfum yang ingin dikembalikan ke alamat resmi toko kami di bawah ini:
                    </p>
                    <div class="bg-surface-container-low p-4 rounded-xl border border-outline-variant/40 space-y-1.5 text-sm text-on-surface">
                        <p class="font-bold text-primary"><?= htmlspecialchars($siteName) ?> - Returns & Service Center</p>
                        <p><?= htmlspecialchars($storeAddress) ?></p>
                        <p class="text-xs text-on-surface-variant pt-1">
                            WhatsApp Konfirmasi Resi: <strong class="text-on-surface"><?= htmlspecialchars($storeWa) ?></strong>
                        </p>
                    </div>
                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <a href="<?= APP_URL ?>/pengembalian/cetak/<?= $pengembalian->pengembalian_id ?>" target="_blank"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-primary-container transition-colors shadow-sm">
                            <span class="material-symbols-outlined text-[16px]">print</span>
                            Cetak Struk & Label Alamat
                        </a>
                        <span class="text-xs text-on-surface-variant">Cetak dan tempelkan struk ini pada paket pengembalian.</span>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Alasan & Foto Bukti Pengembalian -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant/60">
                    <h3 class="font-headline-sm text-lg font-serif text-on-surface mb-4">Detail Pengajuan Anda</h3>
                    
                    <div class="mb-5">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-on-surface-variant mb-1.5">Alasan Pengembalian</span>
                        <div class="bg-surface-container-low p-4 rounded-xl text-sm text-on-surface leading-relaxed">
                            <?= nl2br(htmlspecialchars($pengembalian->alasan)) ?>
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-on-surface-variant mb-1.5">Foto Bukti Barang</span>
                        <?php if (!empty($pengembalian->foto_bukti)): ?>
                            <div class="inline-block group relative rounded-xl overflow-hidden border border-outline-variant shadow-sm max-w-md">
                                <img src="<?= APP_URL . htmlspecialchars($pengembalian->foto_bukti) ?>" alt="Foto Bukti" class="max-h-72 w-auto object-cover rounded-xl group-hover:scale-105 transition-transform duration-200">
                                <a href="<?= APP_URL . htmlspecialchars($pengembalian->foto_bukti) ?>" target="_blank"
                                   class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-medium gap-1.5">
                                    <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                                    Buka Foto Ukuran Asli
                                </a>
                            </div>
                        <?php else: ?>
                            <p class="text-sm text-on-surface-variant italic">Tidak ada foto bukti yang dilampirkan.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Item Pesanan -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant/60">
                    <h3 class="font-headline-sm text-lg font-serif text-on-surface mb-4">Item Produk dalam Pesanan (#<?= $pengembalian->pesanan_id ?>)</h3>
                    <div class="divide-y divide-outline-variant/40">
                        <?php foreach ($items as $item): ?>
                            <div class="py-3.5 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3.5">
                                    <?php if (!empty($item->gambar)): ?>
                                        <img src="<?= htmlspecialchars($item->gambar) ?>" alt="<?= htmlspecialchars($item->nama_parfum) ?>" class="w-14 h-14 object-cover rounded-lg border border-outline-variant/50">
                                    <?php else: ?>
                                        <div class="w-14 h-14 rounded-lg bg-surface-container flex items-center justify-center text-on-surface-variant/30">
                                            <span class="material-symbols-outlined text-[20px]">local_florist</span>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <span class="text-[11px] font-semibold text-secondary uppercase tracking-wider block"><?= htmlspecialchars($item->brand ?? '') ?></span>
                                        <h4 class="font-serif font-medium text-sm text-on-surface"><?= htmlspecialchars($item->nama_parfum) ?></h4>
                                        <span class="text-xs text-on-surface-variant"><?= htmlspecialchars($item->ukuran_ml) ?> ml × <?= $item->jumlah ?> botol</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-sm font-semibold text-primary block">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></span>
                                    <span class="text-[11px] text-on-surface-variant">@ Rp <?= number_format($item->harga_satuan, 0, ',', '.') ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN (Summary & Guide) -->
            <div class="lg:col-span-4 space-y-6">

                <!-- Ringkasan Card -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant/60">
                    <h3 class="font-headline-sm text-lg font-serif text-on-surface mb-4">Ringkasan Retur</h3>
                    
                    <div class="space-y-3 text-sm pb-4 border-b border-outline-variant/40">
                        <div class="flex justify-between">
                            <span class="text-on-surface-variant">Nomor Retur</span>
                            <span class="font-bold text-primary">#RET-<?= $pengembalian->pengembalian_id ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-on-surface-variant">Nomor Pesanan</span>
                            <a href="<?= APP_URL ?>/pesanan/detail/<?= $pengembalian->pesanan_id ?>" class="font-medium text-on-surface hover:text-primary transition-colors underline">
                                #<?= $pengembalian->pesanan_id ?>
                            </a>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-on-surface-variant">Tanggal Diajukan</span>
                            <span class="text-on-surface"><?= date('d M Y, H:i', strtotime($pengembalian->created_at)) ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-on-surface-variant">Status Saat Ini</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wider border <?= $pengembalian->status === 'disetujui' ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : ($pengembalian->status === 'ditolak' ? 'bg-rose-100 text-rose-800 border-rose-300' : 'bg-amber-100 text-amber-800 border-amber-300') ?>">
                                <?= ucfirst($pengembalian->status) ?>
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-on-surface-variant">Total Nilai Pesanan</span>
                            <span class="font-bold text-on-surface">Rp <?= number_format($pengembalian->total_harga, 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <?php if (in_array($pengembalian->status, ['diproses', 'disetujui'])): ?>
                    <div class="pt-4">
                        <a href="<?= APP_URL ?>/pengembalian/cetak/<?= $pengembalian->pengembalian_id ?>" target="_blank"
                           class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-container transition-colors shadow-sm">
                            <span class="material-symbols-outlined text-[18px]">print</span>
                            Cetak Struk / Label Retur
                        </a>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Panduan & FAQ Retur -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant/60">
                    <h3 class="font-headline-sm text-base font-serif text-on-surface mb-3 flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary text-[20px]">help_outline</span>
                        Panduan Pengembalian
                    </h3>
                    <ul class="space-y-3 text-xs text-on-surface-variant leading-relaxed">
                        <li class="flex items-start gap-2">
                            <span class="text-primary font-bold">•</span>
                            <span><strong>Packing Aman:</strong> Bungkus botol parfum dengan bubble wrap tebal minimal 3 lapis agar tidak pecah di perjalanan.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-primary font-bold">•</span>
                            <span><strong>Tempel Struk Retur:</strong> Cetak struk pengembalian dari halaman ini dan rekatkan pada sisi luar kardus paket Anda.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-primary font-bold">•</span>
                            <span><strong>Konfirmasi Resi:</strong> Setelah mengirim via kurir (JNE/SiCepat/J&T), kirimkan nomor resi kepada admin kami via WhatsApp.</span>
                        </li>
                    </ul>
                    <div class="mt-4 pt-3 border-t border-outline-variant/40">
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $storeWa) ?>?text=Halo%20DBStoreParfum,%20saya%20ingin%20konfirmasi%20pengembalian%20%23RET-<?= $pengembalian->pengembalian_id ?>" target="_blank"
                           class="inline-flex items-center gap-1.5 text-xs text-secondary hover:text-primary transition-colors font-semibold">
                            <span class="material-symbols-outlined text-[16px]">chat</span>
                            Hubungi Admin via WhatsApp
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </section>
</div>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
