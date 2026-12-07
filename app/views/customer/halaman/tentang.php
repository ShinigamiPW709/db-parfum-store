<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<div class="bg-surface py-8 border-b border-outline-variant">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-sm font-medium text-on-surface-variant mb-6 flex items-center gap-2">
            <a href="<?= APP_URL ?>" class="hover:text-primary transition-colors">Beranda</a>
            <span>/</span>
            <span class="text-on-surface">Tentang Kami</span>
        </nav>
        <h1 class="font-serif text-4xl lg:text-5xl text-on-surface tracking-tight">Tentang Kami</h1>
    </div>
</div>

<div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
    <!-- Story Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center mb-24">
        <div>
            <h2 class="font-serif text-3xl text-on-surface mb-6">Cerita DB Parfume Store</h2>
            <div class="prose prose-lg text-on-surface-variant max-w-none space-y-6">
                <p>
                    Berawal dari kecintaan pada seni meracik aroma, DBStoreParfum didirikan dengan visi untuk menghadirkan pengalaman parfum eksklusif dan autentik bagi para pencinta wewangian di seluruh Indonesia.
                </p>
                <p>
                    Kami percaya bahwa parfum lebih dari sekadar wewangian, ia adalah ekspresi diri, penanda kenangan, dan pembentuk identitas yang tak kasatmata. Oleh karena itu, kami secara cermat mengkurasi setiap merek dan varian yang kami tawarkan, memastikan hanya kualitas terbaik yang sampai ke tangan Anda.
                </p>
                <p>
                    Dengan dedikasi terhadap keaslian dan layanan yang prima, DBStoreParfum hadir sebagai destinasi utama bagi Anda yang mencari parfum signature atau sekadar ingin menjelajahi dunia wewangian yang memikat.
                </p>
            </div>
        </div>
        <div class="bg-surface-variant rounded-2xl overflow-hidden aspect-[4/3] flex items-center justify-center shadow-sm border border-outline-variant/40">
            <img src="<?= ASSET_URL ?>/images/tentang-toko.jpg" alt="DBStoreParfum Laboratory" class="w-full h-full object-cover">
        </div>
    </div>

    <!-- Values Section -->
    <div class="mb-24">
        <div class="text-center mb-16">
            <h2 class="font-serif text-3xl text-on-surface mb-4">Nilai-Nilai Kami</h2>
            <p class="text-on-surface-variant text-lg max-w-2xl mx-auto">Kami berpegang teguh pada prinsip-prinsip yang menjadikan DBStoreParfum sebagai pilihan terpercaya.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-surface p-8 rounded-2xl border border-outline-variant text-center">
                <div class="w-16 h-16 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="font-serif text-xl text-on-surface mb-3">100% Orisinal</h3>
                <p class="text-on-surface-variant">Kami menjamin keaslian setiap produk. Bekerja sama dengan distributor resmi dan brand terpercaya.</p>
            </div>
            <div class="bg-surface p-8 rounded-2xl border border-outline-variant text-center">
                <div class="w-16 h-16 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                </div>
                <h3 class="font-serif text-xl text-on-surface mb-3">Penyimpanan Ideal</h3>
                <p class="text-on-surface-variant">Parfum disimpan dalam ruangan khusus dengan pengatur suhu dan kelembapan untuk menjaga kualitas aroma.</p>
            </div>
            <div class="bg-surface p-8 rounded-2xl border border-outline-variant text-center">
                <div class="w-16 h-16 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </div>
                <h3 class="font-serif text-xl text-on-surface mb-3">Pilihan Kurasi</h3>
                <p class="text-on-surface-variant">Koleksi kami dipilih melalui proses kurasi yang ketat, menghadirkan aroma dari desainer ternama hingga niche brand eksklusif.</p>
            </div>
        </div>
    </div>

</div>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
