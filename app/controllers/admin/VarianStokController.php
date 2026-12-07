<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class VarianStokController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        $db = Database::getInstance();
        $stokList = $db->fetchAll(
            "SELECT v.varian_id, v.produk_id, v.ukuran_ml, v.harga, s.jumlah, s.batas_minimum, p.nama_parfum, p.brand
             FROM varian v
             JOIN stok s ON v.varian_id = s.varian_id
             JOIN produk p ON v.produk_id = p.produk_id
             ORDER BY p.nama_parfum ASC, v.ukuran_ml ASC"
        );
        $stokRendah = $db->fetchAll(
            "SELECT v.varian_id, v.ukuran_ml, s.jumlah, s.batas_minimum, p.nama_parfum, p.brand
             FROM stok s
             JOIN varian v ON s.varian_id = v.varian_id
             JOIN produk p ON v.produk_id = p.produk_id
             WHERE s.jumlah <= s.batas_minimum
             ORDER BY s.jumlah ASC"
        );
        $this->view('admin/varian-stok/index', [
            'title' => 'Varian & Stok',
            'stokList' => $stokList,
            'stokRendah' => $stokRendah,
        ]);
    }

    public function simpan(): void
    {
        Auth::requireAdmin();
        // Not used - variants are created via ProdukController
        $this->redirect('admin/varian-stok');
    }

    public function update(string $id): void
    {
        Auth::requireAdmin();
        $jumlah = (int)($_POST['jumlah'] ?? 0);
        $batas = (int)($_POST['batas_minimum'] ?? 5);
        $db = Database::getInstance();
        $db->execute(
            "UPDATE stok SET jumlah = ?, batas_minimum = ? WHERE varian_id = ?",
            [$jumlah, $batas, (int)$id]
        );
        Session::flash('success', 'Stok berhasil diperbarui.');
        $this->redirect('admin/varian-stok');
    }
}
