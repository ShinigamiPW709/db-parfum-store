<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Auth;

class AnalitikController extends Controller
{
    public function index()
    {
        Auth::requireAdmin();
        $db = Database::getInstance();

        // 1. Produk Terlaris
        $queryProdukTerlaris = "
            SELECT p.produk_id, p.nama_parfum, p.brand, p.gambar, 
                   SUM(dp.jumlah) as total_terjual,
                   SUM(dp.jumlah * dp.harga_satuan) as total_revenue
            FROM detail_pesanan dp
            JOIN varian v ON dp.varian_id = v.varian_id
            JOIN produk p ON v.produk_id = p.produk_id
            JOIN pesanan ps ON dp.pesanan_id = ps.pesanan_id
            WHERE ps.status_pesanan = 'selesai'
            GROUP BY p.produk_id, p.nama_parfum, p.brand, p.gambar
            ORDER BY total_terjual DESC
            LIMIT 10
        ";
        $produkTerlaris = $db->fetchAll($queryProdukTerlaris);

        // 2. Kategori Terlaris (dikelompokkan per jenis agar tidak tumpang tindih di chart)
        $queryKategoriTerlaris = "
            SELECT k.kategori_id, k.nama_kategori, k.jenis, SUM(dp.jumlah) as total_terjual
            FROM detail_pesanan dp
            JOIN varian v ON dp.varian_id = v.varian_id
            JOIN produk p ON v.produk_id = p.produk_id
            JOIN produk_kategori pk ON p.produk_id = pk.produk_id
            JOIN kategori k ON pk.kategori_id = k.kategori_id
            JOIN pesanan ps ON dp.pesanan_id = ps.pesanan_id
            WHERE ps.status_pesanan = 'selesai'
            GROUP BY k.kategori_id, k.nama_kategori, k.jenis
            ORDER BY total_terjual DESC, k.nama_kategori ASC
        ";
        $kategoriTerlarisAll = $db->fetchAll($queryKategoriTerlaris);
        $kategoriTerlarisByJenis = [
            'brand' => [],
            'gender' => [],
            'kemasan' => [],
        ];
        foreach ($kategoriTerlarisAll as $row) {
            if (isset($kategoriTerlarisByJenis[$row->jenis])) {
                $kategoriTerlarisByJenis[$row->jenis][] = $row;
            }
        }
        $kategoriTerlaris = $kategoriTerlarisByJenis['brand'];

        // 3. Monthly revenue (last 6 months)
        $queryMonthlyRevenue = "
            SELECT DATE_FORMAT(tanggal_pesan, '%Y-%m') as bulan, SUM(total_harga) as revenue
            FROM pesanan WHERE status_pesanan = 'selesai'
            GROUP BY DATE_FORMAT(tanggal_pesan, '%Y-%m')
            ORDER BY bulan DESC LIMIT 6
        ";
        $monthlyRevenue = $db->fetchAll($queryMonthlyRevenue);
        $monthlyRevenue = array_reverse($monthlyRevenue);

        // 4. Summary stats
        $stats = new \stdClass();
        $stats->total_produk = $db->fetch("SELECT COUNT(*) as total FROM produk")->total;
        $stats->total_pesanan = $db->fetch("SELECT COUNT(*) as total FROM pesanan WHERE status_pesanan = 'selesai'")->total;
        $stats->total_revenue = $db->fetch("SELECT SUM(total_harga) as total FROM pesanan WHERE status_pesanan = 'selesai'")->total ?? 0;
        $stats->total_pelanggan = $db->fetch("SELECT COUNT(*) as total FROM pelanggan")->total;

        // 5. Visitor data
        // TODO: Ganti dengan data analytics asli ketika tracking pengunjung sudah diimplementasi
        $visitorData = [
            ['label' => 'Sen', 'value' => rand(80, 200)],
            ['label' => 'Sel', 'value' => rand(80, 200)],
            ['label' => 'Rab', 'value' => rand(80, 200)],
            ['label' => 'Kam', 'value' => rand(80, 200)],
            ['label' => 'Jum', 'value' => rand(80, 200)],
            ['label' => 'Sab', 'value' => rand(80, 200)],
            ['label' => 'Min', 'value' => rand(80, 200)],
        ];

        return $this->view('admin/analitik/index', [
            'produkTerlaris' => $produkTerlaris,
            'kategoriTerlaris' => $kategoriTerlaris,
            'kategoriTerlarisByJenis' => $kategoriTerlarisByJenis,
            'monthlyRevenue' => $monthlyRevenue,
            'stats' => $stats,
            'visitorData' => $visitorData
        ]);
    }
}
