<?php require VIEW_PATH . '/admin/partials/header.php'; ?>
    <div class="container mx-auto px-6 py-8" x-data="{ search: '' }">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-gray-700 text-3xl font-medium">Manajemen Pelanggan</h3>
            <span class="bg-blue-100 text-blue-800 text-sm font-medium mr-2 px-2.5 py-0.5 rounded">Total: <?= count($pelanggan) ?></span>
        </div>

        <?php if (\App\Core\Session::hasFlash('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?= \App\Core\Session::getFlash('success') ?>
            </div>
        <?php endif; ?>
        <?php if (\App\Core\Session::hasFlash('error')): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?= \App\Core\Session::getFlash('error') ?>
            </div>
        <?php endif; ?>

        <div class="bg-white shadow-md rounded my-6">
            <div class="p-4 border-b">
                <input type="text" x-model="search" placeholder="Cari berdasarkan nama atau email..." class="w-full sm:w-1/3 px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#4f1122]">
            </div>
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">No</th>
                        <th class="py-3 px-6 text-left">Nama</th>
                        <th class="py-3 px-6 text-left">Email</th>
                        <th class="py-3 px-6 text-left">Telepon</th>
                        <th class="py-3 px-6 text-center">Status</th>
                        <th class="py-3 px-6 text-center">Tanggal Daftar</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    <?php $no = 1; foreach ($pelanggan as $p): ?>
                    <tr class="border-b border-gray-200 hover:bg-gray-100" 
                        x-show="search === '' || '<?= strtolower(htmlspecialchars($p->nama ?? '', ENT_QUOTES)) ?>'.includes(search.toLowerCase()) || '<?= strtolower(htmlspecialchars($p->email ?? '', ENT_QUOTES)) ?>'.includes(search.toLowerCase())">
                        <td class="py-3 px-6 text-left whitespace-nowrap"><?= $no++ ?></td>
                        <td class="py-3 px-6 text-left"><?= htmlspecialchars($p->nama ?? '') ?></td>
                        <td class="py-3 px-6 text-left"><?= htmlspecialchars($p->email ?? '') ?></td>
                        <td class="py-3 px-6 text-left"><?= htmlspecialchars($p->no_telepon ?? '') ?></td>
                        <td class="py-3 px-6 text-center">
                            <?php if (($p->status ?? 'aktif') === 'aktif'): ?>
                                <span class="bg-green-200 text-green-600 py-1 px-3 rounded-full text-xs">Aktif</span>
                            <?php else: ?>
                                <span class="bg-red-200 text-red-600 py-1 px-3 rounded-full text-xs">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-6 text-center"><?= date('d/m/Y', strtotime($p->created_at ?? date('Y-m-d'))) ?></td>
                        <td class="py-3 px-6 text-center">
                            <a href="<?= APP_URL ?>/admin/pelanggan/detail/<?= $p->pelanggan_id ?>" class="text-blue-500 hover:text-blue-700">Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
