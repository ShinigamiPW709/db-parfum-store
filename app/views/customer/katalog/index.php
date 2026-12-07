<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<div class="flex flex-col w-full">
    <!-- Breadcrumb -->
    <section class="w-full bg-surface-container-low px-gutter-mobile lg:px-margin py-space-lg">
        <div class="max-w-[1360px] mx-auto">
            <nav class="flex items-center gap-2 mb-space-sm font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest">
                <a class="hover:text-primary transition-colors" href="<?= APP_URL ?>">Beranda</a>
                <span class="text-outline-variant">/</span>
                <span class="text-primary font-semibold">Katalog Produk</span>
            </nav>
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md">
                <div class="max-w-3xl">
                    <span class="inline-block font-label-caps text-label-caps text-secondary uppercase tracking-[0.2em] mb-space-xs">Koleksi Wewangian Terpilih</span>
                    <h1 class="font-display-md text-display-md-mobile lg:text-display-md text-on-surface font-serif tracking-tight leading-tight">Katalog Parfum</h1>
                    <p class="mt-space-xs font-body-md text-body-md text-on-surface-variant leading-relaxed">
                        Temukan parfum terbaik dari brand lokal Indonesia. Semua produk 100% autentik.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Catalog Content -->
    <section class="w-full px-gutter-mobile lg:px-margin py-space-lg lg:py-space-xl">
        <div class="max-w-[1360px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-space-lg lg:gap-space-xl items-start">

            <!-- LEFT SIDEBAR FILTER -->
            <aside class="lg:col-span-3 space-y-space-md bg-surface-container-low p-space-md rounded-xl shadow-sm">
                <style>
                .filter-btn-chip {
                    background-color: #ffffff !important;
                    color: #1f1b19 !important;
                    border: 1px solid #efe6e3 !important;
                    transition: all 0.15s ease-in-out;
                }
                .filter-btn-chip:hover {
                    background-color: #fbf2ee !important;
                    border-color: #d8c1c3 !important;
                }
                .filter-btn-chip.is-active {
                    background-color: #4f1122 !important;
                    color: #ffffff !important;
                    border-color: #4f1122 !important;
                    box-shadow: 0 2px 8px rgba(79, 17, 34, 0.25) !important;
                }
                .filter-btn-chip.is-active * {
                    color: #ffffff !important;
                }
                .filter-btn-chip.is-active .badge-count {
                    color: rgba(255, 255, 255, 0.82) !important;
                }
                </style>
                <div class="flex items-center justify-between pb-space-xs">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px] text-primary">tune</span>
                        <h2 class="font-headline-sm text-headline-sm text-on-surface font-serif">Filter</h2>
                    </div>
                    <a href="<?= APP_URL ?>/katalog" class="font-label-caps text-label-caps uppercase text-secondary hover:text-primary transition-colors tracking-widest">Reset</a>
                </div>

                <form method="GET" action="<?= APP_URL ?>/katalog" x-data="{ 
                    selectedBrand: '<?= htmlspecialchars($filters['brand'] ?? '') ?>',
                    selectedGender: '<?= htmlspecialchars($filters['gender'] ?? '') ?>',
                    selectedKemasan: '<?= htmlspecialchars($filters['kemasan'] ?? '') ?>'
                }">
                    <!-- Brand Filter -->
                    <div class="pt-space-xs">
                        <div class="flex items-center justify-between mb-space-xs">
                            <h3 class="font-label-caps text-label-caps uppercase text-on-surface-variant tracking-widest font-semibold">Brand</h3>
                            <button type="button" x-show="selectedBrand" @click="selectedBrand = ''" class="text-[11px] text-primary hover:underline font-label-sm" style="display: none;">Reset</button>
                        </div>
                        <input type="hidden" name="brand" :value="selectedBrand">
                        <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1 font-body-sm text-body-sm text-on-surface">
                            <?php foreach ($brands as $b): ?>
                            <?php $isBrandActive = ($filters['brand'] ?? '') === $b->brand; ?>
                            <button type="button" 
                                    @click="selectedBrand = (selectedBrand === '<?= htmlspecialchars($b->brand) ?>' ? '' : '<?= htmlspecialchars($b->brand) ?>')"
                                    class="filter-btn-chip w-full px-3.5 py-2.5 rounded-xl flex items-center justify-between text-left cursor-pointer select-none text-sm font-medium shadow-sm <?= $isBrandActive ? 'is-active' : '' ?>"
                                    :class="{ 'is-active': selectedBrand === '<?= htmlspecialchars($b->brand) ?>' }">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px]" 
                                          x-show="selectedBrand === '<?= htmlspecialchars($b->brand) ?>'" 
                                          <?= $isBrandActive ? '' : 'style="display: none;"' ?>>check</span>
                                    <span><?= htmlspecialchars($b->brand) ?></span>
                                </div>
                                <span class="badge-count text-[11px] text-on-surface-variant font-label-sm">(<?= $b->total ?>)</span>
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Gender Filter -->
                    <?php if (!empty($genders)): ?>
                    <div class="pt-space-xs">
                        <div class="flex items-center justify-between mb-space-xs">
                            <h3 class="font-label-caps text-label-caps uppercase text-on-surface-variant tracking-widest font-semibold">Gender</h3>
                            <button type="button" x-show="selectedGender" @click="selectedGender = ''" class="text-[11px] text-primary hover:underline font-label-sm" style="display: none;">Reset</button>
                        </div>
                        <input type="hidden" name="gender" :value="selectedGender">
                        <div class="grid grid-cols-1 gap-1.5 font-label-sm text-label-sm">
                            <?php foreach ($genders as $g): ?>
                            <?php $isGenderActive = ($filters['gender'] ?? '') === $g->nama_kategori; ?>
                            <button type="button" 
                                    @click="selectedGender = (selectedGender === '<?= htmlspecialchars($g->nama_kategori) ?>' ? '' : '<?= htmlspecialchars($g->nama_kategori) ?>')"
                                    class="filter-btn-chip w-full px-3.5 py-2.5 rounded-xl flex items-center justify-between text-left cursor-pointer select-none text-sm font-medium shadow-sm <?= $isGenderActive ? 'is-active' : '' ?>"
                                    :class="{ 'is-active': selectedGender === '<?= htmlspecialchars($g->nama_kategori) ?>' }">
                                <span><?= htmlspecialchars($g->nama_kategori) ?></span>
                                <span class="material-symbols-outlined text-[18px]" 
                                      x-show="selectedGender === '<?= htmlspecialchars($g->nama_kategori) ?>'" 
                                      <?= $isGenderActive ? '' : 'style="display: none;"' ?>>check</span>
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Kemasan Filter (Decant & Original) -->
                    <?php if (!empty($kemasanList)): ?>
                    <div class="pt-space-xs">
                        <div class="flex items-center justify-between mb-space-xs">
                            <h3 class="font-label-caps text-label-caps uppercase text-on-surface-variant tracking-widest font-semibold">Kemasan</h3>
                            <button type="button" x-show="selectedKemasan" @click="selectedKemasan = ''" class="text-[11px] text-primary hover:underline font-label-sm" style="display: none;">Reset</button>
                        </div>
                        <input type="hidden" name="kemasan" :value="selectedKemasan">
                        <div class="grid grid-cols-2 gap-2 font-label-sm text-label-sm">
                            <?php foreach ($kemasanList as $k): ?>
                            <?php $isKemasanActive = ($filters['kemasan'] ?? '') === $k->nama_kategori; ?>
                            <button type="button" 
                                    @click="selectedKemasan = (selectedKemasan === '<?= htmlspecialchars($k->nama_kategori) ?>' ? '' : '<?= htmlspecialchars($k->nama_kategori) ?>')"
                                    class="filter-btn-chip px-3.5 py-2.5 rounded-xl flex items-center justify-between text-left cursor-pointer select-none text-sm font-medium shadow-sm <?= $isKemasanActive ? 'is-active' : '' ?>"
                                    :class="{ 'is-active': selectedKemasan === '<?= htmlspecialchars($k->nama_kategori) ?>' }">
                                <span><?= htmlspecialchars($k->nama_kategori) ?></span>
                                <span class="material-symbols-outlined text-[18px]" 
                                      x-show="selectedKemasan === '<?= htmlspecialchars($k->nama_kategori) ?>'" 
                                      <?= $isKemasanActive ? '' : 'style="display: none;"' ?>>check</span>
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Price Range -->
                    <div class="pt-space-xs">
                        <h3 class="font-label-caps text-label-caps uppercase text-on-surface-variant tracking-widest font-semibold mb-space-xs">Rentang Harga</h3>
                        <div class="grid grid-cols-2 gap-2 mb-2 font-body-sm text-[12px]">
                            <div class="bg-surface-container-lowest p-2 rounded shadow-sm border border-transparent focus-within:border-primary/40">
                                <span class="block text-[10px] text-on-surface-variant uppercase font-label-caps">Min (Rp)</span>
                                <input type="number" name="harga_min" value="<?= $filters['harga_min'] ?: '' ?>" placeholder="0" class="w-full bg-transparent text-on-surface text-sm font-medium focus:outline-none">
                            </div>
                            <div class="bg-surface-container-lowest p-2 rounded shadow-sm border border-transparent focus-within:border-primary/40">
                                <span class="block text-[10px] text-on-surface-variant uppercase font-label-caps">Max (Rp)</span>
                                <input type="number" name="harga_max" value="<?= $filters['harga_max'] ?: '' ?>" placeholder="Max" class="w-full bg-transparent text-on-surface text-sm font-medium focus:outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Sort -->
                    <input type="hidden" name="cari" value="<?= htmlspecialchars($filters['cari'] ?? '') ?>">
                    <input type="hidden" name="sort" value="<?= htmlspecialchars($filters['sort'] ?? 'terbaru') ?>">

                    <div class="mt-space-sm space-y-2">
                        <button type="submit" class="w-full py-2.5 bg-primary text-white font-label-caps text-label-caps uppercase tracking-wider rounded-lg shadow-sm hover:opacity-90 active:scale-[0.99] transition-all font-semibold">Terapkan Filter</button>
                    </div>
                </form>
            </aside>

            <!-- RIGHT PRODUCT CATALOG -->
            <main class="lg:col-span-9 space-y-space-md">
                <!-- Controls Toolbar -->
                <div class="bg-surface-container-lowest p-space-sm lg:p-space-md rounded-xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
                    <div class="flex items-center gap-3">
                        <span class="font-headline-sm text-headline-sm text-on-surface font-serif">Koleksi</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">
                            <?= $totalProduk ?> Produk
                        </span>
                    </div>
                    <div class="flex items-center gap-3 self-end sm:self-auto">
                        <div class="flex items-center gap-2">
                            <span class="font-label-caps text-label-caps uppercase text-on-surface-variant">Urutan:</span>
                            <select onchange="updateSort(this.value)" class="bg-surface-container px-3 py-1.5 rounded font-body-sm text-body-sm text-on-surface focus:outline-none cursor-pointer">
                                <option value="terbaru" <?= ($filters['sort'] ?? '') === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                                <option value="harga_asc" <?= ($filters['sort'] ?? '') === 'harga_asc' ? 'selected' : '' ?>>Harga: Rendah ke Tinggi</option>
                                <option value="harga_desc" <?= ($filters['sort'] ?? '') === 'harga_desc' ? 'selected' : '' ?>>Harga: Tinggi ke Rendah</option>
                                <option value="nama" <?= ($filters['sort'] ?? '') === 'nama' ? 'selected' : '' ?>>Nama A-Z</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Search Results Note -->
                <?php if (!empty($filters['cari'])): ?>
                <div class="bg-surface-container-lowest p-space-sm rounded-xl shadow-sm font-body-sm text-body-sm text-on-surface-variant flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px]">search</span>
                    Hasil pencarian untuk: <strong class="text-on-surface">&ldquo;<?= htmlspecialchars($filters['cari']) ?>&rdquo;</strong>
                    <a href="<?= APP_URL ?>/katalog" class="text-primary hover:underline ml-2">× Hapus</a>
                </div>
                <?php endif; ?>

                <!-- Active Filters Badges -->
                <?php 
                $hasActiveFilters = !empty($filters['brand']) || !empty($filters['gender']) || !empty($filters['kemasan']) || !empty($filters['harga_min']) || !empty($filters['harga_max']);
                ?>
                <?php if ($hasActiveFilters): ?>
                <div class="bg-surface-container-lowest p-3 rounded-xl shadow-sm flex flex-wrap items-center gap-2 font-body-sm text-body-sm">
                    <span class="text-xs text-on-surface-variant uppercase tracking-wider font-semibold font-label-caps mr-1">Filter Aktif:</span>
                    <?php if (!empty($filters['brand'])): ?>
                        <?php 
                        $filterParams = $filters;
                        unset($filterParams['brand']);
                        $urlNoBrand = APP_URL . '/katalog' . (!empty(array_filter($filterParams)) ? '?' . http_build_query(array_filter($filterParams)) : '');
                        ?>
                        <a href="<?= $urlNoBrand ?>" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-xs text-primary font-medium hover:bg-primary hover:text-white transition-colors" title="Hapus filter brand">
                            Brand: <?= htmlspecialchars($filters['brand']) ?>
                            <span class="material-symbols-outlined text-[14px]">close</span>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($filters['gender'])): ?>
                        <?php 
                        $filterParams = $filters;
                        unset($filterParams['gender']);
                        $urlNoGender = APP_URL . '/katalog' . (!empty(array_filter($filterParams)) ? '?' . http_build_query(array_filter($filterParams)) : '');
                        ?>
                        <a href="<?= $urlNoGender ?>" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-xs text-primary font-medium hover:bg-primary hover:text-white transition-colors" title="Hapus filter gender">
                            Gender: <?= htmlspecialchars($filters['gender']) ?>
                            <span class="material-symbols-outlined text-[14px]">close</span>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($filters['kemasan'])): ?>
                        <?php 
                        $filterParams = $filters;
                        unset($filterParams['kemasan']);
                        $urlNoKemasan = APP_URL . '/katalog' . (!empty(array_filter($filterParams)) ? '?' . http_build_query(array_filter($filterParams)) : '');
                        ?>
                        <a href="<?= $urlNoKemasan ?>" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-xs text-primary font-medium hover:bg-primary hover:text-white transition-colors" title="Hapus filter kemasan">
                            Kemasan: <?= htmlspecialchars($filters['kemasan']) ?>
                            <span class="material-symbols-outlined text-[14px]">close</span>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($filters['harga_min']) || !empty($filters['harga_max'])): ?>
                        <?php 
                        $filterParams = $filters;
                        unset($filterParams['harga_min'], $filterParams['harga_max']);
                        $urlNoHarga = APP_URL . '/katalog' . (!empty(array_filter($filterParams)) ? '?' . http_build_query(array_filter($filterParams)) : '');
                        ?>
                        <a href="<?= $urlNoHarga ?>" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-xs text-primary font-medium hover:bg-primary hover:text-white transition-colors" title="Hapus filter harga">
                            Harga: <?= ($filters['harga_min'] ? 'Rp ' . number_format($filters['harga_min'], 0, ',', '.') : '0') ?> - <?= ($filters['harga_max'] ? 'Rp ' . number_format($filters['harga_max'], 0, ',', '.') : 'Max') ?>
                            <span class="material-symbols-outlined text-[14px]">close</span>
                        </a>
                    <?php endif; ?>
                    <a href="<?= APP_URL ?>/katalog" class="text-xs text-secondary hover:text-primary underline ml-auto font-medium">Reset Semua</a>
                </div>
                <?php endif; ?>

                <!-- Product Grid -->
                <?php if (empty($produkList)): ?>
                <div class="bg-surface-container-lowest p-12 rounded-xl shadow-sm text-center">
                    <span class="material-symbols-outlined text-[48px] text-on-surface-variant/40 mb-4">search_off</span>
                    <p class="font-body-md text-body-md text-on-surface-variant">Tidak ada produk yang ditemukan.</p>
                    <a href="<?= APP_URL ?>/katalog" class="inline-block mt-4 text-primary font-label-md text-label-md hover:underline">Lihat semua koleksi</a>
                </div>
                <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-space-md">
                    <?php foreach ($produkList as $p): ?>
                    <article class="group bg-surface-container-lowest rounded-xl p-space-sm flex flex-col justify-between shadow-sm hover:shadow-md transition-all duration-300 relative">
                        <a href="<?= APP_URL ?>/katalog/detail/<?= $p->produk_id ?>" class="block">
                            <div class="relative w-full aspect-[4/5] bg-surface-container-low rounded-lg overflow-hidden flex items-center justify-center mb-space-sm">
                                <?php if ($p->gambar): ?>
                                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= htmlspecialchars($p->gambar) ?>" alt="<?= htmlspecialchars($p->nama_parfum) ?>">
                                <?php else: ?>
                                    <div class="w-full h-full bg-surface-container flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[48px] text-on-surface-variant/30">local_florist</span>
                                    </div>
                                <?php endif; ?>
                                <?php
                                $cardBadges = array_values(array_filter(
                                    $p->kategori_list ?? [],
                                    fn($k) => $k->jenis !== 'brand'
                                ));
                                ?>
                                <div class="absolute top-2.5 left-2.5 right-2.5 flex flex-wrap gap-1 pointer-events-none">
                                    <?php if (!empty($cardBadges)): ?>
                                        <?php foreach ($cardBadges as $cb): ?>
                                            <span class="bg-surface/90 backdrop-blur-md px-2 py-0.5 rounded font-label-caps text-[10px] uppercase tracking-wider text-on-surface shadow-sm">
                                                <?= htmlspecialchars($cb->nama_kategori) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="bg-surface/90 backdrop-blur-md px-2 py-0.5 rounded font-label-caps text-[10px] uppercase tracking-wider text-on-surface shadow-sm">
                                            <?= htmlspecialchars($p->nama_kategori ?? 'Parfum') ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                        <div class="flex flex-col flex-grow">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-label-caps text-label-caps uppercase text-secondary font-medium tracking-widest"><?= htmlspecialchars($p->brand) ?></span>
                            </div>
                            <a href="<?= APP_URL ?>/katalog/detail/<?= $p->produk_id ?>">
                                <h3 class="font-headline-sm text-headline-sm text-on-surface font-serif group-hover:text-primary transition-colors mb-1">
                                    <?= htmlspecialchars($p->nama_parfum) ?>
                                </h3>
                            </a>
                            <div class="mt-auto pt-space-xs flex flex-col gap-2">
                                <div class="flex items-baseline justify-between">
                                    <span class="font-label-sm text-[11px] text-on-surface-variant">Mulai dari (<?= $p->ukuran_terkecil ?>ml):</span>
                                    <span class="font-headline-sm text-[1.05rem] text-primary font-semibold">Rp <?= number_format($p->harga_min, 0, ',', '.') ?></span>
                                </div>
                                <?php if ($p->harga_max > $p->harga_min): ?>
                                <div class="flex items-center justify-between text-[11px] text-on-surface-variant font-label-sm mb-1">
                                    <span>Harga tertinggi:</span>
                                    <span>Rp <?= number_format($p->harga_max, 0, ',', '.') ?></span>
                                </div>
                                <?php endif; ?>
                                <a href="<?= APP_URL ?>/katalog/detail/<?= $p->produk_id ?>" class="w-full py-2 bg-surface-container hover:bg-primary hover:text-on-primary text-primary font-label-caps text-label-caps uppercase tracking-wider rounded transition-colors shadow-sm text-center block">
                                    Pilih Varian / Detail
                                </a>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </main>
        </div>
    </section>
</div>

<script>
function updateSort(val) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', val);
    window.location.href = url.toString();
}
</script>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
