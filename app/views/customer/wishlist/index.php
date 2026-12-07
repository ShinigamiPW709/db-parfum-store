<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<main class="min-h-screen bg-surface-container-lowest pb-20">
    <!-- Breadcrumb -->
    <div class="max-w-[1360px] mx-auto px-gutter-mobile lg:px-margin py-4">
        <nav class="flex text-label-sm font-body-sm text-on-surface-variant" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2">
                <li><a href="<?= APP_URL ?>" class="hover:text-primary transition-colors">Beranda</a></li>
                <li><span class="mx-1">/</span></li>
                <li aria-current="page" class="text-on-surface font-medium">Wishlist</li>
            </ol>
        </nav>
    </div>

    <!-- Editorial Header -->
    <section class="bg-surface-container-low border-y border-outline-variant mb-10">
        <div class="max-w-[1360px] mx-auto px-gutter-mobile lg:px-margin py-16 text-center max-w-3xl">
            <h1 class="font-headline-lg text-headline-lg font-serif text-on-surface mb-4">
                Wishlist
            </h1>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mx-auto mb-6">
                Koleksi aroma impian yang telah Anda simpan. Kurasi personal Anda untuk eksplorasi olfaktori selanjutnya.
            </p>
            <div class="inline-flex items-center px-4 py-1.5 bg-surface-container-lowest rounded-full text-label-md font-medium text-secondary shadow-sm">
                <?= $totalItems ?> Koleksi Disimpan
            </div>
        </div>
    </section>

    <!-- Content -->
    <div class="max-w-[1360px] mx-auto px-gutter-mobile lg:px-margin" x-data="wishlistManager()">
        <?php if ($totalItems > 0): ?>
            <!-- Product Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter" id="wishlist-grid">
                <?php foreach ($items as $item): ?>
                    <div class="group flex flex-col bg-surface-container-lowest rounded-lg border border-outline-variant overflow-hidden shadow-sm hover:shadow-md transition-shadow relative" id="wishlist-item-<?= $item->produk_id ?>">
                        
                        <!-- Remove Action -->
                        <div class="absolute top-3 right-3 z-10">
                            <form action="<?= APP_URL ?>/wishlist/hapus" method="POST" class="inline" @submit.prevent="removeWishlist(<?= $item->produk_id ?>, $event)">
                                <input type="hidden" name="produk_id" value="<?= $item->produk_id ?>">
                                <button type="submit" class="w-8 h-8 rounded-full bg-surface/80 backdrop-blur flex items-center justify-center text-on-surface-variant hover:text-error hover:bg-error-container transition-colors cursor-pointer" title="Hapus dari wishlist">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                </button>
                            </form>
                        </div>

                        <!-- Image -->
                        <a href="<?= APP_URL ?>/katalog/detail/<?= $item->produk_id ?>" class="aspect-[4/5] bg-surface-container-low overflow-hidden block relative">
                            <?php if ($item->gambar): ?>
                                <img src="<?= htmlspecialchars($item->gambar) ?>" alt="<?= htmlspecialchars($item->nama_parfum) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-in-out">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-on-surface-variant/30">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                        <polyline points="21 15 16 10 5 21"></polyline>
                                    </svg>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Stock Badge -->
                            <div class="absolute bottom-3 left-3 flex items-center px-2 py-1 rounded bg-surface/90 backdrop-blur shadow-sm gap-1.5">
                                <?php if ($item->total_stok > 0): ?>
                                    <div class="w-1.5 h-1.5 rounded-full bg-success"></div>
                                    <span class="font-label-caps text-label-caps uppercase text-on-surface tracking-wider">Tersedia</span>
                                <?php else: ?>
                                    <div class="w-1.5 h-1.5 rounded-full bg-error"></div>
                                    <span class="font-label-caps text-label-caps uppercase text-error tracking-wider">Habis</span>
                                <?php endif; ?>
                            </div>
                        </a>

                        <!-- Body -->
                        <div class="p-5 flex flex-col flex-grow">
                            <div class="mb-2">
                                <span class="font-label-caps text-label-caps uppercase tracking-wider text-secondary">
                                    <?= htmlspecialchars($item->brand) ?>
                                </span>
                            </div>
                            
                            <a href="<?= APP_URL ?>/katalog/detail/<?= $item->produk_id ?>" class="group-hover:text-primary transition-colors">
                                <h3 class="font-headline-sm text-headline-sm font-serif text-on-surface mb-2 line-clamp-2">
                                    <?= htmlspecialchars($item->nama_parfum) ?>
                                </h3>
                            </a>

                            <div class="mt-auto pt-4 flex items-end justify-between">
                                <div class="font-headline-md text-headline-md font-serif text-primary">
                                    Rp <?= number_format($item->harga_min ?? 0, 0, ',', '.') ?>
                                </div>
                            </div>
                        </div>

                        <!-- Action -->
                        <div class="px-5 pb-5 mt-auto">
                            <?php if ($item->total_stok > 0): ?>
                                <form action="<?= APP_URL ?>/wishlist/pindah-keranjang" method="POST" @submit.prevent="moveToCart(<?= $item->produk_id ?>, $event)">
                                    <input type="hidden" name="produk_id" value="<?= $item->produk_id ?>">
                                    <button type="submit" class="w-full py-3 bg-primary-container hover:bg-primary text-on-primary-container hover:text-on-primary rounded font-label-lg font-medium transition-colors cursor-pointer">
                                        Tambah ke Keranjang
                                    </button>
                                </form>
                            <?php else: ?>
                                <button type="button" disabled class="w-full py-3 bg-surface-container-high text-on-surface-variant opacity-50 cursor-not-allowed rounded font-label-lg font-medium">
                                    Stok Habis
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="py-20 text-center max-w-lg mx-auto bg-surface-container-lowest rounded-2xl border border-outline-variant shadow-sm p-10">
                <div class="w-20 h-20 mx-auto bg-surface-container-low rounded-full flex items-center justify-center text-secondary mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                </div>
                <h2 class="font-headline-sm text-headline-sm font-serif text-on-surface mb-3">Belum ada koleksi tersimpan</h2>
                <p class="font-body-md text-body-md text-on-surface-variant mb-8">
                    Temukan aroma yang mencerminkan karakter Anda. Simpan kreasi olfaktori favorit Anda untuk kemudahan kurasi di masa mendatang.
                </p>
                <a href="<?= APP_URL ?>/katalog" class="inline-flex items-center justify-center px-6 py-3 bg-primary text-on-primary rounded-full hover:bg-primary/90 transition-colors font-label-lg font-medium">
                    Jelajahi Koleksi
                </a>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
function wishlistManager() {
    return {
        async removeWishlist(produkId, e) {
            if (!confirm('Hapus produk ini dari wishlist?')) return;
            const itemEl = document.getElementById('wishlist-item-' + produkId);
            try {
                const formData = new FormData();
                formData.append('produk_id', produkId);
                const res = await fetch('<?= APP_URL ?>/wishlist/hapus', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    if (itemEl) {
                        itemEl.style.transition = 'all 0.3s ease';
                        itemEl.style.opacity = '0';
                        itemEl.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            itemEl.remove();
                            const grid = document.getElementById('wishlist-grid');
                            if (grid && grid.children.length === 0) {
                                window.location.reload();
                            }
                        }, 300);
                    }
                    if (typeof data.wishlistCount !== 'undefined') {
                        window.dispatchEvent(new CustomEvent('wishlist-updated', { detail: { count: data.wishlistCount } }));
                    }
                }
            } catch (err) {
                console.error(err);
                if (e && e.target) e.target.submit();
            }
        },
        async moveToCart(produkId, e) {
            const itemEl = document.getElementById('wishlist-item-' + produkId);
            const btn = e && e.target ? e.target.querySelector('button') : null;
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Memindahkan...';
            }
            try {
                const formData = new FormData();
                formData.append('produk_id', produkId);
                const res = await fetch('<?= APP_URL ?>/wishlist/pindah-keranjang', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    if (itemEl) {
                        itemEl.style.transition = 'all 0.3s ease';
                        itemEl.style.opacity = '0';
                        itemEl.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            itemEl.remove();
                            const grid = document.getElementById('wishlist-grid');
                            if (grid && grid.children.length === 0) {
                                window.location.reload();
                            }
                        }, 300);
                    }
                    if (typeof data.wishlistCount !== 'undefined') {
                        window.dispatchEvent(new CustomEvent('wishlist-updated', { detail: { count: data.wishlistCount } }));
                    }
                    if (typeof data.cartCount !== 'undefined') {
                        window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.cartCount } }));
                    }
                } else {
                    alert(data.message || 'Gagal memindahkan ke keranjang.');
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = 'Tambah ke Keranjang';
                    }
                }
            } catch (err) {
                console.error(err);
                if (e && e.target) e.target.submit();
            }
        }
    };
}
</script>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
