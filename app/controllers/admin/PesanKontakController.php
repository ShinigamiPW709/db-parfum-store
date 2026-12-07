<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class PesanKontakController extends Controller
{
    private Database $db;

    public function __construct()
    {
        Auth::requireAdmin();
        $this->db = Database::getInstance();
    }

    public function index(): void
    {
        $statusFilter = trim($_GET['status'] ?? '');
        $search = trim($_GET['q'] ?? '');

        // Hitung count untuk tab filter
        $counts = [
            'semua' => (int) ($this->db->fetch("SELECT COUNT(*) as c FROM pesan_kontak")->c ?? 0),
            'belum_dibaca' => (int) ($this->db->fetch("SELECT COUNT(*) as c FROM pesan_kontak WHERE status = 'belum_dibaca'")->c ?? 0),
            'sudah_dibaca' => (int) ($this->db->fetch("SELECT COUNT(*) as c FROM pesan_kontak WHERE status = 'sudah_dibaca'")->c ?? 0),
            'dibalas' => (int) ($this->db->fetch("SELECT COUNT(*) as c FROM pesan_kontak WHERE status = 'dibalas'")->c ?? 0),
        ];

        // Query list pesan
        $sql = "SELECT * FROM pesan_kontak WHERE 1=1";
        $params = [];

        if (!empty($statusFilter) && in_array($statusFilter, ['belum_dibaca', 'sudah_dibaca', 'dibalas'])) {
            $sql .= " AND status = ?";
            $params[] = $statusFilter;
        }

        if (!empty($search)) {
            $sql .= " AND (nama LIKE ? OR email LIKE ? OR telepon LIKE ? OR subjek LIKE ? OR pesan LIKE ?)";
            $keyword = "%{$search}%";
            $params[] = $keyword;
            $params[] = $keyword;
            $params[] = $keyword;
            $params[] = $keyword;
            $params[] = $keyword;
        }

        $sql .= " ORDER BY created_at DESC";

        $pesan = $this->db->fetchAll($sql, $params);

        $this->view('admin/pesan-kontak/index', [
            'title' => 'Pesan Kontak Masuk',
            'pesan' => $pesan,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'counts' => $counts
        ]);
    }

    public function updateStatus($id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $status = trim($_POST['status'] ?? '');
            if (in_array($status, ['belum_dibaca', 'sudah_dibaca', 'dibalas'])) {
                $this->db->query("UPDATE pesan_kontak SET status = ? WHERE pesan_id = ?", [$status, $id]);
            }

            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                header('Content-Type: application/json');
                echo json_encode(['success' => true]);
                exit;
            }

            Session::flash('success', 'Status pesan berhasil diperbarui.');
            $this->redirect('admin/pesan-kontak');
        }
    }

    public function balas($id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $balasan = trim($_POST['balasan'] ?? '');
            $this->db->query(
                "UPDATE pesan_kontak SET balasan = ?, status = 'dibalas', dibalas_at = NOW() WHERE pesan_id = ?",
                [$balasan, $id]
            );

            Session::flash('success', 'Catatan balasan berhasil disimpan dan status ditandai telah dibalas.');
            $this->redirect('admin/pesan-kontak');
        }
    }

    public function hapus($id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->db->query("DELETE FROM pesan_kontak WHERE pesan_id = ?", [$id]);
            Session::flash('success', 'Pesan kontak berhasil dihapus.');
            $this->redirect('admin/pesan-kontak');
        }
    }
}
