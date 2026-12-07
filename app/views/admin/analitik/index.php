<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div class="mb-4 sm:mb-0">
            <h1 class="text-2xl md:text-3xl text-gray-800 font-bold font-serif">Analitik & Statistik</h1>
        </div>
    </div>

    <!-- Summary cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="text-gray-500 text-sm font-medium mb-1">Total Produk</div>
            <div class="text-3xl font-bold text-gray-800"><?= number_format($stats->total_produk, 0, ',', '.') ?></div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="text-gray-500 text-sm font-medium mb-1">Pesanan Selesai</div>
            <div class="text-3xl font-bold text-gray-800"><?= number_format($stats->total_pesanan, 0, ',', '.') ?></div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="text-gray-500 text-sm font-medium mb-1">Total Pendapatan</div>
            <div class="text-3xl font-bold text-gray-800">Rp <?= number_format($stats->total_revenue, 0, ',', '.') ?></div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="text-gray-500 text-sm font-medium mb-1">Total Pelanggan</div>
            <div class="text-3xl font-bold text-gray-800"><?= number_format($stats->total_pelanggan, 0, ',', '.') ?></div>
        </div>
    </div>

    <!-- Charts row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 font-serif">Pendapatan Bulanan</h2>
            <div class="relative w-full h-[280px]" style="position: relative; height: 280px; width: 100%;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 font-serif">Kunjungan Harian</h2>
            <div class="relative w-full h-[280px]" style="position: relative; height: 280px; width: 100%;">
                <canvas id="visitorChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Produk & Kategori Terlaris -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Produk Terlaris -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 font-serif">Produk Terlaris</h2>
            <div class="relative w-full h-[220px] mb-6" style="position: relative; height: 220px; width: 100%;">
                <canvas id="productChart"></canvas>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-sm text-gray-500">
                            <th class="py-2 px-3 font-medium">No</th>
                            <th class="py-2 px-3 font-medium">Produk</th>
                            <th class="py-2 px-3 font-medium text-right">Terjual</th>
                            <th class="py-2 px-3 font-medium text-right">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php foreach ($produkTerlaris as $index => $produk): ?>
                        <tr class="border-b border-gray-100 last:border-0">
                            <td class="py-2 px-3 text-gray-500"><?= $index + 1 ?></td>
                            <td class="py-2 px-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded bg-gray-100 flex items-center justify-center overflow-hidden shrink-0">
                                        <?php if ($produk->gambar): ?>
                                            <img src="<?= htmlspecialchars($produk->gambar) ?>" alt="<?= htmlspecialchars($produk->nama_parfum) ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <span class="text-gray-400 text-xs">No img</span>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-800"><?= htmlspecialchars($produk->nama_parfum) ?></div>
                                        <div class="text-xs text-gray-500"><?= htmlspecialchars($produk->brand) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-2 px-3 text-gray-800 text-right"><?= number_format($produk->total_terjual, 0, ',', '.') ?></td>
                            <td class="py-2 px-3 text-gray-800 text-right">Rp <?= number_format($produk->total_revenue, 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kategori Terlaris -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <h2 class="text-lg font-semibold text-gray-800 font-serif">Kategori Terlaris</h2>
                <div class="inline-flex rounded-lg bg-slate-100 p-1 text-xs font-medium" id="categoryJenisTabs">
                    <button type="button" data-jenis="brand" class="cat-jenis-tab px-3 py-1.5 rounded-md bg-white text-slate-900 shadow-xs transition-all">Brand</button>
                    <button type="button" data-jenis="gender" class="cat-jenis-tab px-3 py-1.5 rounded-md text-slate-600 hover:text-slate-900 transition-all">Gender</button>
                    <button type="button" data-jenis="kemasan" class="cat-jenis-tab px-3 py-1.5 rounded-md text-slate-600 hover:text-slate-900 transition-all">Kemasan</button>
                </div>
            </div>
            <div class="flex flex-col items-center mb-6">
                <div id="categoryChartContainer" class="relative w-full max-w-xs h-[250px] flex items-center justify-center" style="position: relative; height: 250px; width: 100%; max-width: 20rem;">
                    <canvas id="categoryChart"></canvas>
                </div>
                <p id="categoryChartEmpty" class="hidden text-sm text-gray-400 py-16 text-center">Belum ada data penjualan untuk jenis kategori ini.</p>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-sm text-gray-500">
                            <th class="py-2 px-3 font-medium">Kategori</th>
                            <th class="py-2 px-3 font-medium text-right">Terjual</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm" id="categoryTableBody">
                        <?php if (empty($kategoriTerlaris)): ?>
                            <tr>
                                <td colspan="2" class="py-4 px-3 text-center text-gray-400">Belum ada data penjualan.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($kategoriTerlaris as $kategori): ?>
                            <tr class="border-b border-gray-100 last:border-0">
                                <td class="py-2 px-3 font-medium text-gray-800"><?= htmlspecialchars($kategori->nama_kategori) ?></td>
                                <td class="py-2 px-3 text-gray-800 text-right"><?= number_format($kategori->total_terjual, 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Colors based on bordeaux theme
    const colors = ['#4f1122', '#6B2737', '#8a3c4f', '#a85b6e', '#C9A575', '#765930', '#d4bfa3', '#e0cbb2', '#ebd8c2', '#f5e6d3'];
    
    // Monthly Revenue Chart
    const revCtx = document.getElementById('revenueChart').getContext('2d');
    const revLabels = <?= json_encode(array_column($monthlyRevenue, 'bulan')) ?>;
    const revData = <?= json_encode(array_column($monthlyRevenue, 'revenue')) ?>;
    
    new Chart(revCtx, {
        type: 'bar',
        data: {
            labels: revLabels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: revData,
                backgroundColor: '#4f1122',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                        }
                    }
                }
            }
        }
    });

    // Visitor Chart
    const visCtx = document.getElementById('visitorChart').getContext('2d');
    const visitorData = <?= json_encode($visitorData) ?>;
    
    new Chart(visCtx, {
        type: 'line',
        data: {
            labels: visitorData.map(d => d.label),
            datasets: [{
                label: 'Kunjungan',
                data: visitorData.map(d => d.value),
                borderColor: '#C9A575',
                backgroundColor: 'rgba(201, 165, 117, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Product Chart (Top 5)
    const prodCtx = document.getElementById('productChart').getContext('2d');
    const topProducts = <?= json_encode(array_slice($produkTerlaris, 0, 5)) ?>;
    
    new Chart(prodCtx, {
        type: 'bar',
        data: {
            labels: topProducts.map(p => p.nama_parfum.substring(0, 15) + (p.nama_parfum.length > 15 ? '...' : '')),
            datasets: [{
                label: 'Terjual',
                data: topProducts.map(p => p.total_terjual),
                backgroundColor: colors.slice(0, 5),
                borderRadius: 4
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: { beginAtZero: true }
            }
        }
    });

    // Category Chart (switchable per jenis: brand / gender / kemasan)
    const catCtx = document.getElementById('categoryChart').getContext('2d');
    const categoriesByJenis = <?= json_encode($kategoriTerlarisByJenis ?? ['brand' => $kategoriTerlaris, 'gender' => [], 'kemasan' => []]) ?>;
    const catChartContainer = document.getElementById('categoryChartContainer');
    const catChartEmpty = document.getElementById('categoryChartEmpty');
    const catTableBody = document.getElementById('categoryTableBody');

    const categoryChart = new Chart(catCtx, {
        type: 'doughnut',
        data: {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: [],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            cutout: '70%'
        }
    });

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function renderCategoryJenis(jenis) {
        const list = categoriesByJenis[jenis] || [];
        if (list.length === 0) {
            catChartContainer.classList.add('hidden');
            catChartEmpty.classList.remove('hidden');
            catTableBody.innerHTML = '<tr><td colspan="2" class="py-4 px-3 text-center text-gray-400">Belum ada data penjualan untuk jenis kategori ini.</td></tr>';
        } else {
            catChartContainer.classList.remove('hidden');
            catChartEmpty.classList.add('hidden');
            categoryChart.data.labels = list.map(c => c.nama_kategori);
            categoryChart.data.datasets[0].data = list.map(c => Number(c.total_terjual));
            categoryChart.data.datasets[0].backgroundColor = list.map((_, idx) => colors[idx % colors.length]);
            categoryChart.update();

            catTableBody.innerHTML = list.map(c => `
                <tr class="border-b border-gray-100 last:border-0">
                    <td class="py-2 px-3 font-medium text-gray-800">${escapeHtml(c.nama_kategori)}</td>
                    <td class="py-2 px-3 text-gray-800 text-right">${Number(c.total_terjual).toLocaleString('id-ID')}</td>
                </tr>
            `).join('');
        }
    }

    const tabs = document.querySelectorAll('.cat-jenis-tab');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => {
                t.classList.remove('bg-white', 'text-slate-900', 'shadow-xs');
                t.classList.add('text-slate-600');
            });
            tab.classList.add('bg-white', 'text-slate-900', 'shadow-xs');
            tab.classList.remove('text-slate-600');
            renderCategoryJenis(tab.dataset.jenis);
        });
    });

    renderCategoryJenis('brand');
});
</script>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
