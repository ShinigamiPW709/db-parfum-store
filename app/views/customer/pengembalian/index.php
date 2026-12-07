<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<div class="flex flex-col w-full">
    <!-- Breadcrumb -->
    <section class="w-full bg-surface-container-low px-gutter-mobile lg:px-margin py-space-lg">
        <div class="max-w-[1360px] mx-auto">
            <nav class="flex items-center gap-2 mb-space-sm font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest">
                <a class="hover:text-primary transition-colors" href="<?= APP_URL ?>">Beranda</a>
                <span class="text-outline-variant">/</span>
                <a class="hover:text-primary transition-colors" href="<?= APP_URL ?>/pesanan">Pesanan</a>
                <span class="text-outline-variant">/</span>
                <span class="text-primary font-semibold">Pengembalian Barang</span>
            </nav>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-space-md">
                <div>
                    <span class="inline-block font-label-caps text-label-caps text-secondary uppercase tracking-[0.2em] mb-space-xs">Layanan Purna Jual</span>
                    <h1 class="font-display-md text-display-md-mobile lg:text-display-md text-on-surface font-serif tracking-tight leading-tight">Pengembalian & Penukaran</h1>
                    <p class="mt-space-xs font-body-md text-body-md text-on-surface-variant leading-relaxed">
                        Pantau status pengajuan retur barang atau cetak struk pengembalian produk Anda.
                    </p>
                </div>
                <div>
                    <a href="<?= APP_URL ?>/pesanan" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-body-sm text-sm border border-outline-variant/50 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                        Riwayat Pesanan
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="w-full px-gutter-mobile lg:px-margin py-space-lg lg:py-space-xl">
        <div class="max-w-[1360px] mx-auto">
            
            <?php if (\App\Core\Session::hasFlash('success')): ?>
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-3">
                    <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                    <span><?= htmlspecialchars(\App\Core\Session::getFlash('success')) ?></span>
                </div>
            <?php endif; ?>
            <?php if (\App\Core\Session::hasFlash('error')): ?>
                <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center gap-3">
                    <span class="material-symbols-outlined text-rose-600">error</span>
                    <span><?= htmlspecialchars(\App\Core\Session::getFlash('error')) ?></span>
                </div>
            <?php endif; ?>

            <?php if (empty($returns)): ?>
                <div class="bg-surface-container-lowest p-12 rounded-2xl shadow-sm border border-outline-variant/60 text-center max-w-lg mx-auto">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant/40">
                        <span class="material-symbols-outlined text-[36px]">assignment_return</span>
                    </div>
                    <h3 class="font-headline-sm text-lg font-serif text-on-surface mb-2">Belum Ada Pengajuan Retur</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant mb-6">
                        Anda belum pernah mengajukan pengembalian atau penukaran produk. Pengembalian dapat diajukan melalui rincian pesanan yang telah selesai.
                    </p>
                    <a href="<?= APP_URL ?>/pesanan" class="inline-flex items-center gap-2 px-6 py-2.5 bg-primary text-white rounded-lg font-medium text-sm hover:bg-primary-container transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                        Lihat Pesanan Saya
                    </a>
                </div>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($returns as $ret): ?>
                        <?php 
                            $statusConfig = [
                                'diajukan'  => ['bg' => 'bg-amber-100 text-amber-800 border-amber-300', 'label' => 'Diajukan', 'icon' => 'schedule'],
                                'diproses'  => ['bg' => 'bg-blue-100 text-blue-800 border-blue-300', 'label' => 'Diproses', 'icon' => 'sync'],
                                'disetujui' => ['bg' => 'bg-emerald-100 text-emerald-800 border-emerald-300', 'label' => 'Disetujui', 'icon' => 'check_circle'],
                                'ditolak'   => ['bg' => 'bg-rose-100 text-rose-800 border-rose-300', 'label' => 'Ditolak', 'icon' => 'cancel'],
                                'selesai'   => ['bg' => 'bg-slate-100 text-slate-800 border-slate-300', 'label' => 'Selesai', 'icon' => 'task_alt'],
                            ][$ret->status] ?? ['bg' => 'bg-slate-100 text-slate-800 border-slate-300', 'label' => ucfirst($ret->status), 'icon' => 'info'];
                        ?>
                        <div class="bg-surface-container-lowest rounded-xl p-5 shadow-sm border border-outline-variant/60 hover:shadow-md transition-shadow">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-outline-variant/40">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="font-serif font-bold text-lg text-primary">#RET-<?= $ret->pengembalian_id ?></span>
                                    <span class="text-outline-variant">•</span>
                                    <a href="<?= APP_URL ?>/pesanan/detail/<?= $ret->pesanan_id ?>" class="text-sm font-medium text-on-surface hover:text-primary transition-colors flex items-center gap-1">
                                        Pesanan #<?= $ret->pesanan_id ?>
                                        <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                                    </a>
                                    <span class="text-outline-variant">•</span>
                                    <span class="text-xs text-on-surface-variant">Diajukan: <?= date('d M Y, H:i', strtotime($ret->created_at)) ?></span>
                                </div>
                                <div>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider border <?= $statusConfig['bg'] ?>">
                                        <span class="material-symbols-outlined text-[15px]"><?= $statusConfig['icon'] ?></span>
                                        <?= $statusConfig['label'] ?>
                                    </span>
                                </div>
                            </div>

                            <div class="pt-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="flex items-start gap-4">
                                    <?php if (!empty($ret->foto_bukti)): ?>
                                        <img src="<?= APP_URL . htmlspecialchars($ret->foto_bukti) ?>" alt="Foto Bukti" class="w-16 h-16 object-cover rounded-lg border border-outline-variant/60 shrink-0">
                                    <?php else: ?>
                                        <div class="w-16 h-16 rounded-lg bg-surface-container flex items-center justify-center text-on-surface-variant/30 shrink-0">
                                            <span class="material-symbols-outlined text-[24px]">image_not_supported</span>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <span class="block text-xs font-semibold uppercase tracking-wider text-on-surface-variant mb-1">Alasan Pengembalian</span>
                                        <p class="text-sm text-on-surface line-clamp-2 max-w-2xl">
                                            <?= htmlspecialchars($ret->alasan) ?>
                                        </p>
                                        <?php if (!empty($ret->catatan_admin)): ?>
                                            <div class="mt-2 text-xs bg-amber-50 text-amber-900 border border-amber-200/80 px-2.5 py-1.5 rounded-md inline-block max-w-xl">
                                                <strong>Catatan Toko:</strong> <?= htmlspecialchars($ret->catatan_admin) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 self-end md:self-center shrink-0">
                                    <?php if (in_array($ret->status, ['diproses', 'disetujui'])): ?>
                                        <a href="<?= APP_URL ?>/pengembalian/cetak/<?= $ret->pengembalian_id ?>" target="_blank"
                                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-body-sm text-xs font-medium border border-outline-variant/60 transition-colors shadow-sm"
                                           title="Cetak struk/label pengembalian paket">
                                            <span class="material-symbols-outlined text-[16px]">print</span>
                                            Cetak Struk
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= APP_URL ?>/pengembalian/detail/<?= $ret->pengembalian_id ?>"
                                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary hover:bg-primary-container text-white font-body-sm text-xs font-medium transition-colors shadow-sm">
                                        <span>Detail Status</span>
                                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
