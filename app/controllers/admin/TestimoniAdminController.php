<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class TestimoniAdminController extends Controller
{
    private $testimoniModel;

    public function __construct()
    {
        Auth::requireAdmin();
        $this->testimoniModel = $this->model('Testimoni');
    }

    public function index()
    {
        $db = Database::getInstance();
        $query = "SELECT t.*, p.nama AS pelanggan_nama, pr.nama_parfum, pr.brand
                  FROM testimoni t
                  JOIN pelanggan p ON t.pelanggan_id = p.pelanggan_id
                  JOIN produk pr ON t.produk_id = pr.produk_id
                  ORDER BY t.created_at DESC";
        $testimoni = $db->fetchAll($query);

        $data = [
            'title' => 'Moderasi Testimoni',
            'testimoni' => $testimoni
        ];

        $this->view('admin/testimoni/index', $data);
    }

    public function hapus($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->testimoniModel->delete($id)) {
                Session::flash('success', 'Testimoni berhasil dihapus.');
            } else {
                Session::flash('error', 'Gagal menghapus testimoni.');
            }
        }
        $this->redirect('/admin/testimoni');
    }
}
