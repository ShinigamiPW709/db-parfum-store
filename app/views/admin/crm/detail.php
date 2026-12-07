<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div class="px-6 py-6">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <a href="<?= APP_URL ?>/admin/crm" class="text-sm text-gray-500 hover:text-indigo-600 flex items-center mb-2">
                &larr; Kembali ke CRM
            </a>
            <h1 class="text-2xl font-semibold text-gray-800">Profil Pelanggan</h1>
        </div>
    </div>

    <!-- Profile Header Card -->
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="p-6 flex items-center">
            <div class="h-20 w-20 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 text-3xl font-bold">
                <?= strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $pelanggan->nama), 0, 2) ?: 'PL') ?>
            </div>
            <div class="ml-6 flex-1">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($pelanggan->nama) ?></h2>
                        <p class="text-sm text-gray-500 mt-1">Member sejak <?= date('d M Y', strtotime($pelanggan->created_at)) ?></p>
                    </div>
                    <div>
                        <?php if ($pelanggan->status === 'aktif'): ?>
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                        <?php else: ?>
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">Nonaktif</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <?= htmlspecialchars($pelanggan->email) ?>
                    </div>
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <?= htmlspecialchars($pelanggan->no_telepon ?? '-') ?>
                    </div>
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="truncate" title="<?= htmlspecialchars($pelanggan->alamat ?? '-') ?>"><?= htmlspecialchars($pelanggan->alamat ?? '-') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-medium text-gray-500">Total Pesanan</h3>
            <p class="mt-2 text-3xl font-bold text-gray-900"><?= $aggregate->total_pesanan ?></p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-medium text-gray-500">Total Belanja (Selesai)</h3>
            <p class="mt-2 text-3xl font-bold text-indigo-600">Rp <?= number_format($aggregate->total_belanja, 0, ',', '.') ?></p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-medium text-gray-500">Rata-rata Rating</h3>
            <div class="mt-2 flex items-center">
                <p class="text-3xl font-bold text-yellow-500 mr-2"><?= number_format($aggregate->avg_rating, 1) ?></p>
                <div class="flex text-yellow-400">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                        <svg class="w-6 h-6 <?= $i <= round($aggregate->avg_rating) ? 'text-yellow-400' : 'text-gray-300' ?>" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Pesanan & Testimoni -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Riwayat Pesanan -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-800">Riwayat Pesanan</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($pesananList)): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada pesanan</td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($pesananList as $pesanan): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">#<?= $pesanan->pesanan_id ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= date('d M Y H:i', strtotime($pesanan->tanggal_pesan)) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp <?= number_format($pesanan->total_harga, 0, ',', '.') ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            <?= $pesanan->status_pesanan == 'selesai' ? 'bg-green-100 text-green-800' : 
                                               ($pesanan->status_pesanan == 'dibatalkan' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') ?>">
                                            <?= ucfirst($pesanan->status_pesanan) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= htmlspecialchars($pesanan->metode ?? '-') ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Testimoni -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-800">Testimoni</h2>
                </div>
                <div class="divide-y divide-gray-200">
                    <?php if (empty($testimoniList)): ?>
                        <div class="px-6 py-4 text-center text-sm text-gray-500">Belum ada testimoni</div>
                    <?php else: ?>
                        <?php foreach ($testimoniList as $testimoni): ?>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="text-md font-medium text-gray-900"><?= htmlspecialchars($testimoni->nama_parfum) ?></h4>
                                <span class="text-sm text-gray-500"><?= date('d M Y', strtotime($testimoni->created_at)) ?></span>
                            </div>
                            <div class="flex text-yellow-400 mb-2">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <svg class="w-4 h-4 <?= $i <= $testimoni->rating ? 'text-yellow-400' : 'text-gray-300' ?>" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                <?php endfor; ?>
                            </div>
                            <p class="text-sm text-gray-600">"<?= htmlspecialchars($testimoni->isi_testimoni) ?>"</p>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right: Timeline -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-800">Timeline Aktivitas</h2>
                </div>
                <div class="p-6">
                    <?php if (empty($timeline)): ?>
                        <p class="text-sm text-gray-500 text-center">Belum ada aktivitas</p>
                    <?php else: ?>
                        <div class="flow-root">
                            <ul class="-mb-8">
                                <?php foreach ($timeline as $index => $event): ?>
                                <li>
                                    <div class="relative pb-8">
                                        <?php if ($index !== count($timeline) - 1): ?>
                                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                        <?php endif; ?>
                                        <div class="relative flex space-x-3">
                                            <div>
                                                <span class="h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white <?= $event->type === 'pesanan' ? 'bg-indigo-500' : 'bg-yellow-500' ?>">
                                                    <?php if ($event->type === 'pesanan'): ?>
                                                        <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                                    <?php else: ?>
                                                        <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                            <div class="min-w-0 flex-1 pt-1 flex justify-between space-x-4">
                                                <div>
                                                    <p class="text-sm text-gray-900 font-medium"><?= htmlspecialchars($event->title) ?></p>
                                                    <p class="text-sm text-gray-500"><?= $event->description ?></p>
                                                </div>
                                                <div class="text-right text-xs whitespace-nowrap text-gray-500">
                                                    <?= date('d M', strtotime($event->date)) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
    </div>
</div>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
