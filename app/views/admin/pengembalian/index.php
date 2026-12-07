<?php require VIEW_PATH . '/admin/partials/header.php'; ?>
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-3xl font-serif text-primary-900"><?= htmlspecialchars($title) ?></h1>
    </div>

    <?php if (\App\Core\Session::hasFlash('success')): ?>
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
            <?= htmlspecialchars(\App\Core\Session::getFlash('success')) ?>
        </div>
    <?php endif; ?>
    <?php if (\App\Core\Session::hasFlash('error')): ?>
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
            <?= htmlspecialchars(\App\Core\Session::getFlash('error')) ?>
        </div>
    <?php endif; ?>

    <!-- Status Tabs -->
    <div class="mb-6 border-b border-gray-200">
        <nav class="-mb-px flex space-x-8">
            <?php 
            $tabs = [
                '' => 'Semua',
                'diajukan' => 'Diajukan',
                'diproses' => 'Diproses',
                'disetujui' => 'Disetujui',
                'ditolak' => 'Ditolak',
                'selesai' => 'Selesai'
            ];
            foreach ($tabs as $value => $label): 
                $isActive = $statusFilter === $value;
            ?>
                <a href="<?= APP_URL ?>/admin/pengembalian<?= $value ? '?status=' . $value : '' ?>" 
                   class="whitespace-nowrap pb-4 px-1 border-b-2 font-medium text-sm <?= $isActive ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?>">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pesanan ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alasan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($pengembalian)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                                Tidak ada data pengembalian/penukaran.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pengembalian as $index => $item): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?= $index + 1 ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    #<?= htmlspecialchars($item->pesanan_id) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?= htmlspecialchars($item->pelanggan_nama) ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">
                                    <?= htmlspecialchars(strlen($item->alasan) > 60 ? substr($item->alasan, 0, 60) . '...' : $item->alasan) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php 
                                        $badgeClasses = [
                                            'diajukan' => 'bg-yellow-100 text-yellow-800',
                                            'diproses' => 'bg-blue-100 text-blue-800',
                                            'disetujui' => 'bg-green-100 text-green-800',
                                            'ditolak' => 'bg-red-100 text-red-800',
                                            'selesai' => 'bg-gray-100 text-gray-800',
                                        ];
                                        $badgeClass = $badgeClasses[$item->status] ?? 'bg-gray-100 text-gray-800';
                                    ?>
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?= $badgeClass ?>">
                                        <?= ucfirst($item->status) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?= date('d M Y H:i', strtotime($item->created_at)) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="<?= APP_URL ?>/admin/pengembalian/detail/<?= $item->pengembalian_id ?>" 
                                       class="text-primary-600 hover:text-primary-900">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
