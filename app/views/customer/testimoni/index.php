<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<main class="pt-24 pb-16 min-h-screen bg-surface">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <?php if (\App\Core\Session::hasFlash('success')): ?>
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg">
                <?= htmlspecialchars(\App\Core\Session::getFlash('success')) ?>
            </div>
        <?php endif; ?>
        <?php if (\App\Core\Session::hasFlash('error')): ?>
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg">
                <?= htmlspecialchars(\App\Core\Session::getFlash('error')) ?>
            </div>
        <?php endif; ?>

        <!-- Centered Editorial Header -->
        <div class="text-center mb-12">
            <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-xs font-medium tracking-wider uppercase rounded-full mb-4">Suara Pelanggan</span>
            <h1 class="font-serif text-4xl md:text-5xl text-on-surface mb-4">Testimoni Pelanggan</h1>
            <p class="text-on-surface-variant max-w-2xl mx-auto">Lihat apa kata mereka yang telah merasakan keajaiban aroma dari koleksi DBStoreParfum.</p>
        </div>

        <?php if ($totalTestimoni > 0): ?>
            <!-- Rating Overview Card -->
            <div class="flex justify-center mb-12">
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-8 text-center min-w-[300px]">
                    <div class="text-5xl font-serif text-on-surface mb-2"><?= number_format($avgRating, 1) ?></div>
                    <div class="flex justify-center text-secondary mb-2">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <svg class="w-6 h-6 <?= $i <= round($avgRating) ? 'fill-current' : 'text-outline opacity-30 fill-current' ?>" viewBox="0 0 24 24">
                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                            </svg>
                        <?php endfor; ?>
                    </div>
                    <p class="text-sm text-on-surface-variant">Dari <?= $totalTestimoni ?> ulasan</p>
                </div>
            </div>

            <!-- Grid of Testimoni Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($testimoni as $t): ?>
                    <div class="bg-surface-container-lowest rounded-xl shadow-sm p-6 flex flex-col h-full">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold mr-4">
                                <?= strtoupper(substr(htmlspecialchars($t->pelanggan_nama), 0, 1)) ?>
                            </div>
                            <div>
                                <h3 class="font-medium text-on-surface"><?= htmlspecialchars($t->pelanggan_nama) ?></h3>
                                <div class="text-xs text-on-surface-variant"><?= date('d M Y', strtotime($t->created_at)) ?></div>
                            </div>
                        </div>
                        
                        <div class="flex text-secondary mb-3">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <svg class="w-4 h-4 <?= $i <= $t->rating ? 'fill-current' : 'text-outline opacity-30 fill-current' ?>" viewBox="0 0 24 24">
                                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                </svg>
                            <?php endfor; ?>
                        </div>

                        <div class="text-xs font-semibold text-secondary uppercase tracking-wider mb-2">
                            <?= htmlspecialchars($t->brand) ?> - <?= htmlspecialchars($t->nama_parfum) ?>
                        </div>

                        <p class="text-on-surface-variant text-sm flex-grow">
                            "<?= nl2br(htmlspecialchars($t->isi_testimoni)) ?>"
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-16 bg-surface-container-lowest rounded-2xl">
                <p class="text-on-surface-variant">Belum ada ulasan untuk saat ini.</p>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
