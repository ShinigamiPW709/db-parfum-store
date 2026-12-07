<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php 
    $siteName = \App\Core\Setting::get('site_name', 'DB Parfum Store');
    $siteFavicon = \App\Core\Setting::url('favicon_url');
    $siteLogo = \App\Core\Setting::url('logo_url');

    // Initial Navbar Badge Counts
    $keranjangSession = \App\Core\Session::get('keranjang', []);
    $initialCartCount = is_array($keranjangSession) ? array_sum($keranjangSession) : 0;

    $initialWishlistCount = 0;
    if (\App\Core\Auth::checkCustomer()) {
        require_once MODEL_PATH . '/Wishlist.php';
        $navWishlistModel = new \App\Models\Wishlist();
        $initialWishlistCount = $navWishlistModel->countByPelangganId(\App\Core\Auth::customerId());
    }
    ?>
    <title><?= htmlspecialchars(($title ?? 'Parfum Store') . ' - ' . $siteName) ?></title>
    <?php if (!empty($siteFavicon)): ?>
        <link rel="icon" href="<?= htmlspecialchars($siteFavicon) ?>">
    <?php endif; ?>
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400&family=Work+Sans:wght@400;500;600&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}}</style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'primary': '#4f1122', 'on-primary': '#ffffff', 'primary-container': '#6b2737',
            'on-primary-container': '#eb8fa0', 'inverse-primary': '#ffb2be',
            'secondary': '#765930', 'on-secondary': '#ffffff', 'secondary-container': '#fed6a3',
            'on-secondary-container': '#795c32',
            'tertiary': '#2c2723', 'on-tertiary': '#ffffff', 'tertiary-container': '#433d38',
            'on-tertiary-container': '#b0a8a1',
            'surface': '#fff8f5', 'on-surface': '#1f1b19',
            'surface-variant': '#eae1dd', 'on-surface-variant': '#534345',
            'surface-container-lowest': '#ffffff', 'surface-container-low': '#fbf2ee',
            'surface-container': '#f5ece8', 'surface-container-high': '#efe6e3',
            'surface-container-highest': '#eae1dd',
            'surface-dim': '#e1d8d5', 'surface-bright': '#fff8f5', 'surface-tint': '#934656',
            'outline': '#867275', 'outline-variant': '#d8c1c3',
            'error': '#ba1a1a', 'on-error': '#ffffff',
            'error-container': '#ffdad6', 'on-error-container': '#93000a',
            'inverse-surface': '#342f2d', 'inverse-on-surface': '#f8efeb',
            'primary-fixed': '#ffd9de', 'primary-fixed-dim': '#ffb2be',
            'on-primary-fixed': '#3d0315', 'on-primary-fixed-variant': '#762f3f',
            'secondary-fixed': '#ffddb3', 'secondary-fixed-dim': '#e6c08e',
            'on-secondary-fixed': '#291800', 'on-secondary-fixed-variant': '#5c421b',
            'tertiary-fixed': '#ebe1d9', 'tertiary-fixed-dim': '#cec5bd',
            'on-tertiary-fixed': '#1f1b16', 'on-tertiary-fixed-variant': '#4c4640',
            'background': '#fff8f5', 'on-background': '#1f1b19',
          },
          borderRadius: { DEFAULT: '0.125rem', lg: '0.25rem', xl: '0.5rem', full: '0.75rem' },
          spacing: {
            'gutter-mobile': '1rem', 'space-lg': '2rem', 'space-xl': '3.5rem',
            'space-xs': '0.375rem', margin: '3rem', 'space-sm': '0.75rem',
            'space-md': '1.25rem', 'margin-mobile': '1.25rem', gutter: '1.5rem',
          },
          fontFamily: {
            'headline-lg': ['Newsreader'], 'headline-md': ['Newsreader'], 'headline-sm': ['Newsreader'],
            'display-lg': ['Newsreader'], 'display-md': ['Newsreader'],
            'display-lg-mobile': ['Newsreader'], 'display-md-mobile': ['Newsreader'],
            'title-editorial': ['Newsreader'],
            'body-lg': ['Work Sans'], 'body-md': ['Work Sans'], 'body-sm': ['Work Sans'],
            'label-caps': ['Work Sans'], 'label-md': ['Work Sans'], 'label-sm': ['Work Sans'],
          },
          fontSize: {
            'headline-lg': ['1.75rem', { lineHeight: '2.25rem', letterSpacing: '-0.01em', fontWeight: '400' }],
            'headline-md': ['1.375rem', { lineHeight: '1.75rem', letterSpacing: '0em', fontWeight: '500' }],
            'headline-sm': ['1.125rem', { lineHeight: '1.5rem', letterSpacing: '0em', fontWeight: '500' }],
            'display-lg': ['3.5rem', { lineHeight: '4rem', letterSpacing: '-0.02em', fontWeight: '400' }],
            'display-lg-mobile': ['2.25rem', { lineHeight: '2.75rem', letterSpacing: '-0.015em', fontWeight: '400' }],
            'display-md': ['2.5rem', { lineHeight: '3rem', letterSpacing: '-0.015em', fontWeight: '400' }],
            'display-md-mobile': ['1.75rem', { lineHeight: '2.25rem', letterSpacing: '-0.01em', fontWeight: '400' }],
            'title-editorial': ['1rem', { lineHeight: '1.5rem', letterSpacing: '0.02em', fontWeight: '400' }],
            'body-lg': ['1.125rem', { lineHeight: '1.75rem', letterSpacing: '-0.005em', fontWeight: '400' }],
            'body-md': ['0.9375rem', { lineHeight: '1.5rem', letterSpacing: '0em', fontWeight: '400' }],
            'body-sm': ['0.8125rem', { lineHeight: '1.25rem', letterSpacing: '0.01em', fontWeight: '400' }],
            'label-caps': ['0.6875rem', { lineHeight: '1rem', letterSpacing: '0.12em', fontWeight: '500' }],
            'label-md': ['0.875rem', { lineHeight: '1.25rem', letterSpacing: '0.01em', fontWeight: '500' }],
            'label-sm': ['0.75rem', { lineHeight: '1rem', letterSpacing: '0.02em', fontWeight: '500' }],
          },
        },
      },
    };
    </script>
    <script>
    function searchBox(initialQuery = '') {
        return {
            query: initialQuery,
            open: false,
            loading: false,
            items: [],
            debounceTimer: null,
            onInput() {
                clearTimeout(this.debounceTimer);
                const q = this.query.trim();
                if (q.length < 2) {
                    this.items = [];
                    this.open = false;
                    this.loading = false;
                    return;
                }
                this.loading = true;
                this.open = true;
                this.debounceTimer = setTimeout(() => {
                    fetch('<?= APP_URL ?>/api/search/suggest?q=' + encodeURIComponent(q))
                        .then(res => res.json())
                        .then(res => {
                            if (this.query.trim() === q) {
                                this.items = res.data || [];
                                this.loading = false;
                            }
                        })
                        .catch(() => {
                            this.loading = false;
                        });
                }, 250);
            },
            onFocus() {
                if (this.query.trim().length >= 2 && this.items.length > 0) {
                    this.open = true;
                }
            },
            close() {
                this.open = false;
            },
            clear() {
                this.query = '';
                this.items = [];
                this.open = false;
            }
        };
    }

    // Realtime Navbar Badge State & Store
    window._navBadgesState = {
        cartCount: <?= (int)$initialCartCount ?>,
        wishlistCount: <?= (int)$initialWishlistCount ?>
    };

    document.addEventListener('alpine:init', () => {
        Alpine.store('navBadges', {
            cartCount: window._navBadgesState.cartCount,
            wishlistCount: window._navBadgesState.wishlistCount,
            setCart(n) {
                this.cartCount = Math.max(0, parseInt(n, 10) || 0);
                window._navBadgesState.cartCount = this.cartCount;
            },
            setWishlist(n) {
                this.wishlistCount = Math.max(0, parseInt(n, 10) || 0);
                window._navBadgesState.wishlistCount = this.wishlistCount;
            }
        });
    });

    window.addEventListener('cart-updated', (e) => {
        const count = e.detail && typeof e.detail.count !== 'undefined' ? e.detail.count : 0;
        window._navBadgesState.cartCount = count;
        if (window.Alpine && window.Alpine.store && window.Alpine.store('navBadges')) {
            window.Alpine.store('navBadges').setCart(count);
        }
    });

    window.addEventListener('wishlist-updated', (e) => {
        const count = e.detail && typeof e.detail.count !== 'undefined' ? e.detail.count : 0;
        window._navBadgesState.wishlistCount = count;
        if (window.Alpine && window.Alpine.store && window.Alpine.store('navBadges')) {
            window.Alpine.store('navBadges').setWishlist(count);
        }
    });

    window.updateNavBadges = function(data) {
        if (!data) return;
        if (typeof data.cartCount !== 'undefined') {
            window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.cartCount } }));
        }
        if (typeof data.wishlistCount !== 'undefined') {
            window.dispatchEvent(new CustomEvent('wishlist-updated', { detail: { count: data.wishlistCount } }));
        }
    };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-surface font-body-md text-on-surface antialiased selection:bg-primary-container selection:text-on-primary">
    <!-- Fixed Header/Navbar from Stitch -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-surface/95 backdrop-blur-md border-b border-outline-variant/60 shadow-[0_1px_8px_rgba(36,32,30,0.03)]" x-data="{ mobileSearch: false, mobileNav: false }" @click.away="mobileSearch = false; mobileNav = false">
        <div class="h-20 max-w-[1360px] mx-auto px-gutter-mobile lg:px-margin flex items-center justify-between gap-gutter">
            <div class="flex items-center gap-space-md shrink-0">
                <a href="<?= APP_URL ?>" class="flex items-center gap-3 group">
                    <?php if (!empty($siteLogo)): ?>
                        <img src="<?= htmlspecialchars($siteLogo) ?>" alt="<?= htmlspecialchars($siteName) ?>" class="h-8 sm:h-9 w-auto max-w-[140px] object-contain">
                    <?php endif; ?>
                    <span class="font-headline-sm text-headline-sm text-primary font-serif tracking-tight"><?= htmlspecialchars($siteName) ?></span>
                </a>
            </div>
            <nav class="hidden lg:flex items-center gap-space-md uppercase font-label-caps text-label-caps">
                <a href="<?= APP_URL ?>/katalog" class="text-on-surface-variant hover:text-on-surface transition-colors py-space-xs">Koleksi</a>
                <a href="<?= APP_URL ?>/promo" class="text-on-surface-variant hover:text-on-surface transition-colors py-space-xs">Promo</a>
                <a href="<?= APP_URL ?>/testimoni" class="text-on-surface-variant hover:text-on-surface transition-colors py-space-xs">Testimoni</a>
                <!-- <a href="<?= APP_URL ?>/blog" class="text-on-surface-variant hover:text-on-surface transition-colors py-space-xs">Jurnal</a> -->
                <a href="<?= APP_URL ?>/tentang" class="text-on-surface-variant hover:text-on-surface transition-colors py-space-xs">Tentang</a>
                <a href="<?= APP_URL ?>/kontak" class="text-on-surface-variant hover:text-on-surface transition-colors py-space-xs">Kontak</a>
            </nav>
            <div class="flex items-center gap-space-sm sm:gap-space-md">
                <!-- Desktop Search Autocomplete -->
                <div class="relative hidden sm:block w-52 xl:w-72" x-data="searchBox('<?= htmlspecialchars($_GET['cari'] ?? ($_GET['q'] ?? '')) ?>')" @click.away="close()">
                    <form action="<?= APP_URL ?>/katalog" method="GET" class="relative">
                        <input 
                            type="text" 
                            name="cari" 
                            x-model="query"
                            @input="onInput()"
                            @focus="onFocus()"
                            @keydown.escape="close()"
                            placeholder="Cari aroma, brand..." 
                            autocomplete="off"
                            class="w-full pl-8 pr-7 py-1.5 bg-surface-container-lowest border border-outline-variant/80 rounded text-on-surface placeholder:text-on-surface-variant/70 font-body-sm text-body-sm focus:outline-none focus:border-primary-container focus:ring-1 focus:ring-primary-container transition-colors"
                        >
                        <button type="submit" class="absolute left-2 top-2 text-on-surface-variant hover:text-primary transition-colors flex items-center justify-center p-0 border-0 bg-transparent cursor-pointer" aria-label="Cari">
                            <span class="material-symbols-outlined text-[16px]">search</span>
                        </button>
                        <template x-if="query.length > 0">
                            <button type="button" @click="clear()" class="absolute right-2 top-2 text-on-surface-variant/70 hover:text-error transition-colors flex items-center justify-center p-0 border-0 bg-transparent cursor-pointer" title="Hapus pencarian">
                                <span class="material-symbols-outlined text-[14px]">close</span>
                            </button>
                        </template>
                    </form>

                    <!-- Suggestions Dropdown (Desktop) -->
                    <div 
                        x-show="open" 
                        x-cloak 
                        class="absolute right-0 top-full mt-2 w-80 xl:w-96 bg-surface-container-lowest rounded-xl shadow-2xl border border-outline-variant/50 py-1.5 z-50 overflow-hidden divide-y divide-outline-variant/20"
                    >
                        <!-- Loading Indicator -->
                        <div x-show="loading" class="px-4 py-3 flex items-center gap-2.5 text-on-surface-variant font-body-sm text-body-sm">
                            <svg class="animate-spin h-4 w-4 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span>Mencari aroma & brand...</span>
                        </div>

                        <!-- Product List -->
                        <div x-show="!loading && items.length > 0" class="max-h-80 overflow-y-auto">
                            <div class="px-3 py-1.5 bg-surface-container-low/60 font-label-caps text-[10px] uppercase tracking-wider text-on-surface-variant flex items-center justify-between">
                                <span>Rekomendasi Produk</span>
                                <span class="text-[10px] text-secondary font-medium" x-text="items.length + ' ditemukan'"></span>
                            </div>
                            <template x-for="item in items" :key="item.id">
                                <a :href="item.url" class="flex items-center gap-3 px-3 py-2.5 hover:bg-surface-container transition-colors group cursor-pointer">
                                    <div class="w-11 h-11 rounded-lg bg-surface-container flex-shrink-0 overflow-hidden border border-outline-variant/40 flex items-center justify-center">
                                        <template x-if="item.gambar">
                                            <img :src="item.gambar" :alt="item.nama" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        </template>
                                        <template x-if="!item.gambar">
                                            <span class="material-symbols-outlined text-[20px] text-on-surface-variant/40">local_florist</span>
                                        </template>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-1.5 mb-0.5">
                                            <span class="font-label-caps text-[10px] uppercase text-secondary font-medium tracking-wider truncate" x-text="item.brand"></span>
                                            <span class="text-[10px] text-on-surface-variant/40">&middot;</span>
                                            <span class="text-[10px] text-on-surface-variant truncate" x-text="item.kategori"></span>
                                        </div>
                                        <h4 class="font-headline-sm text-[13px] text-on-surface font-serif truncate group-hover:text-primary transition-colors leading-tight" x-text="item.nama"></h4>
                                        <p class="font-body-sm text-[12px] text-primary font-medium mt-0.5" x-text="'Mulai ' + item.harga_formatted"></p>
                                    </div>
                                    <span class="material-symbols-outlined text-[16px] text-on-surface-variant/40 group-hover:text-primary transition-colors">chevron_right</span>
                                </a>
                            </template>
                        </div>

                        <!-- Empty Result -->
                        <div x-show="!loading && items.length === 0 && query.trim().length >= 2" class="px-4 py-4 text-center text-on-surface-variant font-body-sm text-body-sm">
                            <span class="material-symbols-outlined text-[26px] text-on-surface-variant/40 mb-1">search_off</span>
                            <p>Tidak ada produk untuk &ldquo;<span class="text-on-surface font-medium" x-text="query"></span>&rdquo;</p>
                        </div>

                        <!-- View All Results in Catalog -->
                        <div x-show="query.trim().length >= 2" class="p-2 bg-surface-container-low/40">
                            <a :href="'<?= APP_URL ?>/katalog?cari=' + encodeURIComponent(query.trim())" class="flex items-center justify-center gap-2 w-full py-1.5 px-3 rounded-lg text-primary hover:bg-primary hover:text-on-primary font-label-caps text-[11px] uppercase tracking-wider transition-colors text-center font-medium">
                                <span>Lihat semua hasil untuk &ldquo;<span x-text="query"></span>&rdquo;</span>
                                <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Mobile Search Toggle Button -->
                <button 
                    @click="mobileSearch = !mobileSearch; if(mobileSearch) mobileNav = false" 
                    type="button" 
                    class="sm:hidden p-1.5 text-on-surface-variant hover:text-primary transition-colors flex items-center justify-center cursor-pointer" 
                    aria-label="Cari produk"
                >
                    <span class="material-symbols-outlined text-[20px]" x-text="mobileSearch ? 'close' : 'search'">search</span>
                </button>

                <!-- Wishlist with Realtime Badge -->
                <a href="<?= APP_URL ?>/wishlist" class="relative p-1.5 text-on-surface-variant hover:text-primary transition-colors flex items-center justify-center" aria-label="Wishlist">
                    <span class="material-symbols-outlined text-[20px]">favorite</span>
                    <span 
                        x-show="$store.navBadges && $store.navBadges.wishlistCount > 0" 
                        x-cloak 
                        x-text="$store.navBadges && $store.navBadges.wishlistCount > 99 ? '99+' : ($store.navBadges ? $store.navBadges.wishlistCount : '<?= $initialWishlistCount ?>')"
                        class="absolute -top-1 -right-1.5 min-w-[18px] h-[18px] px-1 bg-primary text-white text-[10px] font-bold rounded-full flex items-center justify-center ring-2 ring-surface shadow-xs transition-transform transform scale-100"
                        <?= $initialWishlistCount <= 0 ? 'style="display: none;"' : '' ?>
                    ><?= $initialWishlistCount > 99 ? '99+' : $initialWishlistCount ?></span>
                </a>

                <!-- Keranjang with Realtime Badge -->
                <a href="<?= APP_URL ?>/keranjang" class="relative p-1.5 text-on-surface-variant hover:text-primary transition-colors flex items-center justify-center" aria-label="Keranjang">
                    <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                    <span 
                        x-show="$store.navBadges && $store.navBadges.cartCount > 0" 
                        x-cloak 
                        x-text="$store.navBadges && $store.navBadges.cartCount > 99 ? '99+' : ($store.navBadges ? $store.navBadges.cartCount : '<?= $initialCartCount ?>')"
                        class="absolute -top-1 -right-1.5 min-w-[18px] h-[18px] px-1 bg-primary text-white text-[10px] font-bold rounded-full flex items-center justify-center ring-2 ring-surface shadow-xs transition-transform transform scale-100"
                        <?= $initialCartCount <= 0 ? 'style="display: none;"' : '' ?>
                    ><?= $initialCartCount > 99 ? '99+' : $initialCartCount ?></span>
                </a>
                <?php if (App\Core\Auth::checkCustomer()): ?>
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0 cursor-pointer overflow-hidden border border-outline-variant/40" title="<?= App\Core\Auth::customer()->nama ?>">
                            <?php if (!empty(App\Core\Auth::customer()->foto)): ?>
                                <img src="<?= htmlspecialchars(str_starts_with(App\Core\Auth::customer()->foto, 'http') ? App\Core\Auth::customer()->foto : APP_URL . '/' . App\Core\Auth::customer()->foto) ?>" alt="<?= htmlspecialchars(App\Core\Auth::customer()->nama) ?>" referrerpolicy="no-referrer" class="w-full h-full object-cover">
                            <?php else: ?>
                                <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                            <?php endif; ?>
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak
                             class="absolute right-0 mt-2 w-52 bg-surface-container-lowest rounded-xl shadow-lg border border-outline-variant/40 py-2 z-50">
                            <div class="px-4 py-2 border-b border-outline-variant/30 flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center overflow-hidden shrink-0 border border-outline-variant/40">
                                    <?php if (!empty(App\Core\Auth::customer()->foto)): ?>
                                        <img src="<?= htmlspecialchars(str_starts_with(App\Core\Auth::customer()->foto, 'http') ? App\Core\Auth::customer()->foto : APP_URL . '/' . App\Core\Auth::customer()->foto) ?>" alt="<?= htmlspecialchars(App\Core\Auth::customer()->nama) ?>" referrerpolicy="no-referrer" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                                    <?php endif; ?>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-label-md text-label-md text-on-surface font-medium truncate"><?= App\Core\Auth::customer()->nama ?></p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant truncate"><?= App\Core\Auth::customer()->email ?></p>
                                </div>
                            </div>
                            <a href="<?= APP_URL ?>/akun" class="flex items-center gap-2 px-4 py-2 font-body-sm text-body-sm text-on-surface hover:bg-surface-container transition-colors">
                                <span class="material-symbols-outlined text-[16px] text-on-surface-variant">settings</span> Pengaturan Akun
                            </a>
                            <a href="<?= APP_URL ?>/pesanan" class="flex items-center gap-2 px-4 py-2 font-body-sm text-body-sm text-on-surface hover:bg-surface-container transition-colors">
                                <span class="material-symbols-outlined text-[16px] text-on-surface-variant">receipt_long</span> Pesanan Saya
                            </a>
                            <a href="<?= APP_URL ?>/pengembalian" class="flex items-center gap-2 px-4 py-2 font-body-sm text-body-sm text-on-surface hover:bg-surface-container transition-colors">
                                <span class="material-symbols-outlined text-[16px] text-on-surface-variant">assignment_return</span> Pengembalian Barang
                            </a>
                            <div class="border-t border-outline-variant/30 mt-1 pt-1">
                                <a href="<?= APP_URL ?>/logout" class="flex items-center gap-2 px-4 py-2 font-body-sm text-body-sm text-error hover:bg-error-container/30 transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">logout</span> Keluar
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= APP_URL ?>/login" class="flex items-center gap-1.5 px-3 py-1.5 bg-primary-container text-on-primary rounded-full font-label-caps text-label-caps uppercase tracking-wider hover:bg-primary transition-colors shrink-0">
                        <span class="material-symbols-outlined text-[16px]">login</span> Masuk
                    </a>
                <?php endif; ?>

                <!-- Mobile Navigation Toggle Button -->
                <button 
                    @click="mobileNav = !mobileNav; if(mobileNav) mobileSearch = false" 
                    type="button" 
                    class="lg:hidden p-1.5 text-on-surface-variant hover:text-primary transition-colors flex items-center justify-center cursor-pointer ml-0.5" 
                    aria-label="Menu navigasi"
                >
                    <span class="material-symbols-outlined text-[22px]" x-text="mobileNav ? 'close' : 'menu'">menu</span>
                </button>
            </div>
        </div>

        <!-- Mobile Search Dropdown Bar with Autocomplete -->
        <div 
            x-show="mobileSearch" 
            x-cloak 
            class="sm:hidden border-t border-outline-variant/40 bg-surface/98 backdrop-blur-md px-4 py-3 shadow-md relative"
            x-data="searchBox('<?= htmlspecialchars($_GET['cari'] ?? ($_GET['q'] ?? '')) ?>')"
            @click.away="close()"
        >
            <form action="<?= APP_URL ?>/katalog" method="GET" class="relative flex items-center">
                <input 
                    type="text" 
                    name="cari" 
                    x-model="query"
                    @input="onInput()"
                    @focus="onFocus()"
                    @keydown.escape="close()"
                    placeholder="Cari aroma, brand, kategori..." 
                    autocomplete="off"
                    class="w-full pl-9 pr-9 py-2 bg-surface-container-lowest border border-outline-variant/80 rounded-lg text-on-surface placeholder:text-on-surface-variant/70 font-body-sm text-body-sm focus:outline-none focus:border-primary-container focus:ring-1 focus:ring-primary-container transition-colors"
                >
                <button type="submit" class="absolute left-2.5 top-2.5 text-on-surface-variant hover:text-primary transition-colors flex items-center justify-center p-0 border-0 bg-transparent cursor-pointer" aria-label="Cari">
                    <span class="material-symbols-outlined text-[18px]">search</span>
                </button>
                <template x-if="query.length > 0">
                    <button type="button" @click="clear()" class="absolute right-2.5 top-2.5 text-on-surface-variant/70 hover:text-error transition-colors flex items-center justify-center p-0 border-0 bg-transparent cursor-pointer" title="Hapus">
                        <span class="material-symbols-outlined text-[16px]">close</span>
                    </button>
                </template>
            </form>

            <!-- Suggestions Dropdown (Mobile) -->
            <div 
                x-show="open" 
                x-cloak 
                class="mt-2 w-full bg-surface-container-lowest rounded-xl shadow-xl border border-outline-variant/50 py-1.5 overflow-hidden divide-y divide-outline-variant/20 max-h-96 overflow-y-auto"
            >
                <!-- Loading Indicator -->
                <div x-show="loading" class="px-4 py-3 flex items-center gap-2.5 text-on-surface-variant font-body-sm text-body-sm">
                    <svg class="animate-spin h-4 w-4 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>Mencari wewangian...</span>
                </div>

                <!-- Product List -->
                <div x-show="!loading && items.length > 0">
                    <div class="px-3 py-1.5 bg-surface-container-low/60 font-label-caps text-[10px] uppercase tracking-wider text-on-surface-variant flex items-center justify-between">
                        <span>Rekomendasi Produk</span>
                        <span class="text-[10px] text-secondary font-medium" x-text="items.length + ' ditemukan'"></span>
                    </div>
                    <template x-for="item in items" :key="item.id">
                        <a :href="item.url" class="flex items-center gap-3 px-3 py-2.5 hover:bg-surface-container transition-colors group">
                            <div class="w-10 h-10 rounded-lg bg-surface-container flex-shrink-0 overflow-hidden border border-outline-variant/40 flex items-center justify-center">
                                <template x-if="item.gambar">
                                    <img :src="item.gambar" :alt="item.nama" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!item.gambar">
                                    <span class="material-symbols-outlined text-[18px] text-on-surface-variant/40">local_florist</span>
                                </template>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-1.5 mb-0.5">
                                    <span class="font-label-caps text-[10px] uppercase text-secondary font-medium tracking-wider truncate" x-text="item.brand"></span>
                                    <span class="text-[10px] text-on-surface-variant/40">&middot;</span>
                                    <span class="text-[10px] text-on-surface-variant truncate" x-text="item.kategori"></span>
                                </div>
                                <h4 class="font-headline-sm text-[13px] text-on-surface font-serif truncate leading-tight" x-text="item.nama"></h4>
                                <p class="font-body-sm text-[11px] text-primary font-medium mt-0.5" x-text="'Mulai ' + item.harga_formatted"></p>
                            </div>
                            <span class="material-symbols-outlined text-[16px] text-on-surface-variant/40">chevron_right</span>
                        </a>
                    </template>
                </div>

                <!-- Empty Result -->
                <div x-show="!loading && items.length === 0 && query.trim().length >= 2" class="px-4 py-4 text-center text-on-surface-variant font-body-sm text-body-sm">
                    <span class="material-symbols-outlined text-[24px] text-on-surface-variant/40 mb-1">search_off</span>
                    <p>Tidak ada produk untuk &ldquo;<span class="text-on-surface font-medium" x-text="query"></span>&rdquo;</p>
                </div>

                <!-- View All Results in Catalog -->
                <div x-show="query.trim().length >= 2" class="p-2 bg-surface-container-low/40">
                    <a :href="'<?= APP_URL ?>/katalog?cari=' + encodeURIComponent(query.trim())" class="flex items-center justify-center gap-2 w-full py-2 px-3 rounded-lg text-primary hover:bg-primary hover:text-on-primary font-label-caps text-[11px] uppercase tracking-wider transition-colors text-center font-medium">
                        <span>Lihat semua hasil untuk &ldquo;<span x-text="query"></span>&rdquo;</span>
                        <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu Dropdown -->
        <div x-show="mobileNav" x-cloak class="lg:hidden border-t border-outline-variant/40 bg-surface/98 backdrop-blur-md px-6 py-4 shadow-lg flex flex-col gap-3 font-label-caps text-label-caps uppercase tracking-wider">
            <a href="<?= APP_URL ?>/katalog" class="text-on-surface-variant hover:text-primary py-2 transition-colors border-b border-outline-variant/20 flex items-center justify-between">
                <span>Koleksi Parfum</span>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            </a>
            <a href="<?= APP_URL ?>/promo" class="text-on-surface-variant hover:text-primary py-2 transition-colors border-b border-outline-variant/20 flex items-center justify-between">
                <span>Promo Spesial</span>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            </a>
            <a href="<?= APP_URL ?>/testimoni" class="text-on-surface-variant hover:text-primary py-2 transition-colors border-b border-outline-variant/20 flex items-center justify-between">
                <span>Testimoni Pelanggan</span>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            </a>
            <a href="<?= APP_URL ?>/tentang" class="text-on-surface-variant hover:text-primary py-2 transition-colors border-b border-outline-variant/20 flex items-center justify-between">
                <span>Tentang <?= htmlspecialchars($siteName) ?></span>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            </a>
            <a href="<?= APP_URL ?>/kontak" class="text-on-surface-variant hover:text-primary py-2 transition-colors flex items-center justify-between">
                <span>Hubungi Kami</span>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            </a>
        </div>
    </header>

    <main class="w-full pt-20 bg-surface min-h-[calc(100vh-80px)]">
    <?php if (App\Core\Session::hasFlash('success')): ?>
        <div class="max-w-[1360px] mx-auto px-gutter-mobile lg:px-margin mt-4">
            <div class="bg-primary-fixed/30 border border-primary-fixed-dim/50 text-primary px-4 py-3 rounded font-body-sm text-body-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                <?= App\Core\Session::getFlash('success') ?>
            </div>
        </div>
    <?php endif; ?>
    <?php if (App\Core\Session::hasFlash('error')): ?>
        <div class="max-w-[1360px] mx-auto px-gutter-mobile lg:px-margin mt-4">
            <div class="bg-error-container/40 border border-error/20 text-on-error-container px-4 py-3 rounded font-body-sm text-body-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">error</span>
                <?= App\Core\Session::getFlash('error') ?>
            </div>
        </div>
    <?php endif; ?>
