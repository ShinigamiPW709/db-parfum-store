<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div class="space-y-6">
    <!-- Header & Action Buttons -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Laporan Keuangan & Penjualan</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau performa omset, transaksi, dan riwayat pesanan selesai toko DBStoreParfum.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="<?= APP_URL ?>/admin/laporan/cetak?periode=<?= urlencode($periode) ?>&dari=<?= urlencode($dari) ?>&sampai=<?= urlencode($sampai) ?>" 
               target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[16px]">print</span>
                <span>Cetak Laporan</span>
            </a>
            <a href="<?= APP_URL ?>/admin/laporan/export-csv?tipe=penjualan&periode=<?= urlencode($periode) ?>&dari=<?= urlencode($dari) ?>&sampai=<?= urlencode($sampai) ?>" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[16px]">download</span>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="border-b border-slate-200">
        <nav class="flex space-x-6 text-sm font-medium">
            <a href="<?= APP_URL ?>/admin/laporan?periode=<?= urlencode($periode) ?>&dari=<?= urlencode($dari) ?>&sampai=<?= urlencode($sampai) ?>" 
               class="pb-3 border-b-2 border-slate-900 text-slate-900 font-semibold flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
                <span>Keuangan & Penjualan</span>
            </a>
            <a href="<?= APP_URL ?>/admin/laporan/produk?periode=<?= urlencode($periode) ?>&dari=<?= urlencode($dari) ?>&sampai=<?= urlencode($sampai) ?>" 
               class="pb-3 border-b-2 border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300 transition-colors flex items-center gap-1.5">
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
        <form id="filterForm" action="<?= APP_URL ?>/admin/laporan" method="GET" class="flex flex-wrap items-end gap-4">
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
                    <a href="<?= APP_URL ?>/admin/laporan" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-medium rounded-xl transition-colors">
                        Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Pendapatan</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></p>
                <p class="text-[11px] text-slate-400 mt-0.5">Dari transaksi selesai</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">payments</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Pesanan Selesai</p>
                <p class="text-2xl font-bold text-slate-800 mt-1"><?= number_format($jumlahPesanan, 0, ',', '.') ?></p>
                <p class="text-[11px] text-slate-400 mt-0.5">Transaksi sukses</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">shopping_bag</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Rata-rata Pesanan</p>
                <p class="text-2xl font-bold text-primary mt-1">Rp <?= number_format($rataRata, 0, ',', '.') ?></p>
                <p class="text-[11px] text-slate-400 mt-0.5">Nilai per transaksi</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">analytics</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Pesanan Hari Ini</p>
                <p class="text-2xl font-bold text-blue-600 mt-1"><?= number_format($pesananHariIni, 0, ',', '.') ?></p>
                <p class="text-[11px] text-slate-400 mt-0.5"><?= date('d M Y') ?></p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">today</span>
            </div>
        </div>
    </div>

    <!-- Chart & Payment Methods Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue Chart -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-800">Tren Pendapatan</h3>
                <span class="text-xs text-slate-500">
                    <?= !empty($dari) && !empty($sampai) ? date('d M Y', strtotime($dari)) . ' - ' . date('d M Y', strtotime($sampai)) : 'Semua Data' ?>
                </span>
            </div>
            <div class="relative w-full flex-1 min-h-[280px]">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Payment Breakdown -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-800 mb-4">Metode Pembayaran</h3>
                <div class="space-y-3.5">
                    <?php if (empty($breakdownMetode)): ?>
                        <div class="py-8 text-center text-slate-400 text-xs">
                            <span class="material-symbols-outlined text-[32px] text-slate-300 mb-1 block">credit_card_off</span>
                            Belum ada data pembayaran pada periode ini.
                        </div>
                    <?php else: ?>
                        <?php foreach ($breakdownMetode as $item): ?>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-700 shadow-xs">
                                        <span class="material-symbols-outlined text-[18px]">
                                            <?= $item->metode === 'qris' ? 'qr_code_2' : ($item->metode === 'transfer' ? 'account_balance' : 'payments') ?>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800 text-xs uppercase tracking-wide"><?= htmlspecialchars(str_replace('_', ' ', $item->metode)) ?></p>
                                        <p class="text-[11px] text-slate-500"><?= $item->count ?> transaksi sukses</p>
                                    </div>
                                </div>
                                <p class="font-bold text-slate-900 text-xs">Rp <?= number_format($item->total, 0, ',', '.') ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>Total Omset Periode:</span>
                <span class="font-bold text-slate-900">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></span>
            </div>
        </div>
    </div>

    <!-- Recent Completed Orders Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="text-base font-bold text-slate-800">Daftar Pesanan Selesai</h3>
                <p class="text-xs text-slate-500 mt-0.5">Rincian seluruh transaksi yang berhasil pada periode yang dipilih.</p>
            </div>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1 rounded-full w-fit">
                <?= count($recentOrders) ?> Pesanan Ditemukan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left">
                <thead class="bg-slate-50 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3 w-12 text-center">No</th>
                        <th class="px-5 py-3">ID Pesanan</th>
                        <th class="px-5 py-3">Pelanggan</th>
                        <th class="px-5 py-3">Tanggal Selesai</th>
                        <th class="px-5 py-3">Metode Bayar</th>
                        <th class="px-5 py-3 text-right">Total Transaksi</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (empty($recentOrders)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400 text-xs">
                                <span class="material-symbols-outlined text-[40px] text-slate-300 block mb-2">receipt_long</span>
                                Tidak ada data pesanan selesai pada periode ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $idx => $order): ?>
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-5 py-4 text-center text-xs text-slate-400 font-mono">
                                    <?= $idx + 1 ?>
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-800 text-xs font-mono">
                                    #<?= htmlspecialchars($order->pesanan_id) ?>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-col">
                                        <span class="text-xs font-semibold text-slate-800"><?= htmlspecialchars($order->pelanggan_nama ?? 'Pelanggan') ?></span>
                                        <?php if (!empty($order->pelanggan_telepon)): ?>
                                            <span class="text-[11px] text-slate-400"><?= htmlspecialchars($order->pelanggan_telepon) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-600 whitespace-nowrap">
                                    <?= date('d M Y H:i', strtotime($order->tanggal_pesan)) ?> WIB
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-slate-100 text-slate-700 uppercase">
                                        <?= htmlspecialchars(str_replace('_', ' ', $order->metode ?? 'qris')) ?>
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right font-bold text-slate-900 text-xs whitespace-nowrap">
                                    Rp <?= number_format($order->total_harga, 0, ',', '.') ?>
                                </td>
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <a href="<?= APP_URL ?>/admin/pesanan/detail/<?= $order->pesanan_id ?>" 
                                       class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors"
                                       title="Lihat Detail Pesanan">
                                        <span class="material-symbols-outlined text-[15px]">visibility</span>
                                        <span>Detail</span>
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

<!-- Chart.js & Filter Sync Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Chart Configuration
    const chartData = <?= json_encode($chartData) ?>;
    const canvas = document.getElementById('revenueChart');
    if (canvas && chartData.labels && chartData.labels.length > 0) {
        const ctx = canvas.getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Pendapatan',
                    data: chartData.values,
                    borderColor: '#0f172a',
                    backgroundColor: 'rgba(15, 23, 42, 0.05)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#0f172a',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Pendapatan: Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                                } else if (value >= 1000) {
                                    return 'Rp ' + (value / 1000).toFixed(0) + 'k';
                                }
                                return 'Rp ' + value;
                            }
                        }
                    }
                }
            }
        });
    }

    // 2. Dynamic Date Synchronization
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
