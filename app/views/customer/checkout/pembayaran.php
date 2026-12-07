<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<div class="max-w-[1360px] mx-auto px-gutter-mobile lg:px-margin py-space-lg">
    <!-- Breadcrumb -->
    <nav class="text-sm text-on-surface-variant mb-4">
        <a href="<?= APP_URL ?>" class="hover:text-primary">Beranda</a> / 
        <a href="<?= APP_URL ?>/keranjang" class="hover:text-primary">Keranjang</a> / 
        <a href="<?= APP_URL ?>/checkout" class="hover:text-primary">Checkout</a> / 
        <span class="text-on-surface">Pembayaran</span>
    </nav>

    <!-- Step indicator -->
    <div class="mb-8">
        <p class="font-label-caps text-label-caps uppercase tracking-wider text-secondary mb-2">Tahap 03 dari 03</p>
        <h1 class="font-headline-lg text-headline-lg font-serif text-primary">Pilih Metode Pembayaran</h1>
    </div>

    <form method="POST" action="<?= APP_URL ?>/checkout/pembayaran/bayar">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
            
            <!-- LEFT col-span-7: Payment Methods -->
            <div class="lg:col-span-7 space-y-space-md">
                
                <!-- Ringkasan Alamat (read-only) -->
                <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-outline-variant">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-headline-sm text-headline-sm font-serif text-primary">Alamat Pengiriman</h3>
                        <a href="<?= APP_URL ?>/checkout" class="text-primary text-sm underline font-medium">Ubah</a>
                    </div>
                    <div class="text-body-md text-on-surface space-y-2">
                        <p class="font-medium"><?= htmlspecialchars($alamat['nama_penerima']) ?> <span class="font-normal text-on-surface-variant">(<?= htmlspecialchars($alamat['no_telepon']) ?>)</span></p>
                        <p><?= htmlspecialchars($alamat['alamat']) ?></p>
                        <p><?= htmlspecialchars($alamat['kota']) ?> <?= htmlspecialchars($alamat['kode_pos']) ?></p>
                        <div class="mt-4 pt-4 border-t border-outline-variant">
                            <p class="font-medium">Kurir: <span class="font-normal"><?= htmlspecialchars($kurir['nama']) ?> - <?= htmlspecialchars($kurir['estimasi']) ?> (Rp <?= number_format($kurir['ongkir'], 0, ',', '.') ?>)</span></p>
                        </div>
                    </div>
                </div>

                <!-- Metode Pembayaran -->
                <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-outline-variant" x-data="{metode: 'qris'}">
                    <h3 class="font-headline-sm text-headline-sm font-serif text-primary mb-4">Metode Pembayaran</h3>

                    <div class="space-y-3">
                        <!-- QRIS (Midtrans) -->
                        <label class="flex items-start p-4 border rounded-lg cursor-pointer transition-colors"
                               :class="metode === 'qris' ? 'border-primary bg-primary/5' : 'border-outline-variant hover:bg-surface-container-low'">
                            <input type="radio" name="metode_bayar" value="qris" x-model="metode" class="mt-1 mr-3 text-primary focus:ring-primary">
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-on-surface">QRIS</span>
                                    <span class="text-xs px-2 py-1 bg-secondary-container text-on-secondary rounded-full font-medium">Rekomendasi</span>
                                </div>
                                <p class="text-sm text-on-surface-variant mt-1">Scan QR dari aplikasi e-wallet atau m-banking manapun</p>
                            </div>
                        </label>

                        <!-- Transfer Bank Manual -->
                        <label class="flex items-start p-4 border rounded-lg cursor-pointer transition-colors"
                               :class="metode === 'transfer' ? 'border-primary bg-primary/5' : 'border-outline-variant hover:bg-surface-container-low'">
                            <input type="radio" name="metode_bayar" value="transfer" x-model="metode" class="mt-1 mr-3 text-primary focus:ring-primary">
                            <div class="flex-1">
                                <span class="font-medium text-on-surface block">Transfer Bank Manual</span>
                                <p class="text-sm text-on-surface-variant mt-1">Konfirmasi manual setelah transfer</p>
                            </div>
                        </label>

                        <!-- E-Wallet Manual -->
                        <label class="flex items-start p-4 border rounded-lg cursor-pointer transition-colors"
                               :class="metode === 'e_wallet' ? 'border-primary bg-primary/5' : 'border-outline-variant hover:bg-surface-container-low'">
                            <input type="radio" name="metode_bayar" value="e_wallet" x-model="metode" class="mt-1 mr-3 text-primary focus:ring-primary">
                            <div class="flex-1">
                                <span class="font-medium text-on-surface block">E-Wallet (GoPay/OVO/Dana)</span>
                                <p class="text-sm text-on-surface-variant mt-1">Konfirmasi manual setelah pembayaran</p>
                            </div>
                        </label>

                        <!-- COD -->
                        <?php if (isset($codAvailable) && $codAvailable): ?>
                        <label class="flex items-start p-4 border rounded-lg cursor-pointer transition-colors"
                               :class="metode === 'cod' ? 'border-primary bg-primary/5' : 'border-outline-variant hover:bg-surface-container-low'">
                            <input type="radio" name="metode_bayar" value="cod" x-model="metode" class="mt-1 mr-3 text-primary focus:ring-primary">
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-on-surface">COD (Bayar di Tempat)</span>
                                    <span class="text-xs px-2 py-1 bg-secondary-container text-on-secondary rounded-full font-medium">Khusus <?= htmlspecialchars($kurir['nama']) ?></span>
                                </div>
                                <p class="text-sm text-on-surface-variant mt-1">Bayar tunai kepada kurir saat barang diterima</p>
                            </div>
                        </label>
                        <?php endif; ?>
                    </div>

                    <!-- Info Panels -->
                    <div x-show="metode === 'qris'" x-cloak class="mt-4 bg-surface-container-low p-4 rounded-lg border border-outline-variant">
                        <p class="text-sm text-on-surface mb-2">Pembayaran via QRIS akan menghasilkan QR code yang bisa di-scan dari aplikasi e-wallet atau m-banking apapun (GoPay, OVO, Dana, LinkAja, BCA Mobile, dll).</p>
                        <p class="text-sm font-medium text-error">QR berlaku 15 menit setelah dibuat.</p>
                    </div>

                    <div x-show="metode === 'transfer' || metode === 'e_wallet'" x-cloak class="mt-4 bg-surface-container-low p-4 rounded-lg border border-outline-variant">
                        <p class="text-sm text-on-surface">Setelah membuat pesanan, Anda akan mendapatkan instruksi pembayaran. Konfirmasi pembayaran dilakukan secara manual via WhatsApp.</p>
                    </div>

                    <div x-show="metode === 'cod'" x-cloak class="mt-4 bg-surface-container-low p-4 rounded-lg border border-outline-variant">
                        <p class="text-sm text-on-surface">Bayar tunai saat barang diterima. Pastikan menyiapkan uang pas.</p>
                    </div>
                </div>
            </div>

            <!-- RIGHT col-span-5: Order Summary (sticky) -->
            <div class="lg:col-span-5 lg:sticky lg:top-24">
                <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm border border-outline-variant">
                    <h3 class="font-headline-sm text-headline-sm font-serif text-primary mb-4 pb-4 border-b border-outline-variant">Ringkasan Pesanan</h3>

                    <!-- Item list compact -->
                    <div class="space-y-3 mb-4 max-h-60 overflow-y-auto">
                        <?php foreach ($items as $item): ?>
                        <div class="flex justify-between text-sm text-on-surface">
                            <div class="flex-1 pr-4">
                                <span class="font-medium"><?= htmlspecialchars($item->brand) ?></span> 
                                <?= htmlspecialchars($item->nama_parfum) ?> (<?= htmlspecialchars($item->ukuran_ml) ?>ml)
                                <div class="text-on-surface-variant mt-0.5">x<?= htmlspecialchars($item->jumlah) ?></div>
                            </div>
                            <div class="font-medium text-right whitespace-nowrap">
                                Rp <?= number_format($item->harga * $item->jumlah, 0, ',', '.') ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Lines -->
                    <div class="space-y-2 py-4 border-t border-outline-variant text-sm text-on-surface">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Ongkos Kirim (<?= htmlspecialchars($kurir['nama']) ?>)</span>
                            <span>Rp <?= number_format($ongkir, 0, ',', '.') ?></span>
                        </div>
                        <?php if (isset($promoDiskon) && $promoDiskon > 0): ?>
                        <div class="flex justify-between text-emerald-600">
                            <span>Diskon (<?= htmlspecialchars($promoKode) ?>)</span>
                            <span>-Rp <?= number_format($promoDiskon, 0, ',', '.') ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Total -->
                    <div class="flex justify-between items-center py-4 border-t border-outline-variant">
                        <span class="font-medium text-on-surface">Total Pembayaran</span>
                        <span class="font-headline-md text-headline-md font-serif text-primary font-semibold">Rp <?= number_format($total, 0, ',', '.') ?></span>
                    </div>

                    <!-- Submit button -->
                    <button type="submit" class="w-full mt-4 py-3.5 bg-primary-container hover:bg-primary text-on-primary rounded-xl font-label-md text-label-md uppercase tracking-wider transition-colors flex items-center justify-center gap-2 group">
                        <span x-text="metode === 'qris' ? 'Bayar dengan QRIS' : (metode === 'cod' ? 'Konfirmasi Pesanan COD' : 'Buat Pesanan')">Bayar dengan QRIS</span>
                        <span class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
                    </button>
                    
                    <p class="text-xs text-center text-on-surface-variant mt-4">
                        Dengan membuat pesanan, Anda menyetujui Syarat & Ketentuan kami.
                    </p>
                </div>
            </div>

        </div>
    </form>
</div>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
