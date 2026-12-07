<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class PengembalianController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();

        $db = Database::getInstance();
        
        $statusFilter = $_GET['status'] ?? '';
        $query = "SELECT pp.*, p.pelanggan_id, pel.nama AS pelanggan_nama, p.status_pesanan 
                  FROM pengembalian_penukaran pp
                  JOIN pesanan p ON pp.pesanan_id = p.pesanan_id
                  JOIN pelanggan pel ON p.pelanggan_id = pel.pelanggan_id";
        $params = [];
        
        if ($statusFilter && in_array($statusFilter, ['diajukan', 'diproses', 'disetujui', 'ditolak', 'selesai'])) {
            $query .= " WHERE pp.status = ?";
            $params[] = $statusFilter;
        }
        
        $query .= " ORDER BY pp.created_at DESC";
        $pengembalian = $db->fetchAll($query, $params);

        $this->view('admin/pengembalian/index', [
            'title' => 'Kelola Pengembalian/Penukaran',
            'pengembalian' => $pengembalian,
            'statusFilter' => $statusFilter
        ]);
    }

    public function detail(int $id): void
    {
        Auth::requireAdmin();

        $db = Database::getInstance();
        
        $pengajuan = $db->fetch(
            "SELECT pp.*, p.pelanggan_id, p.total_harga, pel.nama AS pelanggan_nama, pel.email, pel.no_telepon 
             FROM pengembalian_penukaran pp
             JOIN pesanan p ON pp.pesanan_id = p.pesanan_id
             JOIN pelanggan pel ON p.pelanggan_id = pel.pelanggan_id
             WHERE pp.pengembalian_id = ?",
            [$id]
        );

        if (!$pengajuan) {
            Session::flash('error', 'Pengajuan pengembalian tidak ditemukan.');
            $this->redirect('admin/pengembalian');
            return;
        }

        $items = $db->fetchAll(
            "SELECT di.*, p.nama_parfum, v.ukuran_ml 
             FROM detail_pesanan di
             JOIN varian v ON di.varian_id = v.varian_id
             JOIN produk p ON v.produk_id = p.produk_id
             WHERE di.pesanan_id = ?",
            [$pengajuan->pesanan_id]
        );

        $this->view('admin/pengembalian/detail', [
            'title' => 'Detail Pengembalian',
            'pengajuan' => $pengajuan,
            'items' => $items
        ]);
    }

    public function proses(int $id): void
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/pengembalian/detail/' . $id);
            return;
        }

        $status = $_POST['status'] ?? '';
        $validStatuses = ['diajukan', 'diproses', 'disetujui', 'ditolak', 'selesai'];

        if (!in_array($status, $validStatuses)) {
            Session::flash('error', 'Status tidak valid.');
            $this->redirect('admin/pengembalian/detail/' . $id);
            return;
        }

        require_once MODEL_PATH . '/PengembalianPenukaran.php';
        $model = new \App\Models\PengembalianPenukaran();
        
        $pengajuan = $model->findById($id);
        if (!$pengajuan) {
            Session::flash('error', 'Pengajuan tidak ditemukan.');
            $this->redirect('admin/pengembalian');
            return;
        }

        $catatanAdmin = isset($_POST['catatan_admin']) ? trim($_POST['catatan_admin']) : null;

        if ($model->updateStatus($id, $status, $catatanAdmin)) {
            Session::flash('success', 'Status pengembalian berhasil diupdate.');
        } else {
            Session::flash('error', 'Gagal mengupdate status.');
        }

        $this->redirect('admin/pengembalian/detail/' . $id);
    }
}
