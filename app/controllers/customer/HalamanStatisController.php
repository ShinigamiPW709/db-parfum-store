<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;

class HalamanStatisController extends Controller
{
    public function tentang(): void
    {
        $this->view('customer/halaman/tentang', ['title' => 'Tentang Kami']);
    }

    public function kontak(): void
    {
        $this->view('customer/halaman/kontak', ['title' => 'Hubungi Kami']);
    }

    public function kirimKontak(): void
    {
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telepon = trim($_POST['telepon'] ?? '');
        $subjek = trim($_POST['subjek'] ?? '');
        $pesan = trim($_POST['pesan'] ?? '');

        if (empty($nama) || empty($email) || empty($pesan)) {
            Session::flash('error', 'Nama, email, dan pesan wajib diisi.');
            $this->redirect('kontak');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Format alamat email tidak valid.');
            $this->redirect('kontak');
            return;
        }

        $db = Database::getInstance();
        $db->execute(
            "INSERT INTO pesan_kontak (nama, email, telepon, subjek, pesan, status) VALUES (?, ?, ?, ?, ?, 'belum_dibaca')",
            [$nama, $email, $telepon ?: null, $subjek ?: null, $pesan]
        );

        Session::flash('success', 'Pesan Anda berhasil dikirim! Tim customer support DBStoreParfum akan segera menghubungi Anda.');
        $this->redirect('kontak');
    }

    public function faq(): void
    {
        $this->view('customer/halaman/faq', ['title' => 'FAQ']);
    }

    public function syarat(): void
    {
        $this->view('customer/halaman/syarat', ['title' => 'Syarat & Ketentuan']);
    }

    public function kebijakan(): void
    {
        $this->view('customer/halaman/kebijakan', ['title' => 'Kebijakan Privasi']);
    }

    public function blog(): void
    {
        $db = Database::getInstance();
        $artikel = $db->fetchAll("
            SELECT a.*, pg.nama as penulis
            FROM blog_artikel a
            LEFT JOIN pengguna pg ON a.pengguna_id = pg.pengguna_id
            WHERE a.status = 'publikasi'
            ORDER BY a.created_at DESC
        ");

        $this->view('customer/halaman/blog', [
            'title' => 'Blog & Artikel',
            'artikel' => $artikel,
        ]);
    }

    public function blogDetail(string $slug): void
    {
        $db = Database::getInstance();
        $artikel = $db->fetch("
            SELECT a.*, pg.nama as penulis
            FROM blog_artikel a
            LEFT JOIN pengguna pg ON a.pengguna_id = pg.pengguna_id
            WHERE a.slug = ? AND a.status = 'publikasi'
        ", [$slug]);

        if (!$artikel) {
            Session::flash('error', 'Artikel tidak ditemukan.');
            $this->redirect('blog');
            return;
        }

        $this->view('customer/halaman/blog-detail', [
            'title' => $artikel->judul,
            'artikel' => $artikel,
        ]);
    }

    public function promo(): void
    {
        require_once MODEL_PATH . '/Promo.php';
        $promoModel = new \App\Models\Promo();
        $promos = $promoModel->findAktif();

        $this->view('customer/promo/index', [
            'title' => 'Promo & Diskon',
            'promos' => $promos
        ]);
    }
}
