<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;

class PromoAdminController extends Controller
{
    public function __construct()
    {
        Auth::requireAdmin();
        require_once MODEL_PATH . '/Promo.php';
    }

    public function index(): void
    {
        $promoModel = new \App\Models\Promo();
        $promos = $promoModel->findAll();

        $this->view('admin/promo/index', [
            'title' => 'Kelola Kode Promo',
            'promos' => $promos
        ]);
    }

    public function simpan(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/promo');
            return;
        }

        $kodePromo = $_POST['kode_promo'] ?? '';
        $jenisDiskon = $_POST['jenis_diskon'] ?? '';
        $nilaiDiskon = $_POST['nilai_diskon'] ?? 0;
        $tanggalBerakhir = $_POST['tanggal_berakhir'] ?? '';

        if (empty($kodePromo) || empty($jenisDiskon) || empty($nilaiDiskon) || empty($tanggalBerakhir)) {
            Session::flash('error', 'Semua field harus diisi.');
            $this->redirect('admin/promo');
            return;
        }

        $promoModel = new \App\Models\Promo();
        try {
            $promoModel->create([
                'kode_promo' => strtoupper(trim($kodePromo)),
                'jenis_diskon' => $jenisDiskon,
                'nilai_diskon' => $nilaiDiskon,
                'tanggal_berakhir' => $tanggalBerakhir
            ]);
            Session::flash('success', 'Promo berhasil ditambahkan.');
        } catch (\Exception $e) {
            Session::flash('error', 'Gagal menambahkan promo. Mungkin kode promo sudah ada.');
        }

        $this->redirect('admin/promo');
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/promo');
            return;
        }

        $kodePromo = $_POST['kode_promo'] ?? '';
        $jenisDiskon = $_POST['jenis_diskon'] ?? '';
        $nilaiDiskon = $_POST['nilai_diskon'] ?? 0;
        $tanggalBerakhir = $_POST['tanggal_berakhir'] ?? '';

        if (empty($kodePromo) || empty($jenisDiskon) || empty($nilaiDiskon) || empty($tanggalBerakhir)) {
            Session::flash('error', 'Semua field harus diisi.');
            $this->redirect('admin/promo');
            return;
        }

        $promoModel = new \App\Models\Promo();
        try {
            $promoModel->update($id, [
                'kode_promo' => strtoupper(trim($kodePromo)),
                'jenis_diskon' => $jenisDiskon,
                'nilai_diskon' => $nilaiDiskon,
                'tanggal_berakhir' => $tanggalBerakhir
            ]);
            Session::flash('success', 'Promo berhasil diupdate.');
        } catch (\Exception $e) {
            Session::flash('error', 'Gagal update promo.');
        }

        $this->redirect('admin/promo');
    }

    public function hapus(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/promo');
            return;
        }

        $promoModel = new \App\Models\Promo();
        try {
            $promoModel->delete($id);
            Session::flash('success', 'Promo berhasil dihapus.');
        } catch (\Exception $e) {
            Session::flash('error', 'Gagal menghapus promo.');
        }

        $this->redirect('admin/promo');
    }
}
