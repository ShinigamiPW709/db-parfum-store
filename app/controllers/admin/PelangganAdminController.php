<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class PelangganAdminController extends Controller
{
    private $pelangganModel;

    public function __construct()
    {
        Auth::requireAdmin();
        require_once MODEL_PATH . '/Pelanggan.php';
        $this->pelangganModel = new \App\Models\Pelanggan();
    }

    public function index()
    {
        $pelanggan = $this->pelangganModel->findAll();
        $this->view('admin/pelanggan/index', ['pelanggan' => $pelanggan]);
    }

    public function detail($id)
    {
        $pelanggan = $this->pelangganModel->findById($id);
        if (!$pelanggan) {
            Session::flash('error', 'Pelanggan tidak ditemukan.');
            $this->redirect('/admin/pelanggan');
            return;
        }

        // Get order history
        $db = Database::getInstance();
        $query = "SELECT p.*, pb.status_bayar, pg.status_kirim 
                  FROM pesanan p 
                  LEFT JOIN pembayaran pb ON p.pesanan_id = pb.pesanan_id 
                  LEFT JOIN pengiriman pg ON p.pesanan_id = pg.pesanan_id 
                  WHERE p.pelanggan_id = ? 
                  ORDER BY p.tanggal_pesan DESC";
        $pesanan = $db->fetchAll($query, [$id]);

        $this->view('admin/pelanggan/detail', [
            'pelanggan' => $pelanggan,
            'pesanan' => $pesanan
        ]);
    }

    public function toggleStatus($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/pelanggan/detail/' . $id);
            return;
        }

        $pelanggan = $this->pelangganModel->findById($id);
        if (!$pelanggan) {
            Session::flash('error', 'Pelanggan tidak ditemukan.');
            $this->redirect('/admin/pelanggan');
            return;
        }

        $newStatus = ($pelanggan->status === 'aktif') ? 'nonaktif' : 'aktif';
        if ($this->pelangganModel->updateStatus($id, $newStatus)) {
            Session::flash('success', 'Status pelanggan berhasil diubah menjadi ' . $newStatus . '.');
        } else {
            Session::flash('error', 'Gagal mengubah status pelanggan.');
        }

        $this->redirect('/admin/pelanggan/detail/' . $id);
    }
}
