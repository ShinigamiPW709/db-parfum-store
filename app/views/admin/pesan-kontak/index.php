<?php require VIEW_PATH . '/admin/partials/header.php'; ?>

<div x-data="pesanKontakApp()">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Pesan Kontak Masuk</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola pertanyaan, konsultasi parfum, dan masukan dari pengunjung website.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= APP_URL ?>/kontak" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                <span>Lihat Form Kontak</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Pesan</p>
                <p class="text-2xl font-bold text-slate-800 mt-1"><?= $counts['semua'] ?? 0 ?></p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center">
                <span class="material-symbols-outlined">forum</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-amber-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-amber-700 uppercase tracking-wider">Belum Dibaca</p>
                <p class="text-2xl font-bold text-amber-600 mt-1"><?= $counts['belum_dibaca'] ?? 0 ?></p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <span class="material-symbols-outlined">mark_email_unread</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-blue-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-blue-700 uppercase tracking-wider">Sudah Dibaca</p>
                <p class="text-2xl font-bold text-blue-600 mt-1"><?= $counts['sudah_dibaca'] ?? 0 ?></p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <span class="material-symbols-outlined">drafts</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-emerald-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-emerald-700 uppercase tracking-wider">Dibalas / Selesai</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1"><?= $counts['dibalas'] ?? 0 ?></p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <span class="material-symbols-outlined">task_alt</span>
            </div>
        </div>
    </div>

    <!-- Filter Tabs & Search Bar -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm mb-6 p-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <!-- Status Tabs -->
            <div class="flex flex-wrap items-center gap-1.5">
                <?php
                $tabs = [
                    '' => ['label' => 'Semua', 'count' => $counts['semua'] ?? 0],
                    'belum_dibaca' => ['label' => 'Belum Dibaca', 'count' => $counts['belum_dibaca'] ?? 0],
                    'sudah_dibaca' => ['label' => 'Sudah Dibaca', 'count' => $counts['sudah_dibaca'] ?? 0],
                    'dibalas' => ['label' => 'Dibalas', 'count' => $counts['dibalas'] ?? 0],
                ];
                foreach ($tabs as $key => $tab):
                    $isActive = ($statusFilter === $key);
                    $queryStr = http_build_query(array_filter(['status' => $key, 'q' => $search]));
                ?>
                    <a href="<?= APP_URL ?>/admin/pesan-kontak<?= $queryStr ? '?' . $queryStr : '' ?>" 
                       class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs font-medium transition-all <?= $isActive ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">
                        <span><?= $tab['label'] ?></span>
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold <?= $isActive ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' ?>">
                            <?= $tab['count'] ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Search Form -->
            <form action="<?= APP_URL ?>/admin/pesan-kontak" method="GET" class="flex items-center gap-2">
                <?php if (!empty($statusFilter)): ?>
                    <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>">
                <?php endif; ?>
                <div class="relative w-full md:w-64">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
                    <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari pesan atau nama..." 
                           class="w-full pl-9 pr-3 py-1.5 text-xs bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all">
                </div>
                <button type="submit" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-medium rounded-lg transition-colors">
                    Cari
                </button>
                <?php if (!empty($search)): ?>
                    <a href="<?= APP_URL ?>/admin/pesan-kontak<?= !empty($statusFilter) ? '?status=' . htmlspecialchars($statusFilter) : '' ?>" 
                       class="px-2 py-1.5 text-slate-500 hover:text-slate-800 text-xs transition-colors" title="Reset Pencarian">
                        Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left">
                <thead class="bg-slate-50 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3 w-12 text-center">No</th>
                        <th class="px-5 py-3">Pengirim</th>
                        <th class="px-5 py-3">Subjek & Pesan</th>
                        <th class="px-5 py-3 text-center">Status</th>
                        <th class="px-5 py-3 whitespace-nowrap">Waktu</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (empty($pesan)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <span class="material-symbols-outlined text-[48px] text-slate-300 mb-2">inbox</span>
                                    <p class="font-medium text-slate-600">Belum ada pesan kontak masuk.</p>
                                    <p class="text-xs text-slate-400 mt-1">Pesan dari pengunjung di form kontak akan muncul di sini.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pesan as $idx => $p): 
                            $phoneClean = preg_replace('/[^0-9]/', '', $p->telepon ?? '');
                            if (str_starts_with($phoneClean, '0')) {
                                $phoneClean = '62' . substr($phoneClean, 1);
                            }
                            $jsonData = htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8');
                        ?>
                            <tr class="hover:bg-slate-50/80 transition-colors <?= $p->status === 'belum_dibaca' ? 'bg-amber-50/30 font-medium' : '' ?>">
                                <td class="px-5 py-4 text-center text-xs text-slate-400 font-mono">
                                    <?= $idx + 1 ?>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold text-slate-800"><?= htmlspecialchars($p->nama) ?></span>
                                        <a href="mailto:<?= htmlspecialchars($p->email) ?>" class="text-xs text-slate-500 hover:text-primary transition-colors flex items-center gap-1 mt-0.5">
                                            <span class="material-symbols-outlined text-[13px]">mail</span>
                                            <?= htmlspecialchars($p->email) ?>
                                        </a>
                                        <?php if (!empty($p->telepon)): ?>
                                            <a href="https://wa.me/<?= htmlspecialchars($phoneClean) ?>" target="_blank" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium flex items-center gap-1 mt-0.5">
                                                <span class="material-symbols-outlined text-[13px]">chat</span>
                                                <?= htmlspecialchars($p->telepon) ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-5 py-4 max-w-md">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-slate-800 truncate"><?= htmlspecialchars($p->subjek ?: '(Tanpa Subjek)') ?></span>
                                        <p class="text-xs text-slate-500 line-clamp-2 mt-0.5 font-normal"><?= htmlspecialchars($p->pesan) ?></p>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <?php if ($p->status === 'belum_dibaca'): ?>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Baru
                                        </span>
                                    <?php elseif ($p->status === 'sudah_dibaca'): ?>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <span class="material-symbols-outlined text-[14px]">done</span>
                                            Dibaca
                                        </span>
                                    <?php elseif ($p->status === 'dibalas'): ?>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                            <span class="material-symbols-outlined text-[14px]">done_all</span>
                                            Dibalas
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-500">
                                    <div><?= date('d M Y', strtotime($p->created_at)) ?></div>
                                    <div class="text-[11px] text-slate-400"><?= date('H:i', strtotime($p->created_at)) ?> WIB</div>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1">
                                        <!-- Open Detail Modal -->
                                        <button type="button" @click="openModal(<?= $jsonData ?>)" 
                                                class="p-1.5 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors" title="Lihat Detail Pesan">
                                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                                        </button>

                                        <!-- WhatsApp Quick Link -->
                                        <?php if (!empty($p->telepon)): ?>
                                            <a href="https://wa.me/<?= htmlspecialchars($phoneClean) ?>?text=<?= urlencode('Halo ' . $p->nama . ', terima kasih telah menghubungi DBStoreParfum mengenai: ' . ($p->subjek ?: 'pertanyaan Anda')) ?>" target="_blank"
                                               class="p-1.5 text-emerald-600 hover:text-emerald-700 hover:bg-emerald-50 rounded-lg transition-colors" title="Balas via WhatsApp">
                                                <span class="material-symbols-outlined text-[18px]">chat</span>
                                            </a>
                                        <?php endif; ?>

                                        <!-- Email Quick Link -->
                                        <a href="mailto:<?= htmlspecialchars($p->email) ?>?subject=<?= urlencode('Re: ' . ($p->subjek ?: 'Pesan Kontak DBStoreParfum')) ?>" 
                                           class="p-1.5 text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors" title="Balas via Email">
                                            <span class="material-symbols-outlined text-[18px]">mail</span>
                                        </a>

                                        <!-- Delete Button -->
                                        <form action="<?= APP_URL ?>/admin/pesan-kontak/hapus/<?= $p->pesan_id ?>" method="POST" class="inline" onsubmit="return confirm('Hapus pesan dari <?= htmlspecialchars(addslashes($p->nama)) ?>?');">
                                            <button type="submit" class="p-1.5 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors" title="Hapus Pesan">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Detail & Reply Modal -->
    <div x-show="isModalOpen" 
         style="display: none;"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        
        <div @click.away="closeModal()" 
             class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl border border-slate-200 overflow-hidden transform transition-all flex flex-col max-h-[90vh]">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-slate-200 text-slate-700 flex items-center justify-center">
                        <span class="material-symbols-outlined">mail</span>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-800" x-text="activePesan?.nama"></h3>
                        <p class="text-xs text-slate-500" x-text="formatDate(activePesan?.created_at)"></p>
                    </div>
                </div>
                <button type="button" @click="closeModal()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-200 transition-colors">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="p-6 overflow-y-auto space-y-5 flex-1">
                <!-- Contact Meta Card -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 bg-slate-50 rounded-xl border border-slate-200 text-xs">
                    <div>
                        <span class="text-slate-400 block font-medium">Email:</span>
                        <a :href="'mailto:' + activePesan?.email" class="text-primary font-medium hover:underline break-all" x-text="activePesan?.email"></a>
                    </div>
                    <div>
                        <span class="text-slate-400 block font-medium">WhatsApp / Telepon:</span>
                        <span class="font-medium text-slate-700" x-text="activePesan?.telepon || '-'"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block font-medium">Status Saat Ini:</span>
                        <span class="inline-block mt-0.5 font-semibold" 
                              :class="{
                                  'text-amber-600': activePesan?.status === 'belum_dibaca',
                                  'text-blue-600': activePesan?.status === 'sudah_dibaca',
                                  'text-emerald-600': activePesan?.status === 'dibalas'
                              }"
                              x-text="statusLabel(activePesan?.status)">
                        </span>
                    </div>
                </div>

                <!-- Subject & Message -->
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Subjek</label>
                    <div class="text-base font-semibold text-slate-900" x-text="activePesan?.subjek || '(Tanpa Subjek)'"></div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Isi Pesan</label>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-sm text-slate-800 whitespace-pre-wrap leading-relaxed" x-text="activePesan?.pesan"></div>
                </div>

                <!-- Existing Reply Note if any -->
                <template x-if="activePesan?.balasan">
                    <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-200">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-xs font-bold text-emerald-900 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">task_alt</span>
                                Catatan Balasan Admin
                            </span>
                            <span class="text-[11px] text-emerald-700" x-text="formatDate(activePesan?.dibalas_at)"></span>
                        </div>
                        <p class="text-xs text-emerald-900 whitespace-pre-wrap leading-relaxed" x-text="activePesan?.balasan"></p>
                    </div>
                </template>

                <!-- Quick Actions Toolbar -->
                <div class="pt-2 border-t border-slate-200">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Aksi Cepat Respon</label>
                    <div class="flex flex-wrap gap-2">
                        <template x-if="activePesan?.telepon">
                            <a :href="getWhatsAppUrl()" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg shadow-sm transition-colors">
                                <span class="material-symbols-outlined text-[16px]">chat</span>
                                Chat WhatsApp
                            </a>
                        </template>
                        <a :href="getEmailUrl()" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[16px]">mail</span>
                            Buka Email (mailto)
                        </a>
                        
                        <!-- Toggle Status form -->
                        <template x-if="activePesan?.status !== 'sudah_dibaca'">
                            <form :action="'<?= APP_URL ?>/admin/pesan-kontak/status/' + activePesan?.pesan_id" method="POST" class="inline">
                                <input type="hidden" name="status" value="sudah_dibaca">
                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">drafts</span>
                                    Tandai Sudah Dibaca
                                </button>
                            </form>
                        </template>
                        <template x-if="activePesan?.status !== 'belum_dibaca'">
                            <form :action="'<?= APP_URL ?>/admin/pesan-kontak/status/' + activePesan?.pesan_id" method="POST" class="inline">
                                <input type="hidden" name="status" value="belum_dibaca">
                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">mark_email_unread</span>
                                    Tandai Belum Dibaca
                                </button>
                            </form>
                        </template>
                    </div>
                </div>

                <!-- Form Catat Balasan -->
                <form :action="'<?= APP_URL ?>/admin/pesan-kontak/balas/' + activePesan?.pesan_id" method="POST" class="space-y-3 pt-2 border-t border-slate-200">
                    <label for="modal-balasan" class="block text-xs font-semibold text-slate-700">Catat Respon / Balasan Admin</label>
                    <textarea id="modal-balasan" name="balasan" rows="3" placeholder="Tuliskan catatan bagaimana Anda merespons pelanggan ini (misal: 'Sudah dihubungi via WhatsApp perihal varian decant')..." class="w-full text-xs p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary resize-none" x-text="activePesan?.balasan || ''"></textarea>
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[16px]">save</span>
                            Simpan & Tandai Dibalas
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Modal Footer -->
            <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end">
                <button type="button" @click="closeModal()" class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-medium rounded-lg transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function pesanKontakApp() {
    return {
        isModalOpen: false,
        activePesan: null,

        openModal(item) {
            this.activePesan = item;
            this.isModalOpen = true;

            // Auto-update to 'sudah_dibaca' if currently 'belum_dibaca'
            if (item.status === 'belum_dibaca') {
                fetch('<?= APP_URL ?>/admin/pesan-kontak/status/' + item.pesan_id, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: 'status=sudah_dibaca'
                }).then(() => {
                    item.status = 'sudah_dibaca';
                }).catch(err => console.error(err));
            }
        },

        closeModal() {
            this.isModalOpen = false;
            this.activePesan = null;
        },

        formatDate(dateStr) {
            if (!dateStr) return '-';
            const d = new Date(dateStr);
            return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) + ' WIB';
        },

        statusLabel(status) {
            if (status === 'belum_dibaca') return 'Belum Dibaca (Baru)';
            if (status === 'sudah_dibaca') return 'Sudah Dibaca';
            if (status === 'dibalas') return 'Dibalas / Selesai';
            return status || '-';
        },

        cleanPhone(phone) {
            if (!phone) return '';
            let cleaned = phone.replace(/[^0-9]/g, '');
            if (cleaned.startsWith('0')) {
                cleaned = '62' + cleaned.substring(1);
            }
            return cleaned;
        },

        getWhatsAppUrl() {
            if (!this.activePesan?.telepon) return '#';
            const phone = this.cleanPhone(this.activePesan.telepon);
            const nama = encodeURIComponent(this.activePesan.nama || 'Pelanggan');
            const subjek = encodeURIComponent(this.activePesan.subjek || 'pertanyaan Anda');
            const text = `Halo Kak ${nama}, terima kasih telah menghubungi DBStoreParfum mengenai "${subjek}". Kami siap membantu:`;
            return `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
        },

        getEmailUrl() {
            if (!this.activePesan?.email) return '#';
            const email = this.activePesan.email;
            const subjek = encodeURIComponent('Re: ' + (this.activePesan.subjek || 'Pesan Kontak DBStoreParfum'));
            return `mailto:${email}?subject=${subjek}`;
        }
    }
}
</script>

<?php require VIEW_PATH . '/admin/partials/footer.php'; ?>
