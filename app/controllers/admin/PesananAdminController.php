<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class PesananAdminController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        $db = Database::getInstance();

        $status = $_GET['status'] ?? '';
        $tanggalDari = $_GET['tanggal_dari'] ?? '';
        $tanggalSampai = $_GET['tanggal_sampai'] ?? '';

        $where = [];
        $params = [];

        if ($status && in_array($status, ['menunggu_pembayaran','diproses','dikirim','selesai','dibatalkan'])) {
            $where[] = "p.status_pesanan = ?";
            $params[] = $status;
        }
        if ($tanggalDari) {
            $where[] = "DATE(p.tanggal_pesan) >= ?";
            $params[] = $tanggalDari;
        }
        if ($tanggalSampai) {
            $where[] = "DATE(p.tanggal_pesan) <= ?";
            $params[] = $tanggalSampai;
        }

        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        $pesanan = $db->fetchAll(
            "SELECT p.*, pl.nama as pelanggan_nama, pl.email as pelanggan_email,
                    pb.metode, pb.status_bayar, pg.status_kirim, pg.kurir
             FROM pesanan p
             LEFT JOIN pelanggan pl ON p.pelanggan_id = pl.pelanggan_id
             LEFT JOIN pembayaran pb ON p.pesanan_id = pb.pesanan_id
             LEFT JOIN pengiriman pg ON p.pesanan_id = pg.pesanan_id
             {$whereClause}
             ORDER BY p.pesanan_id DESC",
            $params
        );

        // Counts
        $counts = $db->fetchAll("SELECT status_pesanan, COUNT(*) as total FROM pesanan GROUP BY status_pesanan");
        $statusCounts = [];
        foreach ($counts as $c) { $statusCounts[$c->status_pesanan] = (int)$c->total; }

        $this->view('admin/pesanan/index', [
            'title' => 'Kelola Pesanan',
            'pesanan' => $pesanan,
            'statusCounts' => $statusCounts,
            'currentStatus' => $status,
            'tanggalDari' => $tanggalDari,
            'tanggalSampai' => $tanggalSampai,
        ]);
    }

    public function detail(string $id): void
    {
        Auth::requireAdmin();
        $pesananId = (int)$id;
        $db = Database::getInstance();

        $pesanan = $db->fetch(
            "SELECT p.*, pl.nama as pelanggan_nama, pl.email, pl.no_telepon, pl.alamat as pelanggan_alamat, pr.kode_promo
             FROM pesanan p
             LEFT JOIN pelanggan pl ON p.pelanggan_id = pl.pelanggan_id
             LEFT JOIN promo pr ON p.promo_id = pr.promo_id
             WHERE p.pesanan_id = ?",
            [$pesananId]
        );

        if (!$pesanan) {
            Session::flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('admin/pesanan');
            return;
        }

        $pembayaran = $db->fetch("SELECT * FROM pembayaran WHERE pesanan_id = ?", [$pesananId]);
        $pengiriman = $db->fetch("SELECT * FROM pengiriman WHERE pesanan_id = ?", [$pesananId]);
        $detailItems = $db->fetchAll(
            "SELECT dp.*, v.ukuran_ml, p.nama_parfum, p.brand
             FROM detail_pesanan dp JOIN varian v ON dp.varian_id=v.varian_id JOIN produk p ON v.produk_id=p.produk_id
             WHERE dp.pesanan_id = ?",
            [$pesananId]
        );

        $this->view('admin/pesanan/detail', [
            'title' => 'Detail Pesanan #' . $pesananId,
            'pesanan' => $pesanan,
            'pembayaran' => $pembayaran,
            'pengiriman' => $pengiriman,
            'detailItems' => $detailItems,
        ]);
    }

    /**
     * POST: Update status pesanan
     * Expects: status
     */
    public function updateStatus(string $id): void
    {
        Auth::requireAdmin();
        $pesananId = (int)$id;
        $newStatus = $_POST['status'] ?? '';
        $valid = ['menunggu_pembayaran','diproses','dikirim','selesai','dibatalkan'];
        if (!in_array($newStatus, $valid)) {
            Session::flash('error', 'Status tidak valid.');
            $this->redirect('admin/pesanan/detail/' . $pesananId);
            return;
        }

        $db = Database::getInstance();
        $db->execute("UPDATE pesanan SET status_pesanan = ? WHERE pesanan_id = ?", [$newStatus, $pesananId]);
        Session::flash('success', 'Status pesanan diperbarui.');
        $this->redirect('admin/pesanan/detail/' . $pesananId);
    }
}
