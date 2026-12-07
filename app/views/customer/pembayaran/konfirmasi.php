<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<script>const APP_URL = '<?= APP_URL ?>';</script>

<div class="max-w-[1360px] mx-auto px-gutter-mobile lg:px-margin py-space-lg" x-data="paymentCheck()">

    <!-- Success banner if status_bayar === 'berhasil' -->
    <?php if ($pembayaran->status_bayar === 'berhasil'): ?>
    <div class="bg-emerald-50 border border-emerald-200 p-4 rounded-xl mb-6 flex items-center gap-3">
        <span class="material-symbols-outlined text-emerald-600 text-2xl">check_circle</span>
        <div>
            <h3 class="font-medium text-emerald-800">Pembayaran Berhasil!</h3>
            <p class="text-sm text-emerald-700">Pesanan #<?= htmlspecialchars($pesanan->pesanan_id) ?> sedang diproses.</p>
        </div>
    </div>
    <?php endif; ?>

    <!-- Header -->
    <div class="mb-8 border-b border-outline-variant pb-6">
        <h1 class="font-headline-lg text-headline-lg font-serif text-primary">Konfirmasi Pesanan #<?= htmlspecialchars($pesanan->pesanan_id) ?></h1>
        <p class="text-on-surface-variant mt-2">Tanggal: <?= date('d F Y, H:i', strtotime($pesanan->tanggal_pesan)) ?> WIB</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">

        <!-- LEFT col-span-7 -->
        <div class="lg:col-span-7 space-y-space-md">

            <!-- Payment Status Card -->
            <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-outline-variant">

                <?php if ($pembayaran->metode === 'qris'): ?>
                    <?php if ($pembayaran->status_bayar === 'pending'): ?>
                        <!-- QR Code display -->
                        <h3 class="font-headline-sm text-headline-sm font-serif text-primary text-center">Scan QR Code untuk Membayar</h3>
                        <p class="text-center text-on-surface-variant mt-1">Gunakan aplikasi e-wallet atau m-banking Anda</p>
                        
                        <div class="flex justify-center my-8">
                            <?php if (!empty($pembayaran->qr_string)): ?>
                                <div class="bg-white p-4 rounded-xl shadow-md border border-outline-variant">
                                    <img src="<?= htmlspecialchars($pembayaran->qr_string) ?>" 
                                         alt="QRIS QR Code" class="w-64 h-64 object-contain">
                                </div>
                            <?php else: ?>
                                <div class="bg-error-container text-on-error-container p-6 rounded-xl">
                                    <p class="font-medium">QR Code tidak tersedia. Silakan hubungi admin.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <p class="text-center text-on-surface-variant text-sm font-mono bg-surface-container-low inline-block px-3 py-1 rounded mx-auto block w-fit">
                            Order ID: <?= htmlspecialchars($pembayaran->midtrans_order_id) ?>
                        </p>
                        
                        <?php if ($pembayaran->expired_at): ?>
                        <p class="text-center text-sm text-error mt-3 font-medium bg-error/5 py-2 px-4 rounded-full mx-auto w-fit">
                            Berlaku hingga: <?= date('d M Y, H:i', strtotime($pembayaran->expired_at)) ?> WIB
                        </p>
                        <?php endif; ?>

                        <!-- Cek Status Button -->
                        <div class="mt-8 text-center border-t border-outline-variant pt-6">
                            <button @click="checkPaymentStatus(<?= $pesanan->pesanan_id ?>)" 
                                    :disabled="checking"
                                    class="px-8 py-3.5 bg-primary-container hover:bg-primary text-on-primary rounded-xl font-label-md text-label-md uppercase tracking-wider transition-colors inline-flex items-center gap-2">
                                <span x-show="!checking">Cek Status Pembayaran</span>
                                <span x-show="checking" x-cloak class="flex items-center gap-2">
                                    <span class="material-symbols-outlined animate-spin text-sm">progress_activity</span>
                                    Mengecek...
                                </span>
                            </button>
                            <div x-show="statusMessage" x-transition class="mt-4 p-3 rounded-lg text-sm inline-block min-w-[250px]"
                                 :class="statusSuccess ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-surface-container-low text-on-surface-variant'" x-cloak>
                                <span x-text="statusMessage"></span>
                            </div>
                        </div>

                        <!-- Instructions -->
                        <div class="mt-8 bg-surface-container-low p-5 rounded-xl border border-outline-variant">
                            <h4 class="font-label-md text-label-md font-bold text-on-surface mb-3 uppercase tracking-wider">Cara Pembayaran QRIS</h4>
                            <ol class="list-decimal list-inside space-y-2 text-sm text-on-surface">
                                <li>Buka aplikasi e-wallet atau m-banking Anda</li>
                                <li>Pilih menu <span class="font-medium">Scan / Pay / QRIS</span></li>
                                <li>Arahkan kamera ke QR code di atas</li>
                                <li>Pastikan nominal yang muncul adalah <span class="font-semibold text-primary">Rp <?= number_format($pesanan->total_harga, 0, ',', '.') ?></span></li>
                                <li>Konfirmasi pembayaran di aplikasi Anda</li>
                                <li>Klik tombol "Cek Status Pembayaran" setelah berhasil membayar</li>
                            </ol>
                        </div>

                    <?php elseif ($pembayaran->status_bayar === 'berhasil'): ?>
                        <!-- Success state -->
                        <div class="text-center py-10">
                            <span class="material-symbols-outlined text-[64px] text-emerald-600 mb-2">verified</span>
                            <h3 class="font-headline-md text-headline-md font-serif text-primary mt-3">Pembayaran Berhasil Diterima</h3>
                            <p class="text-on-surface mt-2 text-lg">Pesanan Anda sedang diproses oleh tim kami.</p>
                            <a href="<?= APP_URL ?>/pesanan" class="mt-6 inline-block px-6 py-2.5 bg-primary text-on-primary rounded-xl font-medium">Lihat Pesanan Saya</a>
                        </div>

                    <?php elseif ($pembayaran->status_bayar === 'kedaluwarsa'): ?>
                        <!-- Expired state -->
                        <div class="text-center py-10">
                            <span class="material-symbols-outlined text-[64px] text-error mb-2">schedule</span>
                            <h3 class="font-headline-md text-headline-md font-serif text-error mt-3">Pembayaran Kedaluwarsa</h3>
                            <p class="text-on-surface mt-2">Waktu pembayaran untuk QR Code ini telah habis. Silakan buat pesanan baru.</p>
                            <a href="<?= APP_URL ?>/katalog" class="mt-6 inline-block px-6 py-2.5 bg-primary text-on-primary rounded-xl font-medium">Kembali ke Katalog</a>
                        </div>

                    <?php else: ?>
                        <!-- Failed/other state -->
                        <div class="text-center py-10">
                            <span class="material-symbols-outlined text-[64px] text-error mb-2">error</span>
                            <h3 class="font-headline-md text-headline-md font-serif text-error mt-3">Status Pembayaran: <?= ucfirst(htmlspecialchars($pembayaran->status_bayar)) ?></h3>
                            <p class="text-on-surface mt-2">Silakan hubungi admin atau buat pesanan baru.</p>
                        </div>
                    <?php endif; ?>

                <?php elseif ($pembayaran->metode === 'transfer'): ?>
                    <!-- Transfer Manual instructions -->
                    <div class="text-center mb-6">
                        <span class="material-symbols-outlined text-[48px] text-secondary">account_balance</span>
                        <h3 class="font-headline-sm text-headline-sm font-serif text-primary mt-2">Transfer Bank Manual</h3>
                        <p class="text-on-surface-variant">Silakan transfer ke rekening berikut:</p>
                    </div>
                    
                    <div class="bg-surface-container-low p-6 rounded-xl mt-4 border border-outline-variant text-center">
                        <div class="inline-block bg-white px-4 py-2 rounded shadow-sm border border-outline-variant mb-4">
                            <p class="font-bold text-lg text-primary">Bank BCA</p>
                        </div>
                        <p class="text-xl font-mono tracking-wider text-on-surface mb-1">1234 5678 90</p>
                        <p class="text-on-surface-variant">a.n. <span class="font-medium text-on-surface"><?= htmlspecialchars(\App\Core\Setting::get('site_name', 'DBStoreParfum')) ?></span></p>
                        
                        <div class="mt-6 pt-6 border-t border-outline-variant">
                            <p class="text-sm text-on-surface-variant mb-1">Total yang harus dibayar:</p>
                            <p class="font-headline-md text-headline-md font-serif text-primary font-bold">Rp <?= number_format($pesanan->total_harga, 0, ',', '.') ?></p>
                        </div>
                    </div>
                    
                    <div class="mt-6 bg-secondary-container text-on-secondary-container p-4 rounded-xl flex gap-3">
                        <span class="material-symbols-outlined shrink-0">info</span>
                        <div>
                            <p class="font-medium mb-1">Penting!</p>
                            <p class="text-sm">Setelah transfer, Anda <span class="font-bold">wajib konfirmasi manual</span> dengan mengirimkan bukti transfer via WhatsApp ke nomor: <span class="font-semibold">+62 812-3456-7890</span></p>
                            <a href="https://wa.me/6281234567890?text=Halo%20DBStoreParfum,%20saya%20ingin%20konfirmasi%20pembayaran%20untuk%20Order%20#<?= $pesanan->pesanan_id ?>" target="_blank" class="inline-flex items-center gap-2 mt-3 px-4 py-2 bg-[#25D366] text-white rounded-lg font-medium text-sm hover:bg-[#128C7E] transition-colors">
                                <span class="material-symbols-outlined text-sm">chat</span> WhatsApp Admin
                            </a>
                        </div>
                    </div>

                <?php elseif ($pembayaran->metode === 'e_wallet'): ?>
                    <!-- E-Wallet Manual -->
                    <div class="text-center mb-6">
                        <span class="material-symbols-outlined text-[48px] text-secondary">account_balance_wallet</span>
                        <h3 class="font-headline-sm text-headline-sm font-serif text-primary mt-2">Pembayaran E-Wallet Manual</h3>
                        <p class="text-on-surface-variant">Silakan transfer via GoPay, OVO, atau Dana ke nomor berikut:</p>
                    </div>
                    
                    <div class="bg-surface-container-low p-6 rounded-xl mt-4 border border-outline-variant text-center">
                        <div class="flex justify-center gap-2 mb-4">
                            <span class="px-3 py-1 bg-white border border-outline-variant rounded font-medium text-sm text-primary">GoPay</span>
                            <span class="px-3 py-1 bg-white border border-outline-variant rounded font-medium text-sm text-primary">OVO</span>
                            <span class="px-3 py-1 bg-white border border-outline-variant rounded font-medium text-sm text-primary">DANA</span>
                        </div>
                        <p class="text-xl font-mono tracking-wider text-on-surface mb-1">+62 812-3456-7890</p>
                        <p class="text-on-surface-variant">a.n. <span class="font-medium text-on-surface"><?= htmlspecialchars(\App\Core\Setting::get('site_name', 'DBStoreParfum')) ?></span></p>
                        
                        <div class="mt-6 pt-6 border-t border-outline-variant">
                            <p class="text-sm text-on-surface-variant mb-1">Total yang harus dibayar:</p>
                            <p class="font-headline-md text-headline-md font-serif text-primary font-bold">Rp <?= number_format($pesanan->total_harga, 0, ',', '.') ?></p>
                        </div>
                    </div>
                    
                    <div class="mt-6 bg-secondary-container text-on-secondary-container p-4 rounded-xl flex gap-3">
                        <span class="material-symbols-outlined shrink-0">info</span>
                        <div>
                            <p class="font-medium mb-1">Penting!</p>
                            <p class="text-sm">Setelah pembayaran berhasil, Anda <span class="font-bold">wajib konfirmasi manual</span> dengan mengirimkan bukti via WhatsApp.</p>
                            <a href="https://wa.me/6281234567890?text=Halo%20DBStoreParfum,%20saya%20ingin%20konfirmasi%20pembayaran%20e-wallet%20untuk%20Order%20#<?= $pesanan->pesanan_id ?>" target="_blank" class="inline-flex items-center gap-2 mt-3 px-4 py-2 bg-[#25D366] text-white rounded-lg font-medium text-sm hover:bg-[#128C7E] transition-colors">
                                <span class="material-symbols-outlined text-sm">chat</span> WhatsApp Admin
                            </a>
                        </div>
                    </div>

                <?php elseif ($pembayaran->metode === 'cod'): ?>
                    <!-- COD -->
                    <div class="text-center py-10">
                        <div class="inline-flex items-center justify-center w-20 h-20 bg-secondary-container rounded-full mb-4">
                            <span class="material-symbols-outlined text-[40px] text-on-secondary-container">local_shipping</span>
                        </div>
                        <h3 class="font-headline-md text-headline-md font-serif text-primary">Pesanan COD Berhasil Dibuat</h3>
                        <p class="text-on-surface mt-3 text-lg">Terima kasih! Pesanan Anda segera diproses untuk pengiriman.</p>
                        
                        <div class="mt-8 bg-surface-container-low p-6 rounded-xl border border-outline-variant inline-block text-left">
                            <p class="text-sm text-on-surface-variant mb-1">Siapkan uang tunai pas sebesar:</p>
                            <p class="font-headline-md text-headline-md font-serif text-primary font-bold mb-4">Rp <?= number_format($pesanan->total_harga, 0, ',', '.') ?></p>
                            <div class="flex items-start gap-2 text-sm text-on-surface bg-white p-3 rounded border border-outline-variant">
                                <span class="material-symbols-outlined text-secondary text-sm shrink-0 mt-0.5">warning</span>
                                <p>Mohon siapkan uang pas dan bayarkan langsung kepada kurir <span class="font-semibold"><?= htmlspecialchars($pengiriman->kurir) ?></span> saat barang tiba di lokasi.</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- RIGHT col-span-5: Order Details -->
        <div class="lg:col-span-5 space-y-space-md">
            
            <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm border border-outline-variant">
                <div class="flex justify-between items-center mb-6 pb-4 border-b border-outline-variant">
                    <h3 class="font-headline-sm text-headline-sm font-serif text-primary">Detail Pesanan</h3>
                    <?php
                        $statusColors = [
                            'pending' => 'bg-surface-variant text-on-surface-variant',
                            'diproses' => 'bg-secondary-container text-on-secondary-container',
                            'dikirim' => 'bg-primary-container text-on-primary-container',
                            'selesai' => 'bg-emerald-100 text-emerald-800',
                            'dibatalkan' => 'bg-error-container text-on-error-container'
                        ];
                        $statusClass = $statusColors[$pesanan->status_pesanan] ?? $statusColors['pending'];
                    ?>
                    <span class="px-3 py-1 rounded-full text-xs font-label-caps uppercase tracking-wider font-semibold <?= $statusClass ?>">
                        <?= htmlspecialchars($pesanan->status_pesanan) ?>
                    </span>
                </div>
                
                <!-- Items list -->
                <div class="space-y-4 mb-6 max-h-80 overflow-y-auto pr-2">
                    <?php foreach ($detailItems as $item): ?>
                    <div class="flex gap-4 items-start">
                        <?php if (!empty($item->gambar)): ?>
                            <img src="<?= htmlspecialchars($item->gambar) ?>" alt="<?= htmlspecialchars($item->nama_parfum) ?>" class="w-16 h-16 object-cover rounded-lg border border-outline-variant bg-surface-container-low shrink-0">
                        <?php else: ?>
                            <div class="w-16 h-16 bg-surface-variant rounded-lg border border-outline-variant flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-on-surface-variant">image</span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-sm text-on-surface truncate"><?= htmlspecialchars($item->brand) ?></p>
                            <p class="text-sm text-on-surface truncate"><?= htmlspecialchars($item->nama_parfum) ?> (<?= htmlspecialchars($item->ukuran_ml) ?>ml)</p>
                            <p class="text-xs text-on-surface-variant mt-1">Rp <?= number_format($item->harga_satuan, 0, ',', '.') ?> x <?= htmlspecialchars($item->jumlah) ?></p>
                        </div>
                        <div class="font-medium text-sm text-on-surface shrink-0 text-right">
                            Rp <?= number_format($item->subtotal, 0, ',', '.') ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Financials -->
                <div class="space-y-2 py-4 border-t border-outline-variant text-sm text-on-surface">
                    <div class="flex justify-between">
                        <span class="text-on-surface-variant">Subtotal Produk</span>
                        <span>Rp <?= number_format($pesanan->total_harga - $pengiriman->ongkir, 0, ',', '.') ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-on-surface-variant">Ongkos Kirim</span>
                        <span>Rp <?= number_format($pengiriman->ongkir, 0, ',', '.') ?></span>
                    </div>
                </div>
                
                <div class="flex justify-between items-center py-4 border-t border-outline-variant mb-6">
                    <span class="font-medium text-on-surface">Total</span>
                    <span class="font-headline-sm text-headline-sm font-serif text-primary font-bold">Rp <?= number_format($pesanan->total_harga, 0, ',', '.') ?></span>
                </div>

                <!-- Pengiriman info -->
                <div class="bg-surface-container-low p-4 rounded-lg border border-outline-variant">
                    <h4 class="font-label-md text-label-md font-bold mb-2 uppercase tracking-wider text-on-surface">Informasi Pengiriman</h4>
                    <p class="text-sm font-medium text-on-surface mb-1">Kurir: <?= htmlspecialchars($pengiriman->kurir) ?></p>
                    <p class="text-sm text-on-surface-variant leading-relaxed"><?= nl2br(htmlspecialchars($pengiriman->alamat_tujuan)) ?></p>
                </div>
            </div>

            <a href="<?= APP_URL ?>/pesanan" class="block w-full py-3.5 bg-surface-container hover:bg-surface-container-high border border-outline-variant text-on-surface rounded-xl font-label-md text-label-md text-center uppercase tracking-wider transition-colors mt-4">
                Lihat Semua Pesanan
            </a>
        </div>
    </div>
</div>

<!-- Alpine.js component for payment status check -->
<script>
function paymentCheck() {
    return {
        checking: false,
        statusMessage: '',
        statusSuccess: false,
        async checkPaymentStatus(pesananId) {
            if (this.checking) return;
            this.checking = true;
            this.statusMessage = '';
            
            try {
                const formData = new FormData();
                formData.append('pesanan_id', pesananId);
                
                const resp = await fetch(APP_URL + '/pembayaran/cek-status', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                });
                
                if (!resp.ok) {
                    throw new Error('Network response was not ok');
                }
                
                const data = await resp.json();
                this.statusMessage = data.message || 'Status berhasil dicek.';
                this.statusSuccess = data.status_bayar === 'berhasil';
                
                if (this.statusSuccess) {
                    // Reload page to show success state after short delay
                    setTimeout(() => window.location.reload(), 2000);
                }
            } catch (e) {
                this.statusMessage = 'Gagal mengecek status. Silakan coba lagi nanti.';
                this.statusSuccess = false;
            } finally {
                this.checking = false;
            }
        }
    };
}
</script>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
