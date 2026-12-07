<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<main class="pt-24 pb-16 min-h-screen bg-surface">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-sm text-on-surface-variant mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="<?= APP_URL ?>" class="hover:text-primary transition-colors">Beranda</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <a href="<?= APP_URL ?>/testimoni" class="hover:text-primary transition-colors">Testimoni</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <span class="text-on-surface">Tulis Ulasan</span>
                    </div>
                </li>
            </ol>
        </nav>

        <?php if (\App\Core\Session::hasFlash('error')): ?>
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg">
                <?= htmlspecialchars(\App\Core\Session::getFlash('error')) ?>
            </div>
        <?php endif; ?>

        <div class="text-center mb-10">
            <h1 class="font-serif text-3xl md:text-4xl text-on-surface mb-3">Tulis Ulasan</h1>
            <p class="text-on-surface-variant">Bagikan pengalaman Anda tentang parfum ini kepada yang lain.</p>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-6 md:p-10">
            <!-- Product Info -->
            <div class="flex items-center mb-8 pb-8 border-b border-outline-variant/30">
                <img src="<?= htmlspecialchars($produk->gambar) ?>" alt="<?= htmlspecialchars($produk->nama_parfum) ?>" class="w-24 h-24 object-cover rounded-lg mr-6">
                <div>
                    <div class="text-sm font-semibold text-secondary uppercase tracking-wider mb-1"><?= htmlspecialchars($produk->brand) ?></div>
                    <h2 class="text-xl font-serif text-on-surface"><?= htmlspecialchars($produk->nama_parfum) ?></h2>
                </div>
            </div>

            <!-- Form -->
            <form action="<?= APP_URL ?>/testimoni/simpan" method="POST" x-data="{ rating: 0, hoverRating: 0 }">
                <input type="hidden" name="produk_id" value="<?= htmlspecialchars($produk->produk_id) ?>">
                <input type="hidden" name="rating" x-model="rating">

                <div class="mb-8">
                    <label class="block text-sm font-medium text-on-surface mb-3">Beri Penilaian (Wajib)</label>
                    <div class="flex space-x-2">
                        <template x-for="i in 5">
                            <button type="button" class="focus:outline-none"
                                @click="rating = i"
                                @mouseover="hoverRating = i"
                                @mouseleave="hoverRating = 0">
                                <svg class="w-10 h-10 transition-colors"
                                    :class="(hoverRating >= i || rating >= i) ? 'text-secondary fill-current' : 'text-outline opacity-30 fill-current'"
                                    viewBox="0 0 24 24">
                                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                </svg>
                            </button>
                        </template>
                    </div>
                </div>

                <div class="mb-8">
                    <label for="isi_testimoni" class="block text-sm font-medium text-on-surface mb-2">Ulasan Anda (Wajib)</label>
                    <textarea id="isi_testimoni" name="isi_testimoni" rows="5" required
                        class="w-full px-4 py-3 rounded-lg border border-outline bg-surface text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-shadow"
                        placeholder="Ceritakan pengalaman Anda menggunakan parfum ini..."></textarea>
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="<?= APP_URL ?>/katalog" class="px-6 py-2 border border-outline text-on-surface font-medium rounded-lg hover:bg-surface-container transition-colors">Batal</a>
                    <button type="submit" 
                        class="px-6 py-2 bg-primary text-on-primary font-medium rounded-lg hover:bg-primary/90 transition-colors disabled:opacity-50"
                        x-bind:disabled="rating === 0">
                        Kirim Ulasan
                    </button>
                </div>
            </form>
        </div>

    </div>
</main>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
