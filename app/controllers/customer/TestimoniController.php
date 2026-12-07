<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class TestimoniController extends Controller
{
    private $testimoniModel;

    public function __construct()
    {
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

        $totalTestimoni = count($testimoni);
        $totalRating = 0;
        foreach ($testimoni as $t) {
            $totalRating += $t->rating;
        }
        $avgRating = $totalTestimoni > 0 ? round($totalRating / $totalTestimoni, 1) : 0;

        $data = [
            'title' => 'Testimoni Pelanggan',
            'testimoni' => $testimoni,
            'avgRating' => $avgRating,
            'totalTestimoni' => $totalTestimoni
        ];

        $this->view('customer/testimoni/index', $data);
    }

    private function canReview($pelangganId, $produkId)
    {
        $db = Database::getInstance();
        
        // Check if already reviewed
        $query = "SELECT COUNT(*) as count FROM testimoni WHERE pelanggan_id = ? AND produk_id = ?";
        $res = $db->fetch($query, [$pelangganId, $produkId]);
        if ($res->count > 0) {
            return 'sudah_review';
        }

        // Check if purchased
        $query = "SELECT COUNT(*) as count 
                  FROM pesanan p
                  JOIN detail_pesanan dp ON p.pesanan_id = dp.pesanan_id
                  JOIN varian v ON dp.varian_id = v.varian_id
                  WHERE p.pelanggan_id = ? AND v.produk_id = ? AND p.status_pesanan = 'selesai'";
        $res = $db->fetch($query, [$pelangganId, $produkId]);
        if ($res->count > 0) {
            return 'bisa_review';
        }

        return 'belum_beli';
    }

    public function form($produkId)
    {
        Auth::requireLogin();
        $pelangganId = Auth::customerId();

        $status = $this->canReview($pelangganId, $produkId);
        
        if ($status === 'sudah_review') {
            Session::flash('error', 'Anda sudah memberikan ulasan untuk produk ini.');
            $this->redirect('/testimoni');
            return;
        }

        if ($status === 'belum_beli') {
            Session::flash('error', 'Anda harus membeli produk ini terlebih dahulu dan pesanan telah selesai sebelum dapat memberikan ulasan.');
            $this->redirect('/katalog');
            return;
        }

        $db = Database::getInstance();
        $produk = $db->fetch("SELECT produk_id, nama_parfum, brand, gambar FROM produk WHERE produk_id = ?", [$produkId]);
        
        if (!$produk) {
            Session::flash('error', 'Produk tidak ditemukan.');
            $this->redirect('/katalog');
            return;
        }

        $data = [
            'title' => 'Tulis Ulasan',
            'produk' => $produk
        ];

        $this->view('customer/testimoni/form', $data);
    }

    public function simpan()
    {
        Auth::requireLogin();
        $pelangganId = Auth::customerId();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $produkId = $_POST['produk_id'] ?? '';
            $rating = (int)($_POST['rating'] ?? 0);
            $isiTestimoni = trim($_POST['isi_testimoni'] ?? '');

            if (empty($produkId) || $rating < 1 || $rating > 5 || empty($isiTestimoni)) {
                Session::flash('error', 'Mohon lengkapi semua data dengan benar.');
                $this->redirect('/testimoni/form/' . $produkId);
                return;
            }

            $status = $this->canReview($pelangganId, $produkId);
            
            if ($status !== 'bisa_review') {
                Session::flash('error', 'Anda tidak berhak memberikan ulasan untuk produk ini.');
                $this->redirect('/testimoni');
                return;
            }

            $data = [
                'pelanggan_id' => $pelangganId,
                'produk_id' => $produkId,
                'isi_testimoni' => $isiTestimoni,
                'rating' => $rating
            ];

            if ($this->testimoniModel->create($data)) {
                Session::flash('success', 'Terima kasih! Ulasan Anda telah berhasil disimpan.');
                $this->redirect('/testimoni');
            } else {
                Session::flash('error', 'Gagal menyimpan ulasan. Silakan coba lagi.');
                $this->redirect('/testimoni/form/' . $produkId);
            }
        } else {
            $this->redirect('/testimoni');
        }
    }
}
