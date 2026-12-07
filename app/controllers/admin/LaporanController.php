<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Auth;

class LaporanController extends Controller
{
    private Database $db;

    public function __construct()
    {
        Auth::requireAdmin();
        $this->db = Database::getInstance();
    }

    /**
     * Helper untuk menentukan rentang tanggal berdasarkan filter periode
     */
    private function resolveDateRange(): array
    {
        $periode = $_GET['periode'] ?? 'semua';
        $dari = trim($_GET['dari'] ?? '');
        $sampai = trim($_GET['sampai'] ?? '');

        // Jika user mengisi tanggal secara manual
        if ($dari !== '' || $sampai !== '') {
            $periode = 'kustom';
        } else {
            $today = date('Y-m-d');
            switch ($periode) {
                case 'hari_ini':
                    $dari = $today;
                    $sampai = $today;
                    break;
                case 'mingguan':
                case '7_hari':
                    $periode = '7_hari';
                    $dari = date('Y-m-d', strtotime('-6 days'));
                    $sampai = $today;
                    break;
                case 'bulanan':
                case 'bulan_ini':
                    $periode = 'bulan_ini';
                    $dari = date('Y-m-01');
                    $sampai = $today;
                    break;
                case 'tahun_ini':
                    $dari = date('Y-01-01');
                    $sampai = $today;
                    break;
                case 'semua':
                default:
                    $periode = 'semua';
                    $dari = '';
                    $sampai = '';
                    break;
            }
        }

        return [$periode, $dari, $sampai];
    }

    /**
     * Helper untuk membentuk klausa WHERE dan parameter untuk pesanan selesai
     */
    private function buildWhere(string $prefix, string $dari, string $sampai): array
    {
        $colStatus = $prefix ? "{$prefix}.status_pesanan" : "status_pesanan";
        $colTanggal = $prefix ? "{$prefix}.tanggal_pesan" : "tanggal_pesan";

        $where = "{$colStatus} = 'selesai'";
        $params = [];

        if (!empty($dari)) {
            $where .= " AND DATE({$colTanggal}) >= :dari";
            $params['dari'] = $dari;
        }

        if (!empty($sampai)) {
            $where .= " AND DATE({$colTanggal}) <= :sampai";
            $params['sampai'] = $sampai;
        }

        return [$where, $params];
    }

    /**
     * 1. Laporan Keuangan & Penjualan
     */
    public function index(): void
    {
        [$periode, $dari, $sampai] = $this->resolveDateRange();
        [$wherePs, $paramsPs] = $this->buildWhere('ps', $dari, $sampai);

        // 1. Total pendapatan, jumlah pesanan, dan rata-rata
        $sqlSummary = "SELECT COUNT(*) as jumlah_pesanan, 
                              COALESCE(SUM(ps.total_harga), 0) as total_pendapatan, 
                              COALESCE(AVG(ps.total_harga), 0) as rata_rata 
                       FROM pesanan ps 
                       WHERE {$wherePs}";
        $summary = $this->db->fetch($sqlSummary, $paramsPs);
        $totalPendapatan = (float) ($summary->total_pendapatan ?? 0);
        $jumlahPesanan = (int) ($summary->jumlah_pesanan ?? 0);
        $rataRata = (float) ($summary->rata_rata ?? 0);

        // 2. Pesanan selesai hari ini
        $hariIni = date('Y-m-d');
        $sqlHariIni = "SELECT COUNT(*) as total FROM pesanan WHERE status_pesanan = 'selesai' AND DATE(tanggal_pesan) = ?";
        $pesananHariIniObj = $this->db->fetch($sqlHariIni, [$hariIni]);
        $pesananHariIni = (int) ($pesananHariIniObj->total ?? 0);

        // 3. Breakdown metode pembayaran
        $sqlBreakdown = "SELECT COALESCE(p.metode, 'qris') as metode, 
                                SUM(ps.total_harga) as total, 
                                COUNT(*) as count 
                         FROM pesanan ps 
                         LEFT JOIN pembayaran p ON ps.pesanan_id = p.pesanan_id AND p.status_bayar = 'berhasil'
                         WHERE {$wherePs} 
                         GROUP BY COALESCE(p.metode, 'qris')
                         ORDER BY total DESC";
        $breakdownMetode = $this->db->fetchAll($sqlBreakdown, $paramsPs);

        // 4. Data grafik pendapatan
        $groupBy = "DATE(ps.tanggal_pesan)";
        if ($periode === 'tahun_ini' || $periode === 'semua') {
            $groupBy = "DATE_FORMAT(ps.tanggal_pesan, '%Y-%m')";
        }

        $sqlChart = "SELECT {$groupBy} as label, SUM(ps.total_harga) as value 
                     FROM pesanan ps 
                     WHERE {$wherePs} 
                     GROUP BY {$groupBy} 
                     ORDER BY label ASC 
                     LIMIT 30";
        $chartDataRows = $this->db->fetchAll($sqlChart, $paramsPs);

        $chartLabels = [];
        $chartValues = [];
        foreach ($chartDataRows as $row) {
            // Format label jika format tahun-bulan
            $lbl = $row->label;
            if (preg_match('/^\d{4}-\d{2}$/', $lbl)) {
                $lbl = date('M Y', strtotime($lbl . '-01'));
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $lbl)) {
                $lbl = date('d M', strtotime($lbl));
            }
            $chartLabels[] = $lbl;
            $chartValues[] = (float) $row->value;
        }

        $chartData = [
            'labels' => $chartLabels,
            'values' => $chartValues
        ];

        // 5. Daftar pesanan selesai
        $sqlOrders = "SELECT ps.pesanan_id, ps.tanggal_pesan, ps.total_harga, 
                             pl.nama as pelanggan_nama, pl.no_telepon as pelanggan_telepon,
                             pb.metode 
                      FROM pesanan ps 
                      LEFT JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id 
                      LEFT JOIN pembayaran pb ON ps.pesanan_id = pb.pesanan_id AND pb.status_bayar = 'berhasil'
                      WHERE {$wherePs} 
                      ORDER BY ps.tanggal_pesan DESC";
        $recentOrders = $this->db->fetchAll($sqlOrders, $paramsPs);

        $this->view('admin/laporan/index', [
            'title' => 'Laporan Keuangan & Penjualan',
            'activeTab' => 'penjualan',
            'totalPendapatan' => $totalPendapatan,
            'jumlahPesanan' => $jumlahPesanan,
            'rataRata' => $rataRata,
            'pesananHariIni' => $pesananHariIni,
            'breakdownMetode' => $breakdownMetode,
            'chartData' => $chartData,
            'recentOrders' => $recentOrders,
            'periode' => $periode,
            'dari' => $dari,
            'sampai' => $sampai
        ]);
    }

    public function penjualan(): void
    {
        $this->index();
    }

    /**
     * 2. Laporan Penjualan Produk & Varian
     */
    public function produk(): void
    {
        [$periode, $dari, $sampai] = $this->resolveDateRange();
        [$wherePs, $paramsPs] = $this->buildWhere('ps', $dari, $sampai);

        // Rekap produk terlaris (subquery kategori agar SUM tidak terhitung ganda)
        $sqlProduk = "SELECT p.produk_id, p.nama_parfum, p.brand, p.gambar,
                             (SELECT GROUP_CONCAT(k.nama_kategori ORDER BY FIELD(k.jenis, 'brand', 'gender', 'kemasan'), k.nama_kategori SEPARATOR ', ')
                              FROM produk_kategori pk
                              JOIN kategori k ON pk.kategori_id = k.kategori_id
                              WHERE pk.produk_id = p.produk_id) as nama_kategori,
                             SUM(dp.jumlah) as total_terjual,
                             SUM(dp.subtotal) as total_pendapatan,
                             COUNT(DISTINCT ps.pesanan_id) as total_pesanan
                      FROM detail_pesanan dp
                      JOIN varian v ON dp.varian_id = v.varian_id
                      JOIN produk p ON v.produk_id = p.produk_id
                      JOIN pesanan ps ON dp.pesanan_id = ps.pesanan_id
                      WHERE {$wherePs}
                      GROUP BY p.produk_id, p.nama_parfum, p.brand, p.gambar
                      ORDER BY total_terjual DESC";
        $produkTerlaris = $this->db->fetchAll($sqlProduk, $paramsPs);
        require_once MODEL_PATH . '/Produk.php';
        $produkModel = new \App\Models\Produk();
        $produkTerlaris = $produkModel->attachKategori($produkTerlaris);

        // Rekap ukuran botol / decant terlaris
        $sqlUkuran = "SELECT v.ukuran_ml, 
                             SUM(dp.jumlah) as total_terjual, 
                             SUM(dp.subtotal) as total_pendapatan
                      FROM detail_pesanan dp
                      JOIN varian v ON dp.varian_id = v.varian_id
                      JOIN pesanan ps ON dp.pesanan_id = ps.pesanan_id
                      WHERE {$wherePs}
                      GROUP BY v.ukuran_ml
                      ORDER BY total_terjual DESC";
        $ukuranTerlaris = $this->db->fetchAll($sqlUkuran, $paramsPs);

        $totalItemTerjual = 0;
        $totalNilaiProduk = 0;
        foreach ($produkTerlaris as $item) {
            $totalItemTerjual += (int) $item->total_terjual;
            $totalNilaiProduk += (float) $item->total_pendapatan;
        }

        $this->view('admin/laporan/produk', [
            'title' => 'Laporan Penjualan Produk',
            'activeTab' => 'produk',
            'produkTerlaris' => $produkTerlaris,
            'ukuranTerlaris' => $ukuranTerlaris,
            'totalItemTerjual' => $totalItemTerjual,
            'totalNilaiProduk' => $totalNilaiProduk,
            'periode' => $periode,
            'dari' => $dari,
            'sampai' => $sampai
        ]);
    }

    /**
     * 3. Laporan Pelanggan
     */
    public function pelanggan(): void
    {
        [$periode, $dari, $sampai] = $this->resolveDateRange();
        [$wherePs, $paramsPs] = $this->buildWhere('ps', $dari, $sampai);

        $sqlPelanggan = "SELECT pl.pelanggan_id, pl.nama, pl.email, pl.no_telepon, pl.foto,
                                COUNT(ps.pesanan_id) as total_pesanan,
                                SUM(ps.total_harga) as total_belanja,
                                MAX(ps.tanggal_pesan) as pesanan_terakhir
                         FROM pelanggan pl
                         JOIN pesanan ps ON pl.pelanggan_id = ps.pelanggan_id
                         WHERE {$wherePs}
                         GROUP BY pl.pelanggan_id, pl.nama, pl.email, pl.no_telepon, pl.foto
                         ORDER BY total_belanja DESC";
        $daftarPelanggan = $this->db->fetchAll($sqlPelanggan, $paramsPs);

        $totalPelangganAktif = count($daftarPelanggan);
        $totalOmsetPelanggan = 0;
        foreach ($daftarPelanggan as $pl) {
            $totalOmsetPelanggan += (float) $pl->total_belanja;
        }

        $this->view('admin/laporan/pelanggan', [
            'title' => 'Laporan Pembelian Pelanggan',
            'activeTab' => 'pelanggan',
            'daftarPelanggan' => $daftarPelanggan,
            'totalPelangganAktif' => $totalPelangganAktif,
            'totalOmsetPelanggan' => $totalOmsetPelanggan,
            'periode' => $periode,
            'dari' => $dari,
            'sampai' => $sampai
        ]);
    }

    /**
     * 4. Export CSV (Mendukung tipe: penjualan, produk, pelanggan)
     */
    public function exportCsv(): void
    {
        [$periode, $dari, $sampai] = $this->resolveDateRange();
        $tipe = trim($_GET['tipe'] ?? 'penjualan');
        [$wherePs, $paramsPs] = $this->buildWhere('ps', $dari, $sampai);

        $filenameSuffix = date('Ymd_His');
        if (!empty($dari) && !empty($sampai)) {
            $filenameSuffix = $dari . '_sd_' . $sampai;
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="laporan_' . $tipe . '_' . $filenameSuffix . '.csv"');

        $output = fopen('php://output', 'w');
        // Tulis UTF-8 BOM agar Excel menampilkan aksen/karakter Indonesia tanpa error
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        if ($tipe === 'produk') {
            $sqlProduk = "SELECT p.nama_parfum, p.brand,
                                 COALESCE(
                                     (SELECT GROUP_CONCAT(k.nama_kategori ORDER BY FIELD(k.jenis, 'brand', 'gender', 'kemasan'), k.nama_kategori SEPARATOR ', ')
                                      FROM produk_kategori pk
                                      JOIN kategori k ON pk.kategori_id = k.kategori_id
                                      WHERE pk.produk_id = p.produk_id),
                                     '-'
                                 ) as kategori,
                                 SUM(dp.jumlah) as total_terjual,
                                 SUM(dp.subtotal) as total_pendapatan,
                                 COUNT(DISTINCT ps.pesanan_id) as total_transaksi
                          FROM detail_pesanan dp
                          JOIN varian v ON dp.varian_id = v.varian_id
                          JOIN produk p ON v.produk_id = p.produk_id
                          JOIN pesanan ps ON dp.pesanan_id = ps.pesanan_id
                          WHERE {$wherePs}
                          GROUP BY p.produk_id, p.nama_parfum, p.brand
                          ORDER BY total_terjual DESC";
            $items = $this->db->fetchAll($sqlProduk, $paramsPs);

            fputcsv($output, ['No', 'Nama Parfum', 'Brand', 'Kategori', 'Total Terjual (Botol)', 'Total Pendapatan (Rp)', 'Total Transaksi']);
            $no = 1;
            foreach ($items as $item) {
                fputcsv($output, [
                    $no++,
                    $item->nama_parfum,
                    $item->brand,
                    $item->kategori,
                    $item->total_terjual,
                    number_format($item->total_pendapatan, 0, ',', '.'),
                    $item->total_transaksi
                ]);
            }
        } elseif ($tipe === 'pelanggan') {
            $sqlPelanggan = "SELECT pl.nama, pl.email, COALESCE(pl.no_telepon, '-') as telepon,
                                    COUNT(ps.pesanan_id) as total_pesanan,
                                    SUM(ps.total_harga) as total_belanja,
                                    MAX(ps.tanggal_pesan) as pesanan_terakhir
                             FROM pelanggan pl
                             JOIN pesanan ps ON pl.pelanggan_id = ps.pelanggan_id
                             WHERE {$wherePs}
                             GROUP BY pl.pelanggan_id, pl.nama, pl.email, pl.no_telepon
                             ORDER BY total_belanja DESC";
            $items = $this->db->fetchAll($sqlPelanggan, $paramsPs);

            fputcsv($output, ['No', 'Nama Pelanggan', 'Email', 'No Telepon / WA', 'Jumlah Pesanan Selesai', 'Total Belanja (Rp)', 'Pesanan Terakhir']);
            $no = 1;
            foreach ($items as $item) {
                fputcsv($output, [
                    $no++,
                    $item->nama,
                    $item->email,
                    $item->telepon,
                    $item->total_pesanan,
                    number_format($item->total_belanja, 0, ',', '.'),
                    $item->pesanan_terakhir ? date('d/m/Y H:i', strtotime($item->pesanan_terakhir)) : '-'
                ]);
            }
        } else {
            // Default: Penjualan
            $sqlOrders = "SELECT ps.pesanan_id, ps.tanggal_pesan, 
                                 COALESCE(pl.nama, 'Pengunjung') as pelanggan_nama, 
                                 COALESCE(pl.no_telepon, '-') as pelanggan_telepon,
                                 COALESCE(pb.metode, 'qris') as metode, 
                                 ps.total_harga 
                          FROM pesanan ps 
                          LEFT JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id 
                          LEFT JOIN pembayaran pb ON ps.pesanan_id = pb.pesanan_id AND pb.status_bayar = 'berhasil'
                          WHERE {$wherePs} 
                          ORDER BY ps.tanggal_pesan ASC";
            $orders = $this->db->fetchAll($sqlOrders, $paramsPs);

            fputcsv($output, ['No', 'ID Pesanan', 'Tanggal Pesan', 'Nama Pelanggan', 'No Telepon / WA', 'Metode Pembayaran', 'Status', 'Total Nilai (Rp)']);
            $no = 1;
            foreach ($orders as $order) {
                fputcsv($output, [
                    $no++,
                    '#' . $order->pesanan_id,
                    date('d/m/Y H:i', strtotime($order->tanggal_pesan)),
                    $order->pelanggan_nama,
                    $order->pelanggan_telepon,
                    strtoupper($order->metode),
                    'Selesai',
                    number_format($order->total_harga, 0, ',', '.')
                ]);
            }
        }

        fclose($output);
        exit;
    }

    /**
     * 5. Cetak / Print Laporan Keuangan
     */
    public function cetak(): void
    {
        [$periode, $dari, $sampai] = $this->resolveDateRange();
        [$wherePs, $paramsPs] = $this->buildWhere('ps', $dari, $sampai);

        $sqlSummary = "SELECT COUNT(*) as jumlah_pesanan, 
                              COALESCE(SUM(ps.total_harga), 0) as total_pendapatan, 
                              COALESCE(AVG(ps.total_harga), 0) as rata_rata 
                       FROM pesanan ps 
                       WHERE {$wherePs}";
        $summary = $this->db->fetch($sqlSummary, $paramsPs);

        $sqlBreakdown = "SELECT COALESCE(p.metode, 'qris') as metode, 
                                SUM(ps.total_harga) as total, 
                                COUNT(*) as count 
                         FROM pesanan ps 
                         LEFT JOIN pembayaran p ON ps.pesanan_id = p.pesanan_id AND p.status_bayar = 'berhasil'
                         WHERE {$wherePs} 
                         GROUP BY COALESCE(p.metode, 'qris')
                         ORDER BY total DESC";
        $breakdownMetode = $this->db->fetchAll($sqlBreakdown, $paramsPs);

        $sqlOrders = "SELECT ps.pesanan_id, ps.tanggal_pesan, ps.total_harga, 
                             pl.nama as pelanggan_nama, pl.no_telepon as pelanggan_telepon,
                             pb.metode 
                      FROM pesanan ps 
                      LEFT JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id 
                      LEFT JOIN pembayaran pb ON ps.pesanan_id = pb.pesanan_id AND pb.status_bayar = 'berhasil'
                      WHERE {$wherePs} 
                      ORDER BY ps.tanggal_pesan ASC";
        $orders = $this->db->fetchAll($sqlOrders, $paramsPs);

        $this->view('admin/laporan/cetak', [
            'title' => 'Cetak Laporan Keuangan',
            'summary' => $summary,
            'breakdownMetode' => $breakdownMetode,
            'orders' => $orders,
            'periode' => $periode,
            'dari' => $dari,
            'sampai' => $sampai
        ]);
    }
}
