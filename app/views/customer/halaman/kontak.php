<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<div class="bg-surface py-8 border-b border-outline-variant">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-sm font-medium text-on-surface-variant mb-6 flex items-center gap-2">
            <a href="<?= APP_URL ?>" class="hover:text-primary transition-colors">Beranda</a>
            <span>/</span>
            <span class="text-on-surface">Hubungi Kami</span>
        </nav>
        <h1 class="font-serif text-4xl lg:text-5xl text-on-surface tracking-tight">Hubungi Kami</h1>
    </div>
</div>

<div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
    
    <?php if (\App\Core\Session::hasFlash('success')): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-8" role="alert">
            <span class="block sm:inline"><?= \App\Core\Session::getFlash('success') ?></span>
        </div>
    <?php endif; ?>
    <?php if (\App\Core\Session::hasFlash('error')): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-8" role="alert">
            <span class="block sm:inline"><?= \App\Core\Session::getFlash('error') ?></span>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20">
        
        <!-- Contact Info -->
        <div>
            <h2 class="font-serif text-2xl text-on-surface mb-6">Kami Siap Membantu</h2>
            <p class="text-on-surface-variant mb-10 text-lg">Punya pertanyaan seputar produk, pesanan, atau kolaborasi? Jangan ragu untuk menghubungi kami melalui form di samping atau kontak di bawah ini.</p>
            
            <div class="space-y-8">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-serif text-lg text-on-surface mb-1">Alamat</h3>
                        <p class="text-on-surface-variant"><?= nl2br(htmlspecialchars(\App\Core\Setting::get('alamat', 'Jl. Aroma Wangi No. 123, Jakarta'))) ?></p>
                    </div>
                </div>
                
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-serif text-lg text-on-surface mb-1">Email</h3>
                        <?php $contactEmail = \App\Core\Setting::get('email', 'dbparfum@gmail.com'); ?>
                        <p class="text-on-surface-variant"><a href="mailto:<?= htmlspecialchars($contactEmail) ?>" class="hover:text-primary transition-colors"><?= htmlspecialchars($contactEmail) ?></a></p>
                    </div>
                </div>
                
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-serif text-lg text-on-surface mb-1">Telepon / WhatsApp</h3>
                        <?php 
                        $contactPhone = \App\Core\Setting::get('whatsapp', \App\Core\Setting::get('telepon', '+62 857-5847-0465')); 
                        $phoneClean = preg_replace('/[^0-9]/', '', $contactPhone);
                        if (str_starts_with($phoneClean, '0')) {
                            $phoneClean = '62' . substr($phoneClean, 1);
                        }
                        ?>
                        <p class="text-on-surface-variant"><a href="https://wa.me/<?= htmlspecialchars($phoneClean) ?>" target="_blank" class="hover:text-primary transition-colors"><?= htmlspecialchars($contactPhone) ?></a></p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-serif text-lg text-on-surface mb-1">Jam Operasional</h3>
                        <p class="text-on-surface-variant">Senin - Jumat: 09:00 - 18:00 WIB<br>Sabtu - Minggu: Tutup</p>
                    </div>
                </div>
            </div>

            <!-- Fast Response WhatsApp Card -->
            <div class="mt-8 p-5 rounded-2xl bg-emerald-50 border border-emerald-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-sm">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766 0-3.18-2.587-5.771-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.941-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.303-.058.116-.087.188-.173.289l-.26.303c-.087.087-.179.182-.077.357.101.174.451.744.969 1.205.666.594 1.229.778 1.403.865.174.087.275.072.376-.044.101-.116.433-.506.549-.679.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.043.073.043.419-.101.824z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-emerald-950 text-sm">Respon Lebih Cepat via WhatsApp?</h4>
                        <p class="text-xs text-emerald-700">Hubungi langsung nomor WhatsApp Customer Service kami.</p>
                    </div>
                </div>
                <a href="https://wa.me/<?= htmlspecialchars($phoneClean) ?>?text=<?= urlencode('Halo Admin DBStoreParfum, saya ingin bertanya tentang produk / pesanan.') ?>" target="_blank" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-colors whitespace-nowrap shadow-sm">
                    Chat WhatsApp
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="bg-surface p-8 rounded-2xl border border-outline-variant shadow-sm">
            <h2 class="font-serif text-2xl text-on-surface mb-2">Kirim Pesan</h2>
            <p class="text-sm text-on-surface-variant mb-6">Isi formulir di bawah ini dan tim kami akan segera menghubungi Anda kembali melalui email atau WhatsApp.</p>
            <form action="<?= APP_URL ?>/kontak" method="POST" class="space-y-5">
                <div>
                    <label for="nama" class="block text-sm font-medium text-on-surface mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" id="nama" name="nama" required placeholder="Contoh: Budi Santoso" class="w-full px-4 py-3 rounded-xl border border-outline-variant focus:ring-2 focus:ring-primary focus:border-primary transition-colors bg-white">
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-on-surface mb-2">Email <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" required placeholder="nama@email.com" class="w-full px-4 py-3 rounded-xl border border-outline-variant focus:ring-2 focus:ring-primary focus:border-primary transition-colors bg-white">
                    </div>
                    <div>
                        <label for="telepon" class="block text-sm font-medium text-on-surface mb-2">Nomor WhatsApp / HP</label>
                        <input type="tel" id="telepon" name="telepon" placeholder="Contoh: 08123456789" class="w-full px-4 py-3 rounded-xl border border-outline-variant focus:ring-2 focus:ring-primary focus:border-primary transition-colors bg-white">
                    </div>
                </div>

                <div>
                    <label for="subjek" class="block text-sm font-medium text-on-surface mb-2">Subjek / Topik</label>
                    <input type="text" id="subjek" name="subjek" placeholder="Contoh: Konsultasi Aroma Decant atau Status Pengiriman" class="w-full px-4 py-3 rounded-xl border border-outline-variant focus:ring-2 focus:ring-primary focus:border-primary transition-colors bg-white">
                </div>

                <div>
                    <label for="pesan" class="block text-sm font-medium text-on-surface mb-2">Pesan <span class="text-red-500">*</span></label>
                    <textarea id="pesan" name="pesan" rows="4" required placeholder="Tuliskan pertanyaan atau kendala Anda secara lengkap di sini..." class="w-full px-4 py-3 rounded-xl border border-outline-variant focus:ring-2 focus:ring-primary focus:border-primary transition-colors bg-white resize-none"></textarea>
                </div>

                <button type="submit" class="w-full bg-primary hover:bg-primary/90 text-white py-3.5 px-6 rounded-xl font-medium transition-all shadow-sm hover:shadow flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
