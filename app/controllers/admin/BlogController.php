<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class BlogController extends Controller
{
    private $db;

    public function __construct()
    {
        Auth::requireAdmin();
        $this->db = Database::getInstance();
    }

    public function index()
    {
        $artikel = $this->db->query("SELECT * FROM blog_artikel ORDER BY created_at DESC")->fetchAll();
        $this->view('admin/blog/index', ['artikel' => $artikel]);
    }

    public function tambah()
    {
        $this->view('admin/blog/form', [
            'artikel' => null,
            'title' => 'Tambah Artikel'
        ]);
    }

    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $judul = trim($_POST['judul'] ?? '');
            $isi = trim($_POST['isi'] ?? '');
            $gambar = trim($_POST['gambar'] ?? '');
            $status = trim($_POST['status'] ?? 'draft');
            
            if (empty($judul) || empty($isi)) {
                Session::flash('error', 'Judul dan isi artikel wajib diisi!');
                $this->redirect('/admin/blog/tambah');
                return;
            }

            $slug = $this->generateSlug($judul);
            // Ensure unique slug
            $check = $this->db->query("SELECT artikel_id FROM blog_artikel WHERE slug = ?", [$slug])->fetch();
            if ($check) {
                $slug = $slug . '-' . time();
            }

            $pengguna_id = Auth::adminId();

            $sql = "INSERT INTO blog_artikel (judul, slug, isi, gambar, pengguna_id, status) VALUES (?, ?, ?, ?, ?, ?)";
            $this->db->query($sql, [$judul, $slug, $isi, $gambar, $pengguna_id, $status]);

            Session::flash('success', 'Artikel berhasil ditambahkan.');
            $this->redirect('/admin/blog');
        }
    }

    public function edit($id)
    {
        $artikel = $this->db->query("SELECT * FROM blog_artikel WHERE artikel_id = ?", [$id])->fetch();
        if (!$artikel) {
            Session::flash('error', 'Artikel tidak ditemukan.');
            $this->redirect('/admin/blog');
            return;
        }

        $this->view('admin/blog/form', [
            'artikel' => $artikel,
            'title' => 'Edit Artikel'
        ]);
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $judul = trim($_POST['judul'] ?? '');
            $isi = trim($_POST['isi'] ?? '');
            $gambar = trim($_POST['gambar'] ?? '');
            $status = trim($_POST['status'] ?? 'draft');
            
            if (empty($judul) || empty($isi)) {
                Session::flash('error', 'Judul dan isi artikel wajib diisi!');
                $this->redirect('/admin/blog/edit/' . $id);
                return;
            }

            $artikelLama = $this->db->query("SELECT judul, slug FROM blog_artikel WHERE artikel_id = ?", [$id])->fetch();
            
            $slug = $artikelLama->slug;
            if ($judul !== $artikelLama->judul) {
                $slug = $this->generateSlug($judul);
                $check = $this->db->query("SELECT artikel_id FROM blog_artikel WHERE slug = ? AND artikel_id != ?", [$slug, $id])->fetch();
                if ($check) {
                    $slug = $slug . '-' . time();
                }
            }

            $sql = "UPDATE blog_artikel SET judul = ?, slug = ?, isi = ?, gambar = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE artikel_id = ?";
            $this->db->query($sql, [$judul, $slug, $isi, $gambar, $status, $id]);

            Session::flash('success', 'Artikel berhasil diperbarui.');
            $this->redirect('/admin/blog');
        }
    }

    public function hapus($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->db->query("DELETE FROM blog_artikel WHERE artikel_id = ?", [$id]);
            Session::flash('success', 'Artikel berhasil dihapus.');
            $this->redirect('/admin/blog');
        }
    }

    private function generateSlug(string $judul): string
    {
        $slug = strtolower(trim($judul));
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        return $slug;
    }
}
