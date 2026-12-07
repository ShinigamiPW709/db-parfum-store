<?php require VIEW_PATH . '/admin/partials/header.php'; ?>
<div x-data="{ showAddForm: false, editModalOpen: false, editData: {} }">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">
            Kelola Kode Promo
            <span class="text-sm font-normal text-gray-500 ml-2">(<?= count($data['promos']) ?> Promo)</span>
        </h1>
        <button @click="showAddForm = !showAddForm" class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition cursor-pointer font-medium text-sm shadow-sm">
            <span class="material-symbols-outlined text-[18px]" x-text="showAddForm ? 'close' : 'add'">add</span>
            <span x-text="showAddForm ? 'Batal Tambah' : 'Tambah Promo'">Tambah Promo</span>
        </button>
    </div>

    <?php if (\App\Core\Session::hasFlash('success')): ?>
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
            <?= \App\Core\Session::getFlash('success') ?>
        </div>
    <?php endif; ?>

    <?php if (\App\Core\Session::hasFlash('error')): ?>
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
            <?= \App\Core\Session::getFlash('error') ?>
        </div>
    <?php endif; ?>

    <!-- Add Form -->
    <div x-show="showAddForm" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6" style="display: none;">
        <h2 class="text-lg font-medium text-gray-800 mb-4">Tambah Promo Baru</h2>
        <form action="<?= APP_URL ?>/admin/promo/simpan" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Promo</label>
                <input type="text" name="kode_promo" required class="w-full px-3 py-2 border border-gray-300 rounded-lg uppercase focus:ring-1 focus:ring-gray-800 focus:border-gray-800" placeholder="Contoh: MERDEKA10">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Diskon</label>
                <select name="jenis_diskon" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-gray-800 focus:border-gray-800">
                    <option value="persen">Persen (%)</option>
                    <option value="nominal">Nominal (Rp)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Diskon</label>
                <input type="number" name="nilai_diskon" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-gray-800 focus:border-gray-800">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Berakhir</label>
                <input type="date" name="tanggal_berakhir" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-gray-800 focus:border-gray-800">
            </div>
            <div class="lg:col-span-4 flex justify-end mt-2">
                <button type="submit" class="px-6 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition">Simpan Promo</button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-700 font-medium">
                    <tr>
                        <th class="py-4 px-6 border-b border-gray-100">No</th>
                        <th class="py-4 px-6 border-b border-gray-100">Kode Promo</th>
                        <th class="py-4 px-6 border-b border-gray-100">Jenis</th>
                        <th class="py-4 px-6 border-b border-gray-100">Nilai Diskon</th>
                        <th class="py-4 px-6 border-b border-gray-100">Berlaku Sampai</th>
                        <th class="py-4 px-6 border-b border-gray-100">Status</th>
                        <th class="py-4 px-6 border-b border-gray-100 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($data['promos'])): ?>
                        <tr>
                            <td colspan="7" class="py-8 px-6 text-center text-gray-500">Belum ada promo.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($data['promos'] as $p): 
                            $isAktif = strtotime($p->tanggal_berakhir) >= strtotime(date('Y-m-d'));
                        ?>
                            <tr class="hover:bg-gray-50/50">
                                <td class="py-3 px-6"><?= $no++ ?></td>
                                <td class="py-3 px-6 font-semibold text-gray-800"><?= htmlspecialchars($p->kode_promo) ?></td>
                                <td class="py-3 px-6 capitalize"><?= htmlspecialchars($p->jenis_diskon) ?></td>
                                <td class="py-3 px-6">
                                    <?php if ($p->jenis_diskon === 'persen'): ?>
                                        <?= htmlspecialchars($p->nilai_diskon) ?>%
                                    <?php else: ?>
                                        Rp <?= number_format($p->nilai_diskon, 0, ',', '.') ?>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-6"><?= date('d M Y', strtotime($p->tanggal_berakhir)) ?></td>
                                <td class="py-3 px-6">
                                    <?php if ($isAktif): ?>
                                        <span class="px-2.5 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">Aktif</span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 text-xs font-medium bg-red-100 text-red-700 rounded-full">Kedaluwarsa</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-6 text-right">
                                    <button @click="editModalOpen = true; editData = { id: '<?= $p->promo_id ?>', kode: '<?= addslashes($p->kode_promo) ?>', jenis: '<?= $p->jenis_diskon ?>', nilai: '<?= $p->nilai_diskon ?>', akhir: '<?= $p->tanggal_berakhir ?>' }" class="text-blue-600 hover:text-blue-800 font-medium text-sm mr-3">Edit</button>
                                    
                                    <form action="<?= APP_URL ?>/admin/promo/hapus/<?= $p->promo_id ?>" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus promo ini?');">
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit Modal -->
    <div x-show="editModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" style="display: none;">
        <div @click.away="editModalOpen = false" class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-800">Edit Promo</h2>
                <button @click="editModalOpen = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            
            <form :action="'<?= APP_URL ?>/admin/promo/update/' + editData.id" method="POST">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode Promo</label>
                        <input type="text" name="kode_promo" x-model="editData.kode" required class="w-full px-3 py-2 border border-gray-300 rounded-lg uppercase focus:ring-1 focus:ring-gray-800 focus:border-gray-800">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Diskon</label>
                        <select name="jenis_diskon" x-model="editData.jenis" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-gray-800 focus:border-gray-800">
                            <option value="persen">Persen (%)</option>
                            <option value="nominal">Nominal (Rp)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Diskon</label>
                        <input type="number" name="nilai_diskon" x-model="editData.nilai" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-gray-800 focus:border-gray-800">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Berakhir</label>
                        <input type="date" name="tanggal_berakhir" x-model="editData.akhir" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-gray-800 focus:border-gray-800">
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="editModalOpen = false" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
