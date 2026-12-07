<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class PembayaranAdminController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        $db = Database::getInstance();

        $statusFilter = $_GET['status'] ?? '';
        $where = '';
        $params = [];
        if ($statusFilter && in_array($statusFilter, ['pending','berhasil','gagal','kedaluwarsa'])) {
            $where = 'WHERE pb.status_bayar = ?';
            $params[] = $statusFilter;
        }

        $pembayaran = $db->fetchAll(
            "SELECT pb.*, ps.pesanan_id, ps.total_harga, ps.status_pesanan, pl.nama as pelanggan_nama
             FROM pembayaran pb
             LEFT JOIN pesanan ps ON pb.pesanan_id = ps.pesanan_id
             LEFT JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id
             {$where}
             ORDER BY pb.pembayaran_id DESC",
            $params
        );

        $this->view('admin/pembayaran/index', [
            'title' => 'Kelola Pembayaran',
            'pembayaran' => $pembayaran,
            'currentStatus' => $statusFilter,
        ]);
    }

    /**
     * POST: Manual konfirmasi pembayaran (untuk transfer/e_wallet/cod)
     * Juga kurangi stok dan update status pesanan ke 'diproses'
     * Semua dalam satu database transaction
     */
    public function verifikasi(string $id): void
    {
        Auth::requireAdmin();
        $pembayaranId = (int)$id;
        $db = Database::getInstance();

        $pembayaran = $db->fetch("SELECT * FROM pembayaran WHERE pembayaran_id = ?", [$pembayaranId]);
        if (!$pembayaran) {
            Session::flash('error', 'Data pembayaran tidak ditemukan.');
            $this->redirect('admin/pembayaran');
            return;
        }

        if ($pembayaran->status_bayar === 'berhasil') {
            Session::flash('error', 'Pembayaran sudah diverifikasi sebelumnya.');
            $this->redirect('admin/pembayaran');
            return;
        }

        try {
            $db->beginTransaction();

            // 1. Update status pembayaran
            $db->execute(
                "UPDATE pembayaran SET status_bayar = 'berhasil', tanggal_bayar = NOW() WHERE pembayaran_id = ?",
                [$pembayaranId]
            );

            // 2. Update status pesanan
            $db->execute(
                "UPDATE pesanan SET status_pesanan = 'diproses' WHERE pesanan_id = ?",
                [$pembayaran->pesanan_id]
            );

            // 3. Kurangi stok untuk setiap varian di pesanan
            $details = $db->fetchAll(
                "SELECT varian_id, jumlah FROM detail_pesanan WHERE pesanan_id = ?",
                [$pembayaran->pesanan_id]
            );
            foreach ($details as $d) {
                $db->execute(
                    "UPDATE stok SET jumlah = jumlah - ? WHERE varian_id = ? AND jumlah >= ?",
                    [$d->jumlah, $d->varian_id, $d->jumlah]
                );
            }

            $db->commit();
            Session::flash('success', 'Pembayaran berhasil diverifikasi. Stok telah dikurangi.');
        } catch (\Exception $e) {
            $db->rollBack();
            Session::flash('error', 'Gagal memverifikasi: ' . $e->getMessage());
        }

        $this->redirect('admin/pembayaran');
    }
}
