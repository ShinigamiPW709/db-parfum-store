    </main>
    <!-- Footer from Stitch Design -->
    <footer class="w-full bg-surface-container border-t border-outline-variant/50 pt-space-xl pb-space-lg">
        <div class="max-w-[1360px] mx-auto px-gutter-mobile lg:px-margin">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-space-lg mb-space-xl">
                <div class="lg:col-span-4 pr-0 lg:pr-space-md">
                    <div class="flex items-center gap-space-xs mb-space-sm">
                        <span class="font-title-editorial text-title-editorial text-primary font-serif tracking-wide"><?= htmlspecialchars(\App\Core\Setting::get('site_name', 'DB Store')) ?></span>
                        <span class="font-label-caps text-label-caps text-secondary uppercase">· Jakarta</span>
                    </div>
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-space-md">Kurasi parfum orisinal & decant higienis dari brand lokal terpilih. Dari pencinta aroma, untuk pencinta aroma.</p>
                </div>
                <div class="lg:col-span-2 lg:col-start-6">
                    <h4 class="font-label-caps text-label-caps uppercase text-primary font-medium tracking-widest mb-space-md">Belanja</h4>
                    <ul class="space-y-space-xs font-body-sm text-body-sm text-on-surface-variant">
                        <li><a href="<?= APP_URL ?>/katalog" class="hover:text-primary transition-colors">Semua Koleksi</a></li>
                        <li><a href="<?= APP_URL ?>/promo" class="hover:text-primary transition-colors">Promo</a></li>
                        <li><a href="<?= APP_URL ?>/testimoni" class="hover:text-primary transition-colors">Testimoni</a></li>
                    </ul>
                </div>
                <div class="lg:col-span-3">
                    <h4 class="font-label-caps text-label-caps uppercase text-primary font-medium tracking-widest mb-space-md">Bantuan</h4>
                    <ul class="space-y-space-xs font-body-sm text-body-sm text-on-surface-variant">
                        <li><a href="<?= APP_URL ?>/faq" class="hover:text-primary transition-colors">FAQ</a></li>
                        <li><a href="<?= APP_URL ?>/syarat-ketentuan" class="hover:text-primary transition-colors">Syarat & Ketentuan</a></li>
                        <li><a href="<?= APP_URL ?>/kebijakan-privasi" class="hover:text-primary transition-colors">Kebijakan Privasi</a></li>
                    </ul>
                </div>
                <div class="lg:col-span-3">
                    <h4 class="font-label-caps text-label-caps uppercase text-primary font-medium tracking-widest mb-space-md">Kontak</h4>
                    <ul class="space-y-space-xs font-body-sm text-body-sm text-on-surface-variant">
                        <?php if ($footerWa = \App\Core\Setting::get('whatsapp', '+62 857-5847-0465')): ?>
                            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[16px] text-secondary mt-0.5">chat</span><span>WhatsApp: <?= htmlspecialchars($footerWa) ?></span></li>
                        <?php endif; ?>
                        <?php if ($footerEmail = \App\Core\Setting::get('email', 'dbstore@gmail.com')): ?>
                            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[16px] text-secondary mt-0.5">mail</span><span><?= htmlspecialchars($footerEmail) ?></span></li>
                        <?php endif; ?>
                        <?php if ($footerAlamat = \App\Core\Setting::get('alamat', 'Jakarta, Indonesia')): ?>
                            <li class="flex items-start gap-2"><span class="material-symbols-outlined text-[16px] text-secondary mt-0.5">location_on</span><span><?= htmlspecialchars($footerAlamat) ?></span></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            <div class="pt-space-md border-t border-outline-variant/40 flex flex-col md:flex-row items-center justify-between gap-space-sm font-label-sm text-label-sm text-on-surface-variant/75">
                <p>&copy; <?= date('Y') ?> <?= htmlspecialchars(\App\Core\Setting::get('site_name', 'DB Store')) ?>. Hak cipta dilindungi.</p>
                <div class="flex items-center gap-space-md">
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-secondary">verified</span> 100% Autentik</span>
                    <span>&middot;</span>
                    <span>Pengiriman Aman</span>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
