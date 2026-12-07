<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="promoPage()">
    <!-- Breadcrumb -->
    <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2">
            <li class="inline-flex items-center">
                <a href="<?= APP_URL ?>" class="hover:text-primary transition-colors">Beranda</a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <span class="text-gray-900 font-medium">Promo</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Editorial Header -->
    <div class="mb-12 text-center md:text-left">
        <h1 class="text-3xl md:text-4xl font-serif text-[#4f1122] mb-3"><?= htmlspecialchars($data['title'] ?? 'Promo & Diskon') ?></h1>
        <p class="text-gray-600 font-sans max-w-2xl">Temukan berbagai penawaran spesial dan voucher eksklusif yang kami kurasi khusus untuk Anda.</p>
    </div>

    <!-- Promo Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
        <?php if (empty($data['promos'])): ?>
            <div class="col-span-full py-12 text-center bg-gray-50 rounded-xl border border-gray-100">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-1">Tidak ada promo aktif</h3>
                <p class="text-gray-500">Saat ini belum ada promo yang tersedia. Silakan cek kembali nanti.</p>
            </div>
        <?php else: ?>
            <?php foreach ($data['promos'] as $p): ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col hover:shadow-md transition-shadow">
                    <div class="mb-4">
                        <?php if ($p->jenis_diskon === 'persen'): ?>
                            <span class="inline-block px-3 py-1 bg-[#4f1122]/10 text-[#4f1122] text-sm font-semibold rounded-full mb-3">
                                Diskon <?= htmlspecialchars($p->nilai_diskon) ?>%
                            </span>
                        <?php else: ?>
                            <span class="inline-block px-3 py-1 bg-[#4f1122]/10 text-[#4f1122] text-sm font-semibold rounded-full mb-3">
                                Potongan Rp <?= number_format($p->nilai_diskon, 0, ',', '.') ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="flex-grow">
                        <div class="border-2 border-dashed border-gray-300 bg-gray-50 rounded-lg p-4 text-center mb-4 relative group">
                            <span class="font-mono text-xl font-bold tracking-wider text-gray-800" id="kode-<?= $p->promo_id ?>">
                                <?= htmlspecialchars($p->kode_promo) ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100">
                        <div class="text-sm text-gray-500">
                            Berlaku sampai: <span class="font-medium text-gray-700"><?= date('d M Y', strtotime($p->tanggal_berakhir)) ?></span>
                        </div>
                        <button @click="copyCode('<?= htmlspecialchars($p->kode_promo) ?>')" class="text-[#4f1122] hover:text-[#3a0c19] font-medium text-sm flex items-center transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            Salin
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Toast Notification -->
    <div x-show="showToast" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform translate-y-2"
         class="fixed bottom-6 right-6 bg-gray-900 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-3 z-50"
         style="display: none;">
        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        <span x-text="toastMessage"></span>
    </div>
</div>

<script>
function promoPage() {
    return {
        showToast: false,
        toastMessage: '',
        copyCode(code) {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(code).then(() => {
                    this.showNotification('Kode ' + code + ' berhasil disalin!');
                });
            } else {
                // Fallback
                let textArea = document.createElement("textarea");
                textArea.value = code;
                textArea.style.position = "fixed";
                textArea.style.left = "-999999px";
                textArea.style.top = "-999999px";
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();
                try {
                    document.execCommand('copy');
                    this.showNotification('Kode ' + code + ' berhasil disalin!');
                } catch (err) {
                    this.showNotification('Gagal menyalin kode.');
                }
                textArea.remove();
            }
        },
        showNotification(msg) {
            this.toastMessage = msg;
            this.showToast = true;
            setTimeout(() => {
                this.showToast = false;
            }, 3000);
        }
    }
}
</script>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
