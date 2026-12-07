<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<script>
const APP_URL = '<?= APP_URL ?>';

function formatRupiah(angka) {
    return new Intl.NumberFormat('id-ID').format(angka || 0);
}

function checkoutApp() {
    const subtotal = <?= (float)$subtotal ?>;
    const initialPromoId = <?= json_encode(\App\Core\Session::get('checkout_promo_id', null)) ?>;
    const initialPromoKode = <?= json_encode(\App\Core\Session::get('checkout_promo_kode', '')) ?>;
    const initialDiskon = <?= (float)\App\Core\Session::get('checkout_promo_diskon', 0) ?>;

    // Fallback kurir awal agar tidak kosong saat baru buka halaman
    const defaultCouriers = [
        {
            courier_code: 'jne',
            courier_name: 'JNE',
            service_name: 'Reguler (REG)',
            service_code: 'reg',
            price: 12000,
            etd: '2-3 hari',
            description: 'Layanan reguler resmi JNE'
        },
        {
            courier_code: 'sicepat',
            courier_name: 'SICEPAT',
            service_name: 'SiUntung (REG)',
            service_code: 'reg',
            price: 11000,
            etd: '1-2 hari',
            description: 'Pengiriman cepat SiCepat Express'
        },
        {
            courier_code: 'jnt',
            courier_name: 'J&T',
            service_name: 'EZ (Reguler)',
            service_code: 'ez',
            price: 13000,
            etd: '1-3 hari',
            description: 'Layanan reguler J&T Express'
        },
        {
            courier_code: 'jne',
            courier_name: 'JNE',
            service_name: 'Yakin Esok Sampai (YES)',
            service_code: 'yes',
            price: 24000,
            etd: '1 hari',
            description: 'Layanan ekspres 1 hari sampai'
        }
    ];

    return {
        subtotal: subtotal,
        
        // Area search
        areaSearchQuery: '<?= htmlspecialchars($savedAlamat['area_name'] ?? ($pelanggan->biteship_area_name ?? ($savedAlamat['kota'] ?? ($pelanggan->kota ?? '')))) ?>',
        showAreaDropdown: false,
        isSearchingArea: false,
        areaResults: [],
        
        // Selected destination
        selectedAreaId: '<?= htmlspecialchars($savedAlamat['area_id'] ?? ($pelanggan->biteship_area_id ?? '')) ?>',
        kota: '<?= htmlspecialchars($savedAlamat['kota'] ?? ($pelanggan->kota ?? '')) ?>',
        kodePos: '<?= htmlspecialchars($savedAlamat['kode_pos'] ?? ($pelanggan->kode_pos ?? '')) ?>',

        // Courier rates
        isLoadingRates: false,
        courierRates: defaultCouriers,
        selectedCourierUnique: 'jne_reg',
        selectedCourierCode: 'jne',
        selectedServiceCode: 'reg',
        selectedCourierName: 'JNE',
        selectedServiceName: 'Reguler (REG)',
        selectedCourierEtd: '2-3 hari',
        ongkir: 12000,
        
        // Promo
        promoCode: initialPromoKode || '',
        promoApplied: initialPromoId !== null && initialDiskon > 0,
        appliedPromoCode: initialPromoKode || '',
        diskon: initialDiskon,
        diskonFormatted: initialDiskon > 0 ? 'Rp ' + formatRupiah(initialDiskon) : '',
        promoError: '',
        isLoadingPromo: false,

        init() {
            // Jika sudah ada area_id, lakukan hitungan ongkir aktual dari Biteship
            if (this.selectedAreaId) {
                this.loadRates();
            }
        },

        get totalAkhir() {
            return Math.max(0, this.subtotal + this.ongkir - this.diskon);
        },

        async searchArea() {
            const q = (this.areaSearchQuery || '').trim();
            if (q.length < 3) {
                this.areaResults = [];
                this.showAreaDropdown = false;
                return;
            }

            this.isSearchingArea = true;
            try {
                const res = await fetch(`${APP_URL}/api/shipping/areas?q=` + encodeURIComponent(q));
                const data = await res.json();
                if (data.success && data.areas && data.areas.length > 0) {
                    this.areaResults = data.areas;
                    this.showAreaDropdown = true;
                } else {
                    this.areaResults = [];
                    this.showAreaDropdown = false;
                }
            } catch (e) {
                console.error('Error searchArea:', e);
            } finally {
                this.isSearchingArea = false;
            }
        },

        selectArea(item) {
            this.selectedAreaId = item.id;
            this.areaSearchQuery = item.name;
            this.kota = item.city || item.district || item.name;
            this.kodePos = item.postal_code || '';
            this.showAreaDropdown = false;

            // Hitung ulang tarif ongkir Biteship untuk wilayah yang dipilih
            this.loadRates();
        },

        async loadRates() {
            if (!this.selectedAreaId) return;

            this.isLoadingRates = true;
            try {
                const formData = new FormData();
                formData.append('area_id', this.selectedAreaId);
                if (this.kodePos) formData.append('postal_code', this.kodePos);

                const res = await fetch(`${APP_URL}/api/shipping/rates`, {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();
                if (data.success && data.rates && data.rates.length > 0) {
                    this.courierRates = data.rates;
                    // Pilih kurir pertama secara default
                    this.selectCourier(data.rates[0]);
                }
            } catch (e) {
                console.error('Error loadRates:', e);
            } finally {
                this.isLoadingRates = false;
            }
        },

        selectCourier(k) {
            this.selectedCourierUnique = (k.courier_code || 'jne') + '_' + (k.service_code || 'reg');
            this.selectedCourierCode = k.courier_code || 'jne';
            this.selectedServiceCode = k.service_code || 'reg';
            this.selectedCourierName = k.courier_name || 'Kurir';
            this.selectedServiceName = k.service_name || 'Reguler';
            this.selectedCourierEtd = k.etd || '2-3 hari';
            this.ongkir = parseInt(k.price, 10) || 12000;
        },

        async applyPromo() {
            const code = (this.promoCode || '').trim();
            if (!code) return;
            
            this.isLoadingPromo = true;
            this.promoError = '';
            
            try {
                const formData = new FormData();
                formData.append('kode_promo', code);

                const response = await fetch(`${APP_URL}/checkout/cek-promo`, {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    this.promoApplied = true;
                    this.appliedPromoCode = result.kode_promo;
                    this.diskon = parseFloat(result.diskon);
                    this.diskonFormatted = result.diskonFormatted;
                } else {
                    this.promoError = result.message || 'Kode promo tidak valid.';
                    this.removePromo(false);
                }
            } catch (e) {
                this.promoError = 'Terjadi kesalahan saat memeriksa promo.';
            } finally {
                this.isLoadingPromo = false;
            }
        },

        removePromo(resetCode = true) {
            this.promoApplied = false;
            this.diskon = 0;
            this.diskonFormatted = '';
            this.appliedPromoCode = '';
            if (resetCode) {
                this.promoCode = '';
                this.promoError = '';
            }
        }
    };
}
</script>

<div class="bg-surface pb-16" x-data="checkoutApp()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="py-4 text-sm text-gray-500 flex items-center space-x-2">
            <a href="<?= APP_URL ?>" class="hover:text-primary transition-colors">Beranda</a>
            <span>/</span>
            <a href="<?= APP_URL ?>/keranjang" class="hover:text-primary transition-colors">Keranjang</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">Checkout</span>
        </nav>

        <!-- Header -->
        <header class="py-8 text-center border-b border-gray-200 mb-8">
            <span class="block text-xs font-semibold tracking-wider text-primary uppercase mb-2">Langkah 02 dari 03</span>
            <h1 class="text-3xl font-serif text-gray-900">Checkout Pengiriman</h1>
            <p class="text-sm text-gray-600 mt-2">Lengkapi alamat tujuan dan pilih layanan kurir resmi Biteship.</p>
        </header>

        <?php if (\App\Core\Session::hasFlash('error')): ?>
            <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg text-sm">
                <?= htmlspecialchars(\App\Core\Session::getFlash('error')) ?>
            </div>
        <?php endif; ?>
        <?php if (\App\Core\Session::hasFlash('success')): ?>
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg text-sm">
                <?= htmlspecialchars(\App\Core\Session::getFlash('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($pendingOrder)): ?>
            <div class="mb-8 p-5 rounded-2xl bg-amber-50 border border-amber-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-slate-900 flex items-center justify-center shrink-0 font-bold mt-0.5">
                        <svg class="w-5 h-5 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold text-amber-950 text-sm">Anda memiliki pesanan yang belum dibayar</h3>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-200 text-amber-900 uppercase">Menunggu Pembayaran</span>
                        </div>
                        <p class="text-xs text-amber-800 mt-1">
                            Pesanan <strong>#<?= $pendingOrder->pesanan_id ?></strong> dengan total <strong>Rp <?= number_format($pendingOrder->total_harga, 0, ',', '.') ?></strong> dipesan pada <?= date('d M Y, H:i', strtotime($pendingOrder->tanggal_pesan)) ?> WIB.
                        </p>
                        <p class="text-[11px] text-amber-700 mt-0.5">
                            Selesaikan pembayaran pesanan ini, atau batalkan jika ingin membuat pesanan baru dari keranjang saat ini.
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 shrink-0 self-end md:self-center">
                    <a href="<?= APP_URL ?>/pembayaran/konfirmasi/<?= $pendingOrder->pesanan_id ?>" 
                       class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-xl shadow-xs transition-colors flex items-center gap-1.5 whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span>Bayar Pesanan Ini</span>
                    </a>
                    <form action="<?= APP_URL ?>/checkout/batalkan-dan-lanjut/<?= $pendingOrder->pesanan_id ?>" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan lama #<?= $pendingOrder->pesanan_id ?> dan melanjutkan pesanan baru ini?');" class="inline">
                        <button type="submit" class="px-3.5 py-2.5 bg-white border border-amber-300 hover:bg-amber-100 text-amber-900 text-xs font-medium rounded-xl transition-colors whitespace-nowrap">
                            Batalkan & Lanjut Baru
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <form action="<?= APP_URL ?>/checkout/simpan-alamat" method="POST" id="checkoutForm" class="flex flex-col lg:flex-row gap-8 items-start">
            
            <!-- Hidden Biteship Inputs -->
            <input type="hidden" name="destination_area_id" :value="selectedAreaId">
            <input type="hidden" name="destination_area_name" :value="areaSearchQuery">
            <input type="hidden" name="courier_code" :value="selectedCourierCode">
            <input type="hidden" name="courier_service_code" :value="selectedServiceCode">
            <input type="hidden" name="kurir_name" :value="selectedCourierName">
            <input type="hidden" name="kurir_service" :value="selectedServiceName">
            <input type="hidden" name="ongkir" :value="ongkir">
            <input type="hidden" name="kurir_etd" :value="selectedCourierEtd">

            <!-- LEFT COLUMN: Form -->
            <div class="w-full lg:w-7/12 flex flex-col gap-6">
                
                <!-- 1. Alamat Pengiriman -->
                <section class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100">1. Alamat Pengiriman</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Penerima *</label>
                            <input type="text" name="nama_penerima" required
                                   value="<?= htmlspecialchars($savedAlamat['nama_penerima'] ?? $pelanggan->nama ?? '') ?>"
                                   class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-primary focus:bg-white transition-colors">
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">No. Telepon / WhatsApp *</label>
                            <input type="tel" name="no_telepon" required
                                   value="<?= htmlspecialchars($savedAlamat['no_telepon'] ?? $pelanggan->no_telepon ?? '') ?>"
                                   class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-primary focus:bg-white transition-colors">
                        </div>

                        <!-- Biteship Area Autocomplete Search -->
                        <div class="md:col-span-2 relative">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                Cari Kelurahan / Kecamatan / Kota *
                                <span class="text-[11px] text-primary font-normal ml-1">(Pencarian Wilayah Biteship)</span>
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       x-model="areaSearchQuery" 
                                       @input.debounce.300ms="searchArea()"
                                       @focus="if(areaResults.length > 0) showAreaDropdown = true"
                                       placeholder="Ketik minimal 3 huruf (contoh: Cakung, Gambir, Bandung)..."
                                       class="w-full pl-9 pr-10 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-primary focus:bg-white transition-colors">
                                <div class="absolute left-3 top-2.5 text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                                <div x-show="isSearchingArea" class="absolute right-3 top-2.5 text-xs text-primary font-medium">
                                    Mencari...
                                </div>
                            </div>

                            <!-- Dropdown Results -->
                            <div x-show="showAreaDropdown && areaResults.length > 0" 
                                 @click.away="showAreaDropdown = false"
                                 class="absolute z-30 left-0 right-0 mt-1 max-h-60 overflow-y-auto bg-white border border-gray-300 rounded-lg shadow-xl">
                                <template x-for="item in areaResults" :key="item.id">
                                    <div @click="selectArea(item)" 
                                         class="p-3 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0 text-sm">
                                        <div class="font-semibold text-gray-900" x-text="item.name"></div>
                                        <div class="text-xs text-gray-500" x-text="'Kode Pos: ' + (item.postal_code || '-')"></div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Lengkap (Jalan, Nomor Rumah, RT/RW) *</label>
                            <textarea name="alamat" required rows="2"
                                      class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-primary focus:bg-white transition-colors"><?= htmlspecialchars($savedAlamat['alamat'] ?? $pelanggan->alamat ?? '') ?></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Kota / Kabupaten *</label>
                            <input type="text" name="kota" required x-model="kota"
                                   class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-primary focus:bg-white transition-colors">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Pos *</label>
                            <input type="text" name="kode_pos" required x-model="kodePos"
                                   class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-primary focus:bg-white transition-colors">
                        </div>
                    </div>
                </section>

                <!-- 2. Pilihan Kurir -->
                <section class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <div class="flex justify-between items-center mb-4 pb-2 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900">2. Layanan Pengiriman (Biteship)</h2>
                        <span x-show="isLoadingRates" class="text-xs text-primary font-semibold animate-pulse">Menghitung tarif...</span>
                    </div>

                    <!-- Kurir List dari Biteship -->
                    <div class="space-y-3">
                        <template x-for="(k, idx) in courierRates" :key="idx">
                            <label class="flex items-start gap-3 p-3.5 border rounded-lg cursor-pointer transition-all"
                                   :class="selectedCourierUnique === ((k.courier_code || '') + '_' + (k.service_code || '')) ? 'border-primary bg-primary/5 ring-1 ring-primary' : 'border-gray-200 hover:border-gray-300'">
                                <div class="pt-1">
                                    <input type="radio" name="kurir_radio" 
                                           @change="selectCourier(k)"
                                           :checked="selectedCourierUnique === ((k.courier_code || '') + '_' + (k.service_code || ''))"
                                           class="text-primary focus:ring-primary h-4 w-4" required>
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-start mb-1">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-0.5 rounded bg-gray-100 text-xs font-bold uppercase tracking-wider text-gray-800" x-text="k.courier_name"></span>
                                            <span class="font-semibold text-gray-900 text-sm" x-text="k.service_name"></span>
                                        </div>
                                        <span class="font-bold text-primary text-sm" x-text="'Rp ' + formatRupiah(k.price)"></span>
                                    </div>
                                    <div class="flex items-center gap-2 text-xs text-gray-500">
                                        <span>Estimasi: <strong class="text-gray-700" x-text="k.etd"></strong></span>
                                        <span>•</span>
                                        <span x-text="k.description || 'Layanan Resmi Kurir'"></span>
                                    </div>
                                </div>
                            </label>
                        </template>
                    </div>
                </section>

                <!-- 3. Kode Promo -->
                <section class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100">3. Kode Promo / Diskon</h2>
                    
                    <div class="flex gap-2" x-show="!promoApplied">
                        <input type="text" x-model="promoCode" placeholder="Masukkan kode promo (contoh: DISKON10)" 
                               class="flex-1 px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-primary uppercase">
                        <button type="button" @click="applyPromo()" :disabled="isLoadingPromo || !(promoCode || '').trim()"
                                class="px-5 py-2 bg-gray-900 text-white text-xs font-semibold rounded-lg hover:bg-gray-800 transition-colors disabled:opacity-50">
                            <span x-text="isLoadingPromo ? 'Memproses...' : 'Terapkan'"></span>
                        </button>
                    </div>

                    <div x-show="promoError" class="mt-2 text-red-600 text-xs font-medium" x-text="promoError"></div>

                    <div x-show="promoApplied" class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex flex-col">
                            <span class="text-xs font-bold text-green-800">Kode promo <span x-text="appliedPromoCode" class="uppercase"></span> berhasil diterapkan!</span>
                            <span class="text-xs text-green-700 font-semibold" x-text="'-' + diskonFormatted"></span>
                        </div>
                        <button type="button" @click="removePromo()" class="text-gray-400 hover:text-red-600 transition-colors p-1" title="Hapus promo">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </section>
                
            </div>

            <!-- RIGHT COLUMN: Order Summary -->
            <div class="w-full lg:w-5/12 sticky top-6">
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-3 max-h-[35vh] overflow-y-auto pr-1 mb-4">
                        <?php foreach ($items as $item): ?>
                            <div class="flex gap-3 items-center">
                                <img src="<?= htmlspecialchars($item->gambar) ?>" alt="<?= htmlspecialchars($item->nama_parfum) ?>" class="w-14 h-14 object-cover rounded bg-gray-100">
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-semibold text-gray-900 truncate"><?= htmlspecialchars($item->nama_parfum) ?></div>
                                    <div class="text-xs text-gray-500"><?= htmlspecialchars($item->brand) ?> - <?= $item->ukuran_ml ?>ml</div>
                                    <div class="text-xs text-gray-500"><?= $item->jumlah ?> x Rp <?= number_format($item->harga, 0, ',', '.') ?></div>
                                </div>
                                <div class="text-sm font-semibold text-gray-900 whitespace-nowrap">
                                    Rp <?= number_format($item->subtotal, 0, ',', '.') ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="border-t border-gray-200 pt-3 space-y-2 text-sm mb-4">
                        <div class="flex justify-between text-gray-700">
                            <span>Subtotal Produk</span>
                            <span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between text-gray-700">
                            <span>Biaya Pengiriman</span>
                            <span x-text="'Rp ' + formatRupiah(ongkir)">Rp 12.000</span>
                        </div>
                        <div class="flex justify-between text-green-700 font-semibold" x-show="promoApplied">
                            <span>Diskon Promo</span>
                            <span x-text="'- Rp ' + formatRupiah(diskon)"></span>
                        </div>
                    </div>

                    <div class="border-t-2 border-gray-900 pt-3 flex justify-between items-center mb-6">
                        <span class="text-base font-bold text-gray-900">Total Akhir</span>
                        <span class="text-xl font-black text-primary" x-text="'Rp ' + formatRupiah(totalAkhir)">Rp <?= number_format($subtotal + 12000, 0, ',', '.') ?></span>
                    </div>

                    <button type="submit" 
                            :disabled="ongkir <= 0"
                            class="w-full py-3.5 bg-primary text-white font-bold text-sm rounded-full hover:bg-primary/90 transition-colors shadow mb-3 disabled:opacity-50 disabled:cursor-not-allowed">
                        Lanjut ke Pembayaran &rarr;
                    </button>
                    
                    <div class="flex justify-center items-center gap-1.5 text-xs text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Pembayaran Aman & Terenkripsi</span>
                    </div>
                </div>
            </div>
            
        </form>
    </div>
</div>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
