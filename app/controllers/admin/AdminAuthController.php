<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class AdminAuthController extends Controller
{
    public function dashboard(): void
    {
        Auth::requireAdmin();

        $db = Database::getInstance();
        $totalProduk    = $db->fetch("SELECT COUNT(*) as total FROM produk")->total;
        $totalPesanan   = $db->fetch("SELECT COUNT(*) as total FROM pesanan WHERE status_pesanan = 'menunggu_pembayaran'")->total;
        $totalPelanggan = $db->fetch("SELECT COUNT(*) as total FROM pelanggan")->total;
        $totalPendapatan = $db->fetch("SELECT COALESCE(SUM(total_harga), 0) as total FROM pesanan WHERE status_pesanan = 'selesai'")->total;

        $this->view('admin/dashboard/index', [
            'title'           => 'Dashboard Admin',
            'totalProduk'     => $totalProduk,
            'totalPesanan'    => $totalPesanan,
            'totalPelanggan'  => $totalPelanggan,
            'totalPendapatan' => $totalPendapatan,
        ]);
    }

    public function loginForm(): void
    {
        if (Auth::checkAdmin()) {
            $this->redirect('admin');
        }
        $this->view('admin/auth/login', [
            'title' => 'Login Admin - Parfum Store'
        ]);
    }

    public function login(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            Session::flash('error', 'Username dan password wajib diisi.');
            $this->redirect('admin/login');
        }

        $db = Database::getInstance();
        $pengguna = $db->fetch("SELECT * FROM pengguna WHERE username = ?", [$username]);

        if (!$pengguna || !password_verify($password, $pengguna->password)) {
            Session::flash('error', 'Username atau password salah.');
            $this->redirect('admin/login');
        }

        Auth::loginAdmin($pengguna);
        Session::flash('success', 'Selamat datang, ' . $pengguna->nama . '!');
        $this->redirect('admin');
    }

    public function logout(): void
    {
        Auth::logoutAdmin();
        Session::flash('success', 'Anda telah logout dari panel admin.');
        $this->redirect('admin/login');
    }
}
