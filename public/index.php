<?php
/**
 * Front Controller
 * Semua request diarahkan ke sini oleh .htaccess
 */

// Definisikan base path proyek
define('BASE_PATH', dirname(__DIR__));

// Load environment variables
require_once BASE_PATH . '/app/config/env.php';

// Load konfigurasi aplikasi
require_once BASE_PATH . '/app/config/app.php';

// Load core classes
require_once BASE_PATH . '/app/core/Database.php';
require_once BASE_PATH . '/app/core/Controller.php';
require_once BASE_PATH . '/app/core/Router.php';
require_once BASE_PATH . '/app/core/Session.php';
require_once BASE_PATH . '/app/core/Auth.php';
require_once BASE_PATH . '/app/core/Setting.php';
require_once BASE_PATH . '/app/services/BiteshipService.php';

// Mulai session
App\Core\Session::start();

// Autoload Composer (jika ada)
if (file_exists(BASE_PATH . '/vendor/autoload.php')) {
    require_once BASE_PATH . '/vendor/autoload.php';
}

// Ambil URL dari query string
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';

// Inisialisasi dan jalankan router
$router = new App\Core\Router();

// ========================
// CUSTOMER ROUTES
// ========================
$router->get('', 'Customer\\BerandaController@index');
$router->get('beranda', 'Customer\\BerandaController@index');

// Auth
$router->get('login', 'Customer\\AuthController@loginForm');
$router->post('login', 'Customer\\AuthController@login');
$router->get('register', 'Customer\\AuthController@registerForm');
$router->post('register', 'Customer\\AuthController@register');
$router->get('logout', 'Customer\\AuthController@logout');
$router->get('auth/google', 'Customer\\GoogleAuthController@redirectToGoogle');
$router->get('auth/google/callback', 'Customer\\GoogleAuthController@callback');

// Katalog
$router->get('katalog', 'Customer\\KatalogController@index');
$router->get('katalog/kategori/{id}', 'Customer\\KatalogController@kategori');
$router->get('katalog/detail/{id}', 'Customer\\KatalogController@detail');
$router->get('katalog/cari', 'Customer\\KatalogController@cari');
$router->get('api/search/suggest', 'Customer\\KatalogController@suggest');

// Keranjang
$router->get('keranjang', 'Customer\\KeranjangController@index');
$router->post('keranjang/tambah', 'Customer\\KeranjangController@tambah');
$router->post('keranjang/update', 'Customer\\KeranjangController@update');
$router->post('keranjang/hapus', 'Customer\\KeranjangController@hapus');
$router->post('keranjang/kosongkan', 'Customer\\KeranjangController@kosongkan');
$router->get('api/nav-counts', 'Customer\\KeranjangController@navCounts');

// Checkout
$router->get('checkout', 'Customer\\CheckoutController@index');
$router->post('checkout/proses', 'Customer\\CheckoutController@proses');
$router->post('checkout/cek-promo', 'Customer\\CheckoutController@cekPromo');
$router->post('checkout/simpan-alamat', 'Customer\\CheckoutController@simpanAlamat');
$router->post('checkout/batalkan-dan-lanjut/{id}', 'Customer\\CheckoutController@batalkanDanLanjut');

// Pembayaran
$router->get('checkout/pembayaran', 'Customer\\PembayaranController@index');
$router->post('checkout/pembayaran/bayar', 'Customer\\PembayaranController@bayar');
$router->get('pembayaran/konfirmasi/{id}', 'Customer\\PembayaranController@konfirmasi');
$router->post('pembayaran/cek-status', 'Customer\\PembayaranController@cekStatus');

// Webhook Midtrans (tanpa auth, diakses oleh server Midtrans)
$router->post('webhook/midtrans', 'Customer\\WebhookController@midtrans');

// Biteship Shipping API & Webhook
$router->get('api/shipping/areas', 'Customer\\ShippingApiController@areas');
$router->post('api/shipping/rates', 'Customer\\ShippingApiController@rates');
$router->post('webhook/biteship', 'Customer\\WebhookController@biteship');

// Pesanan
$router->get('pesanan', 'Customer\\PesananController@index');
$router->get('pesanan/detail/{id}', 'Customer\\PesananController@detail');
$router->post('pesanan/batalkan/{id}', 'Customer\\PesananController@batalkan');

// Wishlist
$router->get('wishlist', 'Customer\\WishlistController@index');
$router->post('wishlist/tambah', 'Customer\\WishlistController@tambah');
$router->post('wishlist/hapus', 'Customer\\WishlistController@hapus');
$router->post('wishlist/toggle', 'Customer\\WishlistController@toggle');
$router->post('wishlist/pindah-keranjang', 'Customer\\WishlistController@pindahKeKeranjang');

// Testimoni
$router->get('testimoni', 'Customer\\TestimoniController@index');
$router->post('testimoni/simpan', 'Customer\\TestimoniController@simpan');
$router->get('testimoni/form/{produkId}', 'Customer\\TestimoniController@form');

// Pengembalian (Customer)
$router->get('pengembalian', 'Customer\\PengembalianController@index');
$router->get('pengembalian/detail/{id}', 'Customer\\PengembalianController@detail');
$router->get('pengembalian/cetak/{id}', 'Customer\\PengembalianController@cetak');
$router->post('pengembalian/ajukan', 'Customer\\PengembalianController@ajukan');

// Akun
$router->get('akun', 'Customer\\AkunController@index');
$router->post('akun/update', 'Customer\\AkunController@update');
$router->post('akun/password', 'Customer\\AkunController@updatePassword');

// Halaman Statis
$router->get('tentang', 'Customer\\HalamanStatisController@tentang');
$router->get('kontak', 'Customer\\HalamanStatisController@kontak');
$router->post('kontak', 'Customer\\HalamanStatisController@kirimKontak');
$router->get('faq', 'Customer\\HalamanStatisController@faq');
$router->get('syarat-ketentuan', 'Customer\\HalamanStatisController@syarat');
$router->get('kebijakan-privasi', 'Customer\\HalamanStatisController@kebijakan');
$router->get('blog', 'Customer\\HalamanStatisController@blog');
$router->get('blog/{slug}', 'Customer\\HalamanStatisController@blogDetail');
$router->get('promo', 'Customer\\HalamanStatisController@promo');

// ========================
// ADMIN ROUTES
// ========================
$router->get('admin', 'Admin\\AdminAuthController@dashboard');
$router->get('admin/login', 'Admin\\AdminAuthController@loginForm');
$router->post('admin/login', 'Admin\\AdminAuthController@login');
$router->get('admin/logout', 'Admin\\AdminAuthController@logout');

$router->get('admin/produk', 'Admin\\ProdukController@index');
$router->get('admin/produk/tambah', 'Admin\\ProdukController@tambah');
$router->post('admin/produk/simpan', 'Admin\\ProdukController@simpan');
$router->get('admin/produk/edit/{id}', 'Admin\\ProdukController@edit');
$router->post('admin/produk/update/{id}', 'Admin\\ProdukController@update');
$router->post('admin/produk/hapus/{id}', 'Admin\\ProdukController@hapus');

$router->get('admin/kategori', 'Admin\\KategoriController@index');
$router->post('admin/kategori/simpan', 'Admin\\KategoriController@simpan');
$router->post('admin/kategori/update/{id}', 'Admin\\KategoriController@update');
$router->post('admin/kategori/hapus/{id}', 'Admin\\KategoriController@hapus');

$router->get('admin/varian-stok', 'Admin\\VarianStokController@index');
$router->post('admin/varian-stok/simpan', 'Admin\\VarianStokController@simpan');
$router->post('admin/varian-stok/update/{id}', 'Admin\\VarianStokController@update');

$router->get('admin/pesanan', 'Admin\\PesananAdminController@index');
$router->get('admin/pesanan/detail/{id}', 'Admin\\PesananAdminController@detail');
$router->post('admin/pesanan/status/{id}', 'Admin\\PesananAdminController@updateStatus');

$router->get('admin/pembayaran', 'Admin\\PembayaranAdminController@index');
$router->post('admin/pembayaran/verifikasi/{id}', 'Admin\\PembayaranAdminController@verifikasi');

$router->get('admin/pengiriman', 'Admin\\PengirimanController@index');
$router->post('admin/pengiriman/update/{id}', 'Admin\\PengirimanController@update');
$router->post('admin/pengiriman/pickup/{id}', 'Admin\\PengirimanController@requestPickup');
$router->get('admin/pengiriman/label/{id}', 'Admin\\PengirimanController@label');
$router->get('admin/pengiriman/track/{id}', 'Admin\\PengirimanController@track');

$router->get('admin/pengembalian', 'Admin\\PengembalianController@index');
$router->get('admin/pengembalian/detail/{id}', 'Admin\\PengembalianController@detail');
$router->post('admin/pengembalian/proses/{id}', 'Admin\\PengembalianController@proses');

$router->get('admin/testimoni', 'Admin\\TestimoniAdminController@index');
$router->post('admin/testimoni/hapus/{id}', 'Admin\\TestimoniAdminController@hapus');

$router->get('admin/pelanggan', 'Admin\\PelangganAdminController@index');
$router->get('admin/pelanggan/detail/{id}', 'Admin\\PelangganAdminController@detail');
$router->post('admin/pelanggan/toggle-status/{id}', 'Admin\\PelangganAdminController@toggleStatus');

$router->get('admin/pengguna', 'Admin\\PenggunaController@index');
$router->post('admin/pengguna/simpan', 'Admin\\PenggunaController@simpan');
$router->post('admin/pengguna/update/{id}', 'Admin\\PenggunaController@update');
$router->post('admin/pengguna/hapus/{id}', 'Admin\\PenggunaController@hapus');

$router->get('admin/promo', 'Admin\\PromoAdminController@index');
$router->post('admin/promo/simpan', 'Admin\\PromoAdminController@simpan');
$router->post('admin/promo/update/{id}', 'Admin\\PromoAdminController@update');
$router->post('admin/promo/hapus/{id}', 'Admin\\PromoAdminController@hapus');

$router->get('admin/pengaturan', 'Admin\\PengaturanController@index');
$router->post('admin/pengaturan/simpan', 'Admin\\PengaturanController@simpan');

$router->get('admin/laporan', 'Admin\\LaporanController@index');
$router->get('admin/laporan/penjualan', 'Admin\\LaporanController@penjualan');
$router->get('admin/laporan/produk', 'Admin\\LaporanController@produk');
$router->get('admin/laporan/pelanggan', 'Admin\\LaporanController@pelanggan');
$router->get('admin/laporan/export-csv', 'Admin\\LaporanController@exportCsv');
$router->get('admin/laporan/cetak', 'Admin\\LaporanController@cetak');

$router->get('admin/analitik', 'Admin\\AnalitikController@index');

$router->get('admin/crm', 'Admin\\CrmController@index');
$router->get('admin/crm/pelanggan/{id}', 'Admin\\CrmController@detailPelanggan');

$router->get('admin/blog', 'Admin\\BlogController@index');
$router->get('admin/blog/tambah', 'Admin\\BlogController@tambah');
$router->post('admin/blog/simpan', 'Admin\\BlogController@simpan');
$router->get('admin/blog/edit/{id}', 'Admin\\BlogController@edit');
$router->post('admin/blog/update/{id}', 'Admin\\BlogController@update');
$router->post('admin/blog/hapus/{id}', 'Admin\\BlogController@hapus');

$router->get('admin/pesan-kontak', 'Admin\\PesanKontakController@index');
$router->post('admin/pesan-kontak/status/{id}', 'Admin\\PesanKontakController@updateStatus');
$router->post('admin/pesan-kontak/balas/{id}', 'Admin\\PesanKontakController@balas');
$router->post('admin/pesan-kontak/hapus/{id}', 'Admin\\PesanKontakController@hapus');

// Dispatch route
$router->dispatch($url, $_SERVER['REQUEST_METHOD']);
