<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class KategoriController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        require_once MODEL_PATH . '/Kategori.php';
        $kategoriModel = new \App\Models\Kategori();
        $kategoriList = $kategoriModel->findAllWithCount();
        $this->view('admin/kategori/index', [
            'title' => 'Kelola Kategori',
            'kategoriList' => $kategoriList,
        ]);
    }

    public function simpan(): void
    {
        Auth::requireAdmin();
        $nama = trim($_POST['nama_kategori'] ?? '');
        $jenis = $_POST['jenis'] ?? '';
        if (empty($nama) || !in_array($jenis, ['brand','gender','kemasan'])) {
            Session::flash('error', 'Nama kategori dan jenis wajib diisi dengan benar.');
            $this->redirect('admin/kategori');
        }
        require_once MODEL_PATH . '/Kategori.php';
        $kategoriModel = new \App\Models\Kategori();
        $kategoriModel->create(['nama_kategori' => $nama, 'jenis' => $jenis]);
        Session::flash('success', 'Kategori berhasil ditambahkan.');
        $this->redirect('admin/kategori');
    }

    public function update(string $id): void
    {
        Auth::requireAdmin();
        $katId = (int)$id;
        $nama = trim($_POST['nama_kategori'] ?? '');
        $jenis = $_POST['jenis'] ?? '';
        if (empty($nama) || !in_array($jenis, ['brand','gender','kemasan'])) {
            Session::flash('error', 'Data kategori tidak valid.');
            $this->redirect('admin/kategori');
        }

        require_once MODEL_PATH . '/Kategori.php';
        $kategoriModel = new \App\Models\Kategori();
        $existing = $kategoriModel->findById($katId);
        if (!$existing) {
            Session::flash('error', 'Kategori tidak ditemukan.');
            $this->redirect('admin/kategori');
        }

        $db = Database::getInstance();
        $usedCount = (int)($db->fetch(
            "SELECT COUNT(DISTINCT produk_id) as total FROM produk_kategori WHERE kategori_id = ?",
            [$katId]
        )->total ?? 0);

        if ($existing->jenis !== $jenis && $usedCount > 0) {
            Session::flash('error', 'Jenis kategori tidak dapat diubah karena sedang digunakan oleh ' . $usedCount . ' produk.');
            $this->redirect('admin/kategori');
        }

        $kategoriModel->update($katId, ['nama_kategori' => $nama, 'jenis' => $jenis]);

        // Jika nama kategori Brand diubah, sinkronkan kolom produk.brand yang terhubung
        if ($jenis === 'brand' && $existing->nama_kategori !== $nama) {
            $db->execute(
                "UPDATE produk p
                 INNER JOIN produk_kategori pk ON p.produk_id = pk.produk_id
                 SET p.brand = ?
                 WHERE pk.kategori_id = ?",
                [$nama, $katId]
            );
        }

        Session::flash('success', 'Kategori berhasil diperbarui.');
        $this->redirect('admin/kategori');
    }

    public function hapus(string $id): void
    {
        Auth::requireAdmin();
        $katId = (int)$id;
        $db = Database::getInstance();
        $countPivot = (int)($db->fetch(
            "SELECT COUNT(DISTINCT produk_id) as total FROM produk_kategori WHERE kategori_id = ?",
            [$katId]
        )->total ?? 0);
        $countLegacy = (int)($db->fetch(
            "SELECT COUNT(*) as total FROM produk WHERE kategori_id = ?",
            [$katId]
        )->total ?? 0);
        $count = max($countPivot, $countLegacy);

        if ($count > 0) {
            Session::flash('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh ' . $count . ' produk.');
            $this->redirect('admin/kategori');
        }
        require_once MODEL_PATH . '/Kategori.php';
        $kategoriModel = new \App\Models\Kategori();
        $kategoriModel->delete($katId);
        Session::flash('success', 'Kategori berhasil dihapus.');
        $this->redirect('admin/kategori');
    }
}
