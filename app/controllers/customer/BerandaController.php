<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Database;

class BerandaController extends Controller
{
    public function index(): void
    {
        $db = Database::getInstance();

        // Produk Terlaris (top 8, from completed orders)
        $produkTerlaris = $db->fetchAll("
            SELECT p.produk_id, p.nama_parfum, p.brand, p.gambar,
                   MIN(v.harga) as harga_mulai,
                   SUM(dp.jumlah) as total_terjual
            FROM detail_pesanan dp
            JOIN varian v ON dp.varian_id = v.varian_id
            JOIN produk p ON v.produk_id = p.produk_id
            JOIN pesanan ps ON dp.pesanan_id = ps.pesanan_id
            WHERE ps.status_pesanan = 'selesai'
            GROUP BY p.produk_id, p.nama_parfum, p.brand, p.gambar
            ORDER BY total_terjual DESC
            LIMIT 8
        ");

        // If no completed orders yet, get newest products
        if (empty($produkTerlaris)) {
            $produkTerlaris = $db->fetchAll("
                SELECT p.produk_id, p.nama_parfum, p.brand, p.gambar,
                       MIN(v.harga) as harga_mulai, 0 as total_terjual
                FROM produk p
                JOIN varian v ON p.produk_id = v.produk_id
                GROUP BY p.produk_id, p.nama_parfum, p.brand, p.gambar
                ORDER BY p.produk_id DESC
                LIMIT 8
            ");
        }

        // Kategori (hitung produk aktif melalui tabel relasi produk_kategori)
        $kategori = $db->fetchAll("
            SELECT k.kategori_id, k.nama_kategori, k.jenis, COUNT(DISTINCT p.produk_id) as total_produk
            FROM kategori k
            LEFT JOIN produk_kategori pk ON k.kategori_id = pk.kategori_id
            LEFT JOIN produk p ON pk.produk_id = p.produk_id AND p.status = 'aktif'
            GROUP BY k.kategori_id, k.nama_kategori, k.jenis
            ORDER BY FIELD(k.jenis, 'brand', 'gender', 'kemasan'), total_produk DESC, k.nama_kategori ASC
        ");

        // Testimoni terbaru (top 4)
        $testimoni = $db->fetchAll("
            SELECT t.isi_testimoni, t.rating, t.created_at,
                   pl.nama as pelanggan_nama,
                   p.nama_parfum
            FROM testimoni t
            JOIN pelanggan pl ON t.pelanggan_id = pl.pelanggan_id
            JOIN produk p ON t.produk_id = p.produk_id
            ORDER BY t.created_at DESC
            LIMIT 4
        ");

        // Blog terbaru (3)
        $blogTerbaru = $db->fetchAll("
            SELECT artikel_id, judul, slug, gambar, LEFT(isi, 150) as ringkasan, created_at
            FROM blog_artikel
            WHERE status = 'publikasi'
            ORDER BY created_at DESC
            LIMIT 3
        ");

        $this->view('customer/beranda/index', [
            'title' => 'Beranda',
            'produkTerlaris' => $produkTerlaris,
            'kategori' => $kategori,
            'testimoni' => $testimoni,
            'blogTerbaru' => $blogTerbaru,
        ]);
    }
}
