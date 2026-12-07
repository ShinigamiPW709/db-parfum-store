<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<main class="max-w-[1360px] mx-auto px-4 lg:px-8 py-8 lg:py-12 bg-surface">
    <!-- Breadcrumb -->
    <nav class="text-sm font-sans mb-8 text-on-surface-variant flex items-center space-x-2 flex-wrap">
        <a href="<?= APP_URL ?>/" class="hover:text-primary transition-colors">Beranda</a>
        <span>/</span>
        <a href="<?= APP_URL ?>/blog" class="hover:text-primary transition-colors">Blog</a>
        <span>/</span>
        <span class="text-on-surface font-medium line-clamp-1 max-w-[200px] md:max-w-none"><?= htmlspecialchars($artikel->judul) ?></span>
    </nav>

    <!-- Article Header -->
    <div class="max-w-[800px] mx-auto mb-8 text-center">
        <h1 class="font-serif text-4xl lg:text-5xl text-on-surface mb-6 leading-tight"><?= htmlspecialchars($artikel->judul) ?></h1>
        <div class="font-sans text-on-surface-variant flex items-center justify-center space-x-4">
            <span><?= date('d F Y', strtotime($artikel->created_at)) ?></span>
            <?php if (isset($artikel->penulis) && $artikel->penulis): ?>
                <span>•</span>
                <span>Oleh <?= htmlspecialchars($artikel->penulis) ?></span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Featured Image -->
    <?php if ($artikel->gambar): ?>
        <div class="w-full max-h-[500px] rounded-xl overflow-hidden mb-12 shadow-sm">
            <img src="<?= htmlspecialchars($artikel->gambar) ?>" alt="<?= htmlspecialchars($artikel->judul) ?>" class="w-full h-full object-cover">
        </div>
    <?php endif; ?>

    <!-- Article Body -->
    <article class="max-w-[800px] mx-auto font-sans text-on-surface">
        <div class="prose prose-lg max-w-none prose-headings:font-serif prose-headings:text-on-surface prose-p:text-on-surface-variant prose-a:text-primary hover:prose-a:text-primary-container prose-img:rounded-xl">
            <?= $artikel->isi ?>
        </div>

        <div class="mt-16 pt-8 border-t border-outline-variant/60 flex justify-center">
            <a href="<?= APP_URL ?>/blog" class="inline-flex items-center justify-center px-6 py-3 border border-outline text-on-surface font-sans font-medium rounded hover:bg-surface-variant transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Blog
            </a>
        </div>
    </article>
</main>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
