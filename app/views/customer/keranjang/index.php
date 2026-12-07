<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<script>
    const APP_URL = '<?= APP_URL ?>';
</script>

<div class="max-w-[1360px] mx-auto px-4 lg:px-8 py-8" x-data="cart()">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6 flex text-on-surface-variant font-body-md">
        <a href="<?= APP_URL ?>" class="hover:text-primary transition-colors">Beranda</a>
        <span class="mx-2">/</span>
        <span class="text-primary font-medium">Keranjang Belanja</span>
    </nav>

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 border-b border-outline-variant pb-6">
        <div>
            <span class="font-label-caps text-label-caps uppercase tracking-wider text-secondary block mb-2">Tahap 01 dari 03</span>
            <h1 class="font-headline-lg text-headline-lg font-serif text-primary">Keranjang Belanja</h1>
        </div>
        <p class="text-on-surface-variant mt-4 md:mt-0 font-body-md" x-text="`${totalItems} Item di Keranjang`">
            <?= $totalItems ?> Item di Keranjang
        </p>
    </div>

    <!-- Empty State -->
    <template x-if="isEmpty">
        <div class="text-center py-16 bg-surface-container-lowest rounded-xl border border-outline-variant">
            <svg class="w-20 h-20 mx-auto text-outline-variant mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            <h2 class="text-2xl font-serif text-primary mb-2">Keranjang Anda Kosong</h2>
            <p class="text-on-surface-variant mb-8">Eksplorasi koleksi aroma kami dan temukan signature scent Anda.</p>
            <a href="<?= APP_URL ?>/katalog" class="inline-block bg-primary text-white px-8 py-3 rounded-full hover:bg-opacity-90 transition-colors font-medium">Lihat Koleksi Parfum</a>
        </div>
    </template>

    <!-- Cart Content -->
    <div x-show="!isEmpty" class="flex flex-col lg:flex-row gap-10" style="display: none;" x-effect="$el.style.display = isEmpty ? 'none' : 'flex'">
        
        <!-- Main Cart Items -->
        <div class="lg:w-2/3">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-serif text-xl text-primary">Daftar Produk</h2>
                <button @click="emptyCart()" class="text-sm text-error hover:underline transition-colors font-medium flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Kosongkan
                </button>
            </div>

            <div class="space-y-6">
                <template x-for="item in items" :key="item.varian_id">
                    <div class="flex bg-surface-container-lowest p-4 rounded-xl border border-outline-variant relative group">
                        <!-- Image -->
                        <div class="w-24 h-28 bg-surface-container rounded-lg overflow-hidden flex-shrink-0 mr-4">
                            <img :src="item.gambar" :alt="item.nama_parfum" class="w-full h-full object-cover">
                        </div>

                        <!-- Details -->
                        <div class="flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start">
                                    <div>
                                        <span class="font-label-caps text-[10px] uppercase tracking-wider text-secondary mb-1 block" x-text="item.brand"></span>
                                        <a :href="`<?= APP_URL ?>/produk/${item.produk_id}`" class="text-lg font-serif text-primary hover:underline" x-text="item.nama_parfum"></a>
                                    </div>
                                    <button @click="removeItem(item.varian_id)" class="text-outline hover:text-error transition-colors p-1" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                                <div class="mt-1 flex items-center">
                                    <span class="inline-block bg-surface-container text-on-surface-variant text-xs px-2 py-1 rounded border border-outline-variant" x-text="`${item.ukuran_ml} ml`"></span>
                                </div>
                            </div>

                            <div class="flex justify-between items-end mt-4">
                                <!-- Price & Subtotal -->
                                <div>
                                    <div class="font-medium text-primary" x-text="formatRupiah(item.subtotal)"></div>
                                </div>

                                <!-- Qty Control -->
                                <div class="flex items-center border border-outline-variant rounded-full h-9 overflow-hidden bg-white">
                                    <button @click="updateQty(item, -1)" class="w-9 h-full flex items-center justify-center text-on-surface hover:bg-surface-container transition-colors disabled:opacity-50" :disabled="item.jumlah <= 1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                    </button>
                                    <input type="text" readonly :value="item.jumlah" class="w-10 h-full text-center text-sm font-medium border-x border-outline-variant bg-transparent outline-none m-0 p-0 text-primary">
                                    <button @click="updateQty(item, 1)" class="w-9 h-full flex items-center justify-center text-on-surface hover:bg-surface-container transition-colors disabled:opacity-50" :disabled="item.jumlah >= item.stok_tersedia">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
            
            <div class="mt-8 flex justify-between items-center border-t border-outline-variant pt-6">
                <a href="<?= APP_URL ?>/katalog" class="text-primary hover:underline transition-colors font-medium flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Lanjutkan Belanja
                </a>
            </div>
        </div>

        <!-- Order Summary Sidebar -->
        <div class="lg:w-1/3">
            <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant sticky top-24">
                <h2 class="font-serif text-xl text-primary mb-6 border-b border-outline-variant pb-4">Ringkasan Pesanan</h2>
                
                <div class="space-y-3 mb-6 font-body-md text-on-surface">
                    <div class="flex justify-between">
                        <span class="text-on-surface-variant" x-text="`Subtotal (${totalItems} produk)`"></span>
                        <span class="font-medium" x-text="formatRupiah(subtotal)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-on-surface-variant">Estimasi Pengiriman</span>
                        <span class="text-secondary italic text-sm text-right">Dihitung saat checkout</span>
                    </div>
                </div>
                
                <div class="border-t border-outline-variant pt-4 mb-6">
                    <div class="flex justify-between items-center mb-1">
                        <span class="font-medium text-lg text-primary">Total</span>
                        <span class="font-serif text-2xl text-primary" x-text="formatRupiah(subtotal)"></span>
                    </div>
                    <p class="text-xs text-on-surface-variant text-right">Termasuk pajak</p>
                </div>
                
                <a href="<?= APP_URL ?>/checkout" class="block w-full text-center bg-primary text-white py-4 rounded-full font-medium hover:bg-opacity-90 transition-colors">
                    Lanjut ke Checkout
                </a>

                <!-- Trust Badges -->
                <div class="mt-6 pt-6 border-t border-outline-variant grid grid-cols-2 gap-4">
                    <div class="flex flex-col items-center text-center">
                        <svg class="w-6 h-6 text-secondary mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <span class="text-xs text-on-surface-variant">Pembayaran Aman</span>
                    </div>
                    <div class="flex flex-col items-center text-center">
                        <svg class="w-6 h-6 text-secondary mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-xs text-on-surface-variant">Kualitas Terjamin</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('cart', () => ({
        items: <?= json_encode($items ?? []) ?>,
        subtotal: <?= $subtotal ?? 0 ?>,
        totalItems: <?= $totalItems ?? 0 ?>,
        
        get isEmpty() {
            return this.items.length === 0;
        },
        
        formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
        },
        
        async updateQty(item, change) {
            const newQty = item.jumlah + change;
            if (newQty < 1 || newQty > item.stok_tersedia) return;
            
            // Optimistic update
            item.jumlah = newQty;
            item.subtotal = item.harga * newQty;
            this.recalculateTotals();
            
            try {
                const formData = new FormData();
                formData.append('varian_id', item.varian_id);
                formData.append('jumlah', newQty);
                
                const resp = await fetch(APP_URL + '/keranjang/update', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                });
                
                const data = await resp.json();
                if (!data.success) {
                    // Revert on error
                    item.jumlah -= change;
                    item.subtotal = item.harga * item.jumlah;
                    this.recalculateTotals();
                    alert(data.message || 'Terjadi kesalahan.');
                } else {
                    // Sync with server if needed
                    this.subtotal = data.subtotal;
                    this.totalItems = data.totalItems;
                    
                    // Update header cart count event if possible
                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.cartCount } }));
                }
            } catch (err) {
                console.error(err);
                // Revert
                item.jumlah -= change;
                item.subtotal = item.harga * item.jumlah;
                this.recalculateTotals();
            }
        },
        
        async removeItem(varianId) {
            if (!confirm('Hapus produk ini dari keranjang?')) return;
            
            const itemIndex = this.items.findIndex(i => i.varian_id === varianId);
            if (itemIndex > -1) {
                const item = this.items[itemIndex];
                // Optimistic
                this.items.splice(itemIndex, 1);
                this.recalculateTotals();
                
                try {
                    const formData = new FormData();
                    formData.append('varian_id', varianId);
                    
                    const resp = await fetch(APP_URL + '/keranjang/hapus', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: formData
                    });
                    
                    const data = await resp.json();
                    if (!data.success) {
                        // Revert
                        this.items.splice(itemIndex, 0, item);
                        this.recalculateTotals();
                        alert('Gagal menghapus item.');
                    } else {
                        window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.cartCount } }));
                    }
                } catch (err) {
                    console.error(err);
                    this.items.splice(itemIndex, 0, item);
                    this.recalculateTotals();
                }
            }
        },
        
        async emptyCart() {
            if (!confirm('Kosongkan semua produk dalam keranjang?')) return;
            
            const oldItems = [...this.items];
            this.items = [];
            this.recalculateTotals();
            
            try {
                const resp = await fetch(APP_URL + '/keranjang/kosongkan', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                
                const data = await resp.json();
                if (!data.success) {
                    this.items = oldItems;
                    this.recalculateTotals();
                } else {
                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: 0 } }));
                }
            } catch (err) {
                console.error(err);
                this.items = oldItems;
                this.recalculateTotals();
            }
        },
        
        recalculateTotals() {
            this.subtotal = this.items.reduce((sum, item) => sum + item.subtotal, 0);
            this.totalItems = this.items.reduce((sum, item) => sum + item.jumlah, 0);
        }
    }));
});
</script>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
