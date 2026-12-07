<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<main class="max-w-[1360px] mx-auto px-4 lg:px-8 py-8 lg:py-12 bg-surface">
    <!-- Breadcrumb -->
    <nav class="text-sm font-sans mb-8 text-on-surface-variant flex items-center space-x-2">
        <a href="<?= APP_URL ?>/" class="hover:text-primary transition-colors">Beranda</a>
        <span>/</span>
        <span class="text-on-surface font-medium">Blog</span>
    </nav>

    <!-- Page Header -->
    <div class="mb-12">
        <h1 class="font-serif text-4xl lg:text-5xl text-on-surface mb-4">Jurnal & Artikel</h1>
        <p class="font-sans text-on-surface-variant text-lg">Temukan cerita, panduan, dan wawasan menarik seputar dunia parfum.</p>
    </div>

    <?php if (empty($artikel)): ?>
        <div class="text-center py-20 bg-surface-container-lowest rounded-xl border border-outline-variant/60">
            <p class="font-sans text-on-surface-variant text-lg">Belum ada artikel saat ini.</p>
        </div>
    <?php else: ?>
        <?php 
        $featured = array_shift($artikel); 
        ?>
        <!-- Featured Article -->
        <div class="mb-12 bg-surface-container-lowest rounded-xl border border-outline-variant/60 overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col md:flex-row group">
            <div class="md:w-1/2 overflow-hidden">
                <?php if ($featured->gambar): ?>
                    <img src="<?= htmlspecialchars($featured->gambar) ?>" alt="<?= htmlspecialchars($featured->judul) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 aspect-[16/10] md:aspect-auto">
                <?php else: ?>
                    <div class="w-full h-full bg-surface-variant flex items-center justify-center aspect-[16/10] md:aspect-auto">
                        <span class="text-on-surface-variant">No Image</span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="md:w-1/2 p-8 lg:p-12 flex flex-col justify-center">
                <div class="font-sans text-sm text-on-surface-variant mb-4 flex items-center space-x-4">
                    <span><?= date('d M Y', strtotime($featured->created_at)) ?></span>
                    <?php if (isset($featured->penulis) && $featured->penulis): ?>
                        <span>•</span>
                        <span>Oleh <?= htmlspecialchars($featured->penulis) ?></span>
                    <?php endif; ?>
                </div>
                <h2 class="font-serif text-3xl lg:text-4xl text-on-surface mb-6 leading-tight group-hover:text-primary transition-colors">
                    <a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($featured->slug) ?>">
                        <?= htmlspecialchars($featured->judul) ?>
                    </a>
                </h2>
                <p class="font-sans text-on-surface-variant mb-8 line-clamp-3">
                    <?= htmlspecialchars(mb_substr(strip_tags($featured->isi), 0, 200)) ?>...
                </p>
                <a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($featured->slug) ?>" class="font-sans font-medium text-primary hover:text-primary-container transition-colors uppercase tracking-wider text-sm inline-flex items-center group/btn">
                    Baca Selengkapnya
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2 group-hover/btn:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Article Grid -->
        <?php if (!empty($artikel)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                <?php foreach ($artikel as $item): ?>
                    <article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col group">
                        <div class="overflow-hidden aspect-[16/10]">
                            <?php if ($item->gambar): ?>
                                <img src="<?= htmlspecialchars($item->gambar) ?>" alt="<?= htmlspecialchars($item->judul) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <?php else: ?>
                                <div class="w-full h-full bg-surface-variant flex items-center justify-center">
                                    <span class="text-on-surface-variant">No Image</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <div class="font-sans text-xs text-on-surface-variant mb-3">
                                <?= date('d M Y', strtotime($item->created_at)) ?>
                            </div>
                            <h3 class="font-serif text-xl text-on-surface mb-3 leading-snug group-hover:text-primary transition-colors">
                                <a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($item->slug) ?>">
                                    <?= htmlspecialchars($item->judul) ?>
                                </a>
                            </h3>
                            <p class="font-sans text-sm text-on-surface-variant mb-6 line-clamp-3 flex-grow">
                                <?= htmlspecialchars(mb_substr(strip_tags($item->isi), 0, 120)) ?>...
                            </p>
                            <a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($item->slug) ?>" class="font-sans font-medium text-primary hover:text-primary-container transition-colors uppercase tracking-wider text-xs inline-flex items-center group/btn mt-auto">
                                Baca Selengkapnya
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1 group-hover/btn:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
