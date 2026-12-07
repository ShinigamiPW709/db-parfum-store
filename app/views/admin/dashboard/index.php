<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Produk</p>
                <p class="text-2xl font-bold text-slate-900 mt-1"><?= $totalProduk ?? 0 ?></p>
            </div>
            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-blue-600 text-[22px]">inventory_2</span>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pesanan Baru</p>
                <p class="text-2xl font-bold text-orange-600 mt-1"><?= $totalPesanan ?? 0 ?></p>
            </div>
            <div class="w-10 h-10 bg-orange-50 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-orange-600 text-[22px]">receipt_long</span>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pelanggan</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1"><?= $totalPelanggan ?? 0 ?></p>
            </div>
            <div class="w-10 h-10 bg-emerald-50 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-emerald-600 text-[22px]">group</span>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pendapatan</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">Rp <?= number_format($totalPendapatan ?? 0, 0, ',', '.') ?></p>
            </div>
            <div class="w-10 h-10 bg-violet-50 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-violet-600 text-[22px]">account_balance</span>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-6">
    <h2 class="text-base font-semibold text-slate-800 mb-2">Selamat Datang di Admin Panel</h2>
    <p class="text-sm text-slate-500">Kelola produk, pesanan, pelanggan, dan seluruh operasional toko parfum Anda dari sini.</p>
</div>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
