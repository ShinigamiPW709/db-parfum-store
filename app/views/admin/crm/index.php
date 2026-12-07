<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div class="px-6 py-6" x-data="{ search: '' }">
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-800">CRM - Profil Pelanggan</h1>
    </div>

    <!-- Summary cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-medium text-gray-500">Total Pelanggan</h3>
            <p class="mt-2 text-3xl font-bold text-gray-900"><?= $stats->total_pelanggan ?></p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-medium text-gray-500">Pelanggan Aktif</h3>
            <p class="mt-2 text-3xl font-bold text-green-600"><?= $stats->pelanggan_aktif ?></p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-medium text-gray-500">Total Revenue</h3>
            <p class="mt-2 text-3xl font-bold text-blue-600">Rp <?= number_format($stats->total_revenue, 0, ',', '.') ?></p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-medium text-gray-500">Rata-rata Belanja</h3>
            <p class="mt-2 text-3xl font-bold text-purple-600">Rp <?= number_format($stats->avg_order_value, 0, ',', '.') ?></p>
        </div>
    </div>

    <!-- Pelanggan Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-800">Daftar Pelanggan</h2>
                <div class="w-64">
                    <input type="text" x-model="search" placeholder="Cari nama atau email..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-3 py-2 border">
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pesanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Belanja (Rp)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Testimoni</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Terakhir Belanja</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $no = 1; foreach ($pelangganCrm as $pl): ?>
                    <tr x-show="('<?= strtolower(htmlspecialchars($pl->nama)) ?>'.includes(search.toLowerCase())) || ('<?= strtolower(htmlspecialchars($pl->email)) ?>'.includes(search.toLowerCase()))">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $no++ ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($pl->nama) ?></div>
                            <div class="text-sm text-gray-500"><?= htmlspecialchars($pl->no_telepon ?? '-') ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= htmlspecialchars($pl->email) ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $pl->total_pesanan ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= number_format($pl->total_belanja, 0, ',', '.') ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $pl->jumlah_testimoni ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?= $pl->terakhir_belanja ? date('d M Y H:i', strtotime($pl->terakhir_belanja)) : '-' ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if ($pl->status === 'aktif'): ?>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                            <?php else: ?>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="<?= APP_URL ?>/admin/crm/pelanggan/<?= $pl->pelanggan_id ?>" class="text-indigo-600 hover:text-indigo-900">Lihat Profil</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
