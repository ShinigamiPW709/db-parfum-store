<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div class="space-y-6">
    <!-- Header & Action Buttons -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Laporan Penjualan Produk & Varian</h1>
            <p class="text-sm text-slate-500 mt-1">Analisis parfum dan ukuran botol decant yang paling banyak diminati pelanggan.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="<?= APP_URL ?>/admin/laporan/export-csv?tipe=produk&periode=<?= urlencode($periode) ?>&dari=<?= urlencode($dari) ?>&sampai=<?= urlencode($sampai) ?>" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[16px]">download</span>
                <span>Export CSV Produk</span>
            </a>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="border-b border-slate-200">
        <nav class="flex space-x-6 text-sm font-medium">
            <a href="<?= APP_URL ?>/admin/laporan?periode=<?= urlencode($periode) ?>&dari=<?= urlencode($dari) ?>&sampai=<?= urlencode($sampai) ?>" 
               class="pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300 transition-colors flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
                <span>Keuangan & Penjualan</span>
            </a>
            <a href="<?= APP_URL ?>/admin/laporan/produk?periode=<?= urlencode($periode) ?>&dari=<?= urlencode($dari) ?>&sampai=<?= urlencode($sampai) ?>" 
               class="pb-3 border-b-2 border-slate-900 text-slate-900 font-semibold flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">inventory_2</span>
                <span>Penjualan Produk</span>
            </a>
            <a href="<?= APP_URL ?>/admin/laporan/pelanggan?periode=<?= urlencode($periode) ?>&dari=<?= urlencode($dari) ?>&sampai=<?= urlencode($sampai) ?>" 
               class="pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300 transition-colors flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">group</span>
                <span>Pelanggan</span>
            </a>
        </nav>
    </div>

    <!-- Smart Filter Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <form id="filterForm" action="<?= APP_URL ?>/admin/laporan/produk" method="GET" class="flex flex-wrap items-end gap-4">
            <div class="w-full sm:w-44">
                <label for="periodeSelect" class="block text-xs font-medium text-slate-700 mb-1.5">Pilih Periode</label>
                <select id="periodeSelect" name="periode" class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-primary focus:bg-white transition-all font-medium">
                    <option value="semua" <?= $periode === 'semua' ? 'selected' : '' ?>>Semua Waktu</option>
                    <option value="hari_ini" <?= $periode === 'hari_ini' ? 'selected' : '' ?>>Hari Ini</option>
                    <option value="7_hari" <?= $periode === '7_hari' ? 'selected' : '' ?>>7 Hari Terakhir</option>
                    <option value="bulan_ini" <?= $periode === 'bulan_ini' ? 'selected' : '' ?>>Bulan Ini</option>
                    <option value="tahun_ini" <?= $periode === 'tahun_ini' ? 'selected' : '' ?>>Tahun Ini</option>
                    <option value="kustom" <?= $periode === 'kustom' ? 'selected' : '' ?>>Kustom Tanggal</option>
                </select>
            </div>

            <div class="w-full sm:w-40">
                <label for="dariInput" class="block text-xs font-medium text-slate-700 mb-1.5">Dari Tanggal</label>
                <input type="date" id="dariInput" name="dari" value="<?= htmlspecialchars($dari) ?>" 
                       class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:ring-2 focus:ring-primary focus:bg-white transition-all">
            </div>

            <div class="w-full sm:w-40">
                <label for="sampaiInput" class="block text-xs font-medium text-slate-700 mb-1.5">Sampai Tanggal</label>
                <input type="date" id="sampaiInput" name="sampai" value="<?= htmlspecialchars($sampai) ?>" 
                       class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:ring-2 focus:ring-primary focus:bg-white transition-all">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl shadow-sm transition-colors flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">filter_alt</span>
                    <span>Terapkan Filter</span>
                </button>
                <?php if ($periode !== 'semua' || !empty($dari) || !empty($sampai)): ?>
                    <a href="<?= APP_URL ?>/admin/laporan/produk" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-medium rounded-xl transition-colors">
                        Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Item Terjual</p>
                <p class="text-2xl font-bold text-slate-800 mt-1"><?= number_format($totalItemTerjual, 0, ',', '.') ?> Botol</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Seluruh varian produk</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">inventory</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Omset Produk</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">Rp <?= number_format($totalNilaiProduk, 0, ',', '.') ?></p>
                <p class="text-[11px] text-slate-400 mt-0.5">Nilai subtotal terjual</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">paid</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Produk Terlaris</p>
                <p class="text-lg font-bold text-slate-800 mt-1 truncate max-w-[180px]">
                    <?= !empty($produkTerlaris) ? htmlspecialchars($produkTerlaris[0]->nama_parfum) : '-' ?>
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5">
                    <?= !empty($produkTerlaris) ? $produkTerlaris[0]->total_terjual . ' botol terjual' : 'Belum ada data' ?>
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">leaderboard</span>
            </div>
        </div>
    </div>

    <!-- Product Rankings Table & Bottle Sizes -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Products Table -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="text-base font-bold text-slate-800">Peringkat Penjualan Parfum</h3>
                <p class="text-xs text-slate-500 mt-0.5">Daftar parfum diurutkan dari volume terjual terbanyak.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left">
                    <thead class="bg-slate-50 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3 w-12 text-center">Rank</th>
                            <th class="px-5 py-3">Produk</th>
                            <th class="px-5 py-3">Kategori</th>
                            <th class="px-5 py-3 text-center">Terjual</th>
                            <th class="px-5 py-3 text-right">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <?php if (empty($produkTerlaris)): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400 text-xs">
                                    <span class="material-symbols-outlined text-[40px] text-slate-300 block mb-2">inventory_2</span>
                                    Belum ada data transaksi produk pada periode ini.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($produkTerlaris as $idx => $prod): ?>
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-5 py-4 text-center text-xs font-mono">
                                        <?php if ($idx === 0): ?>
                                            <span class="w-6 h-6 rounded-full bg-amber-400 text-slate-900 font-bold inline-flex items-center justify-center shadow-xs">1</span>
                                        <?php elseif ($idx === 1): ?>
                                            <span class="w-6 h-6 rounded-full bg-slate-300 text-slate-900 font-bold inline-flex items-center justify-center shadow-xs">2</span>
                                        <?php elseif ($idx === 2): ?>
                                            <span class="w-6 h-6 rounded-full bg-amber-700 text-white font-bold inline-flex items-center justify-center shadow-xs">3</span>
                                        <?php else: ?>
                                            <span class="text-slate-400"><?= $idx + 1 ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <?php if (!empty($prod->gambar)): ?>
                                                <img src="<?= htmlspecialchars(filter_var($prod->gambar, FILTER_VALIDATE_URL) ? $prod->gambar : APP_URL . '/' . ltrim($prod->gambar, '/')) ?>" 
                                                     alt="<?= htmlspecialchars($prod->nama_parfum) ?>" 
                                                     class="w-10 h-10 rounded-lg object-cover border border-slate-200">
                                            <?php else: ?>
                                                <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center text-xs">
                                                    <span class="material-symbols-outlined text-[18px]">scent</span>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <p class="font-semibold text-slate-800 text-xs"><?= htmlspecialchars($prod->nama_parfum) ?></p>
                                                <p class="text-[11px] text-slate-400"><?= htmlspecialchars($prod->brand) ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-slate-600">
                                        <?php if (!empty($prod->kategori_list)): ?>
                                            <div class="flex flex-wrap gap-1">
                                                <?php foreach ($prod->kategori_list as $kat): ?>
                                                    <?php
                                                    $badgeClass = match ($kat->jenis) {
                                                        'brand' => 'bg-blue-50 text-blue-700',
                                                        'gender' => 'bg-purple-50 text-purple-700',
                                                        'kemasan' => 'bg-amber-50 text-amber-700',
                                                        default => 'bg-slate-100 text-slate-700',
                                                    };
                                                    ?>
                                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium <?= $badgeClass ?>">
                                                        <?= htmlspecialchars($kat->nama_kategori) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-700">
                                                <?= htmlspecialchars($prod->nama_kategori ?? 'Umum') ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-5 py-4 text-center font-bold text-slate-800 text-xs">
                                        <?= $prod->total_terjual ?> botol
                                    </td>
                                    <td class="px-5 py-4 text-right font-bold text-slate-900 text-xs whitespace-nowrap">
                                        Rp <?= number_format($prod->total_pendapatan, 0, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bottle Size / Decant Popularity -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-800 mb-1">Ukuran Botol Terlaris</h3>
                <p class="text-xs text-slate-500 mb-5">Distribusi penjualan berdasarkan kemasan decant / original.</p>

                <div class="space-y-3.5">
                    <?php if (empty($ukuranTerlaris)): ?>
                        <div class="py-8 text-center text-slate-400 text-xs">
                            Belum ada data ukuran varian.
                        </div>
                    <?php else: ?>
                        <?php foreach ($ukuranTerlaris as $uk): 
                            $isDecant = ((int) $uk->ukuran_ml <= 30);
                            $percentage = $totalItemTerjual > 0 ? round(($uk->total_terjual / $totalItemTerjual) * 100) : 0;
                        ?>
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="w-7 h-7 rounded-lg <?= $isDecant ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-800' ?> text-xs font-bold flex items-center justify-center">
                                            <?= $uk->ukuran_ml ?>ml
                                        </span>
                                        <div>
                                            <p class="text-xs font-semibold text-slate-800"><?= $uk->ukuran_ml ?> ml <?= $isDecant ? '(Decant)' : '(Full Size)' ?></p>
                                            <p class="text-[11px] text-slate-500"><?= $uk->total_terjual ?> botol terjual</p>
                                        </div>
                                    </div>
                                    <p class="text-xs font-bold text-slate-900">Rp <?= number_format($uk->total_pendapatan, 0, ',', '.') ?></p>
                                </div>
                                <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-slate-900 h-1.5 rounded-full" style="width: <?= $percentage ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pt-4 mt-4 border-t border-slate-100 text-xs text-slate-500 flex justify-between">
                <span>Total Unit Terjual:</span>
                <span class="font-bold text-slate-900"><?= $totalItemTerjual ?> Botol</span>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('periodeSelect');
    const dariInput = document.getElementById('dariInput');
    const sampaiInput = document.getElementById('sampaiInput');

    function formatDate(d) {
        return d.toISOString().split('T')[0];
    }

    if (select) {
        select.addEventListener('change', function() {
            const val = this.value;
            const now = new Date();
            const todayStr = formatDate(now);

            if (val === 'hari_ini') {
                dariInput.value = todayStr;
                sampaiInput.value = todayStr;
            } else if (val === '7_hari') {
                const prev = new Date();
                prev.setDate(prev.getDate() - 6);
                dariInput.value = formatDate(prev);
                sampaiInput.value = todayStr;
            } else if (val === 'bulan_ini') {
                const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
                dariInput.value = formatDate(firstDay);
                sampaiInput.value = todayStr;
            } else if (val === 'tahun_ini') {
                const firstDayYear = new Date(now.getFullYear(), 0, 1);
                dariInput.value = formatDate(firstDayYear);
                sampaiInput.value = todayStr;
            } else if (val === 'semua') {
                dariInput.value = '';
                sampaiInput.value = '';
            }
        });

        dariInput.addEventListener('change', () => select.value = 'kustom');
        sampaiInput.addEventListener('change', () => select.value = 'kustom');
    }
});
</script>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
