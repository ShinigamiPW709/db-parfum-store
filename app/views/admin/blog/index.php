<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div class="px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Kelola Blog & Artikel</h1>
        <a href="<?= APP_URL ?>/admin/blog/tambah" class="bg-[#4f1122] text-white px-4 py-2 rounded-md hover:bg-opacity-90 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Artikel
        </a>
    </div>

    <?php if (\App\Core\Session::hasFlash('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            <?= \App\Core\Session::getFlash('success') ?>
        </div>
    <?php endif; ?>
    
    <?php if (\App\Core\Session::hasFlash('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <?= \App\Core\Session::getFlash('error') ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (empty($artikel)): ?>
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada artikel.</td>
                </tr>
                <?php else: ?>
                <?php foreach ($artikel as $index => $item): ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?= $index + 1 ?>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        <?= strlen($item->judul) > 50 ? substr($item->judul, 0, 50) . '...' : htmlspecialchars($item->judul) ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if ($item->status === 'publikasi'): ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Publikasi
                            </span>
                        <?php else: ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                Draft
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?= date('d M Y', strtotime($item->created_at)) ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex gap-3">
                        <a href="<?= APP_URL ?>/admin/blog/edit/<?= $item->artikel_id ?>" class="text-blue-600 hover:text-blue-900">Edit</a>
                        <form action="<?= APP_URL ?>/admin/blog/hapus/<?= $item->artikel_id ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus artikel ini?');" class="inline">
                            <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
