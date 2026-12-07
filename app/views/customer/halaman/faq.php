<?php require VIEW_PATH . '/customer/partials/header.php'; ?>

<div class="bg-surface py-8 border-b border-outline-variant">
    <div class="max-w-[920px] mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-sm font-medium text-on-surface-variant mb-6 flex items-center gap-2">
            <a href="<?= APP_URL ?>" class="hover:text-primary transition-colors">Beranda</a>
            <span>/</span>
            <span class="text-on-surface">FAQ</span>
        </nav>
        <h1 class="font-serif text-4xl lg:text-5xl text-on-surface tracking-tight">Pertanyaan yang Sering Diajukan</h1>
    </div>
</div>

<div class="max-w-[920px] mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20" x-data="{ activeCategory: 'pemesanan' }">
    
    <!-- FAQ Categories (Mobile Select) -->
    <div class="block md:hidden mb-8">
        <select x-model="activeCategory" class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-primary px-4 py-3 bg-white">
            <option value="pemesanan">Pemesanan</option>
            <option value="pengiriman">Pengiriman</option>
            <option value="pembayaran">Pembayaran</option>
            <option value="produk">Produk</option>
            <option value="pengembalian">Pengembalian</option>
        </select>
    </div>

    <!-- FAQ Categories (Desktop Tabs) -->
    <div class="hidden md:flex border-b border-outline-variant mb-10 overflow-x-auto">
        <button @click="activeCategory = 'pemesanan'" :class="{'border-primary text-primary': activeCategory === 'pemesanan', 'border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant': activeCategory !== 'pemesanan'}" class="px-6 py-4 border-b-2 font-medium whitespace-nowrap transition-colors">Pemesanan</button>
        <button @click="activeCategory = 'pengiriman'" :class="{'border-primary text-primary': activeCategory === 'pengiriman', 'border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant': activeCategory !== 'pengiriman'}" class="px-6 py-4 border-b-2 font-medium whitespace-nowrap transition-colors">Pengiriman</button>
        <button @click="activeCategory = 'pembayaran'" :class="{'border-primary text-primary': activeCategory === 'pembayaran', 'border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant': activeCategory !== 'pembayaran'}" class="px-6 py-4 border-b-2 font-medium whitespace-nowrap transition-colors">Pembayaran</button>
        <button @click="activeCategory = 'produk'" :class="{'border-primary text-primary': activeCategory === 'produk', 'border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant': activeCategory !== 'produk'}" class="px-6 py-4 border-b-2 font-medium whitespace-nowrap transition-colors">Produk</button>
        <button @click="activeCategory = 'pengembalian'" :class="{'border-primary text-primary': activeCategory === 'pengembalian', 'border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant': activeCategory !== 'pengembalian'}" class="px-6 py-4 border-b-2 font-medium whitespace-nowrap transition-colors">Pengembalian</button>
    </div>

    <!-- Accordion Wrapper -->
    <div x-data="{ openPanel: null }" class="space-y-4">
        
        <!-- Category: Pemesanan -->
        <div x-show="activeCategory === 'pemesanan'" class="space-y-4">
            <div class="bg-surface border border-outline-variant rounded-xl overflow-hidden">
                <button @click="openPanel = openPanel === 1 ? null : 1" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="font-serif text-lg text-on-surface">Bagaimana cara memesan produk?</span>
                    <span class="text-primary transform transition-transform duration-200" :class="{'rotate-180': openPanel === 1}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </span>
                </button>
                <div x-show="openPanel === 1" x-collapse>
                    <div class="px-6 pb-6 text-on-surface-variant">
                        Anda dapat memilih produk yang diinginkan, pilih ukuran varian jika ada, lalu klik tombol "Tambah ke Keranjang". Setelah selesai, buka keranjang belanja Anda dan klik "Lanjut ke Pembayaran" untuk menyelesaikan pesanan.
                    </div>
                </div>
            </div>
            
            <div class="bg-surface border border-outline-variant rounded-xl overflow-hidden">
                <button @click="openPanel = openPanel === 2 ? null : 2" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="font-serif text-lg text-on-surface">Apakah saya perlu membuat akun untuk berbelanja?</span>
                    <span class="text-primary transform transition-transform duration-200" :class="{'rotate-180': openPanel === 2}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </span>
                </button>
                <div x-show="openPanel === 2" x-collapse>
                    <div class="px-6 pb-6 text-on-surface-variant">
                        Ya, Anda diwajibkan untuk membuat akun. Dengan akun, Anda dapat melacak status pesanan, menyimpan alamat pengiriman, dan menggunakan fitur wishlist untuk produk favorit Anda.
                    </div>
                </div>
            </div>

            <div class="bg-surface border border-outline-variant rounded-xl overflow-hidden">
                <button @click="openPanel = openPanel === 3 ? null : 3" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="font-serif text-lg text-on-surface">Bisakah saya membatalkan pesanan yang sudah dibuat?</span>
                    <span class="text-primary transform transition-transform duration-200" :class="{'rotate-180': openPanel === 3}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </span>
                </button>
                <div x-show="openPanel === 3" x-collapse>
                    <div class="px-6 pb-6 text-on-surface-variant">
                        Pesanan yang belum dibayar dapat dibatalkan melalui halaman profil Anda. Namun, jika pesanan sudah dibayar dan sedang diproses, pesanan tidak dapat dibatalkan.
                    </div>
                </div>
            </div>
        </div>

        <!-- Category: Pengiriman -->
        <div x-show="activeCategory === 'pengiriman'" style="display: none;" class="space-y-4">
            <div class="bg-surface border border-outline-variant rounded-xl overflow-hidden">
                <button @click="openPanel = openPanel === 4 ? null : 4" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="font-serif text-lg text-on-surface">Berapa lama waktu pengiriman?</span>
                    <span class="text-primary transform transition-transform duration-200" :class="{'rotate-180': openPanel === 4}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </span>
                </button>
                <div x-show="openPanel === 4" x-collapse>
                    <div class="px-6 pb-6 text-on-surface-variant">
                        Untuk wilayah Jabodetabek, pengiriman memakan waktu 1-3 hari kerja. Untuk luar Jabodetabek, estimasi waktu pengiriman adalah 3-7 hari kerja tergantung dari ekspedisi yang dipilih.
                    </div>
                </div>
            </div>
            
            <div class="bg-surface border border-outline-variant rounded-xl overflow-hidden">
                <button @click="openPanel = openPanel === 5 ? null : 5" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="font-serif text-lg text-on-surface">Jasa ekspedisi apa saja yang tersedia?</span>
                    <span class="text-primary transform transition-transform duration-200" :class="{'rotate-180': openPanel === 5}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </span>
                </button>
                <div x-show="openPanel === 5" x-collapse>
                    <div class="px-6 pb-6 text-on-surface-variant">
                        Saat ini kami bekerja sama dengan JNE, J&T Express, dan SiCepat. Pilihan kurir akan muncul di halaman checkout sesuai dengan lokasi pengiriman Anda.
                    </div>
                </div>
            </div>

            <div class="bg-surface border border-outline-variant rounded-xl overflow-hidden">
                <button @click="openPanel = openPanel === 6 ? null : 6" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="font-serif text-lg text-on-surface">Bagaimana saya melacak pesanan saya?</span>
                    <span class="text-primary transform transition-transform duration-200" :class="{'rotate-180': openPanel === 6}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </span>
                </button>
                <div x-show="openPanel === 6" x-collapse>
                    <div class="px-6 pb-6 text-on-surface-variant">
                        Setelah pesanan Anda dikirim, Anda akan mendapatkan nomor resi yang dapat dilihat di halaman Riwayat Pesanan pada akun Anda.
                    </div>
                </div>
            </div>
        </div>

        <!-- Category: Pembayaran -->
        <div x-show="activeCategory === 'pembayaran'" style="display: none;" class="space-y-4">
            <div class="bg-surface border border-outline-variant rounded-xl overflow-hidden">
                <button @click="openPanel = openPanel === 7 ? null : 7" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="font-serif text-lg text-on-surface">Metode pembayaran apa saja yang diterima?</span>
                    <span class="text-primary transform transition-transform duration-200" :class="{'rotate-180': openPanel === 7}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </span>
                </button>
                <div x-show="openPanel === 7" x-collapse>
                    <div class="px-6 pb-6 text-on-surface-variant">
                        Kami menerima pembayaran melalui Transfer Bank (BCA, Mandiri, BNI, BRI), Kartu Kredit, dan e-Wallet (GoPay, OVO, Dana).
                    </div>
                </div>
            </div>
            
            <div class="bg-surface border border-outline-variant rounded-xl overflow-hidden">
                <button @click="openPanel = openPanel === 8 ? null : 8" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="font-serif text-lg text-on-surface">Berapa batas waktu untuk melakukan pembayaran?</span>
                    <span class="text-primary transform transition-transform duration-200" :class="{'rotate-180': openPanel === 8}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </span>
                </button>
                <div x-show="openPanel === 8" x-collapse>
                    <div class="px-6 pb-6 text-on-surface-variant">
                        Anda memiliki waktu 24 jam untuk menyelesaikan pembayaran setelah melakukan pemesanan. Lewat dari itu, pesanan Anda akan otomatis dibatalkan oleh sistem.
                    </div>
                </div>
            </div>
        </div>

        <!-- Category: Produk -->
        <div x-show="activeCategory === 'produk'" style="display: none;" class="space-y-4">
            <div class="bg-surface border border-outline-variant rounded-xl overflow-hidden">
                <button @click="openPanel = openPanel === 9 ? null : 9" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="font-serif text-lg text-on-surface">Apakah produk yang dijual di DBStoreParfum 100% orisinal?</span>
                    <span class="text-primary transform transition-transform duration-200" :class="{'rotate-180': openPanel === 9}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </span>
                </button>
                <div x-show="openPanel === 9" x-collapse>
                    <div class="px-6 pb-6 text-on-surface-variant">
                        Tentu. Kami menjamin semua parfum yang kami jual adalah 100% orisinal. Kami mendapatkan produk langsung dari distributor resmi dan brand itu sendiri.
                    </div>
                </div>
            </div>
            
            <div class="bg-surface border border-outline-variant rounded-xl overflow-hidden">
                <button @click="openPanel = openPanel === 10 ? null : 10" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="font-serif text-lg text-on-surface">Bagaimana cara menyimpan parfum agar tahan lama?</span>
                    <span class="text-primary transform transition-transform duration-200" :class="{'rotate-180': openPanel === 10}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </span>
                </button>
                <div x-show="openPanel === 10" x-collapse>
                    <div class="px-6 pb-6 text-on-surface-variant">
                        Simpan parfum Anda di tempat yang sejuk, kering, dan terhindar dari paparan sinar matahari langsung. Hindari menyimpan di kamar mandi karena perubahan suhu dan kelembapan yang fluktuatif.
                    </div>
                </div>
            </div>
        </div>

        <!-- Category: Pengembalian -->
        <div x-show="activeCategory === 'pengembalian'" style="display: none;" class="space-y-4">
            <div class="bg-surface border border-outline-variant rounded-xl overflow-hidden">
                <button @click="openPanel = openPanel === 11 ? null : 11" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="font-serif text-lg text-on-surface">Apakah saya bisa mengembalikan produk?</span>
                    <span class="text-primary transform transition-transform duration-200" :class="{'rotate-180': openPanel === 11}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </span>
                </button>
                <div x-show="openPanel === 11" x-collapse>
                    <div class="px-6 pb-6 text-on-surface-variant">
                        Kami hanya menerima pengembalian jika produk yang Anda terima cacat, rusak selama pengiriman, atau tidak sesuai pesanan. Klaim harus dilakukan maksimal 2x24 jam sejak barang diterima dengan melampirkan video unboxing tanpa jeda.
                    </div>
                </div>
            </div>
            
            <div class="bg-surface border border-outline-variant rounded-xl overflow-hidden">
                <button @click="openPanel = openPanel === 12 ? null : 12" class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                    <span class="font-serif text-lg text-on-surface">Berapa lama proses pengembalian dana?</span>
                    <span class="text-primary transform transition-transform duration-200" :class="{'rotate-180': openPanel === 12}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </span>
                </button>
                <div x-show="openPanel === 12" x-collapse>
                    <div class="px-6 pb-6 text-on-surface-variant">
                        Jika retur atau pengembalian disetujui, dana akan dikembalikan ke rekening atau metode pembayaran awal Anda dalam waktu 3-7 hari kerja.
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require VIEW_PATH . '/customer/partials/footer.php'; ?>
