<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div class="space-y-6">
    <!-- Header & Action Buttons -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Laporan Pembelian Pelanggan</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar pelanggan paling loyal dengan total transaksi belanja tertinggi.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="<?= APP_URL ?>/admin/laporan/export-csv?tipe=pelanggan&periode=<?= urlencode($periode) ?>&dari=<?= urlencode($dari) ?>&sampai=<?= urlencode($sampai) ?>" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[16px]">download</span>
                <span>Export CSV Pelanggan</span>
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
               class="pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300 transition-colors flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">inventory_2</span>
                <span>Penjualan Produk</span>
            </a>
            <a href="<?= APP_URL ?>/admin/laporan/pelanggan?periode=<?= urlencode($periode) ?>&dari=<?= urlencode($dari) ?>&sampai=<?= urlencode($sampai) ?>" 
               class="pb-3 border-b-2 border-slate-900 text-slate-900 font-semibold flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">group</span>
                <span>Pelanggan</span>
            </a>
        </nav>
    </div>

    <!-- Smart Filter Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <form id="filterForm" action="<?= APP_URL ?>/admin/laporan/pelanggan" method="GET" class="flex flex-wrap items-end gap-4">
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
                    <a href="<?= APP_URL ?>/admin/laporan/pelanggan" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-medium rounded-xl transition-colors">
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
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Pelanggan Bertransaksi</p>
                <p class="text-2xl font-bold text-slate-800 mt-1"><?= $totalPelangganAktif ?> Orang</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Memiliki pesanan selesai</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">group</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Belanja Pelanggan</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">Rp <?= number_format($totalOmsetPelanggan, 0, ',', '.') ?></p>
                <p class="text-[11px] text-slate-400 mt-0.5">Akumulasi seluruh transaksi</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">paid</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Rata-rata per Pelanggan</p>
                <?php $avgPerPelanggan = $totalPelangganAktif > 0 ? $totalOmsetPelanggan / $totalPelangganAktif : 0; ?>
                <p class="text-2xl font-bold text-primary mt-1">Rp <?= number_format($avgPerPelanggan, 0, ',', '.') ?></p>
                <p class="text-[11px] text-slate-400 mt-0.5">Customer lifetime value periode ini</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">savings</span>
            </div>
        </div>
    </div>

    <!-- Customers Ranking Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-800">Peringkat Pembelian Pelanggan</h3>
                <p class="text-xs text-slate-500 mt-0.5">Daftar pelanggan diurutkan dari akumulasi total nominal belanja terbesar.</p>
            </div>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                <?= count($daftarPelanggan) ?> Pelanggan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left">
                <thead class="bg-slate-50 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3 w-12 text-center">Rank</th>
                        <th class="px-5 py-3">Nama Pelanggan</th>
                        <th class="px-5 py-3">Kontak</th>
                        <th class="px-5 py-3 text-center">Total Pesanan</th>
                        <th class="px-5 py-3 text-right">Total Belanja</th>
                        <th class="px-5 py-3">Pesanan Terakhir</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (empty($daftarPelanggan)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400 text-xs">
                                <span class="material-symbols-outlined text-[40px] text-slate-300 block mb-2">person_search</span>
                                Belum ada data transaksi pelanggan pada periode ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($daftarPelanggan as $idx => $pl): 
                            $phoneClean = preg_replace('/[^0-9]/', '', $pl->no_telepon ?? '');
                            if (str_starts_with($phoneClean, '0')) {
                                $phoneClean = '62' . substr($phoneClean, 1);
                            }
                        ?>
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
                                        <?php if (!empty($pl->foto)): ?>
                                            <img src="<?= htmlspecialchars(filter_var($pl->foto, FILTER_VALIDATE_URL) ? $pl->foto : APP_URL . '/' . ltrim($pl->foto, '/')) ?>" 
                                                 alt="<?= htmlspecialchars($pl->nama) ?>" 
                                                 class="w-9 h-9 rounded-full object-cover border border-slate-200">
                                        <?php else: ?>
                                            <div class="w-9 h-9 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center font-bold text-xs uppercase">
                                                <?= strtoupper(substr($pl->nama, 0, 1)) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <p class="font-semibold text-slate-800 text-xs"><?= htmlspecialchars($pl->nama) ?></p>
                                            <p class="text-[11px] text-slate-400"><?= htmlspecialchars($pl->email) ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-xs">
                                    <?php if (!empty($pl->no_telepon)): ?>
                                        <a href="https://wa.me/<?= htmlspecialchars($phoneClean) ?>" target="_blank" 
                                           class="inline-flex items-center gap-1 text-emerald-600 hover:text-emerald-700 font-medium">
                                            <span class="material-symbols-outlined text-[14px]">chat</span>
                                            <?= htmlspecialchars($pl->no_telepon) ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-slate-400">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-4 text-center font-bold text-slate-800 text-xs">
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-800">
                                        <?= $pl->total_pesanan ?> Transaksi
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right font-bold text-slate-900 text-xs whitespace-nowrap">
                                    Rp <?= number_format($pl->total_belanja, 0, ',', '.') ?>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">
                                    <?= $pl->pesanan_terakhir ? date('d M Y H:i', strtotime($pl->pesanan_terakhir)) . ' WIB' : '-' ?>
                                </td>
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <a href="<?= APP_URL ?>/admin/crm/pelanggan/<?= $pl->pelanggan_id ?>" 
                                       class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors"
                                       title="Lihat Riwayat CRM Pelanggan">
                                        <span class="material-symbols-outlined text-[15px]">person</span>
                                        <span>Profil CRM</span>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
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
