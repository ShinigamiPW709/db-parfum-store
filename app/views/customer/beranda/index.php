<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<!-- Hero Section -->
<section class="max-w-[1360px] mx-auto px-4 lg:px-8 py-12 lg:py-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <!-- Left content -->
        <div class="col-span-1 lg:col-span-6 space-y-6">
            <span class="inline-block bg-[#6B2737]/10 text-[#4f1122] px-3 py-1 rounded-full text-sm font-medium tracking-wide">
                Koleksi Spesial 2026
            </span>
            <h1 class="text-4xl lg:text-6xl font-serif text-gray-900 leading-tight">
                Temukan Aroma<br/>Karakter Anda
            </h1>
            <p class="text-lg text-gray-600 font-sans max-w-lg">
                Eksplorasi koleksi parfum original dengan ketahanan terbaik. Hadirkan keharuman mewah untuk setiap momen istimewa Anda.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 pt-4">
                <a href="<?= APP_URL ?>/katalog" class="inline-flex justify-center items-center px-8 py-3 bg-[#4f1122] text-white rounded-md font-medium hover:bg-[#6B2737] transition-colors">
                    Belanja Sekarang
                </a>
                <a href="<?= APP_URL ?>/katalog?kemasan=Decant" class="inline-flex justify-center items-center px-8 py-3 bg-white text-[#4f1122] border border-[#4f1122] rounded-md font-medium hover:bg-gray-50 transition-colors">
                    Jelajahi Decant
                </a>
            </div>
            <!-- Trust Badges -->
            <div class="flex items-center gap-6 pt-8 border-t border-gray-200">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#765930]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm text-gray-600">100% Original</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#765930]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm text-gray-600">Tahan Lama</span>
                </div>
            </div>
        </div>
        
        <!-- Right Image -->
        <div class="col-span-1 lg:col-span-6 relative h-[400px] lg:h-[600px] rounded-2xl overflow-hidden">
            <img src="https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&q=80&w=1000" alt="Koleksi Parfum" class="w-full h-full object-cover" />
        </div>
    </div>
</section>

<!-- Produk Terlaris -->
<section class="max-w-[1360px] mx-auto px-4 lg:px-8 py-12">
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-3xl font-serif text-gray-900 mb-2">Produk Terlaris</h2>
            <p class="text-gray-600">Pilihan favorit pelanggan kami bulan ini</p>
        </div>
        <a href="<?= APP_URL ?>/katalog" class="hidden sm:inline-block text-[#4f1122] font-medium hover:underline">
            Lihat Semua &rarr;
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6">
        <?php foreach ($produkTerlaris as $produk): ?>
            <a href="<?= APP_URL ?>/katalog/detail/<?= $produk->produk_id ?>" class="group block bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition-all">
                <div class="aspect-square bg-gray-50 overflow-hidden">
                    <?php if (!empty($produk->gambar)): ?>
                        <img src="<?= htmlspecialchars($produk->gambar) ?>" alt="<?= htmlspecialchars($produk->nama_parfum) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-gray-400">No Image</div>
                    <?php endif; ?>
                </div>
                <div class="p-4 lg:p-5">
                    <p class="text-xs text-[#765930] font-medium tracking-wider uppercase mb-1"><?= htmlspecialchars($produk->brand) ?></p>
                    <h3 class="text-gray-900 font-medium mb-2 truncate"><?= htmlspecialchars($produk->nama_parfum) ?></h3>
                    <p class="text-sm text-gray-500 mb-1">Mulai dari</p>
                    <p class="text-[#4f1122] font-semibold">Rp <?= number_format($produk->harga_mulai, 0, ',', '.') ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
    
    <div class="mt-8 text-center sm:hidden">
        <a href="<?= APP_URL ?>/katalog" class="inline-block px-6 py-2 border border-[#4f1122] text-[#4f1122] rounded-md font-medium">
            Lihat Semua Produk
        </a>
    </div>
</section>

<!-- Kategori Section -->
<section class="max-w-[1360px] mx-auto px-4 lg:px-8 py-12 bg-[#fff8f5] rounded-3xl mb-12">
    <h2 class="text-3xl font-serif text-gray-900 mb-8 text-center">Jelajahi Kategori</h2>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 lg:gap-6">
        <?php foreach ($kategori as $kat): ?>
            <a href="<?= APP_URL ?>/katalog?kategori=<?= $kat->kategori_id ?>" class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow text-center">
                <span class="inline-block text-[10px] font-semibold uppercase tracking-widest text-[#765930] mb-1"><?= htmlspecialchars($kat->jenis ?? '') ?></span>
                <h3 class="font-serif text-xl text-gray-900 mb-2"><?= htmlspecialchars($kat->nama_kategori) ?></h3>
                <p class="text-sm text-gray-500"><?= $kat->total_produk ?> Produk</p>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Testimoni Section -->
<?php if (!empty($testimoni)): ?>
<section class="max-w-[1360px] mx-auto px-4 lg:px-8 py-12">
    <h2 class="text-3xl font-serif text-gray-900 mb-8 text-center">Apa Kata Mereka</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($testimoni as $testi): ?>
            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                <div class="flex text-yellow-400 mb-4">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <svg class="w-5 h-5 <?= $i < $testi->rating ? 'text-yellow-400' : 'text-gray-300' ?>" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                    <?php endfor; ?>
                </div>
                <p class="text-gray-600 mb-4 text-sm line-clamp-4">"<?= htmlspecialchars($testi->isi_testimoni) ?>"</p>
                <div class="mt-auto">
                    <p class="font-medium text-gray-900 text-sm"><?= htmlspecialchars($testi->pelanggan_nama) ?></p>
                    <p class="text-xs text-gray-500 mt-1"><?= htmlspecialchars($testi->nama_parfum) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Blog Section -->
<?php if (!empty($blogTerbaru)): ?>
<section class="max-w-[1360px] mx-auto px-4 lg:px-8 py-12">
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-3xl font-serif text-gray-900 mb-2">Jurnal DBStoreParfum</h2>
            <p class="text-gray-600">Tips, panduan, dan cerita seputar dunia parfum</p>
        </div>
        <a href="<?= APP_URL ?>/blog" class="hidden sm:inline-block text-[#4f1122] font-medium hover:underline">
            Lihat Semua Artikel &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($blogTerbaru as $blog): ?>
            <article class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                <a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($blog->slug) ?>" class="block aspect-[16/10] bg-gray-100 overflow-hidden">
                    <?php if (!empty($blog->gambar)): ?>
                        <img src="<?= htmlspecialchars($blog->gambar) ?>" alt="<?= htmlspecialchars($blog->judul) ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" />
                    <?php endif; ?>
                </a>
                <div class="p-6">
                    <p class="text-xs text-gray-500 mb-3"><?= date('d M Y', strtotime($blog->created_at)) ?></p>
                    <h3 class="font-serif text-xl text-gray-900 mb-3 line-clamp-2">
                        <a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($blog->slug) ?>" class="hover:text-[#4f1122]">
                            <?= htmlspecialchars($blog->judul) ?>
                        </a>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        <?= htmlspecialchars(strip_tags($blog->ringkasan)) ?>...
                    </p>
                    <a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($blog->slug) ?>" class="text-[#4f1122] text-sm font-medium hover:underline">
                        Baca Selengkapnya
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- CTA Banner -->
<section class="max-w-[1360px] mx-auto px-4 lg:px-8 py-16 mb-12">
    <div class="bg-[#4f1122] rounded-3xl p-8 lg:p-16 text-center text-white">
        <h2 class="text-3xl lg:text-4xl font-serif mb-4">Siap Menemukan Aroma Khas Anda?</h2>
        <p class="text-[#fff8f5]/80 text-lg max-w-2xl mx-auto mb-8 font-sans">
            Eksplorasi seluruh koleksi parfum dan decant kami. Dapatkan penawaran menarik khusus untuk pelanggan baru.
        </p>
        <a href="<?= APP_URL ?>/katalog" class="inline-flex justify-center items-center px-8 py-4 bg-[#fff8f5] text-[#4f1122] rounded-md font-medium hover:bg-white transition-colors">
            Temukan Aroma Anda
        </a>
    </div>
</section>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
