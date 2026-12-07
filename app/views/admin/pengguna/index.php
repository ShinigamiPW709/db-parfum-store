<?php require VIEW_PATH . '/admin/partials/header.php'; ?>
    <div class="container mx-auto px-6 py-8" x-data="{ showAddForm: false }">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-gray-700 text-3xl font-medium">Manajemen Administrator</h3>
            <button @click="showAddForm = !showAddForm" class="bg-[#4f1122] hover:bg-opacity-90 text-white font-bold py-2 px-4 rounded">
                <span x-text="showAddForm ? 'Batal' : 'Tambah Pengguna'"></span>
            </button>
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

        <div x-show="showAddForm" class="bg-white shadow-md rounded p-6 mb-8" style="display: none;">
            <h4 class="text-lg font-medium mb-4">Tambah Pengguna Baru</h4>
            <form action="<?= APP_URL ?>/admin/pengguna/simpan" method="POST">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama</label>
                        <input type="text" name="nama" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                        <input type="text" name="username" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                        <input type="password" name="password" required minlength="6" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Role</label>
                        <select name="role" required class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="">Pilih Role</option>
                            <option value="super_admin">Super Admin</option>
                            <option value="admin_produk">Admin Produk</option>
                            <option value="admin_pesanan">Admin Pesanan</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Simpan</button>
                </div>
            </form>
        </div>

        <div class="bg-white shadow-md rounded my-6 overflow-x-auto">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">No</th>
                        <th class="py-3 px-6 text-left">Nama</th>
                        <th class="py-3 px-6 text-left">Username</th>
                        <th class="py-3 px-6 text-center">Role</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    <?php $no = 1; foreach ($pengguna as $p): ?>
                    <tr class="border-b border-gray-200 hover:bg-gray-100" x-data="{ editMode: false }">
                        <td class="py-3 px-6 text-left whitespace-nowrap" x-show="!editMode"><?= $no++ ?></td>
                        
                        <!-- VIEW MODE -->
                        <td class="py-3 px-6 text-left" x-show="!editMode"><?= htmlspecialchars($p->nama ?? '') ?></td>
                        <td class="py-3 px-6 text-left" x-show="!editMode"><?= htmlspecialchars($p->username ?? '') ?></td>
                        <td class="py-3 px-6 text-center" x-show="!editMode">
                            <?php 
                            $roleClass = 'bg-gray-200 text-gray-600';
                            if (($p->role ?? '') === 'super_admin') $roleClass = 'bg-purple-200 text-purple-600';
                            elseif (($p->role ?? '') === 'admin_produk') $roleClass = 'bg-blue-200 text-blue-600';
                            elseif (($p->role ?? '') === 'admin_pesanan') $roleClass = 'bg-green-200 text-green-600';
                            ?>
                            <span class="<?= $roleClass ?> py-1 px-3 rounded-full text-xs"><?= htmlspecialchars(str_replace('_', ' ', $p->role ?? '')) ?></span>
                        </td>
                        <td class="py-3 px-6 text-center" x-show="!editMode">
                            <div class="flex item-center justify-center">
                                <button type="button" @click="editMode = true" class="w-4 mr-2 transform hover:text-purple-500 hover:scale-110" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                                <?php if (\App\Core\Auth::adminId() != $p->pengguna_id): ?>
                                <form action="<?= APP_URL ?>/admin/pengguna/hapus/<?= $p->pengguna_id ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');" class="inline">
                                    <button type="submit" class="w-4 mr-2 transform hover:text-red-500 hover:scale-110" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                                <?php else: ?>
                                    <span class="w-4 mr-2 text-gray-300" title="Tidak dapat menghapus diri sendiri">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>

                        <!-- EDIT MODE -->
                        <td class="py-3 px-6 text-left whitespace-nowrap" x-show="editMode" style="display: none;"><?= $no - 1 ?></td>
                        <td colspan="4" class="py-3 px-6" x-show="editMode" style="display: none;">
                            <form action="<?= APP_URL ?>/admin/pengguna/update/<?= $p->pengguna_id ?>" method="POST" class="flex flex-col md:flex-row gap-2 w-full items-center">
                                <input type="text" name="nama" value="<?= htmlspecialchars($p->nama ?? '') ?>" required class="border rounded px-2 py-1 w-full text-sm">
                                <input type="text" name="username" value="<?= htmlspecialchars($p->username ?? '') ?>" required class="border rounded px-2 py-1 w-full text-sm">
                                <input type="password" name="password" placeholder="Kosongkan jika tdk diubah" class="border rounded px-2 py-1 w-full text-sm">
                                <select name="role" required class="border rounded px-2 py-1 w-full text-sm">
                                    <option value="super_admin" <?= ($p->role ?? '') === 'super_admin' ? 'selected' : '' ?>>Super Admin</option>
                                    <option value="admin_produk" <?= ($p->role ?? '') === 'admin_produk' ? 'selected' : '' ?>>Admin Produk</option>
                                    <option value="admin_pesanan" <?= ($p->role ?? '') === 'admin_pesanan' ? 'selected' : '' ?>>Admin Pesanan</option>
                                </select>
                                <div class="flex gap-2">
                                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">Simpan</button>
                                    <button type="button" @click="editMode = false" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 py-1 rounded text-sm">Batal</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
