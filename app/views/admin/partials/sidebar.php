<aside class="fixed inset-y-0 left-0 w-64 bg-slate-900 text-white overflow-y-auto z-50">
    <div class="px-5 py-5 border-b border-slate-700/50">
        <a href="<?= APP_URL ?>/admin" class="flex items-center gap-2.5">
            <?php if ($adminLogo = \App\Core\Setting::url('logo_url')): ?>
                <div class="w-8 h-8 rounded-lg flex items-center justify-center overflow-hidden bg-white/10 shrink-0 p-0.5">
                    <img src="<?= htmlspecialchars($adminLogo) ?>" alt="Logo" class="max-w-full max-h-full object-contain">
                </div>
            <?php else: ?>
                <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-white text-[20px]">storefront</span>
                </div>
            <?php endif; ?>
            <div class="min-w-0">
                <div class="text-sm font-bold tracking-wide truncate"><?= htmlspecialchars(\App\Core\Setting::get('site_name', 'Parfum Store')) ?></div>
                <div class="text-[10px] text-slate-400 uppercase tracking-widest">Admin Panel</div>
            </div>
        </a>
    </div>

    <nav class="py-3">
        <!-- Dashboard -->
        <a href="<?= APP_URL ?>/admin" class="flex items-center gap-3 px-5 py-2.5 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">dashboard</span>
            <span>Dashboard</span>
        </a>

        <!-- Section: Produk & Stok -->
        <div class="px-5 pt-5 pb-1.5">
            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest">Produk & Stok</span>
        </div>
        <a href="<?= APP_URL ?>/admin/produk" class="flex items-center gap-3 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">inventory_2</span><span>Produk</span>
        </a>
        <a href="<?= APP_URL ?>/admin/kategori" class="flex items-center gap-3 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">category</span><span>Kategori</span>
        </a>
        <a href="<?= APP_URL ?>/admin/varian-stok" class="flex items-center gap-3 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">science</span><span>Varian & Stok</span>
        </a>

        <!-- Section: Transaksi -->
        <div class="px-5 pt-5 pb-1.5">
            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest">Transaksi</span>
        </div>
        <a href="<?= APP_URL ?>/admin/pesanan" class="flex items-center gap-3 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">receipt_long</span><span>Pesanan</span>
        </a>
        <a href="<?= APP_URL ?>/admin/pembayaran" class="flex items-center gap-3 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">payments</span><span>Pembayaran</span>
        </a>
        <a href="<?= APP_URL ?>/admin/pengiriman" class="flex items-center gap-3 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">local_shipping</span><span>Pengiriman</span>
        </a>
        <a href="<?= APP_URL ?>/admin/pengembalian" class="flex items-center gap-3 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">undo</span><span>Pengembalian</span>
        </a>
        <a href="<?= APP_URL ?>/admin/promo" class="flex items-center gap-3 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">sell</span><span>Promo</span>
        </a>

        <!-- Section: Pelanggan & CRM -->
        <div class="px-5 pt-5 pb-1.5">
            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest">Pelanggan & CRM</span>
        </div>
        <a href="<?= APP_URL ?>/admin/pelanggan" class="flex items-center gap-3 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">group</span><span>Pelanggan</span>
        </a>
        <a href="<?= APP_URL ?>/admin/pesan-kontak" class="flex items-center justify-between px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[20px]">chat</span><span>Pesan Kontak</span>
            </div>
            <?php 
                try {
                    $unreadCount = (int) (\App\Core\Database::getInstance()->fetch("SELECT COUNT(*) as total FROM pesan_kontak WHERE status = 'belum_dibaca'")->total ?? 0);
                    if ($unreadCount > 0): 
            ?>
                    <span class="bg-amber-500 text-slate-950 font-bold text-[11px] px-2 py-0.5 rounded-full min-w-[20px] text-center"><?= $unreadCount ?></span>
            <?php 
                    endif;
                } catch (\Exception $e) {}
            ?>
        </a>
        <a href="<?= APP_URL ?>/admin/crm" class="flex items-center gap-3 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">handshake</span><span>CRM</span>
        </a>

        <!-- Section: Laporan -->
        <div class="px-5 pt-5 pb-1.5">
            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest">Laporan</span>
        </div>
        <a href="<?= APP_URL ?>/admin/laporan" class="flex items-center gap-3 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">bar_chart</span><span>Laporan</span>
        </a>
        <a href="<?= APP_URL ?>/admin/analitik" class="flex items-center gap-3 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">insights</span><span>Analitik</span>
        </a>

        <!-- Section: Pengaturan -->
        <div class="px-5 pt-5 pb-1.5">
            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest">Pengaturan</span>
        </div>
        <a href="<?= APP_URL ?>/admin/pengguna" class="flex items-center gap-3 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">manage_accounts</span><span>Pengguna Admin</span>
        </a>
        <a href="<?= APP_URL ?>/admin/pengaturan" class="flex items-center gap-3 px-5 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">settings</span><span>Pengaturan Toko</span>
        </a>
    </nav>
</aside>
