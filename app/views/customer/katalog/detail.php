<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<div class="flex flex-col w-full" x-data="productDetail()">
    <section class="w-full max-w-[1360px] mx-auto px-gutter-mobile lg:px-margin pt-space-md pb-space-xl">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-space-xs font-label-caps text-label-caps uppercase tracking-wider text-on-surface-variant mb-space-lg">
            <a class="hover:text-primary transition-colors" href="<?= APP_URL ?>">Beranda</a>
            <span class="text-outline-variant">/</span>
            <a class="hover:text-primary transition-colors" href="<?= APP_URL ?>/katalog">Katalog</a>
            <span class="text-outline-variant">/</span>
            <span class="text-primary font-semibold"><?= htmlspecialchars($produk->nama_parfum) ?></span>
        </nav>

        <!-- Main Dual Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
            <!-- LEFT: Product Image -->
            <div class="lg:col-span-6 flex flex-col gap-space-md">
                <div class="relative w-full aspect-[4/5] bg-surface-container rounded-xl overflow-hidden shadow-[0_4px_24px_rgba(36,32,30,0.06)] flex items-center justify-center p-space-lg">
                    <?php if ($produk->gambar): ?>
                        <img alt="<?= htmlspecialchars($produk->nama_parfum) ?>" class="relative z-10 w-full h-full object-contain object-center" src="<?= htmlspecialchars($produk->gambar) ?>">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-[80px] text-on-surface-variant/20">local_florist</span>
                        </div>
                    <?php endif; ?>
                    <?php
                    $detailNonBrand = array_values(array_filter(
                        $produk->kategori_list ?? [],
                        fn($k) => $k->jenis !== 'brand'
                    ));
                    $detailGender = null;
                    foreach ($detailNonBrand as $dk) {
                        if ($dk->jenis === 'gender') {
                            $detailGender = $dk;
                            break;
                        }
                    }
                    $topImageLabel = $detailGender->nama_kategori
                        ?? ($detailNonBrand[0]->nama_kategori ?? ($produk->brand ?: 'Parfum'));
                    ?>
                    <div class="absolute top-space-md left-space-md z-20">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface/90 backdrop-blur-md rounded-full font-label-caps text-[10px] tracking-widest text-primary font-medium shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                            <?= htmlspecialchars($topImageLabel) ?>
                        </span>
                    </div>
                    <div class="absolute top-space-md right-space-md z-20">
                        <button type="button" 
                                @click="toggleWishlist()"
                                :disabled="wishlistLoading"
                                class="w-10 h-10 rounded-full bg-surface/90 backdrop-blur-md shadow-sm border border-outline-variant/40 flex items-center justify-center transition-all hover:scale-105 active:scale-95"
                                :class="inWishlist ? 'text-primary' : 'text-on-surface-variant hover:text-primary'"
                                :title="inWishlist ? 'Hapus dari Wishlist' : 'Tambah ke Wishlist'">
                            <span class="material-symbols-outlined text-[20px]" 
                                  :style="inWishlist ? 'font-variation-settings: \'FILL\' 1;' : ''">favorite</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Product Info -->
            <div class="lg:col-span-6 flex flex-col">
                <!-- Brand & Category -->
                <div class="flex flex-wrap items-center justify-between gap-2 mb-space-xs">
                    <span class="font-label-caps text-label-caps uppercase tracking-[0.2em] text-secondary font-medium">
                        <?= htmlspecialchars($produk->brand) ?>
                    </span>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <?php if (!empty($detailNonBrand)): ?>
                            <?php foreach ($detailNonBrand as $dk): ?>
                                <span class="px-2.5 py-0.5 bg-secondary-container/60 text-on-secondary-container rounded-full font-label-caps text-[10px] uppercase font-semibold">
                                    <?= htmlspecialchars($dk->nama_kategori) ?>
                                </span>
                            <?php endforeach; ?>
                        <?php elseif (!empty($produk->nama_kategori)): ?>
                            <span class="px-2.5 py-0.5 bg-secondary-container/60 text-on-secondary-container rounded-full font-label-caps text-[10px] uppercase font-semibold">
                                <?= htmlspecialchars($produk->nama_kategori) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Product Name -->
                <h1 class="font-display-lg text-display-md-mobile lg:text-display-lg text-on-surface font-serif tracking-tight mb-space-xs">
                    <?= htmlspecialchars($produk->nama_parfum) ?>
                </h1>

                <!-- Rating -->
                <?php if ($totalReview > 0): ?>
                <div class="flex items-center gap-space-md mb-space-md text-on-surface-variant font-label-sm text-label-sm">
                    <div class="flex items-center gap-1 text-secondary">
                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="font-semibold text-on-surface text-body-md font-body-md"><?= $avgRating ?></span>
                        <span class="text-on-surface-variant font-normal">(<?= $totalReview ?> Ulasan)</span>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Dynamic Price Box -->
                <div class="bg-surface-container-lowest p-space-md rounded-xl mb-space-lg shadow-[0_2px_12px_rgba(36,32,30,0.03)] flex flex-col">
                    <div class="flex items-baseline gap-space-sm">
                        <span class="font-headline-lg text-headline-lg font-serif text-primary font-semibold tracking-tight" x-text="selectedPrice">
                            <?= !empty($varian) ? 'Rp ' . number_format($varian[0]->harga, 0, ',', '.') : 'Rp 0' ?>
                        </span>
                    </div>
                    <span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5" x-text="selectedLabel">
                        <?= !empty($varian) ? $varian[0]->ukuran_ml . 'ml' : '' ?>
                    </span>
                </div>

                <!-- Description -->
                <?php if (!empty($produk->deskripsi_aroma)): ?>
                <div class="mb-space-lg">
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                        <?= nl2br(htmlspecialchars($produk->deskripsi_aroma)) ?>
                    </p>
                </div>
                <?php endif; ?>

                <!-- Variant Selector -->
                <?php if (!empty($varian)): ?>
                <div class="mb-space-lg">
                    <div class="flex items-center justify-between mb-space-sm">
                        <label class="font-label-caps text-label-caps uppercase tracking-widest text-primary font-medium">Pilih Ukuran</label>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        <?php foreach ($varian as $i => $v): ?>
                        <button type="button"
                            @click="selectVariant(<?= $i ?>, '<?= $v->varian_id ?>', 'Rp <?= number_format($v->harga, 0, ',', '.') ?>', '<?= $v->ukuran_ml ?>ml<?= $v->stok_jumlah <= 0 ? ' - Stok Habis' : '' ?>', <?= $v->stok_jumlah ?>)"
                            :class="selectedIndex === <?= $i ?> ? 'bg-primary-container text-on-primary shadow-md' : 'bg-surface-container-lowest text-on-surface hover:bg-surface-container shadow-sm'"
                            class="p-3 rounded-lg text-left transition-all flex flex-col gap-1 <?= $v->stok_jumlah <= 0 ? 'opacity-50' : '' ?>">
                            <div class="flex items-center justify-between">
                                <span class="font-label-caps text-label-caps uppercase font-semibold" :class="selectedIndex === <?= $i ?> ? 'text-primary-fixed' : ''"><?= $v->ukuran_ml ?>ml</span>
                                <?php if ($v->stok_jumlah <= 0): ?>
                                    <span class="text-[10px] font-label-caps text-error uppercase">Habis</span>
                                <?php else: ?>
                                    <span class="w-2 h-2 rounded-full <?= $v->stok_jumlah <= 5 ? 'bg-secondary' : 'bg-primary-fixed-dim' ?>"></span>
                                <?php endif; ?>
                            </div>
                            <span class="font-headline-sm text-headline-sm font-serif" :class="selectedIndex === <?= $i ?> ? 'text-white' : 'text-primary'">Rp <?= number_format($v->harga, 0, ',', '.') ?></span>
                            <?php if ($v->stok_jumlah > 0 && $v->stok_jumlah <= 5): ?>
                                <span class="font-label-sm text-[11px] text-secondary">Sisa <?= $v->stok_jumlah ?></span>
                            <?php endif; ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Add to Cart -->
                <div class="flex flex-col gap-3 mb-space-lg">
                    <div class="flex items-stretch gap-3">
                        <!-- Quantity Picker -->
                        <div class="inline-flex items-center h-[52px] bg-white border border-outline-variant/60 rounded-xl shadow-sm shrink-0 overflow-hidden">
                            <button type="button" @click="qty = Math.max(1, qty - 1)" 
                                    class="w-11 h-full flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface-container transition-colors text-lg font-medium select-none"
                                    title="Kurangi jumlah">−</button>
                            <span class="w-10 text-center font-serif text-lg font-semibold text-on-surface select-none" x-text="qty">1</span>
                            <button type="button" @click="qty++" 
                                    class="w-11 h-full flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface-container transition-colors text-lg font-medium select-none"
                                    title="Tambah jumlah">+</button>
                        </div>

                        <!-- Add to Cart Button -->
                        <!-- Add to Cart Button -->
                        <form method="POST" action="<?= APP_URL ?>/keranjang/tambah" class="flex-1" @submit.prevent="addToCart($event)">
                            <input type="hidden" name="varian_id" :value="selectedVarianId">
                            <input type="hidden" name="jumlah" :value="qty">
                            <button type="submit" :disabled="selectedStok <= 0 || cartLoading" 
                                    :class="selectedStok <= 0 ? 'opacity-50 cursor-not-allowed bg-gray-400' : 'bg-gradient-to-r from-primary to-[#6b2737] hover:from-[#3d0d1a] hover:to-primary shadow-[0_4px_16px_rgba(79,17,34,0.22)] hover:shadow-[0_6px_22px_rgba(79,17,34,0.35)] active:scale-[0.98] cursor-pointer'" 
                                    class="w-full h-[52px] px-6 text-white rounded-xl flex items-center justify-center gap-2.5 transition-all duration-200 group">
                                <svg class="w-5 h-5 text-secondary-container transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <span class="font-medium text-sm sm:text-base tracking-wide" x-text="cartLoading ? 'Menambahkan...' : (selectedStok > 0 ? (cartSuccessMsg ? 'Berhasil Ditambahkan!' : 'Tambah ke Keranjang') : 'Stok Habis')">Tambah ke Keranjang</span>
                                <span class="hidden sm:inline-block w-1.5 h-1.5 rounded-full bg-white/40" x-show="selectedStok > 0"></span>
                                <span class="font-serif text-base font-bold text-white tracking-normal" x-show="selectedStok > 0" x-text="selectedPrice"></span>
                            </button>
                        </form>

                        <!-- Wishlist Toggle Button -->
                        <button type="button" 
                                @click="toggleWishlist()"
                                :disabled="wishlistLoading"
                                class="h-[52px] px-4 rounded-xl border flex items-center justify-center gap-2 transition-all duration-200 shrink-0 shadow-sm group cursor-pointer <?= !empty($inWishlist) ? 'border-primary/40 bg-primary/10 text-primary' : 'border-outline-variant/60 bg-white hover:bg-surface-container text-on-surface-variant hover:text-primary' ?>"
                                :class="inWishlist ? 'border-primary/40 bg-primary/10 text-primary ring-1 ring-primary/20' : 'border-outline-variant/60 bg-white hover:bg-surface-container text-on-surface-variant hover:text-primary'"
                                :title="inWishlist ? 'Hapus dari Wishlist' : 'Tambah ke Wishlist'">
                            <span class="material-symbols-outlined text-[24px] transition-transform group-hover:scale-110" 
                                  :style="inWishlist ? 'font-variation-settings: \'FILL\' 1;' : ''">favorite</span>
                            <span class="hidden sm:inline font-body-sm text-sm font-medium" x-text="inWishlist ? 'Tersimpan' : 'Wishlist'">Wishlist</span>
                        </button>
                    </div>

                    <!-- Notification Feedback -->
                    <div x-show="wishlistMsg || cartSuccessMsg" 
                         x-transition.opacity.duration.300ms 
                         class="text-xs px-3.5 py-2.5 rounded-lg border flex items-center justify-between gap-2 shadow-xs"
                         :class="cartSuccessMsg ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-surface-container border-outline-variant/40 text-on-surface'"
                         style="display: none;">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]" :class="cartSuccessMsg ? 'text-emerald-600' : 'text-primary'" x-text="cartSuccessMsg ? 'check_circle' : 'info'"></span>
                            <span x-text="cartSuccessMsg || wishlistMsg"></span>
                        </div>
                        <template x-if="cartSuccessMsg">
                            <a href="<?= APP_URL ?>/keranjang" class="font-semibold underline hover:text-emerald-950 whitespace-nowrap ml-2">Lihat Keranjang &rarr;</a>
                        </template>
                    </div>
                </div>

                <!-- Trust Badges -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm pt-space-sm">
                    <div class="flex items-start gap-2.5 p-3 rounded-lg bg-surface-container-low">
                        <span class="material-symbols-outlined text-[20px] text-secondary mt-0.5">verified_user</span>
                        <div class="flex flex-col">
                            <span class="font-label-caps text-label-caps uppercase text-on-surface font-semibold">100% Autentik</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">Produk orisinal bergaransi.</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-2.5 p-3 rounded-lg bg-surface-container-low">
                        <span class="material-symbols-outlined text-[20px] text-secondary mt-0.5">local_shipping</span>
                        <div class="flex flex-col">
                            <span class="font-label-caps text-label-caps uppercase text-on-surface font-semibold">Pengiriman Aman</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">Bubble wrap + box kokoh.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimoni Section -->
    <?php if (!empty($testimoni)): ?>
    <section class="w-full max-w-[1360px] mx-auto px-gutter-mobile lg:px-margin py-space-xl">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-lg">
            <div>
                <span class="font-label-caps text-label-caps uppercase tracking-widest text-secondary font-medium">Ulasan Pembeli</span>
                <h3 class="font-headline-lg text-headline-lg font-serif text-on-surface tracking-tight">Testimoni Produk Ini</h3>
            </div>
        </div>

        <?php if ($totalReview > 0): ?>
        <div class="bg-surface-container p-space-lg rounded-xl mb-space-lg flex items-center gap-space-lg">
            <div>
                <span class="font-display-lg text-[3rem] font-serif text-primary leading-none"><?= $avgRating ?></span>
                <span class="font-label-md text-label-md text-on-surface-variant ml-1">dari 5.0</span>
            </div>
            <div class="flex items-center gap-1 text-secondary">
                <?php for ($s = 1; $s <= 5; $s++): ?>
                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' <?= $s <= round($avgRating) ? '1' : '0' ?>;"><?= $s <= round($avgRating) ? 'star' : 'star' ?></span>
                <?php endfor; ?>
            </div>
            <span class="font-body-sm text-body-sm text-on-surface-variant"><?= $totalReview ?> ulasan</span>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
            <?php foreach ($testimoni as $t): ?>
            <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-[0_2px_12px_rgba(36,32,30,0.03)] flex flex-col">
                <div class="flex items-center justify-between mb-space-sm">
                    <div class="flex items-center gap-1 text-secondary">
                        <?php for ($s = 1; $s <= 5; $s++): ?>
                            <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' <?= $s <= $t->rating ? '1' : '0' ?>;"><?= $s <= $t->rating ? 'star' : 'star' ?></span>
                        <?php endfor; ?>
                    </div>
                    <span class="font-label-sm text-[11px] text-on-surface-variant"><?= date('d M Y', strtotime($t->created_at)) ?></span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface leading-relaxed mb-3">
                    &ldquo;<?= htmlspecialchars($t->isi_testimoni) ?>&rdquo;
                </p>
                <div class="mt-auto pt-space-xs border-t border-surface-container flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full bg-primary-container text-on-primary flex items-center justify-center text-xs font-semibold">
                        <?= strtoupper(substr($t->pelanggan_nama, 0, 1)) ?>
                    </div>
                    <span class="font-label-sm text-label-sm text-on-surface font-medium"><?= htmlspecialchars($t->pelanggan_nama) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Related Products -->
    <?php if (!empty($related)): ?>
    <section class="w-full bg-surface-container-low py-space-xl">
        <div class="max-w-[1360px] mx-auto px-gutter-mobile lg:px-margin">
            <div class="mb-space-lg">
                <span class="font-label-caps text-label-caps uppercase tracking-widest text-secondary font-medium">Mungkin Anda Suka</span>
                <h3 class="font-headline-lg text-headline-lg font-serif text-on-surface tracking-tight">Produk Terkait</h3>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-space-md">
                <?php foreach ($related as $r): ?>
                <a href="<?= APP_URL ?>/katalog/detail/<?= $r->produk_id ?>" class="group bg-surface-container-lowest rounded-xl p-space-sm shadow-sm hover:shadow-md transition-all">
                    <div class="relative w-full aspect-[4/5] bg-surface-container-low rounded-lg overflow-hidden mb-space-sm">
                        <?php if ($r->gambar): ?>
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= htmlspecialchars($r->gambar) ?>" alt="">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center"><span class="material-symbols-outlined text-[36px] text-on-surface-variant/20">local_florist</span></div>
                        <?php endif; ?>
                    </div>
                    <span class="font-label-caps text-label-caps uppercase text-secondary font-medium tracking-widest"><?= htmlspecialchars($r->brand ?? '') ?></span>
                    <h4 class="font-headline-sm text-headline-sm text-on-surface font-serif group-hover:text-primary transition-colors"><?= htmlspecialchars($r->nama_parfum) ?></h4>
                    <span class="font-headline-sm text-[0.95rem] text-primary font-semibold">Rp <?= number_format($r->harga_min, 0, ',', '.') ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
</div>

<script>
function productDetail() {
    return {
        selectedIndex: 0,
        selectedVarianId: '<?= !empty($varian) ? $varian[0]->varian_id : '' ?>',
        selectedPrice: '<?= !empty($varian) ? 'Rp ' . number_format($varian[0]->harga, 0, ',', '.') : 'Rp 0' ?>',
        selectedLabel: '<?= !empty($varian) ? $varian[0]->ukuran_ml . 'ml' : '' ?>',
        selectedStok: <?= !empty($varian) ? (int)$varian[0]->stok_jumlah : 0 ?>,
        qty: 1,
        inWishlist: <?= !empty($inWishlist) ? 'true' : 'false' ?>,
        wishlistLoading: false,
        wishlistMsg: '',
        cartLoading: false,
        cartSuccessMsg: '',
        selectVariant(idx, varianId, price, label, stok) {
            this.selectedIndex = idx;
            this.selectedVarianId = varianId;
            this.selectedPrice = price;
            this.selectedLabel = label;
            this.selectedStok = stok;
            this.qty = 1;
        },
        async addToCart(e) {
            if (this.selectedStok <= 0 || this.cartLoading) return;
            this.cartLoading = true;
            try {
                const formData = new FormData();
                formData.append('varian_id', this.selectedVarianId);
                formData.append('jumlah', this.qty);

                const res = await fetch('<?= APP_URL ?>/keranjang/tambah', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    if (typeof data.cartCount !== 'undefined') {
                        window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.cartCount } }));
                    }
                    this.cartSuccessMsg = data.message || 'Produk berhasil ditambahkan ke keranjang!';
                    setTimeout(() => {
                        this.cartSuccessMsg = '';
                    }, 3500);
                } else {
                    alert(data.message || 'Gagal menambahkan ke keranjang.');
                }
            } catch (err) {
                console.error('Error addToCart:', err);
                if (e && e.target) {
                    e.target.submit();
                }
            } finally {
                this.cartLoading = false;
            }
        },
        async toggleWishlist() {
            if (this.wishlistLoading) return;
            this.wishlistLoading = true;
            try {
                const formData = new FormData();
                formData.append('produk_id', '<?= (int)$produk->produk_id ?>');
                const res = await fetch('<?= APP_URL ?>/wishlist/toggle', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json();
                if (data.require_login && data.redirect) {
                    window.location.href = data.redirect + '?redirect=' + encodeURIComponent(window.location.pathname);
                    return;
                }
                if (data.success) {
                    this.inWishlist = Boolean(data.in_wishlist);
                    this.wishlistMsg = data.message || (this.inWishlist ? 'Produk ditambahkan ke wishlist.' : 'Produk dihapus dari wishlist.');
                    if (typeof data.wishlistCount !== 'undefined') {
                        window.dispatchEvent(new CustomEvent('wishlist-updated', { detail: { count: data.wishlistCount } }));
                    }
                    setTimeout(() => {
                        this.wishlistMsg = '';
                    }, 3000);
                } else if (data.message) {
                    this.wishlistMsg = data.message;
                    setTimeout(() => {
                        this.wishlistMsg = '';
                    }, 3000);
                }
            } catch (err) {
                console.error('Gagal memperbarui wishlist:', err);
            } finally {
                this.wishlistLoading = false;
            }
        }
    };
}
</script>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
