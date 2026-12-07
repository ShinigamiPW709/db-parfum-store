<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;
use App\Core\Setting;

class PengembalianController extends Controller
{
    /**
     * GET: Daftar pengembalian milik pelanggan
     */
    public function index(): void
    {
        Auth::requireLogin();
        require_once MODEL_PATH . '/PengembalianPenukaran.php';
        $model = new \App\Models\PengembalianPenukaran();
        $returns = $model->findByPelangganId(Auth::customerId());

        $this->view('customer/pengembalian/index', [
            'title'   => 'Daftar Pengembalian Barang',
            'returns' => $returns,
        ]);
    }

    /**
     * GET: Detail pengembalian pelanggan
     */
    public function detail(string $id): void
    {
        Auth::requireLogin();
        $retId = (int)$id;
        require_once MODEL_PATH . '/PengembalianPenukaran.php';
        $model = new \App\Models\PengembalianPenukaran();
        $pengembalian = $model->findByPengembalianIdAndPelanggan($retId, Auth::customerId());

        if (!$pengembalian) {
            Session::flash('error', 'Data pengembalian tidak ditemukan.');
            $this->redirect('pengembalian');
            return;
        }

        $db = Database::getInstance();
        $items = $db->fetchAll(
            "SELECT di.*, p.nama_parfum, p.gambar, p.brand, v.ukuran_ml 
             FROM detail_pesanan di
             JOIN varian v ON di.varian_id = v.varian_id
             JOIN produk p ON v.produk_id = p.produk_id
             WHERE di.pesanan_id = ?",
            [$pengembalian->pesanan_id]
        );

        $this->view('customer/pengembalian/detail', [
            'title'        => 'Detail Pengembalian #' . $pengembalian->pengembalian_id,
            'pengembalian' => $pengembalian,
            'items'        => $items,
        ]);
    }

    /**
     * GET: Cetak struk / label pengembalian barang
     */
    public function cetak(string $id): void
    {
        Auth::requireLogin();
        $retId = (int)$id;
        require_once MODEL_PATH . '/PengembalianPenukaran.php';
        $model = new \App\Models\PengembalianPenukaran();
        $pengembalian = $model->findByPengembalianIdAndPelanggan($retId, Auth::customerId());

        if (!$pengembalian) {
            Session::flash('error', 'Data pengembalian tidak ditemukan.');
            $this->redirect('pengembalian');
            return;
        }

        $db = Database::getInstance();
        $items = $db->fetchAll(
            "SELECT di.*, p.nama_parfum, p.brand, v.ukuran_ml 
             FROM detail_pesanan di
             JOIN varian v ON di.varian_id = v.varian_id
             JOIN produk p ON v.produk_id = p.produk_id
             WHERE di.pesanan_id = ?",
            [$pengembalian->pesanan_id]
        );

        $this->view('customer/pengembalian/cetak', [
            'title'        => 'Struk Pengembalian #' . $pengembalian->pengembalian_id,
            'pengembalian' => $pengembalian,
            'items'        => $items,
        ]);
    }

    /**
     * POST: Ajukan pengembalian/penukaran dengan upload foto bukti
     */
    public function ajukan(): void
    {
        Auth::requireLogin();

        $pesananId = (int)($_POST['pesanan_id'] ?? 0);
        $alasan = trim($_POST['alasan'] ?? '');

        if (!$pesananId || empty($alasan)) {
            Session::flash('error', 'Harap isi alasan pengembalian.');
            $this->redirect('pesanan/detail/' . $pesananId);
            return;
        }

        $db = Database::getInstance();

        // Verify ownership and order status
        $pesanan = $db->fetch(
            "SELECT * FROM pesanan WHERE pesanan_id = ? AND pelanggan_id = ?",
            [$pesananId, Auth::customerId()]
        );

        if (!$pesanan) {
            Session::flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('pesanan');
            return;
        }

        if ($pesanan->status_pesanan !== 'selesai') {
            Session::flash('error', 'Pengembalian hanya bisa diajukan untuk pesanan yang sudah berstatus selesai.');
            $this->redirect('pesanan/detail/' . $pesananId);
            return;
        }

        // Check for existing active return request
        $existing = $db->fetch(
            "SELECT * FROM pengembalian_penukaran WHERE pesanan_id = ? AND status NOT IN ('ditolak','selesai')",
            [$pesananId]
        );
        if ($existing) {
            Session::flash('error', 'Sudah ada pengajuan pengembalian yang sedang aktif untuk pesanan ini.');
            $this->redirect('pengembalian/detail/' . $existing->pengembalian_id);
            return;
        }

        // Process proof photo upload if provided
        $fotoBuktiPath = null;
        if (!empty($_FILES['foto_bukti']['name']) && $_FILES['foto_bukti']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['foto_bukti'];
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $fileMime = mime_content_type($file['tmp_name']);

            if (!in_array($fileMime, $allowedTypes)) {
                Session::flash('error', 'Format foto bukti harus JPG, PNG, atau WEBP.');
                $this->redirect('pesanan/detail/' . $pesananId);
                return;
            }

            if ($file['size'] > 5 * 1024 * 1024) {
                Session::flash('error', 'Ukuran foto bukti maksimal 5MB.');
                $this->redirect('pesanan/detail/' . $pesananId);
                return;
            }

            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = 'retur_' . $pesananId . '_' . time() . '_' . substr(md5(uniqid()), 0, 8) . '.' . strtolower($ext);
            $uploadDir = BASE_PATH . '/public/uploads/pengembalian';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $targetPath = $uploadDir . '/' . $fileName;
            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $fotoBuktiPath = '/uploads/pengembalian/' . $fileName;
            }
        }

        require_once MODEL_PATH . '/PengembalianPenukaran.php';
        $model = new \App\Models\PengembalianPenukaran();
        $newId = $model->create([
            'pesanan_id' => $pesananId,
            'alasan'     => $alasan,
            'foto_bukti' => $fotoBuktiPath,
            'status'     => 'diajukan',
        ]);

        Session::flash('success', 'Pengajuan pengembalian berhasil dikirim. Kami akan memverifikasi dalam 1-3 hari kerja.');
        $this->redirect('pengembalian/detail/' . $newId);
    }
}
