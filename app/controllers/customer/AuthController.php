<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::checkCustomer()) {
            $this->redirect('akun');
        }
        $this->view('customer/auth/login', [
            'title' => 'Masuk - Parfum Store',
            'tab'   => 'login',
        ]);
    }

    public function login(): void
    {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            Session::flash('error', 'Email dan password wajib diisi.');
            $this->redirect('login');
        }

        $db = Database::getInstance();
        $pelanggan = $db->fetch("SELECT * FROM pelanggan WHERE email = ?", [$email]);

        if (!$pelanggan || !password_verify($password, $pelanggan->password)) {
            Session::flash('error', 'Email atau password salah.');
            $this->redirect('login');
        }

        Auth::loginCustomer($pelanggan);
        Session::flash('success', 'Selamat datang, ' . $pelanggan->nama . '!');
        $this->redirect('beranda');
    }

    public function registerForm(): void
    {
        if (Auth::checkCustomer()) {
            $this->redirect('akun');
        }
        $this->view('customer/auth/login', [
            'title' => 'Daftar - Parfum Store',
            'tab'   => 'register',
        ]);
    }

    public function register(): void
    {
        $nama     = trim($_POST['nama'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $phone    = trim($_POST['no_telepon'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($nama) || empty($email) || empty($password)) {
            Session::flash('error', 'Nama, email, dan password wajib diisi.');
            $this->redirect('register');
        }

        if (strlen($password) < 8) {
            Session::flash('error', 'Password minimal 8 karakter.');
            $this->redirect('register');
        }

        $db = Database::getInstance();

        $existing = $db->fetch("SELECT pelanggan_id FROM pelanggan WHERE email = ?", [$email]);
        if ($existing) {
            Session::flash('error', 'Email sudah terdaftar. Silakan login.');
            $this->redirect('login');
        }

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $db->execute(
            "INSERT INTO pelanggan (nama, email, password, no_telepon) VALUES (?, ?, ?, ?)",
            [$nama, $email, $hashedPassword, $phone ?: null]
        );

        Session::flash('success', 'Registrasi berhasil! Silakan login.');
        $this->redirect('login');
    }

    public function logout(): void
    {
        Auth::logoutCustomer();
        Session::flash('success', 'Anda telah berhasil logout.');
        $this->redirect('login');
    }
}
